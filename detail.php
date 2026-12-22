<?php
session_start();
require_once 'model/Game.php';

$gameModel = new Game();

// Ambil id dari URL (contoh: detail.php?id=1)
$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$game = $gameModel->getGameById($id);

// Cek asal halaman (dari artikel-game, dashboard, atau beranda)
$dariArtikel   = (isset($_GET['from']) && $_GET['from'] === 'artikel');
$dariDashboard = (isset($_GET['from']) && $_GET['from'] === 'dashboard');

if ($dariArtikel) {
    $linkKembali = 'artikel-game.php';
    $teksKembali = '&larr; Kembali ke Daftar Artikel Games';
} elseif ($dariDashboard) {
    $linkKembali = 'dashboard.php';
    $teksKembali = '&larr; Kembali ke Dashboard';
} else {
    $linkKembali = 'index.php';
    $teksKembali = '&larr; Kembali ke Beranda';
}

// Jika ID tidak ditemukan di database, kembalikan ke halaman asal
if (!$game) {
    header("Location: " . $linkKembali);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($game['judul']); ?> - Game Wiki</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div style="max-width: 900px; margin: 40px auto; padding: 24px; background: #1e1e24; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
        <a href="<?= $linkKembali; ?>" style="display: inline-block; margin-bottom: 20px; text-decoration: none; font-weight: bold; color: #facc15;"><?= $teksKembali; ?></a>
        
        <div style="display: flex; gap: 24px; flex-wrap: wrap; align-items: flex-start;">
            <img src="img/<?= htmlspecialchars($game['gambar']); ?>" alt="<?= htmlspecialchars($game['judul']); ?>" style="width: 280px; border-radius: 8px; object-fit: cover;">
            
            <div style="flex: 1; min-width: 260px;">
                <h1 style="margin-top: 0;"><?= htmlspecialchars($game['judul']); ?></h1>
                <table style="width: 100%; border-collapse: collapse; margin-bottom: 16px;">
                    <tr>
                        <td style="padding: 6px 0; width: 130px;"><strong>Genre</strong></td>
                        <td>: <?= htmlspecialchars($game['genre']); ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0;"><strong>Developer</strong></td>
                        <td>: <?= htmlspecialchars($game['developer']); ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0;"><strong>Negara</strong></td>
                        <td>: <?= htmlspecialchars($game['negara']); ?></td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0;"><strong>Tahun Rilis</strong></td>
                        <td>: <?= htmlspecialchars($game['tahun_rilis']); ?></td>
                    </tr>
                </table>
                <h3>Deskripsi</h3>
                <p style="line-height: 1.6;"><?= nl2br(htmlspecialchars($game['deskripsi'])); ?></p>
            </div>
        </div>
    </div>
</body>
</html>