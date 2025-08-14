<?php
// Database configuration
$host = "localhost";     // Change if using a different host
$username = "root";      // Your MySQL username
$password = "";          // Your MySQL password
$dbname = "employee_db"; // Database name

// Create connection
$conn = new mysqli($host, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set character set to UTF-8
$conn->set_charset("utf8");
?>
