<?php
include "../koneksi.php";
include "../cek_login.php";
wajib_login('admin');

$pesan = "";

if (isset($_POST['proses_verifikasi'])) {
    $id_daftar = (int)$_POST['id_daftar'];
    $aksi      = $_POST['aksi']; // 'Diterima' atau 'Ditolak'

    $q_cek = mysqli_query($koneksi, "SELECT * FROM PENDAFTARAN_ONLINE WHERE id_daftar = $id_daftar AND status_verifikasi = 'Menunggu'");
    if (mysqli_num_rows($q_cek) === 1) {
        $pendaftar = mysqli_fetch_assoc($q_cek);

        if ($aksi === 'Diterima') {
            $nama_ortu  = mysqli_real_escape_string($koneksi, trim($pendaftar['nama_orang_tua']));
            $no_telp    = mysqli_real_escape_string($koneksi, trim($pendaftar['no_telepon']));
            $nama_murid = mysqli_real_escape_string($koneksi, trim($pendaftar['nama_calon_murid']));
            $tgl_lahir  = mysqli_real_escape_string($koneksi, $pendaftar['tanggal_lahir']);
            $alamat     = mysqli_real_escape_string($koneksi, trim($pendaftar['alamat_murid']));

            // Cek apakah orang tua sudah terdaftar sebelumnya (untuk kasus mendaftarkan anak ke-2, dst.)
            $q_ortu_ada = mysqli_query($koneksi, "SELECT id_orang_tua FROM ORANG_TUA WHERE no_telepon = '$no_telp' OR nama_orang_tua = '$nama_ortu' LIMIT 1");

            if (mysqli_num_rows($q_ortu_ada) > 0) {
                $id_ortu = (int)mysqli_fetch_assoc($q_ortu_ada)['id_orang_tua'];
                $ket_ortu = " dan digabungkan ke akun orang tua yang sudah ada";
            } else {
                mysqli_query($koneksi, "INSERT INTO ORANG_TUA (id_user, nama_orang_tua, no_telepon) VALUES (NULL, '$nama_ortu', '$no_telp')");
                $id_ortu = mysqli_insert_id($koneksi);
                $ket_ortu = "";
            }

            mysqli_query($koneksi, "INSERT INTO MURID (id_orang_tua, nama_murid, tanggal_lahir, alamat_murid) VALUES ($id_ortu, '$nama_murid', '$tgl_lahir', '$alamat')");
            mysqli_query($koneksi, "UPDATE PENDAFTARAN_ONLINE SET status_verifikasi = 'Diterima' WHERE id_daftar = $id_daftar");

            $pesan = "Pendaftar atas nama {$pendaftar['nama_calon_murid']} berhasil DITERIMA" . $ket_ortu . ".";
        } elseif ($aksi === 'Ditolak') {
            mysqli_query($koneksi, "UPDATE PENDAFTARAN_ONLINE SET status_verifikasi = 'Ditolak' WHERE id_daftar = $id_daftar");
            $pesan = "Pendaftaran telah DITOLAK.";
        }
    }
}

$q_list = mysqli_query($koneksi, "SELECT * FROM PENDAFTARAN_ONLINE ORDER BY FIELD(status_verifikasi, 'Menunggu', 'Diterima', 'Ditolak'), tanggal_daftar DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Verifikasi Pendaftaran - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include "menu.php"; ?>

    <h3>Verifikasi Pendaftaran Murid Baru</h3>
    <?php if ($pesan !== "") : ?>
        <p style="color: green;"><strong><?= htmlspecialchars($pesan); ?></strong></p>
    <?php endif; ?>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th>Tgl Daftar</th>
                <th align="left">Calon Murid & Tgl Lahir</th>
                <th align="left">Alamat</th>
                <th align="left">Orang Tua & No. WA</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($q_list) > 0) : $no = 1; ?>
                <?php while ($row = mysqli_fetch_assoc($q_list)) : ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td align="center"><?= $row['tanggal_daftar']; ?></td>
                        <td>
                            <strong><?= htmlspecialchars($row['nama_calon_murid']); ?></strong><br>
                            <small>Lahir: <?= $row['tanggal_lahir']; ?></small>
                        </td>
                        <td><?= htmlspecialchars($row['alamat_murid']); ?></td>
                        <td>
                            <?= htmlspecialchars($row['nama_orang_tua']); ?><br>
                            <small>WA: <?= htmlspecialchars($row['no_telepon']); ?></small>
                        </td>
                        <td align="center"><strong><?= $row['status_verifikasi']; ?></strong></td>
                        <td align="center">
                            <?php if ($row['status_verifikasi'] === 'Menunggu') : ?>
                                <form method="POST" action="" style="display: inline;">
                                    <input type="hidden" name="id_daftar" value="<?= $row['id_daftar']; ?>">
                                    <input type="hidden" name="aksi" value="Diterima">
                                    <button type="submit" name="proses_verifikasi" onclick="return confirm('Terima calon murid ini?')">Terima</button>
                                </form>
                                <form method="POST" action="" style="display: inline;">
                                    <input type="hidden" name="id_daftar" value="<?= $row['id_daftar']; ?>">
                                    <input type="hidden" name="aksi" value="Ditolak">
                                    <button type="submit" name="proses_verifikasi" onclick="return confirm('Tolak pendaftaran ini?')">Tolak</button>
                                </form>
                            <?php else : ?>
                                -
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr><td colspan="7" align="center">Belum ada data pendaftaran online.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>