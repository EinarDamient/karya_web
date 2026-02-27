<?php
include "koneksi.php";

// 1. TANGKAP ID category DARI URL
$id_sub = isset($_GET['id']) ? intval($_GET['id']) : 0;
$nama_category = "category Tidak Ditemukan";

// 2. CEK NAMA category DI DATABASE
if ($id_sub > 0 && isset($conn)) {
    $q_nama = mysqli_query($conn, "SELECT name FROM sucategories WHERE id = $id_sub");
    if ($q_nama && mysqli_num_rows($q_nama) > 0) {
        $data_cat = mysqli_fetch_assoc($q_nama);
        $nama_category = $data_cat['name'];
    }
}

// 3. LOGIKA BACA VS LIST (Sama kayak cerpen.php)
$mode = 'list';
$detail_karya = null;

if (isset($_GET['baca_id'])) {
    $id_karya = intval($_GET['baca_id']);
    $q_karya = mysqli_query($conn, "SELECT * FROM works WHERE id = $id_karya");
    if ($q_karya && mysqli_num_rows($q_karya) > 0) {
        $mode = 'baca';
        $detail_karya = mysqli_fetch_assoc($q_karya);
    }
}

// 4. AMBIL DAFTAR KARYA SESUAI category INI
$list_karya = mysqli_query($conn, "SELECT * FROM works WHERE subcategory_id = $id_sub ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $nama_category ?></title>
    <style>
        body { margin: 0; background-color: #f4f4f9; font-family: 'Segoe UI', sans-serif; }
        .container { max-width: 900px; margin: 30px auto; background: white; padding: 30px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); min-height: 500px; }
        
        /* Style Card */
        .card { border-bottom: 1px solid #eee; padding: 20px 0; }
        .card h3 { margin: 0 0 10px; color: #007bff; }
        .btn-baca { display: inline-block; background: #007bff; color: white; padding: 8px 15px; text-decoration: none; border-radius: 4px; font-size: 14px; }
        .btn-baca:hover { background: #0056b3; }
        .btn-back { display: inline-block; margin-bottom: 20px; text-decoration: none; color: #555; font-weight: bold; }
        .konten-cerita { line-height: 1.8; margin-top: 20px; text-align: justify; }
    </style>
</head>
<body>

    <?php include "navbar.php"; ?>

    <div class="container">

        <?php if ($mode == 'baca'): ?>
            <a href="subcategory.php?id=<?= $id_sub ?>" class="btn-back">← Kembali ke Daftar</a>
            <h1><?= htmlspecialchars($detail_karya['title']) ?></h1>
            <small>Penulis: <?= htmlspecialchars($detail_karya['author']) ?></small>
            <hr>
            <div class="konten-cerita">
                <?= nl2br(htmlspecialchars($detail_karya['content'])) ?>
            </div>

        <?php else: ?>
            <h1>📂 category: <?= htmlspecialchars($nama_category) ?></h1>
            <p>Daftar karya dalam category ini.</p>
            <hr>

            <?php if (mysqli_num_rows($list_karya) > 0): ?>
                <?php while ($row = mysqli_fetch_assoc($list_karya)): ?>
                    <div class="card">
                        <h3><?= htmlspecialchars($row['title']) ?></h3>
                        <p><?= htmlspecialchars(substr($row['description'], 0, 150)) ?>...</p>
                        <a href="subcategory.php?id=<?= $id_sub ?>&baca_id=<?= $row['id'] ?>" class="btn-baca">Baca Sekarang →</a>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="text-align:center; padding: 50px; color: gray;">
                    <p>Belum ada karya di category <strong><?= $nama_category ?></strong>.</p>
                    <small>Coba pilih category lain atau upload karya baru.</small>
                </div>
            <?php endif; ?>

        <?php endif; ?>

    </div>

</body>
</html>