<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../style.css">
    <meta charset="UTF-8">
    <title>Beranda Admin - Nusa Les Calistung</title>
</head>
<body>
    <?php include __DIR__ . '/menu.php'; ?>

    <?php if ($pesanError !== '') : ?>
        <p style="color: red;"><strong><?= ViewHelper::e($pesanError); ?></strong></p>
    <?php endif; ?>

    <h3>Ringkasan Statistik Lembaga</h3>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <th width="25%">Total Murid Aktif</th>
            <th width="25%">Kehadiran Terakhir (<?= ViewHelper::e($stats['tgl_terakhir'] ?: '-'); ?>)</th>
            <th width="25%">Pemasukan Bulan Ini</th>
            <th width="25%">Pendaftar Menunggu</th>
        </tr>
        <tr align="center">
            <td><strong><?= ViewHelper::e($stats['total_murid']); ?> Murid</strong></td>
            <td><strong><?= ViewHelper::e($stats['hadir_terakhir']); ?> / <?= ViewHelper::e($stats['total_tercatat']); ?> Hadir</strong></td>
            <td><strong><?= ViewHelper::e(ViewHelper::formatRupiah($stats['pemasukan_bulan'])); ?></strong></td>
            <td><strong><?= ViewHelper::e($stats['pendaftar_menunggu']); ?> Calon</strong> (<a href="murid.php">Periksa</a>)</td>
        </tr>
    </table>

    <br>
    <h3>Murid Mencapai Jilid 4 atau Lebih</h3>
    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th align="left">Nama Murid</th>
                <th align="left">Orang Tua / Wali</th>
                <th>Posisi Jilid</th>
                <th>Halaman Terakhir</th>
                <th>Tanggal Dicatat</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($daftarLanjut) > 0) : $no = 1; ?>
                <?php foreach ($daftarLanjut as $row) : ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td><?= ViewHelper::e($row['nama_murid']); ?></td>
                        <td><?= ViewHelper::e($row['nama_orang_tua']); ?></td>
                        <td align="center"><?= ViewHelper::e($row['jilid']); ?></td>
                        <td align="center">Hal. <?= ViewHelper::e($row['halaman']); ?></td>
                        <td align="center"><?= ViewHelper::e($row['tanggal']); ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr><td colspan="6" align="center">Belum ada murid pada Jilid 4 atau lebih.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
