<main class="centered">
    <section class="access-message">
        <div>
            <h1><?= e($title) ?></h1>
            <?php if (isset($data['message'])): ?>
                <p><?= e($data['message']) ?></p>
            <?php endif; ?>
        </div>
        <a class="button button-outline" href="<?= e(url()) ?>">Quay lại</a>
    </section>
</main>
