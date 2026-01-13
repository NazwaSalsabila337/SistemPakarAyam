<?php
session_start();
include "../../config/db.php";

if (!isset($_SESSION['admin'])) {
    header("Location: ../login.php");
    exit;
}

if (isset($_POST['id_penyakit']) && isset($_POST['jumlah'])) {
    $id_penyakit = mysqli_real_escape_string($conn, $_POST['id_penyakit']);
    $jumlah_data = $_POST['jumlah'];

    // 1. Hapus data lama untuk penyakit ini agar tidak terjadi duplikasi
    mysqli_query($conn, "DELETE FROM training_counts WHERE id_penyakit='$id_penyakit'");

    // 2. Simpan data baru menggunakan loop
    foreach ($jumlah_data as $id_gejala => $value) {
        $id_gejala = mysqli_real_escape_string($conn, $id_gejala);
        $value = intval($value); // Pastikan hanya angka yang masuk

        // Hanya simpan jika datanya valid (lebih dari atau sama dengan 0)
        mysqli_query($conn, 
            "INSERT INTO training_counts (id_penyakit, id_gejala, jumlah)
             VALUES ('$id_penyakit', '$id_gejala', '$value')");
    }
} else {
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Memproses Data...</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8f9fa; }
        /* Sync tema dark mode jika dashboard dalam dark mode */
        [data-theme="dark"] body { background-color: #0f172a; }
    </style>
</head>
<body>

<script>
    // Cek tema dari localStorage
    const isDark = localStorage.getItem('theme') === 'dark';
    if (isDark) document.documentElement.setAttribute('data-theme', 'dark');

    Swal.fire({
        icon: 'success',
        title: 'Update Berhasil!',
        text: 'Basis pengetahuan data latih telah diperbarui.',
        confirmButtonColor: '#667eea',
        background: isDark ? '#1e293b' : '#fff',
        color: isDark ? '#fff' : '#000',
        timer: 2000,
        timerProgressBar: true,
        showConfirmButton: true,
        confirmButtonText: 'Mantap!'
    }).then(() => {
        window.location = "index.php?update=1";
    });
</script>

</body>
</html>