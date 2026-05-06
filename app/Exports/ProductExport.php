<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ProductExport implements FromArray, WithStyles, WithTitle
{
    protected $products;

    public function __construct()
    {
        $this->products = Product::all();
    }

    public function array(): array
    {
        $data = [];
        
        // Row 1: Header Title
        $data[] = ['SWEET CAKE'];
        
        // Row 2: Subtitle
        $data[] = ['Laporan Data Produk Kue'];
        
        // Row 3: Tanggal
        $data[] = ['Tanggal Cetak: ' . date('d F Y - H:i:s')];
        
        // Row 4: Kosong
        $data[] = [''];
        
        // Row 5: Table Headers
        $data[] = ['No', 'Nama Kue', 'Harga', 'Stok', 'Deskripsi'];
        
        // Row 6+: Data
        $no = 1;
        foreach ($this->products as $product) {
            $data[] = [
                $no++,
                $product->name,
                'Rp ' . number_format($product->price, 0, ',', '.'),
                $product->stock,
                $product->description ?? '-'
            ];
        }
        
        // Footer row
        $data[] = [''];
        $data[] = ['', '', '', '', 'Dokumen ini dicetak otomatis dari Sistem Toko Kue'];
        
        return $data;
    }

    public function styles(Worksheet $sheet)
    {
        $totalRows = count($this->products) + 8; // header + subtitle + tanggal + spacer + table header + data + footer
        
        // Merge cells untuk header
        $sheet->mergeCells('A1:E1');
        $sheet->mergeCells('A2:E2');
        $sheet->mergeCells('A3:E3');
        
        // Style Header Utama
        $sheet->getStyle('A1')->applyFromArray([
            'font' => ['bold' => true, 'size' => 20, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '4A2C17']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(40);
        
        // Style Subtitle
        $sheet->getStyle('A2')->applyFromArray([
            'font' => ['italic' => true, 'size' => 12],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(2)->setRowHeight(25);
        
        // Style Tanggal
        $sheet->getStyle('A3')->applyFromArray([
            'font' => ['size' => 10, 'color' => ['rgb' => '888888']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
        ]);
        $sheet->getRowDimension(3)->setRowHeight(20);
        
        // Style Table Header (Row 5)
        $sheet->getStyle('A5:E5')->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => 'D48C66']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
        ]);
        $sheet->getRowDimension(5)->setRowHeight(25);
        
        // Style Data Rows (6 sampai before footer)
        $lastDataRow = $totalRows - 2;
        for ($row = 6; $row <= $lastDataRow; $row++) {
            $bgColor = ($row % 2 == 0) ? 'F9F9F9' : 'FFFFFF';
            $sheet->getStyle('A' . $row . ':E' . $row)->applyFromArray([
                'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'DDDDDD']]],
                'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgColor]],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(20);
            
            // Alignment
            $sheet->getStyle('A' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
            $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
        }
        
        // Style Footer
        $sheet->mergeCells('A' . ($totalRows-1) . ':E' . ($totalRows-1));
        $sheet->getStyle('A' . $totalRows)->applyFromArray([
            'font' => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '999999']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_RIGHT],
        ]);
        
        // Column Widths
        $sheet->getColumnDimension('A')->setWidth(5);
        $sheet->getColumnDimension('B')->setWidth(30);
        $sheet->getColumnDimension('C')->setWidth(18);
        $sheet->getColumnDimension('D')->setWidth(10);
        $sheet->getColumnDimension('E')->setWidth(35);
        
        return [];
    }

    public function title(): string
    {
        return 'Data Produk';
    }
}