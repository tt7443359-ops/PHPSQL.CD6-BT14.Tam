<?php
$host = "localhost";
$user = "root";
$pass = "";
//Trực tiếp
$db = "phpsql_bt14_tam";

$conn = new mysqli($host, $user, $pass, $db);

$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}
?>
