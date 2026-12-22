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
    $stmt = $conn->prepare("DELETE FROM developers WHERE id_dev = ?");
    $stmt->bind_param("i", $idHapus);
    $stmt->execute();
    header("Location: kelola-dev.php");
    exit;
}

// PROSES SIMPAN (TAMBAH / EDIT)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id_dev']) ? (int) $_POST['id_dev'] : 0;
    $namaDev = trim($_POST['nama_dev']);
    $negara = trim($_POST['negara']) ?: 'Global';
    $icon = trim($_POST['icon']) ?: 'fa-code';
    $deskripsi = trim($_POST['deskripsi']);
    $logo = trim($_POST['logo_lama'] ?? '');

    // Upload logo developer jika ada file baru
    if (!empty($_FILES['logo']['name'])) {
        $ext = strtolower(pathinfo($_FILES['logo']['name'], PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
        if (in_array($ext, $allowed)) {
            $uploadDir = 'img/dev/';
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            $namaFile = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['logo']['name']);
            if (move_uploaded_file($_FILES['logo']['tmp_name'], $uploadDir . $namaFile)) {
                $logo = $uploadDir . $namaFile;
            }
        }
    }

    if ($id > 0) {
        $stmt = $conn->prepare("UPDATE developers SET nama_dev = ?, negara = ?, icon = ?, logo = ?, deskripsi = ? WHERE id_dev = ?");
        $stmt->bind_param("sssssi", $namaDev, $negara, $icon, $logo, $deskripsi, $id);
        $stmt->execute();
        $pesan = "Profil developer berhasil diperbarui!";
    } else {
        $stmt = $conn->prepare("INSERT INTO developers (nama_dev, negara, icon, logo, deskripsi) VALUES (?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE negara = VALUES(negara), icon = VALUES(icon), logo = IF(VALUES(logo) != '', VALUES(logo), logo), deskripsi = VALUES(deskripsi)");
        $stmt->bind_param("sssss", $namaDev, $negara, $icon, $logo, $deskripsi);
        $stmt->execute();
        $pesan = "Developer baru berhasil ditambahkan!";
    }
}

// AMBIL DATA UNTUK FORM EDIT
if (isset($_GET['edit'])) {
    $idEdit = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM developers WHERE id_dev = ?");
    $stmt->bind_param("i", $idEdit);
    $stmt->execute();
    $editData = $stmt->get_result()->fetch_assoc();
}

// AMBIL SEMUA DATA DEVELOPERS
$result = $conn->query("SELECT * FROM developers ORDER BY nama_dev ASC");
$devList = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $devList[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Dev Game - Game Wiki</title>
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
                <a href="kelola-dev.php" class="active">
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
                <i class="fa-solid fa-user-gear"></i>
                <span>Dev Game</span>
            </h1>

            <?php if ($pesan !== ''): ?>
                <div class="welcome-alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span><?= htmlspecialchars($pesan); ?></span>
                </div>
            <?php endif; ?>

            <!-- FORM TAMBAH / EDIT -->
            <div class="katalog-panel">
                <h2><?= $editData ? 'Edit Profil Developer' : 'Tambah Developer Baru'; ?></h2>
                <form action="kelola-dev.php" method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="id_dev" value="<?= $editData['id_dev'] ?? 0; ?>">
                    <input type="hidden" name="logo_lama" value="<?= htmlspecialchars($editData['logo'] ?? ''); ?>">

                    <div class="katalog-form-grid">
                        <div class="katalog-field">
                            <label>Nama Studio Developer</label>
                            <input type="text" name="nama_dev" required value="<?= htmlspecialchars($editData['nama_dev'] ?? ''); ?>" placeholder="Contoh: Capcom">
                        </div>
                        <div class="katalog-field">
                            <label>Negara Asal</label>
                            <input type="text" name="negara" value="<?= htmlspecialchars($editData['negara'] ?? 'Jepang'); ?>" placeholder="Contoh: Jepang / Swedia">
                        </div>
                        <div class="katalog-field">
                            <label>Ikon Cadangan (Font Awesome)</label>
                            <input type="text" name="icon" value="<?= htmlspecialchars($editData['icon'] ?? 'fa-code'); ?>" placeholder="Contoh: fa-shield-halved">
                        </div>
                        <div class="katalog-field">
                            <label>Upload Logo Studio <?= $editData ? '(kosongkan jika tidak diganti)' : ''; ?></label>
                            <input type="file" name="logo" accept=".jpg,.jpeg,.png,.webp,.svg">
                        </div>
                        <div class="katalog-field" style="grid-column: 1 / -1;">
                            <label>Deskripsi Studio</label>
                            <input type="text" name="deskripsi" required value="<?= htmlspecialchars($editData['deskripsi'] ?? ''); ?>" placeholder="Deskripsi singkat tentang studio developer...">
                        </div>
                    </div>

                    <div class="katalog-actions">
                        <button type="submit" class="btn-simpan">
                            <i class="fa-solid fa-floppy-disk"></i> <?= $editData ? 'Simpan Perubahan' : 'Tambah Developer'; ?>
                        </button>
                        <?php if ($editData): ?>
                            <a href="kelola-dev.php" class="btn-batal">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- TABEL DAFTAR DEVELOPERS -->
            <div class="katalog-panel">
                <h2>Daftar Developer di Database (<?= count($devList); ?>)</h2>
                <table class="katalog-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Logo</th>
                            <th>Nama Developer</th>
                            <th>Negara</th>
                            <th>Deskripsi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($devList)): ?>
                            <?php foreach ($devList as $i => $item): ?>
                                <tr>
                                    <td><?= $i + 1; ?></td>
                                    <td>
                                        <?php if (!empty($item['logo']) && file_exists($item['logo'])): ?>
                                            <img src="<?= htmlspecialchars($item['logo']); ?>" alt="" style="width: 56px; height: 38px; object-fit: contain; background: #fff; border-radius: 6px; padding: 3px;">
                                        <?php else: ?>
                                            <i class="fa-solid <?= htmlspecialchars($item['icon'] ?: 'fa-code'); ?>" style="font-size: 1.3rem; color: #00d2ff;"></i>
                                        <?php endif; ?>
                                    </td>
                                    <td><strong><?= htmlspecialchars($item['nama_dev']); ?></strong></td>
                                    <td><?= htmlspecialchars($item['negara']); ?></td>
                                    <td style="max-width: 340px;"><?= htmlspecialchars($item['deskripsi']); ?></td>
                                    <td>
                                        <a href="kelola-dev.php?edit=<?= $item['id_dev']; ?>" class="aksi-link" style="color: #facc15;" title="Edit">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="kelola-dev.php?hapus=<?= $item['id_dev']; ?>" class="aksi-link" style="color: #ef4444;" title="Hapus" onclick="return confirm('Yakin hapus developer ini?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" style="text-align: center; color: #adadb8;">Belum ada data developer.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>