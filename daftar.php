<?php
include "koneksi.php";

$pesan_sukses = "";
$pesan_error  = "";

if (isset($_POST['daftar'])) {
    $nama_murid   = mysqli_real_escape_string($koneksi, trim($_POST['nama_calon_murid']));
    $tgl_lahir    = mysqli_real_escape_string($koneksi, trim($_POST['tanggal_lahir']));
    $alamat       = mysqli_real_escape_string($koneksi, trim($_POST['alamat_murid']));
    $nama_ortu    = mysqli_real_escape_string($koneksi, trim($_POST['nama_orang_tua']));
    $no_telepon   = mysqli_real_escape_string($koneksi, trim($_POST['no_telepon']));

    if ($nama_murid === "" || $tgl_lahir === "" || $alamat === "" || $nama_ortu === "" || $no_telepon === "") {
        $pesan_error = "Semua kolom wajib diisi!";
    } else {
        $sql = "INSERT INTO PENDAFTARAN_ONLINE 
                (tanggal_daftar, nama_calon_murid, tanggal_lahir, alamat_murid, nama_orang_tua, no_telepon, status_verifikasi)
                VALUES (CURDATE(), '$nama_murid', '$tgl_lahir', '$alamat', '$nama_ortu', '$no_telepon', 'Menunggu')";

        if (mysqli_query($koneksi, $sql)) {
            $pesan_sukses = "Pendaftaran berhasil dikirim! Data Anda sedang menunggu verifikasi dari pengajar.";
        } else {
            $pesan_error = "Gagal menyimpan pendaftaran: " . mysqli_error($koneksi);
        }
    }
}
?>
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

    <?php if ($pesan_sukses !== "") : ?>
        <p style="color: green;"><strong><?= $pesan_sukses; ?></strong></p>
    <?php endif; ?>

    <?php if ($pesan_error !== "") : ?>
        <p style="color: red;"><strong><?= $pesan_error; ?></strong></p>
    <?php endif; ?>

    <form method="POST" action="">
        <table cellpadding="6">
            <tr>
                <td>Nama Lengkap Calon Murid</td>
                <td>: <input type="text" name="nama_calon_murid" size="35" required></td>
            </tr>
            <tr>
                <td>Tanggal Lahir Murid</td>
                <td>: <input type="date" name="tanggal_lahir" required></td>
            </tr>
            <tr>
                <td valign="top">Alamat Lengkap</td>
                <td>: <textarea name="alamat_murid" rows="3" cols="37" required></textarea></td>
            </tr>
            <tr>
                <td>Nama Orang Tua / Wali</td>
                <td>: <input type="text" name="nama_orang_tua" size="35" required></td>
            </tr>
            <tr>
                <td>Nomor Telepon / WhatsApp</td>
                <td>: <input type="text" name="no_telepon" size="25" placeholder="08..." required></td>
            </tr>
            <tr>
                <td></td>
                <td>&nbsp;&nbsp;<button type="submit" name="daftar">Kirim Pendaftaran</button></td>
            </tr>
        </table>
    </form>
</body>
</html>