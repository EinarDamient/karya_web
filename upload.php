<?php
session_start();
include "koneksi.php";

// Cek login
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

$user_id   = $_SESSION['user_id'];
$nama_user = $_SESSION['username'];
$role_user = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';
$inisial   = strtoupper(substr($nama_user, 0, 1));

// Query user untuk navbar
$q_user = mysqli_query($conn, "SELECT * FROM users WHERE id='$user_id'");
$user_data = mysqli_fetch_assoc($q_user);
$full_name = isset($user_data['full_name']) ? $user_data['full_name'] : $nama_user;

// === DATA KATEGORI & SUBKATEGORI ===
$categories = [
    'Sastra' => [
        'subcategories' => ['Cerpen', 'Novel', 'Puisi'],
        'genres' => ['Romance', 'Horor', 'Fantasi', 'Thriller', 'Fiksi Ilmiah', 'Petualangan', 'Drama', 'Komedi', 'Slice of Life', 'Misteri'],
        'has_content' => true,
        'icon' => 'fa-book-open'
    ],
    'Seni' => [
        'subcategories' => ['Anime/Manga', 'Poster', 'Lukisan Digital', 'Fotografi'],
        'genres' => ['Abstrak', 'Realis', 'Ilustrasi', 'Portrait', 'Landscape', 'Konseptual'],
        'has_content' => false,
        'icon' => 'fa-palette'
    ],
    'Design' => [
        'subcategories' => ['Video Pendek', 'UI/UX Design', 'Konten Medsos'],
        'genres' => ['Minimalis', 'Modern', 'Vintage', 'Bold', 'Pastel', 'Dark Mode'],
        'has_content' => false,
        'icon' => 'fa-pen-ruler'
    ],
];

$success_msg = '';
$error_msg   = '';

