<?php
session_start();

// PROTEKSI SESSION
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// Koneksi ke database db_gamewiki
$conn = new mysqli("localhost", "root", "", "db_gamewiki");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
$conn->set_charset("utf8mb4");

$pesan = "";
$editData = null;

// PROSES HAPUS
if (isset($_GET['hapus'])) {
    $idHapus = (int) $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM game_meta WHERE id_meta = ?");
    $stmt->bind_param("i", $idHapus);
    $stmt->execute();
    header("Location: kelola-play.php");
    exit;
}

// PROSES SIMPAN (TAMBAH / EDIT)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id_meta']) ? (int) $_POST['id_meta'] : 0;
    $judul = trim($_POST['judul']);
    $isMultiplayer = isset($_POST['is_multiplayer']) ? 1 : 0;
    $modes = trim($_POST['modes']);
    $players = trim($_POST['players']);
    $platform = trim($_POST['platform']);
    $deskripsiMabar = trim($_POST['deskripsi_mabar']);
    $tipMabar = trim($_POST['tip_mabar']);
    $gambar = trim($_POST['gambar_lama'] ?? '');

    // Upload cover jika ada file baru
    if (!empty($_FILES['gambar']['name'])) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($ext, $allowed)) {
            $namaFile = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['gambar']['name']);
            if (move_uploaded_file($_FILES['gambar']['tmp_name'], 'img/' . $namaFile)) {
                $gambar = $namaFile;
            }
        }
    }

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE game_meta SET judul = ?, gambar = ?, is_multiplayer = ?, modes = ?, players = ?, platform = ?, deskripsi_mabar = ?, tip_mabar = ? WHERE id_meta = ?");
        $stmt->bind_param("ssisssssi", $judul, $gambar, $isMultiplayer, $modes, $players, $platform, $deskripsiMabar, $tipMabar, $id);
        $stmt->execute();
        $pesan = "Data Play Together berhasil diperbarui!";
    } else {
        $stmt = $conn->prepare("INSERT INTO game_meta (judul, gambar, is_multiplayer, modes, players, platform, deskripsi_mabar, tip_mabar) VALUES (?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE gambar = IF(VALUES(gambar) != '', VALUES(gambar), gambar), is_multiplayer = VALUES(is_multiplayer), modes = VALUES(modes), players = VALUES(players), platform = VALUES(platform), deskripsi_mabar = VALUES(deskripsi_mabar), tip_mabar = VALUES(tip_mabar)");
        $stmt->bind_param("ssisssss", $judul, $gambar, $isMultiplayer, $modes, $players, $platform, $deskripsiMabar, $tipMabar);
        $stmt->execute();
        $pesan = "Data Play Together berhasil disimpan!";
    }
}

// AMBIL DATA UNTUK FORM EDIT
if (isset($_GET['edit'])) {
    $idEdit = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM game_meta WHERE id_meta = ?");
    $stmt->bind_param("i", $idEdit);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

// AMBIL SEMUA DATA PLAY TOGETHER
$result = $conn->query("SELECT id_meta, judul, gambar, is_multiplayer, modes, players, platform, deskripsi_mabar, tip_mabar FROM game_meta ORDER BY is_multiplayer DESC, judul ASC");
$playList = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $playList[] = $row;
    }
}

// AMBIL COVER GAMBAR CADANGAN DARI TABEL games & katalog_games
$gameImages = [];

$resGames = $conn->query("SELECT judul, gambar FROM games");
if ($resGames) {
    while ($row = $resGames->fetch_assoc()) {
        $gameImages[$row['judul']] = $row['gambar'];
    }
}

