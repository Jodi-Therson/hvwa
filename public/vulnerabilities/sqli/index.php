<?php
require_once '../../../config/config.php';
require_once '../../../config/database.php';
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="content">
    <h2>SQL Injection</h2>

    <p>
        Enter a user ID to retrieve account details.
    </p>

    <form method="GET">
        <input type="text" name="id" placeholder="User ID">
        <button type="submit">Search</button>
    </form>

    <hr>

    <?php
    if (isset($_GET['id'])) {

        $id = $_GET['id'];
        $level = security_level();

        echo "<h3>Query Result:</h3>";

        try {
            if ($level === 'low') {
                // Direct string concatenation
                $query = "SELECT * FROM users where id = '$id'";
                $result = $pdo->query($query);
            } elseif ($level === 'medium') {
                // Basic Filtering
                $id = str_replace("'", "", $id);
                $query = "SELECT * FROM users where id = '$id'";
                $result = $pdo->query($query);
            } elseif ($level === 'high') {
                // Force numeric input
                if (!ctype_digit($id)) {
                    die("Invalid input.");
                }
                $query = "SELECT * FROM users where id = '$id'";
                $result = $pdo->query($query);
            } elseif ($level === 'impossible') {
                // Proper prepared statement
                $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
                $stmt->execute([$id]);
                $result = $stmt;
            }

            $rows = $result->fetchAll(PDO::FETCH_ASSOC);

            if ($rows) {
                foreach ($rows as $row) {
                    echo "ID: " . $row['id'] . "<br>";
                    echo "Username: " . $row['username'] . "<br>";
                }
            } else {
                echo "No user found.";
            }
        } catch (PDOException $e) {
            echo "SQL Error.";
        }
    }
    ?>
</div>

<?php include '../../includes/footer.php'; ?>