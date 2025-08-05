<?php
// Database credentials
$host = "localhost";   // Database host
$user = "root";        // Database username
$password = "";        // Database password (XAMPP default is empty)
$dbname = "techfest_db"; // Your database name

// Create connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Optional: Uncomment to debug
// echo "Database connected successfully";
?>
