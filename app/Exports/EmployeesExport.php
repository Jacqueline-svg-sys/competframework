<?php

namespace App\Exports;

use App\Models\Employee;
use App\Models\Competency;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromGenerator;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class EmployeesExport implements FromGenerator, WithHeadings, WithStyles, ShouldAutoSize, WithTitle
{
    public function __construct(protected array $filters = []) {}

    public function title(): string
    {
        return 'Competency Assessment Export';
    }

    public function generator(): \Generator
    {
        $competencies = Competency::orderBy('competency_type')->orderBy('order')
            ->get(['id', 'competency_type', 'broad_competency', 'sub_competency', 'definition']);

        $query = Employee::with(['department', 'company', 'subsidiary'])
            ->when(!empty($this->filters['subsidiary_id']), fn($q) => $q->where('subsidiary_id', $this->filters['subsidiary_id']))
            ->when(!empty($this->filters['company_id']),    fn($q) => $q->where('company_id',    $this->filters['company_id']))
            ->when(!empty($this->filters['department_id']), fn($q) => $q->where('department_id', $this->filters['department_id']))
            ->when(!empty($this->filters['job_grade']),     fn($q) => $q->where('job_grade',     $this->filters['job_grade']));

        $chunkSize = 50;
        $offset    = 0;

        while (true) {
            $employees = (clone $query)->skip($offset)->take($chunkSize)->get();

            if ($employees->isEmpty()) break;

            $employeeIds = $employees->pluck('id');

            $allAssessments = DB::table('competency_assessments')
                ->whereIn('employee_id', $employeeIds)
                ->get(['employee_id', 'competency_id', 'assessment_score', 'recommended_activity'])
                ->groupBy('employee_id');

            $jobGrades   = $employees->pluck('job_grade')->unique();
            $allProfiles = DB::table('competency_profiles')
                ->whereIn('job_grade', $jobGrades)
                ->get(['job_grade', 'competency_id', 'required_score'])
                ->groupBy('job_grade');

            foreach ($employees as $employee) {
                $profile     = $allProfiles->get($employee->job_grade, collect())
                                           ->pluck('required_score', 'competency_id');
                $assessments = $allAssessments->get($employee->id, collect())
                                              ->keyBy('competency_id');

                foreach ($competencies as $competency) {
                    $req      = $profile->get($competency->id);
                    $record   = $assessments->get($competency->id);
                    $assessed = $record && $record->assessment_score !== null;
                    $actual   = $assessed ? (int) $record->assessment_score : null;
                    $gap      = ($req !== null && $actual !== null) ? ((int) $req - $actual) : null;

                    yield [
                        $employee->full_name,
                        $employee->employee_id,
                        $employee->job_title,
                        $employee->job_grade,
                        $employee->department?->name,
                        $employee->company?->name,
                        $employee->subsidiary?->name,
                        ucfirst($employee->employment_status ?? ''),
                        $competency->competency_type,
                        $competency->broad_competency,
                        $competency->sub_competency,
                        $competency->definition,
                        $req    !== null ? (string)(int)$req : '',
                        $actual !== null ? (string)$actual   : '',
                        match(true) {
                            $gap === null => 'N/A',
                            $gap > 0     => '-' . $gap,
                            $gap === 0   => 'Meeting',
                            default      => '+' . abs($gap),
                        },
                        $record?->recommended_activity ?? '',
                    ];
                }
            }

            $offset += $chunkSize;
            unset($employees, $allAssessments, $allProfiles);
        }
    }

    public function headings(): array
    {
        return [
            'Employee Name',
            'Employee ID',
            'Job Title',
            'Job Grade',
            'Department',
            'Company',
            'Subsidiary',
            'Employment Status',
            'Competency Type',
            'Broad Competency',
            'Sub-Competency',
            'Definition',
            'Required Score',
            'Actual Score',
            'Gap',
            'Recommended Activity',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastCol = $sheet->getHighestColumn();

        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '8B0000'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'wrapText'   => true,
            ],
        ]);

        $sheet->freezePane('A2');

        return [];
    }
}

class EmptySummarySheet implements \Maatwebsite\Excel\Concerns\FromArray, \Maatwebsite\Excel\Concerns\WithTitle
{
    public function title(): string
    {
        return 'No Data';
    }

    public function array(): array
    {
        return [['No employees found matching the filters.']];
    }
}