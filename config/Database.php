<?php
// Konfigurasi Koneksi Database MySQL (Laragon) — Siap diaktifkan pada tahap backend
class Database
{
    private string $host = 'localhost';
    private string $dbName = 'db_elearning';
    private string $username = 'root';
    private string $password = '';
    private ?PDO $conn = null;

    public function getConnection(): ?PDO
    {
        // TODO (Tahap Backend): Aktifkan koneksi PDO ke MySQL
        return $this->conn;
    }
}
