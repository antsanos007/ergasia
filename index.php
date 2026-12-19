<?php

require_once 'includes/auth.php';

$pageTitle = 'Αρχική';
$withMap = true;

$newBooks = [
    ['Βιβλίο 1', '', '', 'Διαθέσιμο'],
    ['Βιβλίο 2', '', '', 'Δανεισμένο'],
    ['Βιβλίο 3', '', '', 'Διαθέσιμο'],
    ['Βιβλίο 4', '', '', 'Διαθέσιμο'],
    ['Βιβλίο 5', '', '', 'Διαθέσιμο'],
    ['Βιβλίο 6', '', '', 'Δανεισμένο'],
];

require 'includes/header.php';
?>

<section class="hero hero-library">
    <div class="hero-body">
        <div class="container">
            <div class="columns is-vcentered">
                <div class="column is-6">
                    <p class="kicker">Καλώς ήρθατε</p>
                    <h1 class="title is-2">Δανειστείτε το επόμενο βιβλίο σας</h1>
                    <p class="subtitle is-5">
                        Πάνω από 10.000 τίτλοι, αναγνωστήριο και κρατήσεις online.
                    </p>
                    <div class="buttons">
                        <?php if (is_logged_in()): ?>
                            <a class="button is-accent is-medium" href="/prototype/dashboard.php">Μετάβαση στο dashboard</a>
                        <?php else: ?>
                            <a class="button is-accent is-medium" href="/prototype/user.php">Γίνετε μέλος</a>
                            <a class="button is-dark is-outlined is-medium" href="/prototype/login.php">Σύνδεση</a>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="column is-6">
                    <img class="hero-image" src="/prototype/pictures/hero.jpg" alt="Ράφια με βιβλία στην αίθουσα δανεισμού">
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" id="arrivals">
    <div class="container">
        <h2 class="section-title">Νέες αφίξεις</h2>
        <div class="columns is-multiline is-mobile">
            <?php foreach ($newBooks as $book): ?>
                <div class="column is-6-mobile is-4-tablet is-2-desktop">
                    <div class="book-card">
                        <div class="book-cover">
                            <span class="cover-title"><?= e($book[0]) ?></span>
                            <span class="cover-rule"></span>
                            <span class="cover-author"><?= e($book[1]) ?></span>
                        </div>
                        <p class="book-title"><?= e($book[0]) ?></p>
                        <p class="book-author"><?= e(mb_strtoupper($book[1])) ?></p>
                        <p class="book-category"><?= e($book[2]) ?></p>
                        <span class="availability <?= $book[3] === 'Διαθέσιμο' ? 'is-available' : 'is-unavailable' ?>">
                            <?= e($book[3]) ?>
                        </span>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<section class="section section-soft" id="services">
    <div class="container">
        <h2 class="section-title">Υπηρεσίες</h2>
        <div class="columns">
            <div class="column is-4">
                <img class="services-image" src="/prototype/pictures/books-stack.jpg" alt="Στοίβα βιβλίων με μια σκάλα">
            </div>
            <div class="column is-8">
                <ul class="service-list">
                    <li><strong>Δανεισμός βιβλίων</strong> έως 14 ημέρες κάθε φορά.</li>
                    <li><strong>Κρατήσεις online:</strong> κρατήστε βιβλίο και παραλάβετέ το από τον πάγκο.</li>
                    <li><strong>Αναγνωστήριο</strong> με 60 θέσεις και δωρεάν Wi-Fi.</li>
                    <li><strong>Παιδική γωνιά</strong> με βιβλία και δραστηριότητες κάθε Σάββατο.</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" id="visit">
    <div class="container">
        <h2 class="section-title">Επισκεφθείτε μας</h2>
        <div class="columns">
            <div class="column is-5">
                <div class="info-box">
                    <p><strong>Διεύθυνση:</strong> Πλατεία Πλατάνου, 145 62 Κηφισιά</p>
                    <p><strong>Τηλέφωνο:</strong> <a href="tel:2100000000">210 000 0000</a></p>
                    <p><strong>Email:</strong> info@library.example</p>
                    <hr>
                    <p><strong>Δευτέρα – Παρασκευή:</strong> 08:30 – 20:00</p>
                    <p><strong>Σάββατο:</strong> 09:00 – 14:00</p>
                    <p><strong>Κυριακή:</strong> Κλειστά</p>
                </div>
            </div>
            <div class="column is-7">
                <div id="map" data-lat="38.0739" data-lng="23.8113"></div>
            </div>
        </div>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
