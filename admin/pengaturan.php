<?php
include "../koneksi.php";
include "../cek_login.php";
wajib_login('admin');

$pesan = "";

if (isset($_POST['update_web'])) {
    $nama    = mysqli_real_escape_string($koneksi, trim($_POST['nama_bimbel']));
    $profil  = mysqli_real_escape_string($koneksi, trim($_POST['profil_singkat']));
    $wa      = mysqli_real_escape_string($koneksi, trim($_POST['no_whatsapp']));
    $jadwal  = mysqli_real_escape_string($koneksi, trim($_POST['jadwal_belajar']));
    $alamat  = mysqli_real_escape_string($koneksi, trim($_POST['lokasi_alamat']));
    $gmaps   = mysqli_real_escape_string($koneksi, trim($_POST['link_gmaps']));
    $program = mysqli_real_escape_string($koneksi, trim($_POST['rincian_program']));
    $biaya   = mysqli_real_escape_string($koneksi, trim($_POST['rincian_biaya']));

    mysqli_query($koneksi, "UPDATE PENGATURAN_WEB SET
        nama_bimbel = '$nama', profil_singkat = '$profil', no_whatsapp = '$wa',
        jadwal_belajar = '$jadwal', lokasi_alamat = '$alamat', link_gmaps = '$gmaps',
        rincian_program = '$program', rincian_biaya = '$biaya'
        WHERE id_pengaturan = 1");
    $pesan = "Informasi profil website publik berhasil diperbarui.";
}

if (isset($_POST['tambah_testimoni'])) {
    $nama_ortu = mysqli_real_escape_string($koneksi, trim($_POST['nama_orang_tua']));
    $isi       = mysqli_real_escape_string($koneksi, trim($_POST['isi_testimoni']));

    mysqli_query($koneksi, "INSERT INTO TESTIMONI (nama_orang_tua, isi_testimoni, status_tampil, tanggal_dibuat)
        VALUES ('$nama_ortu', '$isi', 'Tampil', CURDATE())");
    $pesan = "Testimoni baru berhasil ditambahkan.";
}

if (isset($_GET['toggle_testi'])) {
    $id_t = (int)$_GET['toggle_testi'];
    $st_baru = ($_GET['status'] === 'Tampil') ? 'Tampil' : 'Sembunyikan';
    mysqli_query($koneksi, "UPDATE TESTIMONI SET status_tampil = '$st_baru' WHERE id_testimoni = $id_t");
    header("Location: pengaturan.php?pesan=status_diubah");
    exit;
}

if (isset($_GET['pesan']) && $_GET['pesan'] === 'status_diubah') {
    $pesan = "Status tampil testimoni berhasil diperbarui.";
}

$info = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT * FROM PENGATURAN_WEB LIMIT 1"));
$q_testi = mysqli_query($koneksi, "SELECT * FROM TESTIMONI ORDER BY id_testimoni DESC");
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../style.css">
    <meta charset="UTF-8">
    <title>Pengaturan Web & Testimoni - Admin</title>
</head>
<body>
    <?php include "menu.php"; ?>

    <h3>Pengaturan Profil Website & Testimoni</h3>
    <?php if ($pesan !== "") : ?>
        <p style="color: green;"><strong><?= htmlspecialchars($pesan); ?></strong></p>
    <?php endif; ?>

    <h4>1. Edit Informasi Halaman Depan</h4>
    <form method="POST" action="">
        <table border="1" cellpadding="6" cellspacing="0" width="100%">
            <tr>
                <td width="22%">Nama Bimbingan Belajar</td>
                <td><input type="text" name="nama_bimbel" size="50" value="<?= htmlspecialchars($info['nama_bimbel'] ?? ''); ?>" required></td>
            </tr>
            <tr>
                <td>Profil Singkat</td>
                <td><textarea name="profil_singkat" rows="2" cols="60" required><?= htmlspecialchars($info['profil_singkat'] ?? ''); ?></textarea></td>
            </tr>
            <tr>
                <td>Nomor WhatsApp (Awalan 62)</td>
                <td><input type="text" name="no_whatsapp" size="30" value="<?= htmlspecialchars($info['no_whatsapp'] ?? ''); ?>" required></td>
            </tr>
            <tr>
                <td>Jadwal Belajar</td>
                <td><input type="text" name="jadwal_belajar" size="50" value="<?= htmlspecialchars($info['jadwal_belajar'] ?? ''); ?>" required></td>
            </tr>
            <tr>
                <td>Alamat Lokasi</td>
                <td><input type="text" name="lokasi_alamat" size="50" value="<?= htmlspecialchars($info['lokasi_alamat'] ?? ''); ?>" required></td>
            </tr>
            <tr>
                <td>Link Google Maps</td>
                <td><input type="text" name="link_gmaps" size="50" value="<?= htmlspecialchars($info['link_gmaps'] ?? ''); ?>" required></td>
            </tr>
            <tr>
                <td>Rincian Program</td>
                <td><textarea name="rincian_program" rows="2" cols="60" required><?= htmlspecialchars($info['rincian_program'] ?? ''); ?></textarea></td>
            </tr>
            <tr>
                <td>Rincian Biaya</td>
                <td><textarea name="rincian_biaya" rows="2" cols="60" required><?= htmlspecialchars($info['rincian_biaya'] ?? ''); ?></textarea></td>
            </tr>
            <tr>
                <td></td>
                <td><button type="submit" name="update_web">Simpan Perubahan Profil Web</button></td>
            </tr>
        </table>
    </form>

    <br>
    <h4>2. Kelola Testimoni Orang Tua</h4>
    <form method="POST" action="">
        Nama Orang Tua: <input type="text" name="nama_orang_tua" required>
        Isi Testimoni: <input type="text" name="isi_testimoni" size="45" required>
        <button type="submit" name="tambah_testimoni">Tambah Testimoni</button>
    </form>
    <br>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th align="left">Nama Orang Tua</th>
                <th align="left">Isi Testimoni</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($q_testi) > 0) : $no = 1; ?>
                <?php while ($t = mysqli_fetch_assoc($q_testi)) : 
                    $toggle_ke = ($t['status_tampil'] === 'Tampil') ? 'Sembunyikan' : 'Tampil';
                ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td><?= htmlspecialchars($t['nama_orang_tua']); ?></td>
                        <td><?= htmlspecialchars($t['isi_testimoni']); ?></td>
                        <td align="center"><?= $t['tanggal_dibuat']; ?></td>
                        <td align="center"><strong><?= $t['status_tampil']; ?></strong></td>
                        <td align="center">
                            <a href="pengaturan.php?toggle_testi=<?= $t['id_testimoni']; ?>&status=<?= $toggle_ke; ?>">
                                Ubah ke <?= $toggle_ke; ?>
                            </a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr><td colspan="6" align="center">Belum ada testimoni.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>