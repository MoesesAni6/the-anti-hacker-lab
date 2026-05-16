<?php
session_start();
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>The Anti-Hacker Lab - Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="lab-card border-orange">
        <h2 class="lab-header text-orange"><span class="badge bg-orange">Task 02</span> Add CSRF Token</h2>
        <p style="color: #8c9eff; font-size: 14px;">Objective: Secure this form against CSRF attacks.</p>
        
        <form action="submit.php" method="POST">
            
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <div class="form-group">
                <label for="user_input">Enter Username / Text:</label>
                <input type="text" name="user_input" id="user_input" placeholder="Enter your Username" required>
            </div>
            
            <button type="submit" class="btn-orange">Submit Secure Form</button>
        </form>
    </div>

</body>
</html>