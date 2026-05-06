<?php

namespace App\Exports;

use App\Models\Sale;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class SaleExport implements FromArray, WithStyles, WithTitle
{
    protected $sales;

    public function __construct()
    {
        $this->sales = Sale::with('product')->orderBy('sale_date', 'desc')->get();
    }

    public function array(): array
    {
        $data = [];
        
        // Row 1: Header
        $data[] = ['SWEET CAKE'];
        
        // Row 2: Subtitle
        $data[] = ['Laporan Riwayat Penjualan'];
        
        // Row 3: Tanggal
        $data[] = ['Tanggal Cetak: ' . date('d F Y - H:i:s')];
        
        // Row 4: Summary
        $totalPendapatan = $this->sales->sum('total_price');
        $data[] = ['Total Transaksi: ' . $this->sales->count() . ' | Total Pendapatan: Rp ' . number_format($totalPendapatan, 0, ',', '.')];
        
        // Row 5: Kosong
        $data[] = [''];
        
        // Row 6: Table Headers
        $data[] = ['No', 'Pelanggan', 'Kue', 'Qty', 'Harga Satuan', 'Total'];
        
        // Row 7+: Data
        $no = 1;
        foreach ($this->sales as $sale) {
            $data[] = [
                $no++,
                $sale->customer_name ?? 'Umum',
                $sale->product->name,
                $sale->quantity,
                'Rp ' . number_format($sale->product->price, 0, ',', '.'),
                'Rp ' . number_format($sale->total_price, 0, ',', '.')
            ];
        }
        
        // Footer
        $data[] = [''];
        $data[] = ['', '', '', '', '', 'Dokumen ini dicetak otomatis dari Sistem Toko Kue'];
        
        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        $totalRows = count($this->sales) + 10;
        
        // Merge headers
        $sheet->mergeCells('A1:F1');
        $sheet->mergeCells('A2:F2');
        $sheet->mergeCells('A3:F3');
        $sheet->mergeCells('A4:F4');
        
        // Style Header
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 20, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4A2C17']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(40);
        
        // Subtitle
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 12],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(25);
        
        // Tanggal
        $sheet->getStyle('A3')->applyFromArray([
            'font' => ['size' => 10, 'color' => ['rgb' => '888888']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
        ]);
        $sheet->getRowDimension(3)->setRowHeight(20);
        
        // Summary Box
        $sheet->getStyle('A4')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '2E7D32']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        $sheet->getRowDimension(4)->setRowHeight(28);
        
        // Table Header
        $sheet->getStyle('A6:F6')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D48C66']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        $sheet->getRowDimension(6)->setRowHeight(25);
        
        // Data Rows
        $lastDataRow = $totalRows - 2;
        for ($row = 7; $row <= $lastDataRow; $row++) {
            $bgColor = ($row % 2 == 0) ? 'F9F9F9' : 'FFFFFF';
            $sheet->getStyle('A' . $row . ':F' . $row)->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DDDDDD']]],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(20);
            
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('F' . $row)->applyFromArray([
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
                'font' => ['bold' => true, 'color' => ['rgb' => '2E7D32']],
            ]);
        }
        
        // Footer
        $sheet->mergeCells('A' . ($totalRows-1) . ':F' . ($totalRows-1));
        $sheet->getStyle('A' . $totalRows)->applyFromArray([
            'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '999999']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
        ]);
        
        // Column Widths
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(25);
        $sheet->getColumnDimension('C')->setWidth(30);
        $sheet->getColumnDimension('D')->setWidth(8);
        $sheet->getColumnDimension('E')->setWidth(18);
        $sheet->getColumnDimension('F')->setWidth(20);
        
        return [];
    }

    public function title(): string
    {
        return 'Penjualan';
    }
}