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

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    margin:0;
    font-family:Segoe UI;
    background:#f4f6fb;
}

/* ===== TOPBAR ===== */

.topbar{
background:white;
padding:14px 30px;
display:flex;
justify-content:space-between;
align-items:center;
box-shadow:0 2px 10px rgba(0,0,0,0.06);
}

.menu{
display:flex;
gap:25px;
flex-wrap:wrap;
}

.menu a{
text-decoration:none;
font-weight:600;
color:#666;
padding-bottom:6px;
transition:0.3s;
}

.menu a:hover{
color:#d4a373;
}

.menu a.active{
color:#d4a373;
border-bottom:3px solid #d4a373;
}

/* ===== HEADER ===== */

.header{
display:flex;
justify-content:space-between;
align-items:center;
padding:30px;
flex-wrap:wrap;
gap:20px;
background:#f5f2ed;
}

.logo{
display:flex;
align-items:center;
gap:15px;
}

.logo i{
font-size:38px;
color:#d4a373;
}

.logo h1{
font-size:34px;
color:#5a3d2b;
}

.logo p{
font-size:14px;
color:#777;
margin-top:5px;
}

.clock-box{
background:white;
padding:12px 20px;
border-radius:16px;
box-shadow:0 4px 12px rgba(0,0,0,0.08);
font-weight:600;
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
    background:#f8e7d5;
    border:2px solid #d6b38a;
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
    position: relative;
    transition:0.2s;
}
.card:hover{
    transform:scale(1.03);
}

.table-info{

    margin-top:12px;

    display:flex;

    flex-direction:column;

    gap:6px;
}

.table-info .customer{

    font-size:15px;

    font-weight:700;

    color:#2c1f1a;

    word-break:break-word;
}

.table-info .people{

    font-size:13px;

    color:#666;
}

.table-info .note{

    font-size:13px;

    color:#888;

    line-height:1.4;

    word-break:break-word;

    background:rgba(255,255,255,0.6);

    padding:6px 8px;

    border-radius:8px;

    margin-top:4px;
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

/* 🟢 hoàn thành*/
.done {
    background: #e6ffe6 !important;
    border-left: 6px solid green;
}
/* ===== BELL ===== */

.done-bell{

    position:absolute;

    top:10px;

    right:10px;

    width:34px;

    height:34px;

    border-radius:50%;

    background:#facc15;

    color:#92400e;

    display:none;

    align-items:center;

    justify-content:center;

    font-size:18px;

    box-shadow:
    0 4px 12px rgba(0,0,0,0.2);

    animation:
    bellRing 1s infinite;
}

.done-bell.show{

    display:flex;
}

@keyframes bellRing{

0%{
transform:rotate(0);
}

25%{
transform:rotate(15deg);
}

50%{
transform:rotate(-15deg);
}

75%{
transform:rotate(10deg);
}

100%{
transform:rotate(0);
}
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

    width:420px;

    padding:32px;

    border-radius:24px;

    box-shadow:
    0 18px 40px rgba(0,0,0,0.18);

    animation:
    modalShow .25s ease;
}

@keyframes modalShow{

from{

    opacity:0;

    transform:
    translateY(15px)
    scale(.97);
}

to{

    opacity:1;

    transform:
    translateY(0)
    scale(1);
}
}

.modal-box input{

    width:100%;

    height:52px;

    border:1px solid #e5e7eb;

    border-radius:14px;

    padding:0 16px;

    margin-bottom:16px;

    font-size:15px;

    outline:none;

    transition:.2s;

    background:#fafafa;

    box-sizing:border-box;
}

.modal-box input:focus{

    border-color:#ff9900;

    background:white;

    box-shadow:
    0 0 0 4px rgba(255,153,0,.12);
}

.modal-box button{

    width:100%;

    height:54px;

    border:none;

    border-radius:16px;

    background:
    linear-gradient(
        135deg,
        #ff9900,
        #ffb347
    );

    color:white;

    font-size:16px;

    font-weight:700;

    cursor:pointer;

    transition:.2s;

    margin-top:10px;

    box-sizing:border-box;
}

.modal-box button:hover{

    transform:translateY(-2px);

    box-shadow:
    0 10px 18px rgba(255,153,0,.22);
}

.modal-box h3{

    font-size:32px;

    margin-bottom:24px;

    color:#2c1f1a;

    font-weight:800;
}
</style>

</head>

<body>

<!-- TOPBAR -->
<div class="topbar">

<div class="menu">

<a href="tables.php" class="active">
Tables
</a>

<a href="Waiting line.php">
Waiting Line
</a>

<a href="revenue.php">
Revenue
</a>

<a href="employees.php">
Employees
</a>

<a href="dashboard.php">
Dashboard
</a>

</div>

</div>

<div class="header">

<div class="logo">

<i class="fa-solid fa-utensils"></i>

<div>

<h1>Restaurant Luxury</h1>

<p>Fine Dining • Premium Experience</p>

</div>

</div>

<div class="clock-box">

<i class="fa-solid fa-clock"></i>

<span id="clock"></span>

|

<i class="fa-solid fa-user"></i>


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
<div class="card table-card"
id="table-<?= $id ?>"
data-id="<?= $id ?>"
onclick="openModal(<?= $id ?>)">
    <div class="done-bell">
        🔔
    </div>
    <h3>

Bàn <?= str_pad($id,2,"0",STR_PAD_LEFT) ?>

</h3>

<div
class="table-info"

id="info-<?= $id ?>">

</div>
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
    <div id="table-summary">
    Đang sử dụng: 0 / 10 bàn
</div>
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

    let hours =
    now.getHours()
    .toString()
    .padStart(2,'0');

    let minutes =
    now.getMinutes()
    .toString()
    .padStart(2,'0');

    let seconds =
    now.getSeconds()
    .toString()
    .padStart(2,'0');

    document.getElementById(
        "clock"
    ).innerText =

    `${hours}:${minutes}:${seconds}`;
}

