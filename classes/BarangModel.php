<?php
/**
 * Class BarangModel
 * Menangani seluruh query database untuk tabel barang, validasi aturan bisnis,
 * dan perhitungan ringkasan dashboard.
 */
class BarangModel
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    /**
     * Mengambil daftar barang layak jual untuk halaman publik (tanggal_kedaluwarsa >= hari ini).
     *
     * @return Barang[]
     */
    public function getPublicBarang(?string $jenis = null): array
    {
        $sql = 'SELECT id, nama, jenis, harga, stok, batas_stok, tanggal_kedaluwarsa
                FROM barang
                WHERE tanggal_kedaluwarsa >= CURDATE()';
        $params = [];

        if ($jenis !== null && $jenis !== '') {
            $sql .= ' AND jenis = :jenis';
            $params[':jenis'] = $jenis;
        }

        $sql .= ' ORDER BY nama ASC';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute($params);

        $items = [];
        foreach ($stmt->fetchAll() as $row) {
            $items[] = Barang::fromArray($row);
        }

        return $items;
    }

    /**
     * Mengambil daftar jenis unik dari barang yang belum kedaluwarsa untuk filter publik.
     *
     * @return string[]
     */
    public function getPublicJenis(): array
    {
        $stmt = $this->pdo->query(
            'SELECT DISTINCT jenis FROM barang WHERE tanggal_kedaluwarsa >= CURDATE() ORDER BY jenis ASC'
        );

        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }

    /**
     * Mengambil seluruh barang (termasuk yang kedaluwarsa) untuk halaman admin.
     *
     * @return Barang[]
     */
    public function getAllBarang(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, nama, jenis, harga, stok, batas_stok, tanggal_kedaluwarsa
             FROM barang
             ORDER BY id DESC'
        );

        $items = [];
        foreach ($stmt->fetchAll() as $row) {
            $items[] = Barang::fromArray($row);
        }

        return $items;
    }

    public function findById(int $id): ?Barang
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, nama, jenis, harga, stok, batas_stok, tanggal_kedaluwarsa
             FROM barang
             WHERE id = :id
             LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ? Barang::fromArray($row) : null;
    }

    /**
     * Validasi server-side untuk BR-01 dan BR-02.
     *
     * @return string[] Daftar pesan error validasi
     */
    public function validateInput(array $data, bool $isNew = true): array
    {
        $errors = [];

        $nama = trim((string) ($data['nama'] ?? ''));
        $jenis = trim((string) ($data['jenis'] ?? ''));
        $hargaRaw = trim((string) ($data['harga'] ?? ''));
        $stokRaw = trim((string) ($data['stok'] ?? ''));
        $batasStokRaw = trim((string) ($data['batas_stok'] ?? ''));
        $tanggal = trim((string) ($data['tanggal_kedaluwarsa'] ?? ''));

        if ($nama === '') {
            $errors[] = 'Nama barang wajib diisi.';
        } elseif (mb_strlen($nama) > 150) {
            $errors[] = 'Nama barang maksimal 150 karakter.';
        }

        if ($jenis === '') {
            $errors[] = 'Jenis barang wajib diisi.';
        } elseif (mb_strlen($jenis) > 100) {
            $errors[] = 'Jenis barang maksimal 100 karakter.';
        }

        // BR-02: harga >= 1000
        if ($hargaRaw === '' || !is_numeric($hargaRaw)) {
            $errors[] = 'Harga harus berupa angka yang valid.';
        } elseif ((float) $hargaRaw < 1000) {
            $errors[] = 'Harga minimal Rp 1.000.';
        }

        // BR-02: stok >= 0
        $stok = filter_var($stokRaw, FILTER_VALIDATE_INT);
        if ($stok === false) {
            $errors[] = 'Stok harus berupa bilangan bulat.';
        } elseif ($stok < 0) {
            $errors[] = 'Stok tidak boleh negatif.';
        }

        // BR-02: batas_stok >= 0
        $batasStok = filter_var($batasStokRaw, FILTER_VALIDATE_INT);
        if ($batasStok === false) {
            $errors[] = 'Batas stok harus berupa bilangan bulat.';
        } elseif ($batasStok < 0) {
            $errors[] = 'Batas stok tidak boleh negatif.';
        }

        // BR-01: tanggal kedaluwarsa wajib valid, dan untuk barang baru tidak boleh < hari ini
        if ($tanggal === '') {
            $errors[] = 'Tanggal kedaluwarsa wajib diisi.';
        } else {
            $parsedDate = DateTimeImmutable::createFromFormat('Y-m-d', $tanggal);
            if (!$parsedDate || $parsedDate->format('Y-m-d') !== $tanggal) {
                $errors[] = 'Format tanggal kedaluwarsa tidak valid (gunakan YYYY-MM-DD).';
            } elseif ($isNew && $tanggal < date('Y-m-d')) {
                $errors[] = 'Barang baru tidak boleh memiliki tanggal kedaluwarsa sebelum hari ini.';
            }
        }

        return $errors;
    }

    public function create(Barang $barang): int
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO barang (nama, jenis, harga, stok, batas_stok, tanggal_kedaluwarsa)
             VALUES (:nama, :jenis, :harga, :stok, :batas_stok, :tanggal_kedaluwarsa)'
        );
        $stmt->execute([
            ':nama'                => $barang->nama,
            ':jenis'               => $barang->jenis,
            ':harga'               => $barang->harga,
            ':stok'                => $barang->stok,
            ':batas_stok'          => $barang->batasStok,
            ':tanggal_kedaluwarsa' => $barang->tanggalKedaluwarsa,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function update(Barang $barang): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE barang
             SET nama = :nama,
                 jenis = :jenis,
                 harga = :harga,
                 stok = :stok,
                 batas_stok = :batas_stok,
                 tanggal_kedaluwarsa = :tanggal_kedaluwarsa
             WHERE id = :id'
        );

        return $stmt->execute([
            ':id'                  => $barang->id,
            ':nama'                => $barang->nama,
            ':jenis'               => $barang->jenis,
            ':harga'               => $barang->harga,
            ':stok'                => $barang->stok,
            ':batas_stok'          => $barang->batasStok,
            ':tanggal_kedaluwarsa' => $barang->tanggalKedaluwarsa,
        ]);
    }

    /**
     * Menghapus barang dengan memeriksa aturan bisnis BR-03 di server.
     *
     * @return array{ok: bool, message: string}
     */
    public function delete(int $id): array
    {
        $barang = $this->findById($id);
        if (!$barang) {
            return [
                'ok'      => false,
                'message' => 'Data barang tidak ditemukan.',
            ];
        }

        if (!$barang->bisaDihapus()) {
            return [
                'ok'      => false,
                'message' => 'Barang "' . $barang->nama . '" tidak dapat dihapus karena stok masih lebih dari 0 dan belum kedaluwarsa.',
            ];
        }

        $stmt = $this->pdo->prepare('DELETE FROM barang WHERE id = :id');
        $stmt->execute([':id' => $id]);

        return [
            'ok'      => true,
            'message' => 'Barang "' . $barang->nama . '" berhasil dihapus.',
        ];
    }

    /**
     * Menghitung 3 metrik dashboard admin sesuai rumus PRD.
     * Mengembalikan 0 jika tabel kosong atau hasil NULL.
     *
     * @return array{jumlah_menipis: int, jumlah_kedaluwarsa: int, nilai_stok_layak: float}
     */
    public function getDashboardSummary(): array
    {
        $stmtMenipis = $this->pdo->query(
            'SELECT COUNT(*) FROM barang WHERE tanggal_kedaluwarsa >= CURDATE() AND stok <= batas_stok'
        );
        $jumlahMenipis = (int) $stmtMenipis->fetchColumn();

        $stmtKedaluwarsa = $this->pdo->query(
            'SELECT COUNT(*) FROM barang WHERE tanggal_kedaluwarsa < CURDATE()'
        );
        $jumlahKedaluwarsa = (int) $stmtKedaluwarsa->fetchColumn();

        $stmtNilai = $this->pdo->query(
            'SELECT COALESCE(SUM(harga * stok), 0) FROM barang WHERE tanggal_kedaluwarsa >= CURDATE()'
        );
        $nilaiStokLayak = (float) $stmtNilai->fetchColumn();

        return [
            'jumlah_menipis'     => $jumlahMenipis,
            'jumlah_kedaluwarsa' => $jumlahKedaluwarsa,
            'nilai_stok_layak'   => $nilaiStokLayak,
        ];
    }
}
