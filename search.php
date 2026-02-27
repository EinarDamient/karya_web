<?php
session_start();
include "koneksi.php";

$is_logged_in = isset($_SESSION['status']) && $_SESSION['status'] == "login";
$user_id   = $is_logged_in ? $_SESSION['user_id'] : 0;
$nama_user = $is_logged_in ? $_SESSION['username'] : '';
$role_user = $is_logged_in ? ($_SESSION['role'] ?? 'user') : '';
$inisial   = $nama_user ? strtoupper(substr($nama_user, 0, 1)) : '';

// Parameter
$keyword     = isset($_GET['q'])           ? trim($_GET['q'])           : '';
$category    = isset($_GET['category'])    ? trim($_GET['category'])    : '';
$subcategory = isset($_GET['subcategory']) ? trim($_GET['subcategory']) : '';
$type        = isset($_GET['type'])        ? trim($_GET['type'])        : 'works';

// Judul halaman dinamis
if ($subcategory)   $title_halaman = $subcategory;
elseif ($category)  $title_halaman = $category;
elseif ($keyword)   $title_halaman = "Hasil: \"$keyword\"";
else                $title_halaman = "Semua Karya";

// BUILD QUERY
$where = ["(w.status = 'published' OR w.status IS NULL)"];
if ($keyword)     $where[] = "(w.title LIKE '%".mysqli_real_escape_string($conn,$keyword)."%' OR w.synopsis LIKE '%".mysqli_real_escape_string($conn,$keyword)."%')";
if ($category)    $where[] = "w.category = '".mysqli_real_escape_string($conn,$category)."'";
if ($subcategory) $where[] = "w.subcategory = '".mysqli_real_escape_string($conn,$subcategory)."'";

$where_sql = implode(' AND ', $where);

$sql = "SELECT w.*, u.username
        FROM works w
        LEFT JOIN users u ON w.user_id = u.id
        WHERE $where_sql
        ORDER BY w.created_at DESC";

