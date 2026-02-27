<?php
session_start();
include "koneksi.php";

if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

$search_query = isset($_GET['q']) ? mysqli_real_escape_string($conn, $_GET['q']) : '';
$query = "SELECT works.*, users.username FROM works JOIN users ON works.user_id = users.id";
if ($search_query != '') {
    $query .= " WHERE works.title LIKE '%$search_query%' OR works.category LIKE '%$search_query%'";
}
$query .= " ORDER BY works.created_at DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Lembar Cerita: Semua Works</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* COLOR PALETTE DARI INDEX */
        :root { --bg-cream: #f4f1ea; --brown-dark: #2c1b0e; --brown-light: #5d3a20; --gold-accent: #c5a065; --white-paper: #ffffff; --text-main: #333333; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-cream); color: var(--text-main); margin: 0; }
        
        /* CSS NAVBAR SAMA PERSIS KAYA INDEX */
        a { text-decoration: none; color: inherit; transition: 0.2s; }
        ul { list-style: none; margin: 0; padding: 0; }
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
        .avatar-circle { width: 35px; height: 35px; background: var(--gold-accent); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: var(--brown-dark); }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        /* CSS BAWAAN KONTEN WORKS YANG GAK DIUBAH */
        .content-header { max-width: 1100px; margin: 40px auto 0; padding: 0 20px; display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #ddd; padding-bottom: 15px; }
        .search-container { position: relative; }
        .search-container input { padding: 8px 45px 8px 15px; border-radius: 20px; border: 1px solid #ccc; width: 280px; outline: none; font-family: inherit; }
        .search-container button { position: absolute; right: 5px; top: 50%; transform: translateY(-50%); background: var(--brown-dark); border: none; cursor: pointer; color: white; width: 32px; height: 32px; border-radius: 50%; display: flex; align-items: center; justify-content: center; }
        .container { max-width: 1100px; margin: 30px auto; padding: 0 20px; }
        .card { background: var(--white-paper); padding: 20px; border-radius: 8px; margin-bottom: 15px; box-shadow: 0 2px 5px rgba(0,0,0,0.05); display: flex; justify-content: space-between; align-items: center; }
        .tag { font-size: 0.75rem; background: #eee; padding: 4px 12px; border-radius: 4px; color: #555; font-weight: 600; }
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
                    <span>Hai, <?= htmlspecialchars($_SESSION['username'] ?? 'User') ?></span>
                    <div class="avatar-circle"><i class="fas fa-user"></i></div>
                </div>
                <div class="dropdown-content" style="right: 0; left: auto; width: 180px;">
                    <a href="profil.php">Profil Saya</a>
                    <a href="logout.php" style="color:red;">Keluar</a>
                </div>
            </li>
        </ul>
    </nav>

    <div class="content-header">
        <h2 style="margin:0; font-weight: 600; color: var(--brown-dark);">Arsip: Semua</h2>
        <form action="" method="GET" class="search-container">
            <input type="text" name="q" placeholder="Cari title..." value="<?= htmlspecialchars($search_query) ?>">
            <button type="submit"><i class="fas fa-search"></i></button>
        </form>
    </div>

    <div class="container">
        <?php if($result && mysqli_num_rows($result) > 0): ?>
            <?php while($row = mysqli_fetch_assoc($result)): ?>
                <div class="card">
                    <div>
                        <a href="view.php?id=<?= $row['id'] ?>" style="text-decoration:none; color:var(--brown-dark); font-weight:600; font-size:1.1rem;"><?= htmlspecialchars($row['title']) ?></a>
                        <div style="font-size:0.85rem; color:#666; margin: 5px 0;">oleh <b><?= htmlspecialchars($row['username']) ?></b></div>
                        <span class="tag"><?= htmlspecialchars($row['category']) ?></span>
                    </div>
                    <i class="far fa-bookmark" style="color: #ccc; font-size: 1.2rem; cursor: pointer;"></i>
                </div>
            <?php endwhile; ?>
        <?php endif; ?>
    </div>
</body>
</html>