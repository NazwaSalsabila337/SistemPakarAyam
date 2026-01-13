<?php
session_start();
require "config/db.php";

if (!isset($_SESSION['jawaban']) || !is_array($_SESSION['jawaban']) || count($_SESSION['jawaban']) == 0) {
    header("Location: konsultasi.php");
    exit;
}

$jawaban = $_SESSION['jawaban'];
$user_name = isset($_SESSION['user_name']) ? trim($_SESSION['user_name']) : "Pengguna";

// --- LOGIKA PERHITUNGAN  ---

// Tahap 1: Mengmabil data penyakit
$penyakit_q = mysqli_query($conn, "SELECT id_penyakit, nama, deskripsi FROM penyakit ORDER BY id_penyakit ASC");
$penyakit_list = [];
while ($r = mysqli_fetch_assoc($penyakit_q)) {
    $penyakit_list[$r['id_penyakit']] = $r;
}

// Tahap 2: Menghitung Probalitas Prior P(Hi)
// Mengambil jumlah data per kelas (Hi) dan total seluruh data (N)
$totals = [];
$grand_total = 0;
$q = mysqli_query($conn, "SELECT id_penyakit, Hi FROM kelas_count");
while ($row = mysqli_fetch_assoc($q)) {
    $totals[$row['id_penyakit']] = intval($row['Hi']);
    $grand_total += intval($row['Hi']); // Ini adalah 'N' atau total seluruh sampel N:80
}

$priors = [];
if ($grand_total > 0) {
    // Rumus: P(Hi) = Jumlah Data Penyakit Hi / Total Data
    foreach ($totals as $idp => $t) $priors[$idp] = $t / $grand_total;
} else {
    // Jika data kosong, prior dibagi rata
    $n = count($penyakit_list);
    foreach ($penyakit_list as $idp => $p) $priors[$idp] = 1 / $n;
}

// Mengambil daftar semua gejala yang ada di sistem
$all_gejala_q = mysqli_query($conn, "SELECT id_gejala FROM gejala2 WHERE status=1 ORDER BY id_gejala ASC");
$all_gejala = [];
while ($g = mysqli_fetch_assoc($all_gejala_q)) $all_gejala[] = intval($g['id_gejala']);

// Tahap 3 & 4 : Menghitung Likelihood & Skor Akhir
$log_scores = [];
$stmt = mysqli_prepare($conn, "SELECT jumlah FROM training_counts WHERE id_penyakit = ? AND id_gejala = ?");
foreach ($penyakit_list as $idp => $pinfo) {
    $Hi = $totals[$idp] ?? 0;

    // Memulai skor dengan Logaritma dari Prior untuk menjaga presisi angka
    $logscore = log(max($priors[$idp], 1e-12));
    foreach ($all_gejala as $idg) {
        mysqli_stmt_bind_param($stmt, "ii", $idp, $idg);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $row = mysqli_fetch_assoc($res);
        $count = $row ? intval($row['jumlah']) : 0;

        // MENGHITUNG LIKELIHOOD P(Ej|Hi) dengan Laplace Smoothing
        // Rumus: (𝐽𝑢𝑚𝑙𝑎ℎ 𝐾𝑒𝑚𝑢𝑛𝑐𝑢𝑙𝑎𝑛 𝐺𝑖 𝑝𝑎𝑑𝑎 𝐻i + 1) / (Jumlah data Hi + 2)
        $p_e_given_hi = ($count + 1) / ($Hi + 2);

        // Membatasi angka agar tidak terjadi error pembagian nol
        $p_e_given_hi = min(max($p_e_given_hi, 1e-12), 1 - 1e-12);

        // Hanya menghitung gejala yang dijawab oleh user (Evidence)
        // Jika gejala="YA", kalikan skor dengan Likelihood
        if (isset($jawaban[$idg])) {
            $is_yes = in_array(strtoupper(trim($jawaban[$idg])), ["YA","YES","Y"]);
            $logscore += $is_yes ? log($p_e_given_hi) : log(1-$p_e_given_hi);
        }
    }
    $log_scores[$idp] = $logscore;
}
mysqli_stmt_close($stmt);

