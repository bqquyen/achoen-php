<?php $errors = $data['errors'] ?? []; ?>
<main class="login">
    <div class="login-brand">
        <div class="brand-photo" aria-hidden="true"></div>
        <div class="brand-overlay" aria-hidden="true"></div>
        <span class="brand-icon">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8.5 14.5A6 6 0 0 1 10 10c1 2 2.3 2.5 3.5 2.5A3.5 3.5 0 0 0 17 9c0-1.8-1-2.5-2-3.5C13 3.5 12.5 2 12.5 2S9 3.5 7 8c-1 2-2 4.5-2 7a7 7 0 0 0 14 0c0-2.2-.7-3.6-1.5-4.5"/></svg>
        </span>
        <div>
            <p class="brand-title">A Choén HRM</p>
            <p class="brand-caption">Hệ thống quản lý nhân sự nội bộ</p>
        </div>
    </div>
    <div class="login-content">
        <section class="card login-card" aria-labelledby="login-title">
            <header class="card-header">
                <h1 id="login-title">Đăng nhập</h1>
                <p>Đăng nhập bằng tài khoản A Choén của bạn.</p>
            </header>
            <div class="card-content">
                <form id="login-form" class="login-form" method="post" action="<?= e(url('index.php?page=sign-in')) ?>" novalidate>
                    <input type="hidden" name="csrf" value="<?= e(csrfToken()) ?>">
                    <div class="field">
                        <label for="email">Email</label>
                        <div class="field-input">
                            <svg class="field-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>
                            <input id="email" name="email" type="email" autocomplete="username" required maxlength="150"
                                   value="<?= e($data['email'] ?? '') ?>"
                                   aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>"
                                   <?= isset($errors['email']) ? 'aria-describedby="email-error"' : '' ?>>
                        </div>
                        <?php if (isset($errors['email'])): ?>
                            <p id="email-error" class="error"><?= e($errors['email']) ?></p>
                        <?php endif; ?>
                    </div>
                    <div class="field">
                        <label for="password">Mật khẩu</label>
                        <div class="field-input">
                            <svg class="field-icon" viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input id="password" name="password" type="password" autocomplete="current-password" required
                                   aria-invalid="<?= isset($errors['password']) ? 'true' : 'false' ?>"
                                   <?= isset($errors['password']) ? 'aria-describedby="password-error"' : '' ?>>
                            <button type="button" class="button button-icon" id="toggle-password" aria-controls="password" aria-label="Hiện mật khẩu" hidden>
                                <span id="eye" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M2.06 12.35a1 1 0 0 1 0-.7 10.75 10.75 0 0 1 19.88 0 1 1 0 0 1 0 .7 10.75 10.75 0 0 1-19.88 0"/><circle cx="12" cy="12" r="3"/></svg></span>
                                <span id="eye-off" aria-hidden="true" hidden><svg viewBox="0 0 24 24"><path d="M10.73 5.08A10.75 10.75 0 0 1 21.94 11.65a1 1 0 0 1 0 .7 10.8 10.8 0 0 1-1.57 2.63M14.08 14.15a3 3 0 0 1-4.24-4.24"/><path d="M17.48 17.48A10.75 10.75 0 0 1 2.06 12.35a1 1 0 0 1 0-.7 10.76 10.76 0 0 1 4.45-5.14M2 2l20 20"/></svg></span>
                            </button>
                        </div>
                        <?php if (isset($errors['password'])): ?>
                            <p id="password-error" class="error"><?= e($errors['password']) ?></p>
                        <?php endif; ?>
                    </div>
                    <?php if (isset($data['message'])): ?>
                        <p class="error" role="alert"><?= e($data['message']) ?></p>
                    <?php endif; ?>
                    <button type="submit" class="button button-primary" id="submit-login">
                        <svg class="spinner" viewBox="0 0 24 24" aria-hidden="true" hidden><path d="M12 2v4m7.07-1.07-2.83 2.83M22 12h-4m1.07 7.07-2.83-2.83M12 22v-4m-7.07 1.07 2.83-2.83M2 12h4M4.93 4.93l2.83 2.83"/></svg>
                        Đăng nhập
                    </button>
                </form>
            </div>
        </section>
    </div>
</main>
<script src="<?= e(url('assets/js/login.js?v=2')) ?>" defer></script>
