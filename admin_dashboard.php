<?php
session_start();
include "koneksi.php";

// Cek keamanan ganda: Hanya Admin yang boleh masuk
if (!isset($_SESSION['status']) || $_SESSION['status'] != "login" || $_SESSION['role'] != 'admin') {
    header("location:login.php");
    exit;
}

$username_admin = $_SESSION['username'];

// 1. Ambil Total User
$query_total_user = mysqli_query($conn, "SELECT COUNT(id) as total FROM users WHERE role = 'user'");
$total_members = mysqli_fetch_assoc($query_total_user)['total'];

// 2. Ambil Data Member untuk Tabel
$query_members = mysqli_query($conn, "SELECT * FROM users WHERE role = 'user' ORDER BY id DESC LIMIT 5");

// 3. Ambil Log Aktivitas (Join dengan tabel users biar ketahuan siapa yang ngelakuin)
// Pake '@' buat nahan error kalau tabel belum dibikin
$query_logs = @mysqli_query($conn, "SELECT activity_logs.*, users.username FROM activity_logs JOIN users ON activity_logs.user_id = users.id ORDER BY activity_logs.waktu DESC LIMIT 20");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pusat Komando Admin - Lembar Cerita</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Poppins', sans-serif; }
        body { display: flex; background-color: #f4f1ea; color: #333; }
        
        /* SIDEBAR PANEL */
        .sidebar {
            width: 260px; height: 100vh; background-color: #1c130d; color: white;
            display: flex; flex-direction: column; padding: 30px 0; position: fixed;
            box-shadow: 4px 0 15px rgba(0,0,0,0.3); z-index: 10;
        }
        .sidebar h2 { text-align: center; margin-bottom: 5px; font-weight: 800; font-size: 1.5rem; color: #fff; letter-spacing: 1px;}
        .sidebar p.role-badge { text-align: center; color: #d68910; font-size: 0.75rem; font-weight: 700; margin-bottom: 40px; letter-spacing: 3px; }
        
        .sidebar a {
            color: #888; text-decoration: none; padding: 15px 30px; display: flex;
            align-items: center; gap: 15px; transition: 0.3s; font-weight: 600; font-size: 0.9rem;
        }
        .sidebar a:hover, .sidebar a.active { background-color: #2b1e16; color: white; border-left: 5px solid #d68910; }
        .logout-btn { margin-top: auto; color: #e74c3c !important; }
        .logout-btn:hover { background-color: rgba(231, 76, 60, 0.1) !important; border-left: 5px solid #e74c3c; }

        /* KONTEN UTAMA */
        .main-content { margin-left: 260px; padding: 40px; width: calc(100% - 260px); min-height: 100vh; }
        
        .header-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .header-top h1 { color: #1c130d; font-size: 2rem; font-weight: 800; }
        .admin-profile { display: flex; align-items: center; gap: 10px; font-weight: 700; color: #1c130d; background: white; padding: 8px 20px; border-radius: 30px; box-shadow: 0 4px 10px rgba(0,0,0,0.05); border: 1px solid #e0dcd3; }
        .admin-profile i { font-size: 1.5rem; color: #d68910; }

        /* GRID LAYOUT UTAMA */
        .dashboard-grid { display: grid; grid-template-columns: 2fr 1fr; gap: 30px; }

        /* KOTAK STATISTIK */
        .stats-container { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border-left: 5px solid #1c130d; display: flex; align-items: center; gap: 20px; }
        .stat-card .icon { width: 50px; height: 50px; border-radius: 10px; background: #f4f1ea; display: flex; justify-content: center; align-items: center; font-size: 1.5rem; color: #1c130d; }
        .stat-card h4 { color: #888; font-size: 0.8rem; font-weight: 600; text-transform: uppercase; margin-bottom: 5px; }
        .stat-card h2 { color: #1c130d; font-size: 2rem; font-weight: 800; line-height: 1; }

        /* TABEL & PANEL UMUM */
        .panel { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.03); border: 1px solid #e0dcd3; }
        .panel h3 { margin-bottom: 20px; color: #1c130d; font-size: 1.2rem; font-weight: 700; display: flex; align-items: center; gap: 10px; padding-bottom: 15px; border-bottom: 2px dashed #f4f1ea; }
        
        /* LOG AKTIVITAS (PANEL KANAN) */
        .activity-feed { max-height: 500px; overflow-y: auto; padding-right: 10px; }
        /* Kustom scrollbar biar estetik */
        .activity-feed::-webkit-scrollbar { width: 6px; }
        .activity-feed::-webkit-scrollbar-thumb { background-color: #dcd7cb; border-radius: 10px; }
        
        .log-item { display: flex; gap: 15px; margin-bottom: 20px; position: relative; }
        .log-item::before { content: ''; position: absolute; left: 15px; top: 35px; bottom: -20px; width: 2px; background: #f4f1ea; z-index: 1; }
        .log-item:last-child::before { display: none; }
        
        .log-icon { width: 32px; height: 32px; border-radius: 50%; background: #1c130d; color: white; display: flex; justify-content: center; align-items: center; font-size: 0.8rem; z-index: 2; position: relative; flex-shrink: 0; }
        .log-content { background: #fdfdfc; padding: 12px 15px; border-radius: 8px; border: 1px solid #f4f1ea; width: 100%; }
        .log-content .time { font-size: 0.7rem; color: #a09d96; font-weight: 600; display: block; margin-bottom: 3px; }
        .log-content .text { font-size: 0.85rem; color: #444; line-height: 1.4; }
        .log-content .text strong { color: #d68910; }

        /* TABEL MEMBER */
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 15px; text-align: left; border-bottom: 1px solid #f4f1ea; font-size: 0.9rem; }
        th { color: #888; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 1px; }
        
        .user-info strong { color: #1c130d; display: block; font-size: 1rem;}
        .user-info small { color: #888; }
        .btn-action { padding: 6px 10px; border: none; border-radius: 4px; cursor: pointer; font-size: 0.8rem; font-weight: 600; transition: 0.2s; background: #f4f1ea; color: #1c130d; text-decoration: none; }
        .btn-action:hover { background: #e0dcd3; }
        .btn-danger { background: #ffebee; color: #c62828; }
        .btn-danger:hover { background: #ffcdd2; }
    </style>
</head>
<body>

    <div class="sidebar">
        <h2>Lembar Cerita.</h2>
        <p class="role-badge">GOD MODE ENABLED</p>
        
        <a href="#" class="active"><i class="fas fa-radar"></i> Pusat Pantauan</a>
        <a href="#"><i class="fas fa-users"></i> Database Member</a>
        <a href="#"><i class="fas fa-book-open"></i> Inspeksi Karya</a>
        <a href="#"><i class="fas fa-exclamation-triangle"></i> Laporan Pelanggaran</a>
        
        <a href="logout.php" class="logout-btn"><i class="fas fa-power-off"></i> Akhiri Sesi</a>
    </div>

    <div class="main-content">
        <div class="header-top">
            <div>
                <h1>Pusat Pantauan Sistem</h1>
                <p style="color: #888; font-weight: 500; font-size: 0.9rem;">Awasi setiap pergerakan dan aktivitas di dalam arsip.</p>
            </div>
            <div class="admin-profile">
                <i class="fas fa-eye"></i>
                <span>Pengawas: <?php echo htmlspecialchars($username_admin); ?></span>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="left-column">
                <div class="stats-container">
                    <div class="stat-card">
                        <div class="icon"><i class="fas fa-users"></i></div>
                        <div><h4>Total Member</h4><h2><?php echo $total_members; ?></h2></div>
                    </div>
                    <div class="stat-card">
                        <div class="icon" style="background: #e8f8f5; color: #27ae60;"><i class="fas fa-book"></i></div>
                        <div><h4>Total Karya</h4><h2>0</h2></div>
                    </div>
                </div>

                <div class="panel">
                    <h3><i class="fas fa-user-shield"></i> Pengguna Baru Mendaftar</h3>
                    <table>
                        <thead>
                            <tr>
                                <th>Identitas Pengguna</th>
                                <th>Waktu Gabung</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            if(mysqli_num_rows($query_members) > 0) {
                                while($row = mysqli_fetch_assoc($query_members)) {
                            ?>
                            <tr>
                                <td class="user-info">
                                    <strong><?php echo htmlspecialchars($row['nama_lengkap']); ?></strong>
                                    <small>@<?php echo htmlspecialchars($row['username']); ?></small>
                                </td>
                                <td style="color: #666; font-size: 0.85rem;"><i class="far fa-clock"></i> <?php echo date('d M Y, H:i', strtotime($row['created_at'])); ?></td>
                                <td>
                                    <button class="btn-action"><i class="fas fa-search"></i> Periksa</button>
                                    <button class="btn-action btn-danger"><i class="fas fa-ban"></i> Banned</button>
                                </td>
                            </tr>
                            <?php 
                                }
                            } else {
                                echo "<tr><td colspan='3' style='text-align:center; padding: 20px; color: #888;'>Data pengguna masih kosong.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="right-column">
                <div class="panel" style="height: 100%;">
                    <h3><i class="fas fa-satellite-dish"></i> Radar Aktivitas (Live)</h3>
                    
                    <div class="activity-feed">
                        <?php 
                        if ($query_logs && mysqli_num_rows($query_logs) > 0) {
                            while($log = mysqli_fetch_assoc($query_logs)) {
                                // Nentuin icon berdasarkan aksi
                                $icon = "fa-info";
                                $bg_color = "#1c130d";
                                if (strpos(strtolower($log['aksi']), 'login') !== false) { $icon = "fa-sign-in-alt"; $bg_color = "#2980b9"; }
                                elseif (strpos(strtolower($log['aksi']), 'upload') !== false) { $icon = "fa-upload"; $bg_color = "#27ae60"; }
                                elseif (strpos(strtolower($log['aksi']), 'baca') !== false) { $icon = "fa-book-reader"; $bg_color = "#8e44ad"; }
                                elseif (strpos(strtolower($log['aksi']), 'komentar') !== false) { $icon = "fa-comment-dots"; $bg_color = "#f39c12"; }
                        ?>
                        <div class="log-item">
                            <div class="log-icon" style="background-color: <?php echo $bg_color; ?>;"><i class="fas <?php echo $icon; ?>"></i></div>
                            <div class="log-content">
                                <span class="time"><?php echo date('d M Y - H:i', strtotime($log['waktu'])); ?></span>
                                <div class="text"><strong>@<?php echo htmlspecialchars($log['username']); ?></strong> <?php echo htmlspecialchars($log['detail']); ?></div>
                            </div>
                        </div>
                        <?php
                            }
                        } else {
                            // Kalau tabel logs masih kosong, tampilin log bohongan (dummy) biar lu bisa liat desainnya
                            echo '
                            <div class="log-item"><div class="log-icon" style="background:#27ae60;"><i class="fas fa-upload"></i></div>
                                <div class="log-content"><span class="time">Baru saja</span><div class="text"><strong>@BudiGamer</strong> mengunggah karya baru bertitle "Petualangan Naga Hitam".</div></div>
                            </div>
                            <div class="log-item"><div class="log-icon" style="background:#f39c12;"><i class="fas fa-comment-dots"></i></div>
                                <div class="log-content"><span class="time">5 menit yang lalu</span><div class="text"><strong>@SitiPintar</strong> memberikan komentar pada karya "Cinta di SMA".</div></div>
                            </div>
                            <div class="log-item"><div class="log-icon" style="background:#8e44ad;"><i class="fas fa-book-reader"></i></div>
                                <div class="log-content"><span class="time">12 menit yang lalu</span><div class="text"><strong>@Rangga99</strong> mulai membaca Bab 3 "Misteri Hutan Pinus".</div></div>
                            </div>
                            <div class="log-item"><div class="log-icon" style="background:#2980b9;"><i class="fas fa-sign-in-alt"></i></div>
                                <div class="log-content"><span class="time">1 jam yang lalu</span><div class="text"><strong>@BudiGamer</strong> berhasil login ke dalam sistem.</div></div>
                            </div>
                            <p style="text-align:center; font-size:0.8rem; color:#aaa; margin-top:20px;">*Di atas adalah simulasi tampilan. Mulai pantau user nyata setelah mereka beraktivitas!</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>