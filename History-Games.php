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

// 1. Ambil semua Era dari tabel history_eras
$historyEras = [];
$eraMap = []; // untuk mengelompokkan event berdasarkan id_era

$resEras = $conn->query("SELECT * FROM history_eras ORDER BY urutan ASC, id_era ASC");
if ($resEras) {
    while ($row = $resEras->fetch_assoc()) {
        $idEra = (int) $row['id_era'];
        $eraMap[$idEra] = count($historyEras);
        $historyEras[] = [
            'id'         => $row['era_key'],
            'label'      => $row['label_tahun'],
            'title'      => $row['judul_era'],
            'icon'       => $row['icon'] ?: 'fa-gamepad',
            'summary'    => $row['ringkasan'],
            'highlights' => [],
        ];
    }
}

// 2. Ambil semua Momen/Event dari tabel history_events dan masukkan ke eranya masing-masing
$resEvents = $conn->query("SELECT * FROM history_events ORDER BY id_event ASC");
if ($resEvents) {
    while ($row = $resEvents->fetch_assoc()) {
        $idEra = (int) $row['id_era'];
        if (isset($eraMap[$idEra])) {
            $idx = $eraMap[$idEra];
            $historyEras[$idx]['highlights'][] = [
                'year'  => $row['tahun'],
                'event' => $row['judul_event'],
                'desc'  => $row['deskripsi'],
            ];
        }
    }
}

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
                <i class="fa-solid <?= htmlspecialchars($era['icon']); ?>"></i>
                <?= htmlspecialchars($era['label']); ?>
              </a>
            <?php endforeach; ?>
          </div>
        </section>

        <!-- Timeline Per Era -->
        <section class="card history-timeline-card">
          <div class="history-timeline">
            <?php if (!empty($displayedEras)): ?>
              <?php foreach ($displayedEras as $era): ?>
                <div class="era-block">
                  <div class="era-marker">
                    <i class="fa-solid <?= htmlspecialchars($era['icon']); ?>"></i>
                  </div>

                  <div class="era-content">
                    <div class="era-header">
                      <span class="era-badge"><?= htmlspecialchars($era['label']); ?></span>
                      <h2><?= htmlspecialchars($era['title']); ?></h2>
                    </div>
                    <p class="era-summary"><?= htmlspecialchars($era['summary']); ?></p>

                    <?php if (!empty($era['highlights'])): ?>
                      <div class="era-events-grid">
                        <?php foreach ($era['highlights'] as $item): ?>
                          <div class="era-event-item">
                            <span class="event-year"><?= htmlspecialchars($item['year']); ?></span>
                            <h3><?= htmlspecialchars($item['event']); ?></h3>
                            <p><?= htmlspecialchars($item['desc']); ?></p>
                          </div>
                        <?php endforeach; ?>
                      </div>
                    <?php else: ?>
                      <p style="color:#71717a; font-size:0.9rem; font-style:italic; margin-top:8px;">
                        Belum ada momen penting di era ini. 
                      </p>
                    <?php endif; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <p style="text-align:center; color:#adadb8;">Belum ada data sejarah game di database.</p>
            <?php endif; ?>
          </div>
        </section>
      </main>
    </div>

<?php require_once 'includes/footer.php'; ?>