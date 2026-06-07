
<?php

date_default_timezone_set("Asia/Ho_Chi_Minh");

$page = basename($_SERVER['PHP_SELF']);

require_once 'config/connect.php';

// ================= API REALTIME =================
if(isset($_GET['ajax'])){

    $result = $conn->query("

        SELECT
        id,
        idBan,
        TongTien,
        DaThanhToan,
        NgayGio
        FROM donhang
        ORDER BY NgayGio DESC
    ");

    $data = [];

    while($row = $result->fetch_assoc()){

        $items = [];

        $ct = $conn->query("

            SELECT
            TenMonAn,
            SoLuong,
            DonGia,
            TrangThai
            FROM chitietdonhang
            WHERE idDonHang = {$row['id']}
        ");

        while($i = $ct->fetch_assoc()){

            $items[] = $i;
        }

        $row['items'] = $items;

        $data[] = $row;
    }

    header('Content-Type: application/json');

    echo json_encode($data);

    exit;
}

/* =========================
   LẤY ĐƠN HÀNG
========================= */

$result = $conn->query("

    SELECT
    id,
    idBan,
    TongTien,
    DaThanhToan,
    NgayGio
    FROM donhang

    ORDER BY NgayGio DESC
");

$orders = [];

while($row = $result->fetch_assoc()){

    $items = [];

    $ct = $conn->query("
        SELECT
        TenMonAn,
        SoLuong,
        DonGia,
        TrangThai
        FROM chitietdonhang
        WHERE idDonHang = {$row['id']}
    ");

    while($i = $ct->fetch_assoc()){

    // lấy trạng thái từ chitietdonhang.TrangThai
    $status = (int)$i['TrangThai'];

    $items[] = [

        "name"   => $i['TenMonAn'],

        "qty"    => $i['SoLuong'],

        "price"  => $i['DonGia'],

        "status" => $status
    ];
}

    $orders[] = [

        "id"    => $row['id'],

        "table" => "Bàn ".$row['idBan'],

        "time"  => date("H:i", strtotime($row['NgayGio'])),

        "date"  => date("Y-m-d", strtotime($row['NgayGio'])),

        "items" => $items,

        "total" => $row['TongTien'],

        "paid"  => (int)$row['DaThanhToan']
    ];
}

session_start();

if (!isset($_SESSION['user_id'])) {

    header("Location: login.php");
    exit();
}

if ($_SESSION['role'] != 0) {

    die("Không có quyền truy cập");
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

.left-panel,
.right-panel,
.left-panel *,
.right-panel *{
color:#333 !important;
}

.panel-title{
display:flex;
align-items:center;
gap:10px;
font-size:22px;
font-weight:bold;
margin-bottom:20px;
color:#5a3d2b;
}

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

.detail-box{
display:none;
}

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

<a href="employees.php"
class="<?= $page=='employees.php'?'active':'' ?>">
Employees
</a>

<a href="dashboard.php"
class="<?= $page=='dashboard.php'?'active':'' ?>">
Dashboard
</a>

</div>

</div>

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

<div class="left-panel">

<div class="panel-title">

<i class="fa-solid fa-clipboard-list"></i>

Danh sách đơn hàng

</div>

<div class="table-wrap">

<table id="orderTable">

<tr>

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
data-paid="<?= $o['paid'] ? 'paid' : 'unpaid' ?>"
data-date="<?= $o['date'] ?>">

<td>#<?= $o['id'] ?></td>

<td>

<?= $o['date'] ?>

<br>

<?= $o['time'] ?>

</td>

<td><?= $o['table'] ?></td>

<td class="total">

<?= number_format($o['total']) ?> đ

</td>

<td class="status <?= $o['paid'] ? 'paid' : 'unpaid' ?>">

<?= $o['paid']
? '✔ Đã thanh toán'
: '❌ Chưa thanh toán'
?>

</td>

</tr>

<?php endforeach; ?>

</table>

</div>

</div>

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

</div>

</div>

</div>

</div>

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

<?php if($it['status'] == 0): ?>

<span style='
color:#92400e;
font-weight:bold;
'>
Đang làm
</span>

<?php else: ?>

<span style='
color:#15803d;
font-weight:bold;
'>
Hoàn thành
</span>

<?php endif; ?>

</td>

</tr>

<?php endforeach; ?>
<?php endforeach; ?>

</table>

</div>

<script>

setInterval(()=>{

document.getElementById("clock")
.innerText =
new Date().toLocaleTimeString();

},1000);

function loadRevenue(){

    fetch('revenue.php?ajax=1')

    .then(res => res.json())

    .then(data => {

        let table = `
        <tr>
            <th>ID</th>
            <th>Ngày/Giờ</th>
            <th>Bàn</th>
            <th>Tổng Tiền</th>
            <th>Trạng thái</th>
        </tr>
        `;

        data.forEach(o => {

            let paidClass =
            Number(o.DaThanhToan) === 1
            ? 'paid'
            : 'unpaid';

            let paidText =
            Number(o.DaThanhToan) === 1
            ? '✔ Đã thanh toán'
            : '❌ Chưa thanh toán';

            let date =
            new Date(o.NgayGio);

            let ngay =
            date.toISOString().split('T')[0];

            let gio =
            date.toLocaleTimeString(
                'vi-VN',
                {
                    hour:'2-digit',
                    minute:'2-digit'
                }
            );

            table += `

<tr
class="order-row"
onclick="showDetail('${o.id}')"
data-id="${o.id}"
data-paid="${paidClass}"
data-date="${ngay}"
>

<td>#${o.id}</td>

<td>
${ngay}
<br>
${gio}
</td>

<td>Bàn ${o.idBan}</td>

<td class="total">
${Number(o.TongTien).toLocaleString()} đ
</td>

<td class="status ${paidClass}">
${paidText}
</td>

</tr>
`;
        });

        document.getElementById(
            "orderTable"
        ).innerHTML = table;

    });
}
loadRevenue(); 
// realtime revenue
setInterval(() => {

    loadRevenue();

}, 1500);

function showDetail(id){

currentOrderId = id;

let html = "";

html += `

<div style="
background:#f5ebe0;
border:1px solid #d6b48a;
border-radius:18px;
padding:16px 20px;
margin-bottom:18px;
display:flex;
justify-content:space-between;
align-items:center;
flex-wrap:wrap;
gap:12px;
font-size:14px;
font-weight:600;
">

<div style="
display:flex;
gap:20px;
flex-wrap:wrap;
">

<div>
Mã đơn:
<b>#${id}</b>
</div>

<div>
Bàn:
<b>${
document.querySelector(
`#orderTable tr[data-id='${id}'] td:nth-child(3)`
)?.innerText || ''
}</b>
</div>

</div>

</div>

`;

html += `

<div style="
background:white;
border-radius:18px;
overflow:hidden;
border:1px solid #ddd;
box-shadow:0 4px 14px rgba(0,0,0,0.08);
">

<div style="
background:
linear-gradient(135deg,#d4a373,#f4b04f);
padding:14px 18px;
color:#4b2e23;
font-weight:bold;
font-size:15px;
display:flex;
align-items:center;
gap:10px;
">

<i class="fa-solid fa-table-list"></i>

DANH SÁCH ĐẶT MÓN

</div>

<div style="
display:grid;
grid-template-columns:
0.5fr 2.2fr 1.3fr 1fr 1.5fr 1.4fr;
background:#f8f5f2;
padding:14px 10px;
font-weight:bold;
font-size:14px;
border-bottom:1px solid #ddd;
text-align:center;
">

<div>STT</div>
<div>Món ăn</div>
<div>Đơn giá</div>
<div>Số lượng</div>
<div>Trạng thái</div>
<div>Thành tiền</div>

</div>

`;

fetch('revenue.php?ajax=1')

.then(res => res.json())

.then(data => {

    let order =
    data.find(o => o.id == id);

    if(!order){

        document.getElementById(
        "detailBox"
        ).innerHTML =
        "<p>Không tìm thấy đơn hàng</p>";

        return;
    }

    order.items.forEach((item,index)=>{

        let thanhTien =
        item.SoLuong * item.DonGia;

        let statusHTML = '';

        // đang làm
        if(Number(item.TrangThai) === 0){

            statusHTML = `

            <span style="
            background:#fef3c7;
            color:#92400e;
            padding:6px 12px;
            border-radius:20px;
            font-size:12px;
            font-weight:bold;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-width:90px;
            ">

            Đang làm

            </span>
            `;
        }

        // hoàn thành
        else{

            statusHTML = `

            <span style="
            background:#dcfce7;
            color:#15803d;
            padding:6px 12px;
            border-radius:20px;
            font-size:12px;
            font-weight:bold;
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-width:90px;
            ">

            Hoàn thành

            </span>
            `;
        }

        html += `

<div style="
display:grid;
grid-template-columns:
0.5fr 2fr 1fr 1fr 1.2fr 1.2fr;
padding:15px 10px;
font-size:14px;
text-align:center;
align-items:center;
background:white;
border-bottom:1px solid #eee;
">

<div>${index + 1}</div>

<div style="
font-weight:600;
color:#5a3d2b;
text-align:left;
padding-left:10px;
">

${item.TenMonAn}

</div>

<div>

${Number(item.DonGia).toLocaleString()} đ

</div>

<div>

${item.SoLuong}

</div>

<div>

${statusHTML}

</div>

<div style="
font-weight:bold;
color:#444;
">

${Number(thanhTien).toLocaleString()} đ

</div>

</div>

`;
    });

    html += `

<div style="
display:flex;
justify-content:flex-end;
padding:16px 20px;
background:#faf7f3;
font-size:16px;
font-weight:bold;
gap:20px;
">

<div>Tổng (₫):</div>

<div style="
color:#dc2626;
font-size:18px;
">

${Number(order.TongTien).toLocaleString()} đ

</div>

</div>

</div>

`;

document.getElementById(
"detailBox"
).innerHTML = html;

});

}

// realtime detail
setInterval(() => {

    if(currentOrderId){

        showDetail(currentOrderId);

    }

}, 1000);

function printCurrentBill(){

    if(!currentOrderId){

        alert("Chọn đơn hàng trước");

        return;
    }

    let currentRow = document.querySelector(
        `#orderTable tr[data-id='${currentOrderId}']`
    );

    // kiểm tra thanh toán
    if(
        currentRow.dataset.paid !== "paid"
    ){

        alert("Hóa đơn chưa thanh toán!");

        return;
    }

    window.open(

        "print_bill.php?id=" +
        currentOrderId,

        "_blank"
    );
}

</script>

</body>
</html>

