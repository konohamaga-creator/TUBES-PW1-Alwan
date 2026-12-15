<?php
session_start();

// PROTEKSI SESSION (Syarat utama halaman dashboard tertutup)
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Koneksi langsung ke database db_gamewiki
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
    <link rel="stylesheet" href="css/dashboard.css">
</head>
<body>

    <header class="site-header">
        <div class="global-header">
            <a href="index.php" class="logo logo-link">
                <i class="fa-solid fa-crown logo-icon"></i>
                <span class="logo-text">Game Wiki</span>
            </a>

            <div class="user-actions">
                <a href="index.php" class="btn-link"><i class="fa-solid fa-house"></i> Beranda</a>
                <span class="user-badge"><i class="fa-solid fa-user-shield"></i> <?= htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="btn-primary btn-logout">Logout</a>
            </div>
        </div>
    </header>

    <main class="container">
        <div class="card">
            <div class="dash-header">
                <div>
                    <h2>Dashboard Kontributor Game Wiki</h2>
                    <p class="dash-subtitle">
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

            <h3 class="dash-section-title">Daftar Artikel Game di Database</h3>
            <div class="table-responsive">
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
                                        <a href="detail.php?id=<?= $row['id_game']; ?>&from=dashboard" class="btn-primary btn-detail-sm">
                                            <i class="fa-solid fa-eye"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" class="empty-table">Belum ada data game di database.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

</body>
</html>