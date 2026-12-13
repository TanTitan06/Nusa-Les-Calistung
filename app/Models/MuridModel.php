<?php

class MuridModel extends BaseModel
{
    public function ambilRingkasanDashboard(string $tahunBulan): array
    {
        $totalMurid = (int)($this->fetchOnePrepared('SELECT COUNT(*) AS total FROM MURID')['total'] ?? 0);
        $tglTerakhir = $this->fetchOnePrepared('SELECT MAX(tanggal_pertemuan) AS tgl FROM KEHADIRAN')['tgl'] ?? null;

        $hadirTerakhir = 0;
        $totalTercatat = 0;
        if ($tglTerakhir !== null) {
            $hadirRow = $this->fetchOnePrepared(
                "SELECT COALESCE(SUM(CASE WHEN status_kehadiran = 'Hadir' THEN 1 ELSE 0 END), 0) AS hadir, COUNT(*) AS total
                 FROM KEHADIRAN WHERE tanggal_pertemuan = ?",
                's',
                [$tglTerakhir]
            );
            $hadirTerakhir = (int)($hadirRow['hadir'] ?? 0);
            $totalTercatat = (int)($hadirRow['total'] ?? 0);
        }

        $awalBulan = $tahunBulan . '-01';
        $akhirBulan = (new DateTimeImmutable($awalBulan))->modify('+1 month')->format('Y-m-d');
        $pemasukan = (float)($this->fetchOnePrepared(
            "SELECT COALESCE(SUM(jumlah), 0) AS total FROM PEMBAYARAN WHERE status_pembayaran = 'Lunas' AND tanggal >= ? AND tanggal < ?",
            'ss',
            [$awalBulan, $akhirBulan]
        )['total'] ?? 0);

        $menunggu = (int)($this->fetchOnePrepared(
            "SELECT COUNT(*) AS total FROM PENDAFTARAN_ONLINE WHERE status_verifikasi = 'Menunggu'"
        )['total'] ?? 0);

        return [
            'total_murid'        => $totalMurid,
            'tgl_terakhir'       => $tglTerakhir,
            'hadir_terakhir'     => $hadirTerakhir,
            'total_tercatat'     => $totalTercatat,
            'pemasukan_bulan'    => $pemasukan,
            'pendaftar_menunggu' => $menunggu,
        ];
    }

    public function daftarMuridJilidLanjut(): array
    {
        return $this->fetchAllPrepared(
            "SELECT m.nama_murid, ot.nama_orang_tua, j.jilid, j.halaman, j.tanggal
             FROM JURNAL_PEMBELAJARAN j
             INNER JOIN MURID m ON j.id_murid = m.id_murid
             INNER JOIN ORANG_TUA ot ON m.id_orang_tua = ot.id_orang_tua
             WHERE NOT EXISTS (
                 SELECT 1 FROM JURNAL_PEMBELAJARAN j2
                 WHERE j2.id_murid = j.id_murid
                   AND (j2.tanggal > j.tanggal OR (j2.tanggal = j.tanggal AND j2.id_jurnal > j.id_jurnal))
             )
               AND j.jilid IN ('Jilid 4', 'Jilid 5', 'Jilid 6', 'Jilid 7', 'Mengaji')
             ORDER BY j.tanggal DESC, j.id_jurnal DESC"
        );
    }

    public function buatPendaftaran(string $namaMurid, string $tglLahir, string $alamat, string $namaOrtu, string $noTelp): int
    {
        $namaMurid = trim($namaMurid);
        $alamat    = trim($alamat);
        $namaOrtu  = trim($namaOrtu);
        $noTelp    = trim($noTelp);
        $tglLahir  = ViewHelper::validasiTanggalYmd($tglLahir, 'Tanggal lahir');

        if ($namaMurid === '' || $alamat === '' || $namaOrtu === '' || $noTelp === '') {
            throw new ValidationException('Semua kolom pendaftaran wajib diisi!');
        }

        $this->executePrepared(
            "INSERT INTO PENDAFTARAN_ONLINE
                (tanggal_daftar, nama_calon_murid, tanggal_lahir, alamat_murid, nama_orang_tua, no_telepon, status_verifikasi, id_murid)
             VALUES (CURDATE(), ?, ?, ?, ?, ?, 'Menunggu', NULL)",
            'sssss',
            [$namaMurid, $tglLahir, $alamat, $namaOrtu, $noTelp]
        );
        return (int)$this->db->insert_id;
    }

