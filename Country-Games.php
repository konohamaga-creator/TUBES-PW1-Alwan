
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

// 1. Mapping kode negara ISO untuk FlagCDN
// Negara baru bisa ditambahkan di sini.
$countryCodes = [
    'Jepang'          => 'jp',
    'Swedia'          => 'se',
    'Tiongkok'        => 'cn',
    'China'           => 'cn',
    'Amerika Serikat' => 'us',
    'Inggris'         => 'gb',
    'Korea Selatan'   => 'kr',
    'Kanada'          => 'ca',
    'Prancis'         => 'fr',
    'Jerman'          => 'de',
    'Indonesia'       => 'id',
    'Australia'       => 'au',
    'Rusia'           => 'ru',
    'Finlandia'       => 'fi',
    'Polandia'        => 'pl',
    'Brasil'          => 'br',
    'Italia'          => 'it',
    'Spanyol'         => 'es',
];

// 2. Fungsi mendapatkan gambar bendera
function getCountryFlag($country, $countryCodes) {

    if (isset($countryCodes[$country])) {
        $code = strtolower($countryCodes[$country]);

        return "https://flagcdn.com/w80/{$code}.png";
    }

    // Negara Lainnya tidak memiliki bendera khusus
    return '';
}

// 3. Mengumpulkan gambar cadangan dari tabel games dan katalog_games
$gameImages = [];

// Ambil gambar dari tabel games
$resultGames = $gameModel->getAllGames();

if ($resultGames) {
    while ($row = $resultGames->fetch_assoc()) {

        $judul = trim($row['judul'] ?? '');
        $gambar = $row['gambar'] ?? '';

        if ($judul !== '' && $gambar !== '') {
            $gameImages[$judul] = $gambar;
        }
    }
}

// Periksa apakah tabel katalog_games tersedia
$checkKatalog = $conn->query(
    "SHOW TABLES LIKE 'katalog_games'"
);

if ($checkKatalog && $checkKatalog->num_rows > 0) {

    $resultKatalog = $conn->query(
        "SELECT judul, gambar FROM katalog_games"
    );

    if ($resultKatalog) {

        while ($row = $resultKatalog->fetch_assoc()) {

            $judul = trim($row['judul'] ?? '');
            $gambar = $row['gambar'] ?? '';

            if ($judul !== '' && $gambar !== '') {
                $gameImages[$judul] = $gambar;
            }
        }
    }
}

// 4. Ambil seluruh data negara dari game_meta
$allItems = [];

