<main class="centered">
    <section class="card login-card">
        <header class="card-header">
            <h1>Tài khoản</h1>
            <p><?= e($data['user']['name']) ?> · <?= e($data['user']['role_name']) ?></p>
        </header>
        <div class="card-content account-actions">
            <?php if ($data['user']['role'] === 'admin'): ?>
                <a class="button button-outline" href="<?= e(url('index.php?page=admin-access')) ?>">Kiểm tra quyền quản trị</a>
            <?php endif; ?>
            <form method="post" action="<?= e(url('index.php?page=logout')) ?>">
                <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                <button class="button button-primary" type="submit">Đăng xuất</button>
            </form>
        </div>
    </section>
</main>
