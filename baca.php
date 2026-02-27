<?php
session_start();
include "koneksi.php";

// Ambil ID karya
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header("location:index.php"); exit; }

// Cek login untuk navbar
$is_logged_in = isset($_SESSION['status']) && $_SESSION['status'] == "login";
$user_id   = $is_logged_in ? $_SESSION['user_id'] : 0;
$nama_user = $is_logged_in ? $_SESSION['username'] : '';
$role_user = $is_logged_in ? (isset($_SESSION['role']) ? $_SESSION['role'] : 'user') : '';
$inisial   = $nama_user ? strtoupper(substr($nama_user, 0, 1)) : '';

// Ambil data karya (JOIN dengan users)
$sql = "SELECT w.*, u.username, u.id as author_id
        FROM works w
        LEFT JOIN users u ON w.user_id = u.id
        WHERE w.id = '$id' AND (w.status = 'published' OR w.status IS NULL OR w.user_id = '$user_id')";
$result = mysqli_query($conn, $sql);

if (!$result || mysqli_num_rows($result) == 0) {
    // Karya tidak ditemukan
    ?><!DOCTYPE html>
    <html><head><meta charset="UTF-8"><title>Karya Tidak Ditemukan</title>
    <style>body{font-family:sans-serif;display:flex;justify-content:center;align-items:center;height:100vh;background:#f4f1ea;}
    .box{text-align:center;}.box h2{color:#2c1b0e;}.box a{color:#c5a065;}</style>
    </head><body><div class="box"><h2>😅 Karya tidak ditemukan atau belum dipublikasikan.</h2><br><a href="index.php">← Kembali ke Beranda</a></div></body></html>
    <?php exit;
}

$work = mysqli_fetch_assoc($result);

// Update view count
mysqli_query($conn, "UPDATE works SET views = views + 1 WHERE id = '$id'");

// Hitung rating
$avg_rating = ($work['rating_count'] > 0) ? round($work['rating_total'] / $work['rating_count'], 1) : 0;

// Ambil karya lain dari author yang sama
$other_works_q = mysqli_query($conn, "SELECT id, title, subcategory FROM works WHERE user_id='{$work['user_id']}' AND id != '$id' AND status='published' LIMIT 5");

// Format tanggal
$tgl = date('d F Y', strtotime($work['created_at']));
$author_name = $work['username'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($work['title']) ?> - Arsip Karya</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&family=Lora:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --bg-cream: #f4f1ea; --brown-dark: #2c1b0e; --brown-light: #5d3a20;
            --gold-accent: #c5a065; --white-paper: #ffffff; --text-main: #333;
            --shadow: 0 4px 15px rgba(0,0,0,0.08);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background: var(--bg-cream); color: var(--text-main); }
        a { text-decoration: none; color: inherit; transition: 0.3s; }
        ul { list-style: none; }

        /* NAVBAR */
        .navbar { background-color: var(--brown-dark); padding: 0 40px; height: 70px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 999; box-shadow: 0 4px 12px rgba(0,0,0,0.2); border-bottom: 3px solid var(--gold-accent); }
        .logo { color: #fff; font-size: 1.4rem; font-weight: 700; }
        .nav-menu { display: flex; gap: 5px; align-items: center; height: 100%; }
        .dropdown-item { position: relative; height: 100%; display: flex; align-items: center; padding: 0 15px; cursor: pointer; }
        .dropdown-item > a, .user-trigger { color: #e0e0e0; font-weight: 500; display: flex; align-items: center; gap: 8px; font-size: 0.9rem; }
        .dropdown-item:hover > a, .dropdown-item:hover .user-trigger { color: var(--gold-accent); }
        .dropdown-content { display: none; position: absolute; top: 100%; left: 0; background: var(--white-paper); min-width: 200px; box-shadow: 0 8px 16px rgba(0,0,0,0.15); border-radius: 0 0 6px 6px; padding: 10px 0; border-top: 3px solid var(--brown-light); z-index: 1000; }
        .dropdown-item:hover .dropdown-content { display: block; }
        .dropdown-content a { display: block; padding: 10px 20px; color: var(--text-main); font-size: 0.9rem; }
        .dropdown-content a:hover { background: #f9f9f9; color: var(--brown-light); }
        .avatar-circle { width: 32px; height: 32px; background: var(--gold-accent); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: var(--brown-dark); font-weight: 700; font-size: 0.85rem; }

        /* LAYOUT */
        .page-wrapper { max-width: 1100px; margin: 0 auto; padding: 30px 20px 60px; display: grid; grid-template-columns: 1fr 300px; gap: 30px; align-items: start; }
        .breadcrumb { font-size: 0.82rem; color: #999; margin-bottom: 20px; grid-column: 1/-1; }
        .breadcrumb a { color: var(--gold-accent); }

        /* MAIN CONTENT */
        .main-content {}
        
        /* WORK HEADER */
        .work-header { background: var(--white-paper); border-radius: 12px; overflow: hidden; box-shadow: var(--shadow); margin-bottom: 25px; }
        .work-cover { width: 100%; max-height: 400px; object-fit: cover; display: block; }
        .work-cover-placeholder { width: 100%; height: 200px; background: linear-gradient(135deg, var(--brown-dark), var(--brown-light)); display: flex; align-items: center; justify-content: center; }
        .work-cover-placeholder i { font-size: 4rem; color: rgba(197,160,101,0.5); }
        .work-header-body { padding: 30px; }
        
        .work-badges { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 15px; }
        .badge { padding: 4px 14px; border-radius: 20px; font-size: 0.75rem; font-weight: 600; }
        .badge-cat { background: var(--brown-dark); color: white; }
        .badge-sub { background: var(--gold-accent); color: var(--brown-dark); }
        .badge-genre { background: #f0f0f0; color: #666; }
        .badge-draft { background: #fff3cd; color: #856404; }

        .work-title { font-size: 1.8rem; font-weight: 800; color: var(--brown-dark); line-height: 1.3; margin-bottom: 15px; font-family: 'Lora', serif; }
        
        .work-meta { display: flex; align-items: center; gap: 20px; flex-wrap: wrap; font-size: 0.85rem; color: #888; margin-bottom: 20px; padding-bottom: 20px; border-bottom: 1px solid #eee; }
        .work-meta .author { display: flex; align-items: center; gap: 8px; }
        .author-avatar { width: 30px; height: 30px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 0.8rem; color: var(--brown-dark); }
        .author-name { font-weight: 600; color: var(--brown-dark); }
        .work-meta span { display: flex; align-items: center; gap: 5px; }

        .work-synopsis { background: #fffdf5; border-left: 4px solid var(--gold-accent); padding: 15px 20px; border-radius: 0 8px 8px 0; font-size: 0.9rem; color: #555; line-height: 1.7; margin-bottom: 5px; font-style: italic; }

        /* KARYA TULIS */
        .work-body { padding: 30px; background: white; border-radius: 12px; box-shadow: var(--shadow); }
        .work-body .ql-content { font-family: 'Lora', serif; font-size: 1rem; line-height: 2; color: #2d2d2d; }
        .work-body .ql-content h1, .work-body .ql-content h2, .work-body .ql-content h3 { font-family: 'Poppins', sans-serif; color: var(--brown-dark); margin: 20px 0 10px; }
        .work-body .ql-content p { margin-bottom: 1.2em; }
        .work-body .ql-content blockquote { border-left: 4px solid var(--gold-accent); margin: 20px 0; padding: 10px 20px; background: #fffdf5; font-style: italic; color: #555; border-radius: 0 6px 6px 0; }

        /* KARYA NON-TULIS (gambar/file) */
        .work-image-display { text-align: center; padding: 20px 0; }
        .work-image-display img { max-width: 100%; border-radius: 10px; box-shadow: 0 4px 20px rgba(0,0,0,0.1); }
        .work-file-download { display: inline-flex; align-items: center; gap: 10px; padding: 14px 25px; background: var(--brown-dark); color: white; border-radius: 8px; font-weight: 600; margin-top: 15px; }
        .work-file-download:hover { background: var(--brown-light); }

        /* SIDEBAR */
        .sidebar {}
        .sidebar-card { background: var(--white-paper); border-radius: 12px; padding: 20px; box-shadow: var(--shadow); margin-bottom: 20px; }
        .sidebar-card h3 { font-size: 0.9rem; font-weight: 700; color: var(--brown-dark); margin-bottom: 15px; padding-bottom: 10px; border-bottom: 2px solid var(--bg-cream); }

        /* RATING */
        .rating-display { text-align: center; margin-bottom: 15px; }
        .rating-big { font-size: 2.5rem; font-weight: 800; color: var(--brown-dark); }
        .stars { color: var(--gold-accent); font-size: 1.1rem; margin: 5px 0; }
        .rating-count { font-size: 0.8rem; color: #999; }
        .rating-input { display: flex; justify-content: center; gap: 5px; font-size: 1.5rem; color: #ddd; cursor: pointer; }
        .rating-input i.hover, .rating-input i.selected { color: var(--gold-accent); }
        .btn-rate { width: 100%; margin-top: 10px; padding: 10px; background: var(--brown-dark); color: white; border: none; border-radius: 8px; font-family: 'Poppins'; font-weight: 600; cursor: pointer; font-size: 0.85rem; }
        .btn-rate:hover { background: var(--brown-light); }

        /* STATS */
        .stats-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 10px; }
        .stat-item { text-align: center; padding: 12px; background: var(--bg-cream); border-radius: 8px; }
        .stat-num { font-size: 1.3rem; font-weight: 700; color: var(--brown-dark); }
        .stat-label { font-size: 0.75rem; color: #888; }

        /* OTHER WORKS */
        .other-work-item { display: flex; gap: 10px; align-items: center; padding: 10px 0; border-bottom: 1px solid #f0f0f0; }
        .other-work-item:last-child { border-bottom: none; }
        .other-work-num { font-size: 1.2rem; font-weight: 800; color: var(--gold-accent); min-width: 25px; }
        .other-work-info { flex: 1; }
        .other-work-title { font-size: 0.85rem; font-weight: 600; color: var(--brown-dark); }
        .other-work-title:hover { color: var(--gold-accent); }
        .other-work-sub { font-size: 0.75rem; color: #999; }

        /* OWNER ACTIONS */
        .owner-actions { display: flex; gap: 10px; }
        .btn-edit { flex: 1; padding: 10px; background: var(--gold-accent); color: var(--brown-dark); border: none; border-radius: 8px; font-family: 'Poppins'; font-weight: 700; cursor: pointer; font-size: 0.85rem; text-align: center; display: flex; align-items: center; justify-content: center; gap: 6px; }
        .btn-edit:hover { background: #d4a957; }
        .btn-delete { flex: 1; padding: 10px; background: #fff0f0; color: #c0392b; border: 1px solid #f8c6c6; border-radius: 8px; font-family: 'Poppins'; font-weight: 600; cursor: pointer; font-size: 0.85rem; display: flex; align-items: center; justify-content: center; gap: 6px; }
        .btn-delete:hover { background: #fde8e8; }

        @media (max-width: 768px) { .page-wrapper { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php" class="logo">Arsip Karya.</a>
    <ul class="nav-menu">
        <li class="dropdown-item"><a href="upload.php" style="color:var(--gold-accent);font-weight:700;"><i class="fas fa-plus"></i> Buat Karya</a></li>
        <li class="dropdown-item"><a href="search_works.php">Explore</a></li>
        <?php if ($is_logged_in): ?>
        <li class="dropdown-item" style="margin-left:15px;border-left:1px solid #555;padding-left:15px;">
            <div class="user-trigger">
                <span>Hai, <?= htmlspecialchars($nama_user) ?></span>
                <div class="avatar-circle"><?= $inisial ?></div>
            </div>
            <div class="dropdown-content" style="right:0;left:auto;width:180px;">
                <a href="profil.php">Profil Saya</a>
                <a href="upload.php">Buat Karya</a>
                <?php if($role_user == 'admin'): ?>
                    <a href="admin_dashboard.php" style="color:var(--gold-accent);font-weight:bold;"><i class="fas fa-crown"></i> Admin Panel</a>
                <?php endif; ?>
                <div style="border-top:1px solid #eee;margin:5px 0;"></div>
                <a href="logout.php" style="color:red;">Keluar</a>
            </div>
        </li>
        <?php else: ?>
        <li class="dropdown-item"><a href="login.php" style="color:var(--gold-accent);">Login</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="page-wrapper">
    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="index.php">Beranda</a> &rsaquo;
        <a href="search_works.php?category=<?= urlencode($work['category']) ?>"><?= htmlspecialchars($work['category']) ?></a> &rsaquo;
        <?php if($work['subcategory']): ?>
            <a href="search_works.php?subcategory=<?= urlencode($work['subcategory']) ?>"><?= htmlspecialchars($work['subcategory']) ?></a> &rsaquo;
        <?php endif; ?>
        <span><?= htmlspecialchars($work['title']) ?></span>
    </div>

    <!-- MAIN CONTENT -->
    <div class="main-content">
        <!-- HEADER KARYA -->
        <div class="work-header">
            <?php if ($work['cover_image'] && file_exists($work['cover_image'])): ?>
                <img src="<?= htmlspecialchars($work['cover_image']) ?>" alt="Cover <?= htmlspecialchars($work['title']) ?>" class="work-cover">
            <?php else: ?>
                <div class="work-cover-placeholder">
                    <i class="fas <?= $work['category'] == 'Sastra' ? 'fa-book-open' : ($work['category'] == 'Seni' ? 'fa-palette' : 'fa-pen-ruler') ?>"></i>
                </div>
            <?php endif; ?>

            <div class="work-header-body">
                <div class="work-badges">
                    <span class="badge badge-cat"><?= htmlspecialchars($work['category']) ?></span>
                    <?php if($work['subcategory']): ?><span class="badge badge-sub"><?= htmlspecialchars($work['subcategory']) ?></span><?php endif; ?>
                    <?php if($work['genre']): ?><span class="badge badge-genre"><?= htmlspecialchars($work['genre']) ?></span><?php endif; ?>
                    <?php if($work['status'] == 'draft'): ?><span class="badge badge-draft"><i class="fas fa-lock"></i> Draft</span><?php endif; ?>
                </div>

                <h1 class="work-title"><?= htmlspecialchars($work['title']) ?></h1>

                <div class="work-meta">
                    <div class="author">
                        <div class="author-avatar"><?= strtoupper(substr($author_name, 0, 1)) ?></div>
                        <span class="author-name"><?= htmlspecialchars($author_name) ?></span>
                    </div>
                    <span><i class="fas fa-calendar-alt"></i> <?= $tgl ?></span>
                    <span><i class="fas fa-eye"></i> <?= number_format($work['views']) ?> views</span>
                    <span><i class="fas fa-star" style="color:var(--gold-accent);"></i> <?= $avg_rating > 0 ? $avg_rating : '—' ?></span>
                </div>

                <?php if ($work['synopsis']): ?>
                <div class="work-synopsis">
                    <i class="fas fa-quote-left" style="color:var(--gold-accent);margin-right:5px;"></i>
                    <?= htmlspecialchars($work['synopsis']) ?>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ISI KARYA -->
        <div class="work-body">
            <?php
            $img_exts = ['jpg','jpeg','png','gif','webp'];
            $file_ext = $work['file_path'] ? strtolower(pathinfo($work['file_path'], PATHINFO_EXTENSION)) : '';
            ?>

            <?php if ($work['content']): ?>
                <!-- KARYA TULIS -->
                <div class="ql-content"><?= $work['content'] ?></div>

            <?php elseif ($work['file_path'] && file_exists($work['file_path'])): ?>
                <!-- KARYA BERUPA FILE/GAMBAR -->
                <div class="work-image-display">
                    <?php if (in_array($file_ext, $img_exts)): ?>
                        <img src="<?= htmlspecialchars($work['file_path']) ?>" alt="<?= htmlspecialchars($work['title']) ?>">
                    <?php elseif ($file_ext == 'mp4'): ?>
                        <video controls style="max-width:100%;border-radius:10px;">
                            <source src="<?= htmlspecialchars($work['file_path']) ?>" type="video/mp4">
                        </video>
                    <?php else: ?>
                        <a href="<?= htmlspecialchars($work['file_path']) ?>" download class="work-file-download">
                            <i class="fas fa-download"></i> Download File Karya
                        </a>
                    <?php endif; ?>
                </div>

            <?php else: ?>
                <p style="color:#999;text-align:center;padding:40px 0;font-style:italic;">
                    <i class="fas fa-ghost" style="font-size:2rem;display:block;margin-bottom:10px;"></i>
                    Konten karya belum tersedia.
                </p>
            <?php endif; ?>
        </div>
    </div>

    <!-- SIDEBAR -->
    <div class="sidebar">

        <!-- OWNER: Edit & Delete -->
        <?php if ($is_logged_in && $user_id == $work['user_id']): ?>
        <div class="sidebar-card">
            <h3><i class="fas fa-cog"></i> Kelola Karya</h3>
            <div class="owner-actions">
                <a href="edit_karya.php?id=<?= $work['id'] ?>" class="btn-edit"><i class="fas fa-edit"></i> Edit</a>
                <button class="btn-delete" onclick="confirmDelete(<?= $work['id'] ?>)"><i class="fas fa-trash"></i> Hapus</button>
            </div>
            <?php if($work['status'] == 'draft'): ?>
            <form method="POST" action="publish_karya.php" style="margin-top:10px;">
                <input type="hidden" name="id" value="<?= $work['id'] ?>">
                <button type="submit" style="width:100%;padding:10px;background:var(--success, #27ae60);color:white;border:none;border-radius:8px;font-family:'Poppins';font-weight:600;cursor:pointer;font-size:0.85rem;">
                    <i class="fas fa-globe"></i> Publikasikan Sekarang
                </button>
            </form>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <!-- STATISTIK -->
        <div class="sidebar-card">
            <h3><i class="fas fa-chart-bar"></i> Statistik</h3>
            <div class="stats-grid">
                <div class="stat-item">
                    <div class="stat-num"><?= number_format($work['views']) ?></div>
                    <div class="stat-label">Views</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num"><?= $avg_rating > 0 ? $avg_rating : '—' ?></div>
                    <div class="stat-label">Rating</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num"><?= $work['rating_count'] ?></div>
                    <div class="stat-label">Penilaian</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num"><?= strtoupper(substr($work['subcategory'] ?? '-', 0, 3)) ?></div>
                    <div class="stat-label">Tipe</div>
                </div>
            </div>
        </div>

        <!-- RATING -->
        <?php if ($is_logged_in && $user_id != $work['user_id']): ?>
        <div class="sidebar-card">
            <h3><i class="fas fa-star"></i> Beri Penilaian</h3>
            <div class="rating-display">
                <div class="rating-big"><?= $avg_rating > 0 ? $avg_rating : '—' ?></div>
                <div class="stars">
                    <?php for($s=1;$s<=5;$s++) echo $s <= $avg_rating ? '★' : '☆'; ?>
                </div>
                <div class="rating-count"><?= $work['rating_count'] ?> penilaian</div>
            </div>
            <div class="rating-input" id="ratingInput">
                <i class="far fa-star" data-val="1"></i>
                <i class="far fa-star" data-val="2"></i>
                <i class="far fa-star" data-val="3"></i>
                <i class="far fa-star" data-val="4"></i>
                <i class="far fa-star" data-val="5"></i>
            </div>
            <input type="hidden" id="ratingVal" value="0">
            <button class="btn-rate" onclick="submitRating(<?= $work['id'] ?>)"><i class="fas fa-star"></i> Kirim Rating</button>
        </div>
        <?php endif; ?>

        <!-- KARYA LAIN DARI PENULIS INI -->
        <?php if ($other_works_q && mysqli_num_rows($other_works_q) > 0): ?>
        <div class="sidebar-card">
            <h3><i class="fas fa-books"></i> Karya Lain dari <?= htmlspecialchars($author_name) ?></h3>
            <?php $i = 1; while($ow = mysqli_fetch_assoc($other_works_q)): ?>
            <div class="other-work-item">
                <span class="other-work-num"><?= str_pad($i, 2, '0', STR_PAD_LEFT) ?></span>
                <div class="other-work-info">
                    <a href="baca.php?id=<?= $ow['id'] ?>" class="other-work-title"><?= htmlspecialchars($ow['title']) ?></a>
                    <div class="other-work-sub"><?= htmlspecialchars($ow['subcategory'] ?? '') ?></div>
                </div>
            </div>
            <?php $i++; endwhile; ?>
        </div>
        <?php endif; ?>

    </div><!-- /sidebar -->
</div><!-- /page-wrapper -->

<script>
    // RATING HOVER
    const stars = document.querySelectorAll('#ratingInput i');
    stars.forEach((star, idx) => {
        star.addEventListener('mouseover', () => {
            stars.forEach((s, i) => {
                s.className = i <= idx ? 'fas fa-star' : 'far fa-star';
                i <= idx ? s.classList.add('hover') : s.classList.remove('hover');
            });
        });
        star.addEventListener('mouseleave', () => {
            const val = parseInt(document.getElementById('ratingVal').value);
            stars.forEach((s, i) => {
                s.className = i < val ? 'fas fa-star selected' : 'far fa-star';
            });
        });
        star.addEventListener('click', () => {
            document.getElementById('ratingVal').value = idx + 1;
            stars.forEach((s, i) => {
                s.className = i <= idx ? 'fas fa-star selected' : 'far fa-star';
            });
        });
    });

    function submitRating(workId) {
        const val = document.getElementById('ratingVal').value;
        if (val == 0) { alert('Pilih bintang dulu sebelum kirim rating!'); return; }
        fetch('rate_karya.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `work_id=${workId}&rating=${val}`
        }).then(r => r.json()).then(data => {
            if (data.success) {
                alert('Rating berhasil dikirim! Terima kasih 😊');
                location.reload();
            } else {
                alert(data.message || 'Gagal kirim rating.');
            }
        });
    }

    function confirmDelete(id) {
        if (confirm('Yakin ingin menghapus karya ini? Tindakan ini tidak bisa dibatalkan.')) {
            window.location.href = 'hapus_karya.php?id=' + id;
        }
    }
</script>
</body>
</html>
