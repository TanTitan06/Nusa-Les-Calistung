<?php

class AdminController extends BaseController
{
    public function dashboard(): void
    {
        Auth::wajibLogin('admin');
        $stats = ['total_murid' => 0, 'tgl_terakhir' => null, 'hadir_terakhir' => 0, 'total_tercatat' => 0, 'pemasukan_bulan' => 0.0, 'pendaftar_menunggu' => 0];
        $daftarLanjut = [];
        $pesanError = '';

        try {
            $this->denganDatabase(function (mysqli $db) use (&$stats, &$daftarLanjut): void {
                $model = new MuridModel($db);
                $stats = $model->ambilRingkasanDashboard(date('Y-m'));
                $daftarLanjut = $model->daftarMuridJilidLanjut();
            });
        } catch (ValidationException | DatabaseException $e) {
            $pesanError = $e->getMessage();
        }

        $this->render('admin/index', compact('stats', 'daftarLanjut', 'pesanError'));
    }

    public function murid(): void
    {
        Auth::wajibLogin('admin');
        $pesan = '';
        $pesanError = '';
        $redirectUrl = null;
        $cari = trim((string)($_GET['cari'] ?? ''));
        $daftarOrtu = [];
        $daftarMurid = [];
        $daftarPendaftar = [];

        try {
            $this->denganDatabase(function (mysqli $db) use (&$pesan, &$pesanError, &$redirectUrl, $cari, &$daftarOrtu, &$daftarMurid, &$daftarPendaftar): void {
                $model = new MuridModel($db);
                try {
                    if (isset($_POST['proses_verifikasi'])) {
                        $pesan = $model->prosesVerifikasi((int)($_POST['id_daftar'] ?? 0), (string)($_POST['aksi'] ?? ''));
                    } elseif (isset($_POST['tambah_murid'])) {
                        $model->tambahMurid($_POST);
                        $pesan = 'Data murid berhasil disimpan.';
                    } elseif (isset($_GET['hapus'])) {
                        $model->hapusMurid((int)$_GET['hapus']);
                        $redirectUrl = 'murid.php?pesan=dihapus';
                    }
                } catch (ValidationException | DatabaseException $e) {
                    $pesanError = $e->getMessage();
                }

                if ($redirectUrl === null) {
                    if (isset($_GET['pesan']) && $_GET['pesan'] === 'dihapus' && $pesan === '') {
                        $pesan = 'Data murid beserta riwayatnya berhasil dihapus.';
                    }
                    $daftarPendaftar = $model->pendaftarMenunggu();
                    $daftarOrtu      = $model->semuaOrangTua();
                    $daftarMurid     = $model->cariMurid($cari);
                }
            });
        } catch (ValidationException | DatabaseException $e) {
            $pesanError = $e->getMessage();
        }

        if ($redirectUrl !== null) {
            header('Location: ' . $redirectUrl);
            exit;
        }

        $this->render('admin/murid', compact('pesan', 'pesanError', 'cari', 'daftarOrtu', 'daftarMurid', 'daftarPendaftar'));
    }

    public function kehadiran(): void
    {
        Auth::wajibLogin('admin');
        $tanggal = (string)($_GET['tanggal'] ?? date('Y-m-d'));
        $pesan = '';
        $pesanError = '';
        $daftarAbsen = [];

        try {
            $this->denganDatabase(function (mysqli $db) use (&$tanggal, &$pesan, &$pesanError, &$daftarAbsen): void {
                $model = new KehadiranModel($db);
                if (isset($_POST['simpan_absen'])) {
                    try {
                        $tglSimpan = (string)($_POST['tanggal_pertemuan'] ?? '');
                        $statusArr = is_array($_POST['status'] ?? null) ? $_POST['status'] : [];
                        $model->simpanAbsensi($tglSimpan, $statusArr);
                        $tanggal = $tglSimpan;
                        $pesan = "Data absensi tanggal $tglSimpan berhasil disimpan.";
                    } catch (ValidationException | DatabaseException $e) {
                        $pesanError = $e->getMessage();
                    }
                }

                try {
                    $daftarAbsen = $model->daftarKehadiranTanggal($tanggal);
                } catch (ValidationException $e) {
                    $pesanError = $e->getMessage();
                    $tanggal = date('Y-m-d');
                    $daftarAbsen = $model->daftarKehadiranTanggal($tanggal);
                }
            });
        } catch (ValidationException | DatabaseException $e) {
            $pesanError = $e->getMessage();
        }

        $this->render('admin/kehadiran', compact('tanggal', 'pesan', 'pesanError', 'daftarAbsen'));
    }

