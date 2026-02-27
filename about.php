<?php
session_start();
include "koneksi.php";
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") { header("location:login.php"); exit; }
$nama_user = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Lembar Cerita</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* STYLE IDENTIK DENGAN INDEX LU (Scroll ke index.php di atas untuk melihat CSS lengkap) */
        :root { --bg-cream: #f4f1ea; --brown-dark: #2c1b0e; --brown-light: #5d3a20; --gold-accent: #c5a065; --white-paper: #ffffff; --text-main: #333333; --shadow: 0 4px 10px rgba(0,0,0,0.08); }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-cream); color: var(--text-main); }
        .navbar { background-color: var(--brown-dark); padding: 0 40px; height: 80px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 999; border-bottom: 3px solid var(--gold-accent); }
        .logo { color: #fff; font-size: 1.5rem; font-weight: 700; text-decoration: none;}
        .nav-menu { display: flex; gap: 5px; align-items: center; height: 100%; }
        .dropdown-item { position: relative; height: 100%; display: flex; align-items: center; padding: 0 15px; cursor: pointer; color:#e0e0e0;}
        .dropdown-content { display: none; position: absolute; top: 100%; left: 0; background-color: var(--white-paper); min-width: 220px; box-shadow: 0 8px 16px rgba(0,0,0,0.15); border-top: 4px solid var(--brown-light); }
        .dropdown-item:hover .dropdown-content { display: block; }
        .mega-menu { min-width: 650px; padding: 25px; left: 0; }
        .row { display: flex; gap: 40px; }
        .column { flex: 1; }
        .column h3 { color: var(--brown-dark); border-bottom: 2px solid var(--gold-accent); margin-bottom: 12px; }
        .column a { display:block; padding: 6px 0 !important; font-size: 0.9rem; }
        .container { max-width: 1000px; margin: 40px auto; padding: 0 20px; }
        .story-card { background: var(--white-paper); padding: 40px; border-radius: 12px; box-shadow: var(--shadow); border-top: 5px solid var(--gold-accent); }
        .team-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 30px; margin-top: 40px; }
        .team-card { background: var(--white-paper); padding: 30px; text-align: center; border-radius: 12px; box-shadow: var(--shadow); }
        .avatar-box { width: 80px; height: 80px; background: var(--gold-accent); border-radius: 50%; margin: 0 auto 15px; display: flex; align-items: center; justify-content: center; color: var(--brown-dark); font-size: 1.8rem; }
        .avatar-circle { width: 35px; height: 35px; background: var(--gold-accent); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: var(--brown-dark); }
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
            <li class="dropdown-item"><a href="index.php">Search <i class="fas fa-caret-down"></i></a>
                <div class="dropdown-content">
                    <a href="bookmark.php">Bookmark</a>
                    <a href="index.php">Works</a>
                </div>
            </li>
            <li class="dropdown-item"><a href="#">Object <i class="fas fa-caret-down"></i></a>
                <div class="dropdown-content">
                    <a href="about.php">about us</a>
                    <a href="donate.php">donate</a>
                </div>
            </li>
            <li class="dropdown-item" style="margin-left: 20px; border-left: 1px solid #555; padding-left: 20px;">
                <div class="user-trigger">
                    <span>Hai, <?= htmlspecialchars($nama_user) ?></span>
                    <div class="avatar-circle"><i class="fas fa-user"></i></div>
                </div>
                <div class="dropdown-content" style="right: 0; left: auto; width: 180px;">
                    <a href="logout.php" style="color:red;">Keluar</a>
                </div>
            </li>
        </ul>
    </nav>

    <div class="container">
        <header class="page-header">
            <h2><i class="fas fa-info-circle"></i> About Us</h2>
        </header>

        <div class="story-card">
            <h2 style="color:var(--brown-dark); margin-bottom:15px;"><i class="fas fa-book-open"></i> Cerita Kami</h2>
            <p style="margin-bottom:15px;">Berawal dari tumpukan majalah dinding yang terbuang, <strong>Lembar Cerita</strong> lahir sebagai wadah digital abadi.</p>
            <p>Visi kami: Menciptakan museum digital untuk seluruh siswa berkarya.</p>
        </div>

        <h2 style="text-align: center; color: var(--brown-dark); margin-top: 40px; margin-bottom: 20px;">Meet The Team</h2>
        <div class="team-grid">
            <div class="team-card"><div class="avatar-box"><i class="fas fa-user-astronaut"></i></div><h3>Nama Kamu</h3><p style="color:var(--gold-accent); font-weight:600;">Lead Developer</p></div>
        </div>
    </div>
</body>
</html>