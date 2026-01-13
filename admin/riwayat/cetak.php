<?php
ob_start(); // Mencegah error layar putih
session_start();
date_default_timezone_set("Asia/Jakarta");

require "../../config/db.php";
require "../../library/fpdf.php";

if (!isset($_GET['id'])) {
    die("ID tidak valid.");
}

$id = intval($_GET['id']);

// Ambil data konsultasi
$q = mysqli_query($conn, "SELECT * FROM konsultasi WHERE id = $id");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    die("Data tidak ditemukan");
}

$jawaban    = json_decode($data['jawaban_json'], true);
$posterior  = json_decode($data['posterior_json'], true);

// Ambil penyakit
$penyakit = [];
$qp = mysqli_query($conn, "SELECT * FROM penyakit");
while ($p = mysqli_fetch_assoc($qp)) {
    $penyakit[$p['id_penyakit']] = $p;
}

// Ambil gejala
$gejala = [];
$qg = mysqli_query($conn, "SELECT * FROM gejala2 ORDER BY id_gejala ASC");
while ($g = mysqli_fetch_assoc($qg)) {
    $gejala[$g['id_gejala']] = $g['teks'];
}

arsort($posterior);
$top_id   = array_key_first($posterior);
$top_name = $penyakit[$top_id]['nama'];
$top_prob = number_format($posterior[$top_id] * 100, 2);
$top_desc = $penyakit[$top_id]['deskripsi'];

/* ============================================================
   PDF SETUP
============================================================ */
$pdf = new FPDF('P','mm','A4');
$pdf->SetMargins(15, 15, 15);
$pdf->SetAutoPageBreak(true, 30); 
$pdf->AddPage();

/* --- HEADER SLIM (SAMA SEPERTI USER - TANPA FOTO) --- */
$pdf->SetFillColor(6, 11, 24);
$pdf->Rect(0, 0, 210, 30, 'F'); 

$pdf->SetTextColor(255, 255, 255);
$pdf->SetFont('Arial', 'B', 18);
$pdf->SetXY(15, 8);
$pdf->Cell(0, 8, 'CHICKEN-EXPERT | ADMIN LOG', 0, 1);

$pdf->SetFont('Arial', '', 9);
$pdf->SetTextColor(160, 160, 160);
$pdf->SetX(15);
$pdf->Cell(0, 5, 'Laporan Lengkap Audit Diagnosa Sistem Pakar', 0, 0);

// Info di Kanan Header
$pdf->SetTextColor(200, 200, 200);
$pdf->SetXY(130, 8);
$pdf->SetFont('Arial', '', 8);
$pdf->Cell(65, 4, 'Jl. Kehatimu No. 18, Binjai', 0, 1, 'R');
$pdf->SetX(130);
$pdf->Cell(65, 4, 'Laporan Internal Database', 0, 1, 'R');

