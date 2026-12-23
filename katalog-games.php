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

// Ambil semua ikon Font Awesome yang cocok untuk platform (mendukung gabungan, tanpa duplikat)
function getPlatformIcons(string $platform): array {
    $p = strtolower(trim($platform));
    $icons = [];

    $addIcon = static function (string $iconClass) use (&$icons): void {
        if (!in_array($iconClass, $icons, true)) {
            $icons[] = $iconClass;
        }
    };

    if (str_contains($p, 'android')) {
        $addIcon('fa-brands fa-android');
    }
    if (str_contains($p, 'ios') || str_contains($p, 'iphone') || str_contains($p, 'ipad')) {
        $addIcon('fa-brands fa-apple');
    }
    if (str_contains($p, 'ps') || str_contains($p, 'psp') || str_contains($p, 'playstation')) {
        $addIcon('fa-brands fa-playstation');
    }
    if (str_contains($p, 'xbox')) {
        $addIcon('fa-brands fa-xbox');
    }
    if (str_contains($p, 'switch') || str_contains($p, 'nintendo')) {
        $addIcon('fa-solid fa-gamepad');
    }
    if (str_contains($p, 'steam')) {
        $addIcon('fa-brands fa-steam');
    }
    if (str_contains($p, 'pc') || str_contains($p, 'windows')) {
        $addIcon('fa-desktop');
    }

    if (empty($icons)) {
        $addIcon('fa-solid fa-gamepad');
    }

    return $icons;
}

$pesan = "";
$editData = null;

// PROSES HAPUS
if (isset($_GET['hapus'])) {
    $idHapus = (int) $_GET['hapus'];
    $stmt = $conn->prepare("DELETE FROM katalog_games WHERE id_katalog = ?");
    $stmt->bind_param("i", $idHapus);
    $stmt->execute();
    header("Location: katalog-games.php");
    exit;
}

// PROSES SIMPAN (TAMBAH / EDIT)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id_katalog']) ? (int) $_POST['id_katalog'] : 0;
    $judul = trim($_POST['judul']);
    $platform = trim($_POST['platform']);
    $linkDownload = trim($_POST['link_download']);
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
        $stmt = $conn->prepare("UPDATE katalog_games SET judul = ?, gambar = ?, platform = ?, link_download = ? WHERE id_katalog = ?");
        $stmt->bind_param("ssssi", $judul, $gambar, $platform, $linkDownload, $id);
        $stmt->execute();
        $pesan = "Data katalog berhasil diperbarui!";
    } else {
        $stmt = $conn->prepare("INSERT INTO katalog_games (judul, gambar, platform, link_download) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $judul, $gambar, $platform, $linkDownload);
        $stmt->execute();
        $pesan = "Game baru berhasil ditambahkan ke katalog!";
    }
}

// AMBIL DATA UNTUK FORM EDIT
if (isset($_GET['edit'])) {
    $idEdit = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM katalog_games WHERE id_katalog = ?");
    $stmt->bind_param("i", $idEdit);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

// AMBIL SEMUA DATA KATALOG
$result = $conn->query("SELECT * FROM katalog_games ORDER BY id_katalog DESC");
$katalogList = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $katalogList[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Games - Game Wiki</title>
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
                <a href="katalog-games.php" class="active">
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
                <i class="fa-solid fa-download"></i>
                <span>Katalog Games</span>
            </h1>

            <?php if ($pesan !== ''): ?>
                <div class="welcome-alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span><?= htmlspecialchars($pesan); ?></span>
                </div>
            <?php endif; ?>

            <!-- FORM TAMBAH / EDIT -->
            <div class="katalog-panel">
                <h2><?= $editData ? 'Edit Game di Katalog' : 'Tambah Game ke Katalog'; ?></h2>
                <form action="katalog-games.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_katalog" value="<?= $editData['id_katalog'] ?? 0; ?>">
                    <input type="hidden" name="gambar_lama" value="<?= htmlspecialchars($editData['gambar'] ?? ''); ?>">

                    <div class="katalog-form-grid">
                        <div class="katalog-field">
                            <label>Judul Game</label>
                            <input type="text" name="judul" required value="<?= htmlspecialchars($editData['judul'] ?? ''); ?>" placeholder="Contoh: Shadow of the Colossus">
                        </div>
                        <div class="katalog-field">
                            <label>Platform</label>
                            <input type="text" name="platform" value="<?= htmlspecialchars($editData['platform'] ?? 'PC / Console'); ?>" placeholder="Contoh: PC, PS4, Switch">
                        </div>
                        <div class="katalog-field">
                            <label>Link Unduh</label>
                            <input type="url" name="link_download" required value="<?= htmlspecialchars($editData['link_download'] ?? ''); ?>" placeholder="https://store.steampowered.com/...">
                        </div>
                        <div class="katalog-field">
                            <label>Cover Gambar <?= $editData ? '(kosongkan jika tidak diganti)' : ''; ?></label>
                            <input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp" <?= $editData ? '' : 'required'; ?>>
                        </div>
                    </div>

                    <div class="katalog-actions">
                        <button type="submit" class="btn-simpan">
                            <i class="fa-solid fa-floppy-disk"></i> <?= $editData ? 'Simpan Perubahan' : 'Tambah Game'; ?>
                        </button>
                        <?php if ($editData): ?>
                            <a href="katalog-games.php" class="btn-batal">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- TABEL DAFTAR KATALOG -->
            <div class="katalog-panel">
                <h2>Daftar Katalog Games di Database (<?= count($katalogList); ?>)</h2>
                <table class="katalog-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Cover</th>
                            <th>Judul Game</th>
                            <th>Platform</th>
                            <th>Link Unduh</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($katalogList)): ?>
                            <?php foreach ($katalogList as $i => $item): ?>
                                <?php $platformIcons = getPlatformIcons((string) ($item['platform'] ?? '')); ?>
                                <tr>
                                    <td><?= $i + 1; ?></td>
                                    <td>
                                        <img src="img/<?= htmlspecialchars($item['gambar']); ?>" class="katalog-cover" alt="">
                                    </td>
                                    <td><strong><?= htmlspecialchars($item['judul']); ?></strong></td>
                                    <td>
                                        <span style="display: inline-flex; align-items: center; gap: 6px;">
                                            <?php foreach ($platformIcons as $iconClass): ?>
                                                <?php $prefix = (str_contains($iconClass, 'fa-brands') || str_contains($iconClass, 'fa-solid')) ? '' : 'fa-solid '; ?>
                                                <i class="<?= htmlspecialchars($prefix . $iconClass); ?>" style="color: #00d2ff;"></i>
                                            <?php endforeach; ?>
                                            <span><?= htmlspecialchars($item['platform']); ?></span>
                                        </span>
                                    </td>
                                    <td>
                                        <a href="<?= htmlspecialchars($item['link_download']); ?>" target="_blank" style="color: #00d2ff;">
                                            Buka Link
                                        </a>
                                    </td>
                                    <td>
                                        <a href="katalog-games.php?edit=<?= $item['id_katalog']; ?>" class="aksi-link" style="color: #facc15;" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="katalog-games.php?hapus=<?= $item['id_katalog']; ?>" class="aksi-link" style="color: #ef4444;" title="Hapus" onclick="return confirm('Yakin hapus game ini dari katalog?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #adadb8;">Belum ada data di katalog.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>