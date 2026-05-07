<?php
require 'koneksi.php';
if (isset($_POST['register'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];
    
    $sql = "INSERT INTO users (username, password) VALUES ('$user', '$pass')";
    if ($conn->query($sql)) {
        echo "<script>alert('Registrasi sukses! Silakan login.'); window.location='login.php';</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Register - Smart Flood Sensor</title>
    <link rel="stylesheet" href="style.css?v=<?= time(); ?>">
</head>
<body class="auth-page">

    <div class="auth-box">
        <h2>Buat Akun Baru</h2>
        <p class="subtitle">Daftar untuk mengakses sistem monitoring</p>

        <form method="post">
            <input type="text" name="username" class="form-control" placeholder="Masukkan Username" required>
            <input type="password" name="password" class="form-control" placeholder="Buat Password" required>
            
            <button type="submit" name="register" class="btn-submit">Daftar Akun</button>
        </form>
        
        <a href="login.php" class="auth-link">Sudah punya akun? Login di sini</a>
    </div>

</body>
</html>