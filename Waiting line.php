<?php
require_once 'config/connect.php';

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();
}

if (
    $_SESSION['role'] != 0 &&
    $_SESSION['role'] != 1
) {

    die("Không có quyền truy cập");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Kitchen</title>

<link rel="stylesheet" href="css/waiting_line.css">

</head>

<body>

<!-- HEADER -->
<div class="header">The Line</div>

<!-- TOPBAR -->
<div class="topbar">
    <div class="menu">
        <a href="tables.php">Tables</a>
        <a class="active">Waiting Line</a>
        <a href="revenue.php">Revenue</a>
        <a href="employees.php">Employees</a>
        <a href="dashboard.php">Dashboard</a>
    </div>

    <div class="topbar-right">
        <span id="live-time">--:--:--</span> | <?php

$roles = [
    0 => 'Admin',
    1 => 'Bếp',
    2 => 'Bồi bàn'
];

echo $_SESSION['name'] .
' (' .
$roles[$_SESSION['role']] .
')';

?>
    </div>
</div>

<!-- NƠI HIỂN THỊ ĐƠN -->
<div class="filter-bar">
    <div class="filter-bar-inner">

        <button
        type="button"
        class="all-btn active"
        onclick="setStatusFilter('all', this)">
        All
        </button>

        <button
        type="button"
        class="processing-btn"
        onclick="setStatusFilter('0', this)">
        Processing
        </button>

        <button
        type="button"
        class="done-btn"
        onclick="setStatusFilter('1', this)">
        Done
        </button>

    </div>
</div>

<div class="toolbar-filter">

    <!-- DATE -->
    <input
    type="date"
    id="dateFilter">

    <!-- STATUS -->
    <select
    id="statusFilter"
    onchange="loadOrders()">

        <option value="all">
            All
        </option>

        <option value="0">
            Processing
        </option>

        <option value="1">
            Done
        </option>

    </select>

    <!-- BUTTON -->
    <button onclick="loadOrders()">
        Lọc
    </button>

</div>

<div class="container" id="orders">
    <p style="text-align:center; padding:20px;">
        Đang tải đơn...
    </p>
</div>

<!-- CLOCK -->
<script>
setInterval(() => {
    const el = document.getElementById("live-time");
    if (el) {
        const now = new Date();
        el.innerText = now.toLocaleTimeString('vi-VN');
    }
}, 1000);
</script>

<!-- có defer để tránh lỗi timing -->
<script src="js/waiting_line.js" defer></script>

</body>
</html>