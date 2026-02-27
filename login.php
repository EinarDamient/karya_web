<?php
session_start();
include "koneksi.php";

// --- CEK SESI: Kalau udah login, lempar ke tempat yang bener ---
if (isset($_SESSION['status']) && $_SESSION['status'] == "login") {
    if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin') {
        header("location:admin_dashboard.php");
    } else {
        header("location:index.php");
    }
    exit;
}

$pesan_error = "";
$pesan_sukses = "";

// ==========================================
// 1. LOGIKA REGISTRASI MEMBER BARU (NEW!)
// ==========================================
if (isset($_POST['register_member'])) {
    $nama     = mysqli_real_escape_string($conn, $_POST['reg_nama']);
    $username = mysqli_real_escape_string($conn, $_POST['reg_username']);
    $email    = mysqli_real_escape_string($conn, $_POST['reg_email']);
    $password = mysqli_real_escape_string($conn, $_POST['reg_password']); // Note: Masih plain-text menyesuaikan sistem lu

    // Cek dulu, jangan sampe username atau email udah dipake orang lain
    $cek_duplikat = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username' OR email = '$email'");
    
    if (mysqli_num_rows($cek_duplikat) > 0) {
        $pesan_error = "Gagal mendaftar! Username atau Email sudah terdaftar.";
    } else {
        // Masukin data user baru ke database (role otomatis jadi 'user')
        $query_insert = "INSERT INTO users (nama_lengkap, username, email, password, role) 
                         VALUES ('$nama', '$username', '$email', '$password', 'user')";
        
        if (mysqli_query($conn, $query_insert)) {
            // Ambil ID user yang baru aja daftar buat dicatet di log
            $new_user_id = mysqli_insert_id($conn);
            
            // Diam-diam lapor ke Admin lewat tabel activity_logs!
            @mysqli_query($conn, "INSERT INTO activity_logs (user_id, aksi, detail) VALUES ('$new_user_id', 'Register', 'Mendaftar sebagai anggota baru di Lembar Cerita.')");

            $pesan_sukses = "Pendaftaran berhasil! Silakan masuk sebagai Member.";
        } else {
            $pesan_error = "Terjadi kesalahan sistem saat mendaftar.";
        }
    }
}

// ==========================================
// 2. LOGIKA LOGIN ADMIN
// ==========================================
if (isset($_POST['login_admin'])) {
    $email    = mysqli_real_escape_string($conn, $_POST['admin_email']); 
    $password = mysqli_real_escape_string($conn, $_POST['admin_password']);

    $query = "SELECT * FROM users WHERE email = '$email' AND password = '$password' AND role = 'admin'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $_SESSION['status']   = "login";
        $_SESSION['user_id']  = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['email']    = $data['email'];
        $_SESSION['role']     = $data['role'];
        header("location:admin_dashboard.php");
        exit;
    } else {
        $pesan_error = "Akses Ditolak! Kredensial Admin tidak valid.";
    }
}

