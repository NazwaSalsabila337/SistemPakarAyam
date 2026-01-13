<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pakar Diagnosa Ayam | Naive Bayes</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>

    <style>
        :root {
            --primary-glow: radial-gradient(rgba(102, 126, 234, 0.3), rgba(102, 126, 234, 0));
            --secondary-glow: radial-gradient(rgba(118, 75, 162, 0.3), rgba(118, 75, 162, 0));
        }

        body {
            background-color: #060b18;
            background-image: 
                radial-gradient(circle at 0% 0%, rgba(102, 126, 234, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 100% 100%, rgba(118, 75, 162, 0.15) 0%, transparent 50%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #ffffff;
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: "";
            position: absolute;
            width: 300px; height: 300px;
            background: var(--primary-glow);
            top: 10%; left: 10%; z-index: -1;
        }

        .navbar-premium {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            padding: 15px 0;
        }
        .navbar-brand {
            font-weight: 800;
            background: linear-gradient(135deg, #fff 0%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            font-size: 1.5rem;
        }

        /* Button Admin di Navbar */
        .btn-admin {
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 12px;
            padding: 8px 18px;
            font-weight: 600;
            font-size: 14px;
            transition: 0.3s;
            text-decoration: none;
        }
        .btn-admin:hover {
            background: rgba(255, 255, 255, 0.2);
            color: #a5b4fc;
            border-color: #a5b4fc;
        }

        .hero-container {
            padding-top: 140px;
            padding-bottom: 60px;
        }
        .hero-card {
            background: rgba(255, 255, 255, 0.04);
            backdrop-filter: blur(20px);
            border-radius: 40px;
            padding: 60px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .title-gradient {
            font-size: 3.5rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 25px;
            background: linear-gradient(to right, #ffffff 30%, #a5b4fc 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .desc-text {
            color: #94a3b8;
            font-size: 1.15rem;
            line-height: 1.8;
            margin-bottom: 35px;
        }

        /* Style untuk kotak informasi dokter */
        .doctor-info {
            background: rgba(165, 180, 252, 0.1); /* Background transparan kebiruan */
            border-left: 3px solid #a5b4fc;       /* Garis vertikal di kiri */
            padding: 12px 20px;
            border-radius: 0 15px 15px 0;
            margin-bottom: 35px;
            display: inline-flex;
            align-items: center;
        }
        .doctor-name {
            color: #e2e8f0;
            font-size: 0.95rem;
            font-weight: 600;
            margin: 0;
        }

        .btn-start {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            padding: 18px 45px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 1.1rem;
            color: white;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }
        .btn-start:hover {
            transform: scale(1.05) translateY(-5px);
            box-shadow: 0 20px 30px rgba(102, 126, 234, 0.5);
            color: white;
        }

        .img-wrapper { position: relative; }
        .chicken-main {
            width: 100%;
            max-width: 380px;
            filter: drop-shadow(0 0 30px rgba(102, 126, 234, 0.3));
            animation: floating 3s infinite ease-in-out;
        }
        @keyframes floating {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-20px); }
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.03);
            border: 1px solid rgba(255, 255, 255, 0.05);
            padding: 30px;
            border-radius: 28px;
            transition: 0.3s;
            height: 100%;
        }
        .feature-item:hover {
            background: rgba(255, 255, 255, 0.06);
            border-color: rgba(102, 126, 234, 0.3);
            transform: translateY(-10px);
        }
        .icon-box {
            width: 60px; height: 60px;
            background: rgba(102, 126, 234, 0.1);
            color: #a5b4fc;
            display: flex; align-items: center; justify-content: center;
            border-radius: 18px;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }

        #loader {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background: #060b18;
            z-index: 9999;
            display: none;
            justify-content: center; align-items: center;
            flex-direction: column;
        }
        .spinner-custom {
            width: 60px; height: 60px;
            border: 4px solid rgba(102, 126, 234, 0.1);
            border-top: 4px solid #667eea;
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
        }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        footer {
            padding: 40px 0;
            border-top: 1px solid rgba(255, 255, 255, 0.05);
            color: #64748b;
        }

        @media (max-width: 768px) {
            .title-gradient { font-size: 2.2rem; }
            .hero-card { padding: 30px; border-radius: 30px; }
            .btn-admin { padding: 5px 12px; font-size: 12px; }
        }
    </style>
</head>
<body>

    <div id="loader">
        <div class="spinner-custom"></div>
        <h6 class="mt-3 fw-bold animate__animated animate__pulse animate__infinite">Menganalisis...</h6>
    </div>

    <nav class="navbar navbar-expand-lg navbar-premium fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#">
                <i class="bi bi-shield-plus me-2 text-primary"></i>CHICKEN-EXPERT
            </a>
            
            <div class="ms-auto">
                <a href="admin/login.php" class="btn-admin">
                    <i class="bi bi-person-lock me-2"></i>Admin Login
                </a>
            </div>
        </div>
    </nav>

    <div class="container hero-container">
        <div class="hero-card animate__animated animate__fadeIn">
            <div class="row align-items-center">
                <div class="col-lg-7 text-center text-lg-start">
                    <h6 class="text-primary fw-bold text-uppercase mb-3" style="letter-spacing: 3px;">Smart Poultry Care</h6>
                    <h1 class="title-gradient">Cegah Penyakit Ayam Lebih Dini.</h1>
                    <p class="desc-text">
                        Gunakan teknologi ini untuk mendeteksi kesehatan ayam kesayangan Anda hanya dengan menjawab beberapa gejala klinis.
                    </p>

                    <div class="doctor-info animate__animated animate__fadeInLeft animate__delay-1s">
                        <i class="bi bi-person-badge text-primary me-3 fs-5"></i>
                        <p class="doctor-name">
                            Dokter Penanggung Jawab: <span class="text-white">drh. Doh Kyung Soo</span>
                        </p>
                    </div>
                    
                    <button onclick="startApp()" class="btn btn-start animate__animated animate__pulse animate__infinite">
                        Mulai Konsultasi Sekarang <i class="bi bi-arrow-right ms-2"></i>
                    </button>
                </div>
                <div class="col-lg-5 mt-5 mt-lg-0 text-center">
                    <div class="img-wrapper">
                        <img src="assets/img/ayam.png" class="chicken-main" alt="Icon Ayam">
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-5 g-4 justify-content-center">
            <div class="col-md-4">
                <div class="feature-item text-center">
                    <div class="icon-box mx-auto"><i class="bi bi-lightning-charge-fill"></i></div>
                    <h5 class="fw-bold">Real-time Result</h5>
                    <p class="text-secondary small">Hasil diagnosa keluar dalam hitungan detik setelah gejala diinputkan.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-item text-center">
                    <div class="icon-box mx-auto"><i class="bi bi-shield-check"></i></div>
                    <h5 class="fw-bold">Data Validated</h5>
                    <p class="text-secondary small">Basis pengetahuan diambil dari data pakar kesehatan hewan ternak.</p>
                </div>
            </div>
            <div class="col-md-4">
                <div class="feature-item text-center">
                    <div class="icon-box mx-auto"><i class="bi bi-fingerprint"></i></div>
                    <h5 class="fw-bold">Simple Access</h5>
                    <p class="text-secondary small">Tidak perlu login, langsung mulai konsultasi kapan saja dan di mana saja.</p>
                </div>
            </div>
        </div>
    </div>

    <footer class="text-center">
        <div class="container">
            <p class="mb-0 small">© 2025 SPK Diagnosa Ayam | Dikembangkan Oleh Kelompok 2 5SIB System Infromation</p>
        </div>
    </footer>

    <script>
        function startApp() {
            // Tampilkan loader
            document.getElementById('loader').style.display = 'flex';
            
            // Loading lebih cepat (800ms)
            setTimeout(() => {
                window.location.href = 'konsultasi.php';
            }, 800);
        }
    </script>

</body>
</html>