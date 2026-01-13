<?php
session_start();
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Konsultasi Pintar | SmartChicken</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1;
            --accent: #28d79f;
            --bg-dark: #060b18;
        }

        body {
            background-color: var(--bg-dark);
            background-image: 
                radial-gradient(circle at 0% 0%, rgba(99, 102, 241, 0.1) 0%, transparent 40%),
                radial-gradient(circle at 100% 100%, rgba(168, 85, 247, 0.1) 0%, transparent 40%);
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #ffffff;
            min-height: 100vh;
            margin: 0;
            display: flex;
            flex-direction: column;
        }

        .consult-header {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .chat-container {
            flex: 1;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            width: 100%;
        }

        .chatbox {
            display: flex;
            flex-direction: column;
            gap: 15px;
            padding-bottom: 120px;
        }

        .msg { display: flex; width: 100%; animation: fadeInUp 0.3s ease; }
        .msg.system { justify-content: flex-start; }
        .msg.user { justify-content: flex-end; }

        .bubble {
            padding: 14px 20px;
            border-radius: 20px;
            max-width: 85%;
            font-size: 15px;
            line-height: 1.6;
            position: relative;
        }

        .system-bubble {
            background: rgba(255, 255, 255, 0.07);
            border: 1px solid rgba(255, 255, 255, 0.1);
            color: #e2e8f0;
            border-bottom-left-radius: 4px;
        }

        .user-bubble {
            background: linear-gradient(135deg, var(--primary), #4f46e5);
            color: white;
            border-bottom-right-radius: 4px;
            box-shadow: 0 4px 15px rgba(99, 102, 241, 0.3);
        }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .input-name-wrapper {
            background: rgba(255, 255, 255, 0.05);
            padding: 15px;
            border-radius: 18px;
            margin-top: 10px;
            border: 1px dashed rgba(255, 255, 255, 0.2);
        }

        #nameInput {
            background: transparent;
            border: none;
            border-bottom: 2px solid rgba(255, 255, 255, 0.2);
            color: white;
            padding: 8px 0;
            width: 100%;
            outline: none;
            margin-bottom: 15px;
            font-size: 16px;
        }

        #sendNameBtn {
            background: white;
            color: var(--bg-dark);
            border: none;
            width: 100%;
            padding: 10px;
            border-radius: 12px;
            font-weight: 700;
            transition: 0.3s;
        }

        .control-bar {
            position: fixed;
            bottom: 30px;
            left: 50%;
            transform: translateX(-50%);
            width: 90%;
            max-width: 500px;
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            padding: 15px;
            border-radius: 25px;
            border: 1px solid rgba(255, 255, 255, 0.1);
            display: none;
            gap: 12px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.4);
        }

        .btn-action { border: none; color: white; padding: 12px; border-radius: 15px; font-weight: 700; transition: 0.2s; }
        .btn-yes { background: #10b981; flex: 2; }
        .btn-no { background: #ef4444; flex: 2; }
        .btn-restart { background: rgba(255, 255, 255, 0.1); flex: 1; }
        
        /* Gaya khusus tombol Lihat Hasil */
        #resultBtn {
            background: linear-gradient(135deg, #6366f1, #a855f7);
            flex: 5;
            display: none;
        }

        #loadingScreen {
            position: fixed; inset: 0; background: var(--bg-dark);
            z-index: 9999; display: none;
            flex-direction: column; justify-content: center; align-items: center;
        }

        .loading-ring {
            width: 80px; height: 80px;
            border: 4px solid rgba(99, 102, 241, 0.1);
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>

<div id="loadingScreen">
    <div class="loading-ring"></div>
    <h5 class="mt-4 fw-bold">Menganalisis Diagnosa...</h5>
</div>

<header class="consult-header text-center">
    <div class="container">
        <h5 class="mb-0 fw-bold"><i class="bi bi-chat-dots-fill text-primary me-2"></i> Mulai Konsultasi</h5>
    </div>
</header>

<div class="chat-container">
    <div id="chatbox" class="chatbox"></div>
</div>

<div class="control-bar" id="controlButtons">
    <button id="restartBtn" class="btn-action btn-restart" title="Ulangi"><i class="bi bi-arrow-clockwise"></i></button>
    
    <div id="answerGroup" class="d-flex gap-2 flex-grow-1">
        <button id="noBtn" class="btn-action btn-no">TIDAK</button>
        <button id="yesBtn" class="btn-action btn-yes">YA</button>
    </div>

    <button id="resultBtn" class="btn-action">
        <i class="bi bi-check2-circle me-2"></i> Lihat Hasil Diagnosa
    </button>
</div>

<script>
let questionCounter = 0; // Menghitung jumlah pertanyaan
let savedRedirectUrl = ""; // Menyimpan URL hasil dari API

function addBubble(type, text) {
    const box = document.getElementById("chatbox");
    const div = document.createElement("div");
    div.className = "msg " + type;
    div.innerHTML = `<div class="bubble ${type}-bubble">${text}</div>`;
    box.appendChild(div);
    window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
}

function startNameInput() {
    addBubble("system", "Halo! Mohon masukkan email dan nama Anda untuk memulai diagnosa.");
    const box = document.getElementById("chatbox");
    const wrap = document.createElement("div");
    wrap.className = "msg system";
    wrap.innerHTML = `
        <div class="bubble system-bubble" style="width: 100%; max-width: 350px;">
            <div class="input-name-wrapper">
                <input id="emailInput" type="email" placeholder="Email (contoh@mail.com)" style="background:transparent; color:white; border:none; border-bottom:1px solid #6366f1; width:100%; margin-bottom:10px; outline:none; padding:5px;">
                <input id="nameInput" type="text" placeholder="Nama Lengkap" style="background:transparent; color:white; border:none; border-bottom:1px solid #6366f1; width:100%; margin-bottom:15px; outline:none; padding:5px;">
                <button id="sendNameBtn" style="width:100%; border-radius:10px; padding:8px;">Mulai Diagnosa</button>
            </div>
        </div>
    `;
    box.appendChild(wrap);
    document.getElementById("sendNameBtn").onclick = sendName;
}

function sendName() {
    let email = document.getElementById("emailInput").value.trim();
    let nama = document.getElementById("nameInput").value.trim();

    if (email === "" || nama === "") {
        alert("Harap isi Email dan Nama dengan lengkap.");
        return;
    }

    // Menghapus kotak input agar chat bersih
    const inputWrapper = document.querySelector('.input-name-wrapper');
    if(inputWrapper) {
        inputWrapper.parentElement.parentElement.remove();
    }
    
    addBubble("user", `Saya <b>${nama}</b> (${email}) ingin melakukan konsultasi.`);

    // Kirim data ke PHP
    fetch("simpan_nama.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: `nama=${encodeURIComponent(nama)}&email=${encodeURIComponent(email)}`
    })
    .then(response => response.json()) // Bagian ini akan error jika simpan_nama.php tidak kirim JSON
    .then(res => {
        if(res.status === "success") {
            setTimeout(() => {
                // Menghitung Prior berdasarkan total data [cite: 8, 9]
                addBubble("system", `Terima kasih. Jawab pertanyaan diawah ini.`);
                startConsultation(); // Ini akan memanggil pertanyaan pertama dari api.php
            }, 600);
        } else {
            console.error(res.message);
            addBubble("system", "Maaf, gagal menyimpan data ke database.");
        }
    })
    .catch(err => {
        console.error("Error:", err);
        addBubble("system", "Terjadi kesalahan sistem. Pastikan koneksi database benar.");
    });
}

function startConsultation() {
    fetch("/spk_ayam/api.php", {
        method:"POST",
        headers:{ "Content-Type":"application/json" },
        body:JSON.stringify({ action:"start" })
    })
    .then(r => r.json())
    .then(res => {
        questionCounter = 1; // Pertanyaan pertama
        addBubble("system", res.question);
        document.getElementById("controlButtons").style.display = "flex";
    });
}

document.getElementById("yesBtn").onclick = () => sendAnswer("YA");
document.getElementById("noBtn").onclick = () => sendAnswer("TIDAK");

function sendAnswer(ans) {
    addBubble("user", ans);
    
    // Nonaktifkan tombol sementara agar tidak double klik saat loading
    document.getElementById("yesBtn").disabled = true;
    document.getElementById("noBtn").disabled = true;

    fetch("/spk_ayam/api.php", {
        method:"POST",
        headers:{ "Content-Type":"application/json" },
        body:JSON.stringify({ action:"answer", answer:ans })
    })
    .then(r => r.json())
    .then(res => {
        // Kembalikan tombol ke kondisi aktif
        document.getElementById("yesBtn").disabled = false;
        document.getElementById("noBtn").disabled = false;

        // Cek apakah API memberikan instruksi redirect (diagnosa selesai)
        if (res.redirect) {
            savedRedirectUrl = res.redirect;
            showResultState(); // Tampilkan tombol hasil jika API sudah punya jawaban
            return;
        }

        // Tambah hitungan SETELAH jawaban diproses
        questionCounter++;

        // Jika sudah mencapai batas 20 pertanyaan tapi API belum redirect
        if (questionCounter > 20) {
            showResultState();
        } else {
            // Jika belum 20, tampilkan pertanyaan berikutnya dari API
            addBubble("system", res.next_question);
        }
    })
    .catch(err => {
        console.error("Error:", err);
        addBubble("system", "Terjadi kesalahan koneksi. Coba lagi.");
    });
}

function showResultState() {
    // 1. Sembunyikan kontainer tombol YA dan TIDAK sepenuhnya
    document.getElementById("answerGroup").setAttribute("style", "display: none !important");
    
    // 2. Munculkan tombol Lihat Hasil
    const rBtn = document.getElementById("resultBtn");
    rBtn.style.display = "block";
    
    // 3. Beri pesan penutup
    addBubble("system", "<b>Analisis Selesai.</b> Semua gejala telah dicatat. Silakan klik tombol di bawah untuk melihat hasil diagnosa.");

    rBtn.onclick = () => {
        document.getElementById("loadingScreen").style.display = "flex";
        setTimeout(() => {
            window.location = savedRedirectUrl || "hasil.php";
        }, 800);
    };
}

document.getElementById("restartBtn").onclick = () => {
    if(confirm("Ulangi konsultasi dari awal?")) location.reload();
};

window.onload = () => startNameInput();
</script>
</body>
</html>