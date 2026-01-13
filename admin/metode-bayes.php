<?php 
session_start();
include "../config/db.php";
if (!isset($_SESSION['admin'])) { header("Location: login.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Metode Naive Bayes - SPK Ayam</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    
    <script>
    window.MathJax = {
        tex: { inlineMath: [['$', '$'], ['\\(', '\\)']] },
        svg: { fontCache: 'global' }
    };
    </script>
    <script id="MathJax-script" async src="https://cdn.jsdelivr.net/npm/mathjax@3/es5/tex-svg.js"></script>
    <style>
        :root {
            --primary: #667eea;
            --secondary: #764ba2;
            --bg: #f8f9fa;
            --card: #ffffff;
            --text: #2d3748;
        }

        [data-theme="dark"] {
            --bg: #0f172a;
            --card: #1e293b;
            --text: #f1f5f9;
        }

        body { 
            background: var(--bg); 
            color: var(--text); 
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: 0.3s;
        }

        /* Hero Header */
        .hero-section {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 30px;
            padding: 50px;
            color: white;
            margin-bottom: 40px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(102, 126, 234, 0.2);
        }

        .hero-section i.bg-icon {
            position: absolute;
            right: -20px;
            bottom: -20px;
            font-size: 200px;
            opacity: 0.1;
        }

        /* Glassmorphism Card */
        .formula-card {
            background: var(--card);
            border-radius: 24px;
            border: 1px solid rgba(255,255,255,0.1);
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            text-align: center;
        }

        .math-box {
            background: rgba(102, 126, 234, 0.05);
            padding: 30px;
            border-radius: 20px;
            display: inline-block;
            border: 2px dashed var(--primary);
            margin: 20px 0;
        }

        /* Flow Steps */
        .flow-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 25px;
            margin-top: 40px;
        }

        .step-card {
            background: var(--card);
            padding: 30px;
            border-radius: 24px;
            position: relative;
            border: 1px solid rgba(0,0,0,0.03);
            transition: 0.3s;
        }

        .step-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: white;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 20px;
            margin-bottom: 20px;
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .btn-back {
            background: var(--card);
            color: var(--text);
            border: none;
            padding: 12px 25px;
            border-radius: 15px;
            font-weight: 600;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            transition: 0.3s;
        }

        .btn-back:hover {
            background: var(--primary);
            color: white;
        }

       /* Perbaikan agar teks rumus muncul di Dark Mode */
        [data-theme="dark"] .math-box h2,
        [data-theme="dark"] .math-box {
            color: #ffffff !important;
        }

        [data-theme="dark"] .formula-card strong {
            color: #ffffff;
        }

        /* Pastikan label Posterior, Likelihood, Prior juga kontras */
        [data-theme="dark"] .bg-light {
            background-color: rgba(255, 255, 255, 0.05) !important;
            color: #ffffff !important;
        }

        [data-theme="dark"] .text-secondary {
            color: #cbd5e1 !important; /* Warna abu terang agar terbaca */
        }
    </style>
</head>
<body class="p-4 p-md-5">

<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-5">
        <a href="dashboard.php" class="btn-back text-decoration-none">
            <i class="bi bi-arrow-left me-2"></i>Dashboard
        </a>
    </div>

    <div class="hero-section">
        <i class="bi bi-cpu bg-icon"></i>
        <div class="row align-items-center">
            <div class="col-lg-7">
                <span class="badge bg-white text-primary px-3 py-2 rounded-pill mb-3 fw-bold">Kecerdasan Buatan</span>
                <h1 class="display-4 fw-extrabold mb-3" style="font-weight: 800;">Naive Bayes Classifier</h1>
                <p class="lead opacity-75">Mesin inferensi yang digunakan untuk mendiagnosis penyakit ayam berdasarkan probabilitas kemunculan gejala secara statistik.</p>
            </div>
            <div class="col-lg-5 d-none d-lg-block">
                <div class="text-center">
                    <i class="bi bi-calculator-fill" style="font-size: 120px;"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="formula-card mb-5">
        <h4 class="fw-bold mb-2">The Golden Formula</h4>
        <p class="text-secondary mb-4">Rumus dasar Teorema Bayes yang digunakan oleh sistem ini:</p>
        <div class="math-box">
            <h2 class="m-0">
                $$P(H|E) = \frac{P(E|H) \cdot P(H)}{P(E)}$$
            </h2>
        </div>
        <div class="row mt-4 justify-content-center text-start">
            <div class="col-md-3">
                <div class="p-3 border-start border-primary border-4 bg-light dark:bg-dark mb-2 rounded">
                    <small class="text-secondary d-block">Posterior</small>
                    <strong>P(H|E)</strong>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 border-start border-info border-4 bg-light mb-2 rounded">
                    <small class="text-secondary d-block">Likelihood</small>
                    <strong>P(E|H)</strong>
                </div>
            </div>
            <div class="col-md-3">
                <div class="p-3 border-start border-warning border-4 bg-light mb-2 rounded">
                    <small class="text-secondary d-block">Prior</small>
                    <strong>P(H)</strong>
                </div>
            </div>
        </div>
    </div>

    <h3 class="fw-bold mb-4 mt-5"><i class="bi bi-diagram-3 me-2 text-primary"></i> Alur Kerja Sistem</h3>
    <div class="flow-container">
        <div class="step-card">
            <div class="step-number">01</div>
            <h5 class="fw-bold">Knowledge Base</h5>
            <p class="text-secondary small">Sistem membaca data dari tabel <code>penyakit</code> dan <code>gejala</code> yang sudah diinput oleh pakar sebagai pengetahuan dasar.</p>
        </div>

        <div class="step-card">
            <div class="step-number">02</div>
            <h5 class="fw-bold">Evidence Gathering</h5>
            <p class="text-secondary small">User memasukkan gejala klinis yang ditemukan pada ayam. Gejala ini dianggap sebagai <em>Evidence</em> (E).</p>
        </div>

        <div class="step-card">
            <div class="step-number">03</div>
            <h5 class="fw-bold">Statistical Counting</h5>
            <p class="text-secondary small">Sistem menghitung probabilitas setiap penyakit berdasarkan data di tabel <code>training_counts</code> menggunakan Naive Bayes.</p>
        </div>

        <div class="step-card">
            <div class="step-number">04</div>
            <h5 class="fw-bold">Final Diagnosis</h5>
            <p class="text-secondary small">Penyakit dengan nilai probabilitas paling tinggi dipilih sebagai hasil diagnosis akhir yang muncul di laporan.</p>
        </div>
    </div>

    <div class="mt-5 p-4 rounded-4 bg-primary bg-opacity-10 border border-primary border-opacity-25 text-center">
        <p class="m-0 text-primary fw-600">
            <i class="bi bi-info-circle-fill me-2"></i> 
            Sistem ini bersifat dinamis. Semakin banyak data latih (<em>Training Data</em>) yang diinput, hasil diagnosis akan semakin akurat.
        </p>
    </div>
</div>

<script>
    // Theme Loader
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    }
</script>



</body>
</html>