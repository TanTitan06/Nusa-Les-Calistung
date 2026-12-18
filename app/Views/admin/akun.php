<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Manajemen Akun - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include __DIR__ . '/menu.php'; ?>

    <h3>Manajemen Akun Admin &amp; Orang Tua</h3>
    <?php if ($pesanSukses !== '') : ?>
        <p style="color: green;"><strong><?= ViewHelper::e($pesanSukses); ?></strong></p>
    <?php endif; ?>
    <?php if ($pesanError !== '') : ?>
        <p style="color: red;"><strong><?= ViewHelper::e($pesanError); ?></strong></p>
    <?php endif; ?>

    <h4>Buat Akun Baru</h4>
    <form method="POST" action="akun.php">
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <td>Peran Akun (Role)</td>
                <td>
                    <select name="role" required>
                        <option value="orang_tua">Orang Tua Murid</option>
                        <option value="admin">Admin / Pengajar</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Hubungkan ke Data Orang Tua<br><small>(Wajib jika role Orang Tua)</small></td>
                <td>
                    <select name="id_orang_tua">
                        <option value="0">-- Pilih Orang Tua Tanpa Akun --</option>
                        <?php foreach ($ortuKosong as $ot) : ?>
                            <option value="<?= ViewHelper::e($ot['id_orang_tua']); ?>">
                                <?= ViewHelper::e($ot['nama_orang_tua']); ?> (<?= ViewHelper::e($ot['no_telepon']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Username Login</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password (Min. 8 Karakter)</td>
                <td><input type="password" name="password" required></td>
            </tr>
            <tr>
                <td></td>
                <td><button type="submit" name="buat_akun">Buat Akun</button></td>
            </tr>
        </table>
    </form>

    <br>
    <h4>Daftar Akun Terdaftar</h4>
    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>ID</th>
                <th>Role</th>
                <th align="left">Username Login</th>
                <th align="left">Nama Orang Tua Terhubung</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($daftarAkun as $a) : ?>
                <tr>
                    <td align="center"><?= ViewHelper::e($a['id_user']); ?></td>
                    <td align="center"><strong><?= ViewHelper::e($a['role']); ?></strong></td>
                    <td><?= ViewHelper::e($a['username']); ?></td>
                    <td><?= $a['nama_orang_tua'] ? ViewHelper::e($a['nama_orang_tua']) . ' (' . ViewHelper::e($a['no_telepon']) . ')' : '-'; ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</body>
</html>
