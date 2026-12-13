<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Murid &amp; Verifikasi - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include __DIR__ . '/menu.php'; ?>

    <h3>Manajemen Data Murid &amp; Verifikasi Pendaftaran</h3>
    <?php if ($pesan !== '') : ?>
        <p style="color: green;"><strong><?= ViewHelper::e($pesan); ?></strong></p>
    <?php endif; ?>
    <?php if ($pesanError !== '') : ?>
        <p style="color: red;"><strong><?= ViewHelper::e($pesanError); ?></strong></p>
    <?php endif; ?>

    <?php if (count($daftarPendaftar) > 0) : ?>
        <h4>Pendaftar Online Menunggu Verifikasi</h4>
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Tgl Daftar</th>
                    <th align="left">Calon Murid &amp; Tgl Lahir</th>
                    <th align="left">Alamat</th>
                    <th align="left">Orang Tua &amp; No. WA</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($daftarPendaftar as $row) : ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td align="center"><?= ViewHelper::e($row['tanggal_daftar']); ?></td>
                        <td>
                            <strong><?= ViewHelper::e($row['nama_calon_murid']); ?></strong><br>
                            <small>Lahir: <?= ViewHelper::e($row['tanggal_lahir']); ?></small>
                        </td>
                        <td><?= ViewHelper::e($row['alamat_murid']); ?></td>
                        <td>
                            <?= ViewHelper::e($row['nama_orang_tua']); ?><br>
                            <small>WA: <?= ViewHelper::e($row['no_telepon']); ?></small>
                        </td>
                        <td align="center">
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="id_daftar" value="<?= ViewHelper::e($row['id_daftar']); ?>">
                                <input type="hidden" name="aksi" value="Diterima">
                                <button type="submit" name="proses_verifikasi" onclick="return confirm('Terima calon murid ini?')">Terima</button>
                            </form>
                            <form method="POST" action="" style="display: inline;">
                                <input type="hidden" name="id_daftar" value="<?= ViewHelper::e($row['id_daftar']); ?>">
                                <input type="hidden" name="aksi" value="Ditolak">
                                <button type="submit" name="proses_verifikasi" onclick="return confirm('Tolak pendaftaran ini?')">Tolak</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <br>
    <?php endif; ?>

    <h4>Tambah Murid Baru</h4>
    <form method="POST" action="">
        <table border="1" cellpadding="6" cellspacing="0" width="100%">
            <tr>
                <td width="18%">Nama Murid</td>
                <td width="32%"><input type="text" name="nama_murid" required></td>
                <td width="22%">Pilih Orang Tua Lama<br><small>(Jika mendaftarkan anak ke-2)</small></td>
                <td width="28%">
                    <select name="id_ortu_lama">
                        <option value="0">-- Buat Data Orang Tua Baru --</option>
                        <?php foreach ($daftarOrtu as $ot) : ?>
                            <option value="<?= ViewHelper::e($ot['id_orang_tua']); ?>">
                                <?= ViewHelper::e($ot['nama_orang_tua']); ?> (<?= ViewHelper::e($ot['no_telepon']); ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td><input type="date" name="tanggal_lahir" required></td>
                <td>Nama Orang Tua Baru</td>
                <td><input type="text" name="nama_orang_tua" placeholder="Isi jika orang tua baru"></td>
            </tr>
            <tr>
                <td>Alamat Murid</td>
                <td><input type="text" name="alamat_murid" required></td>
                <td>No. Telepon / WA Baru</td>
                <td><input type="text" name="no_telepon" placeholder="Isi jika orang tua baru"></td>
            </tr>
            <tr>
                <td colspan="2"></td>
                <td>Username Ortu (Opsional)</td>
                <td><input type="text" name="username_ortu" placeholder="Kosongkan jika belum ada"></td>
            </tr>
            <tr>
                <td colspan="2"></td>
                <td>Password Ortu (Opsional)</td>
                <td><input type="password" name="password_ortu" placeholder="Min. 6 karakter jika buat akun"></td>
            </tr>
            <tr>
                <td colspan="4" align="right"><button type="submit" name="tambah_murid">Simpan Data Murid</button></td>
            </tr>
        </table>
    </form>

    <br>
    <h4>Daftar Murid Aktif</h4>
    <form method="GET" action="">
        Cari Nama Murid / Orang Tua:
        <input type="text" name="cari" value="<?= ViewHelper::e($cari); ?>">
        <button type="submit">Cari</button>
        <?php if ($cari !== '') : ?><a href="murid.php">Reset</a><?php endif; ?>
    </form>
    <br>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th align="left">Nama Murid</th>
                <th>Tgl Lahir</th>
                <th align="left">Alamat</th>
                <th align="left">Nama Orang Tua</th>
                <th>No. Telp</th>
                <th>Akun Login</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($daftarMurid) > 0) : $no = 1; ?>
                <?php foreach ($daftarMurid as $m) : ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td><strong><?= ViewHelper::e($m['nama_murid']); ?></strong></td>
                        <td align="center"><?= ViewHelper::e($m['tanggal_lahir']); ?></td>
                        <td><?= ViewHelper::e($m['alamat_murid']); ?></td>
                        <td><?= ViewHelper::e($m['nama_orang_tua']); ?></td>
                        <td align="center"><?= ViewHelper::e($m['no_telepon']); ?></td>
                        <td align="center"><?= $m['username'] ? ViewHelper::e($m['username']) : '<em>Belum ada</em>'; ?></td>
                        <td align="center">
                            <a href="murid.php?hapus=<?= ViewHelper::e($m['id_murid']); ?>" onclick="return confirm('Hapus murid ini beserta seluruh riwayat jurnal, absensi, dan pembayarannya?')">Hapus</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr><td colspan="8" align="center">Data murid tidak ditemukan.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