// Tahap 5 & 6 : Menghitung Probalitas Posterior (P(Hi|E))
// Mengubah kembali nilai Log ke angka desimal biasa
$posteriors = [];
$maxlog = max($log_scores);
$sum = 0;
foreach ($log_scores as $idp => $ls) {
    $v = exp($ls - $maxlog); // Menghitung skor akhir tiap penyakit
    $temp[$idp] = $v;
    $sum += $v; // Menghitung P(E) atau total skor penyakit
}

// Menghitung persentase akhir (Posterior)
// Rumus: P(Hi|E) = Skor (Hi) / Total Skor Seluruh Penyakit
foreach ($temp as $idp => $v) $posteriors[$idp] = $v / max($sum,1e-12);

// Mengurutkan hasil dari persentase tertinggi ke terendah
arsort($posteriors);
$top_id = array_key_first($posteriors);
$top_prob = $posteriors[$top_id];
$top_penyakit = $penyakit_list[$top_id];

// Simpan History & Session
$_SESSION['posterior'] = $posteriors;
$_SESSION['top_penyakit'] = ["nama" => $top_penyakit['nama'], "deskripsi" => $top_penyakit['deskripsi'], "prob" => $top_prob];

$jawaban_json   = json_encode($jawaban, JSON_UNESCAPED_UNICODE);
$posterior_json = json_encode($posteriors, JSON_UNESCAPED_UNICODE);
$summary         = $top_penyakit['nama'] . " (" . round($top_prob*100,2) . "%)";
// Ambil ID dari session yang dibuat saat simpan_nama.php tadi
$id_konsultasi = isset($_SESSION['last_id_konsultasi']) ? $_SESSION['last_id_konsultasi'] : null;

