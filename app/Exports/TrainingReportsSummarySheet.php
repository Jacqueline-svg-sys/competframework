<?php

namespace App\Exports;

use App\Models\TrainingReport;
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

class TrainingReportsSummarySheet implements FromQuery, WithHeadings, WithMapping,
                                             WithStyles, WithColumnWidths, WithTitle
{
    public function __construct(
        protected ?string $search = null,
        protected ?string $employee = null,
    ) {}

    public function title(): string
    {
        return 'Summary';
    }

    public function query()
    {
        $query = TrainingReport::with(['training.provider', 'signature'])
            ->orderBy('participant_name');

        if ($this->search) {
            $search = $this->search;
            $query->where(function ($q) use ($search) {
                $q->where('participant_name', 'like', "%{$search}%")
                  ->orWhere('subsidiary',     'like', "%{$search}%")
                  ->orWhere('department',     'like', "%{$search}%")
                  ->orWhereHas('training', fn($t) =>
                        $t->where('training_title', 'like', "%{$search}%")
                  );
            });
        }

        if ($this->employee) {
            $query->where('participant_name', $this->employee);
        }

        return $query;
    }

    public function headings(): array
    {
        return [
            '#',
            'Participant Name',
            'Subsidiary',
            'Department',
            'Training Program',
            'Training Date',
            'Facilitator',
            'Signed By',
            'Signed Date',
        ];
    }

    public function map($report): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $report->participant_name,
            $report->subsidiary ?? '—',
            $report->department  ?? '—',
            $report->training?->training_title ?? '—',
            $report->training?->training_date?->format('d M Y') ?? '—',
            $report->training?->provider?->name ?? '—',
            $report->signature?->signature_name ?? '—',
            $report->signature?->signed_date?->format('d M Y') ?? '—',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 28,
            'C' => 22,
            'D' => 22,
            'E' => 35,
            'F' => 16,
            'G' => 25,
            'H' => 25,
            'I' => 16,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:I1')->applyFromArray([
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
            $sheet->getStyle("A{$row}:I{$row}")->applyFromArray([
                'font' => ['name' => 'Arial', 'size' => 10],
                'fill' => [
                    'fillType'   => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => $bg],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        if ($lastRow >= 1) {
            $sheet->getStyle("A1:I{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color'       => ['rgb' => 'DDDDDD'],
                    ],
                ],
            ]);
        }

        $sheet->setAutoFilter('A1:I1');
        $sheet->freezePane('A2');
        $sheet->getRowDimension(1)->setRowHeight(22);

        return [];
    }
}