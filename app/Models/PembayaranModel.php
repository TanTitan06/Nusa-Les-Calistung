<?php

class PembayaranModel extends BaseModel
{
    public const JENIS_BAYAR = [
        'Bulanan'           => 'Iuran Bulanan',
        'Pendaftaran'       => 'Biaya Pendaftaran',
        'Perlengkapan Buku' => 'Perlengkapan Buku & Alat Tulis',
    ];
    public const STATUS_BAYAR = ['Lunas', 'Belum Lunas'];

    public function tambahPembayaran(int $idMurid, string $tanggal, string $jenis, float $jumlah, string $status): string
    {
        if ($idMurid <= 0 || !array_key_exists($jenis, self::JENIS_BAYAR) || $jumlah <= 0 || !in_array($status, self::STATUS_BAYAR, true)) {
            throw new ValidationException('Data pembayaran tidak valid (nominal harus > Rp 0).');
        }
        $tgl = ViewHelper::validasiTanggalYmd($tanggal, 'Tanggal pembayaran');

        return $this->jalankanTransaksi(function () use ($idMurid, $tgl, $jenis, $jumlah, $status): string {
            if ($this->fetchOnePrepared('SELECT id_murid FROM MURID WHERE id_murid = ? LIMIT 1', 'i', [$idMurid]) === null) {
                throw new ValidationException('Murid tidak ditemukan.');
            }
            $prefix = 'KWT-' . date('Ymd') . '-';
            $noKuitansi = $prefix . strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
            for ($i = 0; $i < 10; $i++) {
                $kandidat = $prefix . random_int(100, 999);
                if ($this->fetchOnePrepared('SELECT id_pembayaran FROM PEMBAYARAN WHERE no_kuitansi = ? LIMIT 1', 's', [$kandidat]) === null) {
                    $noKuitansi = $kandidat;
                    break;
                }
            }
            $this->executePrepared(
                'INSERT INTO PEMBAYARAN (id_murid, no_kuitansi, tanggal, jenis_pembayaran, jumlah, status_pembayaran) VALUES (?, ?, ?, ?, ?, ?)',
                'isssds',
                [$idMurid, $noKuitansi, $tgl, $jenis, $jumlah, $status]
            );
            return $noKuitansi;
        });
    }

    public function daftarPembayaran(): array
    {
        return $this->fetchAllPrepared(
            'SELECT p.id_pembayaran, p.no_kuitansi, p.tanggal, p.jenis_pembayaran, p.jumlah, p.status_pembayaran, m.nama_murid
             FROM PEMBAYARAN p INNER JOIN MURID m ON p.id_murid = m.id_murid
             ORDER BY p.tanggal DESC, p.id_pembayaran DESC'
        );
    }
}
