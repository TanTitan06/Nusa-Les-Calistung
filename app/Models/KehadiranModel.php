<?php

class KehadiranModel extends BaseModel
{
    public const STATUS_ABSEN = ['Hadir', 'Tidak Hadir'];

    public function daftarKehadiranTanggal(string $tanggal): array
    {
        $tgl = ViewHelper::validasiTanggalYmd($tanggal, 'Tanggal pertemuan');
        return $this->fetchAllPrepared(
            'SELECT m.id_murid, m.nama_murid, k.status_kehadiran
             FROM MURID m LEFT JOIN KEHADIRAN k ON m.id_murid = k.id_murid AND k.tanggal_pertemuan = ?
             ORDER BY m.nama_murid ASC',
            's',
            [$tgl]
        );
    }

    public function simpanAbsensi(string $tanggal, array $statusPerMurid): void
    {
        $tgl = ViewHelper::validasiTanggalYmd($tanggal, 'Tanggal pertemuan');
        $items = [];
        foreach ($statusPerMurid as $idMurid => $status) {
            $idM = (int)$idMurid;
            if ($idM <= 0 || !in_array($status, self::STATUS_ABSEN, true)) {
                throw new ValidationException('Data absensi tidak valid.');
            }
            $items[] = [$idM, (string)$status];
        }

        $this->jalankanTransaksi(function () use ($tgl, $items): void {
            $this->executePrepared('DELETE FROM KEHADIRAN WHERE tanggal_pertemuan = ?', 's', [$tgl]);
            if (count($items) === 0) {
                return;
            }
            $stmt = $this->db->prepare('INSERT INTO KEHADIRAN (id_murid, tanggal_pertemuan, status_kehadiran) VALUES (?, ?, ?)');
            try {
                foreach ($items as [$idM, $st]) {
                    $stmt->bind_param('iss', $idM, $tgl, $st);
                    $stmt->execute();
                }
            } finally {
                $stmt->close();
            }
        });
    }
}
