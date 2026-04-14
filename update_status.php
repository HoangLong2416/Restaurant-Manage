<?php
require_once 'config/connect.php';

$id = (int)$_POST['id'];
$status = (int)$_POST['status'];

$conn->query("
    UPDATE donhang 
    SET TrangThai = $status 
    WHERE id = $id
");