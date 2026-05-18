<?php
require_once 'config/connect.php';

$type = $_GET['type'] ?? 'day';
$labels = [];
$data = [];
$totalRevenue = 0;

/* ============================================================
   SQL: Sửa định dạng label để hiện Thứ và Ngày/Tháng/Năm
   ============================================================ */
switch($type){
    case 'week':
        $sql = "
            SELECT 
                CONCAT('Tuần ', WEEK(NgayGio), ' (', 
                       DATE_FORMAT(DATE_SUB(NgayGio, INTERVAL WEEKDAY(NgayGio) DAY), '%d/%m'), 
                       ' - ', 
                       DATE_FORMAT(DATE_ADD(NgayGio, INTERVAL (6 - WEEKDAY(NgayGio)) DAY), '%d/%m'), 
                       ')') as label,
                SUM(ct.SoLuong * ct.DonGia) as revenue
            FROM donhang dh
            JOIN chitietdonhang ct ON dh.id = ct.idDonHang
            WHERE dh.TrangThai = 2
            GROUP BY WEEK(NgayGio)
            ORDER BY WEEK(NgayGio)
        ";
        break;

    case 'month':
        $sql = "SELECT DATE_FORMAT(NgayGio,'Tháng %m/%Y') as label, SUM(ct.SoLuong * ct.DonGia) as revenue 
                FROM donhang dh JOIN chitietdonhang ct ON dh.id = ct.idDonHang 
                WHERE dh.TrangThai = 2 GROUP BY MONTH(NgayGio), YEAR(NgayGio) ORDER BY YEAR(NgayGio), MONTH(NgayGio)";
        break;

    case 'year':
        $sql = "SELECT YEAR(NgayGio) as label, SUM(ct.SoLuong * ct.DonGia) as revenue 
                FROM donhang dh JOIN chitietdonhang ct ON dh.id = ct.idDonHang 
                WHERE dh.TrangThai = 2 GROUP BY YEAR(NgayGio) ORDER BY YEAR(NgayGio)";
        break;

    default: // Theo ngày: Hiện Thứ và Ngày/Tháng/Năm
        $sql = "
            SELECT 
                CASE DAYOFWEEK(NgayGio)
                    WHEN 1 THEN 'Chủ Nhật'
                    WHEN 2 THEN 'Thứ 2'
                    WHEN 3 THEN 'Thứ 3'
                    WHEN 4 THEN 'Thứ 4'
                    WHEN 5 THEN 'Thứ 5'
                    WHEN 6 THEN 'Thứ 6'
                    WHEN 7 THEN 'Thứ 7'
                END as thu,
                DATE_FORMAT(NgayGio, '%d/%m/%Y') as ngay,
                SUM(ct.SoLuong * ct.DonGia) as revenue
            FROM donhang dh
            JOIN chitietdonhang ct ON dh.id = ct.idDonHang
            WHERE dh.TrangThai = 2
            GROUP BY DATE(NgayGio)
            ORDER BY DATE(NgayGio)
        ";
        break;
}

