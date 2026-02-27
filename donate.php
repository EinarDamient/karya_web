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
    <title>Dukungan & Donasi - Lembar Cerita</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        /* CSS Navbar dari Index (Gue biarkan utuh) */
        :root { --bg-cream: #f4f1ea; --brown-dark: #2c1b0e; --brown-light: #5d3a20; --gold-accent: #c5a065; --white-paper: #ffffff; --text-main: #333333; --shadow: 0 4px 10px rgba(0,0,0,0.08); }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-cream); }
        .navbar { background-color: var(--brown-dark); padding: 0 40px; height: 80px; display: flex; justify-content: space-between; align-items: center; position: sticky; top: 0; z-index: 999; border-bottom: 3px solid var(--gold-accent); }
        .logo { color: #fff; font-size: 1.5rem; font-weight: 700; text-decoration:none; }
        .nav-menu { display: flex; gap: 5px; align-items: center; height: 100%; }
        .dropdown-item { position: relative; height: 100%; display: flex; align-items: center; padding: 0 15px; cursor: pointer; color:#e0e0e0; }
        .dropdown-content { display: none; position: absolute; top: 100%; left: 0; background-color: var(--white-paper); min-width: 220px; box-shadow: 0 8px 16px rgba(0,0,0,0.15); border-top: 4px solid var(--brown-light); }
        .dropdown-item:hover .dropdown-content { display: block; }
        .mega-menu { min-width: 650px; padding: 25px; left: 0; }
        .row { display: flex; gap: 40px; }
        .column { flex: 1; }
        .column h3 { color: var(--brown-dark); border-bottom: 2px solid var(--gold-accent); margin-bottom: 12px; }
        .column a { display:block; padding: 6px 0 !important; font-size: 0.9rem; }
        .avatar-circle { width: 35px; height: 35px; background: var(--gold-accent); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: var(--brown-dark); }

        /* CSS Konten Donate dari Lu (Gue biarkan utuh) */
        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; display: flex; gap: 40px; flex-wrap: wrap; }
        .left-col { flex: 1.5; }
        .right-col { flex: 1; }
        .section-title { font-size: 2rem; color: var(--brown-dark); font-weight: 700; margin-bottom: 15px; }
        .section-desc { color: #555; margin-bottom: 30px; line-height: 1.8; }
        .feature-item { margin-bottom: 20px; display: flex; align-items: start; gap: 15px; }
        .icon-circle { width: 40px; height: 40px; background: var(--brown-light); color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
        .donate-card { background: var(--white-paper); padding: 30px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); text-align: center; border: 2px solid var(--gold-accent); position: sticky; top: 100px; }
        .qr-placeholder { width: 200px; height: 200px; background: #fff; border: 2px dashed #ccc; margin: 20px auto; display: flex; align-items: center; justify-content: center; color: #ccc; }
        .bank-info { background: var(--bg-cream); padding: 15px; border-radius: 8px; margin-top: 20px; text-align: left; }
        .bank-name { font-weight: 700; color: var(--brown-dark); display: block; }
        .acc-number { font-family: monospace; font-size: 1.2rem; color: var(--brown-light); letter-spacing: 1px; }
        .btn-confirm { display: block; width: 100%; padding: 15px; margin-top: 20px; background: var(--brown-dark); color: #fff; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; }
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
                        </div>
                        <div class="column">
                            <h3>Seni</h3>
                            <a href="index.php?category=Anime/Manga">Anime/Manga</a>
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
        <div class="left-col">
            <h1 class="section-title">Dukung Kreativitas Siswa</h1>
            <p class="section-desc">Lembar Cerita adalah proyek non-profit. Seluruh donasi digunakan untuk server & domain.</p>
            <div class="feature-item">
                <div class="icon-circle"><i class="fas fa-server"></i></div>
                <div class="feature-text"><h4>Biaya Server</h4><p>Menjaga karya agar tetap online 24 jam.</p></div>
            </div>
        </div>
        <div class="right-col">
            <div class="donate-card">
                <h3>Traktir Kami Kopi ☕</h3>
                <div class="qr-placeholder"><i class="fas fa-qrcode fa-3x"></i></div>
                <div class="bank-info">
                    <span class="bank-name">BCA</span>
                    <span class="acc-number">123 456 7890</span>
                </div>
                <button class="btn-confirm" onclick="window.location.href='https://wa.me/'">Konfirmasi</button>
            </div>
        </div>
    </div>
</body>
</html>