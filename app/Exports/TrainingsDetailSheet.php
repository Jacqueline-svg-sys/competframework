<?php

namespace App\Exports;

use App\Models\Training\Training;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class TrainingsDetailSheet implements FromQuery, WithHeadings, WithMapping,
                                      WithStyles, WithColumnWidths, WithTitle
{
    public function __construct(
        protected ?string $search = null,
        protected ?string $status = null,
        protected ?string $type = null,
        protected ?string $sponsorship = null,
        protected ?int    $companyId = null,
    ) {}

    public function title(): string
    {
        return 'Full Details';
    }

    public function query()
    {
        $query = Training::with(['category', 'provider', 'createdBy'])
            ->orderBy('training_date', 'desc');

        if ($this->search) {
            $query->where('training_title', 'like', "%{$this->search}%");
        }

        if ($this->status) {
            $query->where('status', $this->status);
        }

        if ($this->type) {
            $query->where('type', $this->type);
        }

        if ($this->sponsorship) {
            $query->where('sponsorship', $this->sponsorship);
        }

        if ($this->companyId) {
            $query->whereHas('participants', fn ($p) => $p->where('company_id', $this->companyId));
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            '#',
            'Training Title',
            'Category',
            'Provider',
            'Type',
            'Mode',
            'Classification',
            'Status',
            'Training Place',
            'Training Date',
            'End Date',
            'Fiscal Year',
            'Month',
            'Duration',
            'Hours',
            'Participants',
            'Cost/Participant (GHS)',
            'Venue Cost (GHS)',
            'Material Cost (GHS)',
            'Facilitator Cost (GHS)',
            'Travel Cost (GHS)',
            'Food & Water (GHS)',
            'Other Direct (GHS)',
            'Total Direct Cost (GHS)',
            'Lost Productivity (GHS)',
            'Management Time (GHS)',
            'Other Indirect (GHS)',
            'Total Indirect Cost (GHS)',
            'Total Cost (GHS)',
            'Cost Per Head (GHS)',
            'Budget Code',
            'Created By',
        ];
    }

    public function map($training): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $training->training_title,
            $training->category?->name           ?? '—',
            $training->provider?->name            ?? '—',
            $training->type                       ?? '—',
            $training->mode_of_training           ?? '—',
            $training->sponsorship                ?? '—',
            $training->status                     ?? '—',
            $training->training_place             ?? '—',
            $training->training_date?->format('d M Y') ?? '—',
            $training->end_date?->format('d M Y') ?? '—',
            $training->fiscal_year                ?? '—',
            $training->month                      ?? '—',
            $training->duration                   ?? '—',
            $training->hours                      ?? '—',
            $training->no_of_participants         ?? '—',
            $training->cost_per_participant       ? number_format($training->cost_per_participant, 2)   : '—',
            $training->venue_cost                 ? number_format($training->venue_cost, 2)             : '—',
            $training->material_cost              ? number_format($training->material_cost, 2)          : '—',
            $training->facilitator_cost           ? number_format($training->facilitator_cost, 2)       : '—',
            $training->travel_cost                ? number_format($training->travel_cost, 2)            : '—',
            $training->food_water_cost            ? number_format($training->food_water_cost, 2)        : '—',
            $training->other_direct_cost          ? number_format($training->other_direct_cost, 2)      : '—',
            $training->total_direct_cost          ? number_format($training->total_direct_cost, 2)      : '—',
            $training->lost_productivity_cost     ? number_format($training->lost_productivity_cost, 2) : '—',
            $training->management_time_cost       ? number_format($training->management_time_cost, 2)   : '—',
            $training->other_indirect_cost        ? number_format($training->other_indirect_cost, 2)    : '—',
            $training->total_indirect_cost        ? number_format($training->total_indirect_cost, 2)    : '—',
            $training->total_cost                 ? number_format($training->total_cost, 2)             : '—',
            $training->cost_per_head              ? number_format($training->cost_per_head, 2)          : '—',
            $training->budget_code                ?? '—',
            $training->createdBy?->name           ?? '—',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,  'B' => 38, 'C' => 22, 'D' => 26,
            'E' => 22, 'F' => 22, 'G' => 18, 'H' => 14,
            'I' => 22, 'J' => 16, 'K' => 16, 'L' => 14,
            'M' => 14, 'N' => 16, 'O' => 10, 'P' => 14,
            'Q' => 22, 'R' => 20, 'S' => 20, 'T' => 22,
            'U' => 18, 'V' => 18, 'W' => 18, 'X' => 22,
            'Y' => 22, 'Z' => 22,'AA' => 18,'AB' => 22,
            'AC'=> 20,'AD'=> 18,'AE'=> 16,'AF'=> 20,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();
        $lastCol = $sheet->getHighestColumn();

        $sheet->getStyle("A1:{$lastCol}1")->applyFromArray([
            'font' => [
                'bold'  => true,
                'color' => ['rgb' => 'FFFFFF'],
                'name'  => 'Arial',
                'size'  => 10,
            ],
            'fill' => [
                'fillType'   => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '8B0000'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
        ]);

        for ($row = 2; $row <= $lastRow; $row++) {
            $bg = $row % 2 === 0 ? 'FFFFFF' : 'FDF4F4';
            $sheet->getStyle("A{$row}:{$lastCol}{$row}")->applyFromArray([
                'font' => ['name' => 'Arial', 'size' => 10],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $bg],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        if ($lastRow >= 1) {
            $sheet->getStyle("A1:{$lastCol}{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'DDDDDD'],
                    ],
                ],
            ]);
        }

        $sheet->setAutoFilter("A1:{$lastCol}1");
        $sheet->freezePane('A2');
        $sheet->getRowDimension(1)->setRowHeight(22);

        return [];
    }
}