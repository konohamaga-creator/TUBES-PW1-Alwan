<?php
session_start();
require_once 'config/Koneksi.php';

$db = new Koneksi();
$conn = $db->getConnection();
$resultGames = $conn->query("SELECT * FROM games ORDER BY id_game DESC");
?>



<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Game Wiki</title>
    <link rel="stylesheet" href="style.css" />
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
          <button class="btn-link">Sign In</button>
          <button class="btn-primary">Create Account</button>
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
            <!-- Elemen Halaman (Angka 1 + Ikon Dokumen) -->
            <div class="stat-group">
              <span class="stat-num">1</span>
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
        <!-- Welcome Box -->
        <section class="card welcome-box">
          <h2>Welcome to Game Wiki!</h2>
          <div class="welcome-banner">
            <img
              src="zelda2.jpg"
              alt="Featured Game Artwork"
              class="hero-artwork"
            />
            <div class="banner-overlay">
              <i class="fa-solid fa-shield-halved main-logo-icon"></i>
              <h3>JELAJAHI DUNIA GAME</h3>
            </div>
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
            <div class="update-card">
              <div class="thumb">
                <img src="pokemon1.jpg" alt="Pokemon Champions" />
              </div>
              <p>Pokemon Champions</p>
            </div>
            <div class="update-card">
              <div class="thumb">
                <img
                  src="zelda1.jpg"
                  alt="The Legend of Zelda: Ocarina of Time Remake"
                />
              </div>
              <p>The Legend of Zelda: Ocarina of Time Remake</p>
            </div>
            <div class="update-card">
              <div class="thumb">
                <img src="onepiece1.jpg" alt="One Piece: Grand Gourmet" />
              </div>
              <p>One Piece: Grand Gourmet</p>
            </div>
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
  </body>
</html>
