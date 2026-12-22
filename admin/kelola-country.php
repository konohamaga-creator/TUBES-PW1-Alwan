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

// Helper konversi emoji lama / nama negara ke kode ISO 2 huruf
function normalizeFlagCode($bendera, $negara = '') {
    $code = strtolower(trim($bendera));

    // 1. Jika sudah berupa kode 2 huruf (misal: id, us, kr, se), langsung pakai!
    if (preg_match('/^[a-z]{2}$/', $code)) {
        return $code;
    }

    // 2. Pemetaan emoji lama / nama negara
    $map = [
        'jepang' => 'jp', 'japan' => 'jp', '🇯🇵' => 'jp',
        'swedia' => 'se', 'sweden' => 'se', '🇸🇪' => 'se',
        'indonesia' => 'id', '🇮🇩' => 'id',
        'amerika' => 'us', 'amerika serikat' => 'us', 'usa' => 'us', '🇺🇸' => 'us',
        'inggris' => 'gb', 'uk' => 'gb', '🇬🇧' => 'gb',
        'korea selatan' => 'kr', 'korea' => 'kr', '🇰🇷' => 'kr',
        'china' => 'cn', 'tiongkok' => 'cn', '🇨🇳' => 'cn',
        'prancis' => 'fr', 'france' => 'fr', '🇫🇷' => 'fr',
        'jerman' => 'de', 'germany' => 'de', '🇩🇪' => 'de',
        'kanada' => 'ca', 'canada' => 'ca', '🇨🇦' => 'ca',
        'polandia' => 'pl', 'poland' => 'pl', '🇵🇱' => 'pl',
    ];

    if (isset($map[$code])) {
        return $map[$code];
    }

    $countryKey = strtolower(trim($negara));
    if (isset($map[$countryKey])) {
        return $map[$countryKey];
    }

    return '';
}

function getFlagImg($bendera, $negara = '') {
    $code = normalizeFlagCode($bendera, $negara);
    if ($code !== '') {
        return '<img src="https://flagcdn.com/w40/' . $code . '.png" alt="' . strtoupper($code) . '" style="width:28px; height:auto; border-radius:3px; vertical-align:middle;">';
    }
    return '<i class="fa-solid fa-globe" style="color:#00d2ff;"></i>';
}

// PROSES HAPUS
if (isset($_GET['hapus'])) {
    $idHapus = (int) $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM game_meta WHERE id_meta = ?");
    $stmt->bind_param("i", $idHapus);
    $stmt->execute();
    header("Location: kelola-country.php");
    exit;
}

// PROSES SIMPAN (TAMBAH / EDIT)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id_meta']) ? (int) $_POST['id_meta'] : 0;
    $judul = trim($_POST['judul']);
    $negara = trim($_POST['negara']);
    $bendera = normalizeFlagCode($_POST['bendera'] ?? '', $negara);
    $developer = trim($_POST['developer']) ?: 'Unknown Developer';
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
        $stmt = $conn->prepare("UPDATE game_meta SET judul = ?, gambar = ?, negara = ?, bendera = ?, developer = ? WHERE id_meta = ?");
        $stmt->bind_param("sssssi", $judul, $gambar, $negara, $bendera, $developer, $id);
        $stmt->execute();
        $pesan = "Data negara game berhasil diperbarui!";
    } else {
        $stmt = $conn->prepare("INSERT INTO game_meta (judul, gambar, negara, bendera, developer) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE negara = VALUES(negara), bendera = VALUES(bendera), developer = VALUES(developer), gambar = IF(VALUES(gambar) != '', VALUES(gambar), gambar)");
        $stmt->bind_param("sssss", $judul, $gambar, $negara, $bendera, $developer);
        $stmt->execute();
        $pesan = "Data negara game baru berhasil disimpan!";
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

// AMBIL SEMUA DATA COUNTRY
$result = $conn->query("SELECT id_meta, judul, gambar, negara, bendera, developer FROM game_meta ORDER BY negara ASC, judul ASC");
$countryList = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $countryList[] = $row;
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

$editFlagValue = $editData ? normalizeFlagCode($editData['bendera'] ?? '', $editData['negara'] ?? '') : '';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Country Games - Game Wiki</title>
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
                <a href="kelola-country.php" class="active">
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
                <i class="fa-solid fa-flag"></i>
                <span>Country Games</span>
            </h1>

            <?php if ($pesan !== ''): ?>
                <div class="welcome-alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span><?= htmlspecialchars($pesan); ?></span>
                </div>
            <?php endif; ?>

            <!-- FORM TAMBAH / EDIT -->
            <div class="katalog-panel">
                <h2><?= $editData ? 'Edit Negara Game' : 'Tambah / Update Negara Game'; ?></h2>
                <form action="kelola-country.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_meta" value="<?= $editData['id_meta'] ?? 0; ?>">
                    <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($editData['gambar'] ?? ''); ?>">

                    <div class="katalog-form-grid">
                        <div class="katalog-field">
                            <label>Judul Game</label>
                            <input type="text" name="judul" required value="<?= htmlspecialchars($editData['judul'] ?? ''); ?>" placeholder="Contoh: Minecraft">
                        </div>
                        <div class="katalog-field">
                            <label>Negara Asal Developer</label>
                            <input type="text" name="negara" required value="<?= htmlspecialchars($editData['negara'] ?? ''); ?>" placeholder="Contoh: Jepang / Swedia">
                        </div>
                        <div class="katalog-field">
                            <label>Kode Bendera (2 huruf: jp, se, id, us, kr)</label>
                            <input type="text" name="bendera" maxlength="2" value="<?= htmlspecialchars($editFlagValue); ?>" placeholder="Contoh: jp">
                        </div>
                        <div class="katalog-field">
                            <label>Studio Developer</label>
                            <input type="text" name="developer" value="<?= htmlspecialchars($editData['developer'] ?? ''); ?>" placeholder="Contoh: Capcom">
                        </div>
                        <div class="katalog-field">
                            <label>Cover Gambar (opsional, otomatis dari Katalog/Artikel jika kosong)</label>
                            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp">
                        </div>
                    </div>

                    <div class="katalog-actions">
                        <button type="submit" class="btn-simpan">
                            <i class="fa-solid fa-floppy-disk"></i> <?= $editData ? 'Simpan Perubahan' : 'Simpan Negara'; ?>
                        </button>
                        <?php if ($editData): ?>
                            <a href="kelola-country.php" class="btn-batal">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- TABEL DAFTAR COUNTRY -->
            <div class="katalog-panel">
                <h2>Daftar Negara Games di Database (<?= count($countryList); ?>)</h2>
                <table class="katalog-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Cover</th>
                            <th>Bendera</th>
                            <th>Negara</th>
                            <th>Judul Game</th>
                            <th>Developer</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($countryList)): ?>
                            <?php foreach ($countryList as $i => $item): ?>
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
                                    <td><?= getFlagImg($item['bendera'], $item['negara']); ?></td>
                                    <td><strong><?= htmlspecialchars($item['negara']); ?></strong></td>
                                    <td><?= htmlspecialchars($item['judul']); ?></td>
                                    <td><?= htmlspecialchars($item['developer']); ?></td>
                                    <td>
                                        <a href="kelola-country.php?edit=<?= $item['id_meta']; ?>" class="aksi-link" style="color: #facc15;" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="kelola-country.php?hapus=<?= $item['id_meta']; ?>" class="aksi-link" style="color: #ef4444;" title="Hapus" onclick="return confirm('Yakin hapus data negara game ini?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="7" style="text-align: center; color: #adadb8;">Belum ada data negara.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>