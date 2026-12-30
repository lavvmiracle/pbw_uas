<?php
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
$formAction = $isEdit
    ? 'index.php?page=admin-barang-ubah&id=' . urlencode((string) ($old['id'] ?? ''))
    : 'index.php?page=admin-barang-tambah';
?>
<section class="page-header page-header-flex">
    <div>
        <h1><?= $isEdit ? 'Ubah Data Barang' : 'Tambah Barang Baru' ?></h1>
        <p><?= $isEdit ? 'Perbarui informasi barang di bawah ini.' : 'Isi data barang baru dengan tanggal kedaluwarsa minimal hari ini.' ?></p>
    </div>
    <div class="header-actions">
        <a href="index.php?page=admin-barang" class="btn btn-secondary">Kembali ke Daftar</a>
    </div>
</section>

<section class="card form-card">
    <?php if (!empty($errors)): ?>
        <div class="alert alert-error" role="alert">
            <strong>Periksa kembali input Anda:</strong>
            <ul>
                <?php foreach ($errors as $err): ?>
                    <li><?= $e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form action="<?= $e($formAction) ?>" method="POST" id="barang-form" class="app-form" data-is-new="<?= $isEdit ? '0' : '1' ?>" novalidate>
        <?= Csrf::input() ?>
        <?php if ($isEdit): ?>
            <input type="hidden" name="id" value="<?= $e($old['id'] ?? '') ?>">
        <?php endif; ?>

        <div class="form-grid">
            <div class="form-group">
                <label for="nama">Nama Barang</label>
                <input type="text" id="nama" name="nama" maxlength="150" value="<?= $e($old['nama'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="jenis">Jenis Barang</label>
                <input type="text" id="jenis" name="jenis" maxlength="100" value="<?= $e($old['jenis'] ?? '') ?>" placeholder="Contoh: Benih, Pupuk, Pestisida, Nutrisi" required>
            </div>

            <div class="form-group">
                <label for="harga">Harga (Rp, minimal 1000)</label>
                <input type="number" id="harga" name="harga" min="1000" step="1" value="<?= $e($old['harga'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="stok">Stok (minimal 0)</label>
                <input type="number" id="stok" name="stok" min="0" step="1" value="<?= $e($old['stok'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="batas_stok">Batas Stok Menipis (minimal 0)</label>
                <input type="number" id="batas_stok" name="batas_stok" min="0" step="1" value="<?= $e($old['batas_stok'] ?? '') ?>" required>
            </div>

            <div class="form-group">
                <label for="tanggal_kedaluwarsa">Tanggal Kedaluwarsa</label>
                <input type="date" id="tanggal_kedaluwarsa" name="tanggal_kedaluwarsa" value="<?= $e($old['tanggal_kedaluwarsa'] ?? '') ?>" required>
            </div>
        </div>

        <div id="client-form-errors" class="alert alert-error hidden" role="alert"></div>

        <div class="form-actions">
            <button type="submit" class="btn btn-primary"><?= $isEdit ? 'Simpan Perubahan' : 'Simpan Barang' ?></button>
            <a href="index.php?page=admin-barang" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</section>
