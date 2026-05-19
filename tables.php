<?php
$tables = range(1,10);

date_default_timezone_set("Asia/Ho_Chi_Minh");
$tables = range(1,10);
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Tables</title>

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#f4f6fb;
}

/* TOPBAR */
.topbar{
    background:#fff;
    padding:15px 20px;
    display:flex;
    align-items:center;
    gap:30px;
    border-bottom:1px solid #ddd;
}

.clock{
    margin-left: auto; /* 👈 THÊM DÒNG NÀY */
}

.logo{
    background:#2c1f1a;
    color:#ffb366;
    padding:10px;
    border-radius:8px;
}

.menu a{
    margin-right:20px;
    text-decoration:none;
    color:#666;
    font-weight:500;
}

.menu a.active{
    color:#ff9900;
    border-bottom:2px solid #ff9900;
}

/* ===== TIME ===== */
.clock{
    background:#f5e6d3;
    padding:8px 15px;
    border-radius:20px;
    color:#5a3d2b;
    font-weight:500;
    display:flex;
    align-items:center;
    gap:8px;
}

/* FLOOR */
.floor{
    padding:15px 20px;
}

.floor button{
    padding:6px 12px;
    border:none;
    border-radius:8px;
    margin-right:10px;
    background:#ff9900;
    color:white;
}
/* ===== LAYOUT ===== */
.layout{
    display:flex;
    gap:20px;
    padding:0 20px;
}

.left-side{
    flex:2;
}

.right-side{
    flex:1;
    background:#ffe0c7;
    border:2px solid #2e8b57;
    border-radius:12px;
    padding:20px;
    min-height:500px;
}

.order-item{
    background:white;
    padding:10px;
    border-radius:8px;
    margin-bottom:10px;
}
/* GRID */
.tables{
    padding:0 20px;
    display:grid;
    grid-template-columns:repeat(3,1fr);
    gap:15px;
}

/* CARD */
.card{
    background:#eee;
    border-radius:12px;
    padding:15px;
    cursor:pointer;
    transition:0.2s;
}
.card:hover{
    transform:scale(1.03);
}

/* CÓ KHÁCH */
.has-data {
    background: #fff5e6;
    border-left: 6px solid orange;
}

/* 🔴 đang nấu */
.processing {
    /* background: #ffe5e5 !important;
    border-left: 6px solid red; */
    background: #e6ffe6 !important;
    border-left: 6px solid green;
}

.order-btn{
    width:100%;
    padding:12px;
    border:none;
    border-radius:8px;
    background:#ff9900;
    color:white;
    margin-top:15px;
    cursor:pointer;
}

/* 🟢 hoàn thành(cái này chưa liên quan) */
.done {
    background: #e6ffe6 !important;
    border-left: 6px solid green;
}

/* BOTTOM */
.bottom{
    margin:20px;
    background:white;
    padding:12px;
    border-radius:12px;
    display:flex;
    justify-content:space-between;
}

/* TOAST */

.toast{

    position: fixed;

    top: 25px;

    right: 25px;

    background: #1f2937;

    color: white;

    padding: 14px 22px;

    border-radius: 12px;

    font-weight: 600;

    opacity: 0;

    transform: translateY(-20px);

    transition: .3s;

    z-index: 9999;
}

.toast.show{

    opacity: 1;

    transform: translateY(0);
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    top:0;left:0;
    width:100%;height:100%;
    background:rgba(0,0,0,0.5);
    justify-content:center;
    align-items:center;
}

.modal-box{
    background:white;
    padding:20px;
    border-radius:12px;
    width:300px;
}

.modal-box input{
    width:100%;
    padding:8px;
    margin-bottom:10px;
}

.modal-box button{
    width:100%;
    padding:10px;
    border:none;
    background:#ff9900;
    color:white;
    border-radius:8px;
     margin-top:10px; 
}
</style>

</head>

<body>

<!-- TOPBAR -->
<div class="topbar">
    <div class="logo">🍽️</div>

    <div class="menu">
        <a class="active">Tables</a>
        <a href="waiting line.php">Waiting Line</a>
        <a href="employees.php">Employees</a>
        <a href="revenue.php">Revenue</a>
    </div>

    <!-- CLOCK -->
    <div class="clock" id="clock">
        <i class="fa-solid fa-clock"></i>
    </div>
</div>

<!-- FLOOR -->
<div class="floor">
    <button>1st Floor</button>
</div>

<div class="layout">

<div class="left-side">

<!-- TABLES -->
<div class="tables">
<?php foreach($tables as $id): ?>
<div class="card" id="table-<?= $id ?>" onclick="openModal(<?= $id ?>)">
    <h3><?= str_pad($id,2,"0",STR_PAD_LEFT) ?></h3>
    <p id="note-<?= $id ?>"></p>
