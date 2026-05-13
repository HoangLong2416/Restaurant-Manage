<?php

$conn = new mysqli("localhost", "root", "", "restaurant");

if ($conn->connect_error) {
    die("Kết nối thất bại");
}

$message = "";

/* THÊM NHÂN VIÊN */
if(isset($_POST['add'])){

    $hoten = $_POST['HoTen'];
    $email = $_POST['Email'];
    $password = $_POST['Password'];
    $phone = $_POST['DienThoai'];
    $role = $_POST['VaiTro'];

    $sql = "INSERT INTO nhanvien
    (HoTen, Email, Password, DienThoai, VaiTro)

    VALUES
    ('$hoten','$email','$password','$phone','$role')";

    if($conn->query($sql) === TRUE){
        $message = "✔ Thêm nhân viên thành công";
    }else{
        $message = "❌ Lỗi";
    }
}

/* LẤY DỮ LIỆU */
$data = $conn->query("SELECT * FROM nhanvien");

?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">

<title>Admin</title>

<style>

body{
    font-family:Segoe UI;
    background:#f5f5f5;
    padding:30px;
}

.box{
    background:white;
    padding:20px;
    border-radius:15px;
    width:700px;
    margin:auto;
}

h1{
    text-align:center;
}

input,select{
    width:100%;
    padding:10px;
    margin-top:10px;
    border:1px solid #ccc;
    border-radius:10px;
}

button{
    margin-top:15px;
    padding:10px 20px;
    border:none;
    background:#2ecc71;
    color:white;
    border-radius:10px;
    cursor:pointer;
}

table{
    width:100%;
    margin-top:20px;
    border-collapse:collapse;
}

th,td{
    border:1px solid #ddd;
    padding:10px;
    text-align:center;
}

th{
    background:#eee;
}

.msg{
    color:green;
    font-weight:bold;
    margin-top:10px;
}

</style>
</head>

<body>

<div class="box">

<h1>Quản lý nhân viên</h1>

<form method="POST">

<input type="text" name="HoTen" placeholder="Họ tên" required>

<input type="email" name="Email" placeholder="Email" required>

<input type="text" name="Password" placeholder="Mật khẩu" required>

<input type="text" name="DienThoai" placeholder="Điện thoại" required>

<input type="text" name="DiaChi" placeholder="Địa chỉ" required>

<select name="VaiTro">

<option value="0">Admin</option>
<option value="1">Bếp</option>
<option value="2">Bồi bàn</option>

</select>

<button name="add">Thêm nhân viên</button>

</form>

<div class="msg">
<?= $message ?>
</div>

<table>

<tr>
<th>ID</th>
<th>Họ tên</th>
<th>Email</th>
<th>Điện thoại</th>
<th>Vai trò</th>
</tr>

<?php while($row = $data->fetch_assoc()): ?>

<tr>

<td><?= $row['id'] ?></td>
<td><?= $row['HoTen'] ?></td>
<td><?= $row['Email'] ?></td>
<td><?= $row['DienThoai'] ?></td>

<td>

<?php

if($row['VaiTro']==0){
    echo "Admin";
}
elseif($row['VaiTro']==1){
    echo "Bếp";
}
else{
    echo "Bồi bàn";
}

?>

</td>

</tr>

<?php endwhile; ?>

</table>

</div>

</body>
</html>