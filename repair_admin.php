<?php
include 'config.php';

echo "<h2>Admin Account Repair</h2>";

$email = 'admin@fashionstore.com';
$password = 'admin123';
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Check if user exists
$check = $conn->query("SELECT * FROM users WHERE Email = '$email'");

if ($check->num_rows > 0) {
    // Update existing
    $sql = "UPDATE users SET Password = '$hashed_password', Role = 'admin' WHERE Email = '$email'";
    if ($conn->query($sql)) {
        echo "<p style='color:green;'>✅ Success: Admin password has been reset to <strong>admin123</strong>.</p>";
    }
} else {
    // Create new
    $sql = "INSERT INTO users (FirstName, LastName, Email, Password, Role) VALUES ('Admin', 'User', '$email', '$hashed_password', 'admin')";
    if ($conn->query($sql)) {
        echo "<p style='color:green;'>✅ Success: Admin account created with password <strong>admin123</strong>.</p>";
    }
}

echo "<p><a href='login.php'>Go to Login Page</a></p>";
?>
