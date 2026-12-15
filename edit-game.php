<?php
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

require_once('model/Game.php');
$id = $_GET['id'];
$game = new Game();
$row = $game->getById($id);

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul       = $_POST['judul'];
    $genre       = $_POST['genre'];
    $developer   = $_POST['developer'];
    $negara      = $_POST['negara'];
    $tahun_rilis = $_POST['tahun_rilis'];
    $deskripsi   = $_POST['deskripsi'];
    $namaGambar  = $row['gambar'];

    if (isset($_FILES['gambar']) && $_FILES['gambar']['error'] === UPLOAD_ERR_OK) {
        $ext = strtolower(pathinfo($_FILES['gambar']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png', 'webp'])) {
            $namaGambar = time() . "_" . preg_replace("/[^a-zA-Z0-9._-]/", "", $_FILES['gambar']['name']);
            move_uploaded_file($_FILES['gambar']['tmp_name'], __DIR__ . "/img/" . $namaGambar);
        }
    }

    $result = $game->update($id, $judul, $genre, $developer, $negara, $tahun_rilis, $deskripsi, $namaGambar);
    if ($result) {
        $pesan = 'edited';
    } else {
        $pesan = 'gagal';
    }
    header('location: artikel-game.php?pesan=' . $pesan);
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Artikel Game - Game Wiki</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/dashboard.css?v=4">
</head>
<body class="admin-body">

    <aside class="sidebar">
        <a href="index.php" class="sidebar-brand">
            <i class="fa-solid fa-crown"></i>
            <span>Game Wiki</span>
        </a>
        <ul class="sidebar-menu">
            <li><a href="dashboard.php"><i class="fa-solid fa-gauge-high"></i><span>Dashboard</span></a></li>
            <li><a href="artikel-game.php" class="active"><i class="fa-solid fa-gamepad"></i><span>Artikel Game</span></a></li>
            <li><a href="index.php"><i class="fa-solid fa-globe"></i><span>Web Publik</span></a></li>
            <li><a href="logout.php"><i class="fa-solid fa-right-from-bracket"></i><span>Logout</span></a></li>
        </ul>
    </aside>

    <div class="main-wrapper">
        <header class="topbar">
            <div class="topbar-left">
                <i class="fa-solid fa-bars"></i>
                <span>Panel Kontributor</span>
            </div>
            <div class="topbar-right">
                <span class="user-badge"><i class="fa-solid fa-user-shield"></i> <?= htmlspecialchars($_SESSION['username']); ?></span>
                <a href="logout.php" class="btn-logout">Logout</a>
            </div>
        </header>

        <main class="dashboard-content">
            <h1 class="page-title">
                <i class="fa-solid fa-edit"></i>
                <span>Edit Artikel Game</span>
            </h1>

            <div class="form-card">
                <form action="<?= htmlspecialchars($_SERVER['REQUEST_URI']); ?>" method="post" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="judul">Judul Game</label>
                        <input type="text" name="judul" id="judul" class="form-control" placeholder="masukan judul game" value="<?= htmlspecialchars($row['judul']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="genre">Genre</label>
                        <input type="text" name="genre" id="genre" class="form-control" placeholder="masukan genre game" value="<?= htmlspecialchars($row['genre']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="developer">Developer</label>
                        <input type="text" name="developer" id="developer" class="form-control" placeholder="masukan nama developer" value="<?= htmlspecialchars($row['developer']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="negara">Negara</label>
                        <input type="text" name="negara" id="negara" class="form-control" placeholder="masukan negara developer" value="<?= htmlspecialchars($row['negara']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="tahun_rilis">Tahun Rilis</label>
                        <input type="number" name="tahun_rilis" id="tahun_rilis" class="form-control" placeholder="masukan tahun rilis" value="<?= htmlspecialchars($row['tahun_rilis']); ?>" required>
                    </div>

                    <div class="form-group">
                        <label for="gambar">Cover Game (Kosongkan jika tidak diganti)</label>
                        <input type="file" name="gambar" id="gambar" class="form-control" accept=".jpg,.jpeg,.png,.webp">
                        <img src="img/<?= htmlspecialchars($row['gambar']); ?>" alt="Cover Lama" class="preview-edit-img">
                    </div>

                    <div class="form-group">
                        <label for="deskripsi">Deskripsi Game</label>
                        <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3" required><?= htmlspecialchars($row['deskripsi']); ?></textarea>
                    </div>

                    <div class="form-actions">
                        <button type="submit" name="simpan" class="btn-submit"><i class="fa-solid fa-save"></i> Simpan</button>
                        <a href="artikel-game.php" class="btn-cancel"><i class="fa-solid fa-undo"></i> Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>

</body>
</html>