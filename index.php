<?php
session_start();
require_once 'model/Game.php';

$gameModel = new Game();
$resultGames = $gameModel->getAllGames();
$totalGames = $gameModel->countGames();

// Tampung data game KHUSUS untuk Update Games (dinamis dari database)
$games = [];
while ($row = $resultGames->fetch_assoc()) {
    $games[] = $row;
}

// Array KHUSUS untuk Hero Slider (mendukung 'image' dan 'video')
// Kalau sudah punya video loop (.mp4), ganti 'file' & ubah 'tipe' jadi 'video'
$heroSlides = [
    [
        'judul' => 'JELAJAHI DUNIA GAME',
        'file'  => 'zelda2.mp4',
        'tipe'  => 'video'
    ],
    [
        'judul' => 'TEMUKAN PETUALANGAN BARU',
        'file'  => 'mc1.mp4',
        'tipe'  => 'video'
    ],
    [
        'judul' => 'PANDUAN & STRATEGI LENGKAP',
        'file'  => 'mc2.mp4',
        'tipe'  => 'video'
    ],
    [
        'judul' => 'ENSIKLOPEDIA PARA GAMERS',
        'file'  => 'zelda3.mp4',
        'tipe'  => 'video'
    ],
];
?>

<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Game Wiki</title>
    <link rel="stylesheet" href="css/style.css?v=4">
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    />
  </head>
  <body>
    <!-- HEADER (Style: Pokémon Wiki) -->
    <header class="site-header">
      <!-- 1. Global Header -->
      <div class="global-header">
        <div class="logo">
          <i class="fa-solid fa-crown zelda-icon"></i>
          <span class="logo-text">Game Wiki</span>
        </div>

        <div class="user-actions">
          <div class="search-box">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" placeholder="Search" />
          </div>

          <?php if (isset($_SESSION['login'])): ?>
            <a href="dashboard.php" class="btn-link" style="text-decoration: none; color: #facc15;">
              <i class="fa-solid fa-gauge"></i> Dashboard
            </a>
            <span class="btn-link" style="cursor: default;">
              <i class="fa-solid fa-user"></i> <?= htmlspecialchars($_SESSION['username']); ?>
            </span>
            <a href="logout.php" class="btn-primary" style="text-decoration: none; background-color: #dc3545;">Logout</a>
          <?php else: ?>
            <a href="login.php" class="btn-link" style="text-decoration: none;">Sign In</a>
            <a href="register.php" class="btn-primary" style="text-decoration: none;">Create Account</a>
          <?php endif; ?>
        </div>
      </div>

      <!-- Community Banner -->
      <div class="community-banner">
        <div class="community-container">
          <!-- Sisi Kiri: Atas (Title), Bawah (Nav) -->
          <div class="community-left">
            <div class="wiki-title">
              <i class="fa-solid fa-crown zelda-icon"></i>
              <h1>Game Wiki</h1>
            </div>
            <nav class="community-nav">
              <a href="#">Explore ▾</a>
              <a href="#">Franchise ▾</a>
              <a href="#">World ▾</a>
              <a href="#">Getting Started ▾</a>
            </nav>
          </div>

          <!-- Sisi Kanan Community Banner -->
          <div class="community-right">
            <!-- Elemen Halaman (Ikon Dokumen) -->
            <div class="stat-group">
              <span class="stat-num"><?= $totalGames ?></span>
              <i class="fa-regular fa-file-lines stat-icon"></i>
            </div>

            <!-- Garis Pembatas Vertikal -->
            <div class="divider">|</div>

            <!-- Elemen Komen (Angka 0 + Ikon Chat) -->
            <div class="stat-group">
              <span class="stat-num">0</span>
              <i class="fa-regular fa-comment-dots stat-icon"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Sub-navigation Bar -->
      <nav class="sub-nav">
        <a href="#" class="active">
          <i class="fa-solid fa-house"></i>
          <span>Home</span>
        </a>
        <a href="#">
          <i class="fa-solid fa-gamepad"></i>
          <span>Games</span>
        </a>
        <a href="#">
          <i class="fa-solid fa-layer-group"></i>
          <span>Genre Games</span>
        </a>
        <a href="#">
          <i class="fa-solid fa-clock-rotate-left"></i>
          <span>History Games</span>
        </a>
        <a href="#">
          <i class="fa-solid fa-flag"></i>
          <span>Country Games</span>
        </a>
        <a href="#">
          <i class="fa-solid fa-user"></i>
          <span>Dev Game</span>
        </a>
        <a href="#">
          <i class="fa-solid fa-users"></i>
          <span>Play Together</span>
        </a>
      </nav>
    </header>

    <!-- CONTENT (Style: Blox Fruits Wiki) -->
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
                      src="video/<?= htmlspecialchars($slide['file']); ?>"
                      class="hero-artwork"
                      autoplay
                      loop
                      muted
                      playsinline
                    ></video>
                  <?php else: ?>
                    <img
                      src="img/<?= htmlspecialchars($slide['file']); ?>"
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

            <!-- Tombol navigasi & titik indikator -->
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

    <!-- FOOTER (Style: Game Robot / Store Style) -->
    <footer class="site-footer">
      <div class="upper-footer">
        <div class="footer-col">
          <h5>Quick Links</h5>
          <ul>
            <li><a href="#">Home</a></li>
            <li><a href="#">Games</a></li>
            <li><a href="#">Play Together</a></li>
          </ul>
        </div>
        <div class="footer-col">
          <h5>Join Community</h5>
          <div class="subscribe-form">
            <input type="email" placeholder="Email address" />
            <button type="button">ENTER</button>
          </div>
        </div>
      </div>
    </footer>

    <script src="js/index.js"></script>
  </body>
</html>