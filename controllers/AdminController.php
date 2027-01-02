<?php
/**
 * Class AdminController
 * Menangani autentikasi admin, dashboard ringkasan, dan CRUD barang.
 */
class AdminController
{
    private BarangModel $barangModel;
    private Auth $auth;

    public function __construct(BarangModel $barangModel, Auth $auth)
    {
        $this->barangModel = $barangModel;
        $this->auth = $auth;
    }

    public function login(): void
    {
        if ($this->auth->check()) {
            header('Location: index.php?page=admin-dashboard');
            exit;
        }

        $errors = [];
        $oldUsername = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
                $errors[] = 'Sesi formulir tidak valid atau kedaluwarsa. Silakan muat ulang halaman dan coba lagi.';
            } else {
                $oldUsername = trim((string) ($_POST['username'] ?? ''));
                $password = (string) ($_POST['password'] ?? '');

                if ($oldUsername === '' || $password === '') {
                    $errors[] = 'Username dan password wajib diisi.';
                } elseif ($this->auth->login($oldUsername, $password)) {
                    Flash::set('success', 'Selamat datang kembali, ' . $this->auth->username() . '.');
                    header('Location: index.php?page=admin-dashboard');
                    exit;
                } else {
                    $errors[] = 'Username atau password salah.';
                }
            }
        }

        $pageTitle = 'Login Admin — Toko Tani Subur';
        $activePage = 'admin-login';
        $auth = $this->auth;
        $flash = Flash::get();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/admin/login.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function logout(): void
    {
        $this->auth->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Permintaan logout tidak valid.');
            header('Location: index.php?page=admin-dashboard');
            exit;
        }

        $this->auth->logout();
        session_start();
        Flash::set('success', 'Anda telah berhasil logout.');
        header('Location: index.php?page=admin-login');
        exit;
    }

    public function dashboard(): void
    {
        $this->auth->requireLogin();

        $summary = $this->barangModel->getDashboardSummary();
        $pageTitle = 'Dashboard Admin — Toko Tani Subur';
        $activePage = 'admin-dashboard';
        $auth = $this->auth;
        $flash = Flash::get();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/admin/dashboard.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function listBarang(): void
    {
        $this->auth->requireLogin();

        $barangList = $this->barangModel->getAllBarang();
        $pageTitle = 'Kelola Barang — Toko Tani Subur';
        $activePage = 'admin-barang';
        $auth = $this->auth;
        $flash = Flash::get();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/admin/barang_list.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function createBarang(): void
    {
        $this->auth->requireLogin();

        $errors = [];
        $isEdit = false;
        $old = [
            'nama'                => '',
            'jenis'               => '',
            'harga'               => '',
            'stok'                => '',
            'batas_stok'          => '',
            'tanggal_kedaluwarsa' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->extractFormInput($_POST);

            if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
                $errors[] = 'Token keamanan (CSRF) tidak valid. Silakan coba kirim ulang.';
            } else {
                $errors = $this->barangModel->validateInput($old, true);

                if (empty($errors)) {
                    $barang = new Barang(
                        null,
                        $old['nama'],
                        $old['jenis'],
                        (float) $old['harga'],
                        (int) $old['stok'],
                        (int) $old['batas_stok'],
                        $old['tanggal_kedaluwarsa']
                    );
                    $this->barangModel->create($barang);
                    Flash::set('success', 'Barang "' . $barang->nama . '" berhasil ditambahkan.');
                    header('Location: index.php?page=admin-barang');
                    exit;
                }
            }
        }

        $pageTitle = 'Tambah Barang — Toko Tani Subur';
        $activePage = 'admin-barang';
        $auth = $this->auth;
        $flash = Flash::get();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/admin/barang_form.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function editBarang(): void
    {
        $this->auth->requireLogin();

        $id = (int) ($_GET['id'] ?? $_POST['id'] ?? 0);
        $existing = $this->barangModel->findById($id);

        if (!$existing) {
            Flash::set('error', 'Data barang yang ingin diubah tidak ditemukan.');
            header('Location: index.php?page=admin-barang');
            exit;
        }

        $errors = [];
        $isEdit = true;
        $old = [
            'id'                  => (string) $existing->id,
            'nama'                => $existing->nama,
            'jenis'               => $existing->jenis,
            'harga'               => (string) (int) $existing->harga == (string) $existing->harga
                ? (string) (int) $existing->harga
                : (string) $existing->harga,
            'stok'                => (string) $existing->stok,
            'batas_stok'          => (string) $existing->batasStok,
            'tanggal_kedaluwarsa' => $existing->tanggalKedaluwarsa,
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $old = $this->extractFormInput($_POST);
            $old['id'] = (string) $existing->id;

            if (!Csrf::verify($_POST['csrf_token'] ?? null)) {
                $errors[] = 'Token keamanan (CSRF) tidak valid. Silakan coba kirim ulang.';
            } else {
                $errors = $this->barangModel->validateInput($old, false);

                if (empty($errors)) {
                    $updated = new Barang(
                        $existing->id,
                        $old['nama'],
                        $old['jenis'],
                        (float) $old['harga'],
                        (int) $old['stok'],
                        (int) $old['batas_stok'],
                        $old['tanggal_kedaluwarsa']
                    );
                    $this->barangModel->update($updated);
                    Flash::set('success', 'Data barang "' . $updated->nama . '" berhasil diperbarui.');
                    header('Location: index.php?page=admin-barang');
                    exit;
                }
            }
        }

        $pageTitle = 'Ubah Barang — Toko Tani Subur';
        $activePage = 'admin-barang';
        $auth = $this->auth;
        $flash = Flash::get();

        require __DIR__ . '/../views/layouts/header.php';
        require __DIR__ . '/../views/admin/barang_form.php';
        require __DIR__ . '/../views/layouts/footer.php';
    }

    public function deleteBarang(): void
    {
        $this->auth->requireLogin();

        if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !Csrf::verify($_POST['csrf_token'] ?? null)) {
            Flash::set('error', 'Permintaan hapus tidak valid (token CSRF tidak sesuai).');
            header('Location: index.php?page=admin-barang');
            exit;
        }

        $id = (int) ($_POST['id'] ?? 0);
        $result = $this->barangModel->delete($id);
        Flash::set($result['ok'] ? 'success' : 'error', $result['message']);

        header('Location: index.php?page=admin-barang');
        exit;
    }

    private function extractFormInput(array $source): array
    {
        return [
            'nama'                => trim((string) ($source['nama'] ?? '')),
            'jenis'               => trim((string) ($source['jenis'] ?? '')),
            'harga'               => trim((string) ($source['harga'] ?? '')),
            'stok'                => trim((string) ($source['stok'] ?? '')),
            'batas_stok'          => trim((string) ($source['batas_stok'] ?? '')),
            'tanggal_kedaluwarsa' => trim((string) ($source['tanggal_kedaluwarsa'] ?? '')),
        ];
    }
}
