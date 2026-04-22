<?php
$conn = new mysqli("localhost", "bhimsen", "password123", "voting_system");

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
