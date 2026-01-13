<?php 
session_start();
include "../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit;
}

// Ambil statistik
$jumlah_penyakit = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM penyakit"))['jml'];
$jumlah_gejala   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM gejala2"))['jml'];
$jumlah_training = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM training_counts"))['jml'];
$jumlah_riwayat  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) AS jml FROM konsultasi"))['jml'];

// Ambil konsultasi terbaru untuk notifikasi
$notif_query = mysqli_query($conn, "SELECT * FROM konsultasi ORDER BY tanggal DESC LIMIT 5");
$notif_count = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM konsultasi WHERE DATE(tanggal) = CURDATE()"));

// Data untuk chart (contoh)
$chart_data_query = mysqli_query($conn, "SELECT p.nama, COUNT(k.id) as jumlah 
                                         FROM penyakit p 
                                         LEFT JOIN konsultasi k ON k.hasil_summary LIKE CONCAT('%', p.nama, '%')
                                         GROUP BY p.id_penyakit");
$chart_labels = [];
$chart_values = [];
while($row = mysqli_fetch_assoc($chart_data_query)) {
    $chart_labels[] = $row['nama'];
    $chart_values[] = $row['jumlah'];
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Dashboard Admin - SPK Penyakit Ayam</title>

<!-- Bootstrap -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<!-- Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">

<!-- Google Font -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
    :root {
        --primary-color: #667eea;
        --secondary-color: #764ba2;
        --sidebar-width: 280px;
        --navbar-height: 70px;
        
        /* Light Mode Colors */
        --bg-primary: #f8f9fa;
        --bg-secondary: #ffffff;
        --text-primary: #2d3748;
        --text-secondary: #718096;
        --border-color: #e2e8f0;
        --shadow: rgba(0, 0, 0, 0.1);
        
        /* Sidebar Colors */
        --sidebar-bg: linear-gradient(180deg, #667eea 0%, #764ba2 100%);
        --sidebar-text: #ffffff;
        --sidebar-hover: rgba(255, 255, 255, 0.15);
    }

    [data-theme="dark"] {
        --bg-primary: #1a202c;
        --bg-secondary: #2d3748;
        --text-primary: #f7fafc;
        --text-secondary: #cbd5e0;
        --border-color: #4a5568;
        --shadow: rgba(0, 0, 0, 0.3);
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        transition: background-color 0.3s ease, color 0.3s ease;
    }

    body {
        font-family: 'Inter', sans-serif;
        background: var(--bg-primary);
        color: var(--text-primary);
        overflow-x: hidden;
    }

    /* ============================== 
       SIDEBAR MODERN
    ================================ */
    .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        height: 100vh;
        width: var(--sidebar-width);
        background: var(--sidebar-bg);
        z-index: 1000;
        display: flex; /* Tambahkan ini */
        flex-direction: column; /* Tambahkan ini */
        box-shadow: 4px 0 15px var(--shadow);
        transition: all 0.3s ease;
    }

    .sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .sidebar::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.1);
    }

    .sidebar::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.3);
        border-radius: 10px;
    }

    .sidebar-header {
        padding: 0 25px 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.15);
        margin-bottom: 20px;
    }

    .sidebar-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        color: white;
        font-size: 24px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .sidebar-logo img {
        width: 40px;
        height: 40px;
        filter: brightness(0) invert(1);
    }

    .sidebar-subtitle {
        color: rgba(255, 255, 255, 0.8);
        font-size: 13px;
        margin-left: 52px;
    }

    .sidebar-menu {
        flex: 1; /* Mengisi ruang yang tersedia */
        overflow-y: auto; /* Scroll jika menu kepanjangan */
        padding: 10px 0;
    }

    .menu-section-title {
        padding: 15px 25px 10px;
        font-size: 11px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: rgba(255, 255, 255, 0.6);
    }

    .sidebar a {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 12px 25px;
        color: var(--sidebar-text);
        text-decoration: none;
        font-size: 15px;
        font-weight: 500;
        transition: all 0.3s ease;
        border-left: 3px solid transparent;
    }

    .sidebar a:hover,
    .sidebar a.active {
        background: var(--sidebar-hover);
        border-left-color: white;
    }

    .sidebar a i {
        width: 20px;
        font-size: 18px;
    }

    .sidebar-footer {
        padding: 20px 25px;
        border-top: 1px solid rgba(255, 255, 255, 0.15);
        background: transparent; /* Pastikan tidak menimpa dengan warna solid */
    }

    .logout-btn {
        width: 100%;
        padding: 12px;
        background: rgba(239, 68, 68, 0.9);
        color: white;
        border: none;
        border-radius: 10px;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.3s;
    }

    .logout-btn:hover {
        background: rgba(220, 38, 38, 1);
        transform: translateY(-2px);
    }

    .sidebar-menu::-webkit-scrollbar {
        width: 5px;
    }
    .sidebar-menu::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 10px;
    }

    /* ============================== 
       NAVBAR MODERN
    ================================ */
    .navbar-modern {
        position: fixed;
        top: 0;
        left: var(--sidebar-width);
        right: 0;
        height: var(--navbar-height);
        background: var(--bg-secondary);
        padding: 0 30px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 2px 10px var(--shadow);
        z-index: 999;
    }

    .navbar-left h4 {
        font-size: 22px;
        font-weight: 700;
        color: var(--text-primary);
        margin: 0;
    }

    .navbar-left p {
        font-size: 13px;
        color: var(--text-secondary);
        margin: 0;
    }

    .navbar-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    /* Theme Toggle */
    .theme-toggle {
        position: relative;
        width: 60px;
        height: 30px;
        background: var(--border-color);
        border-radius: 30px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .theme-toggle::before {
        content: '☀️';
        position: absolute;
        left: 5px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 16px;
    }

    .theme-toggle::after {
        content: '';
        position: absolute;
        left: 3px;
        top: 3px;
        width: 24px;
        height: 24px;
        background: white;
        border-radius: 50%;
        transition: all 0.3s;
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }

    [data-theme="dark"] .theme-toggle::before {
        content: '🌙';
        left: auto;
        right: 5px;
    }

    [data-theme="dark"] .theme-toggle::after {
        left: calc(100% - 27px);
    }

    [data-theme="dark"] .theme-toggle {
        background: var(--primary-color);
    }

    /* Notification Bell */
    .notification-bell {
        position: relative;
        width: 40px;
        height: 40px;
        background: var(--bg-primary);
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.3s;
    }

    .notification-bell:hover {
        background: var(--primary-color);
        color: white;
    }

    .notification-bell i {
        font-size: 20px;
    }

    .notification-badge {
        position: absolute;
        top: -5px;
        right: -5px;
        width: 20px;
        height: 20px;
        background: #ef4444;
        color: white;
        border-radius: 50%;
        font-size: 11px;
        font-weight: 700;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: pulse 2s infinite;
    }

    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    /* Notification Dropdown */
    .notification-dropdown {
        position: absolute;
        top: 60px;
        right: 30px;
        width: 380px;
        max-height: 500px;
        background: var(--bg-secondary);
        border-radius: 15px;
        box-shadow: 0 10px 30px var(--shadow);
        display: none;
        overflow: hidden;
        z-index: 1000;
    }

    .notification-dropdown.show {
        display: block;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .notification-header {
        padding: 15px 20px;
        border-bottom: 1px solid var(--border-color);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .notification-header h6 {
        margin: 0;
        font-weight: 700;
        color: var(--text-primary);
    }

    .mark-read {
        font-size: 12px;
        color: var(--primary-color);
        cursor: pointer;
        text-decoration: none;
    }

    .notification-list {
        max-height: 400px;
        overflow-y: auto;
    }

    .notification-item {
        padding: 15px 20px;
        border-bottom: 1px solid var(--border-color);
        cursor: pointer;
        transition: all 0.3s;
    }

    .notification-item:hover {
        background: var(--bg-primary);
    }

    .notification-item.unread {
        background: rgba(102, 126, 234, 0.05);
    }

    .notification-title {
        font-weight: 600;
        font-size: 14px;
        color: var(--text-primary);
        margin-bottom: 5px;
    }

    .notification-text {
        font-size: 13px;
        color: var(--text-secondary);
        margin-bottom: 5px;
    }

    .notification-time {
        font-size: 11px;
        color: var(--text-secondary);
    }

    /* User Profile */
    .user-profile {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 8px 15px;
        background: var(--bg-primary);
        border-radius: 25px;
        cursor: pointer;
        transition: all 0.3s;
    }

    .user-profile:hover {
        background: var(--primary-color);
        color: white;
    }

    .user-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 16px;
    }

    .user-info {
        display: flex;
        flex-direction: column;
    }

    .user-name {
        font-weight: 600;
        font-size: 14px;
        color: var(--text-primary);
    }

    .user-role {
        font-size: 11px;
        color: var(--text-secondary);
    }

    .user-profile:hover .user-name,
    .user-profile:hover .user-role {
        color: white;
    }

    /* ============================== 
       CONTENT AREA
    ================================ */
    .content {
        margin-left: var(--sidebar-width);
        margin-top: var(--navbar-height);
        padding: 30px;
        min-height: calc(100vh - var(--navbar-height));
    }

    /* Welcome Banner */
    .welcome-banner {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        padding: 30px;
        border-radius: 20px;
        color: white;
        margin-bottom: 30px;
        position: relative;
        overflow: hidden;
    }

    .welcome-banner::before {
        content: '🐔';
        position: absolute;
        right: 30px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 120px;
        opacity: 0.15;
    }

    .welcome-banner h2 {
        font-size: 28px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .welcome-banner p {
        font-size: 15px;
        opacity: 0.95;
        margin: 0;
    }

    /* Stats Cards */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: var(--bg-secondary);
        padding: 25px;
        border-radius: 18px;
        box-shadow: 0 2px 10px var(--shadow);
        transition: all 0.3s;
        cursor: pointer;
        border: 1px solid var(--border-color);
    }

    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px var(--shadow);
    }

    .stat-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 15px;
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .stat-icon.blue {
        background: linear-gradient(135deg, #4299e1, #3182ce);
        color: white;
    }

    .stat-icon.green {
        background: linear-gradient(135deg, #48bb78, #38a169);
        color: white;
    }

    .stat-icon.orange {
        background: linear-gradient(135deg, #ed8936, #dd6b20);
        color: white;
    }

    .stat-icon.red {
        background: linear-gradient(135deg, #f56565, #e53e3e);
        color: white;
    }

    .stat-trend {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 600;
    }

    .stat-trend.up {
        background: rgba(72, 187, 120, 0.15);
        color: #38a169;
    }

    .stat-trend.down {
        background: rgba(245, 101, 101, 0.15);
        color: #e53e3e;
    }

    .stat-value {
        font-size: 36px;
        font-weight: 800;
        color: var(--text-primary);
        margin-bottom: 5px;
    }

    .stat-label {
        color: var(--text-secondary);
        font-size: 14px;
        font-weight: 500;
    }

    /* Chart Section */
    .chart-section {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
        margin-bottom: 30px;
    }

    .chart-card {
        background: var(--bg-secondary);
        padding: 25px;
        border-radius: 18px;
        box-shadow: 0 2px 10px var(--shadow);
        border: 1px solid var(--border-color);
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
    }

    .chart-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--text-primary);
    }

    .chart-filter {
        padding: 8px 15px;
        border: 1px solid var(--border-color);
        border-radius: 8px;
        font-size: 13px;
        background: var(--bg-primary);
        color: var(--text-primary);
        cursor: pointer;
    }

    /* Recent Activity */
    .activity-list {
        display: flex;
        flex-direction: column;
        gap: 15px;
    }

    .activity-item {
        display: flex;
        gap: 15px;
        padding: 15px;
        background: var(--bg-primary);
        border-radius: 12px;
        transition: all 0.3s;
    }

    .activity-item:hover {
        transform: translateX(5px);
    }

    .activity-icon {
        width: 45px;
        height: 45px;
        border-radius: 10px;
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
    }

    .activity-content {
        flex: 1;
    }

    .activity-title {
        font-weight: 600;
        font-size: 14px;
        color: var(--text-primary);
        margin-bottom: 3px;
    }

    .activity-desc {
        font-size: 13px;
        color: var(--text-secondary);
    }

    .activity-time {
        font-size: 11px;
        color: var(--text-secondary);
        margin-top: 5px;
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .chart-section {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .sidebar {
            left: -280px;
        }

        .sidebar.active {
            left: 0;
        }

        .navbar-modern {
            left: 0;
        }

        .content {
            margin-left: 0;
        }

        .stats-grid {
            grid-template-columns: 1fr;
        }

        .navbar-left h4 {
            font-size: 18px;
        }

        .user-info {
            display: none;
        }
    }

    /* Mobile Menu Toggle */
    .menu-toggle {
        display: none;
        width: 40px;
        height: 40px;
        background: var(--primary-color);
        border: none;
        border-radius: 10px;
        color: white;
        font-size: 20px;
        cursor: pointer;
    }

    @media (max-width: 768px) {
        .menu-toggle {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    }
</style>
</head>

<body>

<!-- ============================  
       SIDEBAR
=============================== -->
<div class="sidebar" id="sidebar">
    <div class="sidebar-header">
        <div class="sidebar-logo">
            <i class="bi bi-heart-pulse-fill"></i>
            <span>SPK Ayam</span>
        </div>
        <div class="sidebar-subtitle">Sistem Pakar Diagnosis</div>
    </div>

    <div class="sidebar-menu">
        <div class="menu-section-title">Menu Utama</div>
        <a href="dashboard.php" class="active">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>
        <a href="riwayat/index.php">
            <i class="bi bi-clock-history"></i>
            <span>Riwayat Konsultasi</span>
        </a>

        <div class="menu-section-title">Data Master</div>
        <a href="penyakit/index.php">
            <i class="bi bi-virus"></i>
            <span>Data Penyakit</span>
        </a>
        <a href="gejala/index.php">
            <i class="bi bi-list-check"></i>
            <span>Data Gejala</span>
        </a>
        <a href="training/index.php">
            <i class="bi bi-cpu"></i>
            <span>Data Training</span>
        </a>

        <div class="menu-section-title">Sistem</div>
        <a href="metode-bayes.php">
            <i class="bi bi-calculator"></i>
            <span>Metode Naive Bayes</span>
        </a>
        <a href="pengaturan.php">
            <i class="bi bi-gear"></i>
            <span>Pengaturan</span>
        </a>
    </div>

    <div class="sidebar-footer">
        <button class="logout-btn" data-bs-toggle="modal" data-bs-target="#logoutModal">
            <i class="bi bi-box-arrow-right me-2"></i>Logout
        </button>
    </div>
</div>

<!-- ============================  
       NAVBAR
=============================== -->
<div class="navbar-modern">
    <div class="navbar-left">
        <button class="menu-toggle" onclick="toggleSidebar()">
            <i class="bi bi-list"></i>
        </button>
        <div>
            <h4>Dashboard</h4>
            <p><?php echo date('l, d F Y'); ?></p>
        </div>
    </div>

    <div class="navbar-right">
        <!-- Theme Toggle -->
        <div class="theme-toggle" onclick="toggleTheme()" title="Toggle Dark/Light Mode"></div>

        <!-- Notification Bell -->
        <div class="notification-bell" onclick="toggleNotification()">
            <i class="bi bi-bell"></i>
            <?php if($notif_count > 0): ?>
            <span class="notification-badge"><?= $notif_count ?></span>
            <?php endif; ?>
        </div>

        <!-- User Profile -->
        <div class="user-profile">
            <div class="user-avatar">
                <?= strtoupper(substr($_SESSION['admin'], 0, 1)) ?>
            </div>
            <div class="user-info">
                <div class="user-name"><?= $_SESSION['admin'] ?></div>
                <div class="user-role">Administrator</div>
            </div>
        </div>
    </div>
</div>

<!-- Notification Dropdown -->
<div class="notification-dropdown" id="notificationDropdown">
    <div class="notification-header">
        <h6>Notifikasi</h6>
        <a href="#" class="mark-read">Tandai sudah dibaca</a>
    </div>
    <div class="notification-list">
        <?php while($notif = mysqli_fetch_assoc($notif_query)): ?>
        <div class="notification-item <?= (date('Y-m-d', strtotime($notif['tanggal'])) == date('Y-m-d')) ? 'unread' : '' ?>">
            <div class="notification-title">Konsultasi Baru</div>
            <div class="notification-text">
                <?= $notif['user_name'] ?> - <?= $notif['hasil_summary'] ?>
            </div>
            <div class="notification-time">
                <i class="bi bi-clock"></i> <?= date('d/m/Y H:i', strtotime($notif['tanggal'])) ?>
            </div>
        </div>
        <?php endwhile; ?>
    </div>
</div>

<!-- ============================  
       CONTENT
=============================== -->
<div class="content">
    <!-- Welcome Banner -->
    <div class="welcome-banner">
        <h2>Selamat Datang, <?= $_SESSION['admin'] ?>! 👋</h2>
        <p>Sistem Pakar Diagnosis Penyakit Ayam Menggunakan Metode Naive Bayes</p>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon blue">
                    <i class="bi bi-list-ul"></i>
                </div>
                <div class="stat-trend up">
                    <i class="bi bi-arrow-up"></i> 12%
                </div>
            </div>
            <div class="stat-value"><?= $jumlah_gejala ?></div>
            <div class="stat-label">Total Gejala</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon green">
                    <i class="bi bi-virus"></i>
                </div>
                <div class="stat-trend up">
                    <i class="bi bi-arrow-up"></i> 8%
                </div>
            </div>
            <div class="stat-value"><?= $jumlah_penyakit ?></div>
            <div class="stat-label">Total Penyakit</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon orange">
                    <i class="bi bi-bar-chart-fill"></i>
                </div>
                <div class="stat-trend up">
                    <i class="bi bi-arrow-up"></i> 15%
                </div>
            </div>
            <div class="stat-value"><?= $jumlah_training ?></div>
            <div class="stat-label">Data Training</div>
        </div>

        <div class="stat-card">
            <div class="stat-header">
                <div class="stat-icon red">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div class="stat-trend up">
                    <i class="bi bi-arrow-up"></i> <?= $notif_count ?> Hari Ini
                </div>
            </div>
            <div class="stat-value"><?= $jumlah_riwayat ?></div>
            <div class="stat-label">Total Konsultasi</div>
        </div>
    </div>

    <div class="chart-section">
        <div class="chart-card">
            <div class="chart-header">
                <h5 class="chart-title">Statistik Penyakit Terdeteksi</h5>
                <select class="chart-filter">
                    <option>Semua Waktu</option>
                    <option>Bulan Ini</option>
                </select>
            </div>
            <div style="height: 300px;">
                <canvas id="diseaseChart"></canvas>
            </div>
        </div>

        <div class="chart-card">
            <div class="chart-header">
                <h5 class="chart-title">Aktivitas Terbaru</h5>
                <a href="riwayat/index.php" class="text-decoration-none text-primary small font-weight-bold">Lihat Semua</a>
            </div>
            <div class="activity-list">
                <?php 
                // Reset pointer query notifikasi untuk digunakan di sini
                mysqli_data_seek($notif_query, 0);
                if(mysqli_num_rows($notif_query) > 0):
                    while($act = mysqli_fetch_assoc($notif_query)): 
                ?>
                <div class="activity-item">
                    <div class="activity-icon">
                        <i class="bi bi-person-check"></i>
                    </div>
                    <div class="activity-content">
                        <div class="activity-title"><?= $act['user_name'] ?></div>
                        <div class="activity-desc">Terdiagnosis <strong><?= $act['hasil_summary'] ?></strong></div>
                        <div class="activity-time"><?= date('H:i', strtotime($act['tanggal'])) ?> • <?= date('d M Y', strtotime($act['tanggal'])) ?></div>
                    </div>
                </div>
                <?php 
                    endwhile;
                else:
                    echo "<p class='text-center text-muted'>Belum ada aktivitas.</p>";
                endif; 
                ?>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="logoutModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 20px;">
            <div class="modal-body p-5 text-center">
                <div class="mb-4">
                    <i class="bi bi-exclamation-circle text-danger" style="font-size: 60px;"></i>
                </div>
                <h4 class="mb-3" style="font-weight: 700;">Konfirmasi Logout</h4>
                <p class="text-secondary mb-4">Apakah Anda yakin ingin mengakhiri sesi ini? Perubahan yang belum disimpan mungkin akan hilang.</p>
                <div class="d-flex gap-3 justify-content-center">
                    <button type="button" class="btn btn-light px-4 py-2" data-bs-dismiss="modal" style="border-radius: 10px;">Batal</button>
                    <a href="logout.php" class="btn btn-danger px-4 py-2" style="border-radius: 10px;">Ya, Keluar</a>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
    // 1. Toggle Sidebar (Mobile)
    function toggleSidebar() {
        document.getElementById('sidebar').classList.toggle('active');
    }

    // 2. Toggle Theme (Dark/Light)
    function toggleTheme() {
        const body = document.documentElement;
        if (body.getAttribute('data-theme') === 'dark') {
            body.setAttribute('data-theme', 'light');
            localStorage.setItem('theme', 'light');
        } else {
            body.setAttribute('data-theme', 'dark');
            localStorage.setItem('theme', 'dark');
        }
    }

    // Load saved theme
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    }

    // 3. Toggle Notification Dropdown
    function toggleNotification() {
        document.getElementById('notificationDropdown').classList.toggle('show');
    }

    // Close dropdowns when clicking outside
    window.onclick = function(event) {
        if (!event.target.closest('.notification-bell')) {
            document.getElementById('notificationDropdown').classList.remove('show');
        }
    }

    // 4. Chart.js Implementation
    const ctx = document.getElementById('diseaseChart').getContext('2d');
    const diseaseChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: <?= json_encode($chart_labels) ?>,
            datasets: [{
                label: 'Jumlah Kasus',
                data: <?= json_encode($chart_values) ?>,
                backgroundColor: 'rgba(102, 126, 234, 0.6)',
                borderColor: 'rgba(102, 126, 234, 1)',
                borderWidth: 2,
                borderRadius: 8,
                barThickness: 30
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: 'rgba(0,0,0,0.05)' }
                },
                x: {
                    grid: { display: false }
                }
            }
        }
    });
</script>

</body>
</html>