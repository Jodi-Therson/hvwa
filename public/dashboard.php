<?php
require_once '../config/config.php';
?>

<?php include 'includes/header.php'; ?>
<?php include 'includes/sidebar.php'; ?>

<div class="content">
    <h2>Welcome to HVWA</h2>

    <p>
        Holy Vulnerable Web Application is an intentionally vulnerable web application designed for security education.
    </p>

    <h3>Current Security Level:</h3>
    <p><strong><?= strtoupper(security_level()) ?></strong></p>

    <p>
        Use the sidebar to select a vulnerability module.
    </p>
</div>

<?php include 'includes/footer.php'; ?>