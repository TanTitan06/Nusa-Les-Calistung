<?php
include "../koneksi.php";
include "../cek_login.php";
wajib_login('admin');

$pesan       = "";
$pesan_error = "";

// Tambah Murid (bisa pilih orang tua lama atau buat orang tua baru)
if (isset($_POST['tambah_murid'])) {
    $nama_murid   = mysqli_real_escape_string($koneksi, trim($_POST['nama_murid']));
    $tgl_lahir    = mysqli_real_escape_string($koneksi, trim($_POST['tanggal_lahir']));
    $alamat       = mysqli_real_escape_string($koneksi, trim($_POST['alamat_murid']));
    $id_ortu_lama = (int)($_POST['id_ortu_lama'] ?? 0);

    if ($id_ortu_lama > 0) {
        mysqli_query($koneksi, "INSERT INTO MURID (id_orang_tua, nama_murid, tanggal_lahir, alamat_murid) VALUES ($id_ortu_lama, '$nama_murid', '$tgl_lahir', '$alamat')");
        $pesan = "Data anak baru berhasil ditambahkan ke orang tua yang dipilih.";
    } else {
        $nama_ortu = mysqli_real_escape_string($koneksi, trim($_POST['nama_orang_tua']));
        $no_telp   = mysqli_real_escape_string($koneksi, trim($_POST['no_telepon']));
        $username  = mysqli_real_escape_string($koneksi, trim($_POST['username_ortu']));
        $password  = mysqli_real_escape_string($koneksi, trim($_POST['password_ortu']));

        if ($nama_ortu === "" || $no_telp === "") {
            $pesan_error = "Jika tidak memilih orang tua lama, Nama dan No. Telepon orang tua baru wajib diisi!";
        } else {
            $id_user_sql = "NULL";
            if ($username !== "" && $password !== "") {
                if (mysqli_query($koneksi, "INSERT INTO USERS (username, password, role) VALUES ('$username', '$password', 'orang_tua')")) {
                    $id_user_sql = mysqli_insert_id($koneksi);
                }
            }

            mysqli_query($koneksi, "INSERT INTO ORANG_TUA (id_user, nama_orang_tua, no_telepon) VALUES ($id_user_sql, '$nama_ortu', '$no_telp')");
            $id_ortu = mysqli_insert_id($koneksi);

            mysqli_query($koneksi, "INSERT INTO MURID (id_orang_tua, nama_murid, tanggal_lahir, alamat_murid) VALUES ($id_ortu, '$nama_murid', '$tgl_lahir', '$alamat')");
            $pesan = "Data murid dan orang tua baru berhasil ditambahkan.";
        }
    }
}

// Hapus Murid
if (isset($_GET['hapus'])) {
    $id_murid = (int)$_GET['hapus'];
    mysqli_query($koneksi, "DELETE FROM JURNAL_PEMBELAJARAN WHERE id_murid = $id_murid");
    mysqli_query($koneksi, "DELETE FROM KEHADIRAN WHERE id_murid = $id_murid");
    mysqli_query($koneksi, "DELETE FROM PEMBAYARAN WHERE id_murid = $id_murid");
    mysqli_query($koneksi, "DELETE FROM MURID WHERE id_murid = $id_murid");
    header("Location: murid.php?pesan=dihapus");
    exit;
}

if (isset($_GET['pesan']) && $_GET['pesan'] === 'dihapus') {
    $pesan = "Data murid beserta riwayatnya berhasil dihapus.";
}

$cari = mysqli_real_escape_string($koneksi, trim($_GET['cari'] ?? ''));
$where = ($cari !== '') ? "WHERE m.nama_murid LIKE '%$cari%' OR ot.nama_orang_tua LIKE '%$cari%'" : "";

$q_ortu_opt = mysqli_query($koneksi, "SELECT id_orang_tua, nama_orang_tua, no_telepon FROM ORANG_TUA ORDER BY nama_orang_tua ASC");

