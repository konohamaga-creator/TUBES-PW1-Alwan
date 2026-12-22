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

// Ambil gambar game cadangan dari tabel games & katalog_games berdasarkan judul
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

// Ambil daftar game multiplayer langsung dari tabel game_meta
$multiplayerGames = [];
$resPlay = $conn->query("
    SELECT judul, gambar, modes, players, platform, deskripsi_mabar, tip_mabar
    FROM game_meta
    WHERE is_multiplayer = 1
    ORDER BY judul ASC
");

if ($resPlay) {
    while ($row = $resPlay->fetch_assoc()) {
        // Pecah string modes (dipisah koma) menjadi array rapi
        $modesArray = [];
        if (!empty($row['modes'])) {
            foreach (explode(',', $row['modes']) as $m) {
                $m = trim($m);
                if ($m !== '') {
                    $modesArray[] = $m;
                }
            }
        }

        // Prioritaskan gambar di game_meta, jika kosong pakai dari games/katalog_games
        $cover = !empty($row['gambar'])
            ? $row['gambar']
            : ($gameImages[$row['judul']] ?? '');

        $multiplayerGames[] = [
            'judul'    => $row['judul'],
            'gambar'   => $cover,
            'modes'    => $modesArray,
            'players'  => $row['players'] ?: 'Multiplayer',
            'platform' => $row['platform'] ?: 'Multi-Platform',
            'desc'     => $row['deskripsi_mabar'] ?: 'Main bareng teman jadi lebih seru!',
            'tip'      => $row['tip_mabar'] ?: 'Pastikan koneksi stabil dan versi game sama.',
        ];
    }
}

// Kumpulkan semua mode unik untuk tombol filter
$allModes = [];
foreach ($multiplayerGames as $game) {
    foreach ($game['modes'] as $mode) {
        $allModes[$mode] = ($allModes[$mode] ?? 0) + 1;
    }
}
ksort($allModes);

// Filter mode aktif dari URL (?mode=...)
$selectedMode = isset($_GET['mode']) ? trim($_GET['mode']) : '';
$displayedGames = $multiplayerGames;

if ($selectedMode !== '') {
    $displayedGames = array_filter($multiplayerGames, function ($game) use ($selectedMode) {
        return in_array($selectedMode, $game['modes'], true);
    });
}

// Ikon otomatis per mode
function getModeIcon($mode) {
    $m = strtolower($mode);
    if (strpos($m, 'co-op') !== false) return 'fa-handshake';
    if (strpos($m, 'online') !== false) return 'fa-globe';
    if (strpos($m, 'lokal') !== false || strpos($m, 'ad-hoc') !== false) return 'fa-wifi';
    if (strpos($m, 'cross') !== false) return 'fa-shuffle';
    return 'fa-users';
}

$pageTitle = 'Play Together - Game Wiki';
$activePage = 'play';
$pageStyle = 'css/play-together.css?v=1';

require_once 'includes/header.php';
?>

    <div class="container main-layout">
      <main class="main-content">
        <!-- Header Singkat & Filter Mode Mabar -->
        <section class="card play-filter-bar">
          <div class="play-intro">
            <h1><i class="fa-solid fa-users"></i> Play Together</h1>
            <p>Kumpulan game seru untuk dimainkan bareng teman, lengkap dengan mode multiplayer dan tips mabar.</p>
          </div>

          <div class="play-filter-list">
            <a
              href="Play-Together.php"
              class="play-pill <?= $selectedMode === '' ? 'active' : ''; ?>"
            >
              <i class="fa-solid fa-layer-group"></i>
              Semua Mode
              <span class="pill-count"><?= count($multiplayerGames); ?></span>
            </a>

            <?php foreach ($allModes as $modeName => $count): ?>
              <a
                href="Play-Together.php?mode=<?= urlencode($modeName); ?>"
                class="play-pill <?= $selectedMode === $modeName ? 'active' : ''; ?>"
              >
                <i class="fa-solid <?= getModeIcon($modeName); ?>"></i>
                <?= htmlspecialchars($modeName); ?>
                <span class="pill-count"><?= $count; ?></span>
              </a>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Daftar Game Mabar -->
        <?php if (!empty($displayedGames)): ?>
          <div class="play-cards-grid">
            <?php foreach ($displayedGames as $game): ?>
              <section class="card play-game-card">
                <div class="play-game-thumb">
                  <?php if (!empty($game['gambar'])): ?>
                    <img
                      src="img/<?= htmlspecialchars($game['gambar']); ?>"
                      alt="<?= htmlspecialchars($game['judul']); ?>"
                    />
                  <?php else: ?>
                    <div class="play-thumb-fallback">
                      <i class="fa-solid fa-gamepad"></i>
                    </div>
                  <?php endif; ?>
                </div>

                <div class="play-game-body">
                  <h2><?= htmlspecialchars($game['judul']); ?></h2>

                  <div class="play-mode-tags">
                    <?php foreach ($game['modes'] as $mode): ?>
                      <span class="play-mode-badge">
                        <i class="fa-solid <?= getModeIcon($mode); ?>"></i>
                        <?= htmlspecialchars($mode); ?>
                      </span>
                    <?php endforeach; ?>
                  </div>

                  <p class="play-game-desc"><?= htmlspecialchars($game['desc']); ?></p>

                  <div class="play-meta-list">
                    <div class="play-meta-item">
                      <i class="fa-solid fa-user-group"></i>
                      <span><?= htmlspecialchars($game['players']); ?></span>
                    </div>
                    <div class="play-meta-item">
                      <i class="fa-solid fa-desktop"></i>
                      <span><?= htmlspecialchars($game['platform']); ?></span>
                    </div>
                  </div>

                  <div class="play-tip-box">
                    <i class="fa-solid fa-lightbulb"></i>
                    <span><?= htmlspecialchars($game['tip']); ?></span>
                  </div>
                </div>
              </section>
            <?php endforeach; ?>
          </div>
        <?php else: ?>
          <section class="card play-empty">
            <i class="fa-solid fa-ghost"></i>
            <h3>Belum ada game di mode ini</h3>
          </section>
        <?php endif; ?>

        <!-- Info Singkat Checklist Sebelum Mabar -->
        <section class="card play-checklist-card">
          <h3><i class="fa-solid fa-circle-check"></i> Checklist Cepat Sebelum Mabar</h3>
          <div class="play-checklist-grid">
            <div class="checklist-item">
              <i class="fa-solid fa-code-branch"></i>
              <div>
                <h4>Samakan Versi</h4>
                <p>Pastikan semua pemain memakai versi patch dan mod yang sama agar tidak gagal konek.</p>
              </div>
            </div>
            <div class="checklist-item">
              <i class="fa-solid fa-headset"></i>
              <div>
                <h4>Komunikasi</h4>
                <p>Gunakan voice chat agar koordinasi saat berburu bos atau bertarung jadi lebih kompak.</p>
              </div>
            </div>
            <div class="checklist-item">
              <i class="fa-solid fa-signal"></i>
              <div>
                <h4>Koneksi Stabil</h4>
                <p>Pilih server atau host dengan ping terendah supaya permainan tetap mulus tanpa lag.</p>
              </div>
            </div>
          </div>
        </section>
      </main>
    </div>

<?php require_once 'includes/footer.php'; ?>