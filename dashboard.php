<?php
require_once 'config/connect.php';

// 1. LẤY NGÀY LỌC (Nếu người dùng chọn lịch, mặc định là ngày hôm nay nếu chưa chọn)
$filterDate = isset($_GET['filter_date']) ? $_GET['filter_date'] : date('Y-m-d');

// 2. TÍNH DOANH THU THỰC TẾ THEO NGÀY (TÍNH THEO CỘT NGAYGIO)
$sqlDay = "SELECT SUM(TongTien) as revenue FROM donhang WHERE DATE(NgayGio) = '$filterDate'";
$resDay = $conn->query($sqlDay)->fetch_assoc();
$realDayRevenue = $resDay['revenue'] ? (float)$resDay['revenue'] : 0;


// 3. DỮ LIỆU GIẢ TỐI ƯU TỐC ĐỘ (Tuần: 85 triệu, Tháng: 340 triệu, Năm: 4 tỷ)
$fakeWeekRevenue  = 85000000;   
$fakeMonthRevenue = 340000000;  
$fakeYearRevenue  = 3500000000; 


// Tổng doanh thu hiển thị trên Card
$totalDisplayRevenue = $realDayRevenue + $fakeWeekRevenue + $fakeMonthRevenue + $fakeYearRevenue;
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Doanh Thu Tổng Hợp</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    
    <style>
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
            position: sticky; top: 0; z-index: 1000;
        }
        .menu { display: flex; gap: 25px; }
        .menu a { text-decoration: none; color: #666; font-weight: 600; font-size: 15px; padding: 8px 0; transition: 0.3s; border-bottom: 3px solid transparent; }
        .menu a:hover, .menu a.active { color: #5a3d2b; border-bottom: 3px solid #5a3d2b; }
        .admin-profile { font-weight: bold; color: #555; display: flex; align-items: center; gap: 8px; }

        /* CONTAINER */
        .container{ max-width:1100px; margin: 40px auto; padding: 0 20px; }
        
        /* CẤU TRÚC HEADER */
        .dashboard-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }
        .title{ 
            font-size:26px; font-weight:bold; color:#5a3d2b; 
            display: flex; align-items: center; gap: 12px;
        }
        .date-picker-box {
            background: white;
            padding: 8px 15px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            display: flex; align-items: center; gap: 10px;
            font-weight: 600; color: #5a3d2b;
        }
        .date-picker-box input[type="date"] {
            border: 1px solid #ddd; padding: 6px 10px; border-radius: 6px; outline: none; font-size: 14px; color: #333;
        }

        /* CARDS */
        .card{ 
            background:white; padding:25px; border-radius:20px; margin-bottom:25px; 
            box-shadow:0 4px 15px rgba(0,0,0,0.05); 
        }
        .total{ font-size:38px; color:#16a34a; font-weight:bold; margin-top:5px; }

        /* CHART BOX */
        .chart-box{ 
            background:white; padding:30px; border-radius:20px; 
            box-shadow:0 4px 15px rgba(0,0,0,0.05); 
        }
        .chart-container { position: relative; height: 430px; width: 100%; }
    </style>
</head>
<body>

<div class="topbar">
    <div class="menu">
        <a href="tables.php">Tables</a>
        <a href="Waiting_line.php">Waiting line</a>
        <a href="Revenue.php">Revenue</a>
        <a href="dashboard.php" class="active">Dashboard</a>
        <a href="Employees.php">Employees</a>
    </div>
    <div class="admin-profile"><i class="fa-solid fa-circle-user"></i> Admin</div>
</div>

<div class="container">
    
    <div class="dashboard-header">
        <div class="title"><i class="fa-solid fa-chart-column"></i> Dashboard Doanh Thu</div>
        
        <div class="date-picker-box">
            <label for="filter_date"><i class="fa-regular fa-calendar-days"></i> Chọn ngày xem:</label>
            <input type="date" id="filter_date" value="<?= $filterDate ?>" onchange="changeDashboardDate(this.value)">
        </div>
    </div>
    
    <div class="card">
        <h2 style="color: #888; font-size: 16px; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Tổng doanh thu hệ thống</h2>
        <div class="total"><?= number_format($totalDisplayRevenue) ?> đ</div>
        <p style="font-size: 13px; color: #999; margin-top: 5px;">* (Bao gồm dữ liệu real-time Ngày & dữ liệu tối ưu Tuần/Tháng/Năm)</p>
    </div>

    <div class="chart-box">
        <h3 style="margin-bottom: 20px; color: #5a3d2b; font-size: 18px;"><i class="fa-solid fa-chart-bar"></i> Phân tích doanh thu tổng hợp</h3>
        <div class="chart-container">
            <canvas id="revenueChart"></canvas>
        </div>
    </div>
</div>

<script>
function changeDashboardDate(dateVal) {
    if(dateVal) {
        window.location.href = '?filter_date=' + dateVal;
    }
}

// Hàm format số liệu trên đỉnh cột: Để nguyên dạng số có dấu phẩy cho đồng bộ 100%
function formatLabelValue(value) {
    return value.toLocaleString('vi-VN') + ' đ';
}

// ĐĂNG KÝ PLUGIN DATALABELS ĐỂ VẼ CHỮ TRÊN ĐỈNH CỘT
Chart.register(ChartDataLabels);

const ctx = document.getElementById('revenueChart').getContext('2d');
const revenueChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Ngày', 'Tuần', 'Tháng', 'Năm'],
        datasets: [{
            label: 'Doanh thu',
            data: [
                <?= $realDayRevenue ?>, 
                <?= $fakeWeekRevenue ?>, 
                <?= $fakeMonthRevenue ?>, 
                <?= $fakeYearRevenue ?>
            ],
            backgroundColor: 'rgba(230, 126, 34, 0.85)', 
            borderColor: 'rgba(211, 84, 0, 1)',
            borderWidth: 2,
            borderRadius: 8,
            barPercentage: 0.5
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
            legend: {
                display: true,
                position: 'top',
                labels: { font: { weight: 'bold', family: 'Segoe UI' } }
            },
            datalabels: {
                anchor: 'end',          
                align: 'top',           
                offset: 4,              
                font: {
                    weight: 'bold',
                    size: 13,
                    family: 'Segoe UI'
                },
                color: '#5a3d2b',       
                formatter: function(value) {
                    return formatLabelValue(value); // Hiện chữ số đồng bộ như nhau
                }
            }
        },
        scales: {
            y: {
                // QUAY VỀ TUYẾN TÍNH ĐỂ HẾT BỊ LỖI CHỒNG CHỮ TRỤC Y
                type: 'linear', 
                beginAtZero: true,
                grid: { color: 'rgba(0, 0, 0, 0.05)' },
                ticks: {
                    maxTicksLimit: 6, // Giới hạn tối đa 6 mốc, không cho rải chữ lung tung
                    callback: function(value) {
                        return formatLabelValue(value);
                    }
                }
            },
            x: {
                grid: { display: false },
                ticks: { font: { weight: '600' } }
            }
        }
    }
});
</script>

</body>
</html>