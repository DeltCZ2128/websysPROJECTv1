<?php
// Database Configuration for InfinityFree MySQL
$servername = "localhost";
$username = "your_infinityfree_username_dbusername";
$password = "your_database_password";
$database = "your_infinityfree_username_databasename";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");
?>
