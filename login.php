<?php
require_once 'includes/auth.php';

if (is_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    require_once 'includes/db.php';
    $sql = "SELECT * FROM `users` WHERE email=:eml";
    $stmt = $conn->prepare($sql);
    $stmt->execute([':eml' => $email]);
    $user_row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user_row && password_verify($password, $user_row['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user_row['id'];
        $_SESSION['username'] = $user_row['username'];
        $_SESSION['role_id'] = $user_row['role_id'];

        header('Location: /prototype/dashboard.php');
        exit;
    }

    $error = 'Λάθος email ή κωδικός πρόσβασης.';
}

$pageTitle = 'Σύνδεση';
require 'includes/header.php';
?>

<section class="section">
    <div class="form-card box">
        <h1 class="title is-4">Σύνδεση</h1>

        <?php if ($error): ?>
            <div class="notification is-danger is-light"><?= e($error) ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="field">
                <label class="label" for="email">Email</label>
                <div class="control">
                    <input class="input" type="email" id="email" name="email" value="<?= e($email) ?>" required>
                </div>
            </div>

            <div class="field">
                <label class="label" for="password">Password</label>
                <div class="control">
                    <input class="input" type="password" id="password" name="password" required>
                </div>
            </div>

            <button class="button is-accent is-fullwidth mt-5" type="submit">Log In</button>
        </form>

        <p class="has-text-centered mt-4">Δεν έχετε λογαριασμό; <a href="/prototype/user.php">Εγγραφή</a></p>
    </div>
</section>

<?php require 'includes/footer.php'; ?>
