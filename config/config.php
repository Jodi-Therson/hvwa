<?php 
session_start();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['security_level'])) {
    $_SESSION['security_level'] = $_POST['security_level'];

    header("Location: " . $_SERVER['REQUEST_URI']);
    exit;
}

if (!isset($_SESSION['security_level'])) {
    $_SESSION['security_level'] = 'low';
}

function security_level() {
    return $_SESSION['security_level'];
}
?>