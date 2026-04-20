<?php
session_start();
// If user is already logged in, send them to the dashboard
if(isset($_SESSION['user'])) {
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Form</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <h2>Login Form</h2>
        <form id="loginForm" action="auth.php" method="POST">
            <div class="form-group">
                <label>Username:</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label>Password:</label>
                <input type="password" name="password" id="password" required>
            </div>
            <div class="button-group">
                <button type="submit" name="login" class="btn-login">Login</button>
                <button type="button" class="btn-clear" onclick="clearForm('loginForm')">Clear</button>
            </div>
            <div class="link-text">
                <a href="register.php">Create New Account</a>
            </div>
        </form>
    </div>

    <script>
        // This is your JavaScript to handle the "Clear" button
        function clearForm(id) {
            document.getElementById(id).reset();
        }
    </script>
</body>
</html>