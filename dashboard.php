<?php
// Bật hiển thị lỗi nếu có để không bị trắng trang
ini_set('display_errors', 1);
error_reporting(E_ALL);

require_once 'config/connect.php';

// 1. LẤY NGÀY LỌC ĐỘNG (Mặc định là ngày hôm nay nếu chưa chọn)
$filterDate = isset($_GET['filter_date']) ? $_GET['filter_date'] : date('Y-m-d');

// Tách lấy Năm, Tháng, Ngày của ngày ĐANG CHỌN để tính toán
$currentYear  = (int)date('Y', strtotime($filterDate));
$currentMonth = (int)date('m', strtotime($filterDate));
$currentDay   = (int)date('d', strtotime($filterDate)); 

// MỐC THỜI GIAN THỰC TẾ NGOÀI ĐỜI THỰC
$todayStr = date('Y-m-d'); 
$todayTimestamp = strtotime($todayStr); // Dùng mốc này để chặn mọi dữ liệu tương lai
$filterTimestamp = strtotime($filterDate); // Mốc ngày đang chọn để ẩn bớt cột trên biểu đồ

// ==========================================
// 2. TÍNH TOÁN DOANH THU TỪNG NGÀY TRONG THÁNG
// ==========================================
$daysInMonth = cal_days_in_month(CAL_GREGORIAN, $currentMonth, $currentYear);
$monthlyDataCleaned = []; // Mảng lưu trữ doanh thu chuẩn của từng ngày [1 -> 31]
$chartLabels = [];
$chartData   = [];

for ($d = 1; $d <= $daysInMonth; $d++) {
    $dateString = sprintf('%04d-%02d-%02d', $currentYear, $currentMonth, $d);
    $loopTimestamp = strtotime($dateString);
    
    // Nếu ngày trong vòng lặp lớn hơn NGÀY THỰC TẾ NGOÀI ĐỜI THỰC -> Tương lai tuyệt đối = 0đ
    if ($loopTimestamp > $todayTimestamp) {
        $dayRev = 0;
    } else {
        // Quét số THẬT từ Database cho các ngày từ hiện tại trở về quá khứ
        $sqlCheckDay = "SELECT SUM(TongTien) as revenue FROM donhang WHERE DATE(NgayGio) = '$dateString'";
        $resCheckDay = $conn->query($sqlCheckDay);
        
        $realRev = 0;
        if ($resCheckDay && $row = $resCheckDay->fetch_assoc()) {
            $realRev = $row['revenue'] ? (float)$row['revenue'] : 0;
        }
        
        if ($dateString === $todayStr) {
            // LÀ NGÀY HÔM NAY THỰC TẾ: Lấy 100% số thật từ DB
            $dayRev = $realRev;
        } else {
            // LÀ NGÀY QUÁ KHỨ THỰC TẾ: Tạo số giả lập nền + cộng dồn số thật
            $hashNum = hexdec(substr(md5($dateString), 0, 4)); 
            $fakeBase = 4000000 + ($hashNum % 11) * 200000; 
            $dayRev = $fakeBase + $realRev;
        }
    }
    
    // Lưu vào mảng chính xác để tính toán tổng tuần/tháng/năm
    $monthlyDataCleaned[$d] = $dayRev;

    // Đổ vào biểu đồ: XỬ LÝ ẨN CỘT THEO NGÀY ĐANG XEM
    $chartLabels[] = "Ngày " . $d;
    if ($loopTimestamp > $filterTimestamp) {
        $chartData[] = null; // Nếu vượt quá ngày đang chọn -> Ẩn cột trên Chart
    } else {
        $chartData[] = $dayRev; // Nếu là tương lai thực tế thì giá trị ở trên đã ép về 0 nên cột sẽ bằng 0đ
    }
}

// ==========================================
// 3. TÍNH TOÁN CÁC Ô CARD SỐ LIỆU THEO LỊCH TUẦW THỰC TẾ
// ==========================================
// --- A. Doanh thu đúng NGÀY đang chọn ---
$realDayRevenue = isset($monthlyDataCleaned[$currentDay]) ? $monthlyDataCleaned[$currentDay] : 0; 

