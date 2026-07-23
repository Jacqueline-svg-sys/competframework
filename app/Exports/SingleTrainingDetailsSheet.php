<?php

namespace App\Exports;

use App\Models\Training\Training;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class SingleTrainingDetailsSheet implements FromArray, WithStyles, WithColumnWidths, WithTitle
{
    public function __construct(protected Training $training) {}

    public function title(): string
    {
        return 'Training Details';
    }

    public function array(): array
    {
        $t = $this->training;

        return [
            ['Field', 'Value'],
            ['Training Title',        $t->training_title],
            ['Category',              $t->category?->name ?? '—'],
            ['Provider',              $t->provider?->name ?? '—'],
            ['Type',                  $t->type ?? '—'],
            ['Mode of Training',      $t->mode_of_training ?? '—'],
            ['Classification',        $t->sponsorship ?? '—'],
            ['Status',                $t->status ?? '—'],
            ['Training Place',        $t->training_place ?? '—'],
            ['Start Date',            $t->training_date?->format('d M Y') ?? '—'],
            ['End Date',              $t->end_date?->format('d M Y') ?? '—'],
            ['Month',                 $t->month ?? '—'],
            ['Fiscal Year',           $t->fiscal_year ?? '—'],
            ['Duration',              $t->duration ?? '—'],
            ['Hours',                 $t->hours ?? '—'],
            ['No. of Participants',   $t->no_of_participants ?? '—'],
            ['Budget Code',           $t->budget_code ?? '—'],
            [],
            ['COST BREAKDOWN', ''],
            ['Cost Per Participant',  $t->cost_per_participant  ? 'GHS ' . number_format($t->cost_per_participant, 2)  : '—'],
            ['Facilitator Cost',      $t->facilitator_cost      ? 'GHS ' . number_format($t->facilitator_cost, 2)      : '—'],
            ['Other Direct Cost',     $t->other_direct_cost     ? 'GHS ' . number_format($t->other_direct_cost, 2)     : '—'],
            ['Total Direct Cost',     $t->total_direct_cost     ? 'GHS ' . number_format($t->total_direct_cost, 2)     : '—'],
            ['Venue Cost',            $t->venue_cost            ? 'GHS ' . number_format($t->venue_cost, 2)            : '—'],
            ['Material Cost',         $t->material_cost         ? 'GHS ' . number_format($t->material_cost, 2)         : '—'],
            ['Travel Cost',           $t->travel_cost           ? 'GHS ' . number_format($t->travel_cost, 2)           : '—'],
            ['Food & Water Cost',     $t->food_water_cost       ? 'GHS ' . number_format($t->food_water_cost, 2)       : '—'],
            ['Other Indirect Cost',   $t->other_indirect_cost   ? 'GHS ' . number_format($t->other_indirect_cost, 2)   : '—'],
            ['Total Indirect Cost',   $t->total_indirect_cost   ? 'GHS ' . number_format($t->total_indirect_cost, 2)   : '—'],
            ['Lost Productivity Cost',$t->lost_productivity_cost? 'GHS ' . number_format($t->lost_productivity_cost, 2): '—'],
            ['Management Time Cost',  $t->management_time_cost  ? 'GHS ' . number_format($t->management_time_cost, 2)  : '—'],
            ['Total Cost',            $t->total_cost            ? 'GHS ' . number_format($t->total_cost, 2)            : '—'],
            ['Cost Per Head',         $t->cost_per_head         ? 'GHS ' . number_format($t->cost_per_head, 2)         : '—'],
            [],
            ['NOTES', ''],
            ['Purpose / Objectives',  $t->purpose_objectives ?? '—'],
            ['Notes',                 $t->notes ?? '—'],
            [],
            ['RECORD INFO', ''],
            ['Created By',            $t->createdBy?->name ?? '—'],
            ['Created At',            $t->created_at?->format('d M Y, H:i') ?? '—'],
            ['Last Updated',          $t->updated_at?->format('d M Y, H:i') ?? '—'],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 28,
            'B' => 55,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        // Header row
        $sheet->getStyle('A1:B1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'name' => 'Arial', 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '8B0000']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        // Section headers (COST BREAKDOWN, NOTES, RECORD INFO)
        $sectionRows = [];
        for ($i = 1; $i <= $lastRow; $i++) {
            $val = $sheet->getCell("A{$i}")->getValue();
            if (in_array($val, ['COST BREAKDOWN', 'NOTES', 'RECORD INFO'])) {
                $sectionRows[] = $i;
            }
        }

        foreach ($sectionRows as $row) {
            $sheet->getStyle("A{$row}:B{$row}")->applyFromArray([
                'font' => ['bold' => true, 'color' => ['rgb' => '8B0000'], 'name' => 'Arial', 'size' => 10],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'FDF4F4']],
            ]);
        }

        // Data rows
        for ($row = 2; $row <= $lastRow; $row++) {
            if (in_array($row, $sectionRows)) continue;
            $bg = $row % 2 === 0 ? 'FFFFFF' : 'FAFAFA';
            $sheet->getStyle("A{$row}:B{$row}")->applyFromArray([
                'font' => ['name' => 'Arial', 'size' => 10],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                'alignment' => ['vertical' => Alignment::VERTICAL_TOP, 'wrapText' => true],
            ]);
            // Field label bold
            $sheet->getStyle("A{$row}")->getFont()->setBold(true);
        }

        // Borders
        $sheet->getStyle("A1:B{$lastRow}")->applyFromArray([
            'borders' => [
                'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DDDDDD']],
            ],
        ]);

        $sheet->freezePane('A2');
        $sheet->getRowDimension(1)->setRowHeight(22);

        return [];
    }
}