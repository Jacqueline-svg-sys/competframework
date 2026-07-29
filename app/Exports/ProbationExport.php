<?php

namespace App\Exports;

use App\Models\Probation;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

/**
 * One probation cycle, laid out with the employee's self-assessment and the
 * manager's assessment side by side for Sections B and C — matching how the
 * software itself now presents them.
 */
class ProbationExport implements FromArray, WithTitle, WithStyles, WithColumnWidths
{
    /** Rows where column A holds a section title — bolded and shaded in styles(). */
    protected array $sectionHeaderRows = [];

    /** Rows where column A holds a table header (Factor/Question etc). */
    protected array $tableHeaderRows = [];

    public function __construct(protected Probation $probation)
    {
        $this->probation->loadMissing(['employee.subsidiary', 'employee.department', 'employee.manager', 'decidedBy']);
    }

    public function title(): string
    {
        return 'Probation Record';
    }

    public function array(): array
    {
        $p = $this->probation;
        $e = $p->employee;
        $rows = [];

        $addSectionHeader = function (string $title) use (&$rows) {
            $this->sectionHeaderRows[] = count($rows) + 1;
            $rows[] = [$title];
        };

        $addTableHeader = function (array $cells) use (&$rows) {
            $this->tableHeaderRows[] = count($rows) + 1;
            $rows[] = $cells;
        };

        // ── Section A: Personal Details ──
        $addSectionHeader('Section A — Personal Details');
        $rows[] = ['Employee Name', $e?->full_name ?? '—'];
        $rows[] = ['Employee ID', $e?->employee_id ?? '—'];
        $rows[] = ['Job Title', $e?->job_title ?? '—'];
        $rows[] = ['Line Manager', $e?->manager?->name ?? '—'];
        $rows[] = ['Subsidiary', $e?->subsidiary?->name ?? '—'];
        $rows[] = ['Department', $e?->department?->name ?? '—'];
        $rows[] = ['Join / Start Date', optional($p->start_date)->format('d M Y') ?? '—'];
        $rows[] = ['Review Due Date', optional($p->end_date)->format('d M Y') ?? '—'];
        $rows[] = ['Evaluation Date', optional($p->evaluation_date)->format('d M Y') ?? '—'];
        $rows[] = ['Status', $p->statusLabel()];
        $rows[] = [];

        // ── Section B: Evaluator Ratings — self vs. manager ──
        $addSectionHeader('Section B — Evaluator Ratings (Employee Self-Rating vs. Manager Rating)');
        $addTableHeader(['Factor', 'Max', 'Self-Rating', 'Self Comment', 'Manager Rating', 'Manager Comment']);
        foreach (Probation::FACTORS as $code => $factor) {
            $rows[] = [
                $factor['label'],
                $factor['max'],
                $p->self_factor_scores[$code] ?? '—',
                $p->self_factor_comments[$code] ?? '—',
                $p->factor_scores[$code] ?? '—',
                $p->factor_comments[$code] ?? '—',
            ];
        }
        $rows[] = ['Total', Probation::MAX_TOTAL_SCORE, $p->self_total_score ?? '—', '', $p->total_score ?? '—', ''];
        $rows[] = [];

        // ── Section C: Employee Development — self vs. manager ──
        $addSectionHeader('Section C — Employee Development (Employee vs. Manager)');
        $addTableHeader(['Question', 'Employee Comment', 'Manager Comment']);
        $sectionCPairs = [
            ['question' => 'Demonstrates expertise/skill level expected?', 'manager' => 'meets_expectations', 'self' => 'self_meets_expectations'],
            ['question' => 'Additional training/mentorship/coaching planned?', 'manager' => 'training_planned', 'self' => 'self_training_planned'],
            ['question' => 'Concerns discussed outside this review?', 'manager' => 'concerns_discussed', 'self' => 'self_concerns_discussed'],
            ['question' => 'Identified areas of improvement?', 'manager' => 'improvement_areas_identified', 'self' => 'self_improvement_areas_identified'],
        ];
        foreach ($sectionCPairs as $pair) {
            $rows[] = [
                $pair['question'],
                $p->{$pair['self'] . '_comment'} ?? '—',
                $p->{$pair['manager'] . '_comment'} ?? '—',
            ];
        }
        $rows[] = [];

        // ── Section D: Employee Feedback ──
        $addSectionHeader('Section D — Employee Feedback');
        $rows[] = ['HR Orientation', $p->hr_orientation_comment ?? '—'];
        $rows[] = ['Departmental Orientation', $p->dept_orientation_comment ?? '—'];
        $rows[] = ['Job Description', $p->job_description_differs_comment ?? '—'];
        $rows[] = ['Proficiency', $p->additional_support_comment ?? '—'];
        $rows[] = [];

        // ── Section E: Final Decision ──
        $addSectionHeader('Section E — Final Decision');
        $rows[] = ['Decision', $p->decisionLabel() ?? 'Pending'];
        $rows[] = ['Business Head', $p->business_head_name ?? '—'];
        $rows[] = ['HR', $p->hr_name ?? '—'];
        $rows[] = ['Approved By', $p->approved_by_name ?? '—'];
        $rows[] = ['Group HR Comment', $p->group_hr_comment ?? '—'];
        $rows[] = ['Decision Notes', $p->decision_notes ?? '—'];
        $rows[] = ['Decided By', $p->decidedBy?->name ?? '—'];
        $rows[] = ['Decided At', optional($p->decided_at)->format('d M Y H:i') ?? '—'];

        return $rows;
    }

    public function columnWidths(): array
    {
        return [
            'A' => 34,
            'B' => 20,
            'C' => 30,
            'D' => 20,
            'E' => 30,
            'F' => 40,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        foreach ($this->sectionHeaderRows as $row) {
            $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '8B0000']],
            ]);
            $sheet->mergeCells("A{$row}:F{$row}");
        }

        foreach ($this->tableHeaderRows as $row) {
            $sheet->getStyle("A{$row}:F{$row}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '374151']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'F5F5F7']],
            ]);
        }

        return [];
    }
}
