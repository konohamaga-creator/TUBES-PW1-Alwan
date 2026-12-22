<?php
session_start();
require_once 'model/Game.php';

$gameModel = new Game();
$resultGames = $gameModel->getAllGames();
$totalGames = $gameModel->countGames();

// Tampung data game KHUSUS untuk Update Games
$games = [];
while ($row = $resultGames->fetch_assoc()) {
    $games[] = $row;
}

// Array KHUSUS untuk Hero Slider (mendukung 'image' dan 'video')
$heroSlides = [
    [
        'judul' => 'JELAJAHI DUNIA GAME',
        'file'  => 'video/zelda2.mp4',
        'tipe'  => 'video'
    ],
    [
        'judul' => 'TEMUKAN PETUALANGAN BARU',
        'file'  => 'video/mc1.mp4',
        'tipe'  => 'video'
    ],
    [
        'judul' => 'PANDUAN & STRATEGI LENGKAP',
        'file'  => 'video/mc2.mp4',
        'tipe'  => 'video'
    ],
    [
        'judul' => 'ENSIKLOPEDIA PARA GAMERS',
        'file'  => 'video/zelda3.mp4',
        'tipe'  => 'video'
    ],
];

$pageTitle = 'Game Wiki';
$activePage = 'home';
$pageScript = 'js/index.js';

require_once 'includes/header.php';
?>

    <!-- CONTENT -->
    <div class="container main-layout">
      <main class="main-content">
        <!-- Welcome Box (Hero Slider) -->
        <section class="card welcome-box">
          <h2>Welcome to Game Wiki!</h2>
          <div class="welcome-banner" id="heroViewport">
            <div class="hero-slider">
              <?php foreach ($heroSlides as $i => $slide): ?>
                <div class="hero-slide <?= $i === 0 ? 'active' : '' ?>">
                  <?php if ($slide['tipe'] === 'video'): ?>
                    <video
                      src="<?= htmlspecialchars($slide['file']); ?>"
                      class="hero-artwork"
                      autoplay
                      loop
                      muted
                      playsinline
                    ></video>
                  <?php else: ?>
                    <img
                      src="<?= htmlspecialchars($slide['file']); ?>"
                      alt="<?= htmlspecialchars($slide['judul']); ?>"
                      class="hero-artwork"
                    />
                  <?php endif; ?>
                  <div class="banner-overlay">
                    <h3><?= htmlspecialchars($slide['judul']); ?></h3>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <button type="button" class="hero-nav prev" id="heroPrev" aria-label="Slide sebelumnya">
              <i class="fa-solid fa-chevron-left"></i>
            </button>
            <button type="button" class="hero-nav next" id="heroNext" aria-label="Slide berikutnya">
              <i class="fa-solid fa-chevron-right"></i>
            </button>
            <div class="hero-dots" id="heroDots"></div>
          </div>

          <p class="stats-text">
            Selamat datang di Game Wiki! Ini adalah tempat berkumpulnya para
            pemain untuk berbagi ilmu, strategi, dan panduan lengkap tentang
            Game. Baik kamu seorang pemula yang baru mulai petualangan atau
            pemain veteran yang mencari data stat mendalam, wiki ini punya semua
            yang kamu butuhkan. Mari bersama-sama melengkapi ensiklopedia ini!
            Jangan ragu untuk menjelajah, memperbarui informasi, atau
            berkontribusi pada artikel-artikel yang ada. Selamat menjelajah,
            Gamers!
          </p>
        </section>

        <!-- Update Highlights -->
        <section class="card updates-section">
          <h3>Update Games</h3>
          <div class="updates-grid">
            <?php foreach ($games as $game) : ?>
              <a href="detail.php?id=<?= $game['id_game']; ?>" class="update-card" style="text-decoration: none; color: inherit;">
                <div class="thumb">
                  <img src="img/<?= htmlspecialchars($game['gambar']); ?>" alt="<?= htmlspecialchars($game['judul']); ?>" />
                </div>
                <p><?= htmlspecialchars($game['judul']); ?></p>
              </a>
            <?php endforeach; ?>
          </div>
        </section>
      </main>
    </div>

<?php require_once 'includes/footer.php'; ?>