/* --- INFO IDENTITAS --- */
$pdf->Ln(15);
$pdf->SetTextColor(50, 50, 50);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetX(15);
$pdf->Cell(35, 6, 'NAMA PENGGUNA', 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(65, 6, ': ' . strtoupper($data['user_name']), 0, 0);

$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(30, 6, 'ID KONSULTASI', 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 6, ': #' . $data['id'], 0, 1);

// --- TAMBAHKAN BARIS EMAIL DI SINI ---
$pdf->SetX(15);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(35, 6, 'EMAIL PENGGUNA', 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 6, ': ' . ($data['email'] ?: '-'), 0, 1);
// -------------------------------------

$pdf->SetX(15);
$pdf->SetFont('Arial', 'B', 9);
$pdf->Cell(35, 6, 'TANGGAL INPUT', 0, 0);
$pdf->SetFont('Arial', '', 9);
$pdf->Cell(0, 6, ': ' . date('d F Y, H:i', strtotime($data['tanggal'])), 0, 1);

$pdf->SetDrawColor(220, 220, 220);
$pdf->Line(15, $pdf->GetY()+2, 195, $pdf->GetY()+2);

/* --- RINGKASAN HASIL (BOX TERTINGGI) --- */
$pdf->Ln(8);
$pdf->SetFillColor(245, 247, 250);
$pdf->Rect(15, $pdf->GetY(), 180, 25, 'F');
$pdf->SetXY(20, $pdf->GetY()+4);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetTextColor(99, 102, 241);
$pdf->Cell(0, 5, 'DIAGNOSA UTAMA TERDETEKSI:', 0, 1);
$pdf->SetX(20);
$pdf->SetFont('Arial', 'B', 14);
$pdf->SetTextColor(20, 20, 20);
$pdf->Cell(0, 10, strtoupper($top_name) . " (".$top_prob."%)", 0, 1);

/* --- TABEL JAWABAN LENGKAP (YA & TIDAK) --- */
$pdf->Ln(12);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetTextColor(20, 20, 20);
$pdf->Cell(0, 8, 'DATA JAWABAN GEJALA', 0, 1);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(241, 245, 249);
$pdf->Cell(140, 8, ' Nama Gejala', 1, 0, 'L', true);
$pdf->Cell(40, 8, 'Jawaban', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 8.5);
foreach ($gejala as $gid => $teks) {
    if ($pdf->GetY() > 265) $pdf->AddPage();
    $ans = isset($jawaban[$gid]) ? strtoupper($jawaban[$gid]) : "-";
    
    // Warnai Merah jika YA untuk membantu admin melihat indikasi
    if($ans == "YA") $pdf->SetTextColor(185, 28, 28);
    else $pdf->SetTextColor(30, 30, 30);

    $pdf->Cell(140, 7, ' ' . $teks, 1);
    $pdf->Cell(40, 7, $ans, 1, 1, 'C');
}

/* --- TABEL PROBABILITAS LENGKAP (POSTERIOR) --- */
$pdf->Ln(8);
$pdf->SetTextColor(20, 20, 20);
$pdf->SetFont('Arial', 'B', 10);
$pdf->Cell(0, 8, 'PERBANDINGAN PROBABILITAS (DATA NB)', 0, 1);
$pdf->SetFont('Arial', 'B', 9);
$pdf->SetFillColor(230, 245, 235);
$pdf->Cell(140, 8, ' Daftar Penyakit', 1, 0, 'L', true);
$pdf->Cell(40, 8, 'Probabilitas (%)', 1, 1, 'C', true);

$pdf->SetFont('Arial', '', 8.5);
$pdf->SetTextColor(30, 30, 30);
foreach ($posterior as $pid => $prob) {
    if ($pdf->GetY() > 265) $pdf->AddPage();
    $pdf->Cell(140, 7, ' ' . $penyakit[$pid]['nama'], 1);
    $pdf->Cell(40, 7, number_format($prob*100, 4).' %', 1, 1, 'C');
}

/* --- TANDA TANGAN (POSISI KANAN BAWAH) --- */
$pdf->Ln(15);
if ($pdf->GetY() > 230) $pdf->AddPage();
$posX = 135;
$pdf->SetFont('Arial', '', 9);
$pdf->SetX($posX);
$pdf->Cell(50, 5, 'Binjai, ' . date("d F Y"), 0, 1, 'C');

$ttdPath = "../../assets/img/ttd.png";
if (file_exists($ttdPath)) {
    $pdf->Image($ttdPath, $posX + 5, $pdf->GetY() + 1, 40); 
}

$pdf->Ln(18);
$pdf->SetFont('Arial', 'B', 10);
$pdf->SetX($posX);
$pdf->Cell(50, 5, 'drh. Doh Kyung Soo', 0, 1, 'C');
$pdf->SetFont('Arial', '', 8);
$pdf->SetX($posX);
$pdf->Cell(50, 4, 'Penanggung Jawab Medis', 0, 1, 'C');

/* --- FOOTER --- */
$pdf->SetY(-15);
$pdf->SetFont('Arial','I',7);
$pdf->SetTextColor(150,150,150);
$pdf->Cell(0,10,'Admin Audit Report - Diagnosa Ayam Kelompok2 5SIB - Halaman '.$pdf->PageNo(),0,0,'C');

ob_end_clean();
header("Content-Type: application/pdf");
header("Content-Disposition: inline; filename=\"Riwayat-Admin.pdf\"");
$pdf->Output("I", "Riwayat-Admin.pdf");
exit;
?>