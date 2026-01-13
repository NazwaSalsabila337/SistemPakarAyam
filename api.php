<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

session_start();
include "config/db.php";

$input = json_decode(file_get_contents("php://input"), true);
$action = $input['action'] ?? '';

/* ============================================================
   RESET
============================================================ */
if ($action == 'reset') {
    session_destroy();
    echo json_encode(["success" => true]);
    exit;
}

/* ============================================================
   START
============================================================ */
if ($action == 'start') {
    // ambil dari tabel gejala2, kolom id_gejala tetap dipakai
    $q = mysqli_query($conn, "SELECT id_gejala, teks FROM gejala2 WHERE status = 1 ORDER BY id_gejala ASC");

    $gejala = [];
    while ($row = mysqli_fetch_assoc($q)) {
        $gejala[] = $row;
    }

    if (count($gejala) == 0) {
        echo json_encode(["error" => "Data gejala kosong"]);
        exit;
    }

    $_SESSION['gejala_list'] = $gejala;
    $_SESSION['index'] = 0;
    $_SESSION['jawaban'] = [];

    echo json_encode([
        "question" => "Apakah ayam mengalami: <b>" . $gejala[0]['teks'] . "</b> ?"
    ]);
    exit;
}

/* ============================================================
   JAWAB YA/TIDAK
============================================================ */
if ($action == 'answer') {
    if (!isset($_SESSION['gejala_list'])) {
        echo json_encode(["error" => "Sesi belum dimulai"]);
        exit;
    }

    $gejala = $_SESSION['gejala_list'];
    $index = $_SESSION['index'];
    $ans = $input['answer'] ?? "TIDAK";

    // Simpan jawaban ke session
    $gid = $gejala[$index]['id_gejala'];
    $_SESSION['jawaban'][$gid] = $ans;
    
    $_SESSION['index']++;
    $next_index = $_SESSION['index'];

    // 1. JIKA MASIH ADA PERTANYAAN BERIKUTNYA
    if (isset($gejala[$next_index])) {
        $next_txt = $gejala[$next_index]['teks'];
        echo json_encode([
            "next_question" => "Apakah ayam mengalami: <b>$next_txt</b> ?"
        ]);
        exit;
    } 

    // 2. JIKA PERTANYAAN SUDAH HABIS (DIAGNOSA SELESAI)
    else {
        // Ambil ID dari session yang dibuat di simpan_nama.php
        $id_konsultasi = $_SESSION['last_id_konsultasi'] ?? null;
        
        if ($id_konsultasi) {
            // Kita simpan jawaban user dalam format JSON ke database
            $jawaban_json = mysqli_real_escape_string($conn, json_encode($_SESSION['jawaban']));
            
            // Lakukan UPDATE, bukan INSERT. Ini agar email dan jawaban bersatu di satu ID.
            $query_update = "UPDATE konsultasi SET 
                             jawaban_json = '$jawaban_json' 
                             WHERE id = '$id_konsultasi'";
            
            mysqli_query($conn, $query_update);
        }

        // Arahkan ke hasil.php untuk perhitungan Naive Bayes
        echo json_encode(["redirect" => "hasil.php"]);
        exit;
    }
}

// Default
echo json_encode(["error" => "Action tidak dikenali"]);
exit;
?>
