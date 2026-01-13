<?php
session_start();
include "../../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

$id_p = mysqli_real_escape_string($conn, $_GET['id']);

// Data penyakit
$penyakit_query = mysqli_query($conn, "SELECT * FROM penyakit WHERE id_penyakit='$id_p'");
$penyakit = mysqli_fetch_assoc($penyakit_query);

if (!$penyakit) {
    header("Location: index.php");
    exit;
}

// Daftar gejala + jumlah data latih
$gejala = mysqli_query($conn, 
    "SELECT g.*, 
            COALESCE(t.jumlah, 0) AS jumlah 
     FROM gejala2 g
     LEFT JOIN training_counts t 
        ON t.id_gejala = g.id_gejala 
       AND t.id_penyakit = '$id_p'
     ORDER BY g.id_gejala ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Data Latih - <?= $penyakit['nama'] ?></title>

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

        .header-section {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border-radius: 0 0 40px 40px;
            padding: 60px 0 100px 0;
            color: white;
            margin-bottom: -60px;
        }

        .card-premium {
            background: var(--card);
            border: none;
            border-radius: 24px;
            padding: 30px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            margin-bottom: 100px;
        }

        .btn-back-custom {
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: none;
            padding: 8px 18px;
            border-radius: 12px;
            backdrop-filter: blur(10px);
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-back-custom:hover { background: rgba(255, 255, 255, 0.3); color: white; transform: translateX(-5px); }

        .table thead th {
            background: transparent;
            color: var(--primary);
            font-weight: 700;
            text-transform: uppercase;
            font-size: 12px;
            letter-spacing: 1px;
            border-bottom: 2px solid rgba(102, 126, 234, 0.1);
        }

        .input-jumlah {
            width: 100px;
            text-align: center;
            border-radius: 12px;
            border: 2px solid rgba(0,0,0,0.05);
            font-weight: 700;
            padding: 10px;
            transition: 0.3s;
        }
        .input-jumlah:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(102, 126, 234, 0.1);
        }

        [data-theme="dark"] .input-jumlah {
            background-color: #0f172a;
            color: white;
            border-color: #334155;
        }

        .floating-footer {
            position: fixed;
            bottom: 20px;
            left: 50%;
            transform: translateX(-50%);
            background: var(--card);
            padding: 15px 30px;
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0,0,0,0.2);
            display: flex;
            align-items: center;
            gap: 20px;
            z-index: 1000;
            border: 1px solid rgba(102, 126, 234, 0.2);
        }

        .btn-save-custom {
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
        }
        .btn-save-custom:hover { transform: translateY(-3px); box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4); }

        .total-badge {
            background: rgba(102, 126, 234, 0.1);
            color: var(--primary);
            padding: 8px 15px;
            border-radius: 10px;
            font-weight: 700;
        }

        .kode-g {
            background: #f1f5f9;
            color: #475569;
            padding: 4px 10px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }
        [data-theme="dark"] .kode-g { background: #334155; color: #cbd5e1; }
    </style>
</head>
<body>

<div class="header-section text-center">
    <div class="container">
        <a href="index.php" class="btn-back-custom mb-4 inline-block">
            <i class="bi bi-arrow-left me-2"></i> Kembali
        </a>
        <h1 class="fw-bold mb-1">Kelola Frekuensi Gejala</h1>
        <p class="opacity-75">Penyakit: <span class="fw-bold text-warning"><?= htmlspecialchars($penyakit['nama']) ?></span></p>
    </div>
</div>

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card-premium">
                <form action="update.php" method="post" id="formLatih">
                    <input type="hidden" name="id_penyakit" value="<?= $id_p ?>">

                    <div class="table-responsive">
                        <table class="table align-middle">
                            <thead>
                                <tr>
                                    <th width="100" class="text-center">KODE</th>
                                    <th>INDIKATOR GEJALA</th>
                                    <th width="180" class="text-center">JUMLAH DATA</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php 
                                $total = 0;
                                while ($g = mysqli_fetch_assoc($gejala)): 
                                    $total += $g['jumlah'];
                                ?>
                                <tr>
                                    <td class="text-center">
                                        <span class="kode-g">G<?= $g['id_gejala'] ?></span>
                                    </td>
                                    <td class="fw-medium"><?= htmlspecialchars($g['teks']) ?></td>
                                    <td class="text-center">
                                        <input type="number" 
                                               class="form-control input-jumlah mx-auto" 
                                               name="jumlah[<?= $g['id_gejala'] ?>]" 
                                               value="<?= $g['jumlah'] ?>" 
                                               min="0"
                                               onchange="updateLiveTotal()">
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            </tbody>
                        </table>
                    </div>

                    <div class="floating-footer">
                        <div class="total-badge">
                            <i class="bi bi-database-check me-2"></i>
                            Total: <span id="liveTotal"><?= $total ?></span>
                        </div>
                        <button type="submit" name="simpan" class="btn-save-custom">
                            <i class="bi bi-cloud-arrow-up-fill me-2"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>

<script>
    // Theme Loader
    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    }

    // Hitung Total Secara Live saat input diubah
    function updateLiveTotal() {
        let total = 0;
        const inputs = document.querySelectorAll('.input-jumlah');
        inputs.forEach(input => {
            total += parseInt(input.value) || 0;
        });
        document.getElementById('liveTotal').innerText = total;
    }
</script>

</body>
</html>