<?php
session_start();
require_once 'model/Game.php';

$gameModel = new Game();
$totalGames = $gameModel->countGames(); // angka statistik di header

// Data timeline sejarah game per era
$historyEras = [
    [
        'id' => 'arcade',
        'label' => '1970-an',
        'title' => 'Era Awal & Kejayaan Arcade',
        'icon' => 'fa-ghost',
        'summary' => 'Video game mulai dikenal luas melalui mesin arcade di tempat umum dan konsol rumahan generasi pertama.',
        'highlights' => [
            ['year' => '1972', 'event' => 'Pong (Atari)', 'desc' => 'Salah satu game arcade tersukses pertama yang memicu lahirnya industri video game modern.'],
            ['year' => '1978', 'event' => 'Space Invaders', 'desc' => 'Mempopulerkan sistem skor tertinggi (high score) dan genre shoot \'em up.'],
            ['year' => '1980', 'event' => 'Pac-Man', 'desc' => 'Melahirkan karakter ikonik pertama di dunia game yang populer lintas usia.'],
        ],
    ],
    [
        'id' => '8bit-16bit',
        'label' => '1980–1994',
        'title' => 'Era 8-Bit & 16-Bit Konsol',
        'icon' => 'fa-gamepad',
        'summary' => 'Munculnya Nintendo (NES/SNES) dan Sega membangkitkan industri game rumahan dengan cerita, musik ikonik, dan franchise legendaris.',
        'highlights' => [
            ['year' => '1985', 'event' => 'Super Mario Bros.', 'desc' => 'Menetapkan standar game platformer dengan desain level kreatif dan gameplay presisi.'],
            ['year' => '1986', 'event' => 'The Legend of Zelda', 'desc' => 'Memperkenalkan dunia eksplorasi terbuka dan fitur penyimpanan progres (save file).'],
            ['year' => '1991', 'event' => 'Sonic & Street Fighter II', 'desc' => 'Era perang konsol 16-bit dan meledaknya genre fighting di seluruh dunia.'],
        ],
    ],
    [
        'id' => '3d-era',
        'label' => '1995–2009',
        'title' => 'Revolusi Grafis 3D & Konsol Modern',
        'icon' => 'fa-cube',
        'summary' => 'Peralihan dari grafis 2D ke 3D mengubah cara pemain mengeksplorasi dunia game, diikuti hadirnya PlayStation, PS2, Xbox, dan PSP.',
        'highlights' => [
            ['year' => '1998', 'event' => 'The Legend of Zelda: Ocarina of Time', 'desc' => 'Mempopulerkan sistem kamera 3D dan Z-targeting yang masih dipakai hingga sekarang.'],
            ['year' => '2004', 'event' => 'Monster Hunter', 'desc' => 'Melahirkan konsep berburu monster kooperatif yang berkembang besar di PS2 dan PSP.'],
            ['year' => '2005', 'event' => 'Shadow of the Colossus', 'desc' => 'Membuktikan bahwa game bisa menghadirkan atmosfer sinematik dan emosi yang kuat lewat dunia yang sunyi.'],
        ],
    ],
    [
        'id' => 'modern',
        'label' => '2010–Sekarang',
        'title' => 'Era Sandbox, Open-World & Indie',
        'icon' => 'fa-earth-asia',
        'summary' => 'Kebebasan pemain, komunitas online, game indie, dan distribusi digital (seperti Steam & mobile) mendominasi industri game global.',
        'highlights' => [
            ['year' => '2011', 'event' => 'Minecraft (Rilis Penuh)', 'desc' => 'Mengubah wajah game sandbox dengan kreativitas tanpa batas dan komunitas modding raksasa.'],
            ['year' => '2017–2020', 'event' => 'Era Open-World Modern', 'desc' => 'Game eksplorasi berskala besar dan cross-platform menjadi standar baru industri.'],
            ['year' => '2026', 'event' => 'Remake & Lintas Platform', 'desc' => 'Banyak judul klasik dihidupkan kembali untuk generasi baru di PC, konsol modern, dan mobile.'],
        ],
    ],
];

// Filter era dari URL (?era=...)
$selectedEra = isset($_GET['era']) ? trim($_GET['era']) : '';
$displayedEras = $historyEras;

if ($selectedEra !== '') {
    $filtered = array_filter($historyEras, function ($era) use ($selectedEra) {
        return $era['id'] === $selectedEra;
    });
    if (!empty($filtered)) {
        $displayedEras = $filtered;
    }
}

$pageTitle = 'History Games - Game Wiki';
$activePage = 'history';
$pageStyle = 'css/history.css?v=1';

require_once 'includes/header.php';
?>

    <div class="container main-layout">
      <main class="main-content">
        <!-- Header Singkat & Filter Era -->
        <section class="card history-filter-bar">
          <div class="history-intro">
            <h1><i class="fa-solid fa-clock-rotate-left"></i> History Games</h1>
            <p>Perjalanan singkat perkembangan dunia video game dari era arcade klasik sampai era modern.</p>
          </div>

          <div class="history-filter-list">
            <a href="History-Games.php" class="history-pill <?= $selectedEra === '' ? 'active' : ''; ?>">
              <i class="fa-solid fa-layer-group"></i> Semua Era
            </a>
            <?php foreach ($historyEras as $era): ?>
              <a
                href="History-Games.php?era=<?= urlencode($era['id']); ?>"
                class="history-pill <?= $selectedEra === $era['id'] ? 'active' : ''; ?>"
              >
                <i class="fa-solid <?= $era['icon']; ?>"></i>
                <?= htmlspecialchars($era['label']); ?>
              </a>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Timeline Per Era -->
        <section class="card history-timeline-card">
          <div class="history-timeline">
            <?php foreach ($displayedEras as $era): ?>
              <div class="era-block">
                <div class="era-marker">
                  <i class="fa-solid <?= $era['icon']; ?>"></i>
                </div>

                <div class="era-content">
                  <div class="era-header">
                    <span class="era-badge"><?= htmlspecialchars($era['label']); ?></span>
                    <h2><?= htmlspecialchars($era['title']); ?></h2>
                  </div>
                  <p class="era-summary"><?= htmlspecialchars($era['summary']); ?></p>

                  <div class="era-events-grid">
                    <?php foreach ($era['highlights'] as $item): ?>
                      <div class="era-event-item">
                        <span class="event-year"><?= htmlspecialchars($item['year']); ?></span>
                        <h3><?= htmlspecialchars($item['event']); ?></h3>
                        <p><?= htmlspecialchars($item['desc']); ?></p>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>
          </div>
        </section>
      </main>
    </div>

<?php require_once 'includes/footer.php'; ?>