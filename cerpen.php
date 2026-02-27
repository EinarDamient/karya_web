<?php
include "koneksi.php";

// 1. Ambil ID category 'Cerpen'
$cat_query = mysqli_query($conn, "SELECT id FROM sucategories WHERE name LIKE '%Cerpen%' LIMIT 1");
$cat_id = 0;
if ($row_cat = mysqli_fetch_assoc($cat_query)) {
    $cat_id = $row_cat['id'];
}

// 2. Ambil Data Karya
$query = "SELECT works.*, users.username 
          FROM works 
          JOIN users ON works.user_id = users.id 
          WHERE subcategory_id = $cat_id 
          ORDER BY created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kumpulan Cerpen - Poppins Style</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { --bg-cream: #f4f1ea; --brown-dark: #2c1b0e; --brown-light: #5d3a20; --gold-accent: #c5a065; --white-paper: #ffffff; --text-main: #333333; --text-muted: #666666; --shadow: 0 4px 10px rgba(0,0,0,0.08); }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-cream); color: var(--text-main); }
        .navbar { background-color: var(--brown-dark); padding: 15px 40px; border-bottom: 3px solid var(--gold-accent); }
        .logo { color: #fff; font-size: 1.5rem; font-weight: 700; text-decoration: none; }
        .sub-nav-container { max-width: 1000px; margin: 30px auto; border-bottom: 2px solid #e0e0e0; }
        .sub-nav { display: flex; justify-content: center; gap: 30px; }
        .sub-nav-link { padding: 10px 15px; text-decoration: none; color: var(--text-muted); font-weight: 500; border-bottom: 3px solid transparent; transition: 0.3s;}
        .sub-nav-link:hover { color: var(--brown-light); }
        .sub-nav-link.active { color: var(--brown-dark); border-bottom: 3px solid var(--brown-light); font-weight: 700; }
        .container { max-width: 900px; margin: 0 auto; padding: 20px; }
        
        /* Style Khusus Cerpen */
        .work-card { background: var(--white-paper); padding: 30px; margin-bottom: 25px; border-radius: 12px; box-shadow: var(--shadow); border-left: 6px solid var(--brown-light); transition: transform 0.2s; }
        .work-card:hover { transform: translateY(-5px); }
        .work-title { font-size: 1.4rem; font-weight: 700; color: var(--brown-dark); text-decoration: none; }
        .work-meta { font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px; }
        .summary { font-size: 0.95rem; color: #444; margin-bottom: 20px; font-style: italic; }
    </style>
</head>
<body>
    <nav class="navbar"><a href="index.php" class="logo">Lembar Cerita.</a></nav>
    <div class="sub-nav-container">
        <div class="sub-nav">
            <a href="index.php" class="sub-nav-link">Semua</a>
            <a href="cerpen.php" class="sub-nav-link active">Cerpen</a>
            <a href="novel.php" class="sub-nav-link">Novel</a>
            <a href="puisi.php" class="sub-nav-link">Puisi</a>
        </div>
    </div>
    <div class="container">
        
        <?php if(mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <article class="work-card">
                    <a href="baca.php?id=<?= $row['id'] ?>" class="work-title"><?= htmlspecialchars($row['title']) ?></a>
                    <p class="work-meta">Oleh <b><?= htmlspecialchars($row['username']) ?></b> • <?= date('d M Y', strtotime($row['created_at'])) ?></p>
                    <p class="summary">"<?= htmlspecialchars(substr($row['description'], 0, 180)) ?>..."</p>
                </article>
            <?php endwhile; ?>
        <?php else: ?>
            <p style="text-align:center; color: #666;">Belum ada cerpen yang diunggah.</p>
        <?php endif; ?>

    </div>
</body>
</html>