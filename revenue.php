<?php
date_default_timezone_set("Asia/Ho_Chi_Minh");
$page = basename($_SERVER['PHP_SELF']);

$orders = [
["id"=>"01","table"=>"Bàn 1","time"=>"11:44","date"=>date("Y-m-d"),
"items"=>[
["name"=>"Heineken","qty"=>2,"price"=>20000],
["name"=>"Coca","qty"=>1,"price"=>15000]
]],
["id"=>"02","table"=>"Bàn 2","time"=>"11:14","date"=>date("Y-m-d"),
"items"=>[
["name"=>"Tiger","qty"=>3,"price"=>18000]
]],
["id"=>"03","table"=>"Bàn 3","time"=>"10:44","date"=>date("Y-m-d"),
"items"=>[
["name"=>"Pepsi","qty"=>2,"price"=>12000]
]],
];
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Restaurant Luxury</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{font-family:Segoe UI;background:#f5f1ec;margin:0}

/* GIỮ NGUYÊN STYLE */
.topbar{
display:flex;justify-content:space-between;
padding:10px 20px;background:#fff;border-bottom:1px solid #ccc;
}
.menu a{
margin-right:25px;text-decoration:none;color:#666;font-weight:600;
}
.menu a.active{
color:#f4b04f;border-bottom:3px solid #f4b04f;
}

.header{
display:flex;justify-content:center;align-items:center;
position:relative;padding:15px;
}
.header h1{
color:#5a3d2b;margin:0;font-size:28px;
}
.clock-box{
position:absolute;right:20px;top:50%;
transform:translateY(-50%);
background:#fff;padding:8px 15px;border-radius:20px;
box-shadow:0 2px 5px rgba(0,0,0,0.1);
}

.box{
margin:20px;
background:linear-gradient(135deg,#4b2e23,#6b4226);
border-radius:20px;padding:15px;color:white;
}
.box h2{color:#ffd27f}

/* FILTER */
.filter{
display:flex;gap:10px;margin:10px 0;
}
.filter input,.filter select{
padding:8px;border-radius:10px;border:none;
}

/* TABLE */
table{
width:100%;background:#fffaf5;border-radius:12px;
overflow:hidden;
}
th{
background:#f3e2c7;color:#5a3d2b;padding:10px;
}
td{
padding:10px;text-align:center;color:#333;
}

/* STATUS */
.paid{color:#27ae60;font-weight:bold}
.unpaid{color:#c0392b;font-weight:bold}

/* BUTTON */
.action-group{
display:flex;
justify-content:center;
gap:8px;
}
.btn{
width:36px;height:36px;border:none;border-radius:10px;cursor:pointer;
}
.btn.update{background:#5a3d2b;color:white}
.btn.print{background:#c19a6b;color:white}
</style>
</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
<div class="menu">
<a href="tables.php" class="<?= $page=='tables.php'?'active':'' ?>">Tables</a>
<a href="Waiting_line.php" class="<?= $page=='Waiting_line.php'?'active':'' ?>">Waiting Line</a>
<a href="employees.php" class="<?= $page=='employees.php'?'active':'' ?>">Employees</a>
<a href="revenue.php" class="<?= $page=='revenue.php'?'active':'' ?>">Revenue</a>
</div>
</div>

<!-- HEADER -->
<div class="header">
<h1><i class="fa-solid fa-utensils"></i> Restaurant Luxury</h1>
<div class="clock-box">
<i class="fa-solid fa-clock"></i> <span id="clock"></span> |
<i class="fa-solid fa-user"></i> Admin
</div>
</div>

<!-- 🔔 THÔNG BÁO (GIỮ NGUYÊN) -->
<div class="box">
<h2><i class="fa-solid fa-bell"></i> Thông báo hệ thống</h2>
<p id="doing">🔔 Đang làm món: 0</p>
<p id="done">🔔 Đã hoàn thành món: 0</p>
<p>🔔 Hệ thống sẵn sàng</p>
</div>

<!-- 💰 TABLE -->
<div class="box">
<h2><i class="fa-solid fa-wallet"></i> Quản lý thanh toán</h2>

<!-- 🔥 FILTER THÊM -->
<div class="filter">
<input type="date" id="dateFilter" value="<?= date('Y-m-d') ?>">
<select id="statusFilter">
<option value="all">Tất cả</option>
<option value="paid">Đã thanh toán</option>
<option value="unpaid">Chưa thanh toán</option>
</select>
<button onclick="filterTable()">Lọc</button>
</div>

<table id="orderTable">
<tr>
<th>ID</th>
<th>Bàn</th>
<th>Thời gian</th>
<th>Trạng thái</th>
<th>Tổng tiền</th>
<th>Hành động</th>
</tr>

<?php foreach($orders as $o): ?>
<tr data-id="<?= $o['id'] ?>" data-paid="unpaid" data-date="<?= $o['date'] ?>">
<td><?= $o['id'] ?></td>
<td><?= $o['table'] ?></td>
<td><?= $o['time'] ?></td>

<td class="status unpaid">❌ Chưa thanh toán</td>

<td class="total">0 đ</td>

<td class="action-group">
<button class="btn update" onclick="updateOrder('<?= $o['id'] ?>')">
<i class="fa-solid fa-pen"></i>
</button>

<button class="btn print" onclick="printBill('<?= $o['id'] ?>')">
<i class="fa-solid fa-print"></i>
</button>
</td>
</tr>
<?php endforeach; ?>
</table>
</div>

<!-- DETAIL -->
<div class="box">
<h2><i class="fa-solid fa-clipboard-list"></i> Chi tiết đơn hàng</h2>

<table id="detailTable">
<tr>
<th>ID</th>
<th>Món</th>
<th>SL</th>
<th>Giá</th>
<th>Trạng thái</th>
</tr>

<?php foreach($orders as $o):
foreach($o['items'] as $it): ?>
<tr data-id="<?= $o['id'] ?>">
<td><?= $o['id'] ?></td>
<td><?= $it['name'] ?></td>
<td class="qty"><?= $it['qty'] ?></td>
<td class="price" data-price="<?= $it['price'] ?>">
<?= number_format($it['price']) ?> đ
</td>
<td>
<select onchange="recalc('<?= $o['id'] ?>'); updateNotify();">
<option>Đang làm</option>
<option>Hoàn thành</option>
<option>Hủy</option>
</select>
</td>
</tr>
<?php endforeach; endforeach; ?>
</table>
</div>

<script>
setInterval(()=>{
document.getElementById("clock").innerText=new Date().toLocaleTimeString();
},1000);

/* NOTIFY */
function updateNotify(){
let doing=0,done=0;
document.querySelectorAll("#detailTable select").forEach(s=>{
if(s.value==="Đang làm") doing++;
if(s.value==="Hoàn thành") done++;
});
document.getElementById("doing").innerText="🔔 Đang làm món: "+doing;
document.getElementById("done").innerText="🔔 Đã hoàn thành món: "+done;
}
updateNotify();

/* LOGIC */
function recalc(id){
let total=0;
document.querySelectorAll(`#detailTable tr[data-id='${id}']`).forEach(r=>{
if(r.querySelector("select").value==="Hoàn thành"){
total+=parseInt(r.querySelector(".qty").innerText)*
parseInt(r.querySelector(".price").dataset.price);
}
});
document.querySelector(`#orderTable tr[data-id='${id}'] .total`)
.innerText=total.toLocaleString()+" đ";
}

/* STATUS */
function updateOrder(id){
let allDone=true;
document.querySelectorAll(`#detailTable tr[data-id='${id}']`).forEach(r=>{
if(r.querySelector("select").value!=="Hoàn thành") allDone=false;
});

let row=document.querySelector(`#orderTable tr[data-id='${id}']`);
let cell=row.querySelector(".status");

if(allDone){
cell.className="status paid";
cell.innerHTML="✔ Đã thanh toán";
row.dataset.paid="paid";
}else{
cell.className="status unpaid";
cell.innerHTML="❌ Chưa thanh toán";
row.dataset.paid="unpaid";
}
}

/* FILTER */
function filterTable(){
let date=document.getElementById("dateFilter").value;
let status=document.getElementById("statusFilter").value;

document.querySelectorAll("#orderTable tr").forEach((r,i)=>{
if(i===0) return;

let show=true;

if(date && r.dataset.date!==date) show=false;
if(status==="paid" && r.dataset.paid!=="paid") show=false;
if(status==="unpaid" && r.dataset.paid!=="unpaid") show=false;

r.style.display=show?"":"none";
});
}

function printBill(id){
alert("🧾 In hóa đơn bàn "+id);
}
</script>

</body>
</html>