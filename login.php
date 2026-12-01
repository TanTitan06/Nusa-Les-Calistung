<?php
session_start();
include "koneksi.php";

// Jika sudah login, langsung arahkan ke dashboard masing-masing
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header("Location: admin/index.php");
        exit;
    } elseif ($_SESSION['role'] === 'orang_tua') {
        header("Location: ortu/index.php");
        exit;
    }
}

$pesan_error = "";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password = $_POST['password'];

    $query = mysqli_query($koneksi, "SELECT * FROM USERS WHERE username = '$username' LIMIT 1");

    if (mysqli_num_rows($query) === 1) {
        $data = mysqli_fetch_assoc($query);

        // Cek password terenkripsi maupun teks biasa
        if (password_verify($password, $data['password_hash']) || $password === $data['password_hash']) {
            $_SESSION['id_user']  = $data['id_user'];
            $_SESSION['username'] = $data['username'];
            $_SESSION['role']     = $data['role'];

            if ($data['role'] === 'admin') {
                header("Location: admin/index.php");
                exit;
            } else {
                header("Location: ortu/index.php");
                exit;
            }
        } else {
            $pesan_error = "Password salah!";
        }
    } else {
        $pesan_error = "Username tidak ditemukan!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Login - Nusa Les Calistung</title>
</head>
<body>
    <h2>Login Portal Nusa Les Calistung</h2>
    <p><a href="index.php">&laquo; Kembali ke Beranda</a></p>
    <hr>

    <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'belum_login') : ?>
        <p style="color: red;">Silakan login terlebih dahulu untuk mengakses halaman tersebut.</p>
    <?php endif; ?>

    <?php if (isset($_GET['pesan']) && $_GET['pesan'] === 'logout') : ?>
        <p style="color: green;">Anda telah berhasil logout.</p>
    <?php endif; ?>

    <?php if ($pesan_error !== "") : ?>
        <p style="color: red;"><?= $pesan_error; ?></p>
    <?php endif; ?>

    <form method="POST" action="">
        <table cellpadding="6">
            <tr>
                <td>Username</td>
                <td>: <input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password</td>
                <td>: <input type="password" name="password" required></td>
            </tr>
            <tr>
                <td></td>
                <td>&nbsp;&nbsp;<button type="submit" name="login">Masuk</button></td>
            </tr>
        </table>
    </form>
</body>
</html>