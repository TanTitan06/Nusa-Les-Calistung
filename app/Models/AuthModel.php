<?php

class AuthModel extends BaseModel
{
    public function login(string $username, string $password): array
    {
        $username = trim($username);
        if ($username === '' || $password === '') {
            throw new ValidationException('Username dan password wajib diisi!');
        }

        $data = $this->fetchOnePrepared(
            'SELECT id_user, username, password, role FROM USERS WHERE username = ? LIMIT 1',
            's',
            [$username]
        );
        if ($data === null) {
            throw new ValidationException('Username tidak ditemukan!');
        }
        if (!password_verify($password, (string)$data['password'])) {
            throw new ValidationException('Password salah!');
        }

        return $data;
    }

    public function semuaAkun(): array
    {
        return $this->fetchAllPrepared(
            'SELECT u.id_user, u.username, u.role, ot.nama_orang_tua, ot.no_telepon
             FROM USERS u LEFT JOIN ORANG_TUA ot ON u.id_user = ot.id_user
             ORDER BY u.role ASC, u.id_user ASC'
        );
    }

    public function daftarOrangTuaTanpaAkun(): array
    {
        return $this->fetchAllPrepared(
            'SELECT id_orang_tua, nama_orang_tua, no_telepon FROM ORANG_TUA WHERE id_user IS NULL ORDER BY nama_orang_tua ASC'
        );
    }

    public function buatAkun(string $username, string $password, string $role, int $idOrangTua = 0): int
    {
        $username = trim($username);
        if ($username === '' || strlen($password) < 6) {
            throw new ValidationException('Username wajib diisi dan password minimal 6 karakter.');
        }
        if ($role !== 'admin' && $role !== 'orang_tua') {
            throw new ValidationException('Peran akun tidak valid.');
        }
        if ($role === 'orang_tua' && $idOrangTua <= 0) {
            throw new ValidationException('Pilih data Orang Tua yang akan dihubungkan dengan akun ini.');
        }

        return $this->jalankanTransaksi(function () use ($username, $password, $role, $idOrangTua): int {
            if ($this->fetchOnePrepared('SELECT id_user FROM USERS WHERE username = ? LIMIT 1', 's', [$username]) !== null) {
                throw new ValidationException("Username '$username' sudah digunakan.");
            }

            $hash = password_hash($password, PASSWORD_BCRYPT);
            $this->executePrepared('INSERT INTO USERS (username, password, role) VALUES (?, ?, ?)', 'sss', [$username, $hash, $role]);
            $newId = (int)$this->db->insert_id;

            if ($role === 'orang_tua') {
                $terkait = $this->executePrepared(
                    'UPDATE ORANG_TUA SET id_user = ? WHERE id_orang_tua = ? AND id_user IS NULL',
                    'ii',
                    [$newId, $idOrangTua]
                );
                if ($terkait !== 1) {
                    throw new ValidationException('Data orang tua tidak ditemukan atau sudah memiliki akun.');
                }
            }
            return $newId;
        });
    }
}
