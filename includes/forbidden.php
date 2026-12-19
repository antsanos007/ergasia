<section class="section">
    <div class="container">
        <div class="box forbidden">
            <p class="forbidden-code">403</p>
            <h1 class="title is-3">Forbidden Action</h1>
            <p class="mb-5">
                Δεν έχετε δικαίωμα πρόσβασης σε αυτή τη σελίδα με τον ρόλο
                «<?= e(role_label($_SESSION['role_id'])) ?>».
            </p>
            <a class="button is-dark" href="/prototype/dashboard.php">Επιστροφή στο dashboard</a>
        </div>
    </div>
</section>
