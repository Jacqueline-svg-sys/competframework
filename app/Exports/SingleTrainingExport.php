<?php

namespace App\Exports;

use App\Models\Training\Training;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use Illuminate\Support\Collection;

class SingleTrainingExport implements WithMultipleSheets
{
    public function __construct(protected Training $training) {}

    public function sheets(): array
    {
        return [
            new SingleTrainingDetailsSheet($this->training),
            new SingleTrainingParticipantsSheet($this->training),
        ];
    }
}

// ============================================================
// Sheet 1 – Training Overview
// ============================================================
class SingleTrainingDetailsSheet implements
    FromCollection,
    WithTitle,
    WithStyles,
    WithColumnWidths
{
    public function __construct(protected Training $training) {}

    public function title(): string
    {
        return 'Training Overview';
    }

    public function columnWidths(): array
    {
        return [
            'A' => 30,
            'B' => 45,
        ];
    }

    public function collection(): Collection
    {
        $t = $this->training;

        $rows = [
            ['TRAINING DETAILS', ''],
            ['', ''],
            ['Field',                    'Value'],
            ['Training Title',           $t->training_title],
            ['Category',                 $t->category?->name ?? '-'],
            ['Provider',                 $t->provider?->name ?? '-'],
            ['Type',                     $t->type ?? '-'],
            ['Mode of Training',         $t->mode_of_training ?? '-'],
            ['Training Place',           $t->training_place ?? '-'],
            ['Sponsorship',              $t->sponsorship ?? '-'],
            ['Status',                   $t->status ?? '-'],
            ['Training Date',            $t->training_date?->format('d M Y') ?? '-'],
            ['End Date',                 $t->end_date?->format('d M Y') ?? '-'],
            ['Month',                    $t->month ?? '-'],
            ['Fiscal Year',              $t->fiscal_year ?? '-'],
            ['Duration',                 $t->duration ?? '-'],
            ['Hours',                    $t->hours ?? '-'],
            ['No. of Participants',      $t->no_of_participants ?? '-'],
            ['', ''],
            ['COST BREAKDOWN',           ''],
            ['', ''],
            ['Cost per Participant',     $t->cost_per_participant ? number_format($t->cost_per_participant, 2) : '-'],
            ['Venue Cost',               number_format($t->venue_cost ?? 0, 2)],
            ['Material Cost',            $t->material_cost ? number_format($t->material_cost, 2) : '-'],
            ['Facilitator Cost',         number_format($t->facilitator_cost ?? 0, 2)],
            ['Travel Cost',              number_format($t->travel_cost ?? 0, 2)],
            ['Food & Water Cost',        number_format($t->food_water_cost ?? 0, 2)],
            ['Other Direct Cost',        number_format($t->other_direct_cost ?? 0, 2)],
            ['Total Direct Cost',        number_format($t->total_direct_cost ?? 0, 2)],
            ['Lost Productivity Cost',   $t->lost_productivity_cost ? number_format($t->lost_productivity_cost, 2) : '-'],
            ['Management Time Cost',     $t->management_time_cost ? number_format($t->management_time_cost, 2) : '-'],
            ['Other Indirect Cost',      number_format($t->other_indirect_cost ?? 0, 2)],
            ['Total Indirect Cost',      number_format($t->total_indirect_cost ?? 0, 2)],
            ['Total Cost',               number_format($t->total_cost ?? 0, 2)],
            ['Cost per Head',            number_format($t->cost_per_head ?? 0, 2)],
            ['', ''],
            ['NOTES',                    ''],
            ['Purpose / Objectives',     $t->purpose_objectives ?? '-'],
            ['Notes',                    $t->notes ?? '-'],
            ['Created By',               $t->createdBy?->name ?? '-'],
            ['Created At',               $t->created_at?->format('d M Y H:i') ?? '-'],
        ];

        return collect($rows);
    }

    public function styles(Worksheet $sheet): array
    {
        // Title row (A1)
        $sheet->mergeCells('A1:B1');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 14, 'color' => ['argb' => 'FFFFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1F3864']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Section headers: row 20 (COST BREAKDOWN) and row 37 (NOTES)
        foreach ([20, 37] as $row) {
            $sheet->mergeCells("A{$row}:B{$row}");
            $sheet->getStyle("A{$row}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2E75B6']],
            ]);
        }

        // Column headings row (row 3)
        $sheet->getStyle('A3:B3')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF2E75B6']],
        ]);

        // Alternating rows for data (rows 4–19, 21–36, 38+)
        $dataRanges = [
            [4, 19],
            [21, 36],
            [38, 42],
        ];
        foreach ($dataRanges as [$start, $end]) {
            for ($i = $start; $i <= $end; $i++) {
                if ($i % 2 === 0) {
                    $sheet->getStyle("A{$i}:B{$i}")->applyFromArray([
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFD9E1F2']],
                    ]);
                }
            }
        }

        // Wrap text in column B
        $sheet->getStyle('B1:B50')->getAlignment()->setWrapText(true);

        return [];
    }
}

// ============================================================
// Sheet 2 – Participants
// ============================================================
class SingleTrainingParticipantsSheet implements
    FromCollection,
    WithTitle,
    WithHeadings,
    WithMapping,
    WithStyles,
    ShouldAutoSize
{
    public function __construct(protected Training $training) {}

    public function title(): string
    {
        return 'Participants';
    }

    public function headings(): array
    {
        return [
            '#',
            'Employee ID',
            'Employee Name',
            'Job Title',
            'Job Grade',
            'Department',
            'Company',
            'Subsidiary',
            'Attendance',
            'Score / Result',
            'Remarks',
        ];
    }

    public function collection(): Collection
    {
        return $this->training->participants ?? collect();
    }

    public function map($participant): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $participant->employee?->employee_id     ?? '-',
            $participant->employee?->full_name        ?? '-',
            $participant->employee?->job_title        ?? '-',
            $participant->employee?->job_grade        ?? '-',
            $participant->department?->name           ?? $participant->employee?->department?->name ?? '-',
            $participant->company?->name              ?? $participant->employee?->company?->name    ?? '-',
            $participant->subsidiary?->name           ?? $participant->employee?->subsidiary?->name ?? '-',
            $participant->attendance                  ?? '-',
            $participant->score                       ?? '-',
            $participant->remarks                     ?? '-',
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        // Header row
        $sheet->getStyle('A1:K1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FF1F3864']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Freeze header row
        $sheet->freezePane('A2');

        // Border on all cells with data
        $lastRow = $this->training->participants->count() + 1;
        if ($lastRow > 1) {
            $sheet->getStyle("A1:K{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['argb' => 'FFBFBFBF'],
                    ],
                ],
            ]);

            // Alternating row colours
            for ($i = 2; $i <= $lastRow; $i++) {
                if ($i % 2 === 0) {
                    $sheet->getStyle("A{$i}:K{$i}")->applyFromArray([
                        'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['argb' => 'FFD9E1F2']],
                    ]);
                }
            }
        }

        return [];
    }
}
