<?php

class AuthController extends BaseController
{
    public function beranda(): void
    {
        $this->render('publik/index');
    }

    public function daftar(): void
    {
        $pesanSukses = '';
        $pesanError  = '';
        $input = [
            'nama_calon_murid' => '',
            'tanggal_lahir'    => '',
            'alamat_murid'     => '',
            'nama_orang_tua'   => '',
            'no_telepon'       => '',
        ];

        if (isset($_POST['daftar'])) {
            foreach ($input as $k => $_) {
                $input[$k] = (string)($_POST[$k] ?? '');
            }

            try {
                $this->denganDatabase(function (mysqli $db) use (&$input, &$pesanSukses): void {
                    $model = new MuridModel($db);
                    $model->buatPendaftaran(
                        $input['nama_calon_murid'],
                        $input['tanggal_lahir'],
                        $input['alamat_murid'],
                        $input['nama_orang_tua'],
                        $input['no_telepon']
                    );
                    $pesanSukses = 'Pendaftaran berhasil dikirim! Data Anda sedang menunggu verifikasi dari pengajar.';
                    $input = array_fill_keys(array_keys($input), '');
                });
            } catch (ValidationException | DatabaseException $e) {
                $pesanError = $e->getMessage();
            }
        }

        $this->render('publik/daftar', compact('pesanSukses', 'pesanError', 'input'));
    }

    public function login(): void
    {
        Auth::redirectJikaSudahLogin();

        $pesanError    = '';
        $usernameInput = '';
        $redirectUrl   = null;

        if (isset($_POST['login'])) {
            $usernameInput = (string)($_POST['username'] ?? '');
            $passwordInput = (string)($_POST['password'] ?? '');

            try {
                $this->denganDatabase(function (mysqli $db) use ($usernameInput, $passwordInput, &$redirectUrl): void {
                    $authModel = new AuthModel($db);
                    $user = $authModel->login($usernameInput, $passwordInput);
                    Auth::simpanSesi((int)$user['id_user'], (string)$user['username'], (string)$user['role']);
                    $redirectUrl = ($user['role'] === 'admin') ? 'admin/index.php' : 'ortu/index.php';
                });
            } catch (ValidationException | DatabaseException $e) {
                $pesanError = $e->getMessage();
            }

            if ($redirectUrl !== null) {
                header('Location: ' . $redirectUrl);
                exit;
            }
        }

        $this->render('publik/login', compact('pesanError', 'usernameInput'));
    }

    public function logout(): void
    {
        Auth::logout('login.php?pesan=logout');
    }
}
