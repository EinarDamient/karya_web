<?php
// rate_karya.php - Endpoint AJAX untuk submit rating
session_start();
include "koneksi.php";
header('Content-Type: application/json');

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    echo json_encode(['success' => false, 'message' => 'Harus login dulu!']);
    exit;
}

$user_id  = (int)$_SESSION['user_id'];
$work_id  = (int)$_POST['work_id'];
$rating   = (int)$_POST['rating'];

if ($rating < 1 || $rating > 5 || $work_id <= 0) {
    echo json_encode(['success' => false, 'message' => 'Rating tidak valid!']);
    exit;
}

// Cek apakah user sudah pernah rate karya ini
// Buat tabel ratings jika belum ada
mysqli_query($conn, "CREATE TABLE IF NOT EXISTS `ratings` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `work_id` INT NOT NULL,
    `user_id` INT NOT NULL,
    `rating` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY `unique_rating` (`work_id`, `user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

// Insert atau update rating user
$check = mysqli_query($conn, "SELECT id FROM ratings WHERE work_id='$work_id' AND user_id='$user_id'");

if (mysqli_num_rows($check) > 0) {
    // Update rating yang sudah ada
    $old = mysqli_fetch_assoc($check);
    mysqli_query($conn, "UPDATE ratings SET rating='$rating' WHERE work_id='$work_id' AND user_id='$user_id'");
} else {
    // Insert rating baru
    mysqli_query($conn, "INSERT INTO ratings (work_id, user_id, rating) VALUES ('$work_id', '$user_id', '$rating')");
}

// Hitung ulang total rating
$r_q = mysqli_query($conn, "SELECT AVG(rating) as avg_r, COUNT(*) as cnt FROM ratings WHERE work_id='$work_id'");
$r_data = mysqli_fetch_assoc($r_q);
$avg   = round($r_data['avg_r'], 1);
$count = $r_data['cnt'];

mysqli_query($conn, "UPDATE works SET rating_total='$avg', rating_count='$count' WHERE id='$work_id'");

echo json_encode(['success' => true, 'avg' => $avg, 'count' => $count]);
