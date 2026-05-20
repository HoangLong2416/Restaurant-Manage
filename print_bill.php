
<?php

require_once 'config/connect.php';

date_default_timezone_set("Asia/Ho_Chi_Minh");

/* =========================
   VALIDATE
========================= */

if(
!isset($_GET['id'])
&&
!isset($_GET['ids'])
){
    die("Không tìm thấy hóa đơn");
}

/* =========================
   INIT
========================= */

$total = 0;
$vatPercent = 10;

$order = null;
$details = [];

$orderIds = [];

/* =========================
   NHIỀU BILL
========================= */

if(isset($_GET['ids'])){

    $ids =
    explode(",", $_GET['ids']);

    $ids =
    array_map(
        'intval',
        $ids
    );

    $where =
    implode(",", $ids);

    // =========================
    // CHỈ LẤY BILL ĐÃ THANH TOÁN
    // =========================

    $orders = $conn->query("

        SELECT *

        FROM donhang

        WHERE id IN($where)

        AND DaThanhToan = 1

        ORDER BY NgayGio ASC
    ");

    if(!$orders || $orders->num_rows == 0){

        die("Không có hóa đơn hợp lệ");
    }

    $tableNames = [];

    $latestTime = '';

    while($o = $orders->fetch_assoc()){

        $orderIds[] =
        $o['id'];

        $tableNames[] =
        "Bàn ".$o['idBan'];

        $latestTime =
        $o['NgayGio'];

        $total +=
        (float)$o['TongTien'];
    }

    $order = [

        'idBan' =>
        implode(", ", array_unique($tableNames)),

        'NgayGio' =>
        $latestTime
    ];
}

/* =========================
   1 BILL
========================= */

else{

    $id =
    intval($_GET['id']);

    $getOrder =
    $conn->query("

        SELECT *

        FROM donhang

        WHERE id = $id
    ");

    if(
    !$getOrder
    ||
    $getOrder->num_rows == 0
    ){
        die("Hóa đơn không tồn tại");
    }

    $o =
    $getOrder->fetch_assoc();

    // chỉ cho in bill đã thanh toán

    if($o['DaThanhToan'] != 1){

        die("Hóa đơn chưa thanh toán");
    }

    $orderIds[] =
    $o['id'];

    $order = $o;

    $order['idBan'] =
    "Bàn ".$order['idBan'];

    $total =
    (float)$order['TongTien'];
}

/* =========================
   LOAD ITEMS
========================= */

$whereIds =
implode(",", $orderIds);

$getItems = $conn->query("

    SELECT *

    FROM chitietdonhang

    WHERE idDonHang IN($whereIds)
");

/* =========================
   ITEMS
========================= */

while($item =
$getItems->fetch_assoc()){

    $status = 0;

    // =========================
    // LẤY STATUS TỪ PHIEUBEP
    // =========================

    $getPB = $conn->query("

        SELECT TrangThai

        FROM phieubep

        WHERE idDonHang =
        {$item['idDonHang']}

        ORDER BY id DESC

        LIMIT 1
    ");

    if(
    $getPB
    &&
    $getPB->num_rows > 0
    ){

        $pb =
        $getPB->fetch_assoc();

        $status =
        (int)$pb['TrangThai'];
    }

    $item['StatusBep'] =
    $status;

    $details[] =
    $item;
}

/* =========================
   VAT
========================= */

$vat =
($total * $vatPercent) / 100;

$grandTotal =
$total + $vat;

?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

Hóa đơn thanh toán

</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
}

body{
font-family:'Segoe UI',sans-serif;
background:#ececec;
padding:40px 20px;
color:#333;
}

.bill{
max-width:900px;
margin:auto;
background:white;
border-radius:28px;
overflow:hidden;
box-shadow:0 12px 35px rgba(0,0,0,0.12);
}

.bill-header{
background:
linear-gradient(135deg,#4b2e23,#8b5e3c);
color:white;
padding:40px;
}

.brand{
display:flex;
justify-content:space-between;
align-items:flex-start;
flex-wrap:wrap;
gap:20px;
}

.brand-left h1{
font-size:38px;
display:flex;
align-items:center;
gap:12px;
color:white;
}

.brand-left h1 i{
color:#f4c27a;
}

.brand-left p{
margin-top:10px;
font-size:15px;
opacity:0.9;
}

.invoice-id{
font-size:24px;
font-weight:bold;
margin-bottom:10px;
}

.invoice-date{
font-size:15px;
opacity:0.92;
}

.info-box{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
padding:30px;
background:#fafafa;
}

.info-card{
background:white;
padding:22px;
border-radius:18px;
box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

.info-card h3{
margin-bottom:15px;
color:#8b5e3c;
}

.info-card p{
margin:10px 0;
}

.table-wrap{
padding:30px;
overflow-x:auto;
}

table{
width:100%;
border-collapse:collapse;
overflow:hidden;
border-radius:18px;
}

thead{
background:#5a3d2b;
color:white;
}

th{
padding:16px;
font-size:15px;
}

td{
padding:16px;
border-bottom:1px solid #eee;
text-align:center;
}

tbody tr:hover{
background:#faf7f3;
}

.food-name{
text-align:left;
font-weight:600;
}

.price{
color:#16a34a;
font-weight:bold;
}

.processing{
background:#fef3c7;
color:#92400e;
padding:6px 12px;
border-radius:20px;
font-size:12px;
font-weight:bold;
}

.done{
background:#dcfce7;
color:#15803d;
padding:6px 12px;
border-radius:20px;
font-size:12px;
font-weight:bold;
}

.total-box{
display:flex;
justify-content:flex-end;
padding:0 30px 30px;
}

.total-card{
width:350px;
background:#faf7f3;
border-radius:22px;
padding:25px;
}

.total-line{
display:flex;
justify-content:space-between;
margin-bottom:14px;
font-size:16px;
}

.grand-total{
margin-top:15px;
padding-top:15px;
border-top:2px dashed #ccc;
font-size:24px;
font-weight:bold;
color:#dc2626;
}

.status-paid{
display:inline-block;
margin-top:15px;
background:#dcfce7;
color:#15803d;
padding:10px 18px;
border-radius:30px;
font-weight:bold;
font-size:14px;
}

.action{
text-align:center;
padding-bottom:35px;
}

.print-btn{
border:none;
padding:15px 30px;
border-radius:15px;
cursor:pointer;
background:
linear-gradient(135deg,#5a3d2b,#8b5e3c);
color:white;
font-size:16px;
font-weight:bold;
transition:0.3s;
}

.print-btn:hover{
transform:translateY(-2px);
}

.footer{
text-align:center;
padding:25px;
color:#777;
border-top:1px solid #eee;
font-size:14px;
}

@media print{

body{
background:white;
padding:0;
}

.bill{
box-shadow:none;
border-radius:0;
}

.action{
display:none;
}
}

@media(max-width:768px){

.info-box{
grid-template-columns:1fr;
}

.brand{
flex-direction:column;
}

th,td{
font-size:13px;
padding:12px 8px;
}
}

</style>
</head>

<body>

<div class="bill">

<!-- HEADER -->

<div class="bill-header">

<div class="brand">

<div class="brand-left">

<h1>

<i class="fa-solid fa-utensils"></i>

Restaurant Luxury

</h1>

<p>

Fine Dining • Premium Experience

</p>

</div>

<div class="brand-right">

<div class="invoice-id">

HÓA ĐƠN THANH TOÁN

</div>

<div class="invoice-date">

<?= date(
"d/m/Y H:i",
strtotime($order['NgayGio'])
) ?>

</div>

</div>

</div>

</div>

<!-- INFO -->

<div class="info-box">

<div class="info-card">

<h3>

<i class="fa-solid fa-chair"></i>

Thông tin bàn

</h3>

<p>

<b>Số bàn:</b>

<?= $order['idBan'] ?>

</p>

<p>

<b>Nhân viên:</b>

Admin

</p>

</div>

<div class="info-card">

<h3>

<i class="fa-solid fa-credit-card"></i>

Thanh toán

</h3>

<p>

<b>Phương thức:</b>

Tiền mặt

</p>

<p>

<b>Trạng thái:</b>

<span class="status-paid">

✔ Đã thanh toán

</span>

</p>

</div>

</div>

<!-- TABLE -->

<div class="table-wrap">

<table>

<thead>

<tr>

<th>#</th>
<th>Tên món</th>
<th>SL</th>
<th>Đơn giá</th>
<th>Trạng thái</th>
<th>Thành tiền</th>

</tr>

</thead>

<tbody>

<?php

$stt = 1;

foreach($details as $item):

$thanhtien =
$item['SoLuong']
*
$item['DonGia'];

?>

<tr>

<td>

<?= $stt++ ?>

</td>

<td class="food-name">

<?= $item['TenMonAn'] ?>

</td>

<td>

<?= $item['SoLuong'] ?>

</td>

<td>

<?= number_format(
$item['DonGia']
) ?> đ

</td>

<td>

<?php if($item['StatusBep'] == 0): ?>

<span class="processing">

Đang làm

</span>

<?php else: ?>

<span class="done">

Hoàn thành

</span>

<?php endif; ?>

</td>

<td class="price">

<?= number_format(
$thanhtien
) ?> đ

</td>

</tr>

<?php endforeach; ?>

</tbody>

</table>

</div>

<!-- TOTAL -->

<div class="total-box">

<div class="total-card">

<div class="total-line">

<span>Tạm tính</span>

<span>

<?= number_format($total) ?> đ

</span>

</div>

<div class="total-line">

<span>

VAT (<?= $vatPercent ?>%)

</span>

<span>

<?= number_format($vat) ?> đ

</span>

</div>

<div class="total-line grand-total">

<span>Tổng cộng</span>

<span>

<?= number_format($grandTotal) ?> đ

</span>

</div>

</div>

</div>

<!-- BUTTON -->

<div class="action">

<button
class="print-btn"
onclick="window.print()">

<i class="fa-solid fa-print"></i>

In hóa đơn

</button>

</div>

<!-- FOOTER -->

<div class="footer">

Cảm ơn quý khách đã sử dụng dịch vụ ❤️

</div>

</div>

</body>
</html>

