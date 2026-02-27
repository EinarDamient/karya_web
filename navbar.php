<?php
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php"; 
?>

<style>
* { box-sizing: border-box; margin: 0; padding: 0; }

nav {
    background-color: #2c1b0e;
    padding: 0 40px;
    height: 70px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 999;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    border-bottom: 3px solid #c5a065;
    font-family: 'Poppins', Arial, sans-serif;
}

.nav-logo {
    color: #fff;
    font-size: 1.4rem;
    font-weight: 700;
    text-decoration: none;
}

.nav-menu {
    display: flex;
    gap: 5px;
    align-items: center;
    height: 100%;
    list-style: none;
}

.dropdown-item {
    position: relative;
    height: 100%;
    display: flex;
    align-items: center;
    padding: 0 15px;
    cursor: pointer;
}

.dropdown-item > a,
.dropdown-item > span {
    color: #e0e0e0;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 6px;
    font-size: 0.9rem;
    text-decoration: none;
}

.dropdown-item:hover > a,
.dropdown-item:hover > span {
    color: #c5a065;
}

.dropdown-content {
    display: none;
    position: absolute;
    top: 100%;
    left: 0;
    background: #fff;
    min-width: 200px;
    box-shadow: 0 8px 16px rgba(0,0,0,0.15);
    border-radius: 0 0 6px 6px;
    padding: 10px 0;
    border-top: 3px solid #5d3a20;
    z-index: 1000;
}

.dropdown-item:hover .dropdown-content {
    display: block;
}

.dropdown-content a {
    display: block;
    padding: 10px 20px;
    color: #333;
    font-size: 0.88rem;
    text-decoration: none;
}

.dropdown-content a:hover {
    background: #f9f9f9;
    color: #5d3a20;
}

/* MEGA MENU CATEGORY */
.mega-menu {
    min-width: 580px;
    padding: 20px 25px;
    left: 0;
}

.mega-row {
    display: flex;
    gap: 30px;
}

.mega-col {
    flex: 1;
}

.mega-col h3 {
    color: #2c1b0e;
    border-bottom: 2px solid #c5a065;
    margin-bottom: 10px;
    font-size: 0.95rem;
    padding-bottom: 5px;
    font-weight: 700;
}

.mega-col a {
    padding: 6px 0 !important;
    border: none;
    font-size: 0.85rem;
    display: block;
    color: #444;
    text-decoration: none;
}

.mega-col a:hover {
    background: transparent !important;
    color: #c5a065 !important;
    padding-left: 5px !important;
}

/* USER AVATAR */
.avatar-circle {
    width: 32px;
    height: 32px;
    background: #c5a065;
    border-radius: 50%;
    display: flex;
    justify-content: center;
    align-items: center;
    color: #2c1b0e;
    font-weight: 700;
    font-size: 0.85rem;
}

.user-dropdown {
    right: 0;
    left: auto;
    width: 190px;
}
</style>

<nav>
    <a href="index.php" class="nav-logo">
        <?php
        // Ambil nama website dari DB jika ada, atau hardcode
        echo isset($site_name) ? htmlspecialchars($site_name) : 'Lembar Cerita.';
        ?>
    </a>

    <ul class="nav-menu">

        <!-- CATEGORY MEGA MENU -->
        <li class="dropdown-item">
            <a href="#">Category ▾</a>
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

        <!-- SEARCH -->
        <li class="dropdown-item">
            <a href="#">Search ▾</a>
            <div class="dropdown-content">
                <a href="search.php">🔍 Semua Karya</a>
                <a href="search.php?category=Sastra">📖 Sastra</a>
                <a href="search.php?category=Seni">🎨 Seni</a>
                <a href="search.php?category=Design">✏️ Design</a>
                <div style="border-top:1px solid #eee;margin:5px 0;"></div>
                <a href="search.php?type=creator">👤 Cari Kreator</a>
            </div>
        </li>

        <!-- OBJECT / ABOUT -->
        <li class="dropdown-item">
            <a href="#">Object ▾</a>
            <div class="dropdown-content">
                <a href="about.php">About Us</a>
                <a href="donate.php">Donate</a>
            </div>
        </li>

        <!-- USER -->
        <li class="dropdown-item" style="margin-left:15px; border-left:1px solid #555; padding-left:20px;">
            <?php if (isset($_SESSION['status']) && $_SESSION['status'] == "login"):
                $nav_user = htmlspecialchars($_SESSION['username']);
                $nav_role = $_SESSION['role'] ?? 'user';
                $nav_inisial = strtoupper(substr($_SESSION['username'], 0, 1));
            ?>
                <span style="color:#e0e0e0;display:flex;align-items:center;gap:8px;">
                    Hai, <?= $nav_user ?>
                    <div class="avatar-circle"><?= $nav_inisial ?></div>
                </span>
                <div class="dropdown-content user-dropdown">
                    <a href="profil.php">👤 Profil Saya</a>
                    <a href="upload.php">✏️ Buat Karya</a>
                    <?php if ($nav_role == 'admin'): ?>
                        <div style="border-top:1px solid #eee;margin:5px 0;"></div>
                        <a href="admin_dashboard.php" style="color:#c5a065;font-weight:bold;">👑 Admin Panel</a>
                    <?php endif; ?>
                    <div style="border-top:1px solid #eee;margin:5px 0;"></div>
                    <a href="logout.php" style="color:red;">🚪 Logout</a>
                </div>
            <?php else: ?>
                <a href="login.php" style="color:#c5a065;font-weight:600;">Login / Masuk</a>
            <?php endif; ?>
        </li>

    </ul>
</nav>