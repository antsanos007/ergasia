<?php

require_once 'includes/auth.php';
require_login();

$pageTitle = 'Dashboard';
$activePage = 'dashboard.php';
require 'includes/header.php';
?>

<section class="section">
    <div class="container">
        <p class="kicker"><?= e(role_label($_SESSION['role_id'])) ?></p>
        <h1 class="title is-3">Καλώς ήρθατε, <?= e($_SESSION['username']) ?></h1>

        <div class="columns is-multiline">
            <?php foreach (menu_items($_SESSION['role_id']) as $item): ?>
                <div class="column is-6-tablet is-3-desktop">
                    <a class="dash-card" href="<?= e($item[1]) ?>">
                        <span class="dash-card-title"><?= e($item[0]) ?></span>
                        <span class="dash-card-text"><?= e($item[2]) ?></span>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