setInterval(updateClock,1000);

updateClock();

let currentTable = null;

function openModal(id){

    currentTable = id;

    // =======================
// XÓA CHUÔNG ĐÚNG BÀN
// =======================

const bell =
document.querySelector(
`#table-${id} .done-bell`
);

if(bell){

    bell.classList.remove(
        "show"
    );

    // xóa khỏi list done
let doneTables =
JSON.parse(
    localStorage.getItem(
        "tableDoneList"
    ) || "[]"
);

doneTables =
doneTables.filter(
    tableId => tableId != id
);

localStorage.setItem(

    "tableDoneList",

    JSON.stringify(
        doneTables
    )
);
}

    let name =
    localStorage.getItem(
        "name_"+id
    );

    if(name){

        showOrders(id);

        return;
    }

    document.getElementById(
        "modal"
    ).style.display="flex";

    document.getElementById(
        "tableId"
    ).innerText = id;

    document.getElementById(
        "customerName"
    ).value =
    localStorage.getItem(
        "name_"+id
    ) || "";

    document.getElementById(
        "people"
    ).value =
    localStorage.getItem(
        "people_"+id
    ) || "";

    document.getElementById(
        "note"
    ).value =
    localStorage.getItem(
        "note_"+id
    ) || "";
}

function saveInfo(){

    let name =
    document.getElementById(
        "customerName"
    ).value;

    let people =
    document.getElementById(
        "people"
    ).value;

    let note =
    document.getElementById(
        "note"
    ).value;

    fetch('update_table.php', {

        method: 'POST',

        headers: {
            'Content-Type':
            'application/x-www-form-urlencoded'
        },

        body:
        `id=${currentTable}&status=1`

    })

    .then(()=>{

        localStorage.setItem(
            "name_"+currentTable,
            name
        );

        localStorage.setItem(
            "people_"+currentTable,
            people
        );

        localStorage.setItem(
            "note_"+currentTable,
            note
        );

        updateTables();

        loadTableStatus();

        document.getElementById(
            "modal"
        ).style.display = "none";
        // auto hiện right-side
        showOrders(currentTable);
    });
}

/* UPDATE UI */
function updateTables(){

    for(let i=1;i<=10;i++){

        let table =
        document.getElementById(
            "table-"+i
        );

        if(!table) continue;

        let infoBox =
        document.getElementById(
            "info-"+i
        );

        if(!infoBox) continue;

        // localStorage
        let name =
        localStorage.getItem(
            "name_"+i
        );

        let people =
        localStorage.getItem(
            "people_"+i
        );

        let note =
        localStorage.getItem(
            "note_"+i
        );

        // chưa có khách
        if(!name){

            infoBox.innerHTML = `

            <div style="
                color:#999;
                font-size:13px;
            ">

            Chưa có khách

            </div>
            `;

            continue;
        }

        // render info
        infoBox.innerHTML = `

<div class="customer">

${name}

</div>

<div class="people">

${people || 0} người

</div>

${
note
? `
<div class="note">

${note}

</div>
`
: ''
}
`;
    }
}

