<?php
session_start();
require_once 'config/connect.php'; 

// =======================
// INIT CART
// =======================
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// =======================
// LẤY BÀN
// =======================
$table = isset($_GET['table']) ? $_GET['table'] : 1;
$category = isset($_GET['category']) ? $_GET['category'] : 'all';

// =======================
// ADD
// =======================
if (isset($_POST['add'])) {

    $found = false;

    foreach ($_SESSION['cart'] as &$item) {
        if ($item['id'] == $_POST['id']) {
            $item['qty'] += $_POST['qty'];
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = [
            'id' => $_POST['id'],
            'name' => $_POST['name'],
            'price' => $_POST['price'],
            'qty' => $_POST['qty']
        ];
    }

    header("Location: orders.php?table=$table&category=$category");
    exit();
}

// =======================
// REMOVE
// =======================
if (isset($_POST['remove'])) {
    unset($_SESSION['cart'][$_POST['index']]);
    $_SESSION['cart'] = array_values($_SESSION['cart']);

    header("Location: orders.php?table=$table&category=$category");
    exit();
}

// =======================
// ORDER
// =======================
if (isset($_POST['order'])) {

    $conn->query("
        INSERT INTO donhang (idBan, TrangThai, NgayGio, TongTien)
        VALUES ($table, 0, NOW(), 0)
    ");

    $order_id = $conn->insert_id;

    $tongTien = 0;

    foreach ($_SESSION['cart'] as $item) {

        $sub = $item['price'] * $item['qty'];
        $tongTien += $sub;

        $conn->query("
            INSERT INTO chitietdonhang 
            (idDonHang, TenMonAn, SoLuong, DonGia)
            VALUES (
                $order_id,
                '{$item['name']}',
                {$item['qty']},
                {$item['price']}
            )
        ");
    }

    $conn->query("
        UPDATE donhang 
        SET TongTien = $tongTien 
        WHERE id = $order_id
    ");

    $_SESSION['cart'] = [];

    header("Location: tables.php?success=1");
    exit();
}

// =======================
// LOAD DATA
// =======================
$dsLoai = $conn->query("SELECT * FROM loaimonan");

if ($category == 'all') {
    $dsMon = $conn->query("SELECT * FROM monan");
} else {
    $dsMon = $conn->query("SELECT * FROM monan WHERE idLoaiMonAn = $category");
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Menu</title>

<link rel="stylesheet" href="css/orders.css">

</head>

<body>

<h2 style="padding:10px; background:#222; color:#fff;">
MENU - Bàn <?= $table ?>
</h2>

<?php if(isset($_GET['success'])): ?>
<p style="color:green;">Đã gửi bếp!</p>
<?php endif; ?>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">
<ul>

<li>
<a href="?table=<?= $table ?>&category=all"
class="<?= ($category == 'all') ? 'active' : '' ?>">
Tất cả
</a>
</li>

<?php while($loai = $dsLoai->fetch_assoc()): ?>
<li>
<a href="?table=<?= $table ?>&category=<?= $loai['id'] ?>"
class="<?= ($category == $loai['id']) ? 'active' : '' ?>">
<?= $loai['TenLoai'] ?>
</a>
</li>
<?php endwhile; ?>

</ul>
</div>

<!-- MENU -->
<div class="grid">

<?php while($row = $dsMon->fetch_assoc()): ?>

<div class="card">

    <img src="images/<?= $row['HinhAnh'] ?>"
    onerror="this.onerror=null; this.src='../images/default.jpg'">

    <h3><?= $row['TenMonAn'] ?></h3>

    <p class="price">
        <?= number_format($row['DonGia']) ?> đ
    </p>

    <form method="POST">

        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        <input type="hidden" name="name" value="<?= $row['TenMonAn'] ?>">
        <input type="hidden" name="price" value="<?= $row['DonGia'] ?>">

        <div class="qty-row">
            <span>Số lượng:</span>
            <input type="number" name="qty" value="1" min="1">
        </div>

        <button class="btn-add" name="add">+ Thêm</button>

    </form>

</div>

<?php endwhile; ?>

</div>

</div>

<!-- CART -->
<div class="cart">

<h3>🛒 Giỏ hàng</h3>

<?php
$total = 0;
foreach ($_SESSION['cart'] as $i => $item):
$sub = $item['price'] * $item['qty'];
$total += $sub;
?>

<div>
<?= $item['name'] ?> x<?= $item['qty'] ?>
= <?= number_format($sub) ?> đ

<form method="POST">
<input type="hidden" name="index" value="<?= $i ?>">
<button name="remove">❌</button>
</form>
</div>

<?php endforeach; ?>

<hr>

<h4>Tổng: <?= number_format($total) ?> đ</h4>

<form method="POST">
<button name="order">Gửi bếp</button>
</form>

</div>

</body>
</html>