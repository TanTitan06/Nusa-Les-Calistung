<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../style.css">
    <meta charset="UTF-8">
    <title>Portal Orang Tua - Nusa Les Calistung</title>
</head>
<body>
    <h2>Portal Pemantauan Orang Tua - Nusa Les Calistung</h2>
    <p>
        Selamat datang, <strong><?= ViewHelper::e($ortu ? $ortu['nama_orang_tua'] : Auth::getUsername()); ?></strong>
        (Username: <?= ViewHelper::e(Auth::getUsername()); ?>) |
        <a href="../index.php" target="_blank">Lihat Beranda Web</a> |
        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer">Hubungi Pengajar (WA)</a> |
        <a href="../logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
    </p>
    <hr>

    <?php if ($pesanError !== '') : ?>
        <p style="color: red;"><strong><?= ViewHelper::e($pesanError); ?></strong></p>
    <?php endif; ?>

    <?php if ($ortu === null) : ?>
        <p style="color: red;">Data profil orang tua belum terhubung dengan akun ini. Silakan hubungi pengajar.</p>
    <?php elseif (count($daftarAnak) === 0) : ?>
        <p>Belum ada data murid yang terdaftar atas nama Anda.</p>
    <?php else : ?>
        <?php if (count($daftarAnak) > 1) : ?>
            <form method="GET" action="">
                <label><strong>Pilih Data Anak:</strong></label>
                <select name="id_murid" onchange="this.form.submit()">
                    <?php foreach ($daftarAnak as $anak) : ?>
                        <option value="<?= ViewHelper::e($anak['id_murid']); ?>" <?= ((int)$anak['id_murid'] === (int)$anakAktif['id_murid']) ? 'selected' : ''; ?>>
                            <?= ViewHelper::e($anak['nama_murid']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Tampilkan</button>
            </form>
            <br>
        <?php endif; ?>

        <h3>1. Biodata &amp; Ringkasan Belajar Anak</h3>
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <tr>
                <th width="20%" align="left">Nama Murid</th>
                <td width="30%"><strong><?= ViewHelper::e($anakAktif['nama_murid']); ?></strong></td>
                <th width="20%" align="left">Rekap Kehadiran</th>
                <td width="30%">
                    Hadir: <strong><?= ViewHelper::e($riwayat['total_hadir']); ?></strong> kali |
                    Tidak Hadir: <strong><?= ViewHelper::e($riwayat['total_tidak_hadir']); ?></strong> kali
                </td>
            </tr>
            <tr>
                <th align="left">Tanggal Lahir</th>
                <td><?= ViewHelper::e($anakAktif['tanggal_lahir']); ?></td>
                <th align="left">Alamat</th>
                <td><?= ViewHelper::e($anakAktif['alamat_murid']); ?></td>
            </tr>
        </table>

        <br>
        <h3>2. Riwayat Jurnal Pembelajaran</h3>
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="120">Tanggal</th>
                    <th width="130">Jilid / Materi</th>
                    <th width="100">Halaman</th>
                    <th align="left">Catatan Pengajar</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($riwayat['jurnal']) > 0) : $no = 1; ?>
                    <?php foreach ($riwayat['jurnal'] as $j) : ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td align="center"><?= ViewHelper::e($j['tanggal']); ?></td>
                            <td align="center"><strong><?= ViewHelper::e($j['jilid']); ?></strong></td>
                            <td align="center">Hal. <?= ViewHelper::e($j['halaman']); ?></td>
                            <td><?= $j['catatan_pengajar'] ? ViewHelper::e($j['catatan_pengajar']) : '-'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="5" align="center">Belum ada catatan jurnal pembelajaran.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <br>
        <h3>3. Riwayat Kehadiran (Absensi)</h3>
        <table border="1" cellpadding="8" cellspacing="0" width="60%">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th>Tanggal Pertemuan</th>
                    <th>Status Kehadiran</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($riwayat['absen']) > 0) : $no = 1; ?>
                    <?php foreach ($riwayat['absen'] as $abs) : ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td align="center"><?= ViewHelper::e($abs['tanggal_pertemuan']); ?></td>
                            <td align="center"><strong><?= ViewHelper::e($abs['status_kehadiran']); ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="3" align="center">Belum ada catatan kehadiran.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>

        <br>
        <h3>4. Riwayat Pembayaran Les</h3>
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th width="160">No. Referensi</th>
                    <th width="120">Tanggal</th>
                    <th align="left">Jenis Pembayaran</th>
                    <th align="right" width="150">Nominal</th>
                    <th width="130">Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($riwayat['bayar']) > 0) : $no = 1; ?>
                    <?php foreach ($riwayat['bayar'] as $b) : ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td align="center"><code><?= ViewHelper::e($b['no_kuitansi']); ?></code></td>
                            <td align="center"><?= ViewHelper::e($b['tanggal']); ?></td>
                            <td><?= ViewHelper::e($b['jenis_pembayaran']); ?></td>
                            <td align="right"><?= ViewHelper::e(ViewHelper::formatRupiah($b['jumlah'])); ?></td>
                            <td align="center"><strong><?= ViewHelper::e($b['status_pembayaran']); ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="6" align="center">Belum ada riwayat pembayaran.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>
