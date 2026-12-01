<?php
include "koneksi.php";

// Ambil data pengaturan web
$query_web = mysqli_query($koneksi, "SELECT * FROM PENGATURAN_WEB LIMIT 1");
$info = mysqli_fetch_assoc($query_web);

// Ambil data testimoni yang statusnya 'Tampil'
$query_testi = mysqli_query($koneksi, "SELECT * FROM TESTIMONI WHERE status_tampil = 'Tampil' ORDER BY id_testimoni DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($info['nama_bimbel'] ?? 'Nusa Les Calistung'); ?></title>
</head>
<body>
    <h1><?= htmlspecialchars($info['nama_bimbel'] ?? 'Nusa Les Calistung'); ?></h1>
    <p><?= htmlspecialchars($info['profil_singkat'] ?? ''); ?></p>

    <p>
        <a href="daftar.php"><strong>[ Daftar Murid Baru ]</strong></a> |
        <a href="login.php"><strong>[ Login Portal Admin / Orang Tua ]</strong></a>
        <?php if (!empty($info['no_whatsapp'])) : ?>
            | <a href="https://wa.me/<?= htmlspecialchars($info['no_whatsapp']); ?>" target="_blank"><strong>[ Hubungi Pengajar (WA) ]</strong></a>
        <?php endif; ?>
    </p>
    <hr>

    <h3>Informasi Program, Biaya, & Jadwal</h3>
    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <tr>
            <th width="25%" align="left">Program Pembelajaran</th>
            <td><?= nl2br(htmlspecialchars($info['rincian_program'] ?? '-')); ?></td>
        </tr>
        <tr>
            <th align="left">Rincian Biaya Les</th>
            <td><?= nl2br(htmlspecialchars($info['rincian_biaya'] ?? '-')); ?></td>
        </tr>
        <tr>
            <th align="left">Jadwal Belajar</th>
            <td><?= htmlspecialchars($info['jadwal_belajar'] ?? '-'); ?></td>
        </tr>
        <tr>
            <th align="left">Alamat Lokasi</th>
            <td>
                <?= htmlspecialchars($info['lokasi_alamat'] ?? '-'); ?>
                <?php if (!empty($info['link_gmaps'])) : ?>
                    (<a href="<?= htmlspecialchars($info['link_gmaps']); ?>" target="_blank">Buka Google Maps</a>)
                <?php endif; ?>
            </td>
        </tr>
    </table>

    <br>
    <h3>Testimoni Orang Tua Murid</h3>
    <?php if (mysqli_num_rows($query_testi) > 0) : ?>
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <thead>
                <tr>
                    <th width="25%" align="left">Nama Orang Tua</th>
                    <th align="left">Testimoni</th>
                    <th width="15%">Tanggal</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($t = mysqli_fetch_assoc($query_testi)) : ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($t['nama_orang_tua']); ?></strong></td>
                        <td>"<?= htmlspecialchars($t['isi_testimoni']); ?>"</td>
                        <td align="center"><?= htmlspecialchars($t['tanggal_dibuat']); ?></td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    <?php else : ?>
        <p>Belum ada testimoni yang ditampilkan.</p>
    <?php endif; ?>
</body>
</html>