// ==========================================
// 3. LOGIKA LOGIN MEMBER
// ==========================================
if (isset($_POST['login_member'])) {
    $username = mysqli_real_escape_string($conn, $_POST['member_username']); 
    $email    = mysqli_real_escape_string($conn, $_POST['member_email']); 
    $password = mysqli_real_escape_string($conn, $_POST['member_password']);

    $query = "SELECT * FROM users WHERE username = '$username' AND email = '$email' AND password = '$password' AND role = 'user'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $data = mysqli_fetch_assoc($result);
        $_SESSION['status']   = "login";
        $_SESSION['user_id']  = $data['id'];
        $_SESSION['username'] = $data['username'];
        $_SESSION['email']    = $data['email'];
        $_SESSION['role']     = $data['role'];
        
        // Catat aktivitas login member
        @mysqli_query($conn, "INSERT INTO activity_logs (user_id, aksi, detail) VALUES ('".$data['id']."', 'Login', 'Memasuki gerbang arsip.')");

        header("location:index.php");
        exit;
    } else {
        $pesan_error = "Username, Email, atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tempat Cerita - Lembar Cerita</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { height: 100vh; overflow: hidden; }
        .main-container { display: flex; width: 100%; height: 100%; }

        /* PANEL KIRI (Visual) */
        .left-panel {
            flex: 1; background-color: #2b1e16; color: white; display: flex; flex-direction: column;
            justify-content: center; align-items: center; position: relative; overflow: hidden; z-index: 1;
        }
        .left-panel::before {
            content: ""; position: absolute; top: -10px; left: -10px; right: -10px; bottom: -10px;
            background: linear-gradient(rgba(0,0,0,0.6), rgba(0,0,0,0.6)), url('https://images.unsplash.com/photo-1481627834876-b7833e8f5570?auto=format&fit=crop&q=80');
            background-size: cover; background-position: center; filter: blur(5px); z-index: -1;
        }
        
        @keyframes floating { 0% { transform: translateY(0px); } 50% { transform: translateY(-15px); } 100% { transform: translateY(0px); } }
        .book-visual { width: 220px; height: 160px; margin-bottom: 30px; position: relative; transform: perspective(1000px) rotateY(-10deg); transition: transform 0.5s; }
        .book-visual:hover { transform: perspective(1000px) rotateY(0deg); }
        .css-book { width: 100%; height: 100%; display: flex; box-shadow: 0 20px 30px rgba(0,0,0,0.5); animation: floating 4s ease-in-out infinite; }
        .page { flex: 1; background-color: #fff; height: 100%; position: relative; }
        .left-page { border-radius: 4px 0 0 4px; background-image: linear-gradient(to right, transparent 94%, rgba(0,0,0,0.15) 100%), repeating-linear-gradient(transparent, transparent 14px, #e0e0e0 15px); background-size: 100% 100%, 100% 100%; }
        .right-page { border-radius: 0 4px 4px 0; background-image: linear-gradient(to left, transparent 94%, rgba(0,0,0,0.15) 100%), repeating-linear-gradient(transparent, transparent 14px, #e0e0e0 15px); background-size: 100% 100%, 100% 100%; }

        .brand-box { text-align: center; z-index: 2; margin-top: 20px; }
        .brand-box h1 { font-weight: 700; font-size: 3.5rem; margin-bottom: 5px; color: #ffffff; text-shadow: 2px 2px 4px rgba(0,0,0,0.5); min-height: 80px; display: flex; justify-content: center; align-items: center; }
        .cursor { display: inline-block; width: 4px; height: 50px; background-color: #fff; margin-left: 5px; animation: blink 0.7s infinite; }
        @keyframes blink { 0% { opacity: 1; } 50% { opacity: 0; } 100% { opacity: 1; } }
        .tagline { font-weight: 400; font-size: 1rem; opacity: 0.9; letter-spacing: 1px; }

        /* PANEL KANAN (Form) */
        .right-panel { flex: 1; background-color: #fffef7; display: flex; flex-direction: column; justify-content: center; align-items: center; position: relative; padding: 40px; background-image: repeating-linear-gradient(#fffef7 0px, #fffef7 54px, #e0e0e0 55px); }
        .corner { position: absolute; width: 60px; height: 60px; border: 4px solid #2b1e16; pointer-events: none; }
        .top-left { top: 40px; left: 40px; border-right: none; border-bottom: none; }
        .top-right { top: 40px; right: 40px; border-left: none; border-bottom: none; }
        .bottom-left { bottom: 40px; left: 40px; border-right: none; border-top: none; }
        .bottom-right { bottom: 40px; right: 40px; border-left: none; border-top: none; }

        .auth-box { width: 100%; max-width: 450px; display: none; }
        .auth-box.active { display: block; animation: fadeIn 0.4s ease-in-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .form-header { margin-bottom: 25px; text-align: center; }
        .form-header h2 { font-size: 2.2rem; color: #2b1e16; font-weight: 700; }
        .form-header p { color: #666; font-size: 0.95rem; font-weight: 500; }

        /* TABS */
        .role-tabs { display: flex; width: 100%; margin-bottom: 30px; background: #e0e0e0; border-radius: 8px; padding: 5px; }
        .role-btn { flex: 1; padding: 10px; border: none; background: transparent; font-weight: 700; color: #666; cursor: pointer; border-radius: 5px; transition: 0.3s; }
        .role-btn.active { background: #2b1e16; color: white; }

        .input-group { position: relative; margin-bottom: 25px; }
        .input-group input { width: 100%; padding: 10px 0; border: none; border-bottom: 3px solid #2b1e16; outline: none; font-size: 1.1rem; background: transparent; font-weight: 600; color: #2b1e16; }
        .input-group label { position: absolute; left: 0; top: -20px; color: #888; font-size: 0.9rem; pointer-events: none; font-weight: 500; }

        .btn-primary { width: 100%; padding: 15px; background: #2b1e16; color: white; border: none; font-weight: 700; cursor: pointer; margin-top: 10px; text-transform: uppercase; letter-spacing: 1px; border-radius: 4px; transition: 0.2s; }
        .btn-primary:hover { background: #1a120d; transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,0.2); }
        
        .alert-error { background: #ffebee; color: #d32f2f; padding: 12px; margin-bottom: 20px; border-left: 5px solid #d32f2f; font-size: 0.9rem; font-weight: 700; text-align: center; border-radius: 4px; }
        .alert-sukses { background: #e8f5e9; color: #2e7d32; padding: 12px; margin-bottom: 20px; border-left: 5px solid #2e7d32; font-size: 0.9rem; font-weight: 700; text-align: center; border-radius: 4px; }
        
        .switch-text { text-align: center; margin-top: 20px; font-size: 0.9rem; color: #666; font-weight: 600; }
        .switch-text a { color: #d68910; text-decoration: none; font-weight: 800; cursor: pointer; transition: 0.2s;}
        .switch-text a:hover { color: #2b1e16; text-decoration: underline; }
        
        @media (max-width: 768px) { .left-panel { display: none; } .right-panel { padding: 20px; } .corner { display: none; } }
    </style>
</head>
<body>

    <div class="main-container">
        <div class="left-panel">
            <div class="book-visual"><div class="css-book"><div class="page left-page"></div><div class="page right-page"></div></div></div>
            <div class="brand-box"><h1><span class="typing-text"></span><span class="cursor"></span></h1><p class="tagline">"Abadikan imajinasi dalam lembaran sejarah."</p></div>
        </div>

        <div class="right-panel">
            <div class="corner top-left"></div><div class="corner top-right"></div>
            <div class="corner bottom-left"></div><div class="corner bottom-right"></div>

            <div style="width: 100%; max-width: 450px;">
                
                <?php if($pesan_error != ""): ?> <div class="alert-error"><i class="fas fa-exclamation-circle"></i> <?= $pesan_error ?></div> <?php endif; ?>
                <?php if($pesan_sukses != ""): ?> <div class="alert-sukses"><i class="fas fa-check-circle"></i> <?= $pesan_sukses ?></div> <?php endif; ?>
                
                <div class="role-tabs" id="tab-container" style="<?= isset($_POST['register_member']) && $pesan_error != '' ? 'display:none;' : 'display:flex;' ?>">
                    <button class="role-btn active" onclick="switchTab('member')">Member</button>
                    <button class="role-btn" onclick="switchTab('admin')">Admin</button>
                </div>

                <div id="form-member" class="auth-box <?= (!isset($_POST['register_member']) || $pesan_sukses != '') ? 'active' : '' ?>">
                    <div class="form-header">
                        <h2>Masuk Ruang Baca</h2>
                        <p>Silakan isi detail lengkap Anda untuk mengakses karya.</p>
                    </div>
                    <form method="POST">
                        <div class="input-group"><input type="text" name="member_username" required autocomplete="off"><label>Username</label></div>
                        <div class="input-group"><input type="email" name="member_email" required autocomplete="off"><label>Email Address</label></div>
                        <div class="input-group"><input type="password" name="member_password" required><label>Kata Sandi</label></div>
                        <button type="submit" name="login_member" class="btn-primary">MASUK SEBAGAI MEMBER</button>
                    </form>
                    <p class="switch-text">Penulis/Pembaca baru? <a onclick="showRegister()">Daftar di sini</a></p>
                </div>

                <div id="form-admin" class="auth-box">
                    <div class="form-header">
                        <h2>Akses Pengawas</h2>
                        <p>Akses khusus pemantauan sistem dan pengguna.</p>
                    </div>
                    <form method="POST">
                        <div class="input-group"><input type="email" name="admin_email" required autocomplete="off"><label>Admin Email</label></div>
                        <div class="input-group"><input type="password" name="admin_password" required><label>Kode Sandi Admin</label></div>
                        <button type="submit" name="login_admin" class="btn-primary" style="background-color: #8c2020;">MASUK RUANG KENDALI</button>
                    </form>
                </div>

                <div id="form-register" class="auth-box <?= (isset($_POST['register_member']) && $pesan_error != '') ? 'active' : '' ?>">
                    <div class="form-header">
                        <h2>Daftar Anggota</h2>
                        <p>Mulai simpan dan bagikan karya terbaikmu hari ini.</p>
                    </div>
                    <form method="POST">
                        <div class="input-group"><input type="text" name="reg_nama" required autocomplete="off"><label>Nama Lengkap</label></div>
                        <div class="input-group"><input type="text" name="reg_username" required autocomplete="off"><label>Username Pilihan</label></div>
                        <div class="input-group"><input type="email" name="reg_email" required autocomplete="off"><label>Email Address</label></div>
                        <div class="input-group"><input type="password" name="reg_password" required><label>Buat Kata Sandi</label></div>
                        <button type="submit" name="register_member" class="btn-primary">DAFTAR SEKARANG</button>
                    </form>
                    <p class="switch-text">Sudah punya tiket masuk? <a onclick="switchTab('member')">Kembali Login</a></p>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Logika Pindah-Pindah Form
        function switchTab(role) {
            document.getElementById('tab-container').style.display = 'flex';
            document.getElementById('form-member').classList.remove('active');
            document.getElementById('form-admin').classList.remove('active');
            document.getElementById('form-register').classList.remove('active');
            
            let btns = document.querySelectorAll('.role-btn');
            btns.forEach(btn => btn.classList.remove('active'));

            if(role === 'member') {
                document.getElementById('form-member').classList.add('active');
                btns[0].classList.add('active');
            } else if(role === 'admin') {
                document.getElementById('form-admin').classList.add('active');
                btns[1].classList.add('active');
            }
        }

        function showRegister() {
            document.getElementById('tab-container').style.display = 'none';
            document.getElementById('form-member').classList.remove('active');
            document.getElementById('form-admin').classList.remove('active');
            document.getElementById('form-register').classList.add('active');
        }

        // Efek Mesin Tik (Typing Effect)
        const textToType = "Lembar Cerita.";
        const typeElement = document.querySelector(".typing-text");
        let charIndex = 0; let isDeleting = false;
        function typeEffect() {
            const currentText = textToType.substring(0, charIndex);
            typeElement.textContent = currentText;
            if (!isDeleting && charIndex < textToType.length) { charIndex++; setTimeout(typeEffect, 150); } 
            else if (isDeleting && charIndex > 0) { charIndex--; setTimeout(typeEffect, 100); } 
            else { isDeleting = !isDeleting; setTimeout(typeEffect, isDeleting ? 2000 : 500); }
        }
        document.addEventListener("DOMContentLoaded", typeEffect);
    </script>
</body>
</html>