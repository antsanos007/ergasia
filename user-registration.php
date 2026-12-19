<?php

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    exit("Method Not Allowed");
}

$username = $_POST['username'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['password'] ?? '';
$role_id = $_POST['role_id'] ?? '';
$registration_code = $_POST['registration-code'] ?? '';

if ($role_id === "1" && $registration_code !== "MEMB2026") {
    header('Location: /prototype/user.php?error-code=reg-code');
    exit;
}

if ($role_id === "2" && $registration_code !== "LIBR2026") {
    header('Location: /prototype/user.php?error-code=reg-code');
    exit;
}

$host = "localhost";
$dbname = "mylibrary";
$dbusername = "root";
$dbpassword = "";

$conn = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $dbusername, $dbpassword);

$sql = "INSERT INTO users (username, email, password, role_id) VALUES (:username, :email, :password, :role_id)";
$stmt = $conn->prepare($sql);
$stmt->execute([
    ':username' => $username,
    ':email' => $email,
    ':password' => password_hash($password, PASSWORD_DEFAULT),
    ':role_id' => $role_id
]);

 require_once 'includes/auth.php';
            $_SESSION['username'] = $username;
            $_SESSION['role_id'] = $role_id;

            header('Location: /prototype/dashboard.php');
            exit;

?>