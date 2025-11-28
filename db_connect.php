<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "myshoe_db"; // Make sure this matches your database name in phpMyAdmin

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>