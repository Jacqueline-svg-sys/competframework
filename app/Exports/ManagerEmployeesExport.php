<?php

namespace App\Exports;

use App\Models\Employee;
use App\Models\Competency;
use App\Models\CompetencyProfile;
use App\Models\CompetencyAssessment;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class ManagerEmployeesExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected Request $request;
    protected ?Employee $employee;

    public function __construct(Request $request, ?Employee $employee = null)
    {
        $this->request  = $request;
        $this->employee = $employee;
    }

    public function collection(): Collection
    {
        $managerId    = auth()->id();
        $competencies = Competency::orderBy('competency_type')->orderBy('order')->get();

        $employees = $this->employee
            ? collect([$this->employee])
            : Employee::where('manager_id', $managerId)->get();

        $rows = collect();

        foreach ($employees as $employee) {
            $profile = CompetencyProfile::where('job_grade', $employee->job_grade)
                ->pluck('required_score', 'competency_id');

            $assessments = CompetencyAssessment::where('employee_id', $employee->id)
                ->get()->keyBy('competency_id');

            foreach ($competencies as $competency) {
                $req        = $profile->get($competency->id);
                $assessment = optional($assessments->get($competency->id))->assessment_score;
                $assessed   = $assessment !== null;
                $actual     = $assessed ? (int) $assessment : null;
                $gap        = ($req !== null && $actual !== null) ? ((int) $req - $actual) : null;

                // Actual display — cast to string so Excel renders 0 correctly
                $actualDisplay = $actual !== null ? (string) $actual : '';

                // Required display
                $requiredDisplay = $req !== null ? (string) (int) $req : '';

                // Gap display — matches admin format
                if ($gap === null) {
                    $gapDisplay = 'N/A';
                } elseif ($gap > 0) {
                    $gapDisplay = '-' . $gap;       // deficit
                } elseif ($gap === 0) {
                    $gapDisplay = 'Meeting';         // exactly meets requirement
                } else {
                    $gapDisplay = '+' . abs($gap);   // exceeding requirement
                }

                $activity = optional($assessments->get($competency->id))->recommended_activity;

                $rows->push([
                    'employee_id'      => $employee->employee_id,
                    'full_name'        => $employee->full_name,
                    'job_title'        => $employee->job_title,
                    'job_grade'        => $employee->job_grade,
                    'competency_type'  => $competency->competency_type,
                    'broad_competency' => $competency->broad_competency,
                    'sub_competency'   => $competency->sub_competency,
                    'definition'       => $competency->definition,
                    'required'         => $requiredDisplay,
                    'actual'           => $actualDisplay,
                    'gap'              => $gapDisplay,
                    'activity'         => $activity ?? '',
                ]);
            }
        }

        return $rows;
    }

    public function headings(): array
    {
        return [
            'Employee ID',
            'Full Name',
            'Job Title',
            'Job Grade',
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

    public function map($row): array
    {
        return [
            $row['employee_id'],
            $row['full_name'],
            $row['job_title'],
            $row['job_grade'],
            $row['competency_type'],
            $row['broad_competency'],
            $row['sub_competency'],
            $row['definition'],
            $row['required'],
            $row['actual'],
            $row['gap'],
            $row['activity'],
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