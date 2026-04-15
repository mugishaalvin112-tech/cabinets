<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "babys_primary_school";

$conn = new mysqli($host, $user, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
