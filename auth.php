<?php
session_start();

// 1. Logic for Login
if (isset($_POST['login'])) {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    // We will use a hardcoded username/password for this test
    if ($user === "admin" && $pass === "1234") {
        $_SESSION['user'] = $user; // Starting the session
        header("Location: dashboard.php");
    } else {
        echo "<script>alert('Wrong username or password!'); window.location='index.php';</script>";
    }
}

// 2. Logic for Registration
if (isset($_POST['register'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $dept = $_POST['dept'];
    
    // Convert hobbies array to a readable string
    $hobbies = isset($_POST['hobbies']) ? implode(", ", $_POST['hobbies']) : "None";

    echo "<h2>Registration Data Received!</h2>";
    echo "Name: " . htmlspecialchars($fname) . " " . htmlspecialchars($lname) . "<br>";
    echo "Department: " . htmlspecialchars($dept) . "<br>";
    echo "Hobbies: " . htmlspecialchars($hobbies) . "<br>";
    echo "<br><a href='index.php'>Go back to Login</a>";
}

// 3. Logic for Logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: index.php");
}
?>