    public function jurnal(): void
    {
        Auth::wajibLogin('admin');
        $pesan = '';
        $pesanError = '';
        $redirectUrl = null;
        $filterMurid = (int)($_GET['id_murid'] ?? 0);
        $daftarMurid = [];
        $daftarJurnal = [];

        try {
            $this->denganDatabase(function (mysqli $db) use (&$pesan, &$pesanError, &$redirectUrl, $filterMurid, &$daftarMurid, &$daftarJurnal): void {
                $jurnalModel = new JurnalModel($db);
                $muridModel  = new MuridModel($db);
                try {
                    if (isset($_POST['tambah_jurnal'])) {
                        $jurnalModel->tambahJurnal(
                            (int)($_POST['id_murid'] ?? 0),
                            (string)($_POST['tanggal'] ?? ''),
                            (string)($_POST['jilid'] ?? ''),
                            (int)($_POST['halaman'] ?? 0),
                            (string)($_POST['catatan_pengajar'] ?? '')
                        );
                        $pesan = 'Catatan jurnal pembelajaran berhasil disimpan.';
                    } elseif (isset($_GET['hapus'])) {
                        $jurnalModel->hapusJurnal((int)$_GET['hapus']);
                        $redirectUrl = 'jurnal.php?pesan=dihapus';
                    }
                } catch (ValidationException | DatabaseException $e) {
                    $pesanError = $e->getMessage();
                }

                if ($redirectUrl === null) {
                    if (isset($_GET['pesan']) && $_GET['pesan'] === 'dihapus' && $pesan === '') {
                        $pesan = 'Catatan jurnal berhasil dihapus.';
                    }
                    $daftarMurid  = $muridModel->daftarMuridOpsi();
                    $daftarJurnal = $jurnalModel->daftarJurnal($filterMurid);
                }
            });
        } catch (ValidationException | DatabaseException $e) {
            $pesanError = $e->getMessage();
        }

        if ($redirectUrl !== null) {
            header('Location: ' . $redirectUrl);
            exit;
        }

        $this->render('admin/jurnal', compact('pesan', 'pesanError', 'filterMurid', 'daftarMurid', 'daftarJurnal'));
    }

    public function pembayaran(): void
    {
        Auth::wajibLogin('admin');
        $pesan = '';
        $pesanError = '';
        $daftarMurid = [];
        $daftarBayar = [];

        try {
            $this->denganDatabase(function (mysqli $db) use (&$pesan, &$pesanError, &$daftarMurid, &$daftarBayar): void {
                $bayarModel = new PembayaranModel($db);
                $muridModel = new MuridModel($db);
                if (isset($_POST['tambah_pembayaran'])) {
                    try {
                        $noInv = $bayarModel->tambahPembayaran(
                            (int)($_POST['id_murid'] ?? 0),
                            (string)($_POST['tanggal'] ?? ''),
                            (string)($_POST['jenis_pembayaran'] ?? ''),
                            (float)($_POST['jumlah'] ?? 0),
                            (string)($_POST['status_pembayaran'] ?? 'Lunas')
                        );
                        $pesan = "Transaksi pembayaran berhasil dicatat dengan nomor referensi: $noInv";
                    } catch (ValidationException | DatabaseException $e) {
                        $pesanError = $e->getMessage();
                    }
                }
                $daftarMurid = $muridModel->daftarMuridOpsi();
                $daftarBayar = $bayarModel->daftarPembayaran();
            });
        } catch (ValidationException | DatabaseException $e) {
            $pesanError = $e->getMessage();
        }

        $this->render('admin/pembayaran', compact('pesan', 'pesanError', 'daftarMurid', 'daftarBayar'));
    }

    public function akun(): void
    {
        Auth::wajibLogin('admin');
        $pesanSukses = '';
        $pesanError  = '';
        $daftarAkun  = [];
        $ortuKosong  = [];

        try {
            $this->denganDatabase(function (mysqli $db) use (&$pesanSukses, &$pesanError, &$daftarAkun, &$ortuKosong): void {
                $authModel = new AuthModel($db);
                if (isset($_POST['buat_akun'])) {
                    try {
                        $username = (string)($_POST['username'] ?? '');
                        $authModel->buatAkun(
                            $username,
                            (string)($_POST['password'] ?? ''),
                            (string)($_POST['role'] ?? ''),
                            (int)($_POST['id_orang_tua'] ?? 0)
                        );
                        $pesanSukses = 'Akun baru (' . trim($username) . ') berhasil dibuat.';
                    } catch (ValidationException | DatabaseException $e) {
                        $pesanError = $e->getMessage();
                    }
                }
                $daftarAkun = $authModel->semuaAkun();
                $ortuKosong = $authModel->daftarOrangTuaTanpaAkun();
            });
        } catch (ValidationException | DatabaseException $e) {
            $pesanError = $e->getMessage();
        }

        $this->render('admin/akun', compact('pesanSukses', 'pesanError', 'daftarAkun', 'ortuKosong'));
    }
}
