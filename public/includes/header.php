<?php
require_once __DIR__ . '/../../config/config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HVWA</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <div class="topbar">
        <h1>HVWA - Holy Vulnerable Web Application</h1>
        <span>Security Level: <strong><?= strtoupper(security_level()) ?></strong></span>
    </div>

    <div class="container">
