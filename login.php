<?php

session_start();

require_once 'config/connect.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $phone =
    $_POST['phone'];

    $password =
    $_POST['password'];

    $sql = "

    SELECT *

    FROM nhanvien

    WHERE DienThoai = '$phone'

    AND Password = '$password'

    LIMIT 1

    ";

    $result =
    $conn->query($sql);

    if ($result->num_rows > 0) {

        $user =
        $result->fetch_assoc();

        $_SESSION['user_id'] =
        $user['id'];

        $_SESSION['name'] =
        $user['HoTen'];

        $_SESSION['role'] =
        $user['VaiTro'];

        if ($user['VaiTro'] == 0) {

    header("Location: dashboard.php");
}
elseif ($user['VaiTro'] == 1) {

    header("Location: Waiting line.php");
}
elseif ($user['VaiTro'] == 2) {

    header("Location: tables.php");
}

exit();
    }

    $error =
    "Sai tài khoản hoặc mật khẩu";
}
?>
<!DOCTYPE html>
<html lang="vi">

<head>

<meta charset="UTF-8">

<title>Login</title>

<link rel="stylesheet" href="css/style.css">

</head>

<body>

<div class="container">

    <!-- LEFT -->
    <div class="left">

        <div class="stars">

            ★ ★ ★
            <br>
            ★ ★

        </div>

    </div>


    <!-- RIGHT -->
    <div class="right">

        <div class="box">

            <!-- FLAGS -->
            <div class="flags">

                <div class="flag vn"></div>


            </div>

            <h1>WELCOME</h1>

            <p>Restaurant Management System</p>
            <?php if($error): ?>

<div style="
color:red;
margin-bottom:15px;
font-size:14px;
">
<?= $error ?>
</div>

<?php endif; ?>

            <form action="login.php" method="post">

    <input
        type="text"
        name="phone"
        placeholder="Số điện thoại"
        required
    >

    <input
        type="password"
        name="password"
        placeholder="Mật khẩu"
        required
    >

    <button type="submit">
        LOG IN
    </button>

</form>

<div class="copyright">
    © Powered by HSU
</div>

        </div>

    </div>

</div>

</body>

</html>