<?php
require_once './db/conn.php';

$email    = $conn->real_escape_string($_POST['email']);
$address  = $conn->real_escape_string($_POST['address']);
$city     = $conn->real_escape_string($_POST['city']);
$province = $conn->real_escape_string($_POST['province']);
$postal   = $conn->real_escape_string($_POST['postal_code']);

$conn->query("INSERT INTO client_info (email, address, city, province, postalcode)
              VALUES ('$email','$address','$city','$province','$postal')");

header("Location: index.php");
exit;
?>
