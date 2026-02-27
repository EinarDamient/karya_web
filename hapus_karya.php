<?php
// hapus_karya.php
session_start();
include "koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php"); exit;
}

$user_id = (int)$_SESSION['user_id'];
$role    = $_SESSION['role'] ?? 'user';
$id      = (int)$_GET['id'];

// Ambil data karya
$q = mysqli_query($conn, "SELECT * FROM works WHERE id='$id'");
$work = mysqli_fetch_assoc($q);

if (!$work) { header("location:profil.php"); exit; }

// Hanya pemilik atau admin yang boleh hapus
if ($work['user_id'] != $user_id && $role != 'admin') {
    header("location:index.php"); exit;
}

// Hapus file fisik
if ($work['cover_image'] && file_exists($work['cover_image'])) unlink($work['cover_image']);
if ($work['file_path']   && file_exists($work['file_path']))   unlink($work['file_path']);

// Hapus dari DB
mysqli_query($conn, "DELETE FROM works WHERE id='$id'");
mysqli_query($conn, "DELETE FROM ratings WHERE work_id='$id'");

header("location:profil.php?msg=deleted");
exit;
