<?php
session_start();
include "../../config/db.php";

// pastikan admin login
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$id = intval($_GET['id'] ?? 0);

// Ambil data konsultasi
$q = mysqli_query($conn, "SELECT * FROM konsultasi WHERE id = $id");
$data = mysqli_fetch_assoc($q);

if (!$data) {
    die("Data tidak ditemukan.");
}

$jawaban = json_decode($data['jawaban_json'], true);
$posterior = json_decode($data['posterior_json'], true);

// Ambil semua penyakit
$penyakit_q = mysqli_query($conn, "SELECT * FROM penyakit ORDER BY id_penyakit ASC");
$penyakit = [];
while ($p = mysqli_fetch_assoc($penyakit_q)) {
    $penyakit[$p['id_penyakit']] = $p['nama'];
}

// Ambil semua gejala
$gejala_q = mysqli_query($conn, "SELECT * FROM gejala2");
$gejala = [];
while ($g = mysqli_fetch_assoc($gejala_q)) {
    $gejala[$g['id_gejala']] = $g['teks'];
}

// urut posterior descending
arsort($posterior);

// penyakit utama
$top_id = array_key_first($posterior);
$top_name = $penyakit[$top_id] ?? "Tidak diketahui";
$top_percent = round($posterior[$top_id] * 100, 2);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Diagnosis | Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #4361ee;
            --secondary: #7209b7;
            --bg: #f8fafc;
            --card-bg: #ffffff;
            --text-main: #1e293b;
            --glass: rgba(255, 255, 255, 0.8);
        }

        [data-theme="dark"] {
            --bg: #0f172a;
            --card-bg: #1e293b;
            --text-main: #f1f5f9;
            --glass: rgba(30, 41, 59, 0.8);
        }

        body { 
            background: var(--bg); 
            color: var(--text-main); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: all 0.3s ease;
        }

        /* Hero Section */
        .hero-diagnosis {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 30px;
            padding: 40px;
            color: white;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(67, 97, 238, 0.2);
            z-index: 1;
        }

        .hero-diagnosis::before {
            content: "";
            position: absolute;
            top: -50px; right: -50px;
            width: 200px; height: 200px;
            background: rgba(255,255,255,0.1);
            border-radius: 50%;
            z-index: -1;
        }

        /* Glass Card */
        .glass-card {
            background: var(--glass);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 25px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        }

        /* Table Styling */
        .custom-table { border-collapse: separate; border-spacing: 0 10px; }
        .custom-table tr { background: var(--card-bg); box-shadow: 0 4px 10px rgba(0,0,0,0.02); transition: 0.3s; }
        .custom-table tr:hover { transform: translateY(-3px); box-shadow: 0 8px 15px rgba(0,0,0,0.05); }
        .custom-table td { padding: 18px; border: none; }
        .custom-table td:first-child { border-radius: 15px 0 0 15px; }
        .custom-table td:last-child { border-radius: 0 15px 15px 0; }

        /* Progress Bar Custom */
        .progress { height: 8px; background: rgba(0,0,0,0.05); border-radius: 10px; }
        [data-theme="dark"] .progress { background: rgba(255,255,255,0.1); }
        .progress-bar { background: linear-gradient(90deg, var(--primary), var(--secondary)); }

        /* Info Pill */
        .info-item {
            background: rgba(67, 97, 238, 0.05);
            padding: 15px;
            border-radius: 15px;
            border-left: 4px solid var(--primary);
        }

        .btn-premium { border-radius: 12px; padding: 10px 24px; font-weight: 600; transition: 0.3s; }
        .btn-premium:hover { transform: translateY(-2px); }
    </style>