</div>
<?php endforeach; ?>
</div>
</div>

<!-- RIGHT -->
<div class="right-side">

    <h2 id="order-title">
        Đơn hàng của bàn đang chọn
    </h2>

    <div id="order-list">
        <p>Chọn bàn để xem món</p>
    </div>

</div>

</div>

<!-- BOTTOM -->
<div class="bottom">
    <div>Seats: 10 tables</div>
    <a href="login.php">LOG OUT</a>
</div>

<!-- MODAL -->
<div id="modal" class="modal">
    <div class="modal-box">
        <h3>Bàn <span id="tableId"></span></h3>

        <input id="customerName" placeholder="Tên khách">
        <input id="people" type="number" placeholder="Số người">
        <input id="note" placeholder="Ghi chú">

       <button onclick="saveInfo()">Lưu</button>
      
    </div>
</div>

<script>
/* ===== CLOCK ===== */
    function updateClock(){
    let now = new Date();

    let day = now.getDate().toString().padStart(2,'0');
    let month = (now.getMonth()+1).toString().padStart(2,'0');
    let year = now.getFullYear();

    let hours = now.getHours().toString().padStart(2,'0');
    let minutes = now.getMinutes().toString().padStart(2,'0');
    let seconds = now.getSeconds().toString().padStart(2,'0');

    document.getElementById("clock").innerHTML =
        `<i class="fa-solid fa-clock"></i> ${day}/${month}/${year}, ${hours}:${minutes}:${seconds}`;
}

setInterval(updateClock,1000);
updateClock();

let currentTable = null;

function openModal(id){

    currentTable = id;

    let name = localStorage.getItem("name_"+id);

    if(name){

        showOrders(id);

        return;
    }

    document.getElementById("modal").style.display="flex";

    document.getElementById("tableId").innerText = id;

    document.getElementById("customerName").value =
        localStorage.getItem("name_"+id) || "";

    document.getElementById("people").value =
        localStorage.getItem("people_"+id) || "";

    document.getElementById("note").value =
        localStorage.getItem("note_"+id) || "";
}

function saveInfo(){

    let name = document.getElementById("customerName").value;
    let people = document.getElementById("people").value;
    let note = document.getElementById("note").value;

    // lưu DB
    fetch('update_table.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `id=${currentTable}&status=1`
    });

    // (giữ localStorage nếu bạn muốn)
    localStorage.setItem("name_"+currentTable, name);
    localStorage.setItem("people_"+currentTable, people);
    localStorage.setItem("note_"+currentTable, note);

    // cập nhật UI
    updateTables();
    loadTableStatus();

    document.getElementById("modal").style.display="none";
}

/* UPDATE UI */
function updateTables(){
    for(let i=1;i<=10;i++){
        let table = document.getElementById("table-"+i);
        let name = localStorage.getItem("name_"+i);
        let note = localStorage.getItem("note_"+i);
        let people = localStorage.getItem("people_"+i);

        table.className = "card";

  let ordered = localStorage.getItem(
    "ordered_"+i
);

if(ordered){
    table.classList.add("done");
}
else if(name){
    table.classList.add("has-data");
}
        document.getElementById("note-"+i).innerText =
    (note || "") + (people ? " - " + people + " người" : "");
    }
}

/* LOAD */
window.onload = function() {
    updateTables();      // hiển thị text (localStorage)
    loadTableStatus();   // hiển thị màu từ DB
};
/* CLOSE MODAL */
window.onclick = function(e){
    if(e.target.id==="modal"){
        document.getElementById("modal").style.display="none";
    }
}
function goMenu(){
    localStorage.setItem(
        "ordered_"+currentTable,
        "1"
    );

    let name = localStorage.getItem(
        "name_"+currentTable
    );

    if(!name){

        alert("Vui lòng nhập thông tin khách hàng trước!");

        return;
    }

    // đổi bàn sang màu xanh
    localStorage.setItem(
        "ordered_"+currentTable,
        "1"
    );

    updateTables();

    window.location.href =
        "orders.php?table=" + currentTable;
}
// ================= LOAD TABLE STATUS =================
function loadTableStatus() {

    fetch('get_tables_status.php')
    .then(res => res.json())
    .then(data => {

        console.log("TABLE DATA:", data); // debug

        for (let i = 1; i <= 10; i++) {

            let table = document.getElementById("table-" + i);
            if (!table) continue;

            // reset
            table.className = "card";

            // FIX: tránh undefined gây mất màu
            let status = data[i] !== undefined ? Number(data[i]) : 0;

            // 0: trống
            // 1: có khách
            // 2: đang làm

            let name = localStorage.getItem("name_"+i);
            if (name && status !== 2) {
                table.classList.add("has-data");
            }
let ordered = localStorage.getItem(
    "ordered_" + i
);

            if (ordered) {

                table.classList.add("done");

            }
            else if (status === 1) {

                table.classList.add("has-data");

            }
            else if (status === 2) {

                table.classList.add("processing");

            }
        }
    })
    .catch(err => console.error("Lỗi load table:", err));
}

