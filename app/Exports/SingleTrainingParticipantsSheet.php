<?php

namespace App\Exports;

use App\Models\Training\Training;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class SingleTrainingParticipantsSheet implements FromCollection, WithHeadings, WithMapping,
                                                 WithStyles, WithColumnWidths, WithTitle
{
    public function __construct(protected Training $training) {}

    public function title(): string
    {
        return 'Participants';
    }

    public function collection()
    {
        return $this->training->participants()->with([
            'employee',
            'company',
            'subsidiary',
            'department',
        ])->get();
    }

    public function headings(): array
    {
        return [
            '#',
            'Employee Name',
            'Employee ID',
            'Job Title',
            'Company',
            'Subsidiary',
            'Department',
            'Attendance Status',
            'Completion Status',
            'Certificate Issued',
        ];
    }

    public function map($participant): array
    {
        static $index = 0;
        $index++;

        return [
            $index,
            $participant->employee?->full_name ?? '—',
            $participant->employee?->employee_id ?? '—',
            $participant->employee?->job_title  ?? '—',
            $participant->company?->name        ?? '—',
            $participant->subsidiary?->name     ?? '—',
            $participant->department?->name     ?? '—',
            $participant->attendance_status     ?? '—',
            $participant->completion_status     ?? '—',
            $participant->certificate_issued ? 'Yes' : 'No',
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 6,
            'B' => 30,
            'C' => 16,
            'D' => 28,
            'E' => 25,
            'F' => 25,
            'G' => 25,
            'H' => 20,
            'I' => 20,
            'J' => 18,
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        $lastRow = $sheet->getHighestRow();

        $sheet->getStyle('A1:J1')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'name' => 'Arial', 'size' => 10],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '8B0000']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);

        for ($row = 2; $row <= $lastRow; $row++) {
            $bg = $row % 2 === 0 ? 'FFFFFF' : 'FDF4F4';
            $sheet->getStyle("A{$row}:J{$row}")->applyFromArray([
                'font' => ['name' => 'Arial', 'size' => 10],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bg]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);
        }

        if ($lastRow >= 1) {
            $sheet->getStyle("A1:J{$lastRow}")->applyFromArray([
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DDDDDD']],
                ],
            ]);
        }

        $sheet->setAutoFilter('A1:J1');
        $sheet->freezePane('A2');
        $sheet->getRowDimension(1)->setRowHeight(22);

        return [];
    }
}