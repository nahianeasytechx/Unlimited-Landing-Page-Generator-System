<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php require __DIR__ . '/header.php'; ?>

<div class="container-fluid">
    <div class="row">

        <?php if (isset($_SESSION['user_id'])): ?>
            <?php require __DIR__ . '/sidebar.php'; ?>

            <main class="col-md-9 col-lg-10 p-4">
                <?= $content ?>
            </main>
        <?php else: ?>
            <main class="col-12">
                <?= $content ?>
            </main>
        <?php endif; ?>

    </div>
</div>

<?php require __DIR__ . '/footer.php'; ?>
