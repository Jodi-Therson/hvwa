<?php

$host = 'db';
$db = 'hvwa';
$user = 'hvwa_user';
$pass = 'hvwa_pass';

try {
    $pdo = new PDO("mysql:host=$host; dbname=$db; charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Database connection failed.");
}

?>