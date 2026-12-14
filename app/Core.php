<?php

class ValidationException extends Exception
{
}

class DatabaseException extends Exception
{
}

class ViewHelper
{
    public static function e(mixed $nilai): string
    {
        return htmlspecialchars((string)($nilai ?? ''), ENT_QUOTES, 'UTF-8');
    }

    public static function formatRupiah(float|int|string $nominal): string
    {
        return 'Rp ' . number_format((float)$nominal, 0, ',', '.');
    }

    public static function validasiTanggalYmd(string $tanggal, string $label = 'Tanggal'): string
    {
        $tanggal = trim($tanggal);
        $dt = DateTimeImmutable::createFromFormat('Y-m-d', $tanggal);
        if ($dt === false || $dt->format('Y-m-d') !== $tanggal) {
            throw new ValidationException("$label tidak valid. Gunakan format YYYY-MM-DD.");
        }
        return $tanggal;
    }

    public static function validasiPassword(string $password): void
    {
        if (
            strlen($password) < 8
            || !preg_match('/[a-z]/', $password)
            || !preg_match('/[A-Z]/', $password)
            || !preg_match('/[^a-zA-Z0-9]/', $password)
        ) {
            throw new ValidationException('Password minimal 8 karakter serta harus mengandung huruf kecil, huruf besar, dan simbol unik.');
        }
    }

    public static function logError(Throwable $e): void
    {
        error_log(sprintf(
            '[NusaLesCalistung] %s: %s in %s:%d',
            get_class($e),
            $e->getMessage(),
            $e->getFile(),
            $e->getLine()
        ));
    }
}

class Auth
{
    public static function mulaiSesi(): void
    {
        if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_NONE && !headers_sent()) {
            session_start();
        }
    }

    public static function wajibLogin(string $roleWajib, string $redirectPath = '../login.php?pesan=belum_login'): void
    {
        self::mulaiSesi();
        if (!isset($_SESSION['id_user']) || ($_SESSION['role'] ?? '') !== $roleWajib) {
            header('Location: ' . $redirectPath);
            exit;
        }
    }

    public static function redirectJikaSudahLogin(): void
    {
        self::mulaiSesi();
        if (isset($_SESSION['role'])) {
            $tujuan = ($_SESSION['role'] === 'admin') ? 'admin/index.php' : 'ortu/index.php';
            header('Location: ' . $tujuan);
            exit;
        }
    }

    public static function simpanSesi(int $idUser, string $username, string $role): void
    {
        self::mulaiSesi();
        if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_ACTIVE) {
            session_regenerate_id(true);
        }
        $_SESSION['id_user'] = $idUser;
        $_SESSION['username'] = $username;
        $_SESSION['role'] = $role;
    }

    public static function logout(string $redirectPath = 'login.php?pesan=logout'): void
    {
        self::mulaiSesi();
        $_SESSION = [];
        if (PHP_SAPI !== 'cli' && session_status() === PHP_SESSION_ACTIVE) {
            session_unset();
            session_destroy();
        }
        header('Location: ' . $redirectPath);
        exit;
    }

    public static function getIdUser(): int
    {
        return (int)($_SESSION['id_user'] ?? 0);
    }

    public static function getUsername(): string
    {
        return (string)($_SESSION['username'] ?? '');
    }
}
