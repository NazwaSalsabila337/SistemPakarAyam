<?php
session_start();
include "../../config/db.php";

// Cek login admin
if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

// FILTER PENCARIAN
$where = " WHERE 1=1 ";
if (!empty($_GET['cari'])) {
    $cari = mysqli_real_escape_string($conn, $_GET['cari']);
    $where .= " AND (user_name LIKE '%$cari%' OR email LIKE '%$cari%' OR hasil_summary LIKE '%$cari%') ";
}
if (!empty($_GET['tanggal'])) {
    $tanggal = mysqli_real_escape_string($conn, $_GET['tanggal']);
    $where .= " AND DATE(tanggal) = '$tanggal' ";
}

$q = mysqli_query($conn, "SELECT * FROM konsultasi $where ORDER BY tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Konsultasi - SPK Ayam</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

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

        /* Hero Section ala Naive Bayes */
        .hero-mini {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 24px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.15);
        }

        .btn-back {
            background: var(--card);
            color: var(--text-main);
            border: none;
            padding: 10px 20px;
            border-radius: 12px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: var(--primary);
            color: white !important;
            transform: translateX(-5px);
        }

        /* Card Premium */
        .card-premium {
            background: var(--card);
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        /* Styling Tabel */
        .table { color: var(--text-main); }
        .table thead {
            background: rgba(102, 126, 234, 0.1);
            color: var(--primary);
        }
        .table thead th { border: none; padding: 15px; font-weight: 700; }
        
        [data-theme="dark"] .table thead { background: rgba(255, 255, 255, 0.05); color: #fff; }

        .user-avatar {
            width: 35px; height: 35px;
            background: var(--primary);
            color: white;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 10px;
        }

        .badge-hasil {
            background: rgba(118, 75, 162, 0.1);
            color: var(--secondary);
            border-radius: 8px;
            padding: 5px 12px;
            font-weight: 600;
        }

        .search-container {
            background: var(--card);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 5px; 
            border: 1px solid rgba(0,0,0,0.05);
        }

        /* Perbaikan Total Kolom Filter di Mode Dark */
        [data-theme="dark"] .search-container {
            background: #1e293b !important; /* Biru gelap */
            border: 1px solid rgba(255,255,255,0.1);
        }

        [data-theme="dark"] .form-control {
            background-color: #0f172a !important; /* Latar kolom harus sangat gelap */
            color: #ffffff !important; /* Teks yang diketik harus putih */
            border: 1px solid #334155 !important;
        }

        /* Memaksa Placeholder agar muncul abu-abu terang di latar gelap */
        [data-theme="dark"] .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5) !important;
            opacity: 1 !important;
        }

        /* Perbaikan Label agar tidak ikut hilang */
        [data-theme="dark"] .search-container label {
            color: #cbd5e1 !important;
        }

        /* Perbaikan Ikon di samping kolom input */
        [data-theme="dark"] .input-group-text {
            background-color: #334155 !important;
            border-color: #334155 !important;
            color: #667eea !important;
        }

        /* Menghapus background putih bawaan saat input diklik (autofill browser) */
        [data-theme="dark"] input:-webkit-autofill,
        [data-theme="dark"] input:-webkit-autofill:hover, 
        [data-theme="dark"] input:-webkit-autofill:focus {
            -webkit-text-fill-color: white !important;
            -webkit-box-shadow: 0 0 0px 1000px #0f172a inset !important;
            transition: background-color 5000s ease-in-out 0s;
        }
    </style>
</head>
<body class="p-3 p-md-5">