// chạy lần đầu
loadTableStatus();

// chạy mỗi 2 giây
setInterval(loadTableStatus, 2000);
function showOrders(tableId){

    document.getElementById("order-title").innerText =
        "Đơn hàng của Bàn " + tableId;

    // Lấy từ API database thay vì localStorage
    fetch('get_orders.php')
    .then(res => res.json())
    .then(allOrders => {
        
        // Filter chỉ lấy order của bàn này
        let tableOrders = allOrders.filter(order => order.idBan == tableId);
        
        console.log("showOrders(" + tableId + "):", tableOrders); // DEBUG

        let html = "";

        if(tableOrders.length === 0){
            html = `
                <p>Chưa có món</p>

                <button onclick="goMenu()"
                    class="order-btn">
                    Đặt món
                </button>
            `;
        } else {
            tableOrders.forEach(order => {
                html += "<h4>Đơn #" + order.id + "</h4>";
                
                order.items.forEach(item => {
                    html += `
                        <div class="order-item">
                            ${item.TenMonAn} x${item.SoLuong}
                        </div>
                    `;
                });
            });

            // Thêm nút "Thanh toán" nếu có order
            html += `
                <hr>
                <button onclick="finishTable(${tableId})" style="
                    width: 100%;
                    padding: 10px;
                    background: #ff6b6b;
                    color: white;
                    border: none;
                    border-radius: 8px;
                    cursor: pointer;
                    font-weight: bold;
                    margin-bottom: 10px;
                "> Hoàn thành bàn </button>
                <button onclick="goMenu()" style="
                    width: 100%;
                    padding: 10px;
                    background: #2c1f1a;
                    color: white;
                    border: none;
                    border-radius: 8px;
                    cursor: pointer;
                    font-weight: bold;
                ">🍽️ Đặt món</button>
            `;
        }

        document.getElementById("order-list").innerHTML = html;
    })
    .catch(err => console.error("Lỗi lấy order:", err));
}

// =======================
// XÓA ORDER VÀ RESET BÀN
// =======================
function finishTable(tableId) {

    if (!confirm("Hoàn thành bàn " + tableId + "?")) {
        return;
    }

    fetch('finish_table.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `table_id=${tableId}`
    })
    .then(res => res.json())
    .then(data => {

        if (data.status === 'success') {
            alert("✅ Đã hoàn thành! Bàn đã được reset.");

            // Reset localStorage của bàn
            localStorage.removeItem("name_" + tableId);
            localStorage.removeItem("people_" + tableId);
            localStorage.removeItem("note_" + tableId);
            localStorage.removeItem(
                "ordered_" + tableId
            );

            // Refresh UI
            updateTables();
            loadTableStatus();

            // Xóa dữ liệu trên right-side
            document.getElementById("order-list").innerHTML = "<p>Chọn bàn để xem món</p>";
            document.getElementById("order-title").innerText = "Đơn hàng của bàn đang chọn";
        }
    })
    .catch(err => console.error("Lỗi hoàn thành bàn:", err));
}

// =======================
// SHOW TOAST KHI ORDER
// =======================

if(
    sessionStorage.getItem(
        "orderSuccess"
    ) === "1"
){

    showToast(
        "Đã gửi món xuống bếp!"
    );

    sessionStorage.removeItem(
        "orderSuccess"
    );
    
// CHECK TOAST TỪ BẾP

setInterval(()=>{

    const doneMsg =

    localStorage.getItem(
        "doneToast"
    );

    if(doneMsg){

        showToast(doneMsg);

        localStorage.removeItem(
            "doneToast"
        );
    }

},1000);
}

// =======================
// TOAST
// =======================

function showToast(message){

    let toast =
    document.getElementById("toast");

    // chưa có thì tạo
    if(!toast){

        toast =
        document.createElement("div");

        toast.id = "toast";

        toast.className = "toast";

        document.body.appendChild(toast);
    }

    toast.innerText = message;

    toast.classList.add("show");

    setTimeout(()=>{

        toast.classList.remove("show");

    },2500);
}

</script>

</body>
</html>
