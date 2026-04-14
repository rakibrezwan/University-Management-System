<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "uni");

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Make $conn available globally
$GLOBALS['conn'] = $conn;
?>