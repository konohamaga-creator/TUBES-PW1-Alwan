<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
?>

<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once(__DIR__ . '/model/Auth.php');
$auth = new Auth();
$pesan = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    if ($auth->register($username, $email, $password)) {
        header("Location: login.php?status=sukses");
        exit;
    } else {
        $pesan = "Gagal mendaftar. Pastikan tabel auth sudah sesuai.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In - Game Wiki</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>

    <a href="index.php" class="brand-logo">
        <i class="fa-solid fa-crown"></i> Game Wiki
    </a>

    <div class="auth-card">
        <h2>Join the Community</h2>
        <p class="subtitle">Buat akun baru untuk mulai berbagi panduan dan stat game.</p>

        <?php if ($pesan): ?>
            <div class="alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> <?= htmlspecialchars($pesan); ?>
            </div>
        <?php endif; ?>

        <form action="" method="post">
            <div class="form-group">
                <label for="username">Gamer Tag / Username</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-gamepad"></i>
                    <input type="text" name="username" id="username" placeholder="Contoh: Zeref_ID" required>
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-envelope"></i>
                    <input type="email" name="email" id="email" placeholder="gamer@gamewiki.com" required>
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrapper">
                    <i class="fa-solid fa-lock"></i>
                    <input type="password" name="password" id="password" placeholder="Buat password kuat" required>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" class="btn-submit">
                    <i class="fa-solid fa-user-plus"></i> Create Account
                </button>
                <a href="index.php" class="btn-cancel">Batal</a>
            </div>
        </form>

        <div class="auth-footer">
            Sudah punya akun? <a href="login.php">Sign In di sini</a>
        </div>
    </div>

</body>
</html>