<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../style.css">
    <meta charset="UTF-8">
    <title>Jurnal Pembelajaran - Admin</title>
</head>
<body>
    <?php include __DIR__ . '/menu.php'; ?>

    <h3>Jurnal Pembelajaran Murid</h3>
    <?php if ($pesan !== '') : ?>
        <p style="color: green;"><strong><?= ViewHelper::e($pesan); ?></strong></p>
    <?php endif; ?>
    <?php if ($pesanError !== '') : ?>
        <p style="color: red;"><strong><?= ViewHelper::e($pesanError); ?></strong></p>
    <?php endif; ?>

    <h4>Catat Perkembangan Belajar</h4>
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
                <td>Tanggal</td>
                <td><input type="date" name="tanggal" value="<?= ViewHelper::e(date('Y-m-d')); ?>" required></td>
            </tr>
            <tr>
                <td>Posisi Jilid / Materi</td>
                <td>
                    <select name="jilid" required>
                        <?php foreach (JurnalModel::DAFTAR_JILID as $jilid) : ?>
                            <option value="<?= ViewHelper::e($jilid); ?>"><?= ViewHelper::e($jilid); ?></option>
                        <?php endforeach; ?>
                    </select>
                </td>
                <td>Halaman</td>
                <td><input type="number" name="halaman" min="1" value="1" required></td>
            </tr>
            <tr>
                <td>Catatan Pengajar</td>
                <td colspan="3"><input type="text" name="catatan_pengajar" size="60" placeholder="Evaluasi bacaan/tulisan murid..."></td>
            </tr>
            <tr>
                <td colspan="4" align="right"><button type="submit" name="tambah_jurnal">Simpan Jurnal</button></td>
            </tr>
        </table>
    </form>

    <br>
    <h4>Riwayat Jurnal Pembelajaran</h4>
    <form method="GET" action="">
        Filter Murid:
        <select name="id_murid">
            <option value="0">-- Semua Murid --</option>
            <?php foreach ($daftarMurid as $m) : ?>
                <option value="<?= ViewHelper::e($m['id_murid']); ?>" <?= ($filterMurid === (int)$m['id_murid']) ? 'selected' : ''; ?>>
                    <?= ViewHelper::e($m['nama_murid']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Filter</button>
    </form>
    <br>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th align="left">Nama Murid</th>
                <th>Jilid</th>
                <th>Halaman</th>
                <th align="left">Catatan Pengajar</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (count($daftarJurnal) > 0) : $no = 1; ?>
                <?php foreach ($daftarJurnal as $j) : ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td align="center"><?= ViewHelper::e($j['tanggal']); ?></td>
                        <td><?= ViewHelper::e($j['nama_murid']); ?></td>
                        <td align="center"><?= ViewHelper::e($j['jilid']); ?></td>
                        <td align="center">Hal. <?= ViewHelper::e($j['halaman']); ?></td>
                        <td><?= ViewHelper::e($j['catatan_pengajar']); ?></td>
                        <td align="center"><a href="jurnal.php?hapus=<?= ViewHelper::e($j['id_jurnal']); ?>" onclick="return confirm('Hapus catatan jurnal ini?')">Hapus</a></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr><td colspan="7" align="center">Belum ada catatan jurnal.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>
