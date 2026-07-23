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

class TrainingReportsDetailSheet implements FromQuery, WithHeadings, WithMapping,
                                            WithStyles, WithColumnWidths, WithTitle
{
    public function __construct(
        protected ?string $search = null,
        protected ?string $employee = null,
    ) {}

    public function title(): string
    {
        return 'Full Details';
    }

    public function query()
    {
        $query = TrainingReport::with([
            'training.provider',
            'lessons',
            'actions',
            'supportRequests',
            'signature',
        ])->orderBy('participant_name');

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
            'Participant Name', 'Subsidiary', 'Department',
            'Training Program', 'Training Date', 'Facilitator', 'Training Place',
            'Lesson 1', 'Lesson 2', 'Lesson 3', 'Lesson 4', 'Lesson 5',
            'Action 1', 'Action 2', 'Action 3', 'Action 4', 'Action 5',
            'Support 1', 'Support 2', 'Support 3', 'Support 4', 'Support 5',
            'Signed By', 'Signed Date',
        ];
    }

    public function map($report): array
    {
        static $index = 0;
        $index++;

        $lessons  = $report->lessons->sortBy('sort_order')->pluck('lesson')->pad(5, '')->toArray();
        $actions  = $report->actions->sortBy('sort_order')->pluck('action')->pad(5, '')->toArray();
        $supports = $report->supportRequests->sortBy('sort_order')->pluck('support_needed')->pad(5, '')->toArray();

        return array_merge(
            [
                $index,
                $report->participant_name,
                $report->subsidiary ?? '',
                $report->department  ?? '',
                $report->training?->training_title ?? '',
                $report->training?->training_date?->format('d M Y') ?? '',
                $report->training?->provider?->name ?? '',
                $report->training?->training_place ?? '',
            ],
            $lessons,
            $actions,
            $supports,
            [
                $report->signature?->signature_name ?? '',
                $report->signature?->signed_date?->format('d M Y') ?? '',
            ]
        );
    }

    public function columnWidths(): array
    {
        $widths = ['A' => 6, 'B' => 28, 'C' => 20, 'D' => 20,
                   'E' => 32, 'F' => 16, 'G' => 22, 'H' => 20];

        foreach (range('I', 'Y') as $letter) {
            $widths[$letter] = 32;
        }

        return $widths;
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
                'alignment' => [
                    'vertical' => Alignment::VERTICAL_CENTER,
                    'wrapText' => true,
                ],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(45);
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