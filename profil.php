<?php
session_start();
include "koneksi.php";

// --- 1. CEK LOGIN ---
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login") {
    header("location:login.php");
    exit;
}

// Ambil ID, Username, dan Role dari session
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 1; 
$nama_user = isset($_SESSION['username']) ? $_SESSION['username'] : 'User';
$role_session = isset($_SESSION['role']) ? $_SESSION['role'] : 'user';

// --- 2. AMBIL DATA USER DARI DATABASE ---
$query_user = mysqli_query($conn, "SELECT * FROM users WHERE id = '$user_id'");
$user_data = mysqli_fetch_assoc($query_user);

// Fallback data (Jika di database kosong, pake data default)
$full_name = isset($user_data['full_name']) ? $user_data['full_name'] : $nama_user;
$email = isset($user_data['email']) ? $user_data['email'] : '';
$join_date = isset($user_data['created_at']) ? date('d M Y', strtotime($user_data['created_at'])) : '08 Feb 2026';

// Ini penentu dia Admin atau User biasa
$user_role = isset($user_data['role']) ? $user_data['role'] : $role_session;
$inisial = strtoupper(substr($full_name, 0, 1));

// --- 3. AMBIL DATA KARYA USER ---
$query_works = mysqli_query($conn, "
    SELECT id, title, category, created_at 
    FROM works
    WHERE user_id = '$user_id'
    ORDER BY created_at DESC
") or die(mysqli_error($conn));
$total_works = $query_works ? mysqli_num_rows($query_works) : 0;
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Saya - Arsip Sekolah</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* === STYLE GLOBAL === */
        :root { 
            --bg-cream: #f4f1ea; --brown-dark: #2c1b0e; --brown-light: #5d3a20; 
            --gold-accent: #c5a065; --white-paper: #ffffff; --text-main: #333333; 
            --shadow: 0 4px 15px rgba(0,0,0,0.08); 
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Poppins', sans-serif; background-color: var(--bg-cream); color: var(--text-main); line-height: 1.6; }
        a { text-decoration: none; color: inherit; transition: 0.3s; }
        ul { list-style: none; }

        /* === NAVBAR MEGA MENU === */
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

        .avatar-circle { width: 35px; height: 35px; background: var(--gold-accent); border-radius: 50%; display: flex; justify-content: center; align-items: center; color: var(--brown-dark); }

        /* === PROFIL LAYOUT SESUAI SCREENSHOT === */
        .profile-container { display: flex; flex-wrap: wrap; gap: 30px; max-width: 1000px; margin: 40px auto; padding: 0 20px; align-items: flex-start; }
        
        /* SIDEBAR KIRI (FOTO PROFIL) */
        .profile-sidebar { width: 300px; background: var(--white-paper); padding: 40px 20px; border-radius: 8px; box-shadow: var(--shadow); border-top: 5px solid var(--brown-dark); text-align: center; flex-shrink: 0; }
        .avatar-large { width: 100px; height: 100px; background: var(--gold-accent); border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.5rem; color: var(--brown-dark); margin: 0 auto 15px; border: 4px solid #f4f1ea; box-shadow: 0 4px 10px rgba(0,0,0,0.1); font-weight: 600; }
        .profile-name { font-size: 1.2rem; font-weight: 700; color: var(--brown-dark); margin-bottom: 2px; }
        .profile-username { color: #888; font-size: 0.9rem; margin-bottom: 15px; }
        
        .role-badge { display: inline-block; background: var(--brown-dark); color: white; padding: 6px 20px; border-radius: 20px; font-size: 0.8rem; font-weight: 500; margin-bottom: 25px; }
        .role-badge.admin-badge { background: var(--gold-accent); color: var(--brown-dark); font-weight: 700; }
        
        .join-date { border-top: 1px solid #eee; padding-top: 20px; font-size: 0.85rem; color: #888; line-height: 1.5; }
        .join-date span { font-weight: 600; color: #666; display: block; }

        /* KONTEN KANAN (FORM EDIT & LIST KARYA) */
        .profile-main { flex: 1; min-width: 300px; display: flex; flex-direction: column; gap: 30px; }
        .profile-card { background: var(--white-paper); padding: 35px; border-radius: 8px; box-shadow: var(--shadow); border-top: 5px solid var(--gold-accent); }
        .profile-card h3 { color: var(--brown-dark); font-size: 1.3rem; font-weight: 700; margin-bottom: 20px; border-bottom: 1px solid #eee; padding-bottom: 15px; }
        
        /* FORM EDIT PROFIL */
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 600; color: var(--brown-dark); margin-bottom: 8px; font-size: 0.9rem; }
        .form-control { width: 100%; padding: 12px 15px; border: 1px solid #ddd; border-radius: 5px; font-family: 'Poppins'; font-size: 0.95rem; outline: none; transition: 0.3s; background: #fafafa; }
        .form-control:focus { border-color: var(--gold-accent); background: white; }
        .btn-submit { width: 100%; background: var(--brown-dark); color: white; padding: 15px; border: none; border-radius: 25px; font-weight: 600; font-family: 'Poppins'; cursor: pointer; transition: 0.3s; margin-top: 10px; font-size: 1rem; }
        .btn-submit:hover { background: var(--brown-light); }

        /* LIST KARYA */
        .work-list { display: flex; flex-direction: column; }
        .work-item { display: flex; justify-content: space-between; align-items: center; padding: 15px 0; border-bottom: 1px solid #eee; }
        .work-item:last-child { border-bottom: none; }
        .work-info { display: flex; flex-direction: column; gap: 3px; }
        .work-title { font-weight: 700; color: var(--brown-dark); font-size: 1.05rem; text-decoration: none; }
        .work-title:hover { color: var(--gold-accent); }
        .work-cat { font-size: 0.85rem; color: #888; text-transform: capitalize; }
        .btn-lihat { padding: 6px 20px; border: 1px solid #ddd; background: white; border-radius: 5px; color: #555; font-size: 0.85rem; cursor: pointer; transition: 0.2s; text-decoration: none; }
        .btn-lihat:hover { background: var(--brown-light); color: white; border-color: var(--brown-light); }

        @media (max-width: 768px) { .profile-container { flex-direction: column; } .profile-sidebar { width: 100%; } }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-brand">
            <a href="index.php" class="logo">Lembar Cerita.</a>
        </div>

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
                            <a href="index.php?category=Poster">Poster</a>
                            <a href="index.php?category=Fotografi">Fotografi</a>
                        </div>
                        <div class="column">
                            <h3>Design</h3>
                            <a href="index.php?category=Design Grafis">Design Grafis</a>
                        </div>
                    </div>
                </div>
            </li>
            
            <li class="dropdown-item">
                <a href="search_works.php">Explore</a>
            </li>

            <li class="dropdown-item">
                <a href="#">Object <i class="fas fa-caret-down"></i></a>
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
                    <a href="profil.php">Profil Saya</a>
                    <a href="upload.php">Upload Karya</a>
                    
                    <?php if($user_role == 'admin'): ?>
                        <div style="border-top: 1px solid #eee; margin: 5px 0;"></div>
                        <a href="admin_dashboard.php" style="color: var(--gold-accent); font-weight: bold;">
                            <i class="fas fa-crown"></i> Admin Panel
                        </a>
                        <div style="border-top: 1px solid #eee; margin: 5px 0;"></div>
                    <?php endif; ?>
                    <a href="logout.php" style="color:red;">Keluar</a>
                </div>
            </li>
        </ul>
    </nav>

    <div class="profile-container">
        
        <div class="profile-sidebar">
            <div class="avatar-large"><?= htmlspecialchars($inisial) ?></div>
            <div class="profile-name"><?= htmlspecialchars($full_name) ?></div>
            <div class="profile-username">@<?= htmlspecialchars($nama_user) ?></div>
            
            <?php if($user_role == 'admin'): ?>
                <div class="role-badge admin-badge"><i class="fas fa-crown"></i> Admin</div>
            <?php else: ?>
                <div class="role-badge">Member</div>
            <?php endif; ?>

            <div class="join-date">
                Bergabung sejak:<br>
                <span><?= htmlspecialchars($join_date) ?></span>
            </div>
        </div>

        <div class="profile-main">
            
            <div class="profile-card">
                <h3>Edit Profil</h3>
                <form action="update_profil.php" method="POST">
                    <div class="form-group">
                        <label>Username</label>
                        <input type="text" name="username" class="form-control" value="<?= htmlspecialchars($nama_user) ?>" readonly style="background: #eee; cursor: not-allowed;">
                    </div>
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="full_name" class="form-control" value="<?= htmlspecialchars($full_name) ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" class="form-control" value="<?= htmlspecialchars($email) ?>" required>
                    </div>
                    <button type="submit" class="btn-submit">SIMPAN PERUBAHAN</button>
                </form>
            </div>

            <div class="profile-card">
                <h3>Karya Saya (<?= $total_works ?>)</h3>
                <div class="work-list">
                    <?php if($total_works > 0): ?>
                        <?php while($work = mysqli_fetch_assoc($query_works)): ?>
                            <div class="work-item">
                                <div class="work-info">
                                    <a href="baca.php?id=<?= $work['id'] ?>" class="work-title"><?= htmlspecialchars($work['title']) ?></a>
                                    <span class="work-cat"><?= htmlspecialchars($work['category']) ?></span>
                                </div>
                                <a href="baca.php?id=<?= $work['id'] ?>" class="btn-lihat">Lihat</a>
                            </div>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <div class="work-item">
                            <div class="work-info">
                                <a href="#" class="work-title">Senja di Pelabuhan</a>
                                <span class="work-cat">cerpen</span>
                            </div>
                            <a href="#" class="btn-lihat">Lihat</a>
                        </div>
                        <div class="work-item">
                            <div class="work-info">
                                <a href="#" class="work-title">Hujan yang Menyapa</a>
                                <span class="work-cat">puisi</span>
                            </div>
                            <a href="#" class="btn-lihat">Lihat</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>

</body>
</html>