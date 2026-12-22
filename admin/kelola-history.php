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
$editEra = null;
$editEvent = null;

// ==================== PROSES HAPUS ====================
if (isset($_GET['hapus_era'])) {
    $idHapus = (int) $_GET['hapus_era'];
    $stmt = $conn->prepare("DELETE FROM history_eras WHERE id_era = ?");
    $stmt->bind_param("i", $idHapus);
    $stmt->execute();
    header("Location: kelola-history.php");
    exit;
}

if (isset($_GET['hapus_event'])) {
    $idHapus = (int) $_GET['hapus_event'];
    $stmt = $conn->prepare("DELETE FROM history_events WHERE id_event = ?");
    $stmt->bind_param("i", $idHapus);
    $stmt->execute();
    header("Location: kelola-history.php");
    exit;
}

// ==================== PROSES SIMPAN (POST) ====================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formType = $_POST['form_type'] ?? '';

    // 1. SIMPAN ERA
    if ($formType === 'era') {
        $idEra = (int) ($_POST['id_era'] ?? 0);
        $eraKey = trim($_POST['era_key']);
        $labelTahun = trim($_POST['label_tahun']);
        $judulEra = trim($_POST['judul_era']);
        $icon = trim($_POST['icon'] ?: 'fa-gamepad');
        $ringkasan = trim($_POST['ringkasan']);
        $urutan = (int) ($_POST['urutan'] ?? 0);

        if ($idEra > 0) {
            $stmt = $conn->prepare("UPDATE history_eras SET era_key = ?, label_tahun = ?, judul_era = ?, icon = ?, ringkasan = ?, urutan = ? WHERE id_era = ?");
            $stmt->bind_param("sssssii", $eraKey, $labelTahun, $judulEra, $icon, $ringkasan, $urutan, $idEra);
            $stmt->execute();
            $pesan = "Era sejarah berhasil diperbarui!";
        } else {
            $stmt = $conn->prepare("INSERT INTO history_eras (era_key, label_tahun, judul_era, icon, ringkasan, urutan) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("sssssi", $eraKey, $labelTahun, $judulEra, $icon, $ringkasan, $urutan);
            $stmt->execute();
            $pesan = "Era sejarah baru berhasil ditambahkan!";
        }
    }

    // 2. SIMPAN MOMEN / EVENT
    if ($formType === 'event') {
        $idEvent = (int) ($_POST['id_event'] ?? 0);
        $idEra = (int) ($_POST['id_era'] ?? 0);
        $tahun = trim($_POST['tahun']);
        $judulEvent = trim($_POST['judul_event']);
        $deskripsi = trim($_POST['deskripsi']);

        if ($idEvent > 0) {
            $stmt = $conn->prepare("UPDATE history_events SET id_era = ?, tahun = ?, judul_event = ?, deskripsi = ? WHERE id_event = ?");
            $stmt->bind_param("isssi", $idEra, $tahun, $judulEvent, $deskripsi, $idEvent);
            $stmt->execute();
            $pesan = "Momen sejarah berhasil diperbarui!";
        } else {
            $stmt = $conn->prepare("INSERT INTO history_events (id_era, tahun, judul_event, deskripsi) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("isss", $idEra, $tahun, $judulEvent, $deskripsi);
            $stmt->execute();
            $pesan = "Momen sejarah baru berhasil ditambahkan!";
        }
    }
}

// ==================== AMBIL DATA EDIT ====================
if (isset($_GET['edit_era'])) {
    $idEdit = (int) $_GET['edit_era'];
    $stmt = $conn->prepare("SELECT * FROM history_eras WHERE id_era = ?");
    $stmt->bind_param("i", $idEdit);
    $stmt->execute();
    $editEra = $stmt->get_result()->fetch_assoc();
}

if (isset($_GET['edit_event'])) {
    $idEdit = (int) $_GET['edit_event'];
    $stmt = $conn->prepare("SELECT * FROM history_events WHERE id_event = ?");
    $stmt->bind_param("i", $idEdit);
    $stmt->execute();
    $editEvent = $stmt->get_result()->fetch_assoc();
}

// ==================== AMBIL SEMUA DATA ====================
$eraList = [];
$resEra = $conn->query("SELECT * FROM history_eras ORDER BY urutan ASC, id_era ASC");
if ($resEra) {
    while ($row = $resEra->fetch_assoc()) {
        $eraList[] = $row;
    }
}

$eventList = [];
$resEvent = $conn->query("
    SELECT ev.*, er.label_tahun, er.judul_era
    FROM history_events ev
    JOIN history_eras er ON ev.id_era = er.id_era
    ORDER BY er.urutan ASC, ev.id_event ASC
");
if ($resEvent) {
    while ($row = $resEvent->fetch_assoc()) {
        $eventList[] = $row;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola History Games - Game Wiki</title>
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
                <a href="kelola-history.php" class="active">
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
                <i class="fa-solid fa-clock-rotate-left"></i>
                <span>History Games</span>
            </h1>

            <?php if ($pesan !== ''): ?>
                <div class="welcome-alert">
                    <i class="fa-solid fa-circle-check"></i>
                    <span><?= htmlspecialchars($pesan); ?></span>
                </div>
            <?php endif; ?>

            <!-- FORM TAMBAH / EDIT ERA -->
            <div class="katalog-panel">
                <h2><?= $editEra ? 'Edit Era Sejarah' : 'Tambah Era Sejarah'; ?></h2>
                <form action="kelola-history.php" method="POST">
                    <input type="hidden" name="form_type" value="era">
                    <input type="hidden" name="id_era" value="<?= $editEra['id_era'] ?? 0; ?>">

                    <div class="katalog-form-grid">
                        <div class="katalog-field">
                            <label>Era Key (tanpa spasi)</label>
                            <input type="text" name="era_key" required value="<?= htmlspecialchars($editEra['era_key'] ?? ''); ?>" placeholder="Contoh: vr-era">
                        </div>
                        <div class="katalog-field">
                            <label>Label Tahun</label>
                            <input type="text" name="label_tahun" required value="<?= htmlspecialchars($editEra['label_tahun'] ?? ''); ?>" placeholder="Contoh: 2020–Sekarang">
                        </div>
                        <div class="katalog-field">
                            <label>Judul Era</label>
                            <input type="text" name="judul_era" required value="<?= htmlspecialchars($editEra['judul_era'] ?? ''); ?>" placeholder="Contoh: Era Modern & Cloud">
                        </div>
                        <div class="katalog-field">
                            <label>Ikon Font Awesome</label>
                            <input type="text" name="icon" value="<?= htmlspecialchars($editEra['icon'] ?? 'fa-gamepad'); ?>" placeholder="Contoh: fa-gamepad">
                        </div>
                        <div class="katalog-field">
                            <label>Urutan Tampil</label>
                            <input type="number" name="urutan" value="<?= $editEra['urutan'] ?? (count($eraList) + 1); ?>">
                        </div>
                        <div class="katalog-field">
                            <label>Ringkasan Era</label>
                            <input type="text" name="ringkasan" required value="<?= htmlspecialchars($editEra['ringkasan'] ?? ''); ?>" placeholder="Gambaran singkat era ini...">
                        </div>
                    </div>

                    <div class="katalog-actions">
                        <button type="submit" class="btn-simpan">
                            <i class="fa-solid fa-floppy-disk"></i> <?= $editEra ? 'Simpan Perubahan Era' : 'Tambah Era'; ?>
                        </button>
                        <?php if ($editEra): ?>
                            <a href="kelola-history.php" class="btn-batal">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- TABEL DAFTAR ERA -->
            <div class="katalog-panel">
                <h2>Daftar Era Sejarah (<?= count($eraList); ?>)</h2>
                <table class="katalog-table">
                    <thead>
                        <tr>
                            <th>Urutan</th>
                            <th>Label Tahun</th>
                            <th>Judul Era</th>
                            <th>Ikon</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($eraList)): ?>
                            <?php foreach ($eraList as $era): ?>
                                <tr>
                                    <td><?= $era['urutan']; ?></td>
                                    <td><strong><?= htmlspecialchars($era['label_tahun']); ?></strong></td>
                                    <td><?= htmlspecialchars($era['judul_era']); ?></td>
                                    <td><i class="fa-solid <?= htmlspecialchars($era['icon']); ?>" style="color:#00d2ff;"></i></td>
                                    <td>
                                        <a href="kelola-history.php?edit_era=<?= $era['id_era']; ?>" class="aksi-link" style="color: #facc15;" title="Edit Era">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="kelola-history.php?hapus_era=<?= $era['id_era']; ?>" class="aksi-link" style="color: #ef4444;" title="Hapus Era" onclick="return confirm('Yakin hapus era ini beserta semua momen di dalamnya?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #adadb8;">Belum ada data era.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <!-- FORM TAMBAH / EDIT MOMEN -->
            <div class="katalog-panel">
                <h2><?= $editEvent ? 'Edit Momen Sejarah' : 'Tambah Momen Penting ke Era'; ?></h2>
                <form action="kelola-history.php" method="POST">
                    <input type="hidden" name="form_type" value="event">
                    <input type="hidden" name="id_event" value="<?= $editEvent['id_event'] ?? 0; ?>">

                    <div class="katalog-form-grid">
                        <div class="katalog-field">
                            <label>Pilih Era</label>
                            <select name="id_era" required>
                                <?php foreach ($eraList as $era): ?>
                                    <option value="<?= $era['id_era']; ?>" <?= ($editEvent && $editEvent['id_era'] == $era['id_era']) ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($era['label_tahun'] . ' - ' . $era['judul_era']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="katalog-field">
                            <label>Tahun</label>
                            <input type="text" name="tahun" required value="<?= htmlspecialchars($editEvent['tahun'] ?? ''); ?>" placeholder="Contoh: 1998">
                        </div>
                        <div class="katalog-field">
                            <label>Judul Momen / Game</label>
                            <input type="text" name="judul_event" required value="<?= htmlspecialchars($editEvent['judul_event'] ?? ''); ?>" placeholder="Contoh: The Legend of Zelda: Ocarina of Time">
                        </div>
                        <div class="katalog-field">
                            <label>Deskripsi Singkat</label>
                            <input type="text" name="deskripsi" required value="<?= htmlspecialchars($editEvent['deskripsi'] ?? ''); ?>" placeholder="Kenapa momen ini penting?">
                        </div>
                    </div>

                    <div class="katalog-actions">
                        <button type="submit" class="btn-simpan">
                            <i class="fa-solid fa-floppy-disk"></i> <?= $editEvent ? 'Simpan Perubahan Momen' : 'Tambah Momen'; ?>
                        </button>
                        <?php if ($editEvent): ?>
                            <a href="kelola-history.php" class="btn-batal">Batal</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- TABEL DAFTAR MOMEN -->
            <div class="katalog-panel">
                <h2>Daftar Momen Sejarah (<?= count($eventList); ?>)</h2>
                <table class="katalog-table">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Era</th>
                            <th>Tahun</th>
                            <th>Judul Momen</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!empty($eventList)): ?>
                            <?php foreach ($eventList as $i => $ev): ?>
                                <tr>
                                    <td><?= $i + 1; ?></td>
                                    <td><?= htmlspecialchars($ev['label_tahun']); ?></td>
                                    <td><strong style="color:#00d2ff;"><?= htmlspecialchars($ev['tahun']); ?></strong></td>
                                    <td><strong><?= htmlspecialchars($ev['judul_event']); ?></strong></td>
                                    <td>
                                        <a href="kelola-history.php?edit_event=<?= $ev['id_event']; ?>" class="aksi-link" style="color: #facc15;" title="Edit Momen">
                                            <i class="fa-solid fa-pen-to-square"></i>
                                        </a>
                                        <a href="kelola-history.php?hapus_event=<?= $ev['id_event']; ?>" class="aksi-link" style="color: #ef4444;" title="Hapus Momen" onclick="return confirm('Yakin hapus momen ini?')">
                                            <i class="fa-solid fa-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" style="text-align: center; color: #adadb8;">Belum ada data momen sejarah.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>