<?php

/**
 * Mengelola koneksi basis data MySQL menggunakan MySQLi Object (OOP).
 * Menerapkan mode exception strict, pengaturan charset utf8mb4, dan penutupan koneksi aman.
 */
class Database
{
    public const DEFAULT_HOST = '127.0.0.1';
    public const DEFAULT_USER = 'nusa_app';
    public const DEFAULT_PASSWORD = 'NusaCalistung#2026';
    public const DEFAULT_DATABASE = 'NusaLesCalistung_db';
    public const DEFAULT_CHARSET = 'utf8mb4';

    private string $host;
    private string $user;
    private string $password;
    private string $database;
    private ?mysqli $connection = null;

    public function __construct(
        ?string $host = null,
        ?string $user = null,
        ?string $password = null,
        ?string $database = null
    ) {
        $this->host = $host ?? (getenv('DB_HOST') ?: self::DEFAULT_HOST);
        $this->user = $user ?? (getenv('DB_USER') ?: self::DEFAULT_USER);
        $this->password = $password ?? (getenv('DB_PASS') !== false ? (string)getenv('DB_PASS') : self::DEFAULT_PASSWORD);
        $this->database = $database ?? (getenv('DB_NAME') ?: self::DEFAULT_DATABASE);
    }

    /**
     * Membuka atau mengembalikan koneksi mysqli yang aktif.
     *
     * @throws DatabaseException Jika koneksi atau pengaturan charset gagal.
     */
    public function getConnection(): mysqli
    {
        if ($this->connection instanceof mysqli) {
            return $this->connection;
        }

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        try {
            $mysqli = new mysqli(
                $this->host,
                $this->user,
                $this->password,
                $this->database
            );
            $mysqli->set_charset(self::DEFAULT_CHARSET);
            $this->connection = $mysqli;
            return $this->connection;
        } catch (mysqli_sql_exception $e) {
            error_log('[Database] Koneksi gagal: ' . $e->getMessage() . ' (Code: ' . $e->getCode() . ')');
            throw new DatabaseException('Koneksi ke basis data gagal. Silakan coba beberapa saat lagi.', (int)$e->getCode(), $e);
        }
    }

    /**
     * Menutup koneksi database secara aman apabila masih terbuka.
     */
    public function close(): void
    {
        if ($this->connection instanceof mysqli) {
            try {
                $this->connection->close();
            } catch (Throwable $e) {
                error_log('[Database] Gagal menutup koneksi: ' . $e->getMessage());
            } finally {
                $this->connection = null;
            }
        }
    }

    public function __destruct()
    {
        $this->close();
    }
}
