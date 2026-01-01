<?php
$servername = "localhost";
$username   = "u850330154_Vision_DB";
$password   = "Vision22DB";
$database   = "u850330154_vision";

// Create connection
$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
} else {
    echo "Database connected successfully! ✅";
}
?>
