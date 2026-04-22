<?php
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
}

/* CÓ KHÁCH */
.has-data{
    background:#fff5e6;
    border-left:6px solid orange;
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
</div>

<!-- FLOOR -->
<div class="floor">
    <button>1st Floor</button>
</div>

<!-- TABLES -->
<div class="tables">
<?php foreach($tables as $id): ?>
<div class="card" id="table-<?= $id ?>" onclick="openModal(<?= $id ?>)">
    <h3><?= str_pad($id,2,"0",STR_PAD_LEFT) ?></h3>
    <p id="note-<?= $id ?>"></p>
</div>
<?php endforeach; ?>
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
       <button onclick="goMenu()">Đặt món</button>
    </div>
</div>

<script>
let currentTable = null;

function openModal(id){
    currentTable = id;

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

        if(name){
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
    window.location.href = "orders.php?table=" + currentTable;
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

            if (status === 1) {
                table.classList.add("has-data"); // vàng
            }

            if (status === 2) {
                table.classList.add("processing"); // xanh dương
            }
        }
    })
    .catch(err => console.error("Lỗi load table:", err));
}

// chạy lần đầu
loadTableStatus();

// chạy mỗi 2 giây
setInterval(loadTableStatus, 2000);
</script>

</body>
</html>