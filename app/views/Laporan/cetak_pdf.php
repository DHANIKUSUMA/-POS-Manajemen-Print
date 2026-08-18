<?php

class PDF extends \FPDF
{
    public $periodeAwal;
    public $periodeAkhir;

    function Header()
    {
        $this->SetFont('Arial', 'B', 14);
        $this->Cell(0, 10, 'Laporan Keuangan PrintLab', 0, 1, 'C');
        $this->SetFont('Arial', '', 10);
        $this->Cell(0, 5, 'Periode: ' . date('d/m/Y', strtotime($this->periodeAwal)) . ' - ' . date('d/m/Y', strtotime($this->periodeAkhir)), 0, 1, 'C');
        $this->Ln(10);
    }

    function Footer()
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Halaman ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }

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

    function TransactionTable($header, $data)
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Detail Transaksi', 0, 1);

        $this->SetFillColor(230, 230, 230);
        $this->SetFont('Arial', 'B', 10);
        $w = array(35, 85, 25, 45);
        for ($i = 0; $i < count($header); $i++) {
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', true);
        }
        $this->Ln();

        $this->SetFont('Arial', '', 10);
        foreach ($data as $row) {
            $this->Cell($w[0], 6, date('d-m-Y H:i', strtotime($row['tanggal'])), 'LR');
            $this->Cell($w[1], 6, $row['keterangan'], 'LR');
            $this->Cell($w[2], 6, ucfirst($row['tipe']), 'LR');
            $this->Cell($w[3], 6, number_format($row['jumlah'], 0, ',', '.'), 'LR', 0, 'R');
            $this->Ln();
        }
        $this->Cell(array_sum($w), 0, '', 'T');
    }
}

$pdf = new PDF('P', 'mm', 'A4');
$pdf->periodeAwal = $data['tanggal_awal'];   // <-- set dulu SEBELUM AddPage(), karena Header() otomatis terpanggil di dalam AddPage()
$pdf->periodeAkhir = $data['tanggal_akhir'];
$pdf->AliasNbPages();
$pdf->AddPage();

$pdf->SummaryTable($data['summary']);

$header = array('Tanggal', 'Keterangan', 'Tipe', 'Jumlah (Rp)');
$pdf->TransactionTable($header, $data['transaksi']);

$pdf->Output('D', 'Laporan_Keuangan_' . $data['tanggal_awal'] . '_sd_' . $data['tanggal_akhir'] . '.pdf');
exit;

?>