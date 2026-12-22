<?php
if (!isset($pageTitle)) {
    $pageTitle = 'Game Wiki';
}
if (!isset($activePage)) {
    $activePage = '';
}
if (!isset($totalGames)) {
    $totalGames = 0;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($pageTitle); ?></title>
    <link rel="stylesheet" href="css/style.css?v=5">
    <?php if (!empty($pageStyle)): ?>
      <link rel="stylesheet" href="<?= htmlspecialchars($pageStyle); ?>">
    <?php endif; ?>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css"
    />
  </head>
  <body>
    <!-- HEADER -->
    <header class="site-header">
      <!-- 1. Global Header -->
      <div class="global-header">
        <div class="logo">
          <i class="fa-solid fa-crown zelda-icon"></i>
          <span class="logo-text">Game Wiki</span>
        </div>

        <div class="user-actions">
          <form class="search-box" action="games.php" method="GET">
            <i class="fa-solid fa-magnifying-glass search-icon"></i>
            <input type="text" name="q" placeholder="Search games..." value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q']) : ''; ?>" />
          </form>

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
          <div class="community-left">
            <div class="wiki-title">
              <i class="fa-solid fa-crown zelda-icon"></i>
              <h1>Game Wiki</h1>
            </div>
            <nav class="community-nav">
              <a href="games.php">Explore ▾</a>
              <a href="genre.php">Franchise ▾</a>
              <a href="country.php">World ▾</a>
              <a href="history.php">Getting Started ▾</a>
            </nav>
          </div>

          <div class="community-right">
            <div class="stat-group">
              <span class="stat-num"><?= $totalGames ?></span>
              <i class="fa-regular fa-file-lines stat-icon"></i>
            </div>

            <div class="divider">|</div>

            <div class="stat-group">
              <span class="stat-num">0</span>
              <i class="fa-regular fa-comment-dots stat-icon"></i>
            </div>
          </div>
        </div>
      </div>

      <!-- Sub-navigation Bar -->
      <nav class="sub-nav">
        <a href="index.php" class="<?= $activePage === 'home' ? 'active' : '' ?>">
          <i class="fa-solid fa-house"></i>
          <span>Home</span>
        </a>
        <a href="games.php" class="<?= $activePage === 'games' ? 'active' : '' ?>">
          <i class="fa-solid fa-gamepad"></i>
          <span>Games</span>
        </a>
        <a href="Genre-Games.php" class="<?= $activePage === 'genre' ? 'active' : '' ?>">
          <i class="fa-solid fa-layer-group"></i>
          <span>Genre Games</span>
        </a>
        <a href="History-Games.php" class="<?= $activePage === 'history' ? 'active' : '' ?>">
          <i class="fa-solid fa-clock-rotate-left"></i>
          <span>History Games</span>
        </a>
        <a href="Country-Games.php" class="<?= $activePage === 'country' ? 'active' : '' ?>">
          <i class="fa-solid fa-flag"></i>
          <span>Country Games</span>
        </a>
        <a href="Dev-Game.php" class="<?= $activePage === 'dev' ? 'active' : '' ?>">
          <i class="fa-solid fa-user"></i>
          <span>Dev Game</span>
        </a>
        <a href="Play-Together.php" class="<?= $activePage === 'play' ? 'active' : '' ?>">
          <i class="fa-solid fa-users"></i>
          <span>Play Together</span>
        </a>
      </nav>
    </header>