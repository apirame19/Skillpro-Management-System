<?php
// Start session
session_start();

// Get input
$email = $_POST['email'];
$password = $_POST['password'];

// Fixed admin credentials (you can change this)
$admin_email = "admin@skillpro.in";
$admin_password = "admin123";

// Check login
if ($email === $admin_email && $password === $admin_password) {
    // Store login state in session
    $_SESSION['admin_logged_in'] = true;

    // Redirect to admin portal
    header("Location: adminportal.php");
    exit();
} else {
    // Invalid login
    echo "<script>
            alert('Invalid email or password.');
            window.location.href = 'admin-login.html';
          </script>";
    exit();
}
?>

