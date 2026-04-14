<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Restaurant Dashboard</title>

<style>

/* ===== RESET ===== */
*{margin:0;padding:0;box-sizing:border-box;}
body{font-family:Segoe UI;background:#f4f6fb;}

/* ===== LAYOUT ===== */
.container{
    display:flex;
    height:100vh;
}

/* ===== SIDEBAR ===== */
.sidebar{
    width:220px;
    background:#2c1f1a;
    color:white;
    padding:20px;
}

.sidebar h2{
    margin-bottom:30px;
    color:#ffb366;
}

.sidebar a{
    display:block;
    padding:12px;
    margin-bottom:10px;
    border-radius:8px;
    cursor:pointer;
    color:#ddd;
    text-decoration:none;
}

.sidebar a:hover{
    background:#ff9900;
    color:white;
}

.sidebar a.active{
    background:#ff9900;
    color:white;
}

/* ===== CONTENT ===== */
.content{
    flex:1;
    padding:20px;
}

/* ===== DASHBOARD ===== */
.dashboard-empty{
    margin-top:50px;
    text-align:center;
    font-size:20px;
    color:#888;
}

/* ===== TABLE ===== */
.table{
    width:100%;
    background:white;
    border-radius:12px;
    overflow:hidden;
}

.table th{
    background:#f2f2f2;
}

.table td, .table th{
    padding:12px;
    text-align:center;
}

/* ===== STATUS ===== */
.status-done{color:green;font-weight:bold;}
.status-doing{color:orange;font-weight:bold;}
.status-cancel{color:red;font-weight:bold;}

/* ===== BUTTON ===== */
.cancel-btn{
    background:#ff4d4d;
    color:white;
    border:none;
    padding:6px 12px;
    border-radius:6px;
    cursor:pointer;
}

.cancel-btn:hover{
    background:#cc0000;
}

/* ===== CARDS ===== */
.cards{
    display:flex;
    gap:20px;
    margin-bottom:20px;
}

.card{
    flex:1;
    background:white;
    padding:20px;
    border-radius:12px;
}

/* ===== CHART ===== */
.chart-box{
    background:white;
    padding:20px;
    border-radius:12px;
    height:400px;
}

.chart-controls{
    margin:10px 0;
}

.btn-toggle{
    padding:6px 12px;
    border:none;
    background:#eee;
    border-radius:6px;
    cursor:pointer;
}

.btn-toggle.active{
    background:#ff9900;
    color:white;
}

canvas{
    width:100%!important;
    height:300px!important;
}

</style>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

</head>

<body>

<div class="container">

<!-- SIDEBAR -->
<div class="sidebar">
    <h2>🍽️ Restaurant</h2>

    <a class="active" onclick="showPage('dashboard', this)">Dashboard</a>
    <a onclick="showPage('orders', this)">Orders</a>
    <a onclick="showPage('revenue', this)">Revenue</a>
</div>

<!-- CONTENT -->
<div class="content">

<!-- ORDERS -->
<div id="orders" class="page" style="display:none;">
   <div class="top-menu">
    <a href="tables.php" class="active">Tables</a>
    <a href="Waiting line.php">Waiting line</a>
    <a href="revenue.php">Revenue</a>
    <a href="employees.php">Employees</a>
</div>

<h2>📋Orders</h2>

    <table class="table">
        <tr>
            <th>ID</th>
            <th>Bàn</th>
            <th>Thời gian</th>
            <th>Trạng thái</th>
            <th>Hành động</th>
        </tr>

        <tr>
<td>#001</td>
            <td>Bàn 1</td>
            <td>10:30</td>
            <td class="status-done">Hoàn thành</td>
            <td><button class="cancel-btn">Hủy</button></td>
        </tr>

        <tr>
            <td>#002</td>
            <td>Bàn 2</td>
            <td>11:00</td>
            <td class="status-doing">Đang làm</td>
            <td><button class="cancel-btn">Hủy</button></td>
        </tr>

        <tr>
            <td>#003</td>
            <td>Bàn 3</td>
            <td>12:30</td>
            <td class="status-cancel">Hủy món</td>
            <td><button class="cancel-btn">Hủy</button></td>
        </tr>
    </table>
</div>

<!-- REVENUE -->
<div id="revenue" class="page" style="display:none;">
    <h2>📊 Doanh thu</h2>

    <div class="cards">
        <div class="card">
            <h4>Today</h4>
            <p>$987</p>
        </div>

        <div class="card">
            <h4>Total Orders</h4>
            <p>853</p>
        </div>

        <div class="card">
            <h4>Active</h4>
            <p>36</p>
        </div>
    </div>

    <div class="chart-box">

        <div class="chart-controls">
            <button class="btn-toggle active" onclick="changeChart('week',this)">Tuần</button>
            <button class="btn-toggle" onclick="changeChart('month',this)">Tháng</button>
        </div>

        <canvas id="chart"></canvas>
    </div>

</div>

</div>
</div>

<script>

/* ===== CHUYỂN TAB ===== */
function showPage(page, el){
    document.querySelectorAll(".page").forEach(p=>p.style.display="none");
    document.getElementById(page).style.display="block";

    document.querySelectorAll(".sidebar a").forEach(a=>a.classList.remove("active"));
    el.classList.add("active");
}

/* ===== CHART ===== */
const dataSet = {
    week:{
        labels:["T2","T3","T4","T5","T6","T7","CN"],
        data:[650,840,720,987,1200,1500,1350]
    },
    month:{
        labels:["W1","W2","W3","W4"],
        data:[5400,6200,5800,7100]
    }
};

const ctx = document.getElementById("chart");

const chart = new Chart(ctx,{
    type:"bar",
    data:{
        labels:dataSet.week.labels,
        datasets:[{
            data:dataSet.week.data,
            backgroundColor:"#ff9900",
            borderRadius:10
        }]
    },
    options:{
        responsive:true,
        maintainAspectRatio:false,
        plugins:{legend:{display:false}}
    }
});

function changeChart(type,btn){
    document.querySelectorAll(".btn-toggle").forEach(b=>b.classList.remove("active"));
    btn.classList.add("active");

    chart.data.labels = dataSet[type].labels;
    chart.data.datasets[0].data = dataSet[type].data;
    chart.update();
}

</script>

</body>
</html>