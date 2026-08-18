<?php

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

$spreadsheet = new Spreadsheet();
$sheet = $spreadsheet->getActiveSheet();
$sheet->setTitle('Laporan Keuangan');

$sheet->setCellValue('A1', 'Laporan Keuangan PrintLab');
$sheet->mergeCells('A1:D1');
$sheet->getStyle('A1')->getFont()->setBold(true)->setSize(14);
$sheet->getStyle('A1')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('A2', 'Periode: ' . date('d/m/Y', strtotime($data['tanggal_awal'])) . ' - ' . date('d/m/Y', strtotime($data['tanggal_akhir'])));
$sheet->mergeCells('A2:D2');
$sheet->getStyle('A2')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

$sheet->setCellValue('A4', 'Total Pemasukan');
$sheet->setCellValue('B4', $data['summary']['total_pemasukan']);
$sheet->setCellValue('A5', 'Total Pengeluaran');
$sheet->setCellValue('B5', $data['summary']['total_pengeluaran']);
$sheet->setCellValue('A6', 'Laba / Rugi');
$sheet->setCellValue('B6', $data['summary']['laba_rugi']);
$sheet->getStyle('A6:B6')->getFont()->setBold(true);
$sheet->getStyle('B4:B6')->getNumberFormat()->setFormatCode('#,##0');

// Header tabel — pakai fromArray(), tidak ada lagi $col++
$headerRow = 8;
$header = ['Tanggal', 'Keterangan', 'Tipe', 'Jumlah (Rp)'];
$sheet->fromArray($header, null, 'A' . $headerRow);
$sheet->getStyle('A' . $headerRow . ':D' . $headerRow)->getFont()->setBold(true);
$sheet->getStyle('A' . $headerRow . ':D' . $headerRow)->getFill()
    ->setFillType(Fill::FILL_SOLID)->getStartColor()->setRGB('E6E6E6');

// Isi data transaksi — juga pakai fromArray() per baris
$row = $headerRow + 1;
foreach ($data['transaksi'] as $t) {
    $rowData = [
        date('d-m-Y H:i', strtotime($t['tanggal'])),
        $t['keterangan'],
        ucfirst($t['tipe']),
        $t['jumlah'],
    ];
    $sheet->fromArray($rowData, null, 'A' . $row);
    $row++;
}
$sheet->getStyle('D' . ($headerRow + 1) . ':D' . ($row - 1))->getNumberFormat()->setFormatCode('#,##0');

foreach (range('A', 'D') as $c) {
    $sheet->getColumnDimension($c)->setAutoSize(true);
}

$filename = 'Laporan_Keuangan_' . $data['tanggal_awal'] . '_sd_' . $data['tanggal_akhir'] . '.xlsx';

// Jaring pengaman: buang output nyasar apa pun yang mungkin sudah kepancing sebelum ini
if (ob_get_length()) {
    ob_clean();
}

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Cache-Control: max-age=0');

$writer = new Xlsx($spreadsheet);
$writer->save('php://output');
exit;