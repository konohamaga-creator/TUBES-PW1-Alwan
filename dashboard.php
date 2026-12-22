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

// Hitung total game, total genre unik, total user terdaftar, & total katalog games
$resGames = $conn->query("SELECT COUNT(*) AS total_game FROM games");
$totalGames = $resGames ? $resGames->fetch_assoc()['total_game'] : 0;

$resGenres = $conn->query("SELECT COUNT(DISTINCT genre) AS total_genre FROM games");
$totalGenres = $resGenres ? $resGenres->fetch_assoc()['total_genre'] : 0;

$resUsers = $conn->query("SELECT COUNT(*) AS total FROM auth");
$totalUsers = $resUsers ? $resUsers->fetch_assoc()['total'] : 0;

// Cek apakah tabel katalog_games sudah dibuat agar tidak error
$totalKatalog = 0;
$checkKatalog = $conn->query("SHOW TABLES LIKE 'katalog_games'");
if ($checkKatalog && $checkKatalog->num_rows > 0) {
    $resKatalog = $conn->query("SELECT COUNT(*) AS total_katalog FROM katalog_games");
    $totalKatalog = $resKatalog ? $resKatalog->fetch_assoc()['total_katalog'] : 0;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Game Wiki</title>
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
                <a href="dashboard.php" class="active">
                    <i class="fa-solid fa-gauge-high"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li>
                <a href="artikel-game.php">
                    <i class="fa-solid fa-gamepad"></i>
                    <span>Artikel Games</span>
                </a>
            </li>
            <li>
                <a href="katalog-games.php">
                    <i class="fa-solid fa-download"></i>
                    <span>Katalog Games</span>
                </a>
            </li>
            <li>
                <a href="kelola-genre.php">
                    <i class="fa-solid fa-layer-group"></i>
                    <span>Genre Games</span>
                </a>
            </li>
            <li>
                <a href="kelola-history.php">
                    <i class="fa-solid fa-clock-rotate-left"></i>
                    <span>History Games</span>
                </a>
            </li>
            <li>
                <a href="kelola-country.php">
                    <i class="fa-solid fa-flag"></i>
                    <span>Country Games</span>
                </a>
            </li>
            <li>
                <a href="kelola-dev.php">
                    <i class="fa-solid fa-user-gear"></i>
                    <span>Dev Game</span>
                </a>
            </li>
            <li>
                <a href="kelola-play.php">
                    <i class="fa-solid fa-users"></i>
                    <span>Play Together</span>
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

        <!-- KONTEN UTAMA DASHBOARD -->
        <main class="dashboard-content">
            <h1 class="page-title">
                <i class="fa-solid fa-gauge-high"></i>
                <span>Dashboard</span>
            </h1>

            <!-- ALERT SELAMAT DATANG -->
            <div class="welcome-alert">
                <i class="fa-solid fa-circle-info"></i>
                <span>Hi, Selamat Datang <strong><?= htmlspecialchars($_SESSION['username']); ?></strong>! Halaman ini diproteksi oleh PHP Session.</span>
            </div>

            <!-- 4 KARTU STATISTIK BERWARNA -->
            <div class="stats-grid">
                <div class="stat-card blue">
                    <div class="stat-info">
                        <span>Artikel Games</span>
                        <h3><?= $totalGames; ?></h3>
                    </div>
                    <i class="fa-solid fa-gamepad stat-icon"></i>
                </div>

                <div class="stat-card purple">
                    <div class="stat-info">
                        <span>Katalog Games</span>
                        <h3><?= $totalKatalog; ?></h3>
                    </div>
                    <i class="fa-solid fa-download stat-icon"></i>
                </div>

                <div class="stat-card gold">
                    <div class="stat-info">
                        <span>Genre Game</span>
                        <h3><?= $totalGenres; ?></h3>
                    </div>
                    <i class="fa-solid fa-layer-group stat-icon"></i>
                </div>

                <div class="stat-card green">
                    <div class="stat-info">
                        <span>Kontributor</span>
                        <h3><?= $totalUsers; ?></h3>
                    </div>
                    <i class="fa-solid fa-users stat-icon"></i>
                </div>
            </div>
        </main>
    </div>

</body>
</html>