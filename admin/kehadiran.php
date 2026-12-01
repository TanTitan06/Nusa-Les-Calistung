<?php
include "../koneksi.php";
include "../cek_login.php";
wajib_login('admin');

$tanggal = $_GET['tanggal'] ?? date('Y-m-d');
$tanggal_aman = mysqli_real_escape_string($koneksi, $tanggal);
$pesan = "";

if (isset($_POST['simpan_absen'])) {
    $tgl_simpan = mysqli_real_escape_string($koneksi, $_POST['tanggal_pertemuan']);
    $status_arr = $_POST['status'] ?? [];

    mysqli_query($koneksi, "DELETE FROM KEHADIRAN WHERE tanggal_pertemuan = '$tgl_simpan'");

    foreach ($status_arr as $id_murid => $status) {
        $id_m = (int)$id_murid;
        $st   = ($status === 'Hadir') ? 'Hadir' : 'Tidak Hadir';
        mysqli_query($koneksi, "INSERT INTO KEHADIRAN (id_murid, tanggal_pertemuan, status_kehadiran) VALUES ($id_m, '$tgl_simpan', '$st')");
    }

    $tanggal = $tgl_simpan;
    $tanggal_aman = $tgl_simpan;
    $pesan = "Data absensi tanggal $tgl_simpan berhasil disimpan.";
}

$q_absen = mysqli_query($koneksi, "SELECT m.id_murid, m.nama_murid, k.status_kehadiran
    FROM MURID m
    LEFT JOIN KEHADIRAN k ON m.id_murid = k.id_murid AND k.tanggal_pertemuan = '$tanggal_aman'
    ORDER BY m.nama_murid ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../style.css">
    <meta charset="UTF-8">
    <title>Kehadiran Murid - Admin</title>
</head>
<body>
    <?php include "menu.php"; ?>

    <h3>Manajemen Kehadiran (Absensi Harian)</h3>
    <?php if ($pesan !== "") : ?>
        <p style="color: green;"><strong><?= htmlspecialchars($pesan); ?></strong></p>
    <?php endif; ?>

    <form method="GET" action="">
        Pilih Tanggal Pertemuan:
        <input type="date" name="tanggal" value="<?= htmlspecialchars($tanggal); ?>" required>
        <button type="submit">Tampilkan Daftar</button>
    </form>
    <br>

    <form method="POST" action="">
        <input type="hidden" name="tanggal_pertemuan" value="<?= htmlspecialchars($tanggal); ?>">
        <table border="1" cellpadding="8" cellspacing="0" width="70%">
            <thead>
                <tr>
                    <th width="50">No</th>
                    <th align="left">Nama Murid</th>
                    <th width="220">Status Kehadiran (<?= htmlspecialchars($tanggal); ?>)</th>
                </tr>
            </thead>
            <tbody>
                <?php if (mysqli_num_rows($q_absen) > 0) : $no = 1; ?>
                    <?php while ($row = mysqli_fetch_assoc($q_absen)) : 
                        $st = $row['status_kehadiran'] ?? 'Hadir';
                    ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td><?= htmlspecialchars($row['nama_murid']); ?></td>
                            <td align="center">
                                <label><input type="radio" name="status[<?= $row['id_murid']; ?>]" value="Hadir" <?= ($st === 'Hadir') ? 'checked' : ''; ?>> Hadir</label>
                                &nbsp;
                                <label><input type="radio" name="status[<?= $row['id_murid']; ?>]" value="Tidak Hadir" <?= ($st === 'Tidak Hadir') ? 'checked' : ''; ?>> Tidak Hadir</label>
                            </td>
                        </tr>
                    <?php endwhile; ?>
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