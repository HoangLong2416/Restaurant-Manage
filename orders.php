<?php
session_start();
require_once 'config/connect.php';

// AUTO CREATE COLUMN
$checkColumn = $conn->query("

    SHOW COLUMNS
    FROM donhang
    LIKE 'DaThanhToan'
");

if($checkColumn->num_rows === 0){

    $conn->query("

        ALTER TABLE donhang

        ADD COLUMN DaThanhToan
        TINYINT(1) DEFAULT 0
    ");
}

// INIT CART
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// PARAM
$table = $_GET['table'] ?? 1;
$category = $_GET['category'] ?? 'all';

// API (AJAX)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    header('Content-Type: application/json');
    $action = $_POST['action'] ?? '';

    // ========= ADD =========
    if ($action === 'add') {

        $id = $_POST['id'];
        $name = $_POST['name'];
        $price = $_POST['price'];
        $qty = $_POST['qty'];

        $found = false;

        foreach ($_SESSION['cart'] as &$item) {
            if ($item['id'] == $id) {
                $item['qty'] += $qty;
                $found = true;
                break;
            }
        }

        if (!$found) {
            $_SESSION['cart'][] = [
                'id' => $id,
                'name' => $name,
                'price' => $price,
                'qty' => $qty
            ];
        }

        echo json_encode([
            'status' => 'success',
            'cart' => $_SESSION['cart']
        ]);
        exit();
    }

    // ========= REMOVE =========
    if ($action === 'remove') {

        $index = $_POST['index'];

        unset($_SESSION['cart'][$index]);
        $_SESSION['cart'] = array_values($_SESSION['cart']);

        echo json_encode([
            'status' => 'success',
            'cart' => $_SESSION['cart']  
        ]);
        exit();
    }

    // ========= ORDER =========
    if ($action === 'order') {

        if (empty($_SESSION['cart'])) {
            echo json_encode(['status' => 'empty']);
            exit();
        }

        // =======================
// KIỂM TRA ĐƠN CHƯA THANH TOÁN
// =======================

$check = $conn->query("

    SELECT id

    FROM donhang

    WHERE idBan = $table

    AND DaThanhToan = 0

    ORDER BY id ASC

    LIMIT 1
");

// =======================
// ĐÃ CÓ ĐƠN
// =======================

if($check->num_rows > 0){

    $old = $check->fetch_assoc();

    $order_id =
    $old['id'];
}

// =======================
// CHƯA CÓ ĐƠN
// =======================
// 0 = chưa thanh toán
else{

    $conn->query("

        INSERT INTO donhang
        (
            idBan,
            NgayGio,
            TongTien,
            DaThanhToan 
        )

        VALUES
        (
            $table,
            NOW(),
            0,
            0
        )
    ");

    $order_id =
    $conn->insert_id;
}

// =======================
// LẤY TỔNG TIỀN CŨ
// =======================

$getTotal = $conn->query("

    SELECT TongTien

    FROM donhang

    WHERE id = $order_id
");

$rowTotal =
$getTotal->fetch_assoc();

$tongTien =
(float)$rowTotal['TongTien'];

        // =======================
// TẠO NỘI DUNG PHIẾU BẾP
// =======================

$noiDung = "";

foreach ($_SESSION['cart'] as $item){

    $noiDung .=
    $item['name']
    . " x"
    . $item['qty']
    . "\n";
}

$noiDung =
$conn->real_escape_string(
    $noiDung
);


// =======================
// TẠO PHIẾU BẾP
// =======================

$conn->query("

    INSERT INTO phieubep
    (
        idDonHang,
        idBan,
        NoiDung,
        NgayGio,
        TrangThai
    )

    VALUES
    (
        $order_id,
        $table,
        '$noiDung',
        NOW(),
        0
    )
");


// =======================
// LẤY ID PHIẾU BẾP
// =======================

$phieu_id = $conn->insert_id;


// =======================
// INSERT CHI TIẾT ĐƠN
// =======================

foreach ($_SESSION['cart'] as $item) {

    $sub = $item['price'] * $item['qty'];

    $tongTien += $sub;

    $name =
    $conn->real_escape_string(
        $item['name']
    );

    $qty =
    (int)$item['qty'];

    $price =
    (int)$item['price'];

    $conn->query("

        INSERT INTO chitietdonhang
        (
            idDonHang,
            idPhieuBep,
            TenMonAn,
            SoLuong,
            DonGia,
            TrangThai
        )

        VALUES
        (
            $order_id,
            $phieu_id,
            '$name',
            $qty,
            $price,
            0
        )
    ");
}


// =======================
// UPDATE TỔNG TIỀN
// =======================

$conn->query("

    UPDATE donhang

    SET
    TongTien = $tongTien,
    NgayGio = NOW()

    WHERE id = $order_id
");

// UPDATE BÀN XANH

$conn->query("

    UPDATE ban

    SET TrangThai = 2

    WHERE id = $table
");

        $_SESSION['cart'] = [];

        echo json_encode(['status' => 'success']);
        exit();
    }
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
        <?= number_format($row['DonGia']) ?> 
    </p>

    <div class="qty-row">
        <span>Số lượng:</span>
        <input type="number" class="qty" value="1" min="1">
    </div>

    <button class="btn-add"
    onclick="addToCart(<?= $row['id'] ?>, '<?= $row['TenMonAn'] ?>', <?= $row['DonGia'] ?>, this)">
    + Thêm
    </button>

</div>

<?php endwhile; ?>

</div>

</div>

<!-- CART -->
<div class="cart" id="cartBox"></div>

<!-- CHỈ TRUYỀN DATA -->
<script>
const TABLE_ID = <?= $table ?>;
const CATEGORY_ID = "<?= $category ?>";
const CART_DATA = <?= json_encode($_SESSION['cart']) ?>;
</script>

<!-- JS RIÊNG -->
<script src="js/orders.js"></script>

</body>
</html>