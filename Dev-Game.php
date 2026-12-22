
<?php
session_start();
require_once 'model/Game.php';

$gameModel = new Game();
$totalGames = $gameModel->countGames();

// Koneksi ke database db_gamewiki
$conn = new mysqli("localhost", "root", "", "db_gamewiki");

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");

// 1. Mapping developer untuk game dari katalog_games
$katalogDevs = [
    'Shadow of the Colossus' => 'Team Ico / Japan Studio',
    'Monster Hunter Freedom Unite' => 'Capcom',
    'Minecraft' => 'Mojang Studios',
];

// 2. Ambil seluruh data developer dari tabel developers
$groupedDevs = [];

$resultDev = $conn->query("
    SELECT id_dev, nama_dev, negara, icon, logo, deskripsi
    FROM developers
    ORDER BY nama_dev ASC
");

if (!$resultDev) {
    die("Gagal mengambil data developer: " . $conn->error);
}

while ($row = $resultDev->fetch_assoc()) {

    $devName = trim($row['nama_dev']);

    if ($devName === '') {
        continue;
    }

    // Siapkan profil developer dari database
    $groupedDevs[$devName] = [
        'id_dev' => $row['id_dev'],
        'negara' => !empty($row['negara'])
            ? $row['negara']
            : 'Global',

        'icon' => !empty($row['icon'])
            ? $row['icon']
            : 'fa-code',

        'logo' => $row['logo'] ?? '',

        'desc' => !empty($row['deskripsi'])
            ? $row['deskripsi']
            : 'Studio pengembang game yang tercatat di database Game Wiki.',

        'games' => [],
    ];
}

// 3. Kumpulkan data game
$allItems = [];

// Ambil game dari tabel games
$resultGames = $gameModel->getAllGames();

if ($resultGames) {

    while ($row = $resultGames->fetch_assoc()) {

        $judul = trim($row['judul'] ?? '');

        if ($judul === '') {
            continue;
        }

        $developer = trim($row['developer'] ?? '');

        // Gunakan mapping jika developer kosong
        if ($developer === '') {
            $developer = $katalogDevs[$judul] ?? 'Unknown Developer';
        }

        $allItems[$judul] = [
            'judul' => $judul,
            'gambar' => $row['gambar'] ?? '',
            'developer' => $developer,
        ];
    }
}

// 4. Ambil game dari tabel katalog_games
$checkKatalog = $conn->query(
    "SHOW TABLES LIKE 'katalog_games'"
);

if ($checkKatalog && $checkKatalog->num_rows > 0) {

    $resultKatalog = $conn->query("
        SELECT * FROM katalog_games
        ORDER BY id_katalog DESC
    ");

    if ($resultKatalog) {

        while ($row = $resultKatalog->fetch_assoc()) {

            $judul = trim($row['judul'] ?? '');

            if ($judul === '') {
                continue;
            }

            $developer = trim($row['developer'] ?? '');

            if ($developer === '') {
                $developer = $katalogDevs[$judul] ?? '';
            }

            // Jika judul sudah ada, lengkapi data yang kosong
            if (isset($allItems[$judul])) {

                if (empty($allItems[$judul]['gambar'])) {
                    $allItems[$judul]['gambar'] = $row['gambar'] ?? '';
                }

                if (
                    empty($allItems[$judul]['developer']) ||
                    $allItems[$judul]['developer'] === 'Unknown Developer'
                ) {
                    if ($developer !== '') {
                        $allItems[$judul]['developer'] = $developer;
                    }
                }

            } else {

                $allItems[$judul] = [
                    'judul' => $judul,
                    'gambar' => $row['gambar'] ?? '',
                    'developer' => $developer !== ''
                        ? $developer
                        : 'Unknown Developer',
                ];
            }
        }
    }
}

// 5. Kelompokkan game berdasarkan developer
foreach ($allItems as $item) {

    $devName = trim($item['developer']);

    if ($devName === '') {
        $devName = 'Unknown Developer';
    }

    // Jika developer game belum terdaftar di tabel developers,
    // buat profil cadangan agar game tetap dapat ditampilkan.
    if (!isset($groupedDevs[$devName])) {

        $groupedDevs[$devName] = [
            'id_dev' => null,
            'negara' => 'Global',
            'icon' => 'fa-code',
            'logo' => '',
            'desc' => 'Studio pengembang game yang tercatat di database Game Wiki.',
            'games' => [],
        ];
    }

    $groupedDevs[$devName]['games'][] = $item;
}

// 6. Urutkan developer berdasarkan nama
ksort($groupedDevs);

// 7. Filter developer aktif dari URL (?dev=...)
$selectedDev = isset($_GET['dev'])
    ? trim($_GET['dev'])
    : '';

$displayedDevs = $groupedDevs;

if ($selectedDev !== '') {

    if (isset($groupedDevs[$selectedDev])) {

        $displayedDevs = [
            $selectedDev => $groupedDevs[$selectedDev]
        ];

    } else {

        $displayedDevs = [];
    }
}

// 8. Pengaturan halaman
$pageTitle = 'Dev Game - Game Wiki';
$activePage = 'dev';
$pageStyle = 'css/dev.css?v=3';

$currentPage = basename($_SERVER['PHP_SELF']);

require_once 'includes/header.php';
?>

<div class="container main-layout">

    <main class="main-content">

        <!-- Header & Filter Developer -->
        <section class="card dev-filter-bar">

            <div class="dev-intro">

                <h1>
                    <i class="fa-solid fa-user"></i>
                    Dev Game
                </h1>

                <p>
                    Daftar studio pengembang di balik game-game
                    yang ada di Game Wiki.
                </p>

            </div>

            <!-- Filter Developer -->
            <div class="dev-filter-list">

                <a
                    href="<?= htmlspecialchars($currentPage); ?>"
                    class="dev-pill <?= $selectedDev === '' ? 'active' : ''; ?>"
                >

                    <i class="fa-solid fa-layer-group"></i>

                    Semua

                    <span class="pill-count">
                        <?= count($groupedDevs); ?>
                    </span>

                </a>

                <?php foreach ($groupedDevs as $devName => $data): ?>

                    <a
                        href="<?= htmlspecialchars($currentPage); ?>?dev=<?= urlencode($devName); ?>"
                        class="dev-pill <?= $selectedDev === $devName ? 'active' : ''; ?>"
                    >

                        <?php if (!empty($data['logo']) && file_exists($data['logo'])): ?>

                            <img
                                src="<?= htmlspecialchars($data['logo'], ENT_QUOTES, 'UTF-8'); ?>"
                                alt="<?= htmlspecialchars($devName, ENT_QUOTES, 'UTF-8'); ?>"
                                class="dev-pill-logo"
                            />

                        <?php else: ?>

                            <i class="fa-solid <?= htmlspecialchars($data['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>

                        <?php endif; ?>

                        <?= htmlspecialchars($devName, ENT_QUOTES, 'UTF-8'); ?>

                        <span class="pill-count">
                            <?= count($data['games']); ?>
                        </span>

                    </a>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- Daftar Studio Developer -->
        <?php if (!empty($displayedDevs)): ?>

            <div class="dev-cards-grid">

                <?php foreach ($displayedDevs as $devName => $data): ?>

                    <section class="card dev-studio-card">

                        <div class="dev-studio-header">

                            <div class="dev-studio-icon <?= (!empty($data['logo']) && file_exists($data['logo'])) ? 'has-logo' : ''; ?>">

                                <?php if (!empty($data['logo']) && file_exists($data['logo'])): ?>

                                    <img
                                        src="<?= htmlspecialchars($data['logo'], ENT_QUOTES, 'UTF-8'); ?>"
                                        alt="Logo <?= htmlspecialchars($devName, ENT_QUOTES, 'UTF-8'); ?>"
                                        class="dev-logo-img"
                                    />

                                <?php else: ?>

                                    <i class="fa-solid <?= htmlspecialchars($data['icon'], ENT_QUOTES, 'UTF-8'); ?>"></i>

                                <?php endif; ?>

                            </div>

                            <div class="dev-studio-title">

                                <h2>
                                    <?= htmlspecialchars($devName, ENT_QUOTES, 'UTF-8'); ?>
                                </h2>

                                <span class="dev-country-tag">

                                    <i class="fa-solid fa-location-dot"></i>

                                    <?= htmlspecialchars($data['negara'], ENT_QUOTES, 'UTF-8'); ?>

                                </span>

                            </div>

                            <span class="dev-count-badge">

                                <?= count($data['games']); ?> Game

                            </span>

                        </div>

                        <p class="dev-studio-desc">

                            <?= htmlspecialchars($data['desc'], ENT_QUOTES, 'UTF-8'); ?>

                        </p>

                        <!-- Daftar Game Developer -->
                        <div class="dev-games-list">

                            <?php if (!empty($data['games'])): ?>

                                <?php foreach ($data['games'] as $game): ?>

                                    <div class="dev-game-item">

                                        <div class="dev-game-thumb">

                                            <?php if (!empty($game['gambar'])): ?>

                                                <img
                                                    src="img/<?= htmlspecialchars($game['gambar'], ENT_QUOTES, 'UTF-8'); ?>"
                                                    alt="<?= htmlspecialchars($game['judul'], ENT_QUOTES, 'UTF-8'); ?>"
                                                    loading="lazy"
                                                />

                                            <?php else: ?>

                                                <i class="fa-solid fa-gamepad"></i>

                                            <?php endif; ?>

                                        </div>

                                        <span class="dev-game-name">

                                            <?= htmlspecialchars($game['judul'], ENT_QUOTES, 'UTF-8'); ?>

                                        </span>

                                    </div>

                                <?php endforeach; ?>

                            <?php else: ?>

                                <div class="dev-game-item">

                                    <span class="dev-game-name">
                                        Belum ada game yang terhubung dengan studio ini.
                                    </span>

                                </div>

                            <?php endif; ?>

                        </div>

                    </section>

                <?php endforeach; ?>

            </div>

        <?php else: ?>

            <section class="card dev-empty">

                <i class="fa-solid fa-ghost"></i>

                <h3>
                    Developer tidak ditemukan
                </h3>

            </section>

        <?php endif; ?>

    </main>

</div>

<?php require_once 'includes/footer.php'; ?>
