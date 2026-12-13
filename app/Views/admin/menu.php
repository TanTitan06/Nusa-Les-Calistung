<h2>Panel Pengelola - Nusa Les Calistung</h2>
<p>Login sebagai: <strong><?= ViewHelper::e(Auth::getUsername()); ?></strong> (Admin)</p>
<p>
    <a href="index.php">Beranda</a> |
    <a href="murid.php">Murid &amp; Verifikasi</a> |
    <a href="kehadiran.php">Kehadiran</a> |
    <a href="jurnal.php">Jurnal</a> |
    <a href="pembayaran.php">Pembayaran</a> |
    <a href="akun.php">Akun</a> |
    <a href="../index.php" target="_blank">Lihat Web Publik</a> |
    <a href="../logout.php" onclick="return confirm('Yakin ingin logout?')">Logout</a>
</p>
<hr>
