<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $url = $_POST["website"];
    $api_url = "http://127.0.0.1:5000/scan?url=" . urlencode($url);
    $response = file_get_contents($api_url);
    $result = json_decode($response, true);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SQL Injection Scanner</title>
</head>
<body>
    <h2>SQL Injection Scanner</h2>
    <form method="post">
        <label for="website">Enter Website URL:</label>
        <input type="text" id="website" name="website" required>
        <button type="submit">Scan</button>
    </form>
    
    <?php if (isset($result)): ?>
        <h3>Scan Results:</h3>
        <?php if ($result["vulnerable"]): ?>
            <p style="color: red;">Vulnerable URLs Found:</p>
            <ul>
                <?php foreach ($result["urls"] as $vuln_url): ?>
                    <li><?php echo htmlspecialchars($vuln_url); ?></li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p style="color: green;">No vulnerabilities detected.</p>
        <?php endif; ?>
    <?php endif; ?>
</body>
</html>
