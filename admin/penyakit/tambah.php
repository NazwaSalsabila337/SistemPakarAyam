<?php
session_start();
include "../../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['simpan'])) {
    $id  = mysqli_real_escape_string($conn, $_POST['id_penyakit']);
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    $query = "INSERT INTO penyakit (id_penyakit, nama, deskripsi) VALUES ('$id', '$nama', '$deskripsi')";
    if (mysqli_query($conn, $query)) {
        header("Location: index.php?success=1");
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Penyakit - Admin Panel</title>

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

        .hero-mini {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 24px;
            padding: 30px;
            color: white;
            margin-bottom: 30px;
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
        }

        .btn-back:hover { background: var(--primary); color: white !important; }

        .card-premium {
            background: var(--card);
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            background: var(--bg);
            color: var(--text-main);
            border: 1px solid rgba(0,0,0,0.1);
        }

        /* FIX DARK MODE TEXT */
        [data-theme="dark"] .form-control {
            background-color: #0f172a !important;
            color: #ffffff !important;
            border: 1px solid #334155 !important;
        }
        [data-theme="dark"] .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5) !important;
        }
        [data-theme="dark"] .input-group-text {
            background-color: #334155 !important;
            border-color: #334155 !important;
            color: #667eea !important;
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            padding: 14px;
            border-radius: 14px;
            color: white;
            font-weight: 700;
            width: 100%;
            transition: 0.3s;
        }
        .btn-save:hover { transform: translateY(-3px); opacity: 0.9; }
    </style>
</head>
<body class="p-3 p-md-5">

<div class="container">
    <div class="mb-4">
        <a href="index.php" class="btn-back shadow-sm">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="hero-mini mb-4 shadow-sm">
                <h3 class="fw-bold m-0"><i class="bi bi-plus-circle me-2"></i> Tambah Penyakit</h3>
                <p class="m-0 opacity-75 small">Input data baru ke dalam database sistem pakar.</p>
            </div>

            <div class="card-premium">
                <form method="post">
                    <div class="mb-4">
                        <label class="form-label fw-bold small">ID PENYAKIT (KODE)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-hash"></i></span>
                            <input type="number" name="id_penyakit" class="form-control" placeholder="Masukkan ID... Contoh: 6" required>
                        </div>
                        <small class="text-muted mt-1 d-block">Sistem akan otomatis menambahkan awalan "P" di tampilan utama.</small>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">NAMA PENYAKIT</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-virus"></i></span>
                            <input type="text" name="nama" class="form-control" placeholder="Nama penyakit ayam..." required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-bold small">DESKRIPSI & SOLUSI</label>
                        <textarea name="deskripsi" class="form-control" rows="5" placeholder="Tuliskan detail deskripsi di sini..." required></textarea>
                    </div>

                    <button type="submit" name="simpan" class="btn-save shadow">
                        <i class="bi bi-check-circle me-2"></i> SIMPAN DATA
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    if (localStorage.getItem('theme') === 'dark') document.documentElement.setAttribute('data-theme', 'dark');
</script>

</body>
</html>