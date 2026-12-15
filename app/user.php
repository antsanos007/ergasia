<?php

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    exit("Method Not Allowed");
}

$host = "localhost";
$dbname = "mylibrary";
$username = "root";
$password = "";

$conn = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $username,
    $password
);

$sql = "SELECT * FROM roles";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form method="post" action="user-registration.php">
        <div>
            <label for="username">Username</label>
            <input type="text" id="username" name="username">
        </div>
        <div>
            <label for="email">Email</label>
            <input type="email" id="email" name="email">
        </div>
        <div>
            <label for="password">Password</label>
            <input type="password" id="password" name="password">
        </div>

        <?php if ($result->rowCount() > 0): ?>

            <?php while ($row = $result->fetch(PDO::FETCH_ASSOC)): ?>

                <div>
                    <input
                        type="radio"
                        name="role_id"
                        value="<?= $row['id'] ?>">

                    <label>
                        <?= $row['role_label'] ?>
                    </label>
                </div>

            <?php endwhile; ?>

        <?php endif; ?>

        <?php unset($result); ?>

        <div>
            <label for="registration-code">Registration Code</label>
            <input type="text" id="registration-code" name="registration-code">
        </div>
        <div>
            <button type="submit">Register</button>
        </div>
    </form>
</body>

</html>