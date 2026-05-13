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
    `get_orders.php?date=${date}&status=${statusFilter}`;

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

            if (status === 0)
            cardClass = 'waiting';

            if (status === 1)
            cardClass = 'processing';

            if (status === 2)
            cardClass = 'done';

            html += `
                <div class="card ${cardClass}">

    <div class="card-header">

        <h3>
            🧾 Đơn #${order.id}
            - Bàn ${order.idBan}
        </h3>

        <span class="order-time">
        ${order.GioGui || '--:--'}
        </span>

    </div>

    <hr>

    <div class="item-list">
`;

            // ITEMS
            if (
                order.items &&
                order.items.length > 0
            ) {

                order.items.forEach(item => {

                    html += `
                        <div class="item">
                            ${item.TenMonAn}
                            x${item.SoLuong}
                        </div>
                    `;
                });

            } else {

                html += `
                <p style="color:red">
                    ⚠ Không có món
                </p>`;
            }

            html += `</div>`;

            // BUTTON
            if (status === 0) {

                html += `
                    <button
                    class="btn btn-start"

                    onclick="
                    updateStatus(
                    ${order.id},
                    1,
                    this
                    )">

                    BẮT ĐẦU NẤU

                    </button>
                `;
            }

            else if (status === 1) {

                html += `
                    <button
                    class="btn btn-done"

                    onclick="
                    updateStatus(
                    ${order.id},
                    2,
                    this
                    )">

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
function updateStatus(id, status, btn) {
    console.log("CLICK:", id, status);

    let msg = '';
    if (status === 1) msg = "Bắt đầu nấu đơn này?";
    if (status === 2) msg = "Hoàn thành đơn này?";

    if (!confirm(msg)) return;

    if (btn) btn.disabled = true;

    fetch('update_status.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `id=${id}&status=${status}`
    })
    .then(res => res.text())
    .then(data => {
        console.log("SERVER:", data);
        loadOrders();
    });
}

// 👇 QUAN TRỌNG
window.updateStatus = updateStatus;