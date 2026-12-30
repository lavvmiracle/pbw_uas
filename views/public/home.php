<?php
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');

$resolveProductImage = static function (string $jenis): string {
    $key = mb_strtolower(trim($jenis));
    $map = [
        'benih'     => 'assets/images/produk-benih.svg',
        'pupuk'     => 'assets/images/produk-pupuk.svg',
        'pestisida' => 'assets/images/produk-pestisida.svg',
        'nutrisi'   => 'assets/images/produk-nutrisi.svg',
    ];

    return $map[$key] ?? 'assets/images/produk-default.svg';
};
?>
<section class="hero">
    <div class="hero-content">
        <span class="hero-tag">Katalog Resmi Toko Tani Subur</span>
        <h1>Kebutuhan Pertanian Berkualitas &amp; Layak Tanam</h1>
        <p>Menyediakan benih unggul, pupuk, pestisida, dan nutrisi tanaman untuk petani lokal. Seluruh barang yang tampil di halaman ini terjamin belum kedaluwarsa.</p>
        <a href="#katalog-barang" class="btn hero-cta">Belanja Sekarang &rsaquo;</a>
    </div>
</section>

<section class="catalog-controls card" aria-label="Filter dan pencarian barang">
    <form action="index.php" method="GET" class="filter-form">
        <input type="hidden" name="page" value="home">
        <div class="control-group">
            <label for="filter-jenis">Filter Jenis Barang</label>
            <select name="jenis" id="filter-jenis" onchange="this.form.submit()">
                <option value="">Semua Jenis</option>
                <?php foreach ($jenisList as $jenisItem): ?>
                    <option value="<?= $e($jenisItem) ?>" <?= $selectedJenis === $jenisItem ? 'selected' : '' ?>>
                        <?= $e($jenisItem) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="control-group">
            <label for="search-barang">Cari Nama Barang</label>
            <input type="search" id="search-barang" placeholder="Ketik nama benih, pupuk, atau pestisida..." autocomplete="off">
        </div>
        <div class="control-group control-group-sm">
            <label for="sort-barang">Urutkan</label>
            <select id="sort-barang">
                <option value="nama-asc">Nama (A-Z)</option>
                <option value="harga-asc">Harga Termurah</option>
                <option value="harga-desc">Harga Termahal</option>
                <option value="stok-desc">Stok Terbanyak</option>
            </select>
        </div>
        <?php if ($selectedJenis !== ''): ?>
            <div class="control-action">
                <a href="index.php?page=home" class="btn btn-secondary">Reset Filter</a>
            </div>
        <?php endif; ?>
    </form>
    <div class="status-chips" role="group" aria-label="Filter status stok">
        <button type="button" class="chip active" data-status-filter="all">Semua Status</button>
        <button type="button" class="chip" data-status-filter="tersedia">Tersedia</button>
        <button type="button" class="chip" data-status-filter="menipis">Stok Menipis</button>
    </div>
</section>

<section id="katalog-barang" aria-label="Daftar barang tersedia">
    <div class="section-header">
        <h2>Daftar Barang Layak Jual</h2>
        <span class="item-count" id="public-item-count"><?= count($barangList) ?> barang ditampilkan</span>
    </div>

    <?php if (empty($barangList)): ?>
        <div class="empty-state card">
            <p>Belum ada barang layak jual yang tersedia saat ini.</p>
        </div>
    <?php else: ?>
        <div class="product-grid" id="product-grid">
            <?php foreach ($barangList as $barang): ?>
                <?php
                $status = $barang->getStatusStok();
                $imgSrc = $resolveProductImage($barang->jenis);
                ?>
                <article
                    class="product-card card"
                    tabindex="0"
                    data-nama="<?= $e(mb_strtolower($barang->nama)) ?>"
                    data-nama-asli="<?= $e($barang->nama) ?>"
                    data-jenis="<?= $e($barang->jenis) ?>"
                    data-harga="<?= $e((string) $barang->harga) ?>"
                    data-harga-fmt="<?= $e($barang->getHargaFormatted()) ?>"
                    data-stok="<?= $e((string) $barang->stok) ?>"
                    data-batas="<?= $e((string) $barang->batasStok) ?>"
                    data-kedaluwarsa="<?= $e($barang->tanggalKedaluwarsa) ?>"
                    data-status="<?= $e(mb_strtolower($status)) ?>"
                    data-status-label="<?= $e($status) ?>"
                >
                    <div class="product-card-main">
                        <div class="product-thumb">
                            <img src="<?= $e($imgSrc) ?>" alt="Ilustrasi <?= $e($barang->jenis) ?>" loading="lazy">
                        </div>
                        <div class="product-info">
                            <div class="product-card-top">
                                <span class="badge badge-jenis"><?= $e($barang->jenis) ?></span>
                                <span class="badge <?= $barang->isMenipis() ? 'badge-warning' : 'badge-success' ?>">
                                    <?= $e($status) ?>
                                </span>
                            </div>
                            <h3 class="product-title"><?= $e($barang->nama) ?></h3>
                            <p class="product-price"><?= $e($barang->getHargaFormatted()) ?></p>
                        </div>
                    </div>

                    <dl class="product-meta">
                        <div>
                            <dt>Stok</dt>
                            <dd><?= $e($barang->stok) ?> unit</dd>
                        </div>
                        <div>
                            <dt>Kedaluwarsa</dt>
                            <dd><?= $e($barang->tanggalKedaluwarsa) ?></dd>
                        </div>
                    </dl>

                    <button type="button" class="btn btn-primary btn-full btn-detail">Lihat Detail</button>
                </article>
            <?php endforeach; ?>
        </div>
        <div class="empty-state card hidden" id="search-empty-state">
            <p>Tidak ada barang yang cocok dengan filter atau pencarian Anda.</p>
        </div>
    <?php endif; ?>
</section>

<div id="product-modal" class="modal-backdrop hidden" role="dialog" aria-modal="true" aria-labelledby="modal-title">
    <div class="modal-card card">
        <div class="modal-header">
            <h2 id="modal-title">Detail Barang</h2>
            <button type="button" class="modal-close" id="modal-close" aria-label="Tutup detail">&times;</button>
        </div>
        <div class="modal-body" id="modal-body"></div>
    </div>
</div>
