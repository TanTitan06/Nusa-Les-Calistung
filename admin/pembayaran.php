<?php
include "../koneksi.php";
include "../cek_login.php";
wajib_login('admin');

$pesan = "";

if (isset($_POST['tambah_pembayaran'])) {
    $id_murid = (int)$_POST['id_murid'];
    $tanggal  = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $jenis    = mysqli_real_escape_string($koneksi, $_POST['jenis_pembayaran']);
    $jumlah   = (float)$_POST['jumlah'];
    $status   = ($_POST['status_pembayaran'] === 'Belum Lunas') ? 'Belum Lunas' : 'Lunas';
    $no_inv   = "INV-" . date('Ymd') . "-" . rand(100, 999);

    mysqli_query($koneksi, "INSERT INTO PEMBAYARAN (id_murid, no_kuitansi, tanggal, jenis_pembayaran, jumlah, status_pembayaran)
        VALUES ($id_murid, '$no_inv', '$tanggal', '$jenis', $jumlah, '$status')");
    $pesan = "Transaksi pembayaran berhasil dicatat dengan nomor referensi: $no_inv";
}

$q_murid_opt = mysqli_query($koneksi, "SELECT id_murid, nama_murid FROM MURID ORDER BY nama_murid ASC");
$q_bayar = mysqli_query($koneksi, "SELECT p.*, m.nama_murid FROM PEMBAYARAN p 
    JOIN MURID m ON p.id_murid = m.id_murid ORDER BY p.tanggal DESC, p.id_pembayaran DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../style.css">
    <meta charset="UTF-8">
    <title>Pembayaran - Admin</title>
</head>
<body>
    <?php include "menu.php"; ?>

    <h3>Manajemen Pembayaran Les</h3>
    <?php if ($pesan !== "") : ?>
        <p style="color: green;"><strong><?= htmlspecialchars($pesan); ?></strong></p>
    <?php endif; ?>

    <h4>Catat Pembayaran Baru</h4>
    <form method="POST" action="">
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <td>Pilih Murid</td>
                <td>
                    <select name="id_murid" required>
                        <option value="">-- Pilih Murid --</option>
                        <?php while ($m = mysqli_fetch_assoc($q_murid_opt)) : ?>
                            <option value="<?= $m['id_murid']; ?>"><?= htmlspecialchars($m['nama_murid']); ?></option>
                        <?php endwhile; ?>
                    </select>
                </td>
                <td>Tanggal Bayar</td>
                <td><input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" required></td>
            </tr>
            <tr>
                <td>Jenis Pembayaran</td>
                <td>
                    <select name="jenis_pembayaran" required>
                        <option value="Bulanan">Iuran Bulanan</option>
                        <option value="Pendaftaran">Biaya Pendaftaran</option>
                        <option value="Perlengkapan Buku">Perlengkapan Buku & Alat Tulis</option>
                    </select>
                </td>
                <td>Nominal (Rp)</td>
                <td><input type="number" name="jumlah" min="0" step="1000" value="100000" required></td>
            </tr>
            <tr>
                <td>Status Pembayaran</td>
                <td colspan="3">
                    <select name="status_pembayaran">
                        <option value="Lunas">Lunas</option>
                        <option value="Belum Lunas">Belum Lunas</option>
                    </select>
                </td>
            </tr>
            <tr>
                <td colspan="4" align="right"><button type="submit" name="tambah_pembayaran">Simpan Pembayaran</button></td>
            </tr>
        </table>
    </form>

    <br>
    <h4>Riwayat Transaksi Pembayaran</h4>
    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>No. Referensi</th>
                <th>Tanggal</th>
                <th align="left">Nama Murid</th>
                <th>Jenis</th>
                <th align="right">Nominal</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($q_bayar) > 0) : $no = 1; ?>
                <?php while ($b = mysqli_fetch_assoc($q_bayar)) : ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td align="center"><code><?= htmlspecialchars($b['no_kuitansi']); ?></code></td>
                        <td align="center"><?= $b['tanggal']; ?></td>
                        <td><?= htmlspecialchars($b['nama_murid']); ?></td>
                        <td align="center"><?= htmlspecialchars($b['jenis_pembayaran']); ?></td>
                        <td align="right">Rp <?= number_format($b['jumlah'], 0, ',', '.'); ?></td>
                        <td align="center"><strong><?= $b['status_pembayaran']; ?></strong></td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr><td colspan="7" align="center">Belum ada transaksi pembayaran.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>