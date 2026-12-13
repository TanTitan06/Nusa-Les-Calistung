<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../style.css">
    <meta charset="UTF-8">
    <title>Pembayaran - Admin</title>
</head>
<body>
    <?php include __DIR__ . '/menu.php'; ?>

    <h3>Manajemen Pembayaran Les</h3>
    <?php if ($pesan !== '') : ?>
        <p style="color: green;"><strong><?= ViewHelper::e($pesan); ?></strong></p>
    <?php endif; ?>
    <?php if ($pesanError !== '') : ?>
        <p style="color: red;"><strong><?= ViewHelper::e($pesanError); ?></strong></p>
    <?php endif; ?>

    <h4>Catat Pembayaran Baru</h4>
    <form method="POST" action="">
        <table border="1" cellpadding="6" cellspacing="0">
            <tr>
                <td>Pilih Murid</td>
                <td>
                    <select name="id_murid" required>
                        <option value="">-- Pilih Murid --</option>
                        <?php foreach ($daftarMurid as $m) : ?>
                            <option value="<?= ViewHelper::e($m['id_murid']); ?>"><?= ViewHelper::e($m['nama_murid']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>Tanggal Bayar</td>
                <td><input type="date" name="tanggal" value="<?= ViewHelper::e(date('Y-m-d')); ?>" required></td>
            </tr>
            <tr>
                <td>Jenis Pembayaran</td>
                <td>
                    <select name="jenis_pembayaran" required>
                        <?php foreach (PembayaranModel::JENIS_BAYAR as $kode => $label) : ?>
                            <option value="<?= ViewHelper::e($kode); ?>"><?= ViewHelper::e($label); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>Nominal (Rp)</td>
                <td><input type="number" name="jumlah" min="1" step="1000" value="100000" required></td>
            </tr>
            <tr>
                <td>Status Pembayaran</td>
                <td colspan="3">
                    <select name="status_pembayaran">
                        <?php foreach (PembayaranModel::STATUS_BAYAR as $st) : ?>
                            <option value="<?= ViewHelper::e($st); ?>"><?= ViewHelper::e($st); ?></option>
                        <?php endforeach; ?>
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
            <?php if (count($daftarBayar) > 0) : $no = 1; ?>
                <?php foreach ($daftarBayar as $b) : ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td align="center"><code><?= ViewHelper::e($b['no_kuitansi']); ?></code></td>
                        <td align="center"><?= ViewHelper::e($b['tanggal']); ?></td>
                        <td><?= ViewHelper::e($b['nama_murid']); ?></td>
                        <td align="center"><?= ViewHelper::e($b['jenis_pembayaran']); ?></td>
                        <td align="right"><?= ViewHelper::e(ViewHelper::formatRupiah($b['jumlah'])); ?></td>
                        <td align="center"><strong><?= ViewHelper::e($b['status_pembayaran']); ?></strong></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr><td colspan="7" align="center">Belum ada transaksi pembayaran.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
