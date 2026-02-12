<?php
require_once '../../../config/config.php';
?>

<?php include '../../includes/header.php'; ?>
<?php include '../../includes/sidebar.php'; ?>

<div class="content">
    <h2>Command Injection</h2>

    <p>Enter an IP address to ping:</p>

    <form method="POST">
        <input type="text" name="ip" placeholder="127.0.0.1" required>
        <button type="submit">Ping</button>
    </form>

    <hr>

<?php

$level = security_level();

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ip'])) {

    $ip = $_POST['ip'];

    echo "<h3>Output:</h3><pre>";

    if ($level === 'low') {

        // LOW: Direct execution (fully vulnerable)
        $command = "ping -c 4 " . $ip;
        system($command);

    } elseif ($level === 'medium') {

        // MEDIUM: Basic blacklist filtering
        $blacklist = [';', '&&', '|'];

        $filtered_ip = str_replace($blacklist, '', $ip);

        $command = "ping -c 4 " . $filtered_ip;
        system($command);

    } elseif ($level === 'high') {

        // HIGH: Use escapeshellcmd
        $safe_ip = escapeshellcmd($ip);

        $command = "ping -c 4 " . $safe_ip;
        system($command);

    } elseif ($level === 'impossible') {

        // IMPOSSIBLE: Strict IP validation (allowlist)
        if (filter_var($ip, FILTER_VALIDATE_IP)) {

            $command = "ping -c 4 " . $ip;
            system($command);

        } else {
            echo "Invalid IP address.";
        }
    }

    echo "</pre>";
}
?>

</div>

<?php include '../../includes/footer.php'; ?>