$result = $conn->query($sql);
while($row = $result->fetch_assoc()){
    // Kết hợp Thứ và Ngày nếu đang ở chế độ xem theo ngày
    $labels[] = ($type == 'day' || !isset($_GET['type'])) ? $row['thu'] . " (" . $row['ngay'] . ")" : $row['label'];
    $data[] = (int)$row['revenue'];
    $totalRevenue += (int)$row['revenue'];
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Doanh Thu</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    <style>
        /* RESET & BASE */
        *{ margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body{ background:#f4f7f6; color: #333; }

        /* TOPBAR CHUYÊN NGHIỆP */
        .topbar {
            background: #ffffff;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #eee;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .menu { display: flex; gap: 25px; }

        .menu a {
            text-decoration: none;
            color: #666;
            font-weight: 600;
            font-size: 15px;
            padding: 8px 0;
            transition: 0.3s;
            border-bottom: 3px solid transparent;
        }

        .menu a:hover, .menu a.active {
            color: #5a3d2b;
            border-bottom: 3px solid #5a3d2b;
        }

        .admin-profile { font-weight: bold; color: #555; display: flex; align-items: center; gap: 8px; }

        /* CONTAINER */
        .container{ max-width:1200px; margin: 40px auto; padding: 0 20px; }
        
        .title{ 
            font-size:28px; 
            font-weight:bold; 
            margin-bottom:25px; 
            color:#5a3d2b; 
            display: flex;
            align-items: center;
            gap: 12px;
        }

        /* CARDS */
        .card{ 
            background:white; 
            padding:25px; 
            border-radius:20px; 
            margin-bottom:25px; 
            box-shadow:0 4px 15px rgba(0,0,0,0.05); 
        }
        
        .total{ font-size:42px; color:#16a34a; font-weight:bold; margin-top:10px; }

        .buttons{ margin-top:20px; display:flex; gap:12px; }
        
        .buttons a{ 
            text-decoration:none; 
            padding:10px 20px; 
            background:#f8f9fa; 
            color:#5a3d2b; 
            border: 1px solid #ddd;
            border-radius:10px; 
            font-weight:bold; 
            transition: 0.3s;
        }
        
        .buttons a:hover { background: #5a3d2b; color: white; border-color: #5a3d2b; }

        /* CHART BOX */
        .chart-box{ 
            background:white; 
            padding:30px; 
            border-radius:20px; 
            box-shadow:0 4px 15px rgba(0,0,0,0.05); 
        }
        
        canvas{ width:100% !important; height:450px !important; }
    </style>
</head>
<body>

<div class="topbar">
    <div class="menu">
        <a href="tables.php">Tables</a>
        <a href="Waiting line.php">Waiting line</a>
        <a href="revenue.php">Revenue</a>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="Employees.php">Employees</a>
    </div>

    <div class="admin-profile">
        <i class="fa-solid fa-circle-user"></i> Admin
    </div>
</div>

<div class="container">
    <div class="title"><i class="fa-solid fa-chart-column"></i> Dashboard Doanh Thu</div>
    
    <div class="card">
        <h2 style="color: #888; font-size: 18px;">Tổng doanh thu</h2>
        <div class="total"><?= number_format($totalRevenue) ?> đ</div>
        <div class="buttons">
            <a href="?type=day">Theo ngày</a>
            <a href="?type=week">Theo tuần</a>
            <a href="?type=month">Theo tháng</a>
            <a href="?type=year">Theo năm</a>
        </div>
    </div>

    <div class="chart-box">
        <canvas id="revenueChart"></canvas>
    </div>
</div>

<script>
const labels = <?= json_encode($labels) ?>;
const revenues = <?= json_encode($data) ?>;

// Đăng ký plugin hiển thị số liệu trên đầu cột
Chart.register(ChartDataLabels);

const ctx = document.getElementById('revenueChart');
new Chart(ctx, {
    type: 'bar',
    data: {
        labels: labels,
        datasets: [{
            label: 'Doanh thu (VNĐ)',
            data: revenues,
            backgroundColor: '#c19a6b',
            borderRadius: 10,
            borderWidth: 1
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        layout: {
            padding: {
                top: 30 // Tạo thêm khoảng trống phía trên để số không bị chạm đỉnh
            }
        },
        plugins: {
            datalabels: { 
                anchor: 'end',
                align: 'top',
                formatter: (value) => new Intl.NumberFormat('vi-VN').format(value) + ' đ',
                font: { weight: 'bold', size: 14 },
                color: '#5a3d2b',
                offset: 5 // Đẩy con số cách đỉnh cột một chút cho dễ nhìn
            },
            legend: { 
                display: true,
                position: 'right', // ĐẨY CHỮ DOANH THU (VNĐ) SANG BÊN PHẢI
                align: 'start',    // Căn lề phía trên bên phải
                labels: {
                    boxWidth: 20,
                    padding: 20
                }
            },
            tooltip: {
                callbacks: {
                    label: (context) => 'Doanh thu: ' + new Intl.NumberFormat('vi-VN').format(context.raw) + ' đ'
                }
            }
        },
        scales: {
            y: {
                beginAtZero: true,
                // Tự động giãn trục Y thêm 15% để không bị cấn số trên đầu
                grace: '15%', 
                ticks: {
                    callback: (value) => value.toLocaleString('vi-VN') + ' đ'
                }
            }
        }
    }
});
</script>
</body>
</html>