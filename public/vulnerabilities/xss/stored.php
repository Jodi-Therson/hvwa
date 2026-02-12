<?php
require_once '../../../config/config.php';
require_once '../../../config/database.php';
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="content">
    <h2>Stored XSS</h2>

    <p>
        Submit a message to the guestbook.
    </p>

    <form method="POST">
        <input type="text" name="name" placeholder="Your name" required><br><br>
        <textarea name="message" placeholder="Your message" required></textarea><br><br>
        <button type="submit">Submit</button>
    </form>

    <hr>

    <?php

    $level = security_level();

    /* ===============================
        Clear Guestbook
    ================================ */

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['clear_guestbook'])) {

        if ($level === 'low') {
            $pdo->exec("DELETE FROM guestbook");
        } elseif ($level === 'medium') {
            $pdo->exec("TRUNCATE TABLE guestbook");
        } elseif ($level === 'high') {
            $stmt = $pdo->prepare("DELETE FROM guestbook");
            $stmt->execute();
        } elseif ($level === 'impossible') {
            $stmt = $pdo->prepare("TRUNCATE TABLE guestbook");
            $stmt->execute();
        }

        echo "<p><strong>Guestbook cleared.</strong></p>";
    }

    /* ===============================
        Handle Form Submission
    ================================ */

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['message'])) {

        $name = $_POST['name'];
        $message = $_POST['message'];

        if ($level === 'low') {
            // No sanitization
            $stmt = $pdo->prepare("INSERT INTO guestbook (name, message) VALUES (?, ?)");
            $stmt->execute([$name, $message]);
        } elseif ($level === 'medium') {
            // Remove <script> tags only
            $name = str_ireplace("<script>", "", $name);
            $name = str_ireplace("</script>", "", $name);
            $message = str_ireplace("<script>", "", $message);
            $message = str_ireplace("</script>", "", $message);

            $stmt = $pdo->prepare("INSERT INTO guestbook (name, message) VALUES (?, ?)");
            $stmt->execute([$name, $message]);
        } elseif ($level === 'high') {
            // Strip tags before storing
            $name = strip_tags($name);
            $message = strip_tags($message);

            $stmt = $pdo->prepare("INSERT INTO guestbook (name, message) VALUES (?, ?)");
            $stmt->execute([$name, $message]);
        } elseif ($level === 'impossible') {
            // IMPOSSIBLE: Store raw, encode on output
            $stmt = $pdo->prepare("INSERT INTO guestbook (name, message) VALUES (?, ?)");
            $stmt->execute([$name, $message]);
        }

        echo "<p><strong>Message stored.</strong></p>";
    }

    /* ===============================
        Display Messages
    ================================ */
    echo '<hr>

    <form method="POST">
        <button type="submit" name="clear_guestbook" value="1"
            onclick="return confirm(\'Are you sure you want to clear the guestbook?\');">
            Clear Guestbook
        </button>
    </form>';

    echo "<h3>Guestbook Entries:</h3>";

    $stmt = $pdo->query("SELECT * FROM guestbook ORDER BY id DESC");
    $entries = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($entries as $entry) {

        echo "<div style='border:1px solid #ccc; padding:10px; margin-bottom:10px;'>";

        if ($level === 'impossible') {
            // Proper output encoding
            echo "<strong>" . htmlspecialchars($entry['name'], ENT_QUOTES, 'UTF-8') . "</strong><br>";
            echo htmlspecialchars($entry['message'], ENT_QUOTES, 'UTF-8');
        } else {
            // Vulnerable output
            echo "<strong>" . $entry['name'] . "</strong><br>";
            echo $entry['message'];
        }

        echo "</div>";
    }
    ?>

</div>

<?php include '../../includes/footer.php'; ?>