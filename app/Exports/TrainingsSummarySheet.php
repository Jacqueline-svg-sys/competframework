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

class TrainingsSummarySheet implements FromQuery, WithHeadings, WithMapping,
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
        return 'Summary';
    }

    public function query()
    {
        $query = Training::with(['category', 'provider'])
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
            'Type',
            'Mode',
            'Classification',
            'Status',
            'Training Date',
            'Fiscal Year',
            'Month',
            'Participants',
            'Total Cost (GHS)',
            'Provider',
        ];
    }

    public function map($training): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $training->training_title,
            $training->category?->name ?? '—',
            $training->type ?? '—',
            $training->mode_of_training ?? '—',
            $training->sponsorship ?? '—',
            $training->status ?? '—',
            $training->training_date?->format('d M Y') ?? '—',
            $training->fiscal_year ?? '—',
            $training->month ?? '—',
            $training->no_of_participants ?? '—',
            $training->total_cost ? number_format($training->total_cost, 2) : '—',
            $training->provider?->name ?? '—',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 38,
            'C' => 22,
            'D' => 22,
            'E' => 22,
            'F' => 18,
            'G' => 14,
            'H' => 16,
            'I' => 14,
            'J' => 14,
            'K' => 14,
            'L' => 18,
            'M' => 28,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:M1')->applyFromArray([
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
            $sheet->getStyle("A{$row}:M{$row}")->applyFromArray([
                'font' => ['name' => 'Arial', 'size' => 10],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $bg],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        if ($lastRow >= 1) {
            $sheet->getStyle("A1:M{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'DDDDDD'],
                    ],
                ],
            ]);
        }

        $sheet->setAutoFilter('A1:M1');
        $sheet->freezePane('A2');
        $sheet->getRowDimension(1)->setRowHeight(22);

        return [];
    }
}