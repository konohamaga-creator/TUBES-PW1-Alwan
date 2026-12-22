<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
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
        <h2>Welcome Back, Gamer!</h2>
        <p class="subtitle">Masuk untuk berkontribusi dan mengelola ensiklopedia game.</p>

        <?php if (isset($_GET['status']) && $_GET['status'] == 'sukses'): ?>
            <div class="alert alert-sukses">
                <i class="fa-solid fa-circle-check"></i> Akun berhasil dibuat! Silakan Sign In.
            </div>
        <?php endif; ?>

        <?php if (isset($_GET['error'])): ?>
            <div class="alert alert-error">
                <i class="fa-solid fa-circle-exclamation"></i> Email atau Password salah!
            </div>
        <?php endif; ?>

        <form action="proses-login.php" method="post">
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
                    <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                </div>
            </div>

            <div class="btn-group">
                <button type="submit" name="login" class="btn-submit">
                    <i class="fa-solid fa-right-to-bracket"></i> Sign In
                </button>
                <a href="index.php" class="btn-cancel">Batal</a>
            </div>
        </form>

        <div class="auth-footer">
            Belum punya akun? <a href="register.php">Create Account</a>
        </div>
    </div>

</body>
</html>