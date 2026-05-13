<?php
date_default_timezone_set("Asia/Ho_Chi_Minh");

$page = basename($_SERVER['PHP_SELF']);

require_once 'config/connect.php';

/* =========================
   LẤY ĐƠN HÀNG
========================= */

$result = $conn->query("
    SELECT * FROM donhang
    ORDER BY id DESC
");

$orders = [];

while($row = $result->fetch_assoc()){

    $items = [];

    $ct = $conn->query("
        SELECT * FROM chitietdonhang
        WHERE idDonHang = {$row['id']}
    ");

    while($i = $ct->fetch_assoc()){

        $items[] = [
    "name"   => $i['TenMonAn'],
    "qty"    => $i['SoLuong'],
    "price"  => $i['DonGia'],
    "status" => $row['TrangThai']
];
    }

    $orders[] = [
        "id"    => $row['id'],
        "table" => "Bàn ".$row['idBan'],
        "time"  => date("H:i", strtotime($row['NgayGio'])),
        "date"  => date("Y-m-d", strtotime($row['NgayGio'])),
        "items" => $items
    ];
}
?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>Restaurant Luxury</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
font-family:'Segoe UI';
background:#f4f1ec;
color:#333;
}

/* ================= NAVBAR ================= */

.topbar{
background:white;
padding:14px 30px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 2px 10px rgba(0,0,0,0.06);
position:sticky;
top:0;
z-index:999;
}

.menu{
display:flex;
gap:25px;
flex-wrap:wrap;
}

.menu a{
text-decoration:none;
font-weight:600;
color:#666;
padding-bottom:6px;
transition:0.3s;
}

.menu a:hover{
color:#d4a373;
}

.menu a.active{
color:#d4a373;
border-bottom:3px solid #d4a373;
}

/* ================= HEADER ================= */

.header{
display:flex;
justify-content:space-between;
align-items:center;
padding:30px;
flex-wrap:wrap;
gap:20px;
}

.logo{
display:flex;
align-items:center;
gap:15px;
}

.logo i{
font-size:38px;
color:#d4a373;
}

.logo h1{
font-size:34px;
color:#5a3d2b;
}

.logo p{
font-size:14px;
color:#777;
margin-top:5px;
}

.clock-box{
background:white;
padding:12px 20px;
border-radius:16px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
font-weight:600;
}

/* ================= BOX ================= */

.box{
margin:20px 30px;
background:
linear-gradient(135deg,#4b2e23,#6b4226);
border-radius:28px;
padding:28px;
box-shadow:0 10px 25px rgba(0,0,0,0.15);
color:white;
}

.box h2{
display:flex;
align-items:center;
gap:10px;
color:#ffd27f;
margin-bottom:18px;
font-size:28px;
}

/* ================= NOTIFY ================= */

.notify-grid{
display:grid;
grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
gap:18px;
margin-top:20px;
}

.notify-card{
background:rgba(255,255,255,0.12);
padding:20px;
border-radius:20px;
backdrop-filter:blur(5px);
}

.notify-card i{
font-size:30px;
margin-bottom:15px;
color:#ffd27f;
}

.notify-card h3{
font-size:18px;
margin-bottom:8px;
}

/* ================= FILTER ================= */

.filter{
display:flex;
gap:12px;
flex-wrap:wrap;
margin-bottom:25px;
}

.filter input,
.filter select,
.filter button{
padding:13px 16px;
border:none;
border-radius:14px;
font-size:14px;
}

.filter button{
background:#f4b04f;
color:white;
font-weight:bold;
cursor:pointer;
transition:0.3s;
}

.filter button:hover{
transform:translateY(-2px);
}

/* ================= REVENUE ================= */

.revenue-layout{
display:grid;
grid-template-columns:1.2fr 0.8fr;
gap:22px;
}

.left-panel,
.right-panel{
background:#eef2f7;
padding:22px;
border-radius:24px;
}

/* FIX WHITE TEXT */

.left-panel,
.right-panel,
.left-panel *,
.right-panel *{
color:#333 !important;
}

.left-panel .panel-title,
.right-panel .panel-title{
color:#5a3d2b !important;
}

/* ================= PANEL ================= */

.panel-title{
display:flex;
align-items:center;
gap:10px;
font-size:22px;
font-weight:bold;
margin-bottom:20px;
color:#5a3d2b;
}

/* ================= TABLE ================= */

.table-wrap{
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
background:white;
border-radius:18px;
overflow:hidden;
}

th{
background:#f3e2c7;
color:#5a3d2b !important;
padding:15px;
font-size:15px;
}

td{
padding:14px;
text-align:center;
border-bottom:1px solid #eee;
font-size:14px;
color:#333 !important;
}

.order-row{
transition:0.3s;
cursor:pointer;
}

.order-row:hover{
background:#fff2dd;
}

.total{
font-weight:bold;
color:#16a34a !important;
}

.paid{
color:#16a34a !important;
font-weight:bold;
}

.unpaid{
color:#dc2626 !important;
font-weight:bold;
}

/* ================= DETAIL ================= */

.detail-card{
background:white;
padding:18px;
border-radius:18px;
margin-bottom:16px;
box-shadow:0 4px 14px rgba(0,0,0,0.08);
border-left:5px solid #d4a373;
transition:0.3s;
}

.detail-card:hover{
transform:translateY(-2px);
box-shadow:0 8px 18px rgba(0,0,0,0.12);
}

.empty-box{
text-align:center;
margin-top:120px;
color:#777 !important;
}

.empty-box i{
font-size:70px;
margin-bottom:15px;
color:#8b5e3c !important;
}

/* ================= BUTTON ================= */

.right-actions{
display:flex;
justify-content:center;
gap:15px;
flex-wrap:wrap;
margin-top:20px;
}

.action-btn{
border:none;
padding:14px 22px;
border-radius:16px;
cursor:pointer;
font-size:15px;
font-weight:bold;
color:white !important;
transition:0.3s;
}

.action-btn:hover{
transform:translateY(-2px);
}

.print-action{
background:
linear-gradient(135deg,#5a3d2b,#8b5e3c);
}

.update-action{
background:
linear-gradient(135deg,#27ae60,#2ecc71);
}

.pay-action{
background:
linear-gradient(135deg,#d35400,#f39c12);
}

/* ================= FOOTER ================= */

.footer-note{
margin-top:25px;
text-align:center;
color:#eee;
font-size:15px;
line-height:1.8;
}

/* ================= HIDDEN ================= */

.detail-box{
display:none;
}

/* ================= RESPONSIVE ================= */

@media(max-width:1000px){

.revenue-layout{
grid-template-columns:1fr;
}

.header{
flex-direction:column;
align-items:flex-start;
}
}

</style>
</head>

<body>

<!-- ================= TOPBAR ================= -->

<div class="topbar">

<div class="menu">

<a href="tables.php"
class="<?= $page=='tables.php'?'active':'' ?>">
Tables
</a>

<a href="waiting line.php"
class="<?= $page=='waiting line.php'?'active':'' ?>">
Waiting Line
</a>

<a href="revenue.php"
class="<?= $page=='revenue.php'?'active':'' ?>">
Revenue
</a>

<a href="dashboard.php"
class="<?= $page=='dashboard.php'?'active':'' ?>">
Dashboard
</a>

<a href="employees.php"
class="<?= $page=='employees.php'?'active':'' ?>">
Employees
</a>

</div>

</div>

<!-- ================= HEADER ================= -->

<div class="header">

<div class="logo">

<i class="fa-solid fa-utensils"></i>

<div>

<h1>Restaurant Luxury</h1>

<p>Fine Dining • Premium Experience</p>

</div>

</div>

<div class="clock-box">

<i class="fa-solid fa-clock"></i>

<span id="clock"></span>

|

<i class="fa-solid fa-user"></i>

Admin

</div>

</div>

<!-- ================= NOTIFY ================= -->

<div class="box">

<h2>

<i class="fa-solid fa-bell"></i>

Thông báo hệ thống

</h2>

<div class="notify-grid">

<div class="notify-card">

<i class="fa-solid fa-fire-burner"></i>

<h3 id="doing">
0 món đang làm
</h3>

<p>Nhà bếp đang xử lý món ăn</p>

</div>

<div class="notify-card">

<i class="fa-solid fa-circle-check"></i>

<h3 id="done">
0 món hoàn thành
</h3>

<p>Sẵn sàng phục vụ khách</p>

</div>

<div class="notify-card">

<i class="fa-solid fa-wallet"></i>

<h3>Hệ thống ổn định</h3>

<p>Restaurant Luxury đang hoạt động</p>

</div>

</div>

</div>

<!-- ================= REVENUE ================= -->

<div class="box">

<h2>

<i class="fa-solid fa-chart-line"></i>

Revenue Dashboard

</h2>

<div class="filter">

<input type="date"
id="dateFilter"
value="<?= date('Y-m-d') ?>">

<select id="statusFilter">

<option value="all">
Tất cả đơn hàng
</option>

<option value="paid">
Đã thanh toán
</option>

<option value="unpaid">
Chưa thanh toán
</option>

</select>

<button onclick="filterTable()">

<i class="fa-solid fa-filter"></i>

Lọc

</button>

</div>

<div class="revenue-layout">

<!-- ================= LEFT ================= -->

<div class="left-panel">

<div class="panel-title">

<i class="fa-solid fa-clipboard-list"></i>

Danh sách đơn hàng

</div>

<div class="table-wrap">

<table id="orderTable">

<tr>

<th>Chọn</th>
<th>ID</th>
<th>Ngày/Giờ</th>
<th>Bàn</th>
<th>Tổng Tiền</th>
<th>Trạng thái</th>

</tr>

<?php foreach($orders as $o): ?>

<tr
class="order-row"
onclick="showDetail('<?= $o['id'] ?>')"
data-id="<?= $o['id'] ?>"
data-paid="unpaid"
data-date="<?= $o['date'] ?>">

<td>

<input
type="checkbox"
class="bill-check"
value="<?= $o['id'] ?>">

</td>

<td>#<?= $o['id'] ?></td>

<td>

<?= $o['date'] ?>

<br>

<?= $o['time'] ?>

</td>

<td><?= $o['table'] ?></td>

<td class="total">
0 đ
</td>

<td class="status unpaid">
❌ Chưa thanh toán
</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</div>

<!-- ================= RIGHT ================= -->

<div class="right-panel">

<div>

<div class="panel-title">

<i class="fa-solid fa-receipt"></i>

Chi tiết đơn hàng

</div>

<div id="detailBox">

<div class="empty-box">

<i class="fa-solid fa-bowl-food"></i>

<p>
Chọn đơn hàng để xem chi tiết
</p>

</div>

</div>

</div>

<div class="right-actions">

<button
class="action-btn print-action"
onclick="printCurrentBill()">

🖨 In HD

</button>

<button
class="action-btn update-action"
onclick="updateCurrentOrder()">

✔ Cập Nhật

</button>

<button
class="action-btn pay-action"
onclick="paySelectedTables()">

<i class="fa-solid fa-cash-register"></i>

Thanh toán chung

</button>

</div>

</div>

</div>

<div class="footer-note">

</div>

</div>

<!-- ================= DETAIL TABLE ================= -->

<div class="detail-box">

<table id="detailTable">

<?php foreach($orders as $o): ?>
<?php foreach($o['items'] as $it): ?>

<tr data-id="<?= $o['id'] ?>">

<td><?= $o['id'] ?></td>

<td><?= $it['name'] ?></td>

<td class="qty">
<?= $it['qty'] ?>
</td>

<td class="price"
data-price="<?= $it['price'] ?>">

<?= number_format($it['price']) ?> đ

</td>

<td>

<?php

$status = $it['status'];

if($status == 0){

    echo "
    <span style='
    color:#f39c12;
    font-weight:bold;
    '>
    Đang chờ
    </span>";

}
else if($status == 1){

    echo "
    <span style='
    color:#3498db;
    font-weight:bold;
    '>
    Đang làm
    </span>";

}
else if($status == 2){

    echo "
    <span style='
    color:#27ae60;
    font-weight:bold;
    '>
    Hoàn thành
    </span>";

}
else{

    echo "
    <span style='
    color:#e74c3c;
    font-weight:bold;
    '>
    Hủy
    </span>";
}
?>

</td>

</tr>

<?php endforeach; ?>
<?php endforeach; ?>

</table>

</div>

<script>

/* ================= CLOCK ================= */

setInterval(()=>{

document.getElementById("clock")
.innerText =
new Date().toLocaleTimeString();

},1000);

/* ================= NOTIFY ================= */

function updateNotify(){

let doing = 0;
let done = 0;

document.querySelectorAll(
"#detailTable tr"
).forEach(r=>{

let text = r.innerText;

if(text.includes("Đang làm")){
doing++;
}

if(text.includes("Hoàn thành")){
done++;
}

});

document.getElementById("doing")
.innerText =
doing + " món đang làm";

document.getElementById("done")
.innerText =
done + " món hoàn thành";
}

updateNotify();


/* ================= UPDATE ORDER ================= */

function updateOrder(id){

let allDone = true;

document.querySelectorAll(
`#detailTable tr[data-id='${id}']`
).forEach(r=>{

let text = r.innerText;

if(!text.includes("Hoàn thành")){
allDone = false;
}

});

let row = document.querySelector(
`#orderTable tr[data-id='${id}']`
);

let cell = row.querySelector(".status");

let totalCell = row.querySelector(".total");

if(allDone){

cell.className = "status paid";

cell.innerHTML =
"✔ Đã thanh toán";

row.dataset.paid = "paid";

/* TOTAL */

let total = 0;

document.querySelectorAll(
`#detailTable tr[data-id='${id}']`
).forEach(r=>{

let qty = parseInt(
r.querySelector(".qty").innerText
);

let price = parseInt(
r.querySelector(".price")
.dataset.price
);

total += qty * price;

});

totalCell.innerText =
total.toLocaleString() + " đ";

}else{

cell.className = "status unpaid";

cell.innerHTML =
"❌ Chưa thanh toán";

row.dataset.paid = "unpaid";

totalCell.innerText = "0 đ";
}
}

/* ================= FILTER ================= */

function filterTable(){

let date =
document.getElementById("dateFilter").value;

let status =
document.getElementById("statusFilter").value;

document.querySelectorAll(
"#orderTable tr"
).forEach((r,i)=>{

if(i===0) return;

let show = true;

if(date && r.dataset.date !== date)
show = false;

if(status==="paid"
&& r.dataset.paid !== "paid")
show = false;

if(status==="unpaid"
&& r.dataset.paid !== "unpaid")
show = false;

r.style.display = show ? "" : "none";
});
}

/* ================= DETAIL ================= */

let currentOrderId = null;

function showDetail(id){

currentOrderId = id;

let html = "";

let stt = 1;

document.querySelectorAll(
`#detailTable tr[data-id='${id}']`
).forEach(r=>{

let orderId =
r.children[0].innerText;

let name =
r.children[1].innerText;

let qty =
r.querySelector(".qty").innerText;

let price =
r.querySelector(".price").innerText;

let status =
r.children[4].innerText.trim();

/* ================= STATUS ================= */

let statusColor = "#f39c12";

let statusIcon =
'<i class="fa-solid fa-fire-flame-curved"></i>';

if(status.includes("Hoàn thành")){

statusColor = "#27ae60";

statusIcon =
'<i class="fa-solid fa-circle-check"></i>';
}

if(status.includes("Hủy")){

statusColor = "#e74c3c";

statusIcon =
'<i class="fa-solid fa-circle-xmark"></i>';
}

/* ================= FOOD ICON ================= */

let foodIcon =
'<i class="fa-solid fa-utensils"></i>';

if(name.toLowerCase().includes("salad")){
foodIcon =
'<i class="fa-solid fa-leaf"></i>';
}

if(name.toLowerCase().includes("bò")){
foodIcon =
'<i class="fa-solid fa-drumstick-bite"></i>';
}

if(name.toLowerCase().includes("gà")){
foodIcon =
'<i class="fa-solid fa-drumstick-bite"></i>';
}

if(name.toLowerCase().includes("tôm")){
foodIcon =
'<i class="fa-solid fa-shrimp"></i>';
}

if(name.toLowerCase().includes("cá")){
foodIcon =
'<i class="fa-solid fa-fish"></i>';
}

if(name.toLowerCase().includes("soup")){
foodIcon =
'<i class="fa-solid fa-bowl-food"></i>';
}

/* ================= HTML ================= */

html += `

<div class="detail-card">

<div style="
display:flex;
justify-content:space-between;
align-items:center;
margin-bottom:18px;
flex-wrap:wrap;
gap:12px;
">

<div style="
display:flex;
align-items:center;
gap:14px;
">

<div style="
width:52px;
height:52px;
border-radius:16px;
background:
linear-gradient(135deg,#f39c12,#f1c40f);
display:flex;
align-items:center;
justify-content:center;
color:white;
font-size:20px;
box-shadow:0 6px 14px rgba(0,0,0,0.15);
">

${foodIcon}

</div>

<div>

<div style="
font-size:18px;
font-weight:700;
color:#5a3d2b;
">

${name}

</div>

<div style="
font-size:13px;
color:#999;
margin-top:4px;
">

Restaurant Luxury Food

</div>

</div>

</div>

<div style="
background:${statusColor};
color:white;
padding:9px 16px;
border-radius:30px;
font-size:13px;
font-weight:bold;
display:flex;
align-items:center;
gap:8px;
box-shadow:0 4px 10px rgba(0,0,0,0.12);
">

${statusIcon}

${status}

</div>

</div>

<div style="
display:grid;
grid-template-columns:1fr 1fr;
gap:15px;
background:#faf7f3;
padding:16px;
border-radius:16px;
font-size:15px;
">

<div>

<b>
<i class="fa-solid fa-hashtag"></i>
ID:
</b>

#${orderId}

</div>

<div>

<b>
<i class="fa-solid fa-list-ol"></i>
STT:
</b>

${stt++}

</div>

<div>

<b>
<i class="fa-solid fa-layer-group"></i>
Số lượng:
</b>

${qty}

</div>

<div>

<b>
<i class="fa-solid fa-money-bill-wave"></i>
Đơn giá:
</b>

${price}

</div>

</div>

</div>

`;

});

document.getElementById(
"detailBox"
).innerHTML = html;
}
/* ================= PRINT ================= */

function printBill(id){

let row = document.querySelector(
`#orderTable tr[data-id='${id}']`
);

if(row.dataset.paid !== "paid"){

alert(
"❌ Đơn chưa thanh toán nên không thể in bill"
);

return;
}

window.open(
"print_bill.php?id=" + id,
"_blank"
);
}

function printCurrentBill(){

if(!currentOrderId){

alert("Chọn đơn hàng trước");

return;
}

printBill(currentOrderId);
}

/* ================= UPDATE ================= */

function updateCurrentOrder(){

if(!currentOrderId){

alert("Chọn đơn hàng trước");

return;
}

updateOrder(currentOrderId);

alert("✔ Đã cập nhật");
}

/* ================= PAY ALL ================= */

function paySelectedTables(){

let ids = [];

document.querySelectorAll(
".bill-check:checked"
).forEach(c=>{

ids.push(c.value);

});

if(ids.length===0){

alert(
"❌ Hãy chọn bàn cần thanh toán"
);

return;
}

for(let id of ids){

let row = document.querySelector(
`#orderTable tr[data-id='${id}']`
);

if(row.dataset.paid !== "paid"){

alert(
"❌ Có bàn chưa hoàn thành thanh toán"
);

return;
}
}

window.open(
"print_bill.php?ids=" + ids.join(","),
"_blank"
);
}

/* ================= AUTO UPDATE ================= */

document.querySelectorAll(
"#orderTable tr"
).forEach((r,i)=>{

    if(i===0) return;

    updateOrder(r.dataset.id);

});

updateNotify();

</script>

</body>
</html>