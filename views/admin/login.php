<?php
$e = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
?>
<section class="auth-wrapper">
    <div class="card auth-card">
        <h1>Login Admin</h1>
        <p class="auth-subtitle">Masuk untuk mengelola stok barang Toko Tani Subur.</p>

        <?php if (!empty($errors)): ?>
            <div class="alert alert-error" role="alert">
                <ul>
                    <?php foreach ($errors as $err): ?>
                        <li><?= $e($err) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="index.php?page=admin-login" method="POST" id="login-form" class="app-form" novalidate>
            <?= Csrf::input() ?>

            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" id="username" name="username" value="<?= $e($oldUsername ?? '') ?>" required autocomplete="username">
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password">
            </div>

            <div class="form-actions">
                <button type="submit" class="btn btn-primary btn-full">Masuk ke Dashboard</button>
            </div>
        </form>
    </div>
</section>
