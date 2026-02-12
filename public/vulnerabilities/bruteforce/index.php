<?php
require_once '../../../config/config.php';
require_once '../../../config/database.php';
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="content">
    <h2>Brute Force Login</h2>

    <p>Try to login.</p>

    <form method="POST">
        <input type="text" name="username" placeholder="Username" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit">Login</button>
    </form>

    <hr>

<?php

$level = security_level();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['username'], $_POST['password'])) {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($level === 'low') {
        // Direct SQL query, no delay, no protection
        $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
        $result = $pdo->query($query);

        if ($result && $result->rowCount() > 0) {
            echo "<p style='color:green;'>Login successful!</p>";
        } else {
            echo "<p style='color:red;'>Login failed.</p>";
        }
    } elseif ($level === 'medium') {
        // Prepared statement but no rate limiting
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);

        if ($stmt->rowCount() > 0) {
            echo "<p style='color:green;'>Login successful!</p>";
        } else {
            echo "<p style='color:red;'>Login failed.</p>";
        }
    } elseif ($level === 'high') {
        // Add delay to slow brute force
        sleep(2);

        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ? AND password = ?");
        $stmt->execute([$username, $password]);

        if ($stmt->rowCount() > 0) {
            echo "<p style='color:green;'>Login successful!</p>";
        } else {
            echo "<p style='color:red;'>Login failed.</p>";
        }
    } elseif ($level === 'impossible') {

        // Use hashed password + verify
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            echo "<p style='color:green;'>Login successful!</p>";
        } else {
            echo "<p style='color:red;'>Login failed.</p>";
        }
    }
}
?>

</div>

<?php include '../../includes/footer.php'; ?>