    public function pendaftarMenunggu(): array
    {
        return $this->fetchAllPrepared(
            "SELECT id_daftar, tanggal_daftar, nama_calon_murid, tanggal_lahir, alamat_murid, nama_orang_tua, no_telepon
             FROM PENDAFTARAN_ONLINE WHERE status_verifikasi = 'Menunggu'
             ORDER BY tanggal_daftar DESC, id_daftar DESC"
        );
    }

    public function prosesVerifikasi(int $idDaftar, string $aksi): string
    {
        if ($idDaftar <= 0 || ($aksi !== 'Diterima' && $aksi !== 'Ditolak')) {
            throw new ValidationException('Data atau aksi verifikasi tidak valid.');
        }

        return $this->jalankanTransaksi(function () use ($idDaftar, $aksi): string {
            $pendaftar = $this->fetchOnePrepared(
                "SELECT id_daftar, nama_calon_murid, tanggal_lahir, alamat_murid, nama_orang_tua, no_telepon
                 FROM PENDAFTARAN_ONLINE WHERE id_daftar = ? AND status_verifikasi = 'Menunggu' LIMIT 1 FOR UPDATE",
                'i',
                [$idDaftar]
            );
            if ($pendaftar === null) {
                throw new ValidationException('Data pendaftaran tidak ditemukan atau sudah diproses.');
            }

            if ($aksi === 'Ditolak') {
                $this->executePrepared("UPDATE PENDAFTARAN_ONLINE SET status_verifikasi = 'Ditolak' WHERE id_daftar = ?", 'i', [$idDaftar]);
                return "Pendaftaran atas nama {$pendaftar['nama_calon_murid']} telah DITOLAK.";
            }

            $noTelp = trim((string)$pendaftar['no_telepon']);
            $ortuAda = $this->fetchOnePrepared('SELECT id_orang_tua FROM ORANG_TUA WHERE no_telepon = ? LIMIT 1', 's', [$noTelp]);
            if ($ortuAda !== null) {
                $idOrtu = (int)$ortuAda['id_orang_tua'];
                $ketOrtu = ' dan digabungkan ke data orang tua yang sudah ada';
            } else {
                $this->executePrepared(
                    'INSERT INTO ORANG_TUA (id_user, nama_orang_tua, no_telepon) VALUES (NULL, ?, ?)',
                    'ss',
                    [trim((string)$pendaftar['nama_orang_tua']), $noTelp]
                );
                $idOrtu = (int)$this->db->insert_id;
                $ketOrtu = '';
            }

            $this->executePrepared(
                'INSERT INTO MURID (id_orang_tua, nama_murid, tanggal_lahir, alamat_murid) VALUES (?, ?, ?, ?)',
                'isss',
                [$idOrtu, trim((string)$pendaftar['nama_calon_murid']), (string)$pendaftar['tanggal_lahir'], trim((string)$pendaftar['alamat_murid'])]
            );
            $idMurid = (int)$this->db->insert_id;

            $this->executePrepared(
                "UPDATE PENDAFTARAN_ONLINE SET status_verifikasi = 'Diterima', id_murid = ? WHERE id_daftar = ?",
                'ii',
                [$idMurid, $idDaftar]
            );
            return "Pendaftar atas nama {$pendaftar['nama_calon_murid']} berhasil DITERIMA{$ketOrtu}.";
        });
    }

    public function semuaOrangTua(): array
    {
        return $this->fetchAllPrepared('SELECT id_orang_tua, nama_orang_tua, no_telepon FROM ORANG_TUA ORDER BY nama_orang_tua ASC');
    }

