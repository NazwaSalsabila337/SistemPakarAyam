<?php
session_start();
include "../../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

/* ===========================================================
   1 PENYAKIT = 1 BARIS (TIDAK ADA DOUBEL LAGI)
   =========================================================== */
$query = mysqli_query($conn, "
    SELECT 
        p.id_penyakit,
        p.nama,
        COALESCE(SUM(tc.jumlah), 0) AS total_latih
    FROM penyakit p
    LEFT JOIN training_counts tc 
           ON p.id_penyakit = tc.id_penyakit
    GROUP BY p.id_penyakit
    ORDER BY p.id_penyakit ASC
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Latih - Admin Panel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --bg: #f8f9fa;
            --card: #ffffff;
            --text-main: #2d3748;
        }

        [data-theme="dark"] {
            --bg: #0f172a;
            --card: #1e293b;
            --text-main: #f1f5f9;
        }

        body { 
            background: var(--bg); 
            color: var(--text-main); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: 0.3s;
        }

        .hero-mini {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 24px;
            padding: 35px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.2);
        }

        .btn-back {
            background: var(--card);
            color: var(--text-main);
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: 0.3s;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .btn-back:hover {
            background: var(--primary);
            color: white !important;
            transform: translateX(-5px);
        }

        .card-premium {
            background: var(--card);
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .table thead {
            background: rgba(102, 126, 234, 0.08);
            color: var(--primary);
        }
        
        [data-theme="dark"] .table thead {
            background: rgba(255, 255, 255, 0.05);
            color: #fff;
        }

        .table thead th { border: none; padding: 18px; font-weight: 700; text-transform: uppercase; font-size: 12px; letter-spacing: 1px; }
        .table tbody td { padding: 18px; border-color: rgba(0,0,0,0.03); }

        .count-badge {
            background: linear-gradient(135deg, #e0e7ff, #f1f5f9);
            color: var(--primary);
            padding: 6px 14px;
            border-radius: 10px;
            font-weight: 700;
            display: inline-block;
        }

        [data-theme="dark"] .count-badge {
            background: rgba(102, 126, 234, 0.15);
            color: #a5b4fc;
        }

        .btn-kelola {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white !important;
            border: none;
            padding: 8px 18px;
            border-radius: 10px;
            font-weight: 600;
            transition: 0.3s;
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.2);
        }

        .btn-kelola:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(102, 126, 234, 0.3);
        }

        .kode-penyakit {
            font-weight: 700;
            color: var(--primary);
            background: rgba(102, 126, 234, 0.1);
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 13px;
        }
    </style>
</head>
<body class="p-3 p-md-5">

<div class="container">
    <div class="mb-4 text-start">
        <a href="../dashboard.php" class="btn-back">
            <i class="bi bi-arrow-left me-2"></i>Dashboard
        </a>
    </div>

    <div class="hero-mini shadow-sm">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="fw-bold m-0 text-white">
                    <i class="bi bi-cpu-fill me-2"></i> Data Latih Sistem (Training)
                </h3>
                <p class="m-0 opacity-75 mt-2 text-white">
                    Kelola jumlah frekuensi kemunculan gejala untuk setiap kategori penyakit guna meningkatkan akurasi perhitungan Naive Bayes.
                </p>
            </div>
            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                <i class="bi bi-database-fill-check" style="font-size: 60px; opacity: 0.2;"></i>
            </div>
        </div>
    </div>

    <div class="card-premium animate__animated animate__fadeInUp">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4 text-center" width="80">No</th>
                            <th>Identitas Penyakit</th>
                            <th class="text-center">Kekuatan Data Latih</th>
                            <th class="text-center" width="200">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no=1; while ($r = mysqli_fetch_assoc($query)): ?>
                        <tr>
                            <td class="text-center">
                                <span class="text-secondary fw-bold"><?= $no++ ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <span class="kode-penyakit me-3">P<?= $r['id_penyakit'] ?></span>
                                    <div>
                                        <h6 class="mb-0 fw-bold"><?= htmlspecialchars($r['nama']) ?></h6>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                <div class="count-badge">
                                    <i class="bi bi-layers-half me-1"></i>
                                    <?= number_format($r['total_latih']) ?> <span class="small opacity-75">Entries</span>
                                </div>
                            </td>
                            <td class="text-center">
                                <a href="kelola.php?id=<?= $r['id_penyakit'] ?>" class="btn btn-kelola btn-sm px-3">
                                    <i class="bi bi-wrench-adjustable me-2"></i> Kelola Data
                                </a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="mt-4 p-3 rounded-4 bg-info bg-opacity-10 border border-info border-opacity-25 d-flex align-items-center">
        <i class="bi bi-info-circle-fill text-info fs-4 me-3"></i>
        <small class="text-secondary">
            <b>Tips:</b> Semakin banyak data latih yang diinputkan untuk setiap penyakit, semakin akurat sistem dalam melakukan diagnosa.
        </small>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Theme Loader
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    }
</script>

</body>
</html>