<?php
require_once '../../../config/config.php';
require_once '../../../config/database.php';
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="content">
    <h2>IDOR - User Profile</h2>

<?php

$level = security_level();

/*
Simulated logged-in user ID = 1
*/
$logged_in_user_id = 1;

$user_id = $_GET['id'] ?? $logged_in_user_id;

echo "<p><strong>Logged in as User ID:</strong> $logged_in_user_id</p>";
echo "<hr>";

if ($level === 'low') {

    // LOW: Direct object reference
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([$user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

} elseif ($level === 'medium') {

    // MEDIUM: Basic numeric check only
    if (is_numeric($user_id)) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    }

} elseif ($level === 'high') {

    // HIGH: Only allow own profile
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
    $stmt->execute([$logged_in_user_id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

} elseif ($level === 'impossible') {

    // IMPOSSIBLE: Enforce ownership
    if ($user_id == $logged_in_user_id) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE id=?");
        $stmt->execute([$logged_in_user_id]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        echo "Access denied.";
        $user = null;
    }
}

if (!empty($user)) {
    echo "<p><strong>ID:</strong> " . htmlspecialchars($user['id']) . "</p>";
    echo "<p><strong>Username:</strong> " . htmlspecialchars($user['username']) . "</p>";
    echo "<p><strong>Password:</strong> " . htmlspecialchars($user['password']) . "</p>";
}
?>

</div>

<?php include '../../includes/footer.php'; ?>
