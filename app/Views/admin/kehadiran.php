<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../style.css">
    <meta charset="UTF-8">
    <title>Kehadiran Murid - Admin</title>
</head>
<body>
    <?php include __DIR__ . '/menu.php'; ?>

    <h3>Manajemen Kehadiran (Absensi Harian)</h3>
    <?php if ($pesan !== '') : ?>
        <p style="color: green;"><strong><?= ViewHelper::e($pesan); ?></strong></p>
    <?php endif; ?>
    <?php if ($pesanError !== '') : ?>
        <p style="color: red;"><strong><?= ViewHelper::e($pesanError); ?></strong></p>
    <?php endif; ?>

    <form method="GET" action="">
        Pilih Tanggal Pertemuan:
        <input type="date" name="tanggal" value="<?= ViewHelper::e($tanggal); ?>" required>
        <button type="submit">Tampilkan Daftar</button>
    </form>
    <br>

    <form method="POST" action="">
        <input type="hidden" name="tanggal_pertemuan" value="<?= ViewHelper::e($tanggal); ?>">
        <table border="1" cellpadding="8" cellspacing="0" width="70%">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th align="left">Nama Murid</th>
                    <th width="220">Status Kehadiran (<?= ViewHelper::e($tanggal); ?>)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($daftarAbsen) > 0) : $no = 1; ?>
                    <?php foreach ($daftarAbsen as $row) :
                        $st = $row['status_kehadiran'] ?? 'Hadir';
                    ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td><?= ViewHelper::e($row['nama_murid']); ?></td>
                            <td align="center">
                                <label><input type="radio" name="status[<?= ViewHelper::e($row['id_murid']); ?>]" value="Hadir" <?= ($st === 'Hadir') ? 'checked' : ''; ?>> Hadir</label>
                                &nbsp;
                                <label><input type="radio" name="status[<?= ViewHelper::e($row['id_murid']); ?>]" value="Tidak Hadir" <?= ($st === 'Tidak Hadir') ? 'checked' : ''; ?>> Tidak Hadir</label>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else : ?>
                    <tr><td colspan="3" align="center">Belum ada murid terdaftar.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
        <br>
        <button type="submit" name="simpan_absen">Simpan Absensi Hari Ini</button>
    </form>
</body>
</html>