$q_murid = mysqli_query($koneksi, "SELECT m.*, ot.nama_orang_tua, ot.no_telepon, u.username
    FROM MURID m
    JOIN ORANG_TUA ot ON m.id_orang_tua = ot.id_orang_tua
    LEFT JOIN USERS u ON ot.id_user = u.id_user
    $where ORDER BY ot.nama_orang_tua ASC, m.nama_murid ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Murid & Orang Tua - Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>
    <?php include "menu.php"; ?>

    <h3>Manajemen Data Murid & Orang Tua</h3>
    <?php if ($pesan !== "") : ?>
        <p style="color: green;"><strong><?= htmlspecialchars($pesan); ?></strong></p>
    <?php endif; ?>
    <?php if ($pesan_error !== "") : ?>
        <p style="color: red;"><strong><?= htmlspecialchars($pesan_error); ?></strong></p>
    <?php endif; ?>

    <h4>Tambah Murid Baru</h4>
    <form method="POST" action="">
        <table border="1" cellpadding="6" cellspacing="0" width="100%">
            <tr>
                <td width="18%">Nama Murid</td>
                <td width="32%"><input type="text" name="nama_murid" required></td>
                <td width="22%">Pilih Orang Tua Lama<br><small>(Jika mendaftarkan anak ke-2)</small></td>
                <td width="28%">
                    <select name="id_ortu_lama">
                        <option value="0">-- Buat Data Orang Tua Baru --</option>
                        <?php while ($ot = mysqli_fetch_assoc($q_ortu_opt)) : ?>
                            <option value="<?= $ot['id_orang_tua']; ?>">
                                <?= htmlspecialchars($ot['nama_orang_tua']); ?> (<?= htmlspecialchars($ot['no_telepon']); ?>)
                            </option>
                        <?php endwhile; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <td>Tanggal Lahir</td>
                <td><input type="date" name="tanggal_lahir" required></td>
                <td>Nama Orang Tua Baru</td>
                <td><input type="text" name="nama_orang_tua" placeholder="Isi jika orang tua baru"></td>
            </tr>
            <tr>
                <td>Alamat Murid</td>
                <td><input type="text" name="alamat_murid" required></td>
                <td>No. Telepon / WA Baru</td>
                <td><input type="text" name="no_telepon" placeholder="Isi jika orang tua baru"></td>
            </tr>
            <tr>
                <td colspan="2"></td>
                <td>Username Ortu (Opsional)</td>
                <td><input type="text" name="username_ortu" placeholder="Kosongkan jika belum ada"></td>
            </tr>
            <tr>
                <td colspan="2"></td>
                <td>Password Ortu (Opsional)</td>
                <td><input type="password" name="password_ortu" placeholder="Isi jika buat akun"></td>
            </tr>
            <tr>
                <td colspan="4" align="right"><button type="submit" name="tambah_murid">Simpan Data Murid</button></td>
            </tr>
        </table>
    </form>

    <br>
    <h4>Daftar Murid Aktif</h4>
    <form method="GET" action="">
        Cari Nama Murid / Orang Tua:
        <input type="text" name="cari" value="<?= htmlspecialchars($cari); ?>">
        <button type="submit">Cari</button>
        <?php if ($cari !== '') : ?><a href="murid.php">Reset</a><?php endif; ?>
    </form>
    <br>

    <table border="1" cellpadding="8" cellspacing="0" width="100%">
        <thead>
            <tr>
                <th>No</th>
                <th align="left">Nama Murid</th>
                <th>Tgl Lahir</th>
                <th align="left">Alamat</th>
                <th align="left">Nama Orang Tua</th>
                <th>No. Telp</th>
                <th>Akun Login</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php if (mysqli_num_rows($q_murid) > 0) : $no = 1; ?>
                <?php while ($m = mysqli_fetch_assoc($q_murid)) : ?>
                    <tr>
                        <td align="center"><?= $no++; ?></td>
                        <td><strong><?= htmlspecialchars($m['nama_murid']); ?></strong></td>
                        <td align="center"><?= $m['tanggal_lahir']; ?></td>
                        <td><?= htmlspecialchars($m['alamat_murid']); ?></td>
                        <td><?= htmlspecialchars($m['nama_orang_tua']); ?></td>
                        <td align="center"><?= htmlspecialchars($m['no_telepon']); ?></td>
                        <td align="center"><?= $m['username'] ? htmlspecialchars($m['username']) : '<em>Belum ada</em>'; ?></td>
                        <td align="center">
                            <a href="murid.php?hapus=<?= $m['id_murid']; ?>" onclick="return confirm('Hapus murid ini beserta seluruh riwayat jurnal, absensi, dan pembayarannya?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            <?php else : ?>
                <tr><td colspan="8" align="center">Data murid tidak ditemukan.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>