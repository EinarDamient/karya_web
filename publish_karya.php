<?php
// publish_karya.php - Publish karya yang masih draft
session_start();
include "koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php"); exit;
}

$user_id = (int)$_SESSION['user_id'];
$id      = (int)$_POST['id'];

// Pastikan pemilik karya
$q = mysqli_query($conn, "SELECT id FROM works WHERE id='$id' AND user_id='$user_id'");
if (!$q || mysqli_num_rows($q) == 0) {
    header("location:profil.php"); exit;
}

mysqli_query($conn, "UPDATE works SET status='published' WHERE id='$id' AND user_id='$user_id'");
header("location:baca.php?id=$id");
exit;
