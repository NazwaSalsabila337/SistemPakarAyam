<?php
ob_start();
session_start();
date_default_timezone_set("Asia/Jakarta");
require "config/db.php";
require "library/fpdf.php";

if (!isset($_SESSION['top_penyakit'])) {
    die("Data diagnosa tidak ditemukan. Silakan konsultasi ulang.");
}

$jawaban        = $_SESSION['jawaban'] ?? [];
$top_penyakit   = $_SESSION['top_penyakit'];
$user_name      = $_SESSION['user_name'] ?? "Pengguna";
$user_email     = $_SESSION['user_email'] ?? "-"; // MENAMBAHKAN EMAIL DARI SESSION
$prob_value     = isset($top_penyakit['prob']) ? $top_penyakit['prob'] : 0;

$pdf = new FPDF('P','mm','A4');
$pdf->SetAutoPageBreak(false); 
$pdf->AddPage();

/* --- HEADER MINIMALIS & ELEGAN --- */
$pdf->SetFillColor(6, 11, 24);
$pdf->Rect(0, 0, 210, 30, 'F'); 

$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 18);
$pdf->SetXY(15, 8);
$pdf->Cell(0, 8, 'CHICKEN-EXPERT', 0, 1); // Nama sistem

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(160, 160, 160);
$pdf->SetX(15);
$pdf->Cell(0, 5, 'Laporan Diagnosa Kesehatan Ayam Digital', 0, 0);

$pdf->SetTextColor(200, 200, 200);
$pdf->SetXY(130, 8);
$pdf->SetFont('Arial', '', 8);
$pdf->Cell(65, 4, 'Jl. Kehatimu No. 18, Binjai', 0, 1, 'R');
$pdf->SetX(130);
$pdf->Cell(65, 4, 'Telp: (021) 8899-1122', 0, 1, 'R');

/* --- INFO IDENTITAS (DENGAN EMAIL) --- */
$pdf->Ln(15);
$pdf->SetTextColor(50, 50, 50);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetX(15);
$pdf->Cell(30, 6, 'PEMILIK', 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(60, 6, ': ' . strtoupper($user_name), 0, 0);

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(30, 6, 'TANGGAL', 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 6, ': ' . date("d/m/Y H:i"), 0, 1);

// BARIS EMAIL TAMBAHAN
$pdf->SetX(15);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(30, 6, 'EMAIL', 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(60, 6, ': ' . $user_email, 0, 1); 

$pdf->SetDrawColor(220, 220, 220);
$pdf->Line(15, $pdf->GetY()+2, 195, $pdf->GetY()+2);

/* --- HASIL UTAMA --- */
$pdf->Ln(8);
$pdf->SetFillColor(245, 247, 250);
$pdf->Rect(15, $pdf->GetY(), 180, 30, 'F');
$pdf->SetXY(20, $pdf->GetY()+4);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetTextColor(99, 102, 241);
$pdf->Cell(0, 5, 'HASIL ANALISIS METODE NAIVE BAYES:', 0, 1);
$pdf->SetX(20);
$pdf->SetFont('Arial', 'B', 18);
$pdf->SetTextColor(20, 20, 20);
$pdf->Cell(0, 10, strtoupper($top_penyakit['nama']), 0, 1);
$pdf->SetX(20);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetTextColor(16, 185, 129);
$pdf->Cell(0, 5, 'TINGKAT KEYAKINAN (POSTERIOR): ' . number_format($prob_value * 100, 2) . '%', 0, 1);

/* --- DESKRIPSI --- */
$pdf->Ln(10);
$pdf->SetX(15);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(20, 20, 20);
$pdf->Cell(0, 8, 'INTERPRETASI MEDIS', 0, 1);
$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(60, 60, 60);
$pdf->MultiCell(180, 5, $top_penyakit['deskripsi'], 0, 'J');

/* --- TABEL GEJALA POSITIF --- */
$pdf->Ln(6);
$pdf->SetX(15);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(20, 20, 20);
$pdf->Cell(0, 8, 'GEJALA POSITIF YANG DITEMUKAN', 0, 1);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(241, 245, 249);
$pdf->Cell(140, 8, ' Indikasi Gejala', 1, 0, 'L', true);
$pdf->Cell(40, 8, 'Status', 1, 1, 'C', true);
$pdf->SetFont('Arial', '', 8.5);

$q = mysqli_query($conn, "SELECT id_gejala, teks FROM gejala2 ORDER BY id_gejala ASC");
while ($r = mysqli_fetch_assoc($q)) {
    $idg = $r['id_gejala'];
    if(isset($jawaban[$idg]) && (strtoupper($jawaban[$idg]) == "YA" || $jawaban[$idg] == "YES")) {
        $pdf->SetX(15);
        $pdf->Cell(140, 7, ' ' . $r['teks'], 1);
        $pdf->SetTextColor(185, 28, 28);
        $pdf->Cell(40, 7, 'POSITIF', 1, 1, 'C');
        $pdf->SetTextColor(30, 30, 30);
    }
}

/* --- TANDA TANGAN --- */
$current_y = $pdf->GetY() + 15;
$posX = 135;
$pdf->SetFont('Arial', '', 9);
$pdf->SetXY($posX, $current_y);
$pdf->Cell(50, 5, 'Binjai, ' . date("d F Y"), 0, 1, 'C');

$ttdPath = "assets/img/ttd.png";
if (file_exists($ttdPath)) {
    $pdf->Image($ttdPath, $posX + 5, $pdf->GetY() + 2, 40); 
}

$pdf->Ln(20);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetX($posX);
$pdf->Cell(50, 5, 'drh. Doh Kyung Soo', 0, 1, 'C');
$pdf->SetFont('Arial', '', 8);
$pdf->SetX($posX);
$pdf->Cell(50, 4, 'Dokter Hewan Penanggung Jawab', 0, 1, 'C');

/* --- FOOTER --- */
$pdf->SetY(280);
$pdf->SetFont('Arial','I',7);
$pdf->SetTextColor(150,150,150);
$pdf->Cell(0,5,'Laporan ini sah diterbitkan secara elektronik oleh Kelompok 2 5SIB - Data ID: ' . ($_SESSION['last_id_konsultasi'] ?? 'N/A'),0,0,'C');

ob_end_clean();
$pdf->Output("I", "Laporan_Diagnosa_" . $user_name . ".pdf");
exit;
?>