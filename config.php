<?php
// Database configuration for local environment (phpMyAdmin/XAMPP)
$servername = "127.0.0.1";
$username = "root";
$password = "";
$dbname = "fashion_store";

// Create connection using mysqli
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database Connection failed: " . $conn->connect_error);
} 
?>


