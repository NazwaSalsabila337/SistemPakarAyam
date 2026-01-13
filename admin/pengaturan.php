<?php 
session_start();
include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

$pesan = "";
$status = "";

// LOGIKA UPDATE PASSWORD
if (isset($_POST['update_password'])) {
    $user = $_SESSION['admin'];
    $pass_baru = $_POST['new_password'];
    $konfirmasi = $_POST['confirm_password'];

    if ($pass_baru === $konfirmasi) {
        // Enkripsi password
        $hashed_password = password_hash($pass_baru, PASSWORD_DEFAULT);
        
        // Perbaikan Query: Pastikan koneksi $conn dan nama tabel/kolom sesuai database
        $sql = "UPDATE users SET password = '$hashed_password' WHERE username = '$user'";
        
        if (mysqli_query($conn, $sql)) {
            $pesan = "Password berhasil diperbarui secara aman!";
            $status = "success";
        } else {
            $pesan = "Gagal memperbarui database: " . mysqli_error($conn);
            $status = "danger";
        }
    } else {
        $pesan = "Konfirmasi password tidak cocok!";
        $status = "warning";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Settings - SPK Ayam</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --bg: #f0f2f5;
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

        .settings-container { max-width: 1000px; margin: 40px auto; }

        /* Sidebar Settings */
        .settings-nav {
            background: var(--card);
            border-radius: 24px;
            padding: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.05);
        }

        .nav-link-setting {
            padding: 12px 20px;
            border-radius: 12px;
            color: var(--text-main);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
            transition: 0.3s;
        }

        .nav-link-setting:hover, .nav-link-setting.active {
            background: var(--primary);
            color: white !important;
        }

        /* Content Card */
        .content-card {
            background: var(--card);
            border-radius: 24px;
            padding: 35px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            border: 1px solid rgba(0,0,0,0.05);
            min-height: 450px;
        }

        .form-control {
            border-radius: 12px;
            padding: 12px 15px;
            background: var(--bg);
            border: 1px solid rgba(0,0,0,0.1);
            color: var(--text-main);
        }

        .form-control:focus {
            background: var(--bg);
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
            color: var(--text-main);
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 12px;
            padding: 12px 25px;
            font-weight: 600;
            color: white;
            transition: 0.3s;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(118, 75, 162, 0.3);
        }

        .btn-back {
            background: var(--card);
            color: var(--text-main);
            border: none;
            padding: 12px 25px;
            border-radius: 15px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .btn-back:hover {
            background: var(--primary);
            color: white !important;
            transform: translateX(-5px);
        }

        /* Container Judul */
        .settings-header {
            margin-bottom: 40px;
        }

        /* Perbaikan Khusus Dark Mode untuk Elemen Input & Card */
        [data-theme="dark"] .content-card {
            background: #1e293b; /* Warna card biru gelap */
            border: 1px solid rgba(255,255,255,0.1);
        }

        [data-theme="dark"] .form-control {
            background: #0f172a !important; /* Latar input lebih gelap */
            color: #ffffff !important; /* Teks input wajib putih */
            border: 1px solid rgba(255,255,255,0.2);
        }

        [data-theme="dark"] .form-control:focus {
            background: #0f172a;
            border-color: var(--primary);
        }

        [data-theme="dark"] .form-label, 
        [data-theme="dark"] h5, 
        [data-theme="dark"] .text-secondary {
            color: #f1f5f9 !important; /* Pastikan semua label dan judul putih/terang */
        }

        [data-theme="dark"] .input-group-text {
            background: #334155;
            color: #ffffff;
            border: 1px solid rgba(255,255,255,0.2);
        }

        /* Perbaikan Navigasi Samping di Mode Dark */
        [data-theme="dark"] .settings-nav {
            background: #1e293b;
            color: white;
        }

        [data-theme="dark"] .nav-link-setting {
            color: #cbd5e1;
        }

        /* Informasi Sistem - Row List */
        [data-theme="dark"] .bg-light {
            background-color: #334155 !important;
            color: white !important;
        }

        /* Warna Placeholder khusus Dark Mode */
        [data-theme="dark"] .form-control::placeholder {
            color: rgba(255, 255, 255, 0.5) !important; /* Warna putih transparan */
            opacity: 1; /* Pastikan tidak transparan tipis bawaan browser */
        }

        /* Untuk browser lama/lainnya */
        [data-theme="dark"] .form-control:-ms-input-placeholder {
            color: rgba(255, 255, 255, 0.5) !important;
        }

        [data-theme="dark"] .form-control::-ms-input-placeholder {
            color: rgba(255, 255, 255, 0.5) !important;
        }

        /* Pastikan input field saat diketik (teks aktif) juga putih bersih */
        [data-theme="dark"] .form-control {
            color: #ffffff !important;
        }
    </style>
</head>
<body>

<div class="container settings-container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <a href="dashboard.php" class="btn-back">
            <i class="bi bi-arrow-left me-2"></i>Dashboard
        </a>
    </div>

    <div class="settings-header">
        <h2 class="fw-bold mb-1">Pengaturan Sistem</h2>
        <p class="text-secondary">Kelola keamanan akun dan informasi lingkungan aplikasi Anda.</p>
    </div>

    <?php if($pesan): ?>
        <div class="alert alert-<?= $status ?> alert-dismissible fade show rounded-4 shadow-sm mb-4" role="alert">
            <i class="bi bi-info-circle me-2"></i> <?= $pesan ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="settings-nav">
                <div class="text-center mb-4 pt-3">
                    <div class="mx-auto bg-primary text-white rounded-circle d-flex align-items-center justify-content-center mb-3 shadow" style="width: 70px; height: 70px; font-size: 28px; font-weight: bold;">
                        <?= strtoupper(substr($_SESSION['admin'], 0, 1)) ?>
                    </div>
                    <h6 class="fw-bold mb-1"><?= $_SESSION['admin'] ?></h6>
                    <span class="badge bg-light text-dark rounded-pill px-3">Administrator</span>
                </div>
                
                <div class="nav flex-column nav-pills" id="settingsTab" role="tablist">
                    <button class="nav-link-setting active w-100 border-0 text-start" data-bs-toggle="pill" data-bs-target="#security">
                        <i class="bi bi-shield-lock"></i> Keamanan
                    </button>
                    <button class="nav-link-setting w-100 border-0 text-start" data-bs-toggle="pill" data-bs-target="#system">
                        <i class="bi bi-info-circle"></i> Informasi Sistem
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="tab-content" id="settingsTabContent">
                
                <div class="tab-pane fade show active" id="security">
                    <div class="content-card">
                        <h5 class="fw-bold mb-4">Perbarui Kata Sandi</h5>
                        <form method="POST">
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Username</label>
                                <input type="text" class="form-control" value="<?= $_SESSION['admin'] ?>" readonly opacity="0.7">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-bold">Password Baru</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-key"></i></span>
                                    <input type="password" name="new_password" class="form-control border-start-0" placeholder="Masukkan password baru" required>
                                </div>
                            </div>
                            <div class="mb-4">
                                <label class="form-label small fw-bold">Konfirmasi Password</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-transparent border-end-0"><i class="bi bi-check-circle"></i></span>
                                    <input type="password" name="confirm_password" class="form-control border-start-0" placeholder="Ulangi password" required>
                                </div>
                            </div>
                            <hr class="my-4 opacity-50">
                            <button type="submit" name="update_password" class="btn btn-save w-100">
                                <i class="bi bi-save me-2"></i> Simpan Perubahan
                            </button>
                        </form>
                    </div>
                </div>

                <div class="tab-pane fade" id="system">
                    <div class="content-card">
                        <h5 class="fw-bold mb-4">Detail Lingkungan</h5>
                        <div class="p-3 rounded-4 bg-light dark:bg-dark mb-3">
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Versi Aplikasi</span>
                                <span class="fw-bold">v1.2.0</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">Database Host</span>
                                <span class="fw-bold">localhost</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2">
                                <span class="text-secondary">PHP Engine</span>
                                <span class="fw-bold"><?= phpversion() ?></span>
                            </div>
                        </div>
                        <div class="mt-4 p-3 border border-warning border-opacity-25 rounded-4 bg-warning bg-opacity-10">
                            <small class="text-warning-emphasis"><i class="bi bi-exclamation-triangle-fill me-1"></i> Jangan membagikan informasi password kepada siapapun untuk menjaga keamanan basis data pakar.</small>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    }
</script>
</body>
</html>