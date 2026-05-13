<?php

require_once 'config/connect.php';

date_default_timezone_set("Asia/Ho_Chi_Minh");

/* =========================
   HỖ TRỢ IN 1 BILL
   HOẶC NHIỀU BILL
========================= */

$total = 0;
$vatPercent = 10;

$details = null;

if(isset($_GET['ids'])){

    $ids = explode(",", $_GET['ids']);

    $where = implode(",",
        array_map('intval',$ids)
    );

    $details = $conn->query("
        SELECT *
        FROM chitietdonhang
        WHERE idDonHang IN($where)
    ");

    /* =========================
       LẤY DANH SÁCH BÀN
    ========================= */

    $tableNames = [];

    $getTables = $conn->query("
        SELECT DISTINCT idBan
        FROM donhang
        WHERE id IN($where)
    ");

    while($tb = $getTables->fetch_assoc()){

        $tableNames[] =
        "Bàn ".$tb['idBan'];
    }

    $order = [

        'idBan' =>
        implode(", ", $tableNames),

        'NgayGio' =>
        date('Y-m-d H:i:s')

    ];

    $id = implode(", ", $ids);

}else{

    if (!isset($_GET['id'])) {

        die("Không tìm thấy hóa đơn");
    }

    $id = intval($_GET['id']);

    $order = $conn->query("
        SELECT *
        FROM donhang
        WHERE id = $id
    ")->fetch_assoc();

    if(!$order){

        die("Hóa đơn không tồn tại");
    }

    $details = $conn->query("
        SELECT *
        FROM chitietdonhang
        WHERE idDonHang = $id
    ");

    $order['idBan'] =
    "Bàn ".$order['idBan'];
}

?>

<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<meta name="viewport"
content="width=device-width, initial-scale=1.0">

<title>

<?php if(isset($_GET['ids'])): ?>

Hóa đơn thanh toán tổng

<?php else: ?>

Hóa đơn #<?= $id ?>

<?php endif; ?>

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

/* ================= BILL ================= */

.bill{
max-width:900px;
margin:auto;
background:white;
border-radius:28px;
overflow:hidden;
box-shadow:0 12px 35px rgba(0,0,0,0.12);
}

/* ================= HEADER ================= */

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
padding-top:5px;
}

.brand-left{
padding-top:4px;
}

.brand-left h1{
font-size:38px;
margin:0;
line-height:1.1;
font-weight:700;
letter-spacing:-0.8px;
display:flex;
align-items:center;
gap:12px;
color:white;
}

.brand-left h1 i{
font-size:34px;
color:#f4c27a;
}

.brand-left p{
opacity:0.92;
font-size:15px;
margin-top:10px;
font-weight:500;
letter-spacing:0.2px;
}

.brand-right{
text-align:right;
padding-top:4px;
}

.invoice-id{
font-size:22px;
font-weight:700;
margin-bottom:10px;
line-height:1.2;
}

.invoice-date{
font-size:15px;
opacity:0.92;
}

/* ================= INFO ================= */

.info-box{
display:grid;
grid-template-columns:1fr 1fr;
gap:20px;
padding:30px;
background:#fafafa;
border-bottom:1px solid #eee;
}

.info-card{
background:white;
border-radius:18px;
padding:22px;
box-shadow:0 3px 10px rgba(0,0,0,0.05);
}

.info-card h3{
color:#8b5e3c;
margin-bottom:15px;
font-size:18px;
}

.info-card p{
margin:10px 0;
}

/* ================= TABLE ================= */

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

/* ================= TOTAL ================= */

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

/* ================= STATUS ================= */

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

/* ================= BUTTON ================= */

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
box-shadow:0 5px 15px rgba(0,0,0,0.2);
}

/* ================= FOOTER ================= */

.footer{
text-align:center;
padding:25px;
color:#777;
border-top:1px solid #eee;
font-size:14px;
}

/* ================= PRINT ================= */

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

/* ================= MOBILE ================= */

@media(max-width:768px){

.info-box{
grid-template-columns:1fr;
}

.brand{
flex-direction:column;
align-items:flex-start;
}

.brand-right{
text-align:left;
}

th,td{
font-size:13px;
padding:12px 8px;
}

.grand-total{
font-size:20px;
}
}

</style>
</head>

<body>

<div class="bill">

<!-- ================= HEADER ================= -->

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

<?php if(isset($_GET['ids'])): ?>

Hóa đơn thanh toán tổng

<?php else: ?>

Hóa đơn #<?= $id ?>

<?php endif; ?>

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

<!-- ================= INFO ================= -->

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

<!-- ================= TABLE ================= -->

<div class="table-wrap">

<table>

<thead>

<tr>

<th>#</th>
<th>Tên món</th>
<th>SL</th>
<th>Đơn giá</th>
<th>Thành tiền</th>

</tr>

</thead>

<tbody>

<?php

$stt = 1;

while($item = $details->fetch_assoc()):

if(
isset($item['TrangThai'])
&&
$item['TrangThai'] != 'Hoàn thành'
){
continue;
}

$thanhtien =
$item['SoLuong'] * $item['DonGia'];

$total += $thanhtien;

?>

<tr>

<td><?= $stt++ ?></td>

<td class="food-name">
<?= $item['TenMonAn'] ?>
</td>

<td>
<?= $item['SoLuong'] ?>
</td>

<td>
<?= number_format($item['DonGia']) ?> đ
</td>

<td class="price">
<?= number_format($thanhtien) ?> đ
</td>

</tr>

<?php endwhile; ?>

</tbody>

</table>

</div>

<!-- ================= TOTAL ================= -->

<?php

$vat =
($total * $vatPercent) / 100;

$grandTotal =
$total + $vat;

?>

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

<!-- ================= BUTTON ================= -->

<div class="action">

<button class="print-btn"
onclick="window.print()">

<i class="fa-solid fa-print"></i>

In hóa đơn

</button>

</div>

<!-- ================= FOOTER ================= -->

<div class="footer">

Cảm ơn quý khách đã sử dụng dịch vụ ❤️

</div>

</div>

</body>
</html>