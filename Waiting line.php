<?php
require_once 'config/connect.php';
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Kitchen - Waiting Line</title>

<link rel="stylesheet" href="css/waiting_line.css">

</head>

<body>

<!-- HEADER -->
<div class="header">Waiting Line</div>

<!-- TOPBAR -->
<div class="topbar">
    <div class="menu">
        <a href="tables.php">Tables</a>
        <a class="active">Waiting Line</a>
        <a href="revenue.php">Revenue</a>
        <a href="employees.php">Employees</a>
    </div>

    <div class="topbar-right">
        <span><?= date('D H:i') ?> | Admin</span>
    </div>
</div>

<!-- NƠI HIỂN THỊ ĐƠN -->
<div class="filter-bar">
    <div class="filter-bar-inner">

    <button onclick="setFilter('all')"> All</button>
    <button onclick="setFilter(0)"> Waiting</button>
    <button onclick="setFilter(1)"> Processing</button>
    <button onclick="setFilter(2)"> Done</button>
</div>

<div class="container" id="orders"></div>

    <!-- loading ban đầu -->
    <p style="text-align:center; padding:20px;">
        Đang tải đơn...
    </p>

</div>

<!-- JS REALTIME -->
<script src="js/waiting_line.js"></script>

</body>
</html>