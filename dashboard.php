<?php
session_start();

// PROTEKSI SESSION (Syarat utama halaman dashboard tertutup)
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Koneksi langsung ke database db_gamewiki (tanpa tergantung nama variabel di Koneksi.php)
$conn = new mysqli("localhost", "root", "", "db_gamewiki");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Hitung total game & total user terdaftar
$resGames = $conn->query("SELECT * FROM games ORDER BY id_game DESC");
$totalGames = $resGames ? $resGames->num_rows : 0;

$resUsers = $conn->query("SELECT COUNT(*) AS total FROM auth");
$totalUsers = $resUsers ? $resUsers->fetch_assoc()['total'] : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Game Wiki</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css?v=3">
    <style>
        .dash-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            flex-wrap: wrap;
            gap: 12px;
        }
        .dash-stats {
            display: flex;
            gap: 16px;
            margin-bottom: 24px;
            flex-wrap: wrap;
        }
        .stat-box {
            flex: 1;
            min-width: 200px;
            background-color: #121216;
            border: 1px solid #2e2e38;
            border-radius: 8px;
            padding: 18px 20px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .stat-box i {
            font-size: 2rem;
            color: #2b7fff;
        }
        .stat-box.gold i {
            color: #facc15;
        }
        .stat-box h4 {
            font-size: 1.5rem;
            color: #ffffff;
            margin-bottom: 2px;
        }
        .stat-box p {
            font-size: 0.85rem;
            color: #9ca3af;
        }
        .wiki-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
            font-size: 0.9rem;
        }
        .wiki-table th, .wiki-table td {
            padding: 12px 14px;
            text-align: left;
            border-bottom: 1px solid #26262c;
        }
        .wiki-table th {
            background-color: #121216;
            color: #facc15;
            font-weight: bold;
        }
        .wiki-table tr:hover {
            background-color: #1f1f24;
        }
        .thumb-mini {
            width: 65px;
            height: 40px;
            object-fit: cover;
            border-radius: 4px;
            border: 1px solid #3a3a45;
        }
        .btn-back-home {
            background-color: #26262e;
            color: #efeff1;
            padding: 8px 14px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: bold;
            border: 1px solid #353540;
            transition: background-color 0.2s;
        }
        .btn-back-home:hover {
            background-color: #32323c;
        }
    </style>
</head>
<body>

    <header class="site-header">
        <div class="global-header">
            <a href="index.php" class="logo" style="text-decoration: none;">
                <i class="fa-solid fa-crown logo-icon"></i>
                <span class="logo-text">Game Wiki</span>
            </a>

            <div class="user-actions">
                <a href="index.php" class="btn-link"><i class="fa-solid fa-house"></i> Beranda</a>
                <span style="color: #facc15;"><i class="fa-solid fa-user-shield"></i> <?= htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="btn-primary" style="background-color: #dc3545;">Logout</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="card">
            <div class="dash-header">
                <div>
                    <h2>Dashboard Kontributor Game Wiki</h2>
                    <p style="color: #9ca3af; font-size: 0.9rem; margin-top: 4px;">
                        Selamat datang kembali, <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>! Halaman ini diproteksi oleh PHP Session.
                    </p>
                </div>
                <a href="index.php" class="btn-back-home"><i class="fa-solid fa-arrow-left"></i> Lihat Web Publik</a>
            </div>

            <div class="dash-stats">
                <div class="stat-box">
                    <i class="fa-solid fa-gamepad"></i>
                    <div>
                        <h4><?= $totalGames; ?></h4>
                        <p>Total Artikel Game</p>
                    </div>
                </div>
                <div class="stat-box gold">
                    <i class="fa-solid fa-users"></i>
                    <div>
                        <h4><?= $totalUsers; ?></h4>
                        <p>Pengguna Terdaftar</p>
                    </div>
                </div>
                <div class="stat-box">
                    <i class="fa-solid fa-lock"></i>
                    <div>
                        <h4>Aktif</h4>
                        <p>Status Session Login</p>
                    </div>
                </div>
            </div>

            <h3 style="margin-bottom: 10px; font-size: 1.1rem;">Daftar Artikel Game di Database</h3>
            <div style="overflow-x: auto;">
                <table class="wiki-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Cover</th>
                            <th>Judul Game</th>
                            <th>Genre</th>
                            <th>Developer</th>
                            <th>Tahun</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if ($totalGames > 0): ?>
                            <?php $no = 1; while ($row = $resGames->fetch_assoc()): ?>
                                <tr>
                                    <td><?= $no++; ?></td>
                                    <td>
                                        <img src="img/<?= htmlspecialchars($row['gambar']); ?>" alt="Cover" class="thumb-mini">
                                    </td>
                                    <td><strong><?= htmlspecialchars($row['judul']); ?></strong></td>
                                    <td><?= htmlspecialchars($row['genre'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['developer'] ?? '-'); ?></td>
                                    <td><?= htmlspecialchars($row['tahun_rilis'] ?? '-'); ?></td>
                                    <td>
                                        <a href="detail.php?id=<?= $row['id_game']; ?>" class="btn-primary" style="padding: 5px 10px; font-size: 0.8rem;">
                                            <i class="fa-solid fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; color: #9ca3af;">Belum ada data game di database.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>