// =======================
// TABLE SUMMARY
// =======================

function updateTableSummary(){

    let occupied = 0;

    for(let i=1;i<=10;i++){

        let table =
        document.getElementById(
            "table-"+i
        );

        if(!table) continue;

        // bàn đang dùng
        if(

            table.classList.contains(
                "has-data"
            )

            ||

            table.classList.contains(
                "processing"
            )

        ){

            occupied++;
        }
    }

    let available =
    10 - occupied;

    document.getElementById(
        "table-summary"
    ).innerHTML =

    `
    Đang sử dụng:
    <b>${occupied}</b>
    / 10 bàn

    &nbsp;&nbsp;|&nbsp;&nbsp;

    Bàn trống:
    <b>${available}</b>
    `;
}

/* LOAD */
window.onload = function(){

    updateTables();

    updateTableSummary();

    loadTableStatus();

    // =======================
    // AUTO HIỆN RIGHTSIDE
    // =======================

    const lastTable =
    localStorage.getItem(
        "lastTable"
    );

    if(lastTable){

        currentTable =
        parseInt(lastTable);

        showOrders(currentTable);

        localStorage.removeItem(
            "lastTable"
        );
    }
};

/* CLOSE MODAL */
window.onclick = function(e){

    if(e.target.id==="modal"){

        document.getElementById(
            "modal"
        ).style.display="none";
    }
}
function goMenu(){

    let name = localStorage.getItem(
        "name_"+currentTable
    );

    if(!name){

        alert(
            "Vui lòng nhập thông tin khách hàng trước!"
        );

        return;
    }

    // =======================
    // XÓA CHUÔNG BÀN ĐÃ XEM
    // =======================

    let doneTables =
    JSON.parse(
        localStorage.getItem(
            "tableDoneList"
        ) || "[]"
    );

    doneTables =
    doneTables.filter(
        id => id != currentTable
    );

    localStorage.setItem(

        "tableDoneList",

        JSON.stringify(
            doneTables
        )
    );

    // =======================
    // LƯU LAST TABLE
    // =======================

    localStorage.setItem(

        "lastTable",

        currentTable
    );

    updateTables();

    // =======================
    // CHUYỂN TRANG
    // =======================

    window.location.href =

    "orders.php?table=" +

    currentTable;
}
// ================= LOAD TABLE STATUS =================
function loadTableStatus() {

    fetch('get_tables_status.php')

    .then(res => res.json())

    .then(data => {

        // reset toàn bộ
        for(let i = 1; i <= 10; i++){

            let table =
            document.getElementById(
                "table-" + i
            );

            if(!table) continue;

            table.classList.remove(
                "has-data",
                "processing"
            );
        }

        // add màu theo DB
        data.forEach(item => {

            let table =
            document.getElementById(
                "table-" + item.id
            );

            if(!table) return;

            let status =
            parseInt(item.TrangThai);

            // 0 = xám
            // 1 = vàng
            // 2 = xanh

            if(status === 1){

                table.classList.add(
                    "has-data"
                );
            }

            else if(status === 2){

                table.classList.add(
                    "processing"
                );
            }
        });

// HIỆN CHUÔNG DONE

const doneTables =
JSON.parse(
    localStorage.getItem(
        "tableDoneList"
    ) || "[]"
);

doneTables.forEach(id => {

    const bellCard =
    document.querySelector(
        `.table-card[data-id='${id}']`
    );

    if(!bellCard) return;

    const bell =
    bellCard.querySelector(
        ".done-bell"
    );

    if(!bell) return;

    bell.classList.add(
        "show"
    );
});

updateTableSummary();

    })

    .catch(err =>
        console.error(
            "Lỗi load table:",
            err
        )
    );
}

// chạy lần đầu
loadTableStatus();

// chạy mỗi 1 giây
setInterval(loadTableStatus, 1000);

