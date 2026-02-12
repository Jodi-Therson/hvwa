<?php
require_once '../../../config/config.php';
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="content">
    <h2>Reflected XSS</h2>

    <p>
        Enter your name:
    </p>

    <form method="GET">
        <input type="text" name="name" placeholder="Your name">
        <button type="submit">Submit</button>
    </form>

    <hr>

    <?php 
        if (isset($_GET['name'])) {
            $name = $_GET['name'];
            $level = security_level();

            echo "<h3>Result:</h3>";

            if ($level === 'low') {
                // No Sanitization
                echo "Hello ". $name;
            } elseif ($level === 'medium') {
                // Remove <script> tags
                $name = str_ireplace("<script>", "", $name);
                $name = str_ireplace("</script>", "", $name);

                echo "Hello " . $name;
            } elseif ($level === 'high') {
                // Strip some tags
                $name = strip_tags($name);

                echo "Hello " . $name;
            } elseif ($level === 'impossible') {
                // Proper output encoding
                echo "Hello " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
            }
        }
    ?>
</div>

<?php include '../../includes/footer.php'; ?>