<?php
/**
 * Contoh file konfigurasi aplikasi Toko Tani Subur.
 * Salin file ini menjadi config.php dan sesuaikan nilai kredensial lokal Anda.
 * Jangan pernah meng-commit config.php ke repository Git.
 */

return [
    'db' => [
        'host'    => '127.0.0.1',
        'port'    => '3306',
        'dbname'  => 'toko_tani_subur',
        'charset' => 'utf8mb4',
        'user'    => 'USERNAME_DB_ANDA',
        'pass'    => 'PASSWORD_DB_ANDA',
    ],
    'app' => [
        'name'     => 'Toko Tani Subur',
        'timezone' => 'Asia/Jakarta',
        'debug'    => false,
    ],
];
