<?php
session_start();
include "koneksi.php";

// --- 1. CEK LOGIN ---
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

$nama_user = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 0;

// --- 2. TENTUKAN MODE TAMPILAN ---
$view_mode = isset($_GET['view']) ? $_GET['view'] : 'works'; 

$title_halaman = "Lembar Cerita";
$result = null;

if ($view_mode == 'people') {
    $title_halaman = "Authors";
    $search_author = isset($_GET['q_author']) ? mysqli_real_escape_string($conn, $_GET['q_author']) : '';
    
    $query = "SELECT users.*, COUNT(works.id) as jumlah_karya 
              FROM users LEFT JOIN works ON users.id = works.user_id ";
              
    if ($search_author != '') {
        $query .= " WHERE users.username LIKE '%$search_author%' ";
    }
    
    $query .= " GROUP BY users.id ORDER BY jumlah_karya DESC";
    $result = mysqli_query($conn, $query);
    
} elseif ($view_mode == 'bookmark') {
    $title_halaman = "My Bookmarks";
    $query = "SELECT works.*, users.username, bookmarks.id as bookmark_id 
              FROM bookmarks 
              JOIN works ON bookmarks.work_id = works.id 
              JOIN users ON works.user_id = users.id 
              WHERE bookmarks.user_id = '$user_id'
              ORDER BY bookmarks.id DESC";
    $result = mysqli_query($conn, $query);
} elseif ($view_mode == 'about') {
    $title_halaman = "about us";
} elseif ($view_mode == 'donate') {
    $title_halaman = "Dukungan & donate";
} else {
    $category_dipilih = isset($_GET['category']) ? $_GET['category'] : 'Semua';
    $title_halaman = "Arsip: " . $category_dipilih;
    if ($category_dipilih == 'Semua') {
        $query = "SELECT works.*, users.username FROM works JOIN users ON works.user_id = users.id ORDER BY created_at DESC";
    } else {
        $query = "SELECT works.*, users.username FROM works JOIN users ON works.user_id = users.id WHERE works.category LIKE '%$category_dipilih%' ORDER BY created_at DESC";
    }
    $result = mysqli_query($conn, $query);
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title_halaman ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        /* CSS LU SAMA PERSIS, TIDAK GUE SENTUH */
        :root {
            --bg-cream: #f4f1ea; --brown-dark: #2c1b0e; --brown-light: #5d3a20;
            --gold-accent: #c5a065; --white-paper: #ffffff; --text-main: #333333;
            --text-muted: #666666; --shadow: 0 4px 10px rgba(0,0,0,0.08);
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-cream); color: var(--text-main); line-height: 1.6; }
        a { text-decoration: none; color: inherit; transition: 0.2s; }
        ul { list-style: none; }
        .navbar { background-color: var(--brown-dark); padding: 0 40px; height: 80px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 999; box-shadow: 0 4px 12px rgba(0,0,0,0.2); border-bottom: 3px solid var(--gold-accent); }
        .logo { color: #fff; font-size: 1.5rem; font-weight: 700; letter-spacing: 1px; }
        .nav-menu { display: flex; gap: 5px; align-items: center; height: 100%; }
        .dropdown-item { position: relative; height: 100%; display: flex; align-items: center; padding: 0 15px; cursor: pointer;}
        .dropdown-item > a, .user-trigger { color: #e0e0e0; font-weight: 500; display: flex; align-items: center; gap: 8px;}
        .dropdown-item:hover > a, .dropdown-item:hover .user-trigger { color: var(--gold-accent); }
        .dropdown-content { display: none; position: absolute; top: 100%; left: 0; background-color: var(--white-paper); min-width: 220px; box-shadow: 0 8px 16px rgba(0,0,0,0.15); border-radius: 0 0 6px 6px; padding: 10px 0; border-top: 4px solid var(--brown-light); z-index: 1000; }
        .dropdown-item:hover .dropdown-content { display: block; animation: fadeIn 0.2s; }
        .dropdown-content a { display: block; padding: 10px 20px; color: var(--text-main); font-size: 0.9rem;}
        .dropdown-content a:hover { background: #f9f9f9; color: var(--brown-light); }
        .mega-menu { min-width: 650px; padding: 25px; left: 0; }
        .row { display: flex; gap: 40px; }
        .column { flex: 1; }
        .column h3 { color: var(--brown-dark); border-bottom: 2px solid var(--gold-accent); margin-bottom: 12px; font-size: 1.05rem; padding-bottom: 5px; font-weight: 600; }
        .column a { padding: 6px 0 !important; border: none; font-size: 0.9rem; }
        .column a:hover { background: transparent; color: var(--gold-accent); padding-left: 5px !important; }
        .menu-header { padding: 15px 20px 5px; font-weight: 700; color: var(--brown-dark); text-transform: uppercase; font-size: 0.8rem; letter-spacing: 1px; border-top: 1px solid #eee; margin-top: 5px; }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .page-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; border-bottom: 2px solid #dcdcdc; padding-bottom: 15px; }
        .page-header h2 { color: var(--brown-dark); font-weight: 700; font-size: 1.8rem; }
        .search-bar { display: flex; gap: 5px; }
        .search-bar input { padding: 10px 20px; border: 2px solid #ddd; border-radius: 25px; outline: none; width: 300px; }
        .search-bar button { background: var(--brown-dark); color: #fff; border: none; width: 40px; height: 40px; border-radius: 50%; cursor: pointer; }
        .work-card { background: var(--white-paper); padding: 25px; margin-bottom: 25px; border-radius: 8px; box-shadow: var(--shadow); border-left: 6px solid var(--brown-light); transition: transform 0.2s; }
        .work-card:hover { transform: translateY(-3px); box-shadow: 0 6px 15px rgba(0,0,0,0.12); }
        .title a { font-size: 1.4rem; font-weight: 700; color: var(--brown-dark); }
        .author { font-size: 0.9rem; color: var(--text-muted); margin-top: 4px; }
        .cat-badge { font-size: 0.75rem; padding: 3px 10px; border-radius: 4px; color: #fff; background-color: var(--brown-light); margin-left: 5px; }
        .summary { background: #fafafa; padding: 15px; border-radius: 6px; font-size: 0.95rem; color: #444; border-left: 3px solid #ddd; margin-bottom: 15px; font-style: italic; }
        .stats { display: flex; gap: 20px; font-size: 0.85rem; color: #777; border-top: 1px dashed #ddd; padding-top: 12px; }
        .avatar-circle { width: 35px; height: 35px; background: var(--gold-accent); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: var(--brown-dark); }
        .user-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 25px; }
        .user-card { background: var(--white-paper); padding: 25px; border-radius: 10px; text-align: center; box-shadow: var(--shadow); border-top: 5px solid var(--brown-light); transition: transform 0.3s; }
        .avatar-large { width: 80px; height: 80px; background: var(--gold-accent); border-radius: 50%; display: flex; justify-content: center; align-items: center; margin: 0 auto 15px; font-size: 2rem; color: var(--brown-dark); border: 3px solid #fff; box-shadow: 0 3px 8px rgba(0,0,0,0.1); }
        .btn-view-profile { display: inline-block; padding: 6px 20px; border: 1px solid #ddd; border-radius: 20px; font-size: 0.8rem; color: var(--brown-dark); margin-top: 10px; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-brand"><a href="index.php" class="logo">Lembar Cerita.</a></div>
        <ul class="nav-menu">
            <li class="dropdown-item">
                <a href="#">category <i class="fas fa-caret-down"></i></a>
                <div class="dropdown-content mega-menu">
                    <div class="row">
                        <div class="column">
                            <h3>Sastra</h3>
                            <a href="index.php?category=Cerpen">Cerpen</a>
                            <a href="index.php?category=Novel">Novel</a>
                            <a href="index.php?category=Puisi">Puisi</a>
                        </div>
                        <div class="column">
                            <h3>Seni</h3>
                            <a href="index.php?category=Anime/Manga">Anime/Manga</a>
                            <a href="index.php?category=Poster">Poster</a>
                            <a href="index.php?category=Lukisan Digital">Lukisan Digital</a>
                            <a href="index.php?category=Fotografi">Fotografi</a>
                        </div>
                        <div class="column">
                            <h3>Design</h3>
                            <a href="index.php?category=Video Pendek">Video Pendek</a>
                            <a href="index.php?category=UI/UX Design">UI/UX Design</a>
                            <a href="index.php?category=Konten Medsos">Konten Medsos</a>
                        </div>
                    </div>
                </div>
            </li>
            
            <li class="dropdown-item">
                <a href="#">Search <i class="fas fa-caret-down"></i></a>
                <div class="dropdown-content">
                    <a href="bookmarks.php"><i class="fas fa-bookmark" style="width:20px; margin-right:5px;"></i> Bookmark</a>
                    <a href="works.php"><i class="fas fa-layer-group" style="width:20px; margin-right:5px;"></i> Works</a>
                    <a href="tags.php"><i class="fas fa-tags" style="width:20px; margin-right:5px;"></i> Tags</a>
                    <a href="collection.php"><i class="fas fa-folder-open" style="width:20px; margin-right:5px;"></i> Collection</a>
                    <div class="menu-header">People</div>
                    <a href="index.php?view=people" style="padding-left: 20px; font-size: 0.85rem;">- Authors</a>
                </div>
            </li>

            <li class="dropdown-item">
                <a href="#">Object <i class="fas fa-caret-down"></i></a>
                <div class="dropdown-content">
                    <a href="index.php?view=about">about us</a>
                    <a href="index.php?view=donate">donate</a>
                </div>
            </li>

            <li class="dropdown-item" style="margin-left: 20px; border-left: 1px solid #555; padding-left: 20px;">
                <div class="user-trigger">
                    <span>Hai, <?= htmlspecialchars($nama_user) ?></span>
                    <div class="avatar-circle"><i class="fas fa-user"></i></div>
                </div>
                <div class="dropdown-content" style="right: 0; left: auto; width: 180px;">
                    <a href="profil.php">Profil Saya</a>
                    <a href="upload.php">Upload Karya</a>
                    <a href="logout.php" style="color:red;">Keluar</a>
                </div>
            </li>
        </ul>
    </nav>

    <div class="container">
        <header class="page-header">
            <h2>
                <?php if($view_mode == 'people'): ?><i class="fas fa-users"></i> <?= $title_halaman ?>
                <?php elseif($view_mode == 'bookmark'): ?><i class="fas fa-bookmark"></i> <?= $title_halaman ?>
                <?php elseif($view_mode == 'about'): ?><i class="fas fa-info-circle"></i> <?= $title_halaman ?>
                <?php elseif($view_mode == 'donate'): ?><i class="fas fa-heart"></i> <?= $title_halaman ?>
                <?php else: ?><?= $title_halaman ?><?php endif; ?>
            </h2>
            
            <?php if($view_mode == 'people'): ?>
            <form action="" method="GET" class="search-bar">
                <input type="hidden" name="view" value="people">
                <input type="text" name="q_author" placeholder="Cari author..." value="<?= isset($_GET['q_author']) ? htmlspecialchars($_GET['q_author']) : '' ?>">
                <button type="submit"><i class="fas fa-search"></i></button>
            </form>
            <?php elseif($view_mode == 'works' || $view_mode == 'bookmark'): ?>
            <div class="search-bar">
                <input type="text" placeholder="Cari title...">
                <button><i class="fas fa-search"></i></button>
            </div>
            <?php endif; ?>
        </header>

        <?php if ($view_mode == 'about'): ?>
            <?php include "about_us.php"; ?>

        <?php elseif ($view_mode == 'donate'): ?>
            <?php include "donate.php"; ?>

        <?php elseif ($view_mode == 'people'): ?>
            <div class="user-grid">
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($user = mysqli_fetch_assoc($result)): ?>
                        <div class="user-card">
                            <div class="avatar-large"><?= strtoupper(substr($user['username'], 0, 1)) ?></div>
                            <h3 style="margin-bottom:5px; color:var(--brown-dark);"><?= htmlspecialchars($user['username']) ?></h3>
                            <span class="user-stats"><i class="fas fa-pen-nib"></i> <?= $user['jumlah_karya'] ?> Karya</span>
                            <a href="profil_public.php?id=<?= $user['id'] ?>" class="btn-view-profile">Lihat Profil</a>
                        </div>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="grid-column: 1 / -1; text-align:center; padding: 50px; color: #777;">
                        <i class="fas fa-user-slash" style="font-size: 3rem; margin-bottom: 10px;"></i>
                        <p>Author tidak ditemukan.</p>
                    </div>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <div class="work-list">
                <?php if(mysqli_num_rows($result) > 0): ?>
                    <?php while($row = mysqli_fetch_assoc($result)): ?>
                        <article class="work-card">
                            <h3 class="title"><a href="baca.php?id=<?= $row['id'] ?>"><?= htmlspecialchars($row['title']) ?></a></h3>
                            <div class="author">oleh <a href="#"><?= htmlspecialchars($row['username']) ?></a> <span class="cat-badge"><?= htmlspecialchars($row['category']) ?></span></div>
                            <div class="summary"><p><?= htmlspecialchars(substr($row['description'], 0, 250)) ?>...</p></div>
                            <div class="stats">
                                <span><i class="fas fa-calendar-alt"></i> <?= date('d M Y', strtotime($row['created_at'])) ?></span>
                                <?php if($view_mode == 'bookmark'): ?>
                                    <a href="hapus_bookmark.php?id=<?= $row['bookmark_id'] ?>" style="color:red; margin-left:auto;" onclick="return confirm('Hapus bookmark?')"><i class="fas fa-trash"></i> Hapus</a>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endwhile; ?>
                <?php else: ?>
                    <div style="text-align:center; padding: 50px; color: #777;"><i class="fas fa-ghost" style="font-size: 3rem;"></i><p>Belum ada karya di sini.</p></div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>