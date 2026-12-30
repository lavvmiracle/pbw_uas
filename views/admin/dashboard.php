<?php
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$nilaiFormatted = 'Rp ' . number_format((float) ($summary['nilai_stok_layak'] ?? 0), 0, ',', '.');
?>
<section class="page-header page-header-flex">
    <div>
        <h1>Dashboard Admin</h1>
        <p>Ringkasan kondisi stok barang Toko Tani Subur saat ini.</p>
    </div>
    <div class="header-actions">
        <a href="index.php?page=admin-barang-tambah" class="btn btn-primary">+ Tambah Barang</a>
        <a href="index.php?page=admin-barang" class="btn btn-secondary">Kelola Semua Barang</a>
    </div>
</section>

<section class="summary-grid" aria-label="Ringkasan statistik barang">
    <article class="card summary-card summary-warning">
        <h2>Barang Menipis</h2>
        <p class="summary-value"><?= $e((int) ($summary['jumlah_menipis'] ?? 0)) ?></p>
        <p class="summary-desc">Barang belum kedaluwarsa dengan stok &le; batas stok.</p>
    </article>

    <article class="card summary-card summary-danger">
        <h2>Barang Kedaluwarsa</h2>
        <p class="summary-value"><?= $e((int) ($summary['jumlah_kedaluwarsa'] ?? 0)) ?></p>
        <p class="summary-desc">Barang dengan tanggal kedaluwarsa sebelum hari ini.</p>
    </article>

    <article class="card summary-card summary-success">
        <h2>Nilai Stok Layak Jual</h2>
        <p class="summary-value summary-value-money"><?= $e($nilaiFormatted) ?></p>
        <p class="summary-desc">Total nilai (harga &times; stok) barang belum kedaluwarsa.</p>
    </article>
</section>
