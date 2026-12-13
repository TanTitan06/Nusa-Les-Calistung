<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Pendaftaran Murid Baru - Nusa Les Calistung</title>
</head>
<body>
    <h2>Formulir Pendaftaran Murid Baru</h2>
    <p><a href="index.php">&laquo; Kembali ke Beranda</a></p>
    <hr>

    <?php if ($pesanSukses !== '') : ?>
        <p style="color: green;"><strong><?= ViewHelper::e($pesanSukses); ?></strong></p>
    <?php endif; ?>
    <?php if ($pesanError !== '') : ?>
        <p style="color: red;"><strong><?= ViewHelper::e($pesanError); ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="">
        <table cellpadding="6">
            <tr>
                <td>Nama Lengkap Calon Murid</td>
                <td>: <input type="text" name="nama_calon_murid" size="35" value="<?= ViewHelper::e($input['nama_calon_murid']); ?>" required></td>
            </tr>
            <tr>
                <td>Tanggal Lahir Murid</td>
                <td>: <input type="date" name="tanggal_lahir" value="<?= ViewHelper::e($input['tanggal_lahir']); ?>" required></td>
            </tr>
            <tr>
                <td valign="top">Alamat Lengkap</td>
                <td>: <textarea name="alamat_murid" rows="3" cols="37" required><?= ViewHelper::e($input['alamat_murid']); ?></textarea></td>
            </tr>
            <tr>
                <td>Nama Orang Tua / Wali</td>
                <td>: <input type="text" name="nama_orang_tua" size="35" value="<?= ViewHelper::e($input['nama_orang_tua']); ?>" required></td>
            </tr>
            <tr>
                <td>Nomor Telepon / WhatsApp</td>
                <td>: <input type="text" name="no_telepon" size="25" placeholder="08..." value="<?= ViewHelper::e($input['no_telepon']); ?>" required></td>
            </tr>
            <tr>
                <td></td>
                <td>&nbsp;&nbsp;<button type="submit" name="daftar">Kirim Pendaftaran</button></td>
            </tr>
        </table>
    </form>
</body>
</html>
