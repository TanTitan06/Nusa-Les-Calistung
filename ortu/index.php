<?php
include "../koneksi.php";
include "../cek_login.php";
wajib_login('orang_tua');

$id_user = (int)$_SESSION['id_user'];

// 1. Ambil profil orang tua berdasarkan id_user yang login
$q_ortu = mysqli_query($koneksi, "SELECT * FROM ORANG_TUA WHERE id_user = $id_user LIMIT 1");
$ortu   = mysqli_fetch_assoc($q_ortu);

// Ambil nomor WhatsApp pengajar dari pengaturan web
$q_web   = mysqli_query($koneksi, "SELECT no_whatsapp FROM PENGATURAN_WEB LIMIT 1");
$wa_web  = mysqli_fetch_assoc($q_web)['no_whatsapp'] ?? '';

$daftar_anak = [];
$anak_aktif  = null;

if ($ortu) {
    $id_ortu = (int)$ortu['id_orang_tua'];

    // 2. Ambil semua anak yang terdaftar di bawah orang tua ini
    $q_anak = mysqli_query($koneksi, "SELECT * FROM MURID WHERE id_orang_tua = $id_ortu ORDER BY id_murid ASC");
    while ($row = mysqli_fetch_assoc($q_anak)) {
        $daftar_anak[] = $row;
    }

    // 3. Tentukan anak yang sedang dipilih (default anak pertama, sekaligus mencegah akses ID anak orang lain)
    if (count($daftar_anak) > 0) {
        $id_pilih   = (int)($_GET['id_murid'] ?? 0);
        $anak_aktif = $daftar_anak[0];

        foreach ($daftar_anak as $anak) {
            if ((int)$anak['id_murid'] === $id_pilih) {
                $anak_aktif = $anak;
                break;
            }
        }

        $id_murid = (int)$anak_aktif['id_murid'];

        // 4. Ambil riwayat jurnal pembelajaran anak
        $q_jurnal = mysqli_query($koneksi, "SELECT * FROM JURNAL_PEMBELAJARAN 
            WHERE id_murid = $id_murid ORDER BY tanggal DESC, id_jurnal DESC");

        // 5. Ambil riwayat kehadiran & hitung rekap hadir/tidak hadir
        $q_absen = mysqli_query($koneksi, "SELECT * FROM KEHADIRAN 
            WHERE id_murid = $id_murid ORDER BY tanggal_pertemuan DESC");
        $riwayat_absen    = [];
        $total_hadir      = 0;
        $total_tidak_hadir = 0;

        while ($abs = mysqli_fetch_assoc($q_absen)) {
            $riwayat_absen[] = $abs;
            if ($abs['status_kehadiran'] === 'Hadir') {
                $total_hadir++;
            } else {
                $total_tidak_hadir++;
            }
        }

        // 6. Ambil riwayat pembayaran les anak
        $q_bayar = mysqli_query($koneksi, "SELECT * FROM PEMBAYARAN 
            WHERE id_murid = $id_murid ORDER BY tanggal DESC, id_pembayaran DESC");
    }
}
?>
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
        Selamat datang, <strong><?= htmlspecialchars($ortu['nama_orang_tua'] ?? $_SESSION['username']); ?></strong>
        (Username: <?= htmlspecialchars($_SESSION['username']); ?>) |
        <a href="../index.php" target="_blank">Lihat Beranda Web</a>
        <?php if ($wa_web !== '') : ?>
            | <a href="https://wa.me/<?= htmlspecialchars($wa_web); ?>" target="_blank">Hubungi Pengajar (WA)</a>
        <?php endif; ?>
        | <a href="../logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
    </p>
    <hr>

    <?php if (!$ortu) : ?>
        <p style="color: red;">Data profil orang tua belum terhubung dengan akun ini. Silakan hubungi pengajar.</p>

    <?php elseif (count($daftar_anak) === 0) : ?>
        <p>Belum ada data murid yang terdaftar atas nama Anda.</p>

    <?php else : ?>
        <?php if (count($daftar_anak) > 1) : ?>
            <form method="GET" action="">
                <label><strong>Pilih Data Anak:</strong></label>
                <select name="id_murid" onchange="this.form.submit()">
                    <?php foreach ($daftar_anak as $anak) : ?>
                        <option value="<?= $anak['id_murid']; ?>" <?= ((int)$anak['id_murid'] === (int)$anak_aktif['id_murid']) ? 'selected' : ''; ?>>
                            <?= htmlspecialchars($anak['nama_murid']); ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit">Tampilkan</button>
            </form>
            <br>
        <?php endif; ?>

        <h3>1. Biodata & Ringkasan Belajar Anak</h3>
        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <tr>
                <th width="20%" align="left">Nama Murid</th>
                <td width="30%"><strong><?= htmlspecialchars($anak_aktif['nama_murid']); ?></strong></td>
                <th width="20%" align="left">Rekap Kehadiran</th>
                <td width="30%">
                    Hadir: <strong><?= $total_hadir; ?></strong> kali |
                    Tidak Hadir: <strong><?= $total_tidak_hadir; ?></strong> kali
                </td>
            </tr>
            <tr>
                <th align="left">Tanggal Lahir</th>
                <td><?= htmlspecialchars($anak_aktif['tanggal_lahir']); ?></td>
                <th align="left">Alamat</th>
                <td><?= htmlspecialchars($anak_aktif['alamat_murid']); ?></td>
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
                <?php if (mysqli_num_rows($q_jurnal) > 0) : $no = 1; ?>
                    <?php while ($j = mysqli_fetch_assoc($q_jurnal)) : ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td align="center"><?= $j['tanggal']; ?></td>
                            <td align="center"><strong><?= htmlspecialchars($j['jilid']); ?></strong></td>
                            <td align="center">Hal. <?= $j['halaman']; ?></td>
                            <td><?= $j['catatan_pengajar'] ? htmlspecialchars($j['catatan_pengajar']) : '-'; ?></td>
                        </tr>
                    <?php endwhile; ?>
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
                <?php if (count($riwayat_absen) > 0) : $no = 1; ?>
                    <?php foreach ($riwayat_absen as $abs) : ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td align="center"><?= $abs['tanggal_pertemuan']; ?></td>
                            <td align="center"><strong><?= htmlspecialchars($abs['status_kehadiran']); ?></strong></td>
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
                <?php if (mysqli_num_rows($q_bayar) > 0) : $no = 1; ?>
                    <?php while ($b = mysqli_fetch_assoc($q_bayar)) : ?>
                        <tr>
                            <td align="center"><?= $no++; ?></td>
                            <td align="center"><code><?= htmlspecialchars($b['no_kuitansi']); ?></code></td>
                            <td align="center"><?= $b['tanggal']; ?></td>
                            <td><?= htmlspecialchars($b['jenis_pembayaran']); ?></td>
                            <td align="right">Rp <?= number_format($b['jumlah'], 0, ',', '.'); ?></td>
                            <td align="center"><strong><?= htmlspecialchars($b['status_pembayaran']); ?></strong></td>
                        </tr>
                    <?php endwhile; ?>
                <?php else : ?>
                    <tr><td colspan="6" align="center">Belum ada riwayat pembayaran.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    <?php endif; ?>
</body>
</html>