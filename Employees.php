<?php
require_once 'config/connect.php'; // file kết nối  DB dacn_qlnh

$message = "";

// --- XỬ LÝ THÊM NHÂN VIÊN ---
if (isset($_POST['add'])) {
    $hoten = $_POST['HoTen'];
    $email = $_POST['Email'];
    $pass = $_POST['Password'];
    $phone = $_POST['DienThoai'];
    $diachi = $_POST['DiaChi'];
    $vaitro = $_POST['VaiTro'];

    $sql = "INSERT INTO nhanvien (HoTen, Email, Password, DienThoai, DiaChi, VaiTro) 
            VALUES ('$hoten', '$email', '$pass', '$phone', '$diachi', '$vaitro')";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: Employees.php?msg=success");
        exit();
    } else {
        $message = "❌ Lỗi: " . $conn->error;
    }
}

// --- XỬ LÝ XÓA NHÂN VIÊN ---
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM nhanvien WHERE id = $id";
    if ($conn->query($sql) === TRUE) {
        header("Location: Employees.php");
        exit();
    }
}

// --- XỬ LÝ CẬP NHẬT NHÂN VIÊN ---
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $hoten = $_POST['HoTen'];
    $email = $_POST['Email'];
    $pass = $_POST['Password'];
    $phone = $_POST['DienThoai'];
    $diachi = $_POST['DiaChi'];
    $vaitro = $_POST['VaiTro'];

    $sql = "UPDATE nhanvien SET 
            HoTen='$hoten', Email='$email', Password='$pass', 
            DienThoai='$phone', DiaChi='$diachi', VaiTro='$vaitro' 
            WHERE id=$id";
    
    if ($conn->query($sql) === TRUE) {
        header("Location: Employees.php");
        exit();
    }
}

