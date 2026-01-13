<?php
session_start();
file_put_contents("debug.txt", print_r($_POST, true));
header('Content-Type: application/json');

// Menyesuaikan path ke folder config
if (!@include("config/db.php")) {
    echo json_encode(["status" => "error", "message" => "File config/db.php tidak ditemukan"]);
    exit;
}

// Pastikan variabel koneksi di db.php bernama $conn, jika berbeda silakan ganti
if (isset($_POST['nama']) && isset($_POST['email'])) {
    
    $nama  = mysqli_real_escape_string($conn, trim($_POST['nama']));
    $email = mysqli_real_escape_string($conn, trim($_POST['email']));

    $_SESSION['user_name']  = $nama;
    $_SESSION['user_email'] = $email;

    
    $query = "INSERT INTO konsultasi (user_name, email, tanggal) VALUES ('$nama', '$email', NOW())";

    if (mysqli_query($conn, $query)) {
        // Ambil ID yang baru saja dibuat
        $_SESSION['last_id_konsultasi'] = mysqli_insert_id($conn); 
        echo json_encode(["status" => "success"]);
    } else {
        echo json_encode(["status" => "error", "message" => mysqli_error($conn)]);
    }
} else {
    echo json_encode(["status" => "error", "message" => "Data tidak lengkap"]);
}
exit;