<?php
session_start();
require_once 'model/Game.php';

$gameModel = new Game();
$totalGames = $gameModel->countGames(); // angka statistik di header

// Koneksi ke database db_gamewiki
$conn = new mysqli("localhost", "root", "", "db_gamewiki");
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}

// Mapping negara asal berdasarkan judul game (bebas tambah/ubah sesuai gamemu)
$countryMap = [
    'One Piece: Grand Gourmet' => [
        'negara' => 'Jepang',
        'bendera' => '🇯🇵',
        'developer' => 'Kairosoft Co., Ltd',
    ],
    'The Legend of Zelda: Ocarina of Time Remake' => [
        'negara' => 'Jepang',
        'bendera' => '🇯🇵',
        'developer' => 'Nintendo',
    ],
    'Pokemon Champions' => [
        'negara' => 'Jepang',
        'bendera' => '🇯🇵',
        'developer' => 'The Pokémon Works',
    ],
    'Shadow of the Colossus' => [
        'negara' => 'Jepang',
        'bendera' => '🇯🇵',
        'developer' => 'Team Ico / Japan Studio',
    ],
    'Monster Hunter Freedom Unite' => [
        'negara' => 'Jepang',
        'bendera' => '🇯🇵',
        'developer' => 'Capcom',
    ],
    'Minecraft' => [
        'negara' => 'Swedia',
        'bendera' => '🇸🇪',
        'developer' => 'Mojang Studios',
    ],
];

$allItems = [];

// 1. Ambil dari tabel games
$resultGames = $gameModel->getAllGames();
if ($resultGames) {
    while ($row = $resultGames->fetch_assoc()) {
        $judul = $row['judul'];
        $info = $countryMap[$judul] ?? [
            'negara' => 'Lainnya',
            'bendera' => '🌍',
            'developer' => $row['developer'] ?? 'Unknown',
        ];
        $allItems[] = [
            'judul' => $judul,
            'gambar' => $row['gambar'],
            'negara' => $info['negara'],
            'bendera' => $info['bendera'],
            'developer' => !empty($row['developer']) ? $row['developer'] : $info['developer'],
        ];
    }
}

// 2. Ambil dari tabel katalog_games
$checkKatalog = $conn->query("SHOW TABLES LIKE 'katalog_games'");
if ($checkKatalog && $checkKatalog->num_rows > 0) {
    $resultKatalog = $conn->query("SELECT * FROM katalog_games ORDER BY id_katalog DESC");
    if ($resultKatalog) {
        while ($row = $resultKatalog->fetch_assoc()) {
            $judul = $row['judul'];
            $info = $countryMap[$judul] ?? [
                'negara' => 'Lainnya',
                'bendera' => '🌍',
                'developer' => 'Unknown',
            ];
            $allItems[] = [
                'judul' => $judul,
                'gambar' => $row['gambar'],
                'negara' => $info['negara'],
                'bendera' => $info['bendera'],
                'developer' => $info['developer'],
            ];
        }
    }
}

// Kelompokkan game berdasarkan negara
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
ksort($groupedCountries);

// Filter negara aktif dari URL (?country=...)
$selectedCountry = isset($_GET['country']) ? trim($_GET['country']) : '';
$displayedCountries = $groupedCountries;

if ($selectedCountry !== '' && isset($groupedCountries[$selectedCountry])) {
    $displayedCountries = [$selectedCountry => $groupedCountries[$selectedCountry]];
}

$pageTitle = 'Country Games - Game Wiki';
$activePage = 'country';
$pageStyle = 'css/country.css?v=1';

require_once 'includes/header.php';
?>

    <div class="container main-layout">
      <main class="main-content">
        <!-- Header Singkat & Filter Negara -->
        <section class="card country-filter-bar">
          <div class="country-intro">
            <h1><i class="fa-solid fa-flag"></i> Country Games</h1>
            <p>Klasifikasi game berdasarkan negara asal studio pengembangnya.</p>
          </div>

          <div class="country-filter-list">
            <a
              href="Country-Games.php"
              class="country-pill <?= $selectedCountry === '' ? 'active' : ''; ?>"
            >
              <i class="fa-solid fa-earth-asia"></i>
              Semua
              <span class="pill-count"><?= count($allItems); ?></span>
            </a>

            <?php foreach ($groupedCountries as $countryName => $data): ?>
              <a
                href="Country-Games.php?country=<?= urlencode($countryName); ?>"
                class="country-pill <?= $selectedCountry === $countryName ? 'active' : ''; ?>"
              >
                <span><?= $data['bendera']; ?></span>
                <?= htmlspecialchars($countryName); ?>
                <span class="pill-count"><?= count($data['games']); ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Daftar Pengklasifikasian Per Negara -->
        <?php if (!empty($displayedCountries)): ?>
          <?php foreach ($displayedCountries as $countryName => $data): ?>
            <section class="card country-group-card">
              <div class="country-group-header">
                <div class="country-group-title">
                  <span class="country-flag"><?= $data['bendera']; ?></span>
                  <h2><?= htmlspecialchars($countryName); ?></h2>
                </div>
                <span class="country-count-badge">
                  <?= count($data['games']); ?> Game
                </span>
              </div>

              <div class="country-games-grid">
                <?php foreach ($data['games'] as $game): ?>
                  <div class="country-game-card">
                    <div class="country-game-thumb">
                      <img
                        src="img/<?= htmlspecialchars($game['gambar']); ?>"
                        alt="<?= htmlspecialchars($game['judul']); ?>"
                      />
                    </div>
                    <div class="country-game-info">
                      <h3><?= htmlspecialchars($game['judul']); ?></h3>
                      <span class="country-game-dev">
                        <i class="fa-solid fa-building"></i>
                        <?= htmlspecialchars($game['developer']); ?>
                      </span>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endforeach; ?>
        <?php else: ?>
          <section class="card country-empty">
            <i class="fa-solid fa-ghost"></i>
            <h3>Belum ada game dari negara ini</h3>
          </section>
        <?php endif; ?>
      </main>
    </div>

<?php require_once 'includes/footer.php'; ?>