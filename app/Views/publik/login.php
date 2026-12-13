<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Nusa Les Calistung</title>
    <link rel="stylesheet" href="style.css">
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

    <?php if ($pesanError !== '') : ?>
        <p style="color: red;"><strong><?= ViewHelper::e($pesanError); ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="">
        <table cellpadding="6">
            <tr>
                <td>Username</td>
                <td>: <input type="text" name="username" value="<?= ViewHelper::e($usernameInput); ?>" required></td>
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
