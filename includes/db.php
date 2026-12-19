<?php

$host = "localhost";
$dbname = "mylibrary";
$dbusername = "root";
$dbpassword = "";

$conn = new PDO(
    "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
    $dbusername,
    $dbpassword
);
