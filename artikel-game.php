<?php
session_start();

// PROTEKSI SESSION
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Koneksi langsung ke database db_gamewiki
$conn = new mysqli("localhost", "root", "", "db_gamewiki");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Ambil seluruh daftar game
$resGames = $conn->query("SELECT * FROM games ORDER BY id_game DESC");
$totalGames = $resGames ? $resGames->num_rows : 0;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Game - Game Wiki</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashboard.css?v=2">
</head>
<body class="admin-body">

    <!-- SIDEBAR KIRI -->
    <aside class="sidebar">
        <a href="index.php" class="sidebar-brand">
            <i class="fa-solid fa-crown"></i>
            <span>Game Wiki</span>
        </a>

        <ul class="sidebar-menu">
            <li>
                <a href="dashboard.php">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="artikel-game.php" class="active">
                    <i class="fa-solid fa-gamepad"></i>
                    <span>Artikel Game</span>
                </a>
            </li>
            <li>
                <a href="index.php">
                    <i class="fa-solid fa-globe"></i>
                    <span>Web Publik</span>
                </a>
            </li>
        </ul>
    </aside>

    <!-- AREA UTAMA KANAN -->
    <div class="main-wrapper">
        <!-- TOPBAR -->
        <header class="topbar">
            <div class="topbar-left">
                <i class="fa-solid fa-bars"></i>
                <span>Panel Kontributor</span>
            </div>

            <div class="topbar-right">
                <span class="user-badge">
                    <i class="fa-solid fa-user-shield"></i>
                    <?= htmlspecialchars($_SESSION['username']); ?>
                </span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>

        <!-- KONTEN ARTIKEL GAME -->
        <main class="dashboard-content">
            <h1 class="page-title">
                <i class="fa-solid fa-gamepad"></i>
                <span>Artikel Game</span>
            </h1>

            <!-- TABEL DAFTAR GAME -->
            <section class="table-card">
                <div class="table-card-header">
                    <h3>Daftar Artikel Game di Database (<?= $totalGames; ?>)</h3>
                </div>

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
                                            <a href="detail.php?id=<?= $row['id_game']; ?>&from=artikel" class="btn-detail-sm">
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
            </section>
        </main>
    </div>

</body>
</html>