    public function daftarMuridOpsi(): array
    {
        return $this->fetchAllPrepared('SELECT id_murid, nama_murid FROM MURID ORDER BY nama_murid ASC');
    }

    public function cariMurid(string $kataKunci = ''): array
    {
        $kataKunci = trim($kataKunci);
        $sql = 'SELECT m.id_murid, m.id_orang_tua, m.nama_murid, m.tanggal_lahir, m.alamat_murid,
                       ot.nama_orang_tua, ot.no_telepon, u.username
                FROM MURID m
                INNER JOIN ORANG_TUA ot ON m.id_orang_tua = ot.id_orang_tua
                LEFT JOIN USERS u ON ot.id_user = u.id_user';

        if ($kataKunci !== '') {
            $pola = '%' . $kataKunci . '%';
            return $this->fetchAllPrepared(
                $sql . ' WHERE m.nama_murid LIKE ? OR ot.nama_orang_tua LIKE ? ORDER BY ot.nama_orang_tua ASC, m.nama_murid ASC',
                'ss',
                [$pola, $pola]
            );
        }
        return $this->fetchAllPrepared($sql . ' ORDER BY ot.nama_orang_tua ASC, m.nama_murid ASC');
    }

    public function tambahMurid(array $data): void
    {
        $namaMurid  = trim((string)($data['nama_murid'] ?? ''));
        $tglLahir   = ViewHelper::validasiTanggalYmd((string)($data['tanggal_lahir'] ?? ''), 'Tanggal lahir');
        $alamat     = trim((string)($data['alamat_murid'] ?? ''));
        $idOrtuLama = (int)($data['id_ortu_lama'] ?? 0);

        if ($namaMurid === '' || $alamat === '') {
            throw new ValidationException('Nama murid dan alamat wajib diisi.');
        }

        if ($idOrtuLama > 0) {
            if ($this->fetchOnePrepared('SELECT id_orang_tua FROM ORANG_TUA WHERE id_orang_tua = ? LIMIT 1', 'i', [$idOrtuLama]) === null) {
                throw new ValidationException('Data orang tua tidak ditemukan.');
            }
            $this->executePrepared(
                'INSERT INTO MURID (id_orang_tua, nama_murid, tanggal_lahir, alamat_murid) VALUES (?, ?, ?, ?)',
                'isss',
                [$idOrtuLama, $namaMurid, $tglLahir, $alamat]
            );
            return;
        }

        $namaOrtu = trim((string)($data['nama_orang_tua'] ?? ''));
        $noTelp   = trim((string)($data['no_telepon'] ?? ''));
        $username = trim((string)($data['username_ortu'] ?? ''));
        $password = (string)($data['password_ortu'] ?? '');

        if ($namaOrtu === '' || $noTelp === '') {
            throw new ValidationException('Nama dan nomor telepon orang tua baru wajib diisi.');
        }
        if (($username !== '' || $password !== '') && ($username === '' || strlen($password) < 6)) {
            throw new ValidationException('Jika membuat akun ortu, username wajib diisi dan password minimal 6 karakter.');
        }

        $this->jalankanTransaksi(function () use ($namaMurid, $tglLahir, $alamat, $namaOrtu, $noTelp, $username, $password): void {
            if ($this->fetchOnePrepared('SELECT id_orang_tua FROM ORANG_TUA WHERE no_telepon = ? LIMIT 1', 's', [$noTelp]) !== null) {
                throw new ValidationException("Nomor telepon '$noTelp' sudah terdaftar. Pilih dari Orang Tua Lama.");
            }

            $idUser = null;
            if ($username !== '') {
                if ($this->fetchOnePrepared('SELECT id_user FROM USERS WHERE username = ? LIMIT 1', 's', [$username]) !== null) {
                    throw new ValidationException("Username '$username' sudah digunakan.");
                }
                $hash = password_hash($password, PASSWORD_BCRYPT);
                $this->executePrepared("INSERT INTO USERS (username, password, role) VALUES (?, ?, 'orang_tua')", 'ss', [$username, $hash]);
                $idUser = (int)$this->db->insert_id;
            }

            $this->executePrepared('INSERT INTO ORANG_TUA (id_user, nama_orang_tua, no_telepon) VALUES (?, ?, ?)', 'iss', [$idUser, $namaOrtu, $noTelp]);
            $idOrtu = (int)$this->db->insert_id;

            $this->executePrepared(
                'INSERT INTO MURID (id_orang_tua, nama_murid, tanggal_lahir, alamat_murid) VALUES (?, ?, ?, ?)',
                'isss',
                [$idOrtu, $namaMurid, $tglLahir, $alamat]
            );
        });
    }

