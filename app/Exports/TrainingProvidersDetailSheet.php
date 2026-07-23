<?php

namespace App\Exports;

use App\Models\TrainingProvider;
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

class TrainingProvidersDetailSheet implements FromQuery, WithHeadings, WithMapping,
                                              WithStyles, WithColumnWidths, WithTitle
{
    public function __construct(
        protected ?string $search = null,
        protected ?string $type = null,
    ) {}

    public function title(): string
    {
        return 'Full Details';
    }

    public function query()
    {
        $query = TrainingProvider::orderBy('name');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('name',              'like', "%{$search}%")
                  ->orWhere('area_of_expertise', 'like', "%{$search}%")
                  ->orWhere('country',           'like', "%{$search}%")
                  ->orWhere('contact_person',    'like', "%{$search}%")
                  ->orWhere('email',             'like', "%{$search}%");
            });
        }

        if ($this->type) {
            $query->where('type', $this->type);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            '#',
            'Provider Name',
            'Type',
            'Area of Expertise',
            'Contact Person',
            'Email',
            'Phone',
            'Website',
            'Country',
            'Status',
        ];
    }

    public function map($provider): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $provider->name,
            ucfirst(str_replace('_', ' ', $provider->type)),
            $provider->area_of_expertise ?? '—',
            $provider->contact_person    ?? '—',
            $provider->email             ?? '—',
            $provider->phone             ?? '—',
            $provider->website           ?? '—',
            $provider->country           ?? '—',
            $provider->is_active ? 'Active' : 'Inactive',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 32,
            'C' => 20,
            'D' => 30,
            'E' => 25,
            'F' => 28,
            'G' => 18,
            'H' => 30,
            'I' => 18,
            'J' => 12,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:J1')->applyFromArray([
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
            $sheet->getStyle("A{$row}:J{$row}")->applyFromArray([
                'font' => ['name' => 'Arial', 'size' => 10],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $bg],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        if ($lastRow >= 1) {
            $sheet->getStyle("A1:J{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'DDDDDD'],
                    ],
                ],
            ]);
        }

        $sheet->setAutoFilter('A1:J1');
        $sheet->freezePane('A2');
        $sheet->getRowDimension(1)->setRowHeight(22);

        return [];
    }
}