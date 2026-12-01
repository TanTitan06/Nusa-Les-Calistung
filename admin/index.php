<?php
include "../koneksi.php";
include "../cek_login.php";
wajib_login('admin');

// 1. Total Murid Aktif
$q_murid = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM MURID");
$total_murid = mysqli_fetch_assoc($q_murid)['total'];

// 2. Kehadiran Terakhir
$q_tgl = mysqli_query($koneksi, "SELECT MAX(tanggal_pertemuan) AS tgl FROM KEHADIRAN");
$tgl_terakhir = mysqli_fetch_assoc($q_tgl)['tgl'];
$hadir_terakhir = 0;
$total_tercatat = 0;

if ($tgl_terakhir) {
    $q_hadir = mysqli_query($koneksi, "SELECT 
        SUM(CASE WHEN status_kehadiran = 'Hadir' THEN 1 ELSE 0 END) AS hadir,
        COUNT(*) AS total
        FROM KEHADIRAN WHERE tanggal_pertemuan = '$tgl_terakhir'");
    $d_hadir = mysqli_fetch_assoc($q_hadir);
    $hadir_terakhir = $d_hadir['hadir'] ?? 0;
    $total_tercatat = $d_hadir['total'] ?? 0;
}

// 3. Pemasukan Bulan Ini (Lunas)
$bulan_ini = date('Y-m');
$q_bayar = mysqli_query($koneksi, "SELECT COALESCE(SUM(jumlah), 0) AS total FROM PEMBAYARAN 
    WHERE status_pembayaran = 'Lunas' AND DATE_FORMAT(tanggal, '%Y-%m') = '$bulan_ini'");
$pemasukan_bulan = mysqli_fetch_assoc($q_bayar)['total'];

// 4. Pendaftar Menunggu Verifikasi
$q_daftar = mysqli_query($koneksi, "SELECT COUNT(*) AS total FROM PENDAFTARAN_ONLINE WHERE status_verifikasi = 'Menunggu'");
$pendaftar_menunggu = mysqli_fetch_assoc($q_daftar)['total'];

// 5. Murid Mencapai Jilid 4 atau Lebih
$q_lanjut = mysqli_query($koneksi, "SELECT m.nama_murid, ot.nama_orang_tua, j.jilid, j.halaman, j.tanggal
    FROM JURNAL_PEMBELAJARAN j
    JOIN MURID m ON j.id_murid = m.id_murid
    JOIN ORANG_TUA ot ON m.id_orang_tua = ot.id_orang_tua
    WHERE j.id_jurnal IN (SELECT MAX(id_jurnal) FROM JURNAL_PEMBELAJARAN GROUP BY id_murid)
      AND j.jilid IN ('Jilid 4', 'Jilid 5', 'Jilid 6', 'Jilid 7', 'Mengaji')
    ORDER BY j.tanggal DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="../style.css">
    <meta charset="UTF-8">
    <title>Beranda Admin - Nusa Les Calistung</title>
</head>
<body>
    <?php include "menu.php"; ?>

    <h3>Ringkasan Statistik Lembaga</h3>
    <table border="1" cellpadding="10" cellspacing="0" width="100%">
        <tr>
            <th width="25%">Total Murid Aktif</th>
            <th width="25%">Kehadiran Terakhir (<?= $tgl_terakhir ?: '-'; ?>)</th>
            <th width="25%">Pemasukan Bulan Ini</th>
            <th width="25%">Pendaftar Menunggu</th>
        </tr>
        <tr align="center">
            <td><strong><?= $total_murid; ?> Murid</strong></td>
            <td><strong><?= $hadir_terakhir; ?> / <?= $total_tercatat; ?> Hadir</strong></td>
            <td><strong>Rp <?= number_format($pemasukan_bulan, 0, ',', '.'); ?></strong></td>
            <td><strong><?= $pendaftar_menunggu; ?> Calon</strong> (<a href="verifikasi.php">Periksa</a>)</td>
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
            <?php if (mysqli_num_rows($q_lanjut) > 0) : $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($q_lanjut)) : ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td><?= htmlspecialchars($row['nama_murid']); ?></td>
                        <td><?= htmlspecialchars($row['nama_orang_tua']); ?></td>
                        <td align="center"><?= htmlspecialchars($row['jilid']); ?></td>
                        <td align="center">Hal. <?= $row['halaman']; ?></td>
                        <td align="center"><?= $row['tanggal']; ?></td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr><td colspan="6" align="center">Belum ada murid pada Jilid 4 atau lebih.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>