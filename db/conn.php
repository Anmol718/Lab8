<?php
$conn = new mysqli("localhost", "root", "", "client");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
