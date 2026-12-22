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

// Fallback link unduh untuk 3 game dari tabel 'games'
$downloadLinks = [
    'One Piece: Grand Gourmet' => 'https://store.steampowered.com/app/3905010/ONE_PIECE_Grand_Gourmet/',
    'The Legend of Zelda: Ocarina of Time Remake' => 'https://www.nintendo.com/us/store/products/the-legend-of-zelda-ocarina-of-time-switch-2/',
    'Pokemon Champions' => 'https://play.google.com/store/apps/details?id=jp.pokemon.pokemonchampions&hl=id',
];

// Mapping platform khusus untuk 3 game dari tabel 'games'
$platforms = [
    'One Piece: Grand Gourmet' => 'PC (Steam)',
    'The Legend of Zelda: Ocarina of Time Remake' => 'Nintendo Switch 2',
    'Pokemon Champions' => 'Android / Mobile',
];

$allGames = [];

// 1. Ambil dari tabel katalog_games
$resultKatalog = $conn->query("SELECT * FROM katalog_games ORDER BY id_katalog DESC");
if ($resultKatalog) {
    while ($row = $resultKatalog->fetch_assoc()) {
        $allGames[] = $row;
    }
}

// 2. Gabungkan juga game dari tabel games (Artikel Game)
$resultGames = $gameModel->getAllGames();
if ($resultGames) {
    while ($row = $resultGames->fetch_assoc()) {
        $judul = $row['judul'];
        $allGames[] = [
            'judul' => $judul,
            'gambar' => $row['gambar'],
            'platform' => $platforms[$judul] ?? 'PC / Console',
            'link_download' => $downloadLinks[$judul] ?? ('detail.php?id=' . $row['id_game']),
        ];
    }
}

// Filter pencarian dari search bar
$keyword = isset($_GET['q']) ? trim($_GET['q']) : '';
$filteredGames = $allGames;

if ($keyword !== '') {
    $filteredGames = array_filter($allGames, function ($game) use ($keyword) {
        return stripos($game['judul'], $keyword) !== false
            || stripos($game['platform'], $keyword) !== false;
    });
}

$pageTitle = 'Games - Game Wiki';
$activePage = 'games';
$pageStyle = 'css/Games.css?v=2';

require_once 'includes/header.php';
?>
    <div class="container main-layout">
      <main class="main-content">
        <!-- Search Bar Simpel -->
        <section class="card catalog-toolbar">
          <form action="Games.php" method="GET" class="catalog-search-form">
            <div class="catalog-search-input">
              <i class="fa-solid fa-magnifying-glass"></i>
              <input
                type="text"
                name="q"
                placeholder="Cari judul game atau platform..."
                value="<?= htmlspecialchars($keyword); ?>"
              />
            </div>
            <button type="submit" class="btn-primary">Cari</button>
            <?php if ($keyword !== ''): ?>
              <a href="Games.php" class="btn-reset">Reset</a>
            <?php endif; ?>
          </form>

          <?php if ($keyword !== ''): ?>
            <p class="search-info">
              Menampilkan hasil untuk: <strong>"<?= htmlspecialchars($keyword); ?>"</strong>
            </p>
          <?php endif; ?>
        </section>

        <!-- Daftar Game Horizontal dari katalog_games -->
        <section class="card games-list-card">
          <?php if (!empty($filteredGames)): ?>
            <div class="games-horizontal-list">
              <?php foreach ($filteredGames as $game): ?>
                <a
                  href="<?= htmlspecialchars($game['link_download']); ?>"
                  class="game-row-card"
                  target="_blank"
                  rel="noopener noreferrer"
                >
                  <div class="game-row-thumb">
                    <img
                      src="img/<?= htmlspecialchars($game['gambar']); ?>"
                      alt="<?= htmlspecialchars($game['judul']); ?>"
                    />
                  </div>
                  <div class="game-row-info">
                    <h3><?= htmlspecialchars($game['judul']); ?></h3>
                    <span class="game-row-sub">
                      <i class="fa-solid fa-desktop"></i>
                      <?= htmlspecialchars($game['platform'] ?: 'PC / Console'); ?>
                    </span>
                  </div>
                  <div class="game-row-action">
                    <span class="btn-download-badge">
                      <i class="fa-solid fa-download"></i> Unduh
                    </span>
                  </div>
                </a>
              <?php endforeach; ?>
            </div>
          <?php else: ?>
            <div class="empty-state">
              <i class="fa-solid fa-ghost"></i>
              <h3>Game tidak ditemukan</h3>
              <p>Belum ada game di katalog atau coba kata kunci lain.</p>
              <a href="Games.php" class="btn-primary" style="text-decoration: none; display: inline-block; margin-top: 12px;">
                Tampilkan Semua Game
              </a>
            </div>
          <?php endif; ?>
        </section>
      </main>
    </div>

<?php require_once 'includes/footer.php'; ?>