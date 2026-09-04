<?php
$host = "localhost";
$username = "root";
$password = "";
$database = "myshop";

// Create connection
//$conn = new mysqli($host, $username, $password, $database);
$conn = new mysqli('127.0.0.1:3307', 'root', '', 'myshop');

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
// echo "Connected successfully"; // optional for testing
?>