// --- B. Doanh thu TUẦN CHUẨN ---
$dayOfWeek = date('w', $filterTimestamp); 
$startOfWeekTimestamp = strtotime("-$dayOfWeek days", $filterTimestamp);
$realWeekRevenue = 0;
$weekStartStr = date('d/m', $startOfWeekTimestamp);
$weekEndStr = '';

for ($i = 0; $i < 7; $i++) {
    $loopTimestamp = strtotime("+$i days", $startOfWeekTimestamp);
    $lYear  = (int)date('Y', $loopTimestamp);
    $lMonth = (int)date('m', $loopTimestamp);
    $lDay   = (int)date('d', $loopTimestamp);
    $lDateString = date('Y-m-d', $loopTimestamp);
    
    if ($i == 6) { $weekEndStr = date('d/m', $loopTimestamp); }

    // Nếu ngày trong tuần này vượt quá NGÀY THỰC TẾ -> Cộng 0đ
    if ($loopTimestamp > $todayTimestamp) {
        $realWeekRevenue += 0;
    } else {
        if ($lYear == $currentYear && $lMonth == $currentMonth) {
            $realWeekRevenue += $monthlyDataCleaned[$lDay];
        } else {
            $sqlW = "SELECT SUM(TongTien) as revenue FROM donhang WHERE DATE(NgayGio) = '$lDateString'";
            $resW = $conn->query($sqlW);
            $wReal = 0;
            if ($resW && $rowW = $resW->fetch_assoc()) {
                $wReal = $rowW['revenue'] ? (float)$rowW['revenue'] : 0;
            }
            
            if ($lDateString === $todayStr) {
                $realWeekRevenue += $wReal;
            } else {
                $hashNumW = hexdec(substr(md5($lDateString), 0, 4));
                $wFake = 4000000 + ($hashNumW % 11) * 200000;
                $realWeekRevenue += ($wFake + $wReal);
            }
        }
    }
}

// --- C. Doanh thu THÁNG (Tổng của mảng đã xử lý chặn tương lai ở trên) ---
$realMonthRevenue = array_sum($monthlyDataCleaned);

