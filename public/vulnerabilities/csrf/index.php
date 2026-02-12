<?php
require_once '../../../config/config.php';
require_once '../../../config/database.php';
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="content">
    <h2>CSRF - Change Password</h2>

    <p>Simulated logged-in user: <strong>admin</strong></p>

    <form method="POST">
        <input type="password" name="new_password" placeholder="New Password" required>
        <button type="submit">Change Password</button>
    </form>

    <hr>

<?php

$level = security_level();
$username = "admin";

/* ===============================
   CSRF Token Generation
================================ */

if ($level === 'high' || $level === 'impossible') {

    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }

    echo '<form method="POST">';
    echo '<input type="password" name="new_password" placeholder="New Password" required>';
    echo '<input type="hidden" name="csrf_token" value="' . $_SESSION['csrf_token'] . '">';
    echo '<button type="submit">Change Password</button>';
    echo '</form><hr>';
}

/* ===============================
   Handle Password Change
================================ */

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['new_password'])) {

    $new_password = $_POST['new_password'];

    if ($level === 'low') {

        // LOW: No CSRF protection
        $stmt = $pdo->prepare("UPDATE users SET password=? WHERE username=?");
        $stmt->execute([$new_password, $username]);

        echo "<p style='color:green;'>Password changed!</p>";

    } elseif ($level === 'medium') {

        // MEDIUM: Only accept POST (still vulnerable)
        $stmt = $pdo->prepare("UPDATE users SET password=? WHERE username=?");
        $stmt->execute([$new_password, $username]);

        echo "<p style='color:green;'>Password changed!</p>";

    } elseif ($level === 'high') {

        // HIGH: Token exists but not validated properly
        if (isset($_POST['csrf_token'])) {

            $stmt = $pdo->prepare("UPDATE users SET password=? WHERE username=?");
            $stmt->execute([$new_password, $username]);

            echo "<p style='color:green;'>Password changed!</p>";
        }

    } elseif ($level === 'impossible') {

        // IMPOSSIBLE: Proper token validation
        if (
            isset($_POST['csrf_token']) &&
            hash_equals($_SESSION['csrf_token'], $_POST['csrf_token'])
        ) {

            $stmt = $pdo->prepare("UPDATE users SET password=? WHERE username=?");
            $stmt->execute([$new_password, $username]);

            unset($_SESSION['csrf_token']);

            echo "<p style='color:green;'>Password changed securely!</p>";

        } else {
            echo "<p style='color:red;'>Invalid CSRF token.</p>";
        }
    }
}
?>

</div>

<?php include '../../includes/footer.php'; ?>
