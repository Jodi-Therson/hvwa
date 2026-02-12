<?php
require_once '../../../config/config.php';
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="content">
    <h2>File Inclusion</h2>

    <p>Select a page:</p>

    <ul>
        <li><a href="?page=home.php">Home</a></li>
        <li><a href="?page=about.php">About</a></li>
    </ul>

    <hr>

<?php

$level = security_level();
$page = $_GET['page'] ?? 'home.php';

echo "<h3>Page Content:</h3>";

if ($level === 'low') {

    // LOW: Direct include (fully vulnerable)
    include($page);

} elseif ($level === 'medium') {

    // MEDIUM: Remove ../
    $page = str_replace('../', '', $page);
    include($page);

} elseif ($level === 'high') {

    // HIGH: Allow only .php files
    if (preg_match('/^[a-zA-Z0-9]+\.php$/', $page)) {
        include($page);
    } else {
        echo "Invalid file.";
    }

} elseif ($level === 'impossible') {

    // IMPOSSIBLE: Whitelist
    $allowed = ['home.php', 'about.php'];

    if (in_array($page, $allowed)) {
        include($page);
    } else {
        echo "Access denied.";
    }
}

?>
</div>

<?php include '../../includes/footer.php'; ?>
