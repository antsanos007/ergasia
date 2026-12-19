<?php

$pageTitle = $pageTitle ?? 'Αρχική';
$activePage = $activePage ?? '';
?>
<!DOCTYPE html>
<html lang="el" data-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?> | Δημοτική Βιβλιοθήκη</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bulma@1.0.4/css/bulma.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Source+Serif+4:wght@600;700&display=swap">
    <?php if (!empty($withMap)): ?>
        <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">
    <?php endif; ?>
    <link rel="stylesheet" href="/prototype/assets/css/style.css">
</head>

<body>
    <nav class="navbar site-nav" aria-label="Κύριο μενού">
        <div class="container">
            <div class="navbar-brand">
                <a class="navbar-item brand" href="/prototype/index.php">
                    <span class="brand-mark">ΔΒ</span>
                    <strong class="brand-name">Δημοτική Βιβλιοθήκη</strong>
                </a>
                <a role="button" class="navbar-burger" aria-label="menu" aria-expanded="false" data-target="main-menu">
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                    <span aria-hidden="true"></span>
                </a>
            </div>

            <div id="main-menu" class="navbar-menu">
                <div class="navbar-start">
                    <?php if (is_logged_in()): ?>
                        <a class="navbar-item <?= $activePage === 'dashboard.php' ? 'is-active' : '' ?>"
                            href="/prototype/dashboard.php">Dashboard</a>
                        <?php foreach (menu_items($_SESSION['role_id']) as $item): ?>
                            <a class="navbar-item <?= $activePage === $item[1] ? 'is-active' : '' ?>"
                                href="<?=$item[1] ?>"><?= e($item[0]) ?></a>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <a class="navbar-item" href="/prototype/index.php#arrivals">Νέες αφίξεις</a>
                        <a class="navbar-item" href="/prototype/index.php#services">Υπηρεσίες</a>
                        <a class="navbar-item" href="/prototype/index.php#visit">Ωράριο &amp; επικοινωνία</a>
                    <?php endif; ?>
                </div>

                <div class="navbar-end">
                    <div class="navbar-item">
                        <?php if (is_logged_in()): ?>
                            <span class="user-info">
                                <?= e($_SESSION['username']) ?>
                                <span class="tag is-light role-tag"><?= e(role_label($_SESSION['role_id'])) ?></span>
                            </span>
                            <a class="button is-small is-dark is-outlined" href="/prototype/logout.php">Αποσύνδεση</a>
                        <?php else: ?>
                            <div class="buttons">
                                <a class="button is-dark is-outlined" href="/prototype/login.php">Σύνδεση</a>
                                <a class="button is-accent" href="/prototype/user.php">Εγγραφή</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <main>
