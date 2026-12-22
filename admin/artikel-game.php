<?php
session_start();

// PROTEKSI SESSION
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once('model/Game.php');
$game = new Game();

// Ambil seluruh daftar game & totalnya dari model OOP
$resGames = $game->getAllGames();
$totalGames = $game->countGames();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artikel Games - Game Wiki</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashboard.css?v=4">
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

        <!-- KONTEN ARTIKEL GAME -->
        <main class="dashboard-content">
            <h1 class="page-title">
                <i class="fa-solid fa-gamepad"></i>
                <span>Artikel Games</span>
            </h1>

            <!-- TOMBOL TAMBAH ARTIKEL GAME -->
            <a href="tambah-game.php" class="btn-tambah">
                <i class="fa-solid fa-circle-plus"></i> Tambah Artikel Games
            </a>

            <!-- NOTIFIKASI PESAN CRUD (sukses, edited, deleted, gagal) -->
            <?php if (isset($_GET['pesan'])): ?>
                <?php if ($_GET['pesan'] == 'gagal'): ?>
                    <div class="alert-danger-confirm">
                        <span><i class="fa-solid fa-circle-xmark"></i> Proses gagal dijalankan! Silakan coba lagi.</span>
                    </div>
                <?php else: ?>
                    <div class="alert-success">
                        <i class="fa-solid fa-circle-check"></i>
                        <span>
                            <?php
                            if ($_GET['pesan'] == 'sukses') echo "Artikel game berhasil ditambahkan!";
                            elseif ($_GET['pesan'] == 'edited') echo "Artikel game berhasil diperbarui!";
                            elseif ($_GET['pesan'] == 'deleted') echo "Artikel game berhasil dihapus!";
                            ?>
                        </span>
                    </div>
                <?php endif; ?>
            <?php endif; ?>

            <!-- KONFIRMASI SEBELUM MENGARAH KE hapus-game.php -->
            <?php if (isset($_GET['confirm_hapus'])): ?>
                <?php $idConfirm = (int)$_GET['confirm_hapus']; ?>
                <div class="alert-danger-confirm">
                    <span><i class="fa-solid fa-triangle-exclamation"></i> Yakin ingin menghapus artikel game ini secara permanen?</span>
                    <div class="confirm-buttons">
                        <a href="hapus-game.php?id=<?= $idConfirm; ?>" class="btn-confirm-yes">Ya, Hapus</a>
                        <a href="artikel-game.php" class="btn-confirm-no">Batal</a>
                    </div>
                </div>
            <?php endif; ?>

            <!-- TABEL DAFTAR GAME -->
            <section class="table-card">
                <div class="table-card-header">
                    <h3>Daftar Artikel Games di Database (<?= $totalGames; ?>)</h3>
                </div>

                <div class="table-responsive">
                    <table class="wiki-table">
                        <thead>
                            <tr>
                                <th>NO</th>
                                <th>COVER</th>
                                <th>JUDUL GAME</th>
                                <th>GENRE</th>
                                <th>DEVELOPER</th>
                                <th>TAHUN</th>
                                <th>AKSI</th>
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
                                            <div class="action-icons">
                                                <a href="detail.php?id=<?= $row['id_game']; ?>&from=artikel" class="icon-action icon-view" title="Lihat Detail">
                                                    <i class="fa-solid fa-eye"></i>
                                                </a>
                                                <a href="edit-game.php?id=<?= $row['id_game']; ?>" class="icon-action icon-edit" title="Edit Artikel">
                                                    <i class="fa-solid fa-pen-to-square"></i>
                                                </a>
                                                <a href="artikel-game.php?confirm_hapus=<?= $row['id_game']; ?>" class="icon-action icon-delete" title="Hapus Artikel">
                                                    <i class="fa-solid fa-trash-can"></i>
                                                </a>
                                            </div>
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