<?php

class OrtuController extends BaseController
{
    public function index(): void
    {
        Auth::wajibLogin('orang_tua');

        $ortu = null;
        $daftarAnak = [];
        $anakAktif = null;
        $riwayat = ['jurnal' => [], 'absen' => [], 'total_hadir' => 0, 'total_tidak_hadir' => 0, 'bayar' => []];
        $pesanError = '';

        try {
            $this->denganDatabase(function (mysqli $db) use (&$ortu, &$daftarAnak, &$anakAktif, &$riwayat): void {
                $model = new MuridModel($db);
                $ortu = $model->ambilProfilOrtu(Auth::getIdUser());
                if ($ortu !== null) {
                    $daftarAnak = $model->daftarAnakOrtu((int)$ortu['id_orang_tua']);
                    if (count($daftarAnak) > 0) {
                        $idPilih   = (int)($_GET['id_murid'] ?? 0);
                        $anakAktif = $daftarAnak[0];
                        foreach ($daftarAnak as $anak) {
                            if ((int)$anak['id_murid'] === $idPilih) {
                                $anakAktif = $anak;
                                break;
                            }
                        }
                        $riwayat = $model->riwayatAnakOrtu((int)$anakAktif['id_murid']);
                    }
                }
            });
        } catch (ValidationException | DatabaseException $e) {
            $pesanError = $e->getMessage();
        }

        $this->render('ortu/index', compact('ortu', 'daftarAnak', 'anakAktif', 'riwayat', 'pesanError'));
    }
}
