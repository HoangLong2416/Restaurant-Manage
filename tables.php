<?php
$tables = [
    ["id"=>1,"status"=>"not_paid"],
    ["id"=>2,"status"=>"not_paid"],
    ["id"=>3,"status"=>"paid"],
    ["id"=>4,"status"=>"paid"],
    ["id"=>5,"status"=>"empty"],
    ["id"=>6,"status"=>"not_paid"],
    ["id"=>7,"status"=>"not_paid"],
    ["id"=>8,"status"=>"empty"],
    ["id"=>9,"status"=>"empty"],
    ["id"=>10,"status"=>"empty"],
];

$free = 0; $not_paid = 0; $paid = 0;
foreach($tables as $t){
    if($t['status']=="empty") $free++;
    if($t['status']=="not_paid") $not_paid++;
    if($t['status']=="paid") $paid++;
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Tables</title>

<style>

/* RESET */
body{
    margin:0;
    font-family:Arial;
}

/* LAYOUT */
.layout{
    display:flex;
    height:100vh;
}

/* LEFT */
.main{
    width:70%;
    background:#f5f5f5;
    display:flex;
    flex-direction:column;
}

/* TOPBAR */
.topbar {
    background: #fff;
    padding: 15px 20px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 1px solid #ddd;
    font-family: Arial, sans-serif;
}

.menu a {
    margin-right: 20px;
    text-decoration: none;
    color: #333;
    font-weight: bold;
    padding-bottom: 5px;
    transition: 0.3s;
}

.menu a.active {
    color: orange;
    border-bottom: 2px solid orange;
}

.menu a:hover {
    color: orange;
}

/* CONTENT */
.content{
    flex:1;
    padding:20px;
}

/* FLOOR */
.floor-btn button{
    padding:8px 15px;
    border:none;
    border-radius:8px;
    margin-right:10px;
    cursor:pointer;
}

.floor-btn .active{
    background:orange;
    color:white;
}

/* GRID */
.tables{
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:15px;
    margin-top:15px;
}

/* CARD */
.table{
    background:white;
    border-radius:12px;
    padding:15px;
    position:relative;
}

/* LINK phủ full card */
.table-link{
    display:block;
    width:100%;
    height:100%;
    text-decoration:none;
    color:black;
}

/* ICON tiền */
.money-icon{
    width:40px;
    height:25px;
    border-radius:6px;
    margin-bottom:10px;
    position:relative;
}

.money-icon::before{
    content:"";
    position:absolute;
    width:100%;
    height:100%;
    border:2px solid currentColor;
    border-radius:6px;
}

.money-icon::after{
    content:"";
    position:absolute;
    width:10px;
    height:10px;
    background:currentColor;
    border-radius:50%;
    top:50%;
    left:50%;
    transform:translate(-50%,-50%);
}

.money-icon.not_paid{ color:orange; }
.money-icon.paid{ color:green; }
.money-icon.empty{ color:#ccc; }

/* STATUS */
.not_paid{
    border-left:6px solid orange;
    background:#fff5e6;
}

.paid{
    border-left:6px solid green;
    background:#e8f8e8;
}

.empty{
    background:#eee;
}

/* BADGE */
.badge{
    position:absolute;
    top:10px;
    right:10px;
    padding:4px 8px;
    border-radius:8px;
    font-size:12px;
}

.badge.not_paid{
    background:orange;
    color:white;
}

.badge.paid{
    background:green;
    color:white;
}

/* BOTTOM */
.bottom{
    background:#fff;
    padding:12px 20px;
    display:flex;
    justify-content:space-between;
    border-top:1px solid #ddd;
}

.logout{
    text-decoration:none;
    color:#777;
}

.logout:hover{
    color:orange;
}

/* RIGHT */
.sidebar{
    width:30%;
    background:#2d2f36;
    color:white;
    padding:20px;
}

.notification{
    border-bottom:1px solid #555;
    padding:10px 0;
}

</style>

</head>

<body>

<div class="layout">

<!-- LEFT -->
<div class="main">

    <div class="topbar">
        <div class="menu">
            <a class="active">Tables</a>
           <a href="Waiting line.php">Waiting Line</a>
             <a href="revenue.php">Revenue</a>
            <a href="employees.php">Employees</a>
        </div>

        <div>Fri 19:05 | Admin</div>
    </div>

    <div class="content">

        <div class="floor-btn">
            <button class="active">1st Floor</button>
        </div>

        <div class="tables">

        <?php foreach($tables as $t): ?>
            <div class="table <?= $t['status'] ?>">

               <a href="orders.php?table=<?= $t['id'] ?>" class="table-link">

                    <div class="money-icon <?= $t['status'] ?>"></div>

                    <h3><?= str_pad($t['id'], 2, "0", STR_PAD_LEFT) ?></h3>

                    <?php if($t['status']=="empty"): ?>
                        <p>Empty</p>
                    <?php else: ?>
                        <p>Dine in 18:30</p>
                    <?php endif; ?>

                    <?php if($t['status']=="not_paid"): ?>
                        <span class="badge not_paid">Not Paid</span>
                    <?php elseif($t['status']=="paid"): ?>
                        <span class="badge paid">Paid</span>
                    <?php endif; ?>

                </a>

            </div>
        <?php endforeach; ?>

        </div>

    </div>

    <div class="bottom">
        <div>
            Seats: Free <?= $free ?> | Not Paid <?= $not_paid ?> | Paid <?= $paid ?>
        </div>

        <a href="login.php" class="logout">Logout</a>
    </div>

</div>

<!-- RIGHT -->
<div class="sidebar">

    <h3>Notifications</h3>

    <div class="notification">Table 01 - Món ăn đã được chuẩn bị xong</div>
    <div class="notification">Table 02 - Món ăn thêm đang được chuẩn bị</div>
    <div class="notification">Table 03 - Thanh toán thành công</div>
    <div class="notification">Table 07 - Yêu cầu thanh toán</div>

</div>

</div>

</body>
</html>