// realtime right-side chỉ chạy 1 lần
setInterval(() => {

    if(currentTable){

        showOrders(currentTable);

    }

}, 3000);
function showOrders(tableId){

    document.getElementById("order-title").innerText =
        "Đơn hàng của Bàn " + tableId;

    // Lấy từ API database thay vì localStorage
    fetch('get_orders.php')

    .then(res => res.json())

    .then(data => {

    console.log("ALL ORDERS:", data);

    // đảm bảo luôn là array
    let allOrders = Array.isArray(data)
    ? data
    : [];

    // Filter chỉ lấy order của bàn này
    let tableOrders =
    allOrders.filter(
        order => order.idBan == tableId
    );

    console.log(
        "showOrders(" + tableId + "):",
        tableOrders
    );
        
        console.log("showOrders(" + tableId + "):", tableOrders); // DEBUG

        let html = "";

        if(tableOrders.length === 0){

    html = `

        <p>Chưa có món</p>

        <div style="
    display:flex;
    gap:10px;
    margin-top:15px;
">

<button

onclick="goMenu()"

style="
    flex:1;

    height:50px;

    border:none;

    border-radius:12px;

    background:#ff9900;

    color:white;

    cursor:pointer;

    font-size:15px;

    font-weight:700;
">

Đặt món

</button>

<button

onclick="cancelTable(${tableId})"

style="
    flex:1;

    height:50px;

    border:none;

    border-radius:12px;

    background:#ef4444;

    color:white;

    cursor:pointer;

    font-size:15px;

    font-weight:700;
">

Hủy bàn

</button>

</div>
    `;
} else{

    tableOrders.forEach(order => {

        html += `

        <div style="
            background:#fffaf5;
            border:1px solid #e4d4c1;
            border-radius:22px;
            overflow:hidden;
            margin-bottom:22px;
            box-shadow:
            0 6px 18px rgba(0,0,0,0.05);
        ">

        <!-- HEADER -->

        <div style="
           background:
            linear-gradient(
            135deg,
            #f8efe5,
            #efe2d2
            );

            padding:18px 22px;

            border-bottom:1px solid #ecd9c2;

            display:flex;

            justify-content:space-between;

            align-items:center;

            flex-wrap:wrap;

            gap:10px;
        ">

        <div>

        <div style="
            font-size:26px;
            font-weight:800;
            color:#2c1f1a;
            margin-bottom:6px;
        ">

        <i class="fa-solid fa-utensils"
        style="
        color:#c08a4d;
        margin-right:12px;
        font-size:22px;
        "></i>
        Bàn ${tableId}

        </div>

        <div style="
            color:#7c6a58;
            font-size:14px;
            font-weight:600;
        ">

        Đơn #${order.id}
        •
        ${order.GioGui || '--:--'}

        </div>

        </div>

        </div>

        <!-- TABLE HEADER -->

        <div style="
            display:grid;

            grid-template-columns:
            0.6fr 2fr 1fr 0.8fr 1.4fr;

            background:#fff8f1;

            padding:14px 12px;

            border-bottom:1px solid #f1e6d8;

            font-weight:700;

            color:#7c6a58;

            text-align:center;

            font-size:14px;
        ">

        <div>STT</div>
        <div>Món ăn</div>
        <div>Đơn giá</div>
        <div>SL</div>
        <div>Trạng thái</div>

        </div>
        `;

        order.items.forEach((item,index)=>{

            let statusHTML = '';

            // DONE
            if(Number(item.TrangThai) === 1){

                statusHTML = `

                <span style="
                    background:#dcfce7;
                    color:#15803d;
                    padding:7px 14px;
                    border-radius:999px;
                    font-size:12px;
                    font-weight:700;
                    display:inline-flex;
                    align-items:center;
                    gap:6px;
                ">

                Hoàn thành

                </span>
                `;
            }

            // PROCESSING
            else{

                statusHTML = `

                <span style="
                    background:#fef3c7;
                    color:#92400e;
                    padding:7px 14px;
                    border-radius:999px;
                    font-size:12px;
                    font-weight:700;
                    display:inline-flex;
                    align-items:center;
                    gap:6px;
                ">

                Đang làm

                </span>
                `;
            }

            html += `

            <div style="
                display:grid;

                grid-template-columns:
                0.6fr 2fr 1fr 0.8fr 1.4fr;

                align-items:center;

                text-align:center;

                padding:16px 12px;

                border-bottom:1px solid #f7efe5;

                background:white;

                transition:.2s;
            ">

            <!-- STT -->

            <div style="
                font-weight:700;
                color:#8b7355;
            ">

            ${index+1}

            </div>

            <!-- FOOD -->

            <div style="
                text-align:left;
            ">

            <div style="
                font-size:16px;
                font-weight:700;
                color:#4b2e23;
                margin-bottom:4px;
            ">

            ${item.TenMonAn}

            </div>

            </div>

            <!-- PRICE -->

            <div style="
                font-weight:700;
                color:#444;
            ">

            ${Number(item.DonGia).toLocaleString()} đ

            </div>

            <!-- QTY -->

            <div style="
                font-weight:700;
                color:#444;
            ">

            x${item.SoLuong}

            </div>

            <!-- STATUS -->

            <div>

            ${statusHTML}

            </div>

            </div>
            `;
        });

        html += `

        <!-- TOTAL -->

        <div style="
            background:#fffaf5;

            border-top:1px dashed #e7d3bc;

            padding:20px 22px;

            display:flex;

            justify-content:space-between;

            align-items:center;
        ">

        <div style="
            color:#7c6a58;
            font-size:15px;
            font-weight:600;
        ">

        Tổng thanh toán

        </div>

        <div style="
            color:#dc2626;
            font-size:30px;
            font-weight:800;
            letter-spacing:0.5px;
        ">

        ${Number(order.TongTien).toLocaleString()} đ

        </div>

        </div>

        </div>
        `;
    });

    // ACTION BUTTONS

    html += `

    <div style="
        display:flex;
        gap:14px;
        margin-top:12px;
    ">

    <button

    onclick="finishTable(${tableId})"

    style="
        flex:1;

        padding:15px;

        background:
        linear-gradient(
            135deg,
            #ff6b6b,
            #ff8787
        );

        color:white;

        border:none;

        border-radius:16px;

        cursor:pointer;

        font-size:15px;

        font-weight:700;

        box-shadow:
        0 6px 14px rgba(255,107,107,0.25);
    ">

    ✓ Hoàn tất bàn

    </button>

    <button

    onclick="goMenu()"

    style="
        flex:1;

        padding:15px;

        background:
        linear-gradient(
            135deg,
            #2c1f1a,
            #4b2e23
        );

        color:white;

        border:none;

        border-radius:16px;

        cursor:pointer;

        font-size:15px;

        font-weight:700;

        box-shadow:
        0 6px 14px rgba(44,31,26,0.2);
    ">

    <i class="fa-solid fa-plus"></i>
    Đặt thêm món

    </button>

    </div>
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

        if(data.status === 'success'){

    // =======================
    // CLEAR LOCAL STORAGE
    // =======================

    localStorage.removeItem(
        "name_" + tableId
    );

    localStorage.removeItem(
        "people_" + tableId
    );

    localStorage.removeItem(
        "note_" + tableId
    );

    // =======================
    // RESET RIGHT SIDE
    // =======================

    document.getElementById(
        "order-title"
    ).innerText =

    "Đơn hàng của bàn đang chọn";

    document.getElementById(
        "order-list"
    ).innerHTML =

    "<p>Chọn bàn để xem món</p>";

    currentTable = null;

    // =======================
    // UPDATE UI
    // =======================

    updateTables();

    updateTableSummary();

    loadTableStatus();

    // =======================
    // SUCCESS
    // =======================

    alert(
        "✓ Hoàn tất bàn thành công!"
    );
}
    })
    .catch(err => console.error("Lỗi hoàn thành bàn:", err));
}

// HỦY BÀN

function cancelTable(tableId){

    if(
        !confirm(
            "Hủy thông tin bàn này?"
        )
    ){
        return;
    }

    // reset DB
    fetch(
        'update_table.php',
        {

            method:'POST',

            headers:{
                'Content-Type':
                'application/x-www-form-urlencoded'
            },

            body:
            `id=${tableId}&status=0`
        }
    )

    .then(()=>{

        // clear localStorage
        localStorage.removeItem(
            "name_"+tableId
        );

        localStorage.removeItem(
            "people_"+tableId
        );

        localStorage.removeItem(
            "note_"+tableId
        );

        // refresh UI
        updateTables();
        loadTableStatus();
        updateTableSummary();
        // reset right-side
        document.getElementById(
            "order-title"
        ).innerText =

        "Đơn hàng của bàn đang chọn";

        document.getElementById(
            "order-list"
        ).innerHTML =

        "<p>Chọn bàn để xem món</p>";

        currentTable = null;

        showToast(
            "Đã hủy bàn"
        );
    });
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
