// ================= FILTER =================
let currentFilter = 'all';

function setFilter(status, el) {
    currentFilter = status;

    // remove active
    document.querySelectorAll('.filter-bar button')
        .forEach(btn => btn.classList.remove('active'));

    // add active đúng nút
    if (el) el.classList.add('active');

    loadOrders();
}


// ================= LOAD ORDERS =================
function loadOrders() {
    fetch('get_orders.php')
    .then(res => res.json())
    .then(data => {

        console.log("DATA:", data);

        const container = document.getElementById('orders');

        if (!data || data.length === 0) {
            container.innerHTML = `<p style="text-align:center">Không có đơn</p>`;
            return;
        }

        let html = '';
        let hasData = false;

        data.forEach(order => {

            const status = parseInt(order.TrangThai);

            // ================= FILTER =================
            if (currentFilter !== 'all' && status != currentFilter) return;

            hasData = true;

            // ================= CLASS =================
            let cardClass = '';
            if (status === 0) cardClass = 'waiting';
            if (status === 1) cardClass = 'processing';
            if (status === 2) cardClass = 'done';

            html += `
                <div class="card ${cardClass}">
                    <h3>🧾 Đơn #${order.id} - Bàn ${order.idBan}</h3>
                    <hr>

                    <div class="item-list">
            `;

            // ================= ITEMS =================
            if (order.items && order.items.length > 0) {
                order.items.forEach(item => {
                    html += `
                        <div class="item">
                            ${item.TenMonAn} x${item.SoLuong}
                        </div>
                    `;
                });
            } else {
                html += `<p style="color:red">⚠ Không có món</p>`;
            }

            html += `</div>`;

            // ================= BUTTON =================
            if (status === 0) {
                html += `
                    <button class="btn btn-start"
                        onclick="updateStatus(${order.id}, 1)">
                        🔥 BẮT ĐẦU NẤU
                    </button>
                `;
            }

            else if (status === 1) {
                html += `
                    <button class="btn btn-done"
                        onclick="updateStatus(${order.id}, 2)">
                        ✅ HOÀN THÀNH
                    </button>
                `;
            }

            html += `</div>`;
        });

        container.innerHTML = hasData
            ? html
            : `<p style="text-align:center">Không có đơn phù hợp</p>`;
    })
    .catch(err => {
        console.error("❌ Lỗi loadOrders:", err);
    });
}


// ================= UPDATE STATUS =================
function updateStatus(id, status) {

    let msg = '';
    if (status === 1) msg = "Bắt đầu nấu đơn này?";
    if (status === 2) msg = "Hoàn thành đơn này?";

    if (!confirm(msg)) return;

    fetch('update_status.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `id=${id}&status=${status}`
    })
    .then(() => loadOrders())
    .catch(err => console.error("❌ Lỗi update:", err));
}


// ================= AUTO RELOAD =================
setInterval(loadOrders, 3000);
loadOrders();