// === HANDLE FORM SUBMIT ===
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title      = mysqli_real_escape_string($conn, trim($_POST['title']));
    $category   = mysqli_real_escape_string($conn, $_POST['category']);
    $subcategory= mysqli_real_escape_string($conn, $_POST['subcategory'] ?? '');
    $genre      = mysqli_real_escape_string($conn, $_POST['genre'] ?? '');
    $synopsis   = mysqli_real_escape_string($conn, trim($_POST['synopsis'] ?? ''));
    $content    = mysqli_real_escape_string($conn, $_POST['content'] ?? '');
    $status     = ($_POST['action'] == 'draft') ? 'draft' : 'published';

    if (empty($title) || empty($category) || empty($subcategory)) {
        $error_msg = "Judul, Kategori, dan Sub-kategori wajib diisi!";
    } else {
        // Handle upload cover
        $cover_image = '';
        if (!empty($_FILES['cover']['name'])) {
            $allowed_img = ['jpg','jpeg','png','gif','webp'];
            $ext_img = strtolower(pathinfo($_FILES['cover']['name'], PATHINFO_EXTENSION));
            if (in_array($ext_img, $allowed_img)) {
                $upload_dir = 'uploads/covers/';
                if (!is_dir($upload_dir)) mkdir($upload_dir, 0755, true);
                $cover_name = 'cover_' . time() . '_' . $user_id . '.' . $ext_img;
                move_uploaded_file($_FILES['cover']['tmp_name'], $upload_dir . $cover_name);
                $cover_image = $upload_dir . $cover_name;
            } else {
                $error_msg = "Format gambar cover tidak didukung! Gunakan JPG, PNG, atau WEBP.";
            }
        }

        // Handle upload file (untuk Seni & Design)
        $file_path = '';
        if (!empty($_FILES['file_karya']['name'])) {
            $allowed_files = ['jpg','jpeg','png','gif','webp','mp4','pdf','psd','ai','fig'];
            $ext_file = strtolower(pathinfo($_FILES['file_karya']['name'], PATHINFO_EXTENSION));
            if (in_array($ext_file, $allowed_files)) {
                $upload_dir_f = 'uploads/files/';
                if (!is_dir($upload_dir_f)) mkdir($upload_dir_f, 0755, true);
                $file_name = 'file_' . time() . '_' . $user_id . '.' . $ext_file;
                move_uploaded_file($_FILES['file_karya']['tmp_name'], $upload_dir_f . $file_name);
                $file_path = $upload_dir_f . $file_name;
            }
        }

        if (empty($error_msg)) {
            $sql = "INSERT INTO works (user_id, title, category, subcategory, genre, synopsis, content, cover_image, file_path, status)
                    VALUES ('$user_id', '$title', '$category', '$subcategory', '$genre', '$synopsis', '$content', '$cover_image', '$file_path', '$status')";

            if (mysqli_query($conn, $sql)) {
                $new_id = mysqli_insert_id($conn);
                if ($status == 'published') {
                    header("location:baca.php?id=$new_id");
                    exit;
                } else {
                    $success_msg = "Karya berhasil disimpan sebagai <strong>draft</strong>!";
                }
            } else {
                $error_msg = "Gagal menyimpan karya: " . mysqli_error($conn);
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Karya Baru - Lembar Cerita</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Quill Rich Text Editor -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.snow.min.css" rel="stylesheet">

    <style>
        :root {
            --bg-cream: #f4f1ea;
            --brown-dark: #2c1b0e;
            --brown-light: #5d3a20;
            --gold-accent: #c5a065;
            --white-paper: #ffffff;
            --text-main: #333333;
            --shadow: 0 4px 15px rgba(0,0,0,0.08);
            --danger: #e74c3c;
            --success: #27ae60;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-cream); color: var(--text-main); }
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
        .mega-menu { min-width: 600px; padding: 20px; }
        .mega-row { display: flex; gap: 30px; }
        .mega-col { flex: 1; }
        .mega-col h3 { color: var(--brown-dark); border-bottom: 2px solid var(--gold-accent); margin-bottom: 10px; font-size: 0.95rem; padding-bottom: 5px; }
        .mega-col a { padding: 5px 0 !important; font-size: 0.85rem; }
        .avatar-circle { width: 32px; height: 32px; background: var(--gold-accent); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: var(--brown-dark); font-size: 0.85rem; font-weight: 700; }

        /* MAIN LAYOUT */
        .page-wrapper { max-width: 1100px; margin: 0 auto; padding: 30px 20px 60px; }

        /* PAGE HEADER */
        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 1.8rem; color: var(--brown-dark); font-weight: 700; }
        .page-header p { color: #888; font-size: 0.9rem; margin-top: 5px; }
        .breadcrumb { font-size: 0.85rem; color: #999; margin-bottom: 10px; }
        .breadcrumb a { color: var(--gold-accent); }
        .breadcrumb a:hover { text-decoration: underline; }

        /* ALERTS */
        .alert { padding: 15px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; display: flex; align-items: center; gap: 10px; }
        .alert-success { background: #d4edda; color: #155724; border-left: 4px solid var(--success); }
        .alert-error { background: #f8d7da; color: #721c24; border-left: 4px solid var(--danger); }

        /* CATEGORY SELECTOR */
        .category-selector { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 30px; }
        .cat-card { background: var(--white-paper); border: 2px solid #e0e0e0; border-radius: 12px; padding: 20px; text-align: center; cursor: pointer; transition: all 0.25s; position: relative; }
        .cat-card:hover { border-color: var(--gold-accent); transform: translateY(-2px); box-shadow: var(--shadow); }
        .cat-card.active { border-color: var(--brown-dark); background: var(--brown-dark); color: white; }
        .cat-card.active .cat-icon { color: var(--gold-accent); }
        .cat-icon { font-size: 2rem; margin-bottom: 10px; color: var(--gold-accent); display: block; }
        .cat-card.active .cat-title { color: white; }
        .cat-title { font-weight: 700; font-size: 1rem; color: var(--brown-dark); display: block; }
        .cat-desc { font-size: 0.78rem; color: #999; margin-top: 4px; }
        .cat-card.active .cat-desc { color: #ccc; }
        .cat-radio { position: absolute; opacity: 0; pointer-events: none; }

        /* FORM CONTAINER */
        .form-container { display: grid; grid-template-columns: 1fr 340px; gap: 25px; align-items: start; }

        /* FORM SECTIONS */
        .form-section { background: var(--white-paper); border-radius: 12px; padding: 30px; box-shadow: var(--shadow); margin-bottom: 20px; }
        .form-section h3 { font-size: 1rem; font-weight: 700; color: var(--brown-dark); margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid var(--bg-cream); display: flex; align-items: center; gap: 8px; }
        .form-section h3 i { color: var(--gold-accent); }

        .form-group { margin-bottom: 20px; }
        .form-group:last-child { margin-bottom: 0; }
        .form-group label { display: block; font-weight: 600; color: var(--brown-dark); margin-bottom: 8px; font-size: 0.88rem; }
        .form-group label .required { color: var(--danger); margin-left: 3px; }
        .form-control { width: 100%; padding: 11px 15px; border: 1.5px solid #e0e0e0; border-radius: 8px; font-family: 'Poppins'; font-size: 0.9rem; outline: none; transition: 0.3s; background: #fafafa; color: var(--text-main); }
        .form-control:focus { border-color: var(--gold-accent); background: white; box-shadow: 0 0 0 3px rgba(197,160,101,0.15); }
        select.form-control { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 100px; }
        .char-counter { font-size: 0.78rem; color: #999; text-align: right; margin-top: 4px; }

        /* SUBCATEGORY PILLS */
        .subcategory-pills { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 5px; }
        .pill { padding: 8px 18px; border: 1.5px solid #ddd; border-radius: 25px; font-size: 0.85rem; cursor: pointer; transition: 0.2s; background: white; color: #555; user-select: none; }
        .pill:hover { border-color: var(--gold-accent); color: var(--gold-accent); }
        .pill.active { background: var(--brown-dark); border-color: var(--brown-dark); color: white; }
        .pill-radio { position: absolute; opacity: 0; pointer-events: none; }

        /* QUILL EDITOR */
        #editor-container { min-height: 450px; border-radius: 0 0 8px 8px; }
        .ql-toolbar.ql-snow { border: 1.5px solid #e0e0e0; border-bottom: none; border-radius: 8px 8px 0 0; background: #fafafa; }
        .ql-container.ql-snow { border: 1.5px solid #e0e0e0; border-radius: 0 0 8px 8px; }
        .ql-container.ql-snow:focus-within { border-color: var(--gold-accent); }
        .ql-editor { font-family: 'Poppins', sans-serif; font-size: 0.95rem; line-height: 1.9; min-height: 450px; }
        .ql-editor.ql-blank::before { color: #bbb; font-style: normal; }

        /* FILE KARYA (non-tulis) */
        .file-upload-area { border: 2px dashed #ddd; border-radius: 10px; padding: 40px 20px; text-align: center; cursor: pointer; transition: 0.3s; background: #fafafa; }
        .file-upload-area:hover { border-color: var(--gold-accent); background: #fffdf7; }
        .file-upload-area.dragover { border-color: var(--gold-accent); background: #fffdf7; }
        .file-upload-area i { font-size: 2.5rem; color: var(--gold-accent); margin-bottom: 10px; display: block; }
        .file-upload-area p { color: #888; font-size: 0.88rem; }
        .file-upload-area span { color: var(--brown-light); font-weight: 600; cursor: pointer; }
        .file-upload-area span:hover { text-decoration: underline; }
        .file-preview { margin-top: 15px; padding: 12px 15px; background: #f0f0f0; border-radius: 8px; display: flex; align-items: center; gap: 10px; font-size: 0.85rem; color: #555; }
        .file-preview i { color: var(--gold-accent); }

        /* SIDEBAR */
        .form-sidebar {}
        .sidebar-card { background: var(--white-paper); border-radius: 12px; padding: 25px; box-shadow: var(--shadow); margin-bottom: 20px; }
        .sidebar-card h3 { font-size: 0.95rem; font-weight: 700; color: var(--brown-dark); margin-bottom: 18px; padding-bottom: 10px; border-bottom: 2px solid var(--bg-cream); display: flex; align-items: center; gap: 8px; }
        .sidebar-card h3 i { color: var(--gold-accent); }

        /* COVER UPLOAD */
        .cover-upload-area { width: 100%; aspect-ratio: 3/4; border: 2px dashed #ddd; border-radius: 10px; display: flex; flex-direction: column; align-items: center; justify-content: center; cursor: pointer; transition: 0.3s; background: #fafafa; overflow: hidden; position: relative; }
        .cover-upload-area:hover { border-color: var(--gold-accent); }
        .cover-upload-area i { font-size: 2rem; color: #ccc; }
        .cover-upload-area p { color: #aaa; font-size: 0.8rem; margin-top: 8px; text-align: center; }
        .cover-preview { width: 100%; height: 100%; object-fit: cover; position: absolute; top: 0; left: 0; display: none; }
        .cover-overlay { position: absolute; bottom: 0; left: 0; right: 0; background: rgba(0,0,0,0.6); color: white; text-align: center; padding: 8px; font-size: 0.78rem; display: none; }
        .cover-upload-area:hover .cover-overlay { display: block; }

        /* STATUS & ACTION BUTTONS */
        .status-toggle { display: flex; gap: 10px; margin-bottom: 15px; }
        .status-btn { flex: 1; padding: 10px; border: 1.5px solid #ddd; border-radius: 8px; background: white; font-family: 'Poppins'; font-size: 0.85rem; cursor: pointer; text-align: center; transition: 0.2s; color: #555; }
        .status-btn:hover { border-color: var(--gold-accent); }
        .status-btn.active-publish { border-color: var(--brown-dark); background: var(--brown-dark); color: white; }
        .status-btn.active-draft { border-color: var(--gold-accent); background: #fffdf0; color: var(--brown-light); }

        .btn-publish { width: 100%; padding: 14px; background: var(--brown-dark); color: white; border: none; border-radius: 10px; font-family: 'Poppins'; font-weight: 700; font-size: 0.95rem; cursor: pointer; transition: 0.3s; margin-bottom: 10px; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-publish:hover { background: var(--brown-light); transform: translateY(-1px); }
        .btn-draft { width: 100%; padding: 12px; background: transparent; color: var(--brown-dark); border: 1.5px solid #ddd; border-radius: 10px; font-family: 'Poppins'; font-weight: 600; font-size: 0.9rem; cursor: pointer; transition: 0.3s; display: flex; align-items: center; justify-content: center; gap: 8px; }
        .btn-draft:hover { border-color: var(--gold-accent); color: var(--brown-light); }

        /* TIPS */
        .tips-list { display: flex; flex-direction: column; gap: 10px; }
        .tip-item { display: flex; gap: 10px; align-items: flex-start; font-size: 0.82rem; color: #666; }
        .tip-item i { color: var(--gold-accent); margin-top: 2px; flex-shrink: 0; }

        /* HIDDEN SECTION */
        .section-hidden { display: none; }

        @media (max-width: 900px) {
            .form-container { grid-template-columns: 1fr; }
            .category-selector { grid-template-columns: repeat(3, 1fr); }
        }
        @media (max-width: 600px) {
            .category-selector { grid-template-columns: 1fr; }
            .navbar { padding: 0 15px; }
        }
    </style>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar">
    <a href="index.php" class="logo">Lembar Cerita.</a>
    <ul class="nav-menu">
        <li class="dropdown-item">
            <a href="#">Category <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content mega-menu">
                <div class="mega-row">
                    <div class="mega-col">
                        <h3>Sastra</h3>
                        <a href="index.php?category=Sastra&sub=Cerpen">Cerpen</a>
                        <a href="index.php?category=Sastra&sub=Novel">Novel</a>
                        <a href="index.php?category=Sastra&sub=Puisi">Puisi</a>
                    </div>
                    <div class="mega-col">
                        <h3>Seni</h3>
                        <a href="index.php?category=Seni&sub=Anime/Manga">Anime/Manga</a>
                        <a href="index.php?category=Seni&sub=Poster">Poster</a>
                        <a href="index.php?category=Seni&sub=Lukisan Digital">Lukisan Digital</a>
                        <a href="index.php?category=Seni&sub=Fotografi">Fotografi</a>
                    </div>
                    <div class="mega-col">
                        <h3>Design</h3>
                        <a href="index.php?category=Design&sub=Video Pendek">Video Pendek</a>
                        <a href="index.php?category=Design&sub=UI/UX Design">UI/UX Design</a>
                        <a href="index.php?category=Design&sub=Konten Medsos">Konten Medsos</a>
                    </div>
                </div>
            </div>
        </li>
        <li class="dropdown-item"><a href="search_works.php">Explore</a></li>
        <li class="dropdown-item">
            <a href="#">Object <i class="fas fa-caret-down"></i></a>
            <div class="dropdown-content">
                <a href="about.php">About Us</a>
                <a href="donate.php">Donate</a>
            </div>
        </li>
        <li class="dropdown-item" style="margin-left:15px; border-left:1px solid #555; padding-left:15px;">
            <div class="user-trigger">
                <span>Hai, <?= htmlspecialchars($nama_user) ?></span>
                <div class="avatar-circle"><?= $inisial ?></div>
            </div>
            <div class="dropdown-content" style="right:0;left:auto;width:180px;">
                <a href="profil.php">Profil Saya</a>
                <a href="upload.php" style="color:var(--gold-accent);font-weight:600;">✏️ Buat Karya</a>
                <?php if($role_user == 'admin'): ?>
                    <div style="border-top:1px solid #eee;margin:5px 0;"></div>
                    <a href="admin_dashboard.php" style="color:var(--gold-accent);font-weight:bold;"><i class="fas fa-crown"></i> Admin Panel</a>
                <?php endif; ?>
                <div style="border-top:1px solid #eee;margin:5px 0;"></div>
                <a href="logout.php" style="color:red;">Keluar</a>
            </div>
        </li>
    </ul>
</nav>

<!-- MAIN -->
<div class="page-wrapper">

    <!-- BREADCRUMB -->
    <div class="breadcrumb">
        <a href="index.php">Beranda</a> &rsaquo;
        <a href="profil.php">Profil</a> &rsaquo;
        <span>Buat Karya Baru</span>
    </div>

    <!-- PAGE HEADER -->
    <div class="page-header">
        <h1><i class="fas fa-feather-alt" style="color:var(--gold-accent);"></i> Buat Karya Baru</h1>
        <p>Tuangkan ide dan kreativitasmu — bagikan karya terbaikmu ke dunia.</p>
    </div>

    <!-- ALERTS -->
    <?php if ($success_msg): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success_msg ?></div>
    <?php endif; ?>
    <?php if ($error_msg): ?>
        <div class="alert alert-error"><i class="fas fa-exclamation-circle"></i> <?= $error_msg ?></div>
    <?php endif; ?>

    <!-- FORM -->
    <form method="POST" enctype="multipart/form-data" id="mainForm">
        <input type="hidden" name="action" id="action_field" value="publish">
        <input type="hidden" name="content" id="content_hidden">

        <!-- STEP 1: PILIH KATEGORI -->
        <div class="form-section" style="margin-bottom:25px;">
            <h3><i class="fas fa-th-large"></i> Pilih Kategori Karya</h3>
            <div class="category-selector">
                <?php foreach ($categories as $cat_name => $cat_data): ?>
                <label class="cat-card" id="cat-card-<?= strtolower($cat_name) ?>" onclick="selectCategory('<?= $cat_name ?>')">
                    <input type="radio" name="category" value="<?= $cat_name ?>" class="cat-radio" required>
                    <span class="cat-icon"><i class="fas <?= $cat_data['icon'] ?>"></i></span>
                    <span class="cat-title"><?= $cat_name ?></span>
                    <div class="cat-desc"><?= implode(', ', $cat_data['subcategories']) ?></div>
                </label>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- MAIN FORM CONTAINER -->
        <div class="form-container">

            <!-- KIRI: KONTEN -->
            <div class="form-left">

                <!-- INFO DASAR -->
                <div class="form-section">
                    <h3><i class="fas fa-info-circle"></i> Informasi Karya</h3>

                    <div class="form-group">
                        <label>Judul Karya <span class="required">*</span></label>
                        <input type="text" name="title" class="form-control" placeholder="Masukkan judul yang menarik..." maxlength="255" id="titleInput" required value="<?= isset($_POST['title']) ? htmlspecialchars($_POST['title']) : '' ?>">
                        <div class="char-counter"><span id="titleCount">0</span>/255</div>
                    </div>

                    <!-- SUBKATEGORI (muncul setelah pilih kategori) -->
                    <div class="form-group" id="subcategory-group" style="display:none;">
                        <label>Sub-kategori <span class="required">*</span></label>
                        <div class="subcategory-pills" id="subcategory-pills"></div>
                        <input type="hidden" name="subcategory" id="subcategory_val" required>
                    </div>

                    <!-- GENRE -->
                    <div class="form-group" id="genre-group" style="display:none;">
                        <label>Genre / Tema</label>
                        <select name="genre" class="form-control" id="genre-select">
                            <option value="">— Pilih Genre —</option>
                        </select>
                    </div>

                    <!-- SINOPSIS -->
                    <div class="form-group">
                        <label>Sinopsis / Deskripsi</label>
                        <textarea name="synopsis" class="form-control" id="synopsisInput" maxlength="500" placeholder="Tulis sinopsis singkat karya kamu (maks. 500 karakter)..."><?= isset($_POST['synopsis']) ? htmlspecialchars($_POST['synopsis']) : '' ?></textarea>
                        <div class="char-counter"><span id="synopsisCount">0</span>/500</div>
                    </div>
                </div>

                <!-- KONTEN TULISAN (hanya Sastra) -->
                <div class="form-section section-hidden" id="section-tulis">
                    <h3><i class="fas fa-pen-nib"></i> Isi Karya Tulis</h3>
                    <div id="quill-editor">
                        <div id="editor-container"><?= isset($_POST['content']) ? $_POST['content'] : '' ?></div>
                    </div>
                    <p style="font-size:0.78rem;color:#aaa;margin-top:10px;"><i class="fas fa-info-circle"></i> Gunakan toolbar untuk memformat teks. Kamu bisa bold, italic, heading, list, dll.</p>
                </div>

                <!-- UPLOAD FILE (Seni & Design) -->
                <div class="form-section section-hidden" id="section-file">
                    <h3><i class="fas fa-cloud-upload-alt"></i> Upload File Karya</h3>
                    <div class="file-upload-area" id="fileDropArea" onclick="document.getElementById('file_karya').click()">
                        <i class="fas fa-file-image" id="fileIcon"></i>
                        <p>Drag & drop file di sini, atau <span>klik untuk pilih file</span></p>
                        <p style="margin-top:5px;font-size:0.78rem;color:#bbb;" id="fileTypeHint">Format: JPG, PNG, WEBP, PDF, MP4 (maks. 20MB)</p>
                    </div>
                    <input type="file" name="file_karya" id="file_karya" style="display:none;" accept=".jpg,.jpeg,.png,.gif,.webp,.mp4,.pdf,.psd,.ai,.fig">
                    <div class="file-preview" id="filePreview" style="display:none;">
                        <i class="fas fa-file-check"></i>
                        <span id="fileName">—</span>
                    </div>
                </div>

            </div><!-- /form-left -->

            <!-- KANAN: SIDEBAR -->
            <div class="form-sidebar">

                <!-- COVER -->
                <div class="sidebar-card">
                    <h3><i class="fas fa-image"></i> Cover / Thumbnail</h3>
                    <div class="cover-upload-area" id="coverArea" onclick="document.getElementById('cover').click()">
                        <i class="fas fa-camera"></i>
                        <p>Klik untuk upload cover<br><small style="color:#bbb;">Rasio ideal 3:4 (potret)</small></p>
                        <img src="" alt="" class="cover-preview" id="coverPreview">
                        <div class="cover-overlay"><i class="fas fa-pencil-alt"></i> Ganti Cover</div>
                    </div>
                    <input type="file" name="cover" id="cover" style="display:none;" accept=".jpg,.jpeg,.png,.webp">
                </div>

                <!-- PUBLISH -->
                <div class="sidebar-card">
                    <h3><i class="fas fa-paper-plane"></i> Publikasi</h3>
                    <p style="font-size:0.82rem;color:#888;margin-bottom:15px;">Pilih apakah karya langsung dipublikasikan atau disimpan sebagai draft.</p>
                    <div style="background:#f9f9f9;border-radius:8px;padding:12px;margin-bottom:15px;font-size:0.82rem;color:#666;">
                        <div style="display:flex;align-items:center;gap:8px;margin-bottom:6px;">
                            <i class="fas fa-globe" style="color:var(--success);"></i>
                            <strong>Publish</strong> — Langsung bisa dilihat semua orang
                        </div>
                        <div style="display:flex;align-items:center;gap:8px;">
                            <i class="fas fa-lock" style="color:var(--gold-accent);"></i>
                            <strong>Draft</strong> — Tersimpan, hanya kamu yang bisa lihat
                        </div>
                    </div>
                    <button type="submit" class="btn-publish" onclick="setAction('publish')">
                        <i class="fas fa-paper-plane"></i> Publikasikan Sekarang
                    </button>
                    <button type="submit" class="btn-draft" onclick="setAction('draft')">
                        <i class="fas fa-save"></i> Simpan sebagai Draft
                    </button>
                </div>

                <!-- TIPS -->
                <div class="sidebar-card">
                    <h3><i class="fas fa-lightbulb"></i> Tips Menulis</h3>
                    <div class="tips-list">
                        <div class="tip-item"><i class="fas fa-check-circle"></i><span>Judul yang menarik = lebih banyak pembaca</span></div>
                        <div class="tip-item"><i class="fas fa-check-circle"></i><span>Sinopsis yang baik membuat orang penasaran</span></div>
                        <div class="tip-item"><i class="fas fa-check-circle"></i><span>Gunakan cover yang relevan dengan isi karya</span></div>
                        <div class="tip-item"><i class="fas fa-check-circle"></i><span>Simpan draft dulu sebelum publikasi jika belum selesai</span></div>
                    </div>
                </div>

            </div><!-- /form-sidebar -->

        </div><!-- /form-container -->

    </form>
</div><!-- /page-wrapper -->

<!-- QUILL JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/quill/1.3.7/quill.min.js"></script>
<script>
    // ============ DATA KATEGORI ============
    const categoryData = {
        'Sastra': {
            subcategories: ['Cerpen', 'Novel', 'Puisi'],
            genres: ['Romance', 'Horor', 'Fantasi', 'Thriller', 'Fiksi Ilmiah', 'Petualangan', 'Drama', 'Komedi', 'Slice of Life', 'Misteri'],
            hasContent: true
        },
        'Seni': {
            subcategories: ['Anime/Manga', 'Poster', 'Lukisan Digital', 'Fotografi'],
            genres: ['Abstrak', 'Realis', 'Ilustrasi', 'Portrait', 'Landscape', 'Konseptual'],
            hasContent: false
        },
        'Design': {
            subcategories: ['Video Pendek', 'UI/UX Design', 'Konten Medsos'],
            genres: ['Minimalis', 'Modern', 'Vintage', 'Bold', 'Pastel', 'Dark Mode'],
            hasContent: false
        }
    };

    // ============ INIT QUILL ============
    const quill = new Quill('#editor-container', {
        theme: 'snow',
        placeholder: 'Mulai tulis karyamu di sini...\n\nBuat paragraf, gunakan heading, tambahkan kutipan — semua bisa!',
        modules: {
            toolbar: [
                [{ 'header': [1, 2, 3, false] }],
                ['bold', 'italic', 'underline', 'strike'],
                [{ 'color': [] }, { 'background': [] }],
                [{ 'align': [] }],
                ['blockquote', 'code-block'],
                [{ 'list': 'ordered' }, { 'list': 'bullet' }],
                [{ 'indent': '-1' }, { 'indent': '+1' }],
                ['link'],
                ['clean']
            ]
        }
    });

    // ============ SELECT CATEGORY ============
    function selectCategory(catName) {
        // Update visual
        document.querySelectorAll('.cat-card').forEach(card => card.classList.remove('active'));
        document.getElementById('cat-card-' + catName.toLowerCase()).classList.add('active');

        // Set radio
        document.querySelector(`input[name="category"][value="${catName}"]`).checked = true;

        const data = categoryData[catName];

        // Show subcategory pills
        const pillsContainer = document.getElementById('subcategory-pills');
        pillsContainer.innerHTML = '';
        data.subcategories.forEach(sub => {
            const label = document.createElement('label');
            label.className = 'pill';
            label.innerHTML = sub;
            label.onclick = () => {
                document.querySelectorAll('.pill').forEach(p => p.classList.remove('active'));
                label.classList.add('active');
                document.getElementById('subcategory_val').value = sub;
            };
            pillsContainer.appendChild(label);
        });
        document.getElementById('subcategory-group').style.display = 'block';

        // Show genre
        const genreSelect = document.getElementById('genre-select');
        genreSelect.innerHTML = '<option value="">— Pilih Genre —</option>';
        data.genres.forEach(g => {
            const opt = document.createElement('option');
            opt.value = g;
            opt.textContent = g;
            genreSelect.appendChild(opt);
        });
        document.getElementById('genre-group').style.display = 'block';

        // Show/hide content sections
        if (data.hasContent) {
            document.getElementById('section-tulis').style.display = 'block';
            document.getElementById('section-file').style.display = 'none';
        } else {
            document.getElementById('section-tulis').style.display = 'none';
            document.getElementById('section-file').style.display = 'block';
        }
    }

    // ============ SET ACTION ============
    function setAction(action) {
        document.getElementById('action_field').value = action;
        // Set content from Quill to hidden input
        const content = quill.root.innerHTML;
        document.getElementById('content_hidden').value = content === '<p><br></p>' ? '' : content;
    }

    // ============ CHAR COUNTER ============
    document.getElementById('titleInput').addEventListener('input', function() {
        document.getElementById('titleCount').textContent = this.value.length;
    });
    document.getElementById('synopsisInput').addEventListener('input', function() {
        document.getElementById('synopsisCount').textContent = this.value.length;
    });

    // ============ COVER PREVIEW ============
    document.getElementById('cover').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = e => {
                const preview = document.getElementById('coverPreview');
                preview.src = e.target.result;
                preview.style.display = 'block';
                document.getElementById('coverArea').querySelector('i').style.display = 'none';
                document.getElementById('coverArea').querySelector('p').style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    });

    // ============ FILE UPLOAD PREVIEW ============
    document.getElementById('file_karya').addEventListener('change', function() {
        const file = this.files[0];
        if (file) {
            document.getElementById('fileName').textContent = file.name + ' (' + (file.size / 1024 / 1024).toFixed(2) + ' MB)';
            document.getElementById('filePreview').style.display = 'flex';
        }
    });

    // Drag & drop file
    const fileDropArea = document.getElementById('fileDropArea');
    fileDropArea.addEventListener('dragover', e => { e.preventDefault(); fileDropArea.classList.add('dragover'); });
    fileDropArea.addEventListener('dragleave', () => fileDropArea.classList.remove('dragover'));
    fileDropArea.addEventListener('drop', e => {
        e.preventDefault();
        fileDropArea.classList.remove('dragover');
        const file = e.dataTransfer.files[0];
        if (file) {
            const dt = new DataTransfer();
            dt.items.add(file);
            document.getElementById('file_karya').files = dt.files;
            document.getElementById('fileName').textContent = file.name;
            document.getElementById('filePreview').style.display = 'flex';
        }
    });

    // ============ FORM SUBMIT ============
    document.getElementById('mainForm').addEventListener('submit', function(e) {
        const content = quill.root.innerHTML;
        document.getElementById('content_hidden').value = content === '<p><br></p>' ? '' : content;

        // Validasi kategori
        const cat = document.querySelector('input[name="category"]:checked');
        if (!cat) {
            e.preventDefault();
            alert('Pilih kategori karya terlebih dahulu!');
            return;
        }

        // Validasi subkategori
        const sub = document.getElementById('subcategory_val').value;
        if (!sub) {
            e.preventDefault();
            alert('Pilih sub-kategori terlebih dahulu!');
            return;
        }
    });
</script>

</body>
</html>
