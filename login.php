<?php
session_start();
require_once 'App.php';

$app = new Smartflood_sensor();

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $auth = $app->loginUser($username, $password);

    if ($auth && $auth->num_rows > 0) {
        $_SESSION['login'] = true;
        $_SESSION['username'] = $username;

        header("Location: index.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Smart Flood Sensor</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>

<body class="auth-page">

<div class="auth-box">
    <h2>👋 Selamat Datang</h2>
    <p class="subtitle">Silakan login ke akun Anda</p>

    <?php if(isset($error)): ?>
        <div class="error-msg"><?= $error ?></div>
    <?php endif; ?>

    <form method="post">
        <!-- Tambahkan class="form-control" -->
        <input type="text" name="username" class="form-control" placeholder="Username" required>
        <input type="password" name="password" class="form-control" placeholder="Password" required>
        
        <!-- Tambahkan class="btn-submit" -->
        <button type="submit" name="login" class="btn-submit">Masuk</button>
    </form>
    
    <a href="register.php" class="auth-link">Belum punya akun? Daftar di sini</a>
</div>

</body>
</html>