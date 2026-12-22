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
$conn->set_charset("utf8mb4");

// 1. Ambil cover gambar cadangan dari tabel games & katalog_games berdasarkan judul
$gameImages = [];

$resultGames = $gameModel->getAllGames();
if ($resultGames) {
    while ($row = $resultGames->fetch_assoc()) {
        $gameImages[$row['judul']] = $row['gambar'];
    }
}

$checkKatalog = $conn->query("SHOW TABLES LIKE 'katalog_games'");
if ($checkKatalog && $checkKatalog->num_rows > 0) {
    $resultKatalog = $conn->query("SELECT judul, gambar FROM katalog_games");
    if ($resultKatalog) {
        while ($row = $resultKatalog->fetch_assoc()) {
            $gameImages[$row['judul']] = $row['gambar'];
        }
    }
}

// 2. Ambil semua data game & genre langsung dari tabel game_meta
$allItems = [];
$resMeta = $conn->query("
    SELECT judul, gambar, genre
    FROM game_meta
    WHERE genre IS NOT NULL AND TRIM(genre) != ''
    ORDER BY judul ASC
");

if ($resMeta) {
    while ($row = $resMeta->fetch_assoc()) {
        $cover = !empty($row['gambar'])
            ? $row['gambar']
            : ($gameImages[$row['judul']] ?? '');

        $allItems[] = [
            'judul'  => $row['judul'],
            'gambar' => $cover,
            'genre'  => trim($row['genre']),
        ];
    }
}

// Fungsi memecah genre gabungan jadi satu-satu
function splitGenres($genreString) {
    $g = trim($genreString);
    $customMap = [
        'Action RPG' => ['Action', 'RPG'],
        'Action-Adventure' => ['Action', 'Adventure'],
    ];

    if (isset($customMap[$g])) {
        return $customMap[$g];
    }

    $parts = explode('/', $g);
    $result = [];
    foreach ($parts as $part) {
        $clean = trim($part);
        if ($clean === '') continue;

        if (isset($customMap[$clean])) {
            $result = array_merge($result, $customMap[$clean]);
        } else {
            $result[] = $clean;
        }
    }
    return $result;
}

// Kelompokkan game per SATU genre
$groupedGames = [];
foreach ($allItems as $item) {
    $genres = array_unique(splitGenres($item['genre']));
    foreach ($genres as $singleGenre) {
        $itemCopy = $item;
        $itemCopy['genre'] = $singleGenre;
        $groupedGames[$singleGenre][] = $itemCopy;
    }
}
ksort($groupedGames);

// Filter genre aktif dari URL (?genre=...)
$selectedGenre = isset($_GET['genre']) ? trim($_GET['genre']) : '';
$displayedGroups = $groupedGames;

if ($selectedGenre !== '' && isset($groupedGames[$selectedGenre])) {
    $displayedGroups = [$selectedGenre => $groupedGames[$selectedGenre]];
}

// Ikon otomatis per genre
function getGenreIcon($genre) {
    $g = strtolower($genre);
    if ($g === 'action') return 'fa-bolt';
    if ($g === 'adventure') return 'fa-compass';
    if (strpos($g, 'rpg') !== false) return 'fa-shield-halved';
    if (strpos($g, 'moba') !== false) return 'fa-swords';
    if (strpos($g, 'sandbox') !== false || strpos($g, 'survival') !== false) return 'fa-cubes';
    if (strpos($g, 'strategy') !== false) return 'fa-chess-knight';
    if (strpos($g, 'simulation') !== false || strpos($g, 'casual') !== false) return 'fa-utensils';
    return 'fa-gamepad';
}

$pageTitle = 'Genre Games - Game Wiki';
$activePage = 'genre';
$pageStyle = 'css/genre.css?v=2';

require_once 'includes/header.php';
?>

    <div class="container main-layout">
      <main class="main-content">
        <!-- Filter Genre (Pill Buttons) -->
        <section class="card genre-filter-bar">
          <div class="genre-filter-list">
            <a
              href="Genre-Games.php"
              class="genre-pill <?= $selectedGenre === '' ? 'active' : ''; ?>"
            >
              <i class="fa-solid fa-layer-group"></i>
              Semua
              <span class="pill-count"><?= count($allItems); ?></span>
            </a>

            <?php foreach ($groupedGames as $genreName => $gamesInGenre): ?>
              <a
                href="Genre-Games.php?genre=<?= urlencode($genreName); ?>"
                class="genre-pill <?= $selectedGenre === $genreName ? 'active' : ''; ?>"
              >
                <i class="fa-solid <?= getGenreIcon($genreName); ?>"></i>
                <?= htmlspecialchars($genreName); ?>
                <span class="pill-count"><?= count($gamesInGenre); ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Daftar Pengklasifikasian Per Genre (Tanpa Link) -->
        <?php if (!empty($displayedGroups)): ?>
          <?php foreach ($displayedGroups as $genreName => $gamesInGenre): ?>
            <section class="card genre-group-card">
              <div class="genre-group-header">
                <div class="genre-group-title">
                  <i class="fa-solid <?= getGenreIcon($genreName); ?>"></i>
                  <h2><?= htmlspecialchars($genreName); ?></h2>
                </div>
                <span class="genre-count-badge">
                  <?= count($gamesInGenre); ?> Game
                </span>
              </div>

              <div class="genre-games-grid">
                <?php foreach ($gamesInGenre as $game): ?>
                  <div class="genre-game-card">
                    <div class="genre-game-thumb">
                      <?php if (!empty($game['gambar'])): ?>
                        <img
                          src="img/<?= htmlspecialchars($game['gambar']); ?>"
                          alt="<?= htmlspecialchars($game['judul']); ?>"
                        />
                      <?php else: ?>
                        <div style="width:100%; height:100%; display:flex; align-items:center; justify-content:center; background:#18181b; color:#52525b;">
                          <i class="fa-solid fa-gamepad" style="font-size:1.5rem;"></i>
                        </div>
                      <?php endif; ?>
                    </div>
                    <div class="genre-game-info">
                      <h3><?= htmlspecialchars($game['judul']); ?></h3>
                      <span class="genre-game-tag">
                        <i class="fa-solid fa-tag"></i>
                        <?= htmlspecialchars($game['genre']); ?>
                      </span>
                    </div>
                  </div>
                <?php endforeach; ?>
              </div>
            </section>
          <?php endforeach; ?>
        <?php else: ?>
          <section class="card genre-empty">
            <i class="fa-solid fa-ghost"></i>
            <h3>Belum ada game di genre ini</h3>
          </section>
        <?php endif; ?>
      </main>
    </div>

<?php require_once 'includes/footer.php'; ?>