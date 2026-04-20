<?php
date_default_timezone_set("Asia/Ho_Chi_Minh");

$orders = [
    ["id"=>"01","table"=>"Bàn 1","time"=>date("H:i"),"status"=>"Đang làm","paid"=>false,"date"=>date("Y-m-d"),"items"=>["Heineken x2","Coca x1"]],
    ["id"=>"02","table"=>"Bàn 2","time"=>date("H:i", strtotime("-30 minutes")),"status"=>"Hoàn thành","paid"=>true,"date"=>date("Y-m-d"),"items"=>["Tiger x3"]],
    ["id"=>"03","table"=>"Bàn 3","time"=>date("H:i", strtotime("-1 hour")),"status"=>"Đang làm","paid"=>false,"date"=>date("Y-m-d"),"items"=>["Pepsi x2"]],
];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Restaurant Luxury</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

.page{
    display:none;
}

/* ===== BODY ===== */
body{
    font-family:Segoe UI;
    background:#f7f3ef;
    margin:0;
    padding:20px;
}

/* ===== TITLE ===== */
h1{
    text-align:center;
    color:#3b2a24;
}

#clock{
    text-align:center;
    color:#7a5c3a;
    margin-bottom:20px;
}

/* ===== BOX ===== */
.box{
    background:linear-gradient(135deg,#3b2a24,#5a3d2b);
    border-radius:20px;
    padding:20px;
    margin-bottom:25px;
    color:white;
}

.box h2{
    color:#f4c542;
}

/* ===== FILTER ===== */
.filter{
    display:flex;
    gap:10px;
    align-items:center;
    margin-bottom:15px;
}

.filter input,
.filter select{
    padding:8px 12px;
    border-radius:20px;
    border:none;
    background:#f5e6d3;
    color:#3b2a24;
}

/* ===== TABLE ===== */
table{
    width:100%;
    border-collapse:collapse;
    background:#fffaf5;
    border-radius:15px;
    overflow:hidden;
}

.box table{
    color:#333;
}

th{
    background:#f5e6d3;
    color:#5a3d2b;
    padding:12px;
}

td{
    padding:12px;
    text-align:center;
    color:#333;
}

tr:hover{
    background:#fdf2e3;
}

/* ===== STATUS ===== */
.unpaid{
    color:#d35400;
    font-weight:bold;
}

.paid{
    color:#27ae60;
    font-weight:bold;
}

/* ===== BUTTON ===== */
button{
    padding:6px 14px;
    border:none;
    border-radius:20px;
    cursor:pointer;
}

.pay{
    background:#f4c542;
    color:#3b2a24;
}

.update{
    background:#5a3d2b;
    color:white;
}

.print{
    background:#c19a6b;
    color:white;
}

button:hover{
    opacity:0.85;
}

select{
    padding:5px 10px;
    border-radius:8px;
}

i{
    margin-right:5px;
}

/* ===== TOPBAR ===== */
.topbar{
    display:flex;
    align-items:center;
    justify-content:flex-start;
    gap:25px;
    background:#ffffff;
    padding:10px 20px;
    border-bottom:1px solid #ddd;
    font-size:16px;
    position:sticky;
    top:0;
    z-index:999;
}

.topbar span{
    cursor:pointer;
    color:#444;
}

.topbar span:hover{
    color:#f4c542;
}

.topbar .active{
    color:#f4c542;
    font-weight:bold;
    border-bottom:2px solid #f4c542;
}

.topbar .right{
    margin-left:auto;
}

.menu a {
    margin-right: 20px;
    text-decoration: none;
    color: #333;
    font-weight: 600;
    transition: 0.2s;
}

.menu a:hover {
    color: orange;
}

.topbar-right {
    color: #666;
    font-size: 14px;
}

.menu a.active {
    color: orange;
    border-bottom: 2px solid orange;
}

.page{
    display:none;
}

</style>
</head>

<body>
<!-- TOPBAR -->
<div class="topbar">
    <div class="menu">
       <a href="tables.php">Tables</a>
       <a href="Waiting line.php">Waiting line</a>
       <a href="revenue.php" class="active">Revenue</a>
       <a href="employees.php">Employees</a>
    </div>

    <div class="right">
        <span id="topClock"></span> | Admin
    </div>
</div>
<div class="container"></div>

<div id="orders" class="page"></div>

<h1><i class="fa-solid fa-utensils"></i> Restaurant Luxury</h1>
<p id="clock"></p>

<div class="box">
    <h2><i class="fa-solid fa-bell"></i> Thông báo hệ thống</h2>
    <div id="notifyBox"></div>
</div>

<!-- ===== BẢNG 1 ===== -->
<div class="box">
<h2><i class="fa-solid fa-credit-card"></i> Quản lý thanh toán</h2>

<div class="filter">
<input type="date" id="filterDate" value="<?= date('Y-m-d') ?>">

<select id="filterStatus">
<option value="unpaid">Chưa thanh toán</option>
<option value="paid">Đã thanh toán</option>
<option value="all">Tất cả</option>
</select>

<button onclick="filterOrders()">
<i class="fa-solid fa-filter"></i> Lọc
</button>
</div>

<table id="orderTable">
<tr>
<th>ID</th>
<th>Bàn</th>
<th>Thời gian</th>
<th>Trạng thái</th>
<th>Thanh toán</th>
<th>Hành động</th>
</tr>

<?php foreach($orders as $o): ?>
<tr data-date="<?= $o['date'] ?>" data-paid="<?= $o['paid']?'paid':'unpaid' ?>">

<td><?= $o['id'] ?></td>
<td><?= $o['table'] ?></td>
<td><?= $o['time'] ?></td>
<td><?= $o['status'] ?></td>

<td class="<?= $o['paid']?'paid':'unpaid' ?>">
<?= $o['paid']
? "<i class='fa-solid fa-circle-check'></i> Đã thanh toán"
: "<i class='fa-solid fa-circle-xmark'></i> Chưa thanh toán" ?>
</td>

<td>
<?php if(!$o['paid']): ?>
<button class="pay" onclick="payOrder(this)">
<i class="fa-solid fa-money-bill-wave"></i> Thanh toán
</button>
<?php else: ?>✔<?php endif; ?>
</td>

</tr>
<?php endforeach; ?>
</table>
</div>

<!-- ===== BẢNG 2 ===== -->
<div class="box">
<h2><i class="fa-solid fa-clipboard-list"></i> Chi tiết đơn hàng</h2>

<table>
<tr>
<th>ID</th>
<th>Bàn</th>
<th>Món</th>
<th>Trạng thái</th>
<th>Hành động</th>
</tr>

<?php foreach($orders as $o): ?>
<tr>
<td><?= $o['id'] ?></td>
<td><?= $o['table'] ?></td>

<td>
<?php foreach($o['items'] as $item){
    echo $item."<br>";
} ?>
</td>

<td>
<select>
<option <?= $o['status']=="Đang làm"?"selected":"" ?>>Đang làm</option>
<option <?= $o['status']=="Hoàn thành"?"selected":"" ?>>Hoàn thành</option>
<option>Hủy</option>
</select>
</td>

<td>
<button class="update" onclick="updateStatus(this)">
<i class="fa-solid fa-pen"></i> Cập nhật
</button>

<button class="print" onclick="printBill()">
<i class="fa-solid fa-print"></i> In hóa đơn
</button>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>
</div>

<div id="revenue" class="page" style="display:none;">
    <h1>📊 Revenue</h1>
</div>

<div id="staff" class="page" style="display:none;">
<h1>👨‍🍳 Employees</h1>
</div>

<div id="dashboard" class="page" style="display:none;">
    <h1>🏠 Dashboard</h1>
</div>

<script>

/* CLOCK */
setInterval(()=>{
    let now=new Date();
    document.getElementById("clock").innerHTML=
    "<i class='fa-solid fa-clock'></i> "+now.toLocaleString();
},1000);

/* THANH TOÁN */
function payOrder(btn){
    let row=btn.closest("tr");
    let status=row.children[4];

    status.innerHTML="<i class='fa-solid fa-circle-check'></i> Đã thanh toán";
    status.className="paid";

    row.dataset.paid="paid";
    row.dataset.date=new Date().toISOString().split("T")[0];

    document.getElementById("filterStatus").value="paid";

    filterOrders();
    btn.remove();
}

/* FILTER */
function filterOrders(){
    let date=document.getElementById("filterDate").value;
    let status=document.getElementById("filterStatus").value;

    document.querySelectorAll("#orderTable tr").forEach((row,i)=>{
        if(i===0)return;

        let show=true;

        if(date && row.dataset.date!==date) show=false;
        if(status==="paid" && row.dataset.paid!=="paid") show=false;
        if(status==="unpaid" && row.dataset.paid!=="unpaid") show=false;

        row.style.display=show?"":"none";
    });
}

/* UPDATE */
function updateStatus(btn){
    alert("✔ Đã cập nhật");
}

/* PRINT */
function printBill(){
    alert("🧾 In hóa đơn thành công");
}

/* AJAX */
function loadNotifications(){

    fetch("notification.php") // đường dẫn tới file PHP
    .then(response => response.json())
    .then(data => {

        let html = "";

        data.forEach(n => {
    html += `
    <div onclick="handleClick(\`${n.message}\`)"
         style="padding:10px;border-bottom:1px solid #ddd;cursor:pointer;">
        🔔 ${n.message}
        <b style="color:#f4c542;">(${n.status})</b>
    </div>
`;
});

        document.getElementById("notifyBox").innerHTML = html;
    });
}

// 🔥 chạy mỗi 3 giây
setInterval(loadNotifications, 3000);

// chạy ngay khi mở trang
loadNotifications();

function handleClick(msg){
    alert("Bạn vừa click: " + msg);
}

function showPage(page, el){

    // Ẩn tất cả page
    document.querySelectorAll(".page").forEach(p=>{
        p.style.display = "none";
    });

    // Hiện page cần
    let target = document.getElementById(page);
    if(target){
        target.style.display = "block";
    }

    // Reset active tất cả tab (an toàn hơn)
    document.querySelectorAll(".menu span").forEach(tab=>{
        tab.classList.remove("active");
    });

    // Active tab đang click
    if(el){
        el.classList.add("active");
    }
}
showPage('orders', document.querySelector('.topbar span'));
</script>

</body>
</html>
