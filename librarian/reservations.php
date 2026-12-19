<?php

require_once '../includes/auth.php';
require_role(ROLE_LIBRARIAN);

$pageTitle = 'Κρατήσεις μελών';
$activePage = 'librarian/reservations.php';
require '../includes/header.php';
?>

<section class="section">
    <div class="container">
        <nav class="breadcrumb" aria-label="breadcrumbs">
            <ul>
                <li><a href="/prototype/dashboard.php">Dashboard</a></li>
                <li class="is-active"><a href="#" aria-current="page">Κρατήσεις μελών</a></li>
            </ul>
        </nav>
        <h1 class="title is-3">Κρατήσεις μελών</h1>
    </div>
</section>

<?php require '../includes/footer.php'; ?>
