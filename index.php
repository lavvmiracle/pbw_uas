<?php
/**
 * Front Controller & Router Sederhana — Toko Tani Subur
 */

declare(strict_types=1);

ini_set('display_errors', '0');
error_reporting(E_ALL);

set_exception_handler(function (Throwable $e): void {
    error_log('Unhandled exception: ' . $e->getMessage());
    http_response_code(500);
    echo '<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>Terjadi Kesalahan — Toko Tani Subur</title>';
    echo '<style>body{font-family:system-ui,sans-serif;background:#F3F5EA;color:#1F2D21;display:flex;align-items:center;justify-content:center;min-height:100vh;margin:0;padding:1rem;}';
    echo '.box{background:#fff;border:1px solid #d5decb;border-radius:10px;padding:2rem;max-width:480px;text-align:center;}';
    echo 'h1{color:#285B37;margin-top:0;}a{color:#285B37;font-weight:600;}</style></head><body>';
    echo '<div class="box"><h1>Terjadi Kendala Sistem</h1><p>Maaf, sistem sedang mengalami gangguan. Silakan coba beberapa saat lagi.</p>';
    echo '<p><a href="index.php">Kembali ke Beranda</a></p></div></body></html>';
    exit;
});

$configPath = __DIR__ . '/config.php';
if (!file_exists($configPath)) {
    throw new RuntimeException('File konfigurasi config.php belum tersedia.');
}

$config = require $configPath;
date_default_timezone_set($config['app']['timezone'] ?? 'Asia/Jakarta');

if (session_status() === PHP_SESSION_NONE) {
    $isHttps = !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off';
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

require_once __DIR__ . '/classes/Database.php';
require_once __DIR__ . '/classes/Csrf.php';
require_once __DIR__ . '/classes/Flash.php';
require_once __DIR__ . '/classes/Auth.php';
require_once __DIR__ . '/classes/Barang.php';
require_once __DIR__ . '/classes/BarangModel.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/controllers/AdminController.php';

$database = new Database($config['db']);
$pdo = $database->getConnection();

$auth = new Auth($pdo);
$barangModel = new BarangModel($pdo);

$homeController = new HomeController($barangModel, $auth);
$adminController = new AdminController($barangModel, $auth);

$page = $_GET['page'] ?? 'home';

switch ($page) {
    case 'home':
        $homeController->index();
        break;
    case 'tentang':
        $homeController->tentang();
        break;
    case 'admin-login':
        $adminController->login();
        break;
    case 'admin-logout':
        $adminController->logout();
        break;
    case 'admin-dashboard':
        $adminController->dashboard();
        break;
    case 'admin-barang':
        $adminController->listBarang();
        break;
    case 'admin-barang-tambah':
        $adminController->createBarang();
        break;
    case 'admin-barang-ubah':
        $adminController->editBarang();
        break;
    case 'admin-barang-hapus':
        $adminController->deleteBarang();
        break;
    default:
        http_response_code(404);
        $homeController->index();
        break;
}
