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

// Mapping developer untuk game dari tabel katalog_games
$katalogDevs = [
    'Shadow of the Colossus' => 'Team Ico / Japan Studio',
    'Monster Hunter Freedom Unite' => 'Capcom',
    'Minecraft' => 'Mojang Studios',
];

// Info singkat + path logo tiap studio developer
$devProfiles = [
    'Kairosoft Co., Ltd' => [
        'negara' => 'Jepang',
        'icon' => 'fa-utensils',
        'logo' => 'img/dev/kairo1.jpg',
        'desc' => 'Studio asal Jepang yang terkenal dengan game simulasi manajemen bergaya pixel art yang santai dan adiktif.',
    ],
    'Nintendo' => [
        'negara' => 'Jepang',
        'icon' => 'fa-gamepad',
        'logo' => 'img/dev/nintendo1.png',
        'desc' => 'Perusahaan game legendaris yang melahirkan banyak franchise ikonik seperti The Legend of Zelda dan Super Mario.',
    ],
    'The Pokémon Works' => [
        'negara' => 'Jepang',
        'icon' => 'fa-chess-knight',
        'logo' => 'img/dev/pw1.png',
        'desc' => 'Studio yang fokus mengembangkan pengalaman game dan pertarungan strategis di dunia Pokémon.',
    ],
    'Team Ico / Japan Studio' => [
        'negara' => 'Jepang',
        'icon' => 'fa-compass',
        'logo' => 'img/dev/ico1.png',
        'desc' => 'Dikenal dengan desain dunia yang sunyi, artistik, dan penceritaan emosional lewat gameplay yang ikonik.',
    ],
    'Capcom' => [
        'negara' => 'Jepang',
        'icon' => 'fa-shield-halved',
        'logo' => 'img/dev/capcom1.webp',
        'desc' => 'Developer besar asal Osaka yang sukses lewat seri aksi seperti Monster Hunter, Resident Evil, dan Street Fighter.',
    ],
    'Mojang Studios' => [
        'negara' => 'Swedia',
        'icon' => 'fa-cubes',
        'logo' => 'img/dev/moj1.jpg',
        'desc' => 'Studio asal Stockholm yang menciptakan Minecraft, game sandbox terlaris dengan komunitas modding terbesar di dunia.',
    ],
];

$allItems = [];

// 1. Ambil dari tabel games
$resultGames = $gameModel->getAllGames();
if ($resultGames) {
    while ($row = $resultGames->fetch_assoc()) {
        $judul = $row['judul'];
        $dev = !empty($row['developer']) ? trim($row['developer']) : ($katalogDevs[$judul] ?? 'Unknown Developer');
        $allItems[] = [
            'judul' => $judul,
            'gambar' => $row['gambar'],
            'developer' => $dev,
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
            $dev = $katalogDevs[$judul] ?? 'Unknown Developer';
            $allItems[] = [
                'judul' => $judul,
                'gambar' => $row['gambar'],
                'developer' => $dev,
            ];
        }
    }
}

// Kelompokkan game berdasarkan developer
$groupedDevs = [];
foreach ($allItems as $item) {
    $devName = $item['developer'];
    if (!isset($groupedDevs[$devName])) {
        $profile = $devProfiles[$devName] ?? [
            'negara' => 'Global',
            'icon' => 'fa-code',
            'logo' => '',
            'desc' => 'Studio pengembang game yang tercatat di database Game Wiki.',
        ];
        $groupedDevs[$devName] = [
            'negara' => $profile['negara'],
            'icon' => $profile['icon'],
            'logo' => $profile['logo'] ?? '',
            'desc' => $profile['desc'],
            'games' => [],
        ];
    }
    $groupedDevs[$devName]['games'][] = $item;
}
ksort($groupedDevs);

// Filter developer aktif dari URL (?dev=...)
$selectedDev = isset($_GET['dev']) ? trim($_GET['dev']) : '';
$displayedDevs = $groupedDevs;

if ($selectedDev !== '' && isset($groupedDevs[$selectedDev])) {
    $displayedDevs = [$selectedDev => $groupedDevs[$selectedDev]];
}

$pageTitle = 'Dev Game - Game Wiki';
$activePage = 'dev';
$pageStyle = 'css/dev.css?v=3';

require_once 'includes/header.php';
?>

    <div class="container main-layout">
      <main class="main-content">
        <!-- Header Singkat & Filter Developer -->
        <section class="card dev-filter-bar">
          <div class="dev-intro">
            <h1><i class="fa-solid fa-user"></i> Dev Game</h1>
            <p>Daftar studio pengembang di balik game-game yang ada di Game Wiki.</p>
          </div>

          <div class="dev-filter-list">
            <a
              href="Dev-Game.php"
              class="dev-pill <?= $selectedDev === '' ? 'active' : ''; ?>"
            >
              <i class="fa-solid fa-layer-group"></i>
              Semua
              <span class="pill-count"><?= count($groupedDevs); ?></span>
            </a>

            <?php foreach ($groupedDevs as $devName => $data): ?>
              <a
                href="Dev-Game.php?dev=<?= urlencode($devName); ?>"
                class="dev-pill <?= $selectedDev === $devName ? 'active' : ''; ?>"
              >
                <?php if (!empty($data['logo']) && file_exists($data['logo'])): ?>
                  <img
                    src="<?= htmlspecialchars($data['logo']); ?>"
                    alt="<?= htmlspecialchars($devName); ?>"
                    class="dev-pill-logo"
                  />
                <?php else: ?>
                  <i class="fa-solid <?= $data['icon']; ?>"></i>
                <?php endif; ?>
                <?= htmlspecialchars($devName); ?>
                <span class="pill-count"><?= count($data['games']); ?></span>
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
                        src="<?= htmlspecialchars($data['logo']); ?>"
                        alt="Logo <?= htmlspecialchars($devName); ?>"
                        class="dev-logo-img"
                      />
                    <?php else: ?>
                      <i class="fa-solid <?= $data['icon']; ?>"></i>
                    <?php endif; ?>
                  </div>
                  <div class="dev-studio-title">
                    <h2><?= htmlspecialchars($devName); ?></h2>
                    <span class="dev-country-tag">
                      <i class="fa-solid fa-location-dot"></i>
                      <?= htmlspecialchars($data['negara']); ?>
                    </span>
                  </div>
                  <span class="dev-count-badge">
                    <?= count($data['games']); ?> Game
                  </span>
                </div>

                <p class="dev-studio-desc"><?= htmlspecialchars($data['desc']); ?></p>

                <div class="dev-games-list">
                  <?php foreach ($data['games'] as $game): ?>
                    <div class="dev-game-item">
                      <div class="dev-game-thumb">
                        <img
                          src="img/<?= htmlspecialchars($game['gambar']); ?>"
                          alt="<?= htmlspecialchars($game['judul']); ?>"
                        />
                      </div>
                      <span class="dev-game-name"><?= htmlspecialchars($game['judul']); ?></span>
                    </div>
                  <?php endforeach; ?>
                </div>
              </section>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <section class="card dev-empty">
            <i class="fa-solid fa-ghost"></i>
            <h3>Developer tidak ditemukan</h3>
          </section>
        <?php endif; ?>
      </main>
    </div>

<?php require_once 'includes/footer.php'; ?>