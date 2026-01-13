<?php
session_start();
include "../../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$id = mysqli_real_escape_string($conn, $_GET['id']);
$data = mysqli_query($conn, "SELECT * FROM penyakit WHERE id_penyakit='$id'");
$g = mysqli_fetch_assoc($data);

if (!$g) {
    header("Location: index.php");
    exit;
}

if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $deskripsi = mysqli_real_escape_string($conn, $_POST['deskripsi']);

    mysqli_query($conn, "UPDATE penyakit SET nama='$nama', deskripsi='$deskripsi' WHERE id_penyakit='$id'");
    header("Location: index.php?update=1");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Penyakit - Admin Panel</title>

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
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.15);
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

        .btn-back:hover { background: var(--primary); color: white !important; transform: translateX(-5px); }

        .card-premium {
            background: var(--card);
            border: none;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.05);
        }

        .form-label {
            font-weight: 700;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
            opacity: 0.8;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            background: var(--bg);
            color: var(--text-main);
            border: 1px solid rgba(0,0,0,0.1);
            transition: 0.3s;
        }

        .form-control:focus {
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            border-color: var(--primary);
        }

        /* FIX DARK MODE TEXT */
        [data-theme="dark"] .form-control {
            background-color: #0f172a !important;
            color: #ffffff !important;
            border: 1px solid #334155 !important;
        }
        [data-theme="dark"] .form-control:disabled {
            background-color: #1e293b !important;
            opacity: 0.6;
        }
        [data-theme="dark"] .input-group-text {
            background-color: #334155 !important;
            border-color: #334155 !important;
            color: #667eea !important;
        }

        .btn-update {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            padding: 14px;
            border-radius: 14px;
            color: white;
            font-weight: 700;
            width: 100%;
            box-shadow: 0 8px 20px rgba(102, 126, 234, 0.3);
            transition: 0.3s;
        }
        .btn-update:hover { transform: translateY(-3px); box-shadow: 0 12px 25px rgba(102, 126, 234, 0.4); }

        .input-group-text {
            background: transparent;
            border-radius: 12px 0 0 12px;
            color: var(--primary);
        }
    </style>
</head>
<body class="p-3 p-md-5">

<div class="container">
    <div class="mb-4">
        <a href="index.php" class="btn-back">
            <i class="bi bi-arrow-left me-2"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-7">
            <div class="hero-mini shadow-sm">
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <i class="bi bi-pencil-square" style="font-size: 40px; opacity: 0.5;"></i>
                    </div>
                    <div>
                        <h3 class="fw-bold m-0">Edit Data Penyakit</h3>
                        <p class="m-0 opacity-75 small">Perbarui informasi detail penyakit ayam.</p>
                    </div>
                </div>
            </div>

            <div class="card-premium">
                <form method="post">
                    
                    <div class="mb-4">
                        <label class="form-label">Kode Penyakit (Permanen)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-key-fill"></i></span>
                            <input type="text" class="form-control" value="P<?= $g['id_penyakit'] ?>" disabled>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Nama Penyakit</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-virus2"></i></span>
                            <textarea name="nama" class="form-control" rows="2" required><?= htmlspecialchars($g['nama']) ?></textarea>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label">Deskripsi & Penanganan</label>
                        <textarea name="deskripsi" class="form-control" rows="6" required><?= htmlspecialchars($g['deskripsi']) ?></textarea>
                    </div>

                    <div class="mt-5">
                        <button type="submit" name="update" class="btn-update text-uppercase">
                            <i class="bi bi-arrow-repeat me-2"></i> Perbarui Data
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Theme Dark Mode mengikuti localStorage
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    }
</script>

</body>
</html>