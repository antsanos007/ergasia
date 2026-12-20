<?php

require_once 'includes/auth.php';

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit("Method Not Allowed");
}

$error_code = $_GET['error-code'] ?? '';

$error_msg = "";
if ($error_code === "error-reg-code") {
    $error_msg = "Λάθος Registration Code για τον ρόλο που επιλέξατε.";
}

elseif ($error_code === "error-role") {
    $error_msg = "Μη επιτρεπτός ρόλος.";
}

elseif ($error_code === "error-empty-fields") {
    $error_msg = "Όλα τα πεδία είναι υποχρεωτικά.";
}

elseif ($error_code === "duplicate-email") {
    $error_msg = "Το email που καταχωρήσατε υπάρχει ήδη.";
}

elseif ($error_code === "unknown-error") {
    $error_msg = "Παρουσιάστηκε άγνωστο πρόβλημα. Παρακαλώ δοκιμάστε ξανά.";
}

require_once 'includes/db.php';

$sql = "SELECT * FROM roles";
$statement = $conn->query($sql);

$pageTitle = 'Εγγραφή';
require 'includes/header.php';
?>

<section class="section">
    <div class="form-card box">
        <h1 class="title is-4">Δημιουργία λογαριασμού</h1>

        <?php if ($error_msg): ?>
            <div class="notification is-danger is-light"><?= e($error_msg) ?></div>
        <?php endif; ?>

        <form method="post" action="user-registration.php">
            <div class="field">
                <label class="label" for="username">Username</label>
                <div class="control">
                    <input class="input" type="text" id="username" name="username" required>
                </div>
            </div>

            <div class="field">
                <label class="label" for="email">Email</label>
                <div class="control">
                    <input class="input" type="email" id="email" name="email" required>
                </div>
            </div>

            <div class="field">
                <label class="label" for="password">Password</label>
                <div class="control">
                    <input class="input" type="password" id="password" name="password" required>
                </div>
            </div>

            <div class="field">
                <p class="label">Ρόλος</p>
                <div class="role-options">
                    <?php while ($row = $statement->fetch(PDO::FETCH_ASSOC)): ?>
                        <label class="role-option" for="role-<?= e($row['id']) ?>">
                            <input type="radio" id="role-<?= e($row['id']) ?>" name="role_id" value="<?= e($row['id']) ?>">
                            <?= e($row['role_label']) ?>
                        </label>
                    <?php endwhile; ?>
                </div>
            </div>

            <?php unset($statement); ?>

            <div class="field">
                <label class="label" for="registration-code">Registration Code</label>
                <div class="control">
                    <input class="input" type="text" id="registration-code" name="registration-code" required>
                </div>
            </div>

            <button class="button is-accent is-fullwidth mt-5" type="submit">Register</button>
        </form>

        <p class="has-text-centered mt-4">Έχετε ήδη λογαριασμό; <a href="/prototype/login.php">Σύνδεση</a></p>
    </div>
</section>

<?php require 'includes/footer.php'; ?>