$checkKatalog = $conn->query("SHOW TABLES LIKE 'katalog_games'");
if ($checkKatalog && $checkKatalog->num_rows > 0) {
    $resKatalog = $conn->query("SELECT judul, gambar FROM katalog_games");
    if ($resKatalog) {
        while ($row = $resKatalog->fetch_assoc()) {
            $gameImages[$row['judul']] = $row['gambar'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Play Together - Game Wiki</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashboard.css?v=2">
    <link rel="stylesheet" href="css/katalog-games.css?v=1">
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
                <a href="kelola-play.php" class="active">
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

        <main class="dashboard-content">
            <h1 class="page-title">
                <i class="fa-solid fa-users"></i>
                <span>Play Together</span>
            </h1>

            <?php if ($pesan !== ''): ?>
                <div class="welcome-alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span><?= htmlspecialchars($pesan); ?></span>
                </div>
            <?php endif; ?>

            <!-- FORM TAMBAH / EDIT -->
            <div class="katalog-panel">
                <h2><?= $editData ? 'Edit Data Play Together' : 'Tambah / Update Data Mabar'; ?></h2>
                <form action="kelola-play.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_meta" value="<?= $editData['id_meta'] ?? 0; ?>">
                    <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($editData['gambar'] ?? ''); ?>">

                    <div class="katalog-form-grid">
                        <div class="katalog-field">
                            <label>Judul Game</label>
                            <input type="text" name="judul" required value="<?= htmlspecialchars($editData['judul'] ?? ''); ?>" placeholder="Contoh: Monster Hunter Freedom Unite">
                        </div>
                        <div class="katalog-field">
                            <label>Mode Mabar (pisahkan dengan koma)</label>
                            <input type="text" name="modes" value="<?= htmlspecialchars($editData['modes'] ?? ''); ?>" placeholder="Co-op, Online Multiplayer, Cross-Platform">
                        </div>
                        <div class="katalog-field">
                            <label>Jumlah Pemain</label>
                            <input type="text" name="players" value="<?= htmlspecialchars($editData['players'] ?? ''); ?>" placeholder="Contoh: 1–4 Pemburu">
                        </div>
                        <div class="katalog-field">
                            <label>Platform</label>
                            <input type="text" name="platform" value="<?= htmlspecialchars($editData['platform'] ?? ''); ?>" placeholder="Contoh: PSP / Emulator (PPSSPP)">
                        </div>
                        <div class="katalog-field">
                            <label>Cover Gambar (opsional, otomatis dari Katalog/Artikel jika kosong)</label>
                            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                        <div class="katalog-field">
                            <label>Status Multiplayer</label>
                            <label style="display:flex; align-items:center; gap:8px; margin-top:8px; color:#f4f4f5; font-weight:normal; cursor:pointer;">
                                <input type="checkbox" name="is_multiplayer" <?= (!isset($editData) || !empty($editData['is_multiplayer'])) ? 'checked' : ''; ?> style="width:auto;">
                                <span>Tampilkan di halaman Play Together</span>
                            </label>
                        </div>
                        <div class="katalog-field" style="grid-column: 1 / -1;">
                            <label>Deskripsi Mabar</label>
                            <input type="text" name="deskripsi_mabar" value="<?= htmlspecialchars($editData['deskripsi_mabar'] ?? ''); ?>" placeholder="Penjelasan singkat keseruan main bareng...">
                        </div>
                        <div class="katalog-field" style="grid-column: 1 / -1;">
                            <label>Tips Mabar</label>
                            <input type="text" name="tip_mabar" value="<?= htmlspecialchars($editData['tip_mabar'] ?? ''); ?>" placeholder="Tips setup, region game, atau rekomendasi mabar...">
                        </div>
                    </div>

                    <div class="katalog-actions">
                        <button type="submit" class="btn-simpan">
                            <i class="fa-solid fa-floppy-disk"></i> <?= $editData ? 'Simpan Perubahan' : 'Simpan Data Mabar'; ?>
                        </button>
                        <?php if ($editData): ?>
                            <a href="kelola-play.php" class="btn-batal">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- TABEL DAFTAR PLAY TOGETHER -->
            <div class="katalog-panel">
                <h2>Daftar Play Together di Database (<?= count($playList); ?>)</h2>
                <table class="katalog-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Cover</th>
                            <th>Judul Game</th>
                            <th>Status</th>
                            <th>Mode</th>
                            <th>Pemain</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($playList)): ?>
                            <?php foreach ($playList as $i => $item): ?>
                                <?php
                                $cover = !empty($item['gambar'])
                                    ? $item['gambar']
                                    : ($gameImages[$item['judul']] ?? '');
                                ?>
                                <tr>
                                    <td><?= $i + 1; ?></td>
                                    <td>
                                        <?php if ($cover !== ''): ?>
                                            <img src="img/<?= htmlspecialchars($cover); ?>" class="katalog-cover" alt="">
                                        <?php else: ?>
                                            <span style="color: #71717a; font-size: 0.8rem;">-</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= htmlspecialchars($item['judul']); ?></strong></td>
                                    <td>
                                        <?php if (!empty($item['is_multiplayer'])): ?>
                                            <span style="color:#4ade80; font-weight:600;">Mabar</span>
                                        <?php else: ?>
                                            <span style="color:#9ca3af;">Solo</span>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= htmlspecialchars($item['modes'] ?: '-'); ?></td>
                                    <td><?= htmlspecialchars($item['players'] ?: '-'); ?></td>
                                    <td>
                                        <a href="kelola-play.php?edit=<?= $item['id_meta']; ?>" class="aksi-link" style="color: #facc15;" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="kelola-play.php?hapus=<?= $item['id_meta']; ?>" class="aksi-link" style="color: #ef4444;" title="Hapus" onclick="return confirm('Yakin hapus data Play Together game ini?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; color: #adadb8;">Belum ada data Play Together.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>