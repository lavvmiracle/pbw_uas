<?php
/**
 * Class Flash
 * Menyimpan dan mengambil pesan notifikasi sementara (flash message) di session.
 */
class Flash
{
    private const SESSION_KEY = 'flash_message';

    public static function set(string $type, string $message): void
    {
        $_SESSION[self::SESSION_KEY] = [
            'type'    => $type,
            'message' => $message,
        ];
    }

    public static function get(): ?array
    {
        if (!isset($_SESSION[self::SESSION_KEY])) {
            return null;
        }

        $flash = $_SESSION[self::SESSION_KEY];
        unset($_SESSION[self::SESSION_KEY]);
        return $flash;
    }
}
