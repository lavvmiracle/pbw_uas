<?php
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<section class="page-header page-header-flex">
    <div>
        <h1>Kelola Data Barang</h1>
        <p>Menampilkan seluruh barang, termasuk yang sudah kedaluwarsa.</p>
    </div>
    <div class="header-actions">
        <a href="index.php?page=admin-barang-tambah" class="btn btn-primary">+ Tambah Barang</a>
    </div>
</section>

<?php if (empty($barangList)): ?>
    <div class="card empty-state">
        <p>Belum ada data barang di database. Silakan tambah barang baru.</p>
    </div>
<?php else: ?>
    <div class="card admin-search-bar">
        <label for="search-admin-barang">Cari Cepat Barang:</label>
        <input type="search" id="search-admin-barang" placeholder="Ketik nama atau jenis barang..." autocomplete="off">
    </div>
    <div class="card table-responsive">
        <table class="data-table" id="admin-barang-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Barang</th>
                    <th>Jenis</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Batas Stok</th>
                    <th>Kedaluwarsa</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($barangList as $barang): ?>
                    <?php
                    $kedaluwarsa = $barang->isKedaluwarsa();
                    $menipis = $barang->isMenipis();
                    ?>
                    <tr>
                        <td><?= $e($barang->id) ?></td>
                        <td><strong><?= $e($barang->nama) ?></strong></td>
                        <td><?= $e($barang->jenis) ?></td>
                        <td><?= $e($barang->getHargaFormatted()) ?></td>
                        <td><?= $e($barang->stok) ?></td>
                        <td><?= $e($barang->batasStok) ?></td>
                        <td><?= $e($barang->tanggalKedaluwarsa) ?></td>
                        <td>
                            <?php if ($kedaluwarsa): ?>
                                <span class="badge badge-danger">Kedaluwarsa</span>
                            <?php elseif ($menipis): ?>
                                <span class="badge badge-warning">Menipis</span>
                            <?php else: ?>
                                <span class="badge badge-success">Tersedia</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="table-actions">
                                <a href="index.php?page=admin-barang-ubah&amp;id=<?= $e($barang->id) ?>" class="btn btn-sm btn-secondary">Ubah</a>
                                <form action="index.php?page=admin-barang-hapus" method="POST" class="delete-form" data-nama="<?= $e($barang->nama) ?>">
                                    <?= Csrf::input() ?>
                                    <input type="hidden" name="id" value="<?= $e($barang->id) ?>">
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>
