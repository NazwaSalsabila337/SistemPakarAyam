<?php
include "../../config/db.php";

$id = $_GET['id'];

mysqli_query($conn, "DELETE FROM penyakit WHERE id_penyakit='$id'");

header("Location: index.php?hapus=1");
exit;
?>
