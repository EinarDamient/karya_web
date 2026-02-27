<?php
session_start();
include "koneksi.php";

// --- 1. CEK LOGIN ---
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

$nama_user = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';

// --- 2. LOGIKA TAMPILAN collection ---
$search_query = isset($_GET['q']) ? $_GET['q'] : '';

/* * ASUMSI DATABASE:
 * - Kamu punya tabel 'collection' (id, title, description, icon_class)
 * - Kamu punya tabel 'collection_works' (collection_id, work_id)
 * Query ini akan mencari koleksi dan menghitung jumlah karya di dalamnya.
 */

if ($search_query != '') {
    $query = "SELECT collection.*, COUNT(collection_works.work_id) as total_isi 
              FROM collection 
              LEFT JOIN collection_works ON collection.id = collection_works.collection_id 
              WHERE collection.title LIKE '%$search_query%' OR collection.description LIKE '%$search_query%'
              GROUP BY collection.id 
              ORDER BY collection.id DESC";
} else {
    // Menampilkan semua koleksi
    $query = "SELECT collection.*, COUNT(collection_works.work_id) as total_isi 
              FROM collection 
              LEFT JOIN collection_works ON collection.id = collection_works.collection_id 
              GROUP BY collection.id 
              ORDER BY collection.id DESC";
}

// Untuk sementara, jika belum ada tabel 'collection' di database, 
// kita bisa menangkap error query-nya atau membiarkannya kosong.
$result = mysqli_query($conn, $query);
$is_query_error = !$result; // Cek apakah tabelnya benar-benar ada
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>collection - Arsip Sekolah</title>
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

        /* === CONTENT AREA & KHUSUS collection === */
        .content-area { max-width: 1000px; margin: 30px auto; padding: 0 20px 60px; }
        
        .collection-wrapper { display: flex; flex-direction: column; gap: 15px; margin-top: 20px; }
        
        .collection-card { 
            background: var(--white-paper); padding: 25px; border-radius: 8px; 
            border-left: 6px solid var(--brown-light); display: flex; 
            justify-content: space-between; align-items: center; 
            box-shadow: var(--shadow); transition: 0.3s; 
            cursor: pointer;
        }
        .collection-card:hover { transform: translateX(5px); border-left-color: var(--gold-accent); }
        .col-icon { font-size: 2.2rem; color: var(--gold-accent); margin-right: 20px; min-width: 40px; text-align: center; }
        .col-title { font-size: 1.2rem; color: var(--brown-dark); font-weight: 700; margin-bottom: 5px; }
        .col-desc { color: #666; font-size: 0.9rem; margin-bottom: 5px; }
        .col-stats { font-size: 0.8rem; font-weight: 600; color: var(--brown-light); background: var(--bg-cream); padding: 3px 10px; border-radius: 15px; display: inline-block;}
        .col-arrow { color: #ccc; font-size: 1.2rem; transition: 0.3s;}
        .collection-card:hover .col-arrow { color: var(--brown-dark); transform: translateX(3px); }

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
        <form action="collection.php" method="GET" class="search-form">
            <input type="text" name="q" class="search-input" placeholder="Cari koleksi kurasi..." value="<?= htmlspecialchars($search_query) ?>">
            <button type="submit" class="search-btn"><i class="fas fa-search"></i> Cari</button>
        </form>
    </div>

    <div class="content-area">
        <?php if ($search_query != ''): ?>
            <h3>Hasil Pencarian Koleksi: "<?= htmlspecialchars($search_query) ?>"</h3>
        <?php else: ?>
            <h3>Koleksi Terkurasi</h3>
            <p style="color:#777; font-style:italic;">Daftar karya pilihan yang dikumpulkan berdasarkan tema khusus.</p>
        <?php endif; ?>
        
        <div class="collection-wrapper">
            <?php 
            // Jika tabel database beneran ada dan ada isinya
            if(!$is_query_error && mysqli_num_rows($result) > 0): 
                while($row = mysqli_fetch_assoc($result)): 
                    // Fallback icon jika di database kosong
                    $icon = !empty($row['icon_class']) ? $row['icon_class'] : 'fas fa-folder';
            ?>
                <a href="works.php?collection_id=<?= $row['id'] ?>" style="display: block;">
                    <div class="collection-card">
                        <div style="display:flex; align-items:center;">
                            <i class="<?= htmlspecialchars($icon) ?> col-icon"></i>
                            <div>
                                <div class="col-title"><?= htmlspecialchars($row['title']) ?></div>
                                <p class="col-desc"><?= htmlspecialchars($row['description']) ?></p>
                                <span class="col-stats"><?= $row['total_isi'] ?> Karya di dalam</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right col-arrow"></i>
                    </div>
                </a>
            <?php endwhile; ?>

            <?php 
            // FALLBACK DUMMY DATA (Jika tabel belum dibuat, agar UI tetap terlihat bagus)
            elseif($is_query_error): 
            ?>
                <a href="works.php?collection=pemenang_lomba" style="display: block;">
                    <div class="collection-card">
                        <div style="display:flex; align-items:center;">
                            <i class="fas fa-trophy col-icon"></i>
                            <div>
                                <div class="col-title">Pemenang Lomba Bulan Bahasa 2024</div>
                                <p class="col-desc">Kumpulan cerpen dan puisi juara 1, 2, dan 3.</p>
                                <span class="col-stats">15 Karya di dalam</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right col-arrow"></i>
                    </div>
                </a>

                <a href="works.php?collection=cerita_horor" style="display: block;">
                    <div class="collection-card">
                        <div style="display:flex; align-items:center;">
                            <i class="fas fa-ghost col-icon"></i>
                            <div>
                                <div class="col-title">Cerita Horor Paling Seram</div>
                                <p class="col-desc">Jangan baca sendirian di malam hari.</p>
                                <span class="col-stats">8 Karya di dalam</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right col-arrow"></i>
                    </div>
                </a>
                
                <a href="works.php?collection=desain_poster" style="display: block;">
                    <div class="collection-card">
                        <div style="display:flex; align-items:center;">
                            <i class="fas fa-paint-brush col-icon"></i>
                            <div>
                                <div class="col-title">Inspirasi Desain Poster Pensi</div>
                                <p class="col-desc">Karya-karya desain terbaik dari anak ekskul multimedia.</p>
                                <span class="col-stats">24 Karya di dalam</span>
                            </div>
                        </div>
                        <i class="fas fa-chevron-right col-arrow"></i>
                    </div>
                </a>
            <?php else: ?>
                <div style="text-align:center; padding: 40px; color: #777;">
                    <i class="fas fa-folder-open" style="font-size: 3rem; margin-bottom: 15px; color: #ddd;"></i>
                    <p>Tidak ada koleksi yang ditemukan.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

</body>
</html>