$resMeta = $conn->query("
    SELECT *
    FROM game_meta
    WHERE negara IS NOT NULL
      AND TRIM(negara) != ''
    ORDER BY negara ASC, judul ASC
");

if (!$resMeta) {
    die("Gagal mengambil data game_meta: " . $conn->error);
}

while ($row = $resMeta->fetch_assoc()) {

    $judul = trim($row['judul'] ?? '');
    $negara = trim($row['negara'] ?? '');

    if ($judul === '' || $negara === '') {
        continue;
    }

    // Cover utama dari game_meta
    $gambar = trim($row['gambar'] ?? '');

    // Jika gambar kosong, gunakan gambar cadangan
    if ($gambar === '') {
        $gambar = $gameImages[$judul] ?? '';
    }

    // Developer dari game_meta
    $developer = trim($row['developer'] ?? '');

    if ($developer === '') {
        $developer = 'Unknown';
    }

    // Ambil gambar bendera dari FlagCDN
    $flag = getCountryFlag($negara, $countryCodes);

    $allItems[] = [
        'judul' => $judul,
        'gambar' => $gambar,
        'negara' => $negara,
        'bendera' => $flag,
        'developer' => $developer,
    ];
}

// 5. Kelompokkan game berdasarkan negara
$groupedCountries = [];

foreach ($allItems as $item) {

    $negara = $item['negara'];

    if (!isset($groupedCountries[$negara])) {

        $groupedCountries[$negara] = [
            'bendera' => $item['bendera'],
            'games' => [],
        ];
    }

    $groupedCountries[$negara]['games'][] = $item;
}

// Urutkan berdasarkan nama negara
ksort($groupedCountries);

// 6. Filter negara aktif dari URL
$selectedCountry = isset($_GET['country'])
    ? trim($_GET['country'])
    : '';

$displayedCountries = $groupedCountries;

if ($selectedCountry !== '') {

    if (isset($groupedCountries[$selectedCountry])) {

        $displayedCountries = [
            $selectedCountry => $groupedCountries[$selectedCountry]
        ];

    } else {

        $displayedCountries = [];
    }
}

// 7. Pengaturan halaman
$pageTitle = 'Country Games - Game Wiki';
$activePage = 'country';
$pageStyle = 'css/country.css?v=1';

// Menggunakan nama file saat ini agar link filter tetap sesuai
$currentPage = basename($_SERVER['PHP_SELF']);

require_once 'includes/header.php';
?>

<div class="container main-layout">

    <main class="main-content">

        <!-- Header & Filter Negara -->
        <section class="card country-filter-bar">

            <div class="country-intro">

                <h1>
                    <i class="fa-solid fa-flag"></i>
                    Country Games
                </h1>

                <p>
                    Klasifikasi game berdasarkan negara asal
                    studio pengembangnya.
                </p>

            </div>

            <!-- Filter Negara -->
            <div class="country-filter-list">

                <a
                    href="<?= htmlspecialchars($currentPage); ?>"
                    class="country-pill <?= $selectedCountry === '' ? 'active' : ''; ?>"
                >
                    <i class="fa-solid fa-earth-asia"></i>

                    Semua

                    <span class="pill-count">
                        <?= count($allItems); ?>
                    </span>
                </a>

                <?php foreach ($groupedCountries as $countryName => $data): ?>

                    <a
                        href="<?= htmlspecialchars($currentPage); ?>?country=<?= urlencode($countryName); ?>"
                        class="country-pill <?= $selectedCountry === $countryName ? 'active' : ''; ?>"
                    >

                        <?php if (!empty($data['bendera'])): ?>

                            <img
                                src="<?= htmlspecialchars($data['bendera'], ENT_QUOTES, 'UTF-8'); ?>"
                                alt="Bendera <?= htmlspecialchars($countryName, ENT_QUOTES, 'UTF-8'); ?>"
                                style="width:24px; height:16px; object-fit:cover; border-radius:3px;"
                                loading="lazy"
                            />

                        <?php else: ?>

                            <i class="fa-solid fa-earth-asia"></i>

                        <?php endif; ?>

                        <?= htmlspecialchars($countryName, ENT_QUOTES, 'UTF-8'); ?>

                        <span class="pill-count">
                            <?= count($data['games']); ?>
                        </span>

                    </a>

                <?php endforeach; ?>

            </div>

        </section>

        <!-- Daftar Game Berdasarkan Negara -->
        <?php if (!empty($displayedCountries)): ?>

            <?php foreach ($displayedCountries as $countryName => $data): ?>

                <section class="card country-group-card">

                    <div class="country-group-header">

                        <div class="country-group-title">

                            <?php if (!empty($data['bendera'])): ?>

                                <img
                                    src="<?= htmlspecialchars($data['bendera'], ENT_QUOTES, 'UTF-8'); ?>"
                                    alt="Bendera <?= htmlspecialchars($countryName, ENT_QUOTES, 'UTF-8'); ?>"
                                    class="country-flag"
                                    style="width:32px; height:22px; object-fit:cover; border-radius:3px;"
                                    loading="lazy"
                                />

                            <?php else: ?>

                                <i class="fa-solid fa-earth-asia country-flag"></i>

                            <?php endif; ?>

                            <h2>
                                <?= htmlspecialchars($countryName, ENT_QUOTES, 'UTF-8'); ?>
                            </h2>

                        </div>

                        <span class="country-count-badge">
                            <?= count($data['games']); ?> Game
                        </span>

                    </div>

                    <!-- Grid Game -->
                    <div class="country-games-grid">

                        <?php foreach ($data['games'] as $game): ?>

                            <div class="country-game-card">

                                <div class="country-game-thumb">

                                    <?php if (!empty($game['gambar'])): ?>

                                        <img
                                            src="img/<?= htmlspecialchars($game['gambar'], ENT_QUOTES, 'UTF-8'); ?>"
                                            alt="<?= htmlspecialchars($game['judul'], ENT_QUOTES, 'UTF-8'); ?>"
                                            loading="lazy"
                                        />

                                    <?php else: ?>

                                        <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#18181b; color:#52525b;">

                                            <i
                                                class="fa-solid fa-gamepad"
                                                style="font-size:1.5rem;"
                                            ></i>

                                        </div>

                                    <?php endif; ?>

                                </div>

                                <div class="country-game-info">

                                    <h3>
                                        <?= htmlspecialchars($game['judul'], ENT_QUOTES, 'UTF-8'); ?>
                                    </h3>

                                    <span class="country-game-dev">

                                        <i class="fa-solid fa-building"></i>

                                        <?= htmlspecialchars($game['developer'], ENT_QUOTES, 'UTF-8'); ?>

                                    </span>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>

                </section>

            <?php endforeach; ?>

        <?php else: ?>

            <!-- Jika Data Tidak Ditemukan -->
            <section class="card country-empty">

                <i class="fa-solid fa-ghost"></i>

                <h3>
                    Belum ada game dari negara ini
                </h3>

            </section>

        <?php endif; ?>

    </main>

</div>

<?php require_once 'includes/footer.php'; ?>