$query  = mysqli_query($conn, $sql);
$total  = $query ? mysqli_num_rows($query) : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title_halaman) ?> - Arsip Karya</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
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
        .mega-menu { min-width: 580px; padding: 20px; }
        .mega-row { display: flex; gap: 30px; }
        .mega-col { flex: 1; }
        .mega-col h3 { color: var(--brown-dark); border-bottom: 2px solid var(--gold-accent); margin-bottom: 10px; font-size: 0.95rem; padding-bottom: 5px; font-weight: 600; }
        .mega-col a { padding: 5px 0 !important; font-size: 0.85rem; }
        .mega-col a:hover { background: transparent !important; color: var(--gold-accent) !important; }
        .avatar-circle { width: 32px; height: 32px; background: var(--gold-accent); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: var(--brown-dark); font-weight: 700; font-size: 0.85rem; }

        /* LAYOUT */
        .page-wrapper { max-width: 1100px; margin: 0 auto; padding: 30px 20px 60px; }

        /* PAGE HEADER */
        .page-header { margin-bottom: 25px; }
        .page-header h1 { font-size: 1.6rem; font-weight: 700; color: var(--brown-dark); }
        .page-header .meta { font-size: 0.85rem; color: #999; margin-top: 5px; }
        .breadcrumb { font-size: 0.82rem; color: #999; margin-bottom: 12px; }
        .breadcrumb a { color: var(--gold-accent); }
        .divider { border: none; border-top: 1px solid #ddd; margin-bottom: 25px; }

        /* SEARCH BAR */
        .search-bar { display: flex; gap: 10px; margin-bottom: 25px; }
        .search-bar input { flex: 1; padding: 12px 18px; border: 1.5px solid #ddd; border-radius: 30px; font-family: 'Poppins'; font-size: 0.9rem; outline: none; background: white; }
        .search-bar input:focus { border-color: var(--gold-accent); }
        .search-bar button { padding: 12px 22px; background: var(--brown-dark); color: white; border: none; border-radius: 30px; font-family: 'Poppins'; font-weight: 600; cursor: pointer; }
        .search-bar button:hover { background: var(--brown-light); }

        /* FILTER PILLS */
        .filter-section { margin-bottom: 20px; display: flex; align-items: center; gap: 10px; flex-wrap: wrap; }
        .filter-label { font-size: 0.82rem; color: #888; font-weight: 600; }
        .filter-pill { padding: 6px 16px; border: 1.5px solid #ddd; border-radius: 20px; font-size: 0.8rem; color: #666; cursor: pointer; transition: 0.2s; background: white; }
        .filter-pill:hover { border-color: var(--gold-accent); color: var(--gold-accent); }
        .filter-pill.active { background: var(--brown-dark); border-color: var(--brown-dark); color: white; }

        /* GRID KARYA */
        .works-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 20px; }

        /* CARD KARYA */
        .work-card { background: var(--white-paper); border-radius: 10px; overflow: hidden; box-shadow: var(--shadow); transition: 0.3s; border: 1px solid #eee; }
        .work-card:hover { transform: translateY(-4px); box-shadow: 0 8px 25px rgba(0,0,0,0.12); }
        .card-cover { width: 100%; height: 180px; object-fit: cover; display: block; }
        .card-cover-placeholder { width: 100%; height: 180px; background: linear-gradient(135deg, var(--brown-dark), var(--brown-light)); display: flex; align-items: center; justify-content: center; }
        .card-cover-placeholder i { font-size: 2.5rem; color: rgba(197,160,101,0.5); }
        .card-body { padding: 18px; }
        .card-badges { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 10px; }
        .badge { padding: 3px 10px; border-radius: 15px; font-size: 0.72rem; font-weight: 600; }
        .badge-cat { background: var(--brown-dark); color: white; }
        .badge-sub { background: var(--gold-accent); color: var(--brown-dark); }
        .card-title { font-size: 1rem; font-weight: 700; color: var(--brown-dark); margin-bottom: 6px; line-height: 1.4; }
        .card-title a:hover { color: var(--gold-accent); }
        .card-synopsis { font-size: 0.82rem; color: #777; line-height: 1.6; margin-bottom: 12px; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; }
        .card-footer { display: flex; justify-content: space-between; align-items: center; font-size: 0.78rem; color: #999; border-top: 1px solid #f0f0f0; padding-top: 10px; }
        .card-author { display: flex; align-items: center; gap: 6px; }
        .author-dot { width: 22px; height: 22px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.7rem; font-weight: 700; color: var(--brown-dark); }
        .card-stats { display: flex; gap: 10px; }

        /* EMPTY STATE */
        .empty-state { text-align: center; padding: 80px 20px; color: #aaa; }
        .empty-state i { font-size: 3rem; margin-bottom: 15px; display: block; }
        .empty-state h3 { font-size: 1.1rem; color: #999; margin-bottom: 8px; }
        .empty-state p { font-size: 0.85rem; }
        .empty-state a { color: var(--gold-accent); font-weight: 600; }

        @media (max-width: 600px) { .navbar { padding: 0 15px; } .works-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php" class="logo">Arsip Karya.</a>
    <ul class="nav-menu">
        <li class="dropdown-item">
            <a href="#">Category <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content mega-menu">
                <div class="mega-row">
                    <div class="mega-col">
                        <h3>Sastra</h3>
                        <a href="search.php?category=Sastra&subcategory=Cerpen">Cerpen</a>
                        <a href="search.php?category=Sastra&subcategory=Novel">Novel</a>
                        <a href="search.php?category=Sastra&subcategory=Puisi">Puisi</a>
                    </div>
                    <div class="mega-col">
                        <h3>Seni</h3>
                        <a href="search.php?category=Seni&subcategory=Anime/Manga">Anime/Manga</a>
                        <a href="search.php?category=Seni&subcategory=Poster">Poster</a>
                        <a href="search.php?category=Seni&subcategory=Lukisan Digital">Lukisan Digital</a>
                        <a href="search.php?category=Seni&subcategory=Fotografi">Fotografi</a>
                    </div>
                    <div class="mega-col">
                        <h3>Design</h3>
                        <a href="search.php?category=Design&subcategory=Video Pendek">Video Pendek</a>
                        <a href="search.php?category=Design&subcategory=UI/UX Design">UI/UX Design</a>
                        <a href="search.php?category=Design&subcategory=Konten Medsos">Konten Medsos</a>
                    </div>
                </div>
            </div>
        </li>
        <li class="dropdown-item"><a href="search.php">Explore</a></li>
        <li class="dropdown-item">
            <a href="#">Object <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="about.php">About Us</a>
                <a href="donate.php">Donate</a>
            </div>
        </li>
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
        <?php if ($category): ?><a href="search.php?category=<?= urlencode($category) ?>"><?= htmlspecialchars($category) ?></a> &rsaquo;<?php endif; ?>
        <span><?= htmlspecialchars($title_halaman) ?></span>
    </div>

    <!-- HEADER -->
    <div class="page-header">
        <h1>Arsip: <?= htmlspecialchars($title_halaman) ?></h1>
        <div class="meta"><?= $total ?> karya ditemukan</div>
    </div>
    <hr class="divider">

    <!-- SEARCH BAR -->
    <form action="search.php" method="GET" class="search-bar">
        <?php if ($category):    ?><input type="hidden" name="category"    value="<?= htmlspecialchars($category) ?>"><?php endif; ?>
        <?php if ($subcategory): ?><input type="hidden" name="subcategory" value="<?= htmlspecialchars($subcategory) ?>"><?php endif; ?>
        <input type="text" name="q" placeholder="Cari judul atau sinopsis..." value="<?= htmlspecialchars($keyword) ?>">
        <button type="submit"><i class="fas fa-search"></i> Cari</button>
    </form>

    <!-- FILTER PILLS (subkategori aktif ditampilkan) -->
    <?php if ($category): ?>
    <div class="filter-section">
        <span class="filter-label">Filter:</span>
        <a href="search.php?category=<?= urlencode($category) ?>" class="filter-pill <?= !$subcategory ? 'active' : '' ?>">Semua <?= htmlspecialchars($category) ?></a>
        <?php
        $subs = [
            'Sastra'  => ['Cerpen','Novel','Puisi'],
            'Seni'    => ['Anime/Manga','Poster','Lukisan Digital','Fotografi'],
            'Design'  => ['Video Pendek','UI/UX Design','Konten Medsos'],
        ];
        if (isset($subs[$category])) {
            foreach ($subs[$category] as $sub) {
                $active = ($subcategory == $sub) ? 'active' : '';
                echo "<a href='search.php?category=".urlencode($category)."&subcategory=".urlencode($sub)."' class='filter-pill $active'>$sub</a>";
            }
        }
        ?>
    </div>
    <?php endif; ?>

    <!-- GRID KARYA -->
    <?php if ($total > 0): ?>
    <div class="works-grid">
        <?php while ($work = mysqli_fetch_assoc($query)): ?>
        <?php
            $avg = ($work['rating_count'] > 0) ? round($work['rating_total'] / $work['rating_count'], 1) : 0;
            $author = htmlspecialchars($work['username'] ?? 'Anonim');
            $inisial_author = strtoupper(substr($work['username'] ?? 'A', 0, 1));
        ?>
        <div class="work-card">
            <?php if (!empty($work['cover_image']) && file_exists($work['cover_image'])): ?>
                <img src="<?= htmlspecialchars($work['cover_image']) ?>" alt="" class="card-cover">
            <?php else: ?>
                <div class="card-cover-placeholder">
                    <i class="fas <?= $work['category'] == 'Sastra' ? 'fa-book-open' : ($work['category'] == 'Seni' ? 'fa-palette' : 'fa-pen-ruler') ?>"></i>
                </div>
            <?php endif; ?>

            <div class="card-body">
                <div class="card-badges">
                    <span class="badge badge-cat"><?= htmlspecialchars($work['category']) ?></span>
                    <?php if($work['subcategory']): ?><span class="badge badge-sub"><?= htmlspecialchars($work['subcategory']) ?></span><?php endif; ?>
                </div>
                <div class="card-title">
                    <a href="baca.php?id=<?= $work['id'] ?>"><?= htmlspecialchars($work['title']) ?></a>
                </div>
                <?php if ($work['synopsis']): ?>
                <div class="card-synopsis"><?= htmlspecialchars($work['synopsis']) ?></div>
                <?php endif; ?>
                <div class="card-footer">
                    <div class="card-author">
                        <div class="author-dot"><?= $inisial_author ?></div>
                        <span><?= $author ?></span>
                    </div>
                    <div class="card-stats">
                        <span><i class="fas fa-eye"></i> <?= number_format($work['views']) ?></span>
                        <?php if ($avg > 0): ?><span><i class="fas fa-star" style="color:var(--gold-accent);"></i> <?= $avg ?></span><?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endwhile; ?>
    </div>

    <?php else: ?>
    <div class="empty-state">
        <i class="fas fa-ghost"></i>
        <h3>Belum ada karya di sini.</h3>
        <p>
            <?php if ($subcategory): ?>
                Belum ada karya dalam kategori <strong><?= htmlspecialchars($subcategory) ?></strong>.
            <?php elseif ($keyword): ?>
                Tidak ada hasil untuk "<strong><?= htmlspecialchars($keyword) ?></strong>".
            <?php else: ?>
                Belum ada karya yang dipublikasikan.
            <?php endif; ?>
            <br><br>
            <?php if ($is_logged_in): ?>
                <a href="upload.php">+ Jadilah yang pertama membuat karya!</a>
            <?php else: ?>
                <a href="login.php">Login</a> untuk mulai membuat karya.
            <?php endif; ?>
        </p>
    </div>
    <?php endif; ?>

</div>
</body>
</html>
