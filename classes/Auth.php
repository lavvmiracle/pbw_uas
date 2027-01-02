<?php
/**
 * Class Auth
 * Mengelola autentikasi admin, session, dan proteksi route admin.
 */
class Auth
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Memverifikasi kredensial admin menggunakan prepared statement dan password_verify.
     */
    public function login(string $username, string $password): bool
    {
        $stmt = $this->pdo->prepare('SELECT id, username, password FROM admin WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => trim($username)]);
        $admin = $stmt->fetch();

        if (!$admin || !password_verify($password, $admin['password'])) {
            return false;
        }

        session_regenerate_id(true);
        $_SESSION['admin_id'] = (int) $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        Csrf::regenerate();

        return true;
    }

    public function logout(): void
    {
        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }

        session_destroy();
    }

    public function check(): bool
    {
        return !empty($_SESSION['admin_id']);
    }

    public function username(): ?string
    {
        return $_SESSION['admin_username'] ?? null;
    }

    public function requireLogin(): void
    {
        if (!$this->check()) {
            Flash::set('error', 'Silakan login terlebih dahulu untuk mengakses halaman admin.');
            header('Location: index.php?page=admin-login');
            exit;
        }
    }
}
