<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "dacn_qlnh";

$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Kết nối thất bại: " . $conn->connect_error);
}

// Fix lỗi tiếng Việt
$conn->set_charset("utf8mb4");
?>
