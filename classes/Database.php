<?php
/**
 * Class Database
 * Mengelola koneksi PDO MySQL menggunakan konfigurasi eksternal.
 */
class Database
{
    private ?PDO $pdo = null;
    private array $config;

    public function __construct(array $dbConfig)
    {
        $this->config = $dbConfig;
    }

    /**
     * Mengembalikan instance PDO yang aktif.
     * Menangkap detail error internal agar tidak bocor ke pengguna.
     */
    public function getConnection(): PDO
    {
        if ($this->pdo !== null) {
            return $this->pdo;
        }

        $host = $this->config['host'] ?? '127.0.0.1';
        $port = $this->config['port'] ?? '3306';
        $dbname = $this->config['dbname'] ?? '';
        $charset = $this->config['charset'] ?? 'utf8mb4';
        $user = $this->config['user'] ?? '';
        $pass = $this->config['pass'] ?? '';

        $dsn = "mysql:host={$host};port={$port};dbname={$dbname};charset={$charset}";

        try {
            $this->pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            error_log('Database connection error: ' . $e->getMessage());
            throw new RuntimeException('Koneksi ke database gagal. Silakan coba beberapa saat lagi.');
        }

        return $this->pdo;
    }
}
