<?php
include "../koneksi.php";
include "../cek_login.php";
wajib_login('admin');

$pesan = "";

if (isset($_POST['tambah_jurnal'])) {
    $id_murid = (int)$_POST['id_murid'];
    $tanggal  = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $jilid    = mysqli_real_escape_string($koneksi, $_POST['jilid']);
    $halaman  = (int)$_POST['halaman'];
    $catatan  = mysqli_real_escape_string($koneksi, trim($_POST['catatan_pengajar']));

    mysqli_query($koneksi, "INSERT INTO JURNAL_PEMBELAJARAN (id_murid, tanggal, jilid, halaman, catatan_pengajar)
        VALUES ($id_murid, '$tanggal', '$jilid', $halaman, '$catatan')");
    $pesan = "Catatan jurnal pembelajaran berhasil disimpan.";
}

if (isset($_GET['hapus'])) {
    $id_jurnal = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM JURNAL_PEMBELAJARAN WHERE id_jurnal = $id_jurnal");
    header("Location: jurnal.php?pesan=dihapus");
    exit;
}

if (isset($_GET['pesan']) && $_GET['pesan'] === 'dihapus') {
    $pesan = "Catatan jurnal berhasil dihapus.";
}

$filter_murid = (int)($_GET['id_murid'] ?? 0);
$where = ($filter_murid > 0) ? "WHERE j.id_murid = $filter_murid" : "";

$q_murid_opt = mysqli_query($koneksi, "SELECT id_murid, nama_murid FROM MURID ORDER BY nama_murid ASC");
$q_jurnal = mysqli_query($koneksi, "SELECT j.*, m.nama_murid FROM JURNAL_PEMBELAJARAN j 
    JOIN MURID m ON j.id_murid = m.id_murid $where ORDER BY j.tanggal DESC, j.id_jurnal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../style.css">
    <meta charset="UTF-8">
    <title>Jurnal Pembelajaran - Admin</title>
</head>
<body>
    <?php include "menu.php"; ?>

    <h3>Jurnal Pembelajaran Murid</h3>
    <?php if ($pesan !== "") : ?>
        <p style="color: green;"><strong><?= htmlspecialchars($pesan); ?></strong></p>
    <?php endif; ?>

    <h4>Catat Perkembangan Belajar</h4>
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
                <td>Tanggal</td>
                <td><input type="date" name="tanggal" value="<?= date('Y-m-d'); ?>" required></td>
            </tr>
            <tr>
                <td>Posisi Jilid / Materi</td>
                <td>
                    <select name="jilid" required>
                        <option value="Jilid 1">Jilid 1</option>
                        <option value="Jilid 2">Jilid 2</option>
                        <option value="Jilid 3">Jilid 3</option>
                        <option value="Jilid 4">Jilid 4</option>
                        <option value="Jilid 5">Jilid 5</option>
                        <option value="Jilid 6">Jilid 6</option>
                        <option value="Jilid 7">Jilid 7</option>
                        <option value="Mengaji">Mengaji</option>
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
            <?php mysqli_data_seek($q_murid_opt, 0); ?>
            <?php while ($m = mysqli_fetch_assoc($q_murid_opt)) : ?>
                <option value="<?= $m['id_murid']; ?>" <?= ($filter_murid === (int)$m['id_murid']) ? 'selected' : ''; ?>>
                    <?= htmlspecialchars($m['nama_murid']); ?>
                </option>
            <?php endwhile; ?>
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
            <?php if (mysqli_num_rows($q_jurnal) > 0) : $no = 1; ?>
                <?php while ($j = mysqli_fetch_assoc($q_jurnal)) : ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td align="center"><?= $j['tanggal']; ?></td>
                        <td><?= htmlspecialchars($j['nama_murid']); ?></td>
                        <td align="center"><?= htmlspecialchars($j['jilid']); ?></td>
                        <td align="center">Hal. <?= $j['halaman']; ?></td>
                        <td><?= htmlspecialchars($j['catatan_pengajar']); ?></td>
                        <td align="center"><a href="jurnal.php?hapus=<?= $j['id_jurnal']; ?>" onclick="return confirm('Hapus catatan jurnal ini?')">Hapus</a></td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr><td colspan="7" align="center">Belum ada catatan jurnal.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>