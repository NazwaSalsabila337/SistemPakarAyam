<?php
session_start();
include "../config/db.php";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND password='$password'");

    if (mysqli_num_rows($query) > 0) {
        $row = mysqli_fetch_assoc($query);
        $_SESSION['admin'] = $row['fullname'];
        $_SESSION['user_id'] = $row['id'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Akses ditolak! Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Login | Expert System Ayam</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --accent: #4361ee;
            --accent-glow: rgba(67, 97, 238, 0.3);
            --bg-dark: #050a18;
        }

        body {
            background-color: var(--bg-dark);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: 'Plus Jakarta Sans', sans-serif;
            margin: 0;
            overflow: hidden;
            color: white;
        }

        /* Animated Background Particles */
        .particles {
            position: absolute;
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .dot {
            position: absolute;
            background: var(--accent);
            border-radius: 120%;
            opacity: 0.3;
            filter: blur(2px);
            animation: float-around 20s infinite linear;
        }

        @keyframes float-around {
            from { transform: translate(0, 0); }
            to { transform: translate(100vw, 100vh); }
        }

        /* Card Style */
        .login-box {
            width: 100%;
            max-width: 420px;
            padding: 20px 20px;
            background: rgba(15, 23, 42, 0.6);
            backdrop-filter: blur(25px) saturate(180%);
            -webkit-backdrop-filter: blur(25px) saturate(180%);
            border: 1px solid rgba(255, 255, 255, 0.1);
            border-radius: 35px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            z-index: 10;
            position: relative;
        }

        .login-box::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            border-radius: 35px;
            padding: 2px;
            background: linear-gradient(135deg, rgba(255,255,255,0.2), transparent, rgba(67, 97, 238, 0.3));
            -webkit-mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            mask: linear-gradient(#fff 0 0) content-box, linear-gradient(#fff 0 0);
            -webkit-mask-composite: xor;
            mask-composite: exclude;
            pointer-events: none;
        }

        /* Logo & Titles */
        .brand-logo {
            width: 100px;
            height: 100px;
            background: rgba(255,255,255,0.05);
            border-radius: 25px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            transition: 0.5s;
        }

        .brand-logo img { width: 70px; filter: drop-shadow(0 0 10px var(--accent)); }

        .title-text h2 { font-weight: 800; letter-spacing: -1px; margin-bottom: 5px; }
        .title-text p { color: #94a3b8; font-size: 14px; margin-bottom: 35px; }

        /* Form Inputs */
        .input-wrapper { margin-bottom: 20px; position: relative; }
        .input-wrapper label {
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--accent);
            margin-bottom: 8px;
            display: block;
        }

        .input-field {
            width: 100%;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px;
            padding: 14px 20px;
            color: white;
            transition: 0.3s;
            outline: none;
        }

        .input-field:focus {
            background: rgba(255,255,255,0.07);
            border-color: var(--accent);
            box-shadow: 0 0 20px var(--accent-glow);
        }

        /* Button */
        .btn-submit {
            width: 100%;
            padding: 16px;
            border-radius: 18px;
            border: none;
            background: linear-gradient(135deg, #4361ee, #3a0ca3);
            color: white;
            font-weight: 800;
            font-size: 15px;
            letter-spacing: 1px;
            margin-top: 15px;
            transition: 0.4s;
            box-shadow: 0 10px 20px rgba(67, 97, 238, 0.2);
        }

        .btn-submit:hover {
            transform: translateY(-3px) scale(1.02);
            box-shadow: 0 15px 30px rgba(67, 97, 238, 0.4);
        }

        /* Error Alert */
        .error-msg {
            background: rgba(239, 68, 68, 0.15);
            color: #ff8080;
            padding: 12px;
            border-radius: 12px;
            font-size: 13px;
            border: 1px solid rgba(239, 68, 68, 0.2);
            margin-bottom: 20px;
            text-align: center;
        }

        /* Toggle Password */
        .toggle-pass {
            position: absolute;
            right: 15px;
            top: 42px;
            color: #64748b;
            cursor: pointer;
        }
    </style>
</head>
<body>

    <div class="particles" id="particles"></div>

    <div class="login-box">
        <div class="brand-logo">
            <img src="../assets/img/ayam1.png" alt="Logo">
        </div>

        <div class="title-text text-center">
            <h2>Welcome Back</h2>
            <p>Silakan login untuk mengelola sistem pakar.</p>
        </div>

        <?php if (isset($error)): ?>
            <div class="error-msg anim-shake">
                <i class="bi bi-shield-lock-fill me-2"></i> <?= $error ?>
            </div>
        <?php endif; ?>

        <form method="POST">
            <div class="input-wrapper">
                <label>Username</label>
                <input type="text" name="username" class="input-field" placeholder="Masukkan username..." required autocomplete="off">
            </div>

            <div class="input-wrapper">
                <label>Password</label>
                <input type="password" name="password" id="passInput" class="input-field" placeholder="••••••••" required>
                <i class="bi bi-eye toggle-pass" id="toggleIcon" onclick="togglePassword()"></i>
            </div>

            <button type="submit" name="login" class="btn-submit">
                AUTHENTICATION <i class="bi bi-arrow-right-short ms-1"></i>
            </button>
        </form>

        <div class="text-center mt-4">
            <p class="mb-0" style="color: #475569; font-size: 12px;">Expert System Diagnosis Ayam &copy; 2025</p>
        </div>
    </div>

    <script>
        // Particle Background Generator
        const container = document.getElementById('particles');
        for (let i = 0; i < 20; i++) {
            const dot = document.createElement('div');
            dot.className = 'dot';
            const size = Math.random() * 5 + 2 + 'px';
            dot.style.width = size;
            dot.style.height = size;
            dot.style.top = Math.random() * 100 + 'vh';
            dot.style.left = Math.random() * 100 + 'vw';
            dot.style.animationDuration = (Math.random() * 10 + 10) + 's';
            dot.style.animationDelay = (Math.random() * 5) + 's';
            container.appendChild(dot);
        }

        // Toggle Password Visibility
        function togglePassword() {
            const input = document.getElementById('passInput');
            const icon = document.getElementById('toggleIcon');
            if (input.type === "password") {
                input.type = "text";
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = "password";
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>