if ($id_konsultasi) {
    // Gunakan UPDATE untuk memperbarui baris yang sudah ada (yang sudah ada email & namanya)
    $stmt = mysqli_prepare($conn, "UPDATE konsultasi SET 
        hasil_summary = ?, 
        posterior_json = ?, 
        jawaban_json = ? 
        WHERE id = ?");
    
    // Bind parameter: sssi (string, string, string, integer)
    mysqli_stmt_bind_param($stmt, "sssi", $summary, $posterior_json, $jawaban_json, $id_konsultasi);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
} else {
    // JIKA session ID hilang (opsional), sistem tetap menyimpan sebagai data baru agar tidak hilang
    $stmt = mysqli_prepare($conn, "INSERT INTO konsultasi (user_name, email, tanggal, hasil_summary, posterior_json, jawaban_json) VALUES (?, ?, NOW(), ?, ?, ?)");
    $user_email = $_SESSION['user_email'] ?? '-';
    mysqli_stmt_bind_param($stmt, "ssssss", $user_name, $user_email, $summary, $posterior_json, $jawaban_json);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Diagnosa Final | SmartChicken AI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1;
            --danger-glow: #ef4444;
            --bg-dark: #060b18;
        }

        body { 
            background: var(--bg-dark);
            font-family: 'Plus Jakarta Sans', sans-serif; 
            color: #ffffff;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 40px 0;
        }

        .hero-card {
            max-width: 800px;
            margin: auto;
            padding: 50px;
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 40px;
            box-shadow: 0 30px 60px rgba(0,0,0,0.5);
            position: relative;
            overflow: hidden;
        }

        /* Dekorasi cahaya di belakang */
        .hero-card::before {
            content: ""; position: absolute; top: -50px; right: -50px;
            width: 200px; height: 200px; background: var(--primary);
            filter: blur(100px); opacity: 0.2; z-index: -1;
        }

        .status-pill {
            background: rgba(239, 68, 68, 0.1);
            color: #f87171;
            padding: 8px 20px;
            border-radius: 100px;
            font-weight: 700;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            margin-bottom: 30px;
        }

        .disease-name {
            font-weight: 800;
            font-size: 42px;
            letter-spacing: -1.5px;
            margin-bottom: 15px;
            background: linear-gradient(to right, #ffffff, #94a3b8);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .confidence-box {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 40px;
        }

        .percentage {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
        }

        .desc-title {
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            font-size: 13px;
            margin-bottom: 15px;
            display: block;
        }

        .rekom-card {
            background: rgba(255, 255, 255, 0.05);
            border-radius: 24px;
            padding: 30px;
            border: 1px solid rgba(255, 255, 255, 0.08);
        }

        .step-item {
            display: flex;
            gap: 15px;
            margin-bottom: 20px;
        }

        .step-icon {
            width: 32px; height: 32px;
            background: var(--primary);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            flex-shrink: 0; font-size: 14px;
        }

        .btn-main {
            padding: 16px 32px;
            border-radius: 20px;
            font-weight: 700;
            transition: 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 12px;
        }

        .btn-pdf { background: #ffffff; color: #000; }
        .btn-pdf:hover { transform: scale(1.05); background: #f8fafc; }

        .btn-back { color: #94a3b8; }
        .btn-back:hover { color: #fff; }

    </style>
</head>

<body>

<div class="container">
    <div class="hero-card">
        
        <div class="d-flex justify-content-between align-items-start mb-4">
            <div class="status-pill mb-0">
                <span class="spinner-grow spinner-grow-sm"></span> 
                HASIL DIAGNOSA TERDETEKSI
            </div>
            <div class="text-end">
                <small class="text-secondary d-block">Informasi Pemilik:</small>
                <span class="fw-bold text-white"><i class="bi bi-person-circle me-1"></i> <?= htmlspecialchars($user_name) ?></span>
                <br>
                <small class="text-primary" style="font-size: 11px; opacity: 0.8;"><?= htmlspecialchars($_SESSION['user_email'] ?? '-') ?></small>
            </div>
        </div>

        <h1 class="disease-name"><?= htmlspecialchars($top_penyakit['nama']) ?></h1>
        
        <div class="confidence-box">
            <div class="percentage"><?= number_format($top_prob*100,1) ?>% Match</div>
            <div style="flex:1; height:4px; background:rgba(255,255,255,0.1); border-radius:10px;">
                <div style="width:<?= $top_prob*100 ?>%; height:100%; background:var(--primary); border-radius:10px; box-shadow: 0 0 15px var(--primary);"></div>
            </div>
        </div>

        <div class="row g-5">
            <div class="col-md-12">
                <span class="desc-title">Deskripsi Kondisi</span>
                <p class="text-secondary lh-lg mb-0" style="font-size: 16px;">
                    <?= nl2br(htmlspecialchars($top_penyakit['deskripsi'])) ?>
                </p>
            </div>

            <div class="col-md-12">
                <div class="rekom-card">
                    <span class="desc-title">Tindakan Pertolongan Pertama</span>
                    
                    <div class="step-item">
                        <div class="step-icon"><i class="bi bi-1-circle"></i></div>
                        <div>
                            <h6 class="mb-1 fw-bold text-white">Isolasi Mandiri</h6>
                            <p class="small text-secondary mb-0">Segera pisahkan ayam yang bergejala ke kandang karantina untuk mencegah penularan.</p>
                        </div>
                    </div>

                    <div class="step-item">
                        <div class="step-icon"><i class="bi bi-2-circle"></i></div>
                        <div>
                            <h6 class="mb-1 fw-bold text-white">Sanitasi Lingkungan</h6>
                            <p class="small text-secondary mb-0">Bersihkan alas kandang dan semprotkan disinfektan pada area yang terpapar.</p>
                        </div>
                    </div>

                    <div class="step-item mb-0">
                        <div class="step-icon"><i class="bi bi-3-circle"></i></div>
                        <div>
                            <h6 class="mb-1 fw-bold text-white">Pemberian Multivitamin</h6>
                            <p class="small text-secondary mb-0">Tambahkan suplemen pada air minum untuk meningkatkan sistem imun ayam lainnya.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-5 d-flex align-items-center justify-content-between flex-wrap gap-4">
            <a href="download_hasil.php" target="_blank" class="btn-main btn-pdf">
                <i class="bi bi-file-earmark-pdf-fill"></i> Simpan Laporan PDF
            </a>
            
            <a href="konsultasi.php" class="btn-main btn-back">
                <i class="bi bi-arrow-left"></i> Mulai Konsultasi Baru
            </a>
        </div>

    </div>
    
    <p class="text-center mt-4 text-secondary small" style="opacity: 0.5;">
        Hasil ini berdasarkan algoritma Naive Bayes • Diagnosa untuk: <?= htmlspecialchars($user_name) ?>
    </p>
</div>

</body>
</html>