// --- D. Doanh thu NĂM ---
$sqlYearReal = "SELECT SUM(TongTien) as revenue FROM donhang WHERE YEAR(NgayGio) = $currentYear AND DATE(NgayGio) <= '$todayStr'";
$resYearReal = $conn->query($sqlYearReal);
$yearRealRevenue = 0;
if ($resYearReal && $rowY = $resYearReal->fetch_assoc()) {
    $yearRealRevenue = $rowY['revenue'] ? (float)$rowY['revenue'] : 0;
}
$realYearRevenue = 120450000 + $yearRealRevenue; 
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Doanh Thu Theo Tháng</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels@2.0.0"></script>
    
    <style>
        *{ margin:0; padding:0; box-sizing:border-box; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body{ background:#f4f7f6; color: #333; }

        .topbar {
            background: #ffffff; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center;
            border-bottom: 1px solid #eee; box-shadow: 0 2px 10px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000;
        }
        .menu { display: flex; gap: 25px; }
        .menu a { text-decoration: none; color: #666; font-weight: 600; font-size: 15px; padding: 8px 0; transition: 0.3s; border-bottom: 3px solid transparent; }
        .menu a:hover, .menu a.active { color: #5a3d2b; border-bottom: 3px solid #5a3d2b; }
        .admin-profile { font-weight: bold; color: #555; display: flex; align-items: center; gap: 8px; }

        .container{ max-width:1200px; margin: 30px auto; padding: 0 20px; }
        
        .dashboard-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 25px; }
        .title{ font-size:26px; font-weight:bold; color:#5a3d2b; display: flex; align-items: center; gap: 12px; }
        
        .date-picker-box {
            background: white; padding: 8px 15px; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.05);
            display: flex; align-items: center; gap: 10px; font-weight: 600; color: #5a3d2b;
        }
        .date-picker-box input[type="date"] { border: 1px solid #ddd; padding: 6px 10px; border-radius: 6px; outline: none; }

        /* ĐÃ ĐƯA VỀ LẠI GRID HÀNG NGANG 4 Ô */
        .cards-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 25px;
        }
        .card {
            background: white; padding: 20px; border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.04);
            border-left: 5px solid #5a3d2b;
        }
        .card.card-day { border-left-color: #2ecc71; }
        .card.card-week { border-left-color: #3498db; }
        .card.card-month { border-left-color: #e67e22; }
        .card.card-year { border-left-color: #9b59b6; }
        
        .card-title { font-size: 13px; color: #888; text-transform: uppercase; font-weight: 600; }
        .card-value { font-size: 22px; font-weight: bold; color: #333; margin-top: 5px; }

        /* KHỐI BIỂU ĐỒ NẰM BÊN DƯỚI DÀN TRẢI ĐẦY ĐỦ KHÔNG GIAN */
        .chart-box{ background:white; padding:30px; border-radius:20px; box-shadow:0 4px 15px rgba(0,0,0,0.05); }
        
        .chart-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        
        .toggle-chart-btn {
            background: #f4f7f6;
            border: 1px solid #e0e0e0;
            padding: 8px 14px;
            border-radius: 8px;
            cursor: pointer;
            font-size: 13px;
            font-weight: 600;
            color: #5a3d2b;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: all 0.2s ease;
        }
        .toggle-chart-btn:hover {
            background: #5a3d2b;
            color: white;
            border-color: #5a3d2b;
        }

        .chart-container { position: relative; height: 380px; width: 100%; }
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
        <div class="title"><i class="fa-solid fa-chart-line"></i> Doanh Thu Tháng <?= sprintf('%02d', $currentMonth) ?>/<?= $currentYear ?></div>
        
        <div class="date-picker-box">
            <label for="filter_date"><i class="fa-regular fa-calendar-days"></i> Chọn ngày xem:</label>
            <input type="date" id="filter_date" value="<?= $filterDate ?>" onchange="changeDashboardDate(this.value)">
        </div>
    </div>
    
    <div class="cards-grid">
        <div class="card card-day">
            <div class="card-title">Doanh thu ngày (<?= date('d/m', strtotime($filterDate)) ?>)</div>
            <div class="card-value"><?= number_format($realDayRevenue) ?> đ</div>
        </div>
        <div class="card card-week">
            <div class="card-title">Doanh thu tuần (<?= $weekStartStr ?> - <?= $weekEndStr ?>)</div>
            <div class="card-value"><?= number_format($realWeekRevenue) ?> đ</div>
        </div>
        <div class="card card-month">
            <div class="card-title">Tổng Tháng <?= sprintf('%02d', $currentMonth) ?>/<?= $currentYear ?></div>
            <div class="card-value"><?= number_format($realMonthRevenue) ?> đ</div>
        </div>
        <div class="card card-year">
            <div class="card-title">Tổng Năm <?= $currentYear ?></div>
            <div class="card-value"><?= number_format($realYearRevenue) ?> đ</div>
        </div>
    </div>

    <div class="chart-box">
        <div class="chart-header">
            <h3 style="color: #5a3d2b; font-size: 16px;"><i class="fa-solid fa-chart-bar"></i> Biểu đồ chi tiết doanh thu các ngày trong tháng</h3>
            
            <button class="toggle-chart-btn" id="toggleChartBtn" onclick="toggleChartType()">
                <i class="fa-solid fa-chart-line"></i> Chuyển sang biểu đồ đường
            </button>
        </div>
        <div class="chart-container">
            <canvas id="monthlyChart"></canvas>
        </div>
    </div>
</div>

<script>
// 1. HÀM CHUYỂN ĐỔI NGÀY TRÊN LỊCH (GIỮ NGUYÊN)
function changeDashboardDate(dateVal) {
    if(dateVal) { window.location.href = '?filter_date=' + dateVal; }
}

// 2. LẤY DỮ LIỆU TỪ PHP SANG JAVASCRIPT
const targetActiveDay = <?= $currentDay ?>;
const chartLabelsData = <?= json_encode($chartLabels) ?>;
const chartValuesData = <?= json_encode($chartData) ?>;

Chart.register(ChartDataLabels);

// 3. XỬ LÝ LƯU TRẠNG THÁI BIỂU ĐỒ VÀO LOCALSTORAGE
// Nếu chưa từng bấm nút thì mặc định ban đầu luôn là 'bar' (Cột)
let currentChartType = localStorage.getItem('preferredChartType') || 'bar'; 
let monthlyChart = null;
const ctx = document.getElementById('monthlyChart').getContext('2d');

// 4. HÀM KHỞI TẠO BIỂU ĐỒ
function initChart(type) {
    if (monthlyChart) {
        monthlyChart.destroy(); 
    }

    const datasetConfig = {
        label: 'Doanh thu ngày (VNĐ)',
        data: chartValuesData,
        borderWidth: type === 'bar' ? 1 : 3,
        borderRadius: type === 'bar' ? 4 : 0,
        barPercentage: 0.7,
        fill: type === 'line' ? true : false, 
        backgroundColor: type === 'bar' ? 'rgba(230, 126, 34, 0.85)' : 'rgba(230, 126, 34, 0.15)',
        borderColor: 'rgba(211, 84, 0, 1)',
        tension: type === 'line' ? 0.25 : 0, 
        pointBackgroundColor: 'rgba(211, 84, 0, 1)',
        pointRadius: type === 'line' ? 4 : 0,
        pointHoverRadius: 6
    };

    monthlyChart = new Chart(ctx, {
        type: type,
        data: {
            labels: chartLabelsData,
            datasets: [datasetConfig]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                datalabels: {
                    anchor: 'end',
                    align: 'top',
                    offset: 2,
                    font: {
                        weight: 'bold',
                        size: 11,
                        family: 'Segoe UI'
                    },
                    color: '#d35400',
                    formatter: function(value, context) {
                        if (value === null || value === 0) return null; 
                        if ((context.dataIndex + 1) === targetActiveDay) {
                            return value.toLocaleString('vi-VN') + ' đ';
                        }
                        return null; 
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grace: '10%', 
                    grid: { color: 'rgba(0, 0, 0, 0.03)' },
                    ticks: {
                        callback: function(value) {
                            return (value / 1000000).toLocaleString('vi-VN') + ' Triệu';
                        }
                    }
                },
                x: { 
                    grid: { display: false }, 
                    ticks: { 
                        font: { size: 10 },
                        maxRotation: 45,
                        minRotation: 45
                    } 
                }
            }
        }
    });

    // Cập nhật lại phần chữ và icon của nút bấm cho đúng với trạng thái đang hiển thị
    updateButtonUI(type);
}

// 5. HÀM CẬP NHẬT GIAO DIỆN NÚT BẤM
function updateButtonUI(type) {
    const btn = document.getElementById('toggleChartBtn');
    if (type === 'line') {
        btn.innerHTML = '<i class="fa-solid fa-chart-bar"></i> Chuyển sang biểu đồ cột';
    } else {
        btn.innerHTML = '<i class="fa-solid fa-chart-line"></i> Chuyển sang biểu đồ đường';
    }
}

// 6. HÀM XỬ LÝ KHI BẤM NÚT CHUYỂN ĐỔI (CÓ LƯU TRẠNG THÁI)
function toggleChartType() {
    if (currentChartType === 'bar') {
        currentChartType = 'line';
    } else {
        currentChartType = 'bar';
    }
    
    // Lưu lựa chọn của người dùng vào trình duyệt
    localStorage.setItem('preferredChartType', currentChartType);
    initChart(currentChartType);
}

// Chạy lần đầu tiên khi mở trang hoặc sau khi reload: Tự động check trạng thái cũ để vẽ
initChart(currentChartType);
</script>

</body>
</html>