<?php
$email = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");

    if ($email === "") {
        echo "Email is required.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "Enter a valid email address.";
    } else {
        echo "Email format is valid.";
    }
}
?>

<form method="POST">
    <label for="email">Email:</label>
    <input
        type="email"
        id="email"
        name="email"
        value="<?= $email ?>"
        required>
    <button type="submit">Submit</button>
</form>