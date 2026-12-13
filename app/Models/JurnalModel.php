<?php

class JurnalModel extends BaseModel
{
    public const DAFTAR_JILID = ['Jilid 1', 'Jilid 2', 'Jilid 3', 'Jilid 4', 'Jilid 5', 'Jilid 6', 'Jilid 7', 'Mengaji'];

    public function tambahJurnal(int $idMurid, string $tanggal, string $jilid, int $halaman, string $catatan = ''): int
    {
        if ($idMurid <= 0) {
            throw new ValidationException('Silakan pilih murid terlebih dahulu.');
        }
        $tgl = ViewHelper::validasiTanggalYmd($tanggal, 'Tanggal jurnal');
        if (!in_array($jilid, self::DAFTAR_JILID, true) || $halaman <= 0) {
            throw new ValidationException('Pilihan jilid atau nomor halaman tidak valid.');
        }

        $this->executePrepared(
            'INSERT INTO JURNAL_PEMBELAJARAN (id_murid, tanggal, jilid, halaman, catatan_pengajar) VALUES (?, ?, ?, ?, ?)',
            'issis',
            [$idMurid, $tgl, $jilid, $halaman, trim($catatan)]
        );
        return (int)$this->db->insert_id;
    }

    public function daftarJurnal(int $filterIdMurid = 0): array
    {
        $sql = 'SELECT j.id_jurnal, j.id_murid, j.tanggal, j.jilid, j.halaman, j.catatan_pengajar, m.nama_murid
                FROM JURNAL_PEMBELAJARAN j INNER JOIN MURID m ON j.id_murid = m.id_murid';
        if ($filterIdMurid > 0) {
            return $this->fetchAllPrepared($sql . ' WHERE j.id_murid = ? ORDER BY j.tanggal DESC, j.id_jurnal DESC', 'i', [$filterIdMurid]);
        }
        return $this->fetchAllPrepared($sql . ' ORDER BY j.tanggal DESC, j.id_jurnal DESC');
    }

    public function hapusJurnal(int $idJurnal): void
    {
        if ($idJurnal <= 0) {
            throw new ValidationException('ID jurnal tidak valid.');
        }
        $this->executePrepared('DELETE FROM JURNAL_PEMBELAJARAN WHERE id_jurnal = ?', 'i', [$idJurnal]);
    }
}
