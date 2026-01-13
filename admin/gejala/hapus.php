<?php
include "../../config/db.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM gejala2 WHERE id_gejala='$id'");

header("Location: index.php?hapus=1");
exit;
?>
