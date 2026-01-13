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
    $where .= " AND (nama LIKE '%$cari%' OR deskripsi LIKE '%$cari%') ";
}

$penyakit = mysqli_query($conn, "SELECT * FROM penyakit $where ORDER BY id_penyakit ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Penyakit - SPK Ayam</title>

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

        .btn-add {
            background: #ffffff;
            color: var(--primary) !important;
            border: none;
            padding: 12px 25px;
            border-radius: 14px;
            font-weight: 700;
            display: inline-flex;
            align-items: center;
            transition: all 0.3s ease;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            text-decoration: none;
        }

        .btn-add:hover {
            transform: translateY(-3px) scale(1.02);
            background: #f8f9fa;
            color: var(--secondary) !important;
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
        }

        .btn-add i { transition: 0.3s; }
        .btn-add:hover i { transform: rotate(90deg); }

        .card-premium {
            background: var(--card);
            border: none;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            overflow: hidden;
        }

        .table { color: var(--text-main); }
        .table thead {
            background: rgba(102, 126, 234, 0.1);
            color: var(--primary);
        }
        .table thead th { border: none; padding: 15px; font-weight: 700; }
        
        [data-theme="dark"] .table thead { background: rgba(255, 255, 255, 0.05); color: #fff; }

        .kode-avatar {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            margin-right: 12px;
        }

        .search-container {
            background: var(--card);
            border-radius: 15px;
            padding: 20px;
            margin-bottom: 20px; 
            border: 1px solid rgba(0,0,0,0.05);
        }

        [data-theme="dark"] .search-container {
            background: #1e293b !important;
            border: 1px solid rgba(255,255,255,0.1);
        }

        [data-theme="dark"] .form-control {
            background-color: #0f172a !important;
            color: #ffffff !important;
            border: 1px solid #334155 !important;
        }

        [data-theme="dark"] .form-control::placeholder { color: rgba(255, 255, 255, 0.5) !important; }
        [data-theme="dark"] .input-group-text { background-color: #334155 !important; border-color: #334155 !important; color: #667eea !important; }
    </style>
</head>
<body class="p-3 p-md-5">

<div class="container">
    <div class="mb-4 d-flex justify-content-between align-items-center">
        <a href="../dashboard.php" class="btn-back">
            <i class="bi bi-arrow-left me-2"></i> Dashboard
        </a>
    </div>

    <div class="hero-mini d-flex align-items-center justify-content-between">
        <div>
            <h3 class="fw-bold m-0 text-white"><i class="bi bi-virus2 me-2"></i> Database Penyakit</h3>
            <p class="m-0 opacity-75 small text-white">Kelola data diagnosa penyakit untuk sistem pakar.</p>
        </div>
        <a href="tambah.php" class="btn-add d-none d-md-flex">
            <i class="bi bi-plus-circle-fill me-2"></i> Tambah Penyakit
        </a>
    </div>

    <div class="search-container shadow-sm">
        <form method="GET" class="row g-3">
            <div class="col-md-9">
                <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-search"></i></span>
                    <input type="text" name="cari" class="form-control" placeholder="Cari nama penyakit atau deskripsi..." value="<?= $_GET['cari'] ?? '' ?>">
                </div>
            </div>
            <div class="col-md-3 d-flex gap-2">
                <button type="submit" class="btn btn-primary w-100 rounded-3 fw-bold" style="background: var(--primary); border:none;">
                    Cari
                </button>
                <a href="index.php" class="btn btn-light rounded-3 px-3 border"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </form>
    </div>

    <div class="card-premium">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" width="100">Kode</th>
                            <th>Nama Penyakit</th>
                            <th>Informasi Deskripsi</th>
                            <th class="text-center" width="180">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (mysqli_num_rows($penyakit) == 0): ?>
                            <tr>
                                <td colspan="4" class="text-center py-5 text-secondary">Data Penyakit tidak ditemukan.</td>
                            </tr>
                        <?php else: ?>
                            <?php while ($row = mysqli_fetch_assoc($penyakit)): ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="kode-avatar">P<?= $row['id_penyakit'] ?></div>
                                    </div>
                                </td>
                                <td><span class="fw-bold"><?= htmlspecialchars($row['nama']) ?></span></td>
                                <td>
                                    <small class="text-secondary">
                                        <?= mb_strimwidth(htmlspecialchars($row['deskripsi']), 0, 100, "...") ?>
                                    </small>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="edit.php?id=<?= $row['id_penyakit'] ?>" class="btn btn-sm btn-outline-primary px-3">
                                            <i class="bi bi-pencil-square"></i> Edit
                                        </a>
                                        <button class="btn btn-sm btn-outline-danger px-3" onclick="confirmDelete(<?= $row['id_penyakit'] ?>, '<?= htmlspecialchars($row['nama']) ?>')">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    const isDark = localStorage.getItem('theme') === 'dark';
    if (isDark) document.documentElement.setAttribute('data-theme', 'dark');

    const bgColor = isDark ? '#1e293b' : '#fff';
    const txtColor = isDark ? '#fff' : '#000';

    function confirmDelete(id, nama) {
        Swal.fire({
            title: "Hapus Penyakit?",
            text: "Penyakit '" + nama + "' akan dihapus dari sistem.",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#667eea",
            cancelButtonColor: "#d33",
            confirmButtonText: "Ya, Hapus!",
            cancelButtonText: "Batal",
            background: bgColor,
            color: txtColor
        }).then((result) => {
            if (result.isConfirmed) {
                window.location = "hapus.php?id=" + id;
            }
        });
    }

    // --- NOTIFIKASI SWEETALERT ---
    <?php if (isset($_GET['success'])): ?>
    Swal.fire({
        icon: 'success',
        title: 'Berhasil!',
        text: 'Data penyakit baru telah ditambahkan.',
        timer: 2000,
        showConfirmButton: false,
        background: bgColor,
        color: txtColor
    });
    <?php endif; ?>

    <?php if (isset($_GET['update'])): ?>
    Swal.fire({
        icon: 'success',
        title: 'Terupdate!',
        text: 'Data penyakit berhasil diperbarui.',
        timer: 2000,
        showConfirmButton: false,
        background: bgColor,
        color: txtColor
    });
    <?php endif; ?>

    <?php if (isset($_GET['hapus'])): ?>
    Swal.fire({
        icon: 'success',
        title: 'Terhapus!',
        text: 'Data penyakit berhasil dihapus.',
        timer: 2000,
        showConfirmButton: false,
        background: bgColor,
        color: txtColor
    });
    <?php endif; ?>
</script>

</body>
</html>