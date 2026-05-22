console.log("JS LOADED");
// ================= INIT =================
let currentFilter = 'all';

// chạy sau khi DOM load
document.addEventListener("DOMContentLoaded", function () {

    // 📅 mặc định hôm nay
    document.getElementById("dateFilter").value =
    new Date().toISOString().split('T')[0];

    updateClock();
    setInterval(updateClock, 1000);

    // mặc định hôm nay
    document.getElementById("dateFilter").value =
    new Date().toISOString().split('T')[0];

    loadOrders();

    /* AUTO REFRESH */

    setInterval(()=>{

    const selectedDate =
    document.getElementById("dateFilter").value;

    const statusFilter =
    document.getElementById("statusFilter").value;

    // chỉ realtime khi chưa lọc
    if(
        selectedDate === '' &&
        statusFilter === 'all'
    ){

        loadOrders();
    }

},3000);

});


// ================= CLOCK =================
function updateClock() {
    const now = new Date();

    const day = now.toLocaleDateString('en-US', { weekday: 'short' });
    const time = now.toLocaleTimeString('vi-VN', {
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });

    const el = document.getElementById('live-time');
    if (el) {
        el.innerText = `${day} ${time}`;
    }
}


// ================= FILTER =================
function setFilter(status, el) {

    currentFilter = (status === 'all') ? 'all' : Number(status);

    document.querySelectorAll('.filter-bar button')
        .forEach(btn => btn.classList.remove('active'));

    if (el) el.classList.add('active');

    loadOrders();
}


// ================= LOAD ORDERS =================
function loadOrders() {

    // 📅 lấy ngày
    const date =
    document.getElementById("dateFilter").value;

    // 📦 lấy trạng thái
    const statusFilter =
    document.getElementById("statusFilter").value;

    // 🔥 build URL
    const url =
    `get_phieubep.php?date=${date}&status=${statusFilter}`;

    console.log(url);

    fetch(url)

    .then(res => res.json())

    .then(data => {

        console.log("DATA:", data);

        const container =
        document.getElementById('orders');

        if (!data || data.length === 0) {

            container.innerHTML =
            `<p style="text-align:center">
                Không có đơn
            </p>`;

            return;
        }

        let html = '';
        let hasData = false;

        data.forEach(order => {

            const status =
            Number(order.TrangThai);

            // FILTER BUTTON TOP
            if (
                currentFilter !== 'all'
                &&
                status !== currentFilter
            ) return;

            hasData = true;

            // CARD CLASS
            let cardClass = '';

            if (status == 0)
            cardClass = 'processing';

            else if (status == 1)
            cardClass = 'done';

            html += `
                <div class="card ${cardClass}">

    <div class="card-header">

        <h3>
            🧾 Đơn #${order.idDonHang}
            - Bàn ${order.idBan}
        </h3>

        <span class="order-time">
        ${order.GioGui || '--:--'}
        </span>

    </div>

    <hr>

    <div class="item-list">
`;

            html += `

<div class="item-list">

<pre class="ticket-text">
${order.NoiDung}
</pre>

</div>

`;

            html += `</div>`;

            // BUTTON

if(status === 0){

    html += `

    <button
    class="btn btn-done"

    data-table="${order.idBan}"

    data-order="${order.idDonHang}"

    onclick="updateStatus(${order.id},1,this)">

    HOÀN THÀNH

    </button>
    `;
}

            html += `</div>`;
        });

        container.innerHTML =
        hasData
        ? html
        : `
        <p style="text-align:center">
            Không có đơn phù hợp
        </p>`;
    })

    .catch(err => {

        console.error(
        "❌ Lỗi loadOrders:",
        err
        );
    });
}


// ================= UPDATE STATUS =================
function updateStatus(id, status, btn){

    console.log("CLICK:", id, status);

    // loading
    if(btn){

        btn.disabled = true;

        btn.innerText =
        "ĐANG XỬ LÝ...";
    }

    fetch('update_status.php', {

        method: 'POST',

        headers: {
            'Content-Type':
            'application/x-www-form-urlencoded'
        },

        body:
        `id=${id}&status=${status}`
    })

    .then(res => res.text())

    .then(data => {


        console.log("SERVER:", data);
        //báo cho bếp
        showToast("Món đã hoàn thành!");

        // báo cho tables
        localStorage.setItem(

            "tableDone",

            btn.dataset.table
        );

        // hiệu ứng done
        if(status === 1 && btn){

            btn.innerText =
            "ĐÃ XONG";

            btn.style.background =
            "#16a34a";
        }

        // reload
        setTimeout(()=>{

            loadOrders();

        },500);
    })

    .catch(err => {

        console.error(err);

        if(btn){

            btn.disabled = false;

            btn.innerText =
            "HOÀN THÀNH";
        }
    });
}

// ================= TOAST =================

function showToast(message){

    let toast =
    document.getElementById(
        "toast"
    );

    // chưa có thì tạo
    if(!toast){

        toast =
        document.createElement(
            "div"
        );

        toast.id = "toast";

        toast.className =
        "toast";

        document.body.appendChild(
            toast
        );
    }

    toast.innerText =
    message;

    toast.classList.add(
        "show"
    );

    setTimeout(()=>{

        toast.classList.remove(
            "show"
        );

    },2500);
}

// 👇 QUAN TRỌNG
window.updateStatus = updateStatus;