<?php
session_start();
include "koneksi.php";

// --- 1. CEK LOGIN ---
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

$nama_user = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

// --- 2. LOGIKA TAMPILAN TAGS ---
$search_query = isset($_GET['q']) ? $_GET['q'] : '';

/* * ASUMSI DATABASE:
 * - Kamu punya tabel 'tags' (id, name)
 * - Kamu punya tabel 'work_tags' (work_id, tag_id) untuk relasi
 * Query ini akan menghitung berapa banyak karya yang menggunakan tag tersebut.
 */

if ($search_query != '') {
    $query = "SELECT tags.id, tags.name, COUNT(work_tags.work_id) AS total_karya 
              FROM tags 
              LEFT JOIN work_tags ON tags.id = work_tags.tag_id 
              WHERE tags.name LIKE '%$search_query%' 
              GROUP BY tags.id 
              ORDER BY total_karya DESC, tags.name ASC";
} else {
    // Menampilkan semua tag dari yang paling populer
    $query = "SELECT tags.id, tags.name, COUNT(work_tags.work_id) AS total_karya 
              FROM tags 
              LEFT JOIN work_tags ON tags.id = work_tags.tag_id 
              GROUP BY tags.id 
              ORDER BY total_karya DESC, tags.name ASC";
}
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tags - Arsip Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* === STYLE GLOBAL === */
        :root { 
            --bg-cream: #f4f1ea; --brown-dark: #2c1b0e; --brown-light: #5d3a20; 
            --gold-accent: #c5a065; --white-paper: #ffffff; --text-main: #333333; 
            --text-muted: #666666; --shadow: 0 4px 15px rgba(0,0,0,0.08); 
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-cream); color: var(--text-main); line-height: 1.6; }
        a { text-decoration: none; color: inherit; transition: 0.3s; }
        ul { list-style: none; }

        /* === NAVBAR MEGA MENU === */
        .navbar {
            background-color: var(--brown-dark); padding: 0 40px; height: 80px; 
            display: flex; justify-content: space-between; align-items: center; 
            position: sticky; top: 0; z-index: 999;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2); border-bottom: 3px solid var(--gold-accent);
        }
        .logo { color: #fff; font-size: 1.5rem; font-weight: 700; letter-spacing: 1px; }
        
        .nav-menu { display: flex; gap: 5px; align-items: center; height: 100%; }
        .dropdown-item { position: relative; height: 100%; display: flex; align-items: center; padding: 0 15px; cursor: pointer;}
        .dropdown-item > a, .user-trigger { color: #e0e0e0; font-weight: 500; display: flex; align-items: center; gap: 8px;}
        .dropdown-item:hover > a, .dropdown-item:hover .user-trigger { color: var(--gold-accent); }

        .dropdown-content {
            display: none; position: absolute; top: 100%; left: 0;
            background-color: var(--white-paper); min-width: 220px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.15); border-radius: 0 0 6px 6px;
            padding: 10px 0; border-top: 4px solid var(--brown-light);
            z-index: 1000;
        }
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
        .avatar-circle { width: 35px; height: 35px; background: var(--gold-accent); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: var(--brown-dark); }

        /* === SEARCH HERO === */
        .search-hero { background: var(--white-paper); padding: 40px 20px; text-align: center; border-bottom: 1px solid #ddd; }
        .search-form { display: flex; justify-content: center; max-width: 600px; margin: 0 auto; position: relative; }
        .search-input { width: 100%; padding: 12px 20px; font-size: 1rem; border: 2px solid var(--brown-dark); border-radius: 50px; font-family: 'Poppins'; outline: none;}
        .search-input:focus { border-color: var(--gold-accent); }
        .search-btn { position: absolute; right: 5px; top: 5px; bottom: 5px; background: var(--brown-dark); color: white; border: none; border-radius: 50px; padding: 0 20px; cursor: pointer; transition: 0.2s;}
        .search-btn:hover { background: var(--brown-light); }
        
        /* === TABS NAVIGATION === */
        .tabs-container { max-width: 1000px; margin: 30px auto 0; padding: 0 20px; border-bottom: 2px solid #ddd; }
        .tabs-list { display: flex; gap: 30px; list-style: none; overflow-x: auto; }
        .tab-item a { display: block; padding: 10px 5px; font-weight: 600; color: var(--text-muted); border-bottom: 3px solid transparent; white-space: nowrap; }
        .tab-item a:hover { color: var(--brown-dark); }
        .tab-item.active a { color: var(--brown-dark); border-bottom: 3px solid var(--brown-light); }

        /* === CONTENT AREA & KHUSUS TAGS === */
        .content-area { max-width: 1000px; margin: 30px auto; padding: 0 20px 60px; }
        
        .tags-grid { display: flex; flex-wrap: wrap; gap: 15px; margin-top: 20px;}
        .tag-pill { 
            display: inline-block; padding: 10px 25px; background: var(--white-paper); 
            border: 1px solid var(--gold-accent); border-radius: 25px; color: var(--brown-dark); 
            font-weight: 500; cursor: pointer; transition: 0.2s; box-shadow: var(--shadow); 
        }
        .tag-pill:hover { background: var(--brown-dark); color: #fff; transform: scale(1.05); }
        .tag-count { font-size: 0.85em; opacity: 0.8; margin-left: 5px; }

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
                    <a href="logout.php" style="color:red;">Keluar</a>
                </div>
            </li>
        </ul>
    </nav>

    <div class="search-hero">
        <form action="tags.php" method="GET" class="search-form">
            <input type="text" name="q" class="search-input" placeholder="Cari topik atau tag..." value="<?= htmlspecialchars($search_query) ?>">
            <button type="submit" class="search-btn"><i class="fas fa-search"></i> Cari</button>
        </form>
    </div>

    <div class="content-area">
        <?php if ($search_query != ''): ?>
            <h3>Hasil Pencarian Tag: "<?= htmlspecialchars($search_query) ?>"</h3>
        <?php else: ?>
            <h3>Jelajahi Topik Populer</h3>
            <p style="color:#777; font-style:italic;">Temukan karya berdasarkan topik yang kamu minati.</p>
        <?php endif; ?>
        
        <div class="tags-grid">
            <?php if(isset($result) && mysqli_num_rows($result) > 0): ?>
                <?php while($row = mysqli_fetch_assoc($result)): ?>
                    <a href="works.php?tag_id=<?= $row['id'] ?>" class="tag-pill">
                        #<?= htmlspecialchars($row['name']) ?> 
                        <span class="tag-count">(<?= $row['total_karya'] ?>)</span>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <div style="width: 100%; text-align:center; padding: 40px; color: #777;">
                    <i class="fas fa-hashtag" style="font-size: 3rem; margin-bottom: 15px; color: #ddd;"></i>
                    <p>Tag tidak ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>