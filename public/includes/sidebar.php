<div class="sidebar">
    <h3>Vulnerabilities</h3>
    <ul>
        <li><a href="/dashboard.php">Dashboard</a></li>
        <hr>
        <li><a href="/vulnerabilities/sqli">SQL Injection</a></li>
        <li><a href="/vulnerabilities/xss">Reflected XSS</a></li>
        <li><a href="/vulnerabilities/xss/stored.php">Stored XSS</a></li>
        <li><a href="/vulnerabilities/bruteforce">Brute Force</a></li>
        <li><a href="/vulnerabilities/upload">File Upload</a></li>
        <li><a href="/vulnerabilities/command">Command Execution</a></li>
        <li><a href="/vulnerabilities/csrf">Cross-Site Request Forgery (CSRF)</a></li>
        <li><a href="/vulnerabilities/lfi">File Inclusion</a></li>
        <li><a href="/vulnerabilities/idor">Insecure Direct Object Reference</a></li>
    </ul>

    <hr>

    <h3>Security Level</h3>
    <form method="POST" action="<?= $_SERVER['REQUEST_URI']; ?>">
        <select name="security_level">
            <option value="low" <?= security_level() === 'low' ? 'selected' : '' ?>>Low</option>
            <option value="medium" <?= security_level() === 'medium' ? 'selected' : '' ?>>Medium</option>
            <option value="high" <?= security_level() === 'high' ? 'selected' : '' ?>>High</option>
            <option value="impossible" <?= security_level() === 'impossible' ? 'selected' : '' ?>>Impossible</option>
        </select>
        <button type="submit">Set</button>
    </form>
</div>