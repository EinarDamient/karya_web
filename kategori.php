<?php
include "koneksi.php";

$sub_id = $_GET['sub'] ?? 0;

$sub = mysqli_fetch_assoc(
  mysqli_query($conn, "SELECT * FROM sucategories WHERE id = $sub_id")
);
?>

<h1><?= $sub['name'] ?? 'category tidak ditemukan' ?></h1>
