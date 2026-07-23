<?php

namespace App\Exports\Sheets;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PaymentSummarySheet implements FromArray, WithHeadings, WithTitle, WithStyles
{
    public function __construct(private array $data) {}

    public function title(): string { return 'Payments'; }

    public function headings(): array
    {
        return ['Metric', 'Value'];
    }

    public function array(): array
    {
        $p = $this->data['paymentSummary'];
        return [
            ['Total Due (GHS)',         number_format($p->total_due, 2)],
            ['Total Paid (GHS)',        number_format($p->total_paid, 2)],
            ['Total Outstanding (GHS)', number_format($p->total_outstanding, 2)],
            ['Paid Records',            $p->paid_count],
            ['Partial Records',         $p->partial_count],
            ['Pending Records',         $p->pending_count],
            ['Total Revenue (GHS)',     number_format($this->data['revenueSummary']->total_revenue, 2)],
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['argb' => 'FF8B0000']]],
        ];
    }
}