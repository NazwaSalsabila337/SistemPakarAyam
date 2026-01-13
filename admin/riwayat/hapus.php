<?php
require "../../config/db.php";

$id = intval($_GET['id'] ?? 0);

mysqli_query($conn, "DELETE FROM konsultasi WHERE id = $id");

header("Location: index.php?hapus=success");
exit;
