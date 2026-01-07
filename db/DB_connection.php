<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "db_robux";

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("connection falied: " . $conn->connect_error);
}
?>