</head>
<body class="py-5">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <a href="index.php" class="btn btn-light btn-premium shadow-sm">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
        <a href="cetak.php?id=<?= $id ?>" target="_blank" class="btn btn-dark btn-premium shadow-sm">
            <i class="bi bi-file-earmark-pdf me-2"></i> Cetak PDF
        </a>
    </div>

    <div class="hero-diagnosis mb-5">
        <div class="row align-items-center">
            <div class="col-md-8">
                <span class="badge bg-white text-primary rounded-pill px-3 py-2 mb-3 fw-bold">HASIL UTAMA</span>
                <h1 class="display-5 fw-800 mb-2"><?= htmlspecialchars($top_name) ?></h1>
                <p class="opacity-75 fs-5">Sistem mengidentifikasi indikasi penyakit ini berdasarkan gejala yang dimasukkan.</p>
            </div>
            <div class="col-md-4 text-md-end text-center mt-4 mt-md-0">
                <div class="d-inline-block p-4 rounded-circle border border-4 border-white border-opacity-25">
                    <h2 class="display-4 fw-800 m-0"><?= $top_percent ?>%</h2>
                    <small class="fw-bold text-uppercase" style="letter-spacing: 1px;">Keyakinan</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="glass-card h-100">
                <h5 class="fw-bold mb-4"><i class="bi bi-info-circle me-2 text-primary"></i>Data Konsultasi</h5>
                
                <div class="info-item mb-3">
                    <small class="text-secondary d-block">Nama Pemilik</small>
                    <span class="fw-bold fs-5 text-primary"><?= htmlspecialchars($data['user_name'] ?: 'Guest Account') ?></span>
                </div>

                <div class="info-item mb-3">
                    <small class="text-secondary d-block">Alamat Email</small>
                    <span class="fw-bold fs-6"><?= htmlspecialchars($data['email'] ?: '-') ?></span>
                </div>
                
                <div class="info-item mb-5">
                    <small class="text-secondary d-block">Waktu Sesi</small>
                    <span class="fw-bold fs-6"><?= date('d M Y, H:i', strtotime($data['tanggal'])) ?> WIB</span>
                </div>

                <h5 class="fw-bold mb-4"><i class="bi bi-graph-up-arrow me-2 text-primary"></i>Distribusi Probabilitas</h5>
                <?php 
                $total_p = 0;
                foreach ($posterior as $pid => $p): 
                    $pr = round($p * 100, 2);
                    $total_p += $pr;
                ?>
                <div class="mb-4">
                    <div class="d-flex justify-content-between mb-1">
                        <small class="fw-bold"><?= htmlspecialchars($penyakit[$pid] ?? "N/A") ?></small>
                        <small class="fw-bold text-primary"><?= $pr ?>%</small>
                    </div>
                    <div class="progress">
                        <div class="progress-bar" style="width: <?= $pr ?>%"></div>
                    </div>
                </div>
                <?php endforeach; ?>

                <div class="mt-5 p-3 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-10 text-center">
                    <span class="text-uppercase small fw-800 text-secondary" style="letter-spacing: 1px;">Total Akurasi Sistem</span>
                    <h3 class="fw-800 text-primary mb-0"><?= round($total_p, 2) ?>%</h3>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="glass-card h-100">
                <h5 class="fw-bold mb-4"><i class="bi bi-clipboard-check me-2 text-primary"></i>Detail Jawaban Pengguna</h5>
                <div class="table-responsive">
                    <table class="table custom-table align-middle">
                        <thead>
                            <tr class="text-secondary small fw-bold">
                                <th class="ps-4">No</th>
                                <th>Gejala yang Diobservasi</th>
                                <th class="text-center">Respon</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no=1; foreach ($jawaban as $gid => $ans): ?>
                            <tr>
                                <td class="ps-4 fw-bold text-primary opacity-50"><?= $no++ ?></td>
                                <td class="fw-semibold"><?= htmlspecialchars($gejala[$gid] ?? "Gejala tidak ditemukan") ?></td>
                                <td class="text-center">
                                    <?php if(strtoupper($ans) == "YA"): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-3 py-2">
                                            <i class="bi bi-check-circle-fill me-1"></i> YA
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 rounded-pill px-3 py-2">
                                            <i class="bi bi-x-circle me-1"></i> TIDAK
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Memuat preferensi Dark Mode dari sistem/dashboard
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    }
</script>

</body>
</html>