<div class="container">
    <div class="mb-4">
        <a href="../dashboard.php" class="btn-back">
            <i class="bi bi-arrow-left me-2"></i> Dashboard
        </a>
    </div>

    <div class="hero-mini d-flex align-items-center justify-content-between">
        <div>
            <h3 class="fw-bold m-0"><i class="bi bi-clock-history me-2"></i> Riwayat Konsultasi</h3>
            <p class="m-0 opacity-75 small text-white">Pantau hasil diagnosis pengguna secara real-time.</p>
        </div>
        <i class="bi bi-database-fill-check d-none d-md-block" style="font-size: 40px; opacity: 0.3;"></i>
    </div>

    <?php if(isset($_GET['hapus']) && $_GET['hapus'] == 'success'): ?>
        <div class="alert alert-success border-0 rounded-4 shadow-sm alert-dismissible fade show mb-4">
            <i class="bi bi-check-circle-fill me-2"></i> Data riwayat berhasil dihapus secara permanen.
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="search-container shadow-sm">
        <form method="GET" class="row g-3">
            <div class="col-md-5">
                <label class="small fw-bold mb-1">Cari Data</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="cari" class="form-control" placeholder="Nama pengguna atau hasil..." value="<?= $_GET['cari'] ?? '' ?>">
                </div>
            </div>
            <div class="col-md-3">
                <label class="small fw-bold mb-1">Tanggal</label>
                <input type="date" name="tanggal" class="form-control" value="<?= $_GET['tanggal'] ?? '' ?>">
            </div>
            <div class="col-md-4 d-flex align-items-end gap-2">
                <button type="submit" class="btn btn-primary w-100 rounded-3 fw-600 px-4 py-2 shadow-sm" style="background: var(--primary); border:none;">
                    Filter Riwayat
                </button>
                <a href="index.php" class="btn btn-light rounded-3 px-3 py-2 border"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </form>
    </div>

    <div class="card-premium">
        <div class="card-body p-0">
            <?php if (mysqli_num_rows($q) == 0): ?>
                <div class="p-5 text-center">
                    <i class="bi bi-folder-x display-1 text-light"></i>
                    <p class="mt-3 text-secondary">Tidak ada data riwayat yang ditemukan.</p>
                </div>
            <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Nama Pengguna</th>
                            <th>Email</th>
                            <th>Tanggal Konsultasi</th>
                            <th>Hasil Diagnosis</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($q)): ?>
                        <tr>
                            <td class="ps-4 text-secondary small"><?= $no++ ?></td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="user-avatar"><?= strtoupper(substr($row['user_name'], 0, 1)) ?></div>
                                    <span class="fw-600"><?= htmlspecialchars($row['user_name'] ?? 'Guest') ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="small">
                                    <i class="bi bi-envelope me-1 text-primary"></i>
                                    <span class="text-secondary"><?= htmlspecialchars($row['email'] ?? '-') ?></span>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-bold text-secondary">
                                    <i class="bi bi-calendar3 me-1"></i> <?= date('d M Y', strtotime($row['tanggal'])) ?>
                                </div>
                                <div class="badge bg-light text-dark extra-small" style="font-size: 10px;"><?= date('H:i', strtotime($row['tanggal'])) ?> WIB</div>
                            </td>
                            <td>
                                <span class="badge-hasil"><?= htmlspecialchars($row['hasil_summary']) ?></span>
                            </td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <a href="detail.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-outline-primary rounded-start-3 px-3">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <button class="btn btn-sm btn-outline-danger rounded-end-3 px-3" data-bs-toggle="modal" data-bs-target="#modalHapus" data-id="<?= $row['id'] ?>">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<div class="modal fade" id="modalHapus" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow-lg">
            <div class="modal-body p-5 text-center">
                <div class="text-danger mb-4">
                    <i class="bi bi-exclamation-octagon" style="font-size: 70px;"></i>
                </div>
                <h4 class="fw-bold">Hapus Riwayat?</h4>
                <p class="text-secondary">Tindakan ini tidak dapat dibatalkan. Data konsultasi akan dihapus permanen dari server.</p>
                <div class="d-flex gap-2 mt-4">
                    <button class="btn btn-light w-100 rounded-3 py-2 fw-bold" data-bs-dismiss="modal">Batal</button>
                    <a id="btnHapus" href="#" class="btn btn-danger w-100 rounded-3 py-2 fw-bold shadow-sm">Ya, Hapus</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Theme Dark Mode
    if (localStorage.getItem('theme') === 'dark') document.documentElement.setAttribute('data-theme', 'dark');

    // Handler Modal Hapus
    document.getElementById('modalHapus').addEventListener('show.bs.modal', function(event){
        let id = event.relatedTarget.getAttribute('data-id');
        document.getElementById('btnHapus').href = "hapus.php?id=" + id;
    });
</script>

</body>
</html>