// --- LẤY DANH SÁCH NHÂN VIÊN TỪ DATABASE ---
$result = $conn->query("SELECT * FROM nhanvien ORDER BY id DESC");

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
    <title>Quản lý nhân viên - Database</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        :root { --primary-color: #5a3d2b; --bg-color: #f4f7f6; }
        body { margin:0; font-family: 'Segoe UI', sans-serif; background-color: var(--bg-color); }
        
        .topbar {
    background: #fff;
    padding: 12px 20px;

    display: flex;
    justify-content: space-between;
    align-items: center;

    border-bottom: 1px solid #ddd;
}
        .menu { display: flex; gap: 20px; }
        .menu a {

    margin-right: 20px;

    text-decoration: none;

    color: #333;

    font-weight: 600;

    transition: 0.2s;
}
        .menu a:hover,.menu a.active {

    color: orange;

    border-bottom: 2px solid orange;
}

        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .page-header { text-align: center; margin-bottom: 30px; position: relative; }
        .page-header h2 { color: var(--primary-color); font-size: 28px; }
        
        .add-btn { position: absolute; right: 0; top: 0; background: var(--primary-color); color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }

        .card-table { background: white; border-radius: 15px; overflow: hidden; box-shadow: 0 5px 20px rgba(0,0,0,0.05); }
        table { width: 100%; border-collapse: collapse; }
        th { background: var(--primary-color); color: white; padding: 15px; text-align: left; font-size: 14px; }
        td { padding: 15px; border-bottom: 1px solid #eee; font-size: 15px; }
        tr:hover { background: #fff9f5; }

        .role-badge { padding: 5px 10px; border-radius: 15px; font-size: 12px; font-weight: bold; }
        .role-0 { background: #ffebee; color: #c62828; } /* Admin */
        .role-1 { background: #e8f5e9; color: #2e7d32; } /* Bếp */
        .role-2 { background: #e3f2fd; color: #1565c0; } /* Bồi bàn */

        .modal { display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.5); justify-content:center; align-items:center; z-index: 9999; }
        .modal-content { background:white; padding:30px; border-radius:15px; width:450px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
        .btn-save { width: 100%; background: var(--primary-color); color: white; border: none; padding: 12px; border-radius: 8px; cursor: pointer; font-weight: bold; }
    </style>
</head>
<body>

<div class="topbar">
    <div class="menu">
        <a href="tables.php">Tables</a>
        <a href="Waiting line.php">Waiting line</a>
        <a href="Revenue.php">Revenue</a>
        <a href="Employees.php" class="active">Employees</a>
        <a href="dashboard.php">Dashboard</a>
    </div>
    <?php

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

<div class="container">
    <div class="page-header">
        <h2><i class="fa-solid fa-user-tie"></i> DANH SÁCH NHÂN VIÊN</h2>
        <button class="add-btn" onclick="document.getElementById('addModal').style.display='flex'">+ Thêm mới</button>
    </div>

    <div class="card-table">
        <table>
            <thead>
                <tr>
                    <th>Họ Tên</th>
                    <th>Email</th>
                    <th>Điện thoại</th>
                    <th>Địa chỉ</th>
                    <th>Vai trò</th>
                    <th style="text-align:right">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><b><?= $row['HoTen'] ?></b></td>
                    <td><?= $row['Email'] ?></td>
                    <td><?= $row['DienThoai'] ?></td>
                    <td><?= $row['DiaChi'] ?></td>
                    <td>
                        <?php 
                            $roles = [0 => 'Admin', 1 => 'Bếp', 2 => 'Bồi bàn'];
                            $v = $row['VaiTro'];
                            echo "<span class='role-badge role-$v'>".$roles[$v]."</span>";
                        ?>
                    </td>
                    <td style="text-align:right">
                        <i class="fa-solid fa-pen" style="color:blue; cursor:pointer; margin-right:15px;" 
                           onclick="openEdit(<?= $row['id'] ?>, '<?= $row['HoTen'] ?>', '<?= $row['Email'] ?>', '<?= $row['Password'] ?>', '<?= $row['DienThoai'] ?>', '<?= $row['DiaChi'] ?>', <?= $row['VaiTro'] ?>)"></i>
                        <a href="?delete=<?= $row['id'] ?>" onclick="return confirm('Xóa nhân viên này?')"><i class="fa-solid fa-trash" style="color:red;"></i></a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<div class="modal" id="addModal">
    <div class="modal-content">
        <h3>Thêm nhân viên</h3>
        <form method="POST">
            <div class="form-group"><label>Họ tên</label><input type="text" name="HoTen" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="Email" required></div>
            <div class="form-group"><label>Mật khẩu</label><input type="password" name="Password" required></div>
            <div class="form-group"><label>Điện thoại</label><input type="text" name="DienThoai" required></div>
            <div class="form-group"><label>Địa chỉ</label><input type="text" name="DiaChi"></div>
            <div class="form-group"><label>Vai trò</label>
                <select name="VaiTro">
                    <option value="0">Admin</option>
                    <option value="1">Bếp</option>
                    <option value="2">Bồi bàn</option>
                </select>
            </div>
            <button name="add" class="btn-save">Lưu lại</button>
        </form>
    </div>
</div>

<div class="modal" id="editModal">
    <div class="modal-content">
        <h3>Sửa nhân viên</h3>
        <form method="POST">
            <input type="hidden" name="id" id="editId">
            <div class="form-group"><label>Họ tên</label><input type="text" name="HoTen" id="editHoTen" required></div>
            <div class="form-group"><label>Email</label><input type="email" name="Email" id="editEmail" required></div>
            <div class="form-group"><label>Mật khẩu</label><input type="text" name="Password" id="editPass" required></div>
            <div class="form-group"><label>Điện thoại</label><input type="text" name="DienThoai" id="editPhone" required></div>
            <div class="form-group"><label>Địa chỉ</label><input type="text" name="DiaChi" id="editDiaChi"></div>
            <div class="form-group"><label>Vai trò</label>
                <select name="VaiTro" id="editVaiTro">
                    <option value="0">Admin</option>
                    <option value="1">Bếp</option>
                    <option value="2">Bồi bàn</option>
                </select>
            </div>
            <button name="update" class="btn-save">Cập nhật</button>
        </form>
    </div>
</div>

<script>
function openEdit(id, name, email, pass, phone, address, role) {
    document.getElementById('editModal').style.display = 'flex';
    document.getElementById('editId').value = id;
    document.getElementById('editHoTen').value = name;
    document.getElementById('editEmail').value = email;
    document.getElementById('editPass').value = pass;
    document.getElementById('editPhone').value = phone;
    document.getElementById('editDiaChi').value = address;
    document.getElementById('editVaiTro').value = role;
}
window.onclick = function(e) { if(e.target.className == 'modal') e.target.style.display = 'none'; }
</script>
</body>
</html>