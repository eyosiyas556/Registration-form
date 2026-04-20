<?php
session_start();

// If the session "user" isn't set, it means they didn't log in.
// We kick them back to the login page.
if(!isset($_SESSION['user'])) {
    header("Location: index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Welcome, <?php echo $_SESSION['user']; ?>!</h2>
        <p style="text-align: center;">You have successfully logged in using a PHP Session.</p>
        
        <div class="button-group">
            <a href="auth.php?logout=true">
                <button type="button" class="btn-clear">Logout</button>
            </a>
        </div>
    </div>
</body>
</html>