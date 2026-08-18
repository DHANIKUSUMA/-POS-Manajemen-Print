<?php

// Gunakan FPDF dari vendor Composer dengan namespace-nya
class PDF extends \FPDF
{
    // Page header
    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Laporan Keuangan PrintLab', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Periode: ' . date('d/m/Y', strtotime($_GET['tanggal_awal'])) . ' - ' . date('d/m/Y', strtotime($_GET['tanggal_akhir'])), 0, 1, 'C');
        $this->Ln(10);
    }

    // Page footer
    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

    // Tabel ringkasan
    function SummaryTable($summary)
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Ringkasan Keuangan', 0, 1);

        $this->SetFont('Arial', '', 10);
        $this->Cell(50, 7, 'Total Pemasukan', 1);
        $this->Cell(0, 7, 'Rp ' . number_format($summary['total_pemasukan'], 0, ',', '.'), 1, 1);
        $this->Cell(50, 7, 'Total Pengeluaran', 1);
        $this->Cell(0, 7, 'Rp ' . number_format($summary['total_pengeluaran'], 0, ',', '.'), 1, 1);
        
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(50, 7, 'Laba / Rugi', 1);
        $this->Cell(0, 7, 'Rp ' . number_format($summary['laba_rugi'], 0, ',', '.'), 1, 1);
        $this->Ln(10);
    }

    // Tabel transaksi
    function TransactionTable($header, $data)
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Detail Transaksi', 0, 1);

        // Header
        $this->SetFillColor(230, 230, 230);
        $this->SetFont('Arial', 'B', 10);
        $w = array(35, 85, 25, 45); // Lebar kolom
        for ($i = 0; $i < count($header); $i++) {
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
        }
        $this->Ln();

        // Data
        $this->SetFont('Arial', '', 10);
        foreach ($data as $row) {
            $this->Cell($w[0], 6, date('d-m-Y H:i', strtotime($row['tanggal'])), 'LR');
            $this->Cell($w[1], 6, $row['keterangan'], 'LR');
            $this->Cell($w[2], 6, ucfirst($row['tipe']), 'LR');
            $this->Cell($w[3], 6, number_format($row['jumlah'], 0, ',', '.'), 'LR', 0, 'R');
            $this->Ln();
        }
        // Closing line
        $this->Cell(array_sum($w), 0, '', 'T');
    }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->AliasNbPages();
$pdf->AddPage();

// Tampilkan tabel ringkasan
$pdf->SummaryTable($data['summary']);

// Tampilkan tabel transaksi
$header = array('Tanggal', 'Keterangan', 'Tipe', 'Jumlah (Rp)');
$pdf->TransactionTable($header, $data['transaksi']);

$pdf->Output('D', 'Laporan_Keuangan_' . $data['tanggal_awal'] . '_sd_' . $data['tanggal_akhir'] . '.pdf');
exit;
?>