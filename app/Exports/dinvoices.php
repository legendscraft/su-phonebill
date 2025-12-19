<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class dinvoices implements FromArray, WithEvents, WithStyles, WithTitle
{
    protected $invoices;
    protected $sumtotal;
    protected $titles;
    protected $headers;

    public function __construct($invoices, $sumtotal, $titles, $headers)
    {
        $this->invoices = $invoices;
        $this->sumtotal = $sumtotal;
        $this->titles = $titles;
        $this->headers = $headers;
    }

    public function array(): array
    {
        $data = [];

        // Add titles
        foreach ($this->titles as $title) {
            $data[] = [$title];
        }

        // Add headers
        $data[] = $this->headers;

        // Add invoices
        foreach ($this->invoices as $index => $invoice) {
            $data[] = [
                $index + 1,
                $invoice['name'],
                $invoice['user_call_count'],
                $invoice['user_call_duration'],
                $invoice['user_amount']
            ];
        }

        // Add totals
        $data[] = ['', 'TOTAL INVOICE AMOUNT', '', '', $this->sumtotal];

        return $data;
    }

    public function title(): string
    {
        return 'TELEPHONE BILL';
    }

    public function styles(Worksheet $sheet)
    {
        $sheet->getStyle('A1:E1')->getFont()->setBold(true);
        $sheet->getStyle('A2:E2')->getFont()->setBold(true);
        $sheet->getStyle('A' . ($sheet->getHighestRow()) . ':E' . ($sheet->getHighestRow()))
            ->getFont()->setBold(true);

        $sheet->getStyle('A1:E' . ($sheet->getHighestRow()))->applyFromArray([
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical'   => Alignment::VERTICAL_CENTER,
            ],
        ]);

        // Merge cells for title
        $sheet->mergeCells('A1:E1');
        $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

        // Set height of rows
        $sheet->getRowDimension(1)->setRowHeight(20);
        $sheet->getRowDimension(2)->setRowHeight(20);
        $sheet->getRowDimension($sheet->getHighestRow())->setRowHeight(20);
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();

                // Set auto size
                foreach (range('A', 'E') as $columnID) {
                    $sheet->getColumnDimension($columnID)->setAutoSize(true);
                }

                // Apply bold formatting to specific cells
                $sheet->getStyle('A1:E1')->getFont()->setBold(true);
                $sheet->getStyle('A2:E2')->getFont()->setBold(true);
                $sheet->getStyle('A' . ($sheet->getHighestRow()) . ':E' . ($sheet->getHighestRow()))
                    ->getFont()->setBold(true);

                // Merge cells for title
                $sheet->mergeCells('A1:E1');
                $sheet->getStyle('A1')->getAlignment()->setHorizontal('center');

                // Set height of rows
                $sheet->getRowDimension(1)->setRowHeight(20);
                $sheet->getRowDimension(2)->setRowHeight(20);
                $sheet->getRowDimension($sheet->getHighestRow())->setRowHeight(20);
            },
        ];
    }
}
