<?php
/**
 * Class Barang
 * Merepresentasikan entitas/benda barang pertanian beserta logika statusnya.
 */
class Barang
{
    public ?int $id;
    public string $nama;
    public string $jenis;
    public float $harga;
    public int $stok;
    public int $batasStok;
    public string $tanggalKedaluwarsa;

    public function __construct(
        ?int $id,
        string $nama,
        string $jenis,
        float $harga,
        int $stok,
        int $batasStok,
        string $tanggalKedaluwarsa
    ) {
        $this->id = $id;
        $this->nama = $nama;
        $this->jenis = $jenis;
        $this->harga = $harga;
        $this->stok = $stok;
        $this->batasStok = $batasStok;
        $this->tanggalKedaluwarsa = $tanggalKedaluwarsa;
    }

    public static function fromArray(array $row): self
    {
        return new self(
            isset($row['id']) ? (int) $row['id'] : null,
            (string) ($row['nama'] ?? ''),
            (string) ($row['jenis'] ?? ''),
            (float) ($row['harga'] ?? 0),
            (int) ($row['stok'] ?? 0),
            (int) ($row['batas_stok'] ?? 0),
            (string) ($row['tanggal_kedaluwarsa'] ?? '')
        );
    }

    public function isKedaluwarsa(?string $today = null): bool
    {
        $today = $today ?? date('Y-m-d');
        return $this->tanggalKedaluwarsa < $today;
    }

    public function isMenipis(): bool
    {
        return $this->stok <= $this->batasStok;
    }

    public function getStatusStok(): string
    {
        return $this->isMenipis() ? 'Menipis' : 'Tersedia';
    }

    /**
     * Aturan BR-03: Barang boleh dihapus jika stok = 0 ATAU tanggal kedaluwarsa sudah lewat.
     */
    public function bisaDihapus(?string $today = null): bool
    {
        return $this->stok === 0 || $this->isKedaluwarsa($today);
    }

    public function getHargaFormatted(): string
    {
        return 'Rp ' . number_format($this->harga, 0, ',', '.');
    }
}
