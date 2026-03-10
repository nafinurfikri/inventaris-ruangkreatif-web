<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Kategori;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::orderBy('nama')->get();
        return view('export.index', compact('kategoris'));
    }

    public function preview(Request $request)
    {
        $query = Barang::with('kategori');

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $total = $query->count();
        $preview = $query->limit(5)->get();

        return response()->json([
            'total' => $total,
            'preview' => $preview->map(fn ($b) => [
                'id_barang' => $b->id_barang,
                'nama' => $b->nama,
                'kategori' => $b->kategori->nama,
                'kondisi' => $b->kondisi,
            ]),
        ]);
    }

    public function download(Request $request)
    {
        $query = Barang::with('kategori');

        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        if ($request->filled('kondisi')) {
            $query->where('kondisi', $request->kondisi);
        }

        $barangs = $query->orderBy('id_barang')->get();

        $kategoriLabel = 'Semua Kategori';
        if ($request->filled('kategori_id')) {
            $kat = Kategori::find($request->kategori_id);
            $kategoriLabel = $kat ? $kat->nama : 'Semua Kategori';
        }
        $kondisiLabel = $request->filled('kondisi') ? $request->kondisi : 'Semua Kondisi';

        $filename = 'Inventaris_Ruang_Kreatif_' . now()->format('Y-m-d') . '.xlsx';

        // Build spreadsheet using PhpSpreadsheet (included with maatwebsite/excel)
        $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Inventaris');

        // Header info
        $sheet->setCellValue('A1', 'INVENTARIS RUANG KREATIF');
        $sheet->setCellValue('A2', 'Tanggal Unduh: ' . now()->format('d F Y, H:i'));
        $sheet->setCellValue('A3', "Filter: {$kategoriLabel} | {$kondisiLabel}");
        $sheet->setCellValue('A4', "Total: {$barangs->count()} Barang");

        // Style header
        $sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
        $sheet->getStyle('A2:A4')->getFont()->setSize(10)->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF666666'));

        // Column headers
        $row = 6;
        $headers = ['No', 'ID Barang', 'Nama', 'Kategori', 'Spesifikasi', 'Keterangan', 'Kondisi'];
        foreach ($headers as $col => $header) {
            $cell = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($col + 1) . $row;
            $sheet->setCellValue($cell, $header);
        }
        $headerRange = "A{$row}:G{$row}";
        $sheet->getStyle($headerRange)->getFont()->setBold(true);
        $sheet->getStyle($headerRange)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)
            ->getStartColor()->setRGB('E5E7EB');
        $sheet->getStyle($headerRange)->getBorders()->getAllBorders()
            ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

        // Data rows
        $no = 1;
        foreach ($barangs as $barang) {
            $row++;
            $sheet->setCellValue("A{$row}", $no);
            $sheet->setCellValue("B{$row}", $barang->id_barang);
            $sheet->setCellValue("C{$row}", $barang->nama);
            $sheet->setCellValue("D{$row}", $barang->kategori->nama);
            $sheet->setCellValue("E{$row}", $barang->spesifikasi);
            $sheet->setCellValue("F{$row}", $barang->keterangan ?? '-');
            $sheet->setCellValue("G{$row}", $barang->kondisi);

            $sheet->getStyle("A{$row}:G{$row}")->getBorders()->getAllBorders()
                ->setBorderStyle(\PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN);

            $no++;
        }

        // Auto-width columns
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Download
        $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
        $tempFile = tempnam(sys_get_temp_dir(), 'export_');
        $writer->save($tempFile);

        return response()->download($tempFile, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
