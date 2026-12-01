<?php
include "../koneksi.php";
include "../cek_login.php";
wajib_login('admin');

$pesan_sukses = "";
$pesan_error  = "";

// 1. Buat Akun Baru
if (isset($_POST['buat_akun'])) {
    $role         = $_POST['role'];
    $id_orang_tua = (int)($_POST['id_orang_tua'] ?? 0);
    $username     = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $password     = $_POST['password'];

    if ($username === "" || strlen($password) < 6) {
        $pesan_error = "Username wajib diisi dan password minimal 6 karakter.";
    } elseif ($role === 'orang_tua' && $id_orang_tua <= 0) {
        $pesan_error = "Pilih data Orang Tua yang akan dihubungkan dengan akun ini.";
    } else {
        $cek_u = mysqli_query($koneksi, "SELECT id_user FROM USERS WHERE username = '$username'");
        if (mysqli_num_rows($cek_u) > 0) {
            $pesan_error = "Username '$username' sudah digunakan.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $role_aman = ($role === 'admin') ? 'admin' : 'orang_tua';

            mysqli_query($koneksi, "INSERT INTO USERS (username, password_hash, role) VALUES ('$username', '$hash', '$role_aman')");
            $new_id = mysqli_insert_id($koneksi);

            if ($role_aman === 'orang_tua') {
                mysqli_query($koneksi, "UPDATE ORANG_TUA SET id_user = $new_id WHERE id_orang_tua = $id_orang_tua AND id_user IS NULL");
            }
            $pesan_sukses = "Akun baru ($username) berhasil dibuat.";
        }
    }
}

// 2. Simpan Perubahan Akun (Ubah Nama/Username & Password)
if (isset($_POST['ubah_akun'])) {
    $id_user       = (int)$_POST['id_user'];
    $username      = mysqli_real_escape_string($koneksi, trim($_POST['username']));
    $nama_ortu     = mysqli_real_escape_string($koneksi, trim($_POST['nama_orang_tua'] ?? ''));
    $password_baru = $_POST['password_baru'];

    if ($username === "") {
        $pesan_error = "Username tidak boleh kosong.";
    } else {
        $cek_u = mysqli_query($koneksi, "SELECT id_user FROM USERS WHERE username = '$username' AND id_user != $id_user");
        if (mysqli_num_rows($cek_u) > 0) {
            $pesan_error = "Username '$username' sudah dipakai akun lain.";
        } else {
            if ($password_baru !== "") {
                if (strlen($password_baru) < 6) {
                    $pesan_error = "Password baru minimal 6 karakter.";
                } else {
                    $hash = password_hash($password_baru, PASSWORD_DEFAULT);
                    mysqli_query($koneksi, "UPDATE USERS SET username = '$username', password_hash = '$hash' WHERE id_user = $id_user");
                }
            } else {
                mysqli_query($koneksi, "UPDATE USERS SET username = '$username' WHERE id_user = $id_user");
            }

            if ($pesan_error === "" && $nama_ortu !== "") {
                mysqli_query($koneksi, "UPDATE ORANG_TUA SET nama_orang_tua = '$nama_ortu' WHERE id_user = $id_user");
            }
            if ($pesan_error === "") {
                $pesan_sukses = "Perubahan data akun berhasil disimpan.";
            }
        }
    }
}

// Ambil data akun jika sedang mode edit
$edit_data = null;
if (isset($_GET['edit'])) {
    $id_edit = (int)$_GET['edit'];
    $q_edit = mysqli_query($koneksi, "SELECT u.*, ot.nama_orang_tua FROM USERS u LEFT JOIN ORANG_TUA ot ON u.id_user = ot.id_user WHERE u.id_user = $id_edit LIMIT 1");
    $edit_data = mysqli_fetch_assoc($q_edit);
}

$q_akun = mysqli_query($koneksi, "SELECT u.id_user, u.username, u.role, ot.nama_orang_tua, ot.no_telepon
    FROM USERS u LEFT JOIN ORANG_TUA ot ON u.id_user = ot.id_user ORDER BY u.role ASC, u.id_user ASC");

$q_ortu_kosong = mysqli_query($koneksi, "SELECT id_orang_tua, nama_orang_tua, no_telepon FROM ORANG_TUA WHERE id_user IS NULL ORDER BY nama_orang_tua ASC");
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../style.css">
    <meta charset="UTF-8">
    <title>Manajemen Akun - Admin</title>
</head>
<body>
    <?php include "menu.php"; ?>

    <h3>Manajemen Akun Admin & Orang Tua</h3>
    <?php if ($pesan_sukses !== "") : ?>
        <p style="color: green;"><strong><?= htmlspecialchars($pesan_sukses); ?></strong></p>
    <?php endif; ?>
    <?php if ($pesan_error !== "") : ?>
        <p style="color: red;"><strong><?= htmlspecialchars($pesan_error); ?></strong></p>
    <?php endif; ?>

    <?php if ($edit_data) : ?>
        <h4>Edit Akun: <?= htmlspecialchars($edit_data['username']); ?></h4>
        <form method="POST" action="akun.php">
            <input type="hidden" name="id_user" value="<?= $edit_data['id_user']; ?>">
            <table border="1" cellpadding="6" cellspacing="0">
                <tr>
                    <td>Username Login</td>
                    <td><input type="text" name="username" value="<?= htmlspecialchars($edit_data['username']); ?>" required></td>
                </tr>
                <?php if ($edit_data['role'] === 'orang_tua') : ?>
                <tr>
                    <td>Nama Orang Tua</td>
                    <td><input type="text" name="nama_orang_tua" value="<?= htmlspecialchars($edit_data['nama_orang_tua'] ?? ''); ?>" required></td>
                </tr>
                <?php endif; ?>
                <tr>
                    <td>Password Baru</td>
                    <td><input type="password" name="password_baru" placeholder="Kosongkan jika tidak diubah"></td>
                </tr>
                <tr>
                    <td></td>
                    <td>
                        <button type="submit" name="ubah_akun">Simpan Perubahan</button>
                        <a href="akun.php">Batal</a>
                    </td>
                </tr>
            </table>
        </form>
        <br>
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
                        <?php while ($ot = mysqli_fetch_assoc($q_ortu_kosong)) : ?>
                            <option value="<?= $ot['id_orang_tua']; ?>">
                                <?= htmlspecialchars($ot['nama_orang_tua']); ?> (<?= htmlspecialchars($ot['no_telepon']); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Username Login</td>
                <td><input type="text" name="username" required></td>
            </tr>
            <tr>
                <td>Password (Min. 6 Karakter)</td>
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
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($a = mysqli_fetch_assoc($q_akun)) : ?>
                <tr>
                    <td align="center"><?= $a['id_user']; ?></td>
                    <td align="center"><strong><?= $a['role']; ?></strong></td>
                    <td><?= htmlspecialchars($a['username']); ?></td>
                    <td><?= $a['nama_orang_tua'] ? htmlspecialchars($a['nama_orang_tua']) . " (" . htmlspecialchars($a['no_telepon']) . ")" : '-'; ?></td>
                    <td align="center"><a href="akun.php?edit=<?= $a['id_user']; ?>">Ubah Nama / Password</a></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>