    public function hapusMurid(int $idMurid): void
    {
        if ($idMurid <= 0) {
            throw new ValidationException('ID murid tidak valid.');
        }
        $this->jalankanTransaksi(function () use ($idMurid): void {
            if ($this->fetchOnePrepared('SELECT id_murid FROM MURID WHERE id_murid = ? LIMIT 1', 'i', [$idMurid]) === null) {
                throw new ValidationException('Data murid tidak ditemukan.');
            }
            $this->executePrepared('DELETE FROM JURNAL_PEMBELAJARAN WHERE id_murid = ?', 'i', [$idMurid]);
            $this->executePrepared('DELETE FROM KEHADIRAN WHERE id_murid = ?', 'i', [$idMurid]);
            $this->executePrepared('DELETE FROM PEMBAYARAN WHERE id_murid = ?', 'i', [$idMurid]);
            $this->executePrepared('UPDATE PENDAFTARAN_ONLINE SET id_murid = NULL WHERE id_murid = ?', 'i', [$idMurid]);
            $this->executePrepared('DELETE FROM MURID WHERE id_murid = ?', 'i', [$idMurid]);
        });
    }

    public function ambilProfilOrtu(int $idUser): ?array
    {
        if ($idUser <= 0) {
            return null;
        }
        return $this->fetchOnePrepared('SELECT id_orang_tua, nama_orang_tua, no_telepon FROM ORANG_TUA WHERE id_user = ? LIMIT 1', 'i', [$idUser]);
    }

    public function daftarAnakOrtu(int $idOrangTua): array
    {
        return $this->fetchAllPrepared(
            'SELECT id_murid, nama_murid, tanggal_lahir, alamat_murid FROM MURID WHERE id_orang_tua = ? ORDER BY id_murid ASC',
            'i',
            [$idOrangTua]
        );
    }

    public function riwayatAnakOrtu(int $idMurid): array
    {
        $jurnal = $this->fetchAllPrepared(
            'SELECT tanggal, jilid, halaman, catatan_pengajar FROM JURNAL_PEMBELAJARAN WHERE id_murid = ? ORDER BY tanggal DESC, id_jurnal DESC',
            'i',
            [$idMurid]
        );
        $absen = $this->fetchAllPrepared(
            'SELECT tanggal_pertemuan, status_kehadiran FROM KEHADIRAN WHERE id_murid = ? ORDER BY tanggal_pertemuan DESC',
            'i',
            [$idMurid]
        );
        $bayar = $this->fetchAllPrepared(
            'SELECT no_kuitansi, tanggal, jenis_pembayaran, jumlah, status_pembayaran FROM PEMBAYARAN WHERE id_murid = ? ORDER BY tanggal DESC, id_pembayaran DESC',
            'i',
            [$idMurid]
        );

        $hadir = 0;
        $tidakHadir = 0;
        foreach ($absen as $a) {
            $a['status_kehadiran'] === 'Hadir' ? $hadir++ : $tidakHadir++;
        }

        return [
            'jurnal'            => $jurnal,
            'absen'             => $absen,
            'total_hadir'       => $hadir,
            'total_tidak_hadir' => $tidakHadir,
            'bayar'             => $bayar,
        ];
    }
}
