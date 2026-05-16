<?php
session_start();

function esc($string) {
    return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
}

if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
    header('HTTP/1.0 403 Forbidden');
    echo "<div style='background:#c0392b; color:#fff; padding:20px; font-family:sans-serif; text-align:center; margin:50px; border-radius:8px;'>";
    echo "<h2>403 Forbidden</h2><p>CSRF Token Missing or Invalid! Attack Blocked.</p>";
    echo "<a href='form.php' style='color:#fff; text-decoration:underline;'>Go Back</a>";
    echo "</div>";
    exit;
}

$user_input = $_POST['user_input'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Anti-Hacker Lab - Result</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="lab-card border-green">
        <h2 class="lab-header text-green"><span class="badge bg-green">Task 03</span> Output Escaped</h2>
        <p style="color: #bdc3c7; font-size: 14px;">The browser treated your input as text, not executable HTML/JS code.</p>
        
        <p style="margin-bottom: 5px; color: #bdc3c7;">Displayed Output:</p>
        <div class="result-box">
            <?php echo esc($user_input); ?>
        </div>

        <a href="form.php" class="btn-back">← Test Form Again</a>
    </div>

</body>
</html>