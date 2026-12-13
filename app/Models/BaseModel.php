<?php

/**
 * Kelas induk abstrak untuk seluruh Model.
 * Mengenkapsulasi mysqli, prepared statement, dan transaksi database.
 */
abstract class BaseModel
{
    protected mysqli $db;

    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    final protected function jalankanTransaksi(callable $operasi): mixed
    {
        $this->db->begin_transaction();
        try {
            $hasil = $operasi();
            $this->db->commit();
            return $hasil;
        } catch (ValidationException $e) {
            $this->db->rollback();
            throw $e;
        } catch (Throwable $e) {
            $this->db->rollback();
            ViewHelper::logError($e);
            throw new DatabaseException('Terjadi kesalahan saat memproses transaksi basis data.', (int)$e->getCode(), $e);
        }
    }

    final protected function fetchAllPrepared(string $sql, string $types = '', array $params = []): array
    {
        $stmt = null;
        $result = null;
        try {
            $stmt = $this->db->prepare($sql);
            if ($types !== '') {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            return $result->fetch_all(MYSQLI_ASSOC);
        } catch (mysqli_sql_exception $e) {
            ViewHelper::logError($e);
            throw new DatabaseException('Gagal mengambil data dari basis data.', (int)$e->getCode(), $e);
        } finally {
            if ($result instanceof mysqli_result) {
                $result->free();
            }
            if ($stmt instanceof mysqli_stmt) {
                $stmt->close();
            }
        }
    }

    final protected function fetchOnePrepared(string $sql, string $types = '', array $params = []): ?array
    {
        $stmt = null;
        $result = null;
        try {
            $stmt = $this->db->prepare($sql);
            if ($types !== '') {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            $result = $stmt->get_result();
            $row = $result->fetch_assoc();
            return is_array($row) ? $row : null;
        } catch (mysqli_sql_exception $e) {
            ViewHelper::logError($e);
            throw new DatabaseException('Gagal membaca data dari basis data.', (int)$e->getCode(), $e);
        } finally {
            if ($result instanceof mysqli_result) {
                $result->free();
            }
            if ($stmt instanceof mysqli_stmt) {
                $stmt->close();
            }
        }
    }

    final protected function executePrepared(string $sql, string $types = '', array $params = []): int
    {
        $stmt = null;
        try {
            $stmt = $this->db->prepare($sql);
            if ($types !== '') {
                $stmt->bind_param($types, ...$params);
            }
            $stmt->execute();
            return $stmt->affected_rows;
        } catch (mysqli_sql_exception $e) {
            ViewHelper::logError($e);
            throw new DatabaseException('Gagal menyimpan perubahan ke basis data.', (int)$e->getCode(), $e);
        } finally {
            if ($stmt instanceof mysqli_stmt) {
                $stmt->close();
            }
        }
    }
}
