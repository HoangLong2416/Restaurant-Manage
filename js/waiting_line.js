console.log("JS LOADED");

// ================= INIT =================

document.addEventListener(
"DOMContentLoaded",

function () {

    // mặc định hôm nay
    document.getElementById(
        "dateFilter"
    ).value =
    new Date()
    .toISOString()
    .split('T')[0];

    updateClock();

    setInterval(
        updateClock,
        1000
    );

    // load lần đầu
    loadOrders();

    // realtime
    setInterval(() => {

        loadOrders();

    }, 3000);
});

// ================= CLOCK =================

function updateClock() {

    const now =
    new Date();

    const day =
    now.toLocaleDateString(
        'en-US',
        {
            weekday: 'short'
        }
    );

    const time =
    now.toLocaleTimeString(
        'vi-VN',
        {
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        }
    );

    const el =
    document.getElementById(
        'live-time'
    );

    if (el) {

        el.innerText =
        `${day} ${time}`;
    }
}

// ================= FILTER BUTTON =================

function setStatusFilter(
    value,
    el
){

    // sync select
    document.getElementById(
        "statusFilter"
    ).value = value;

    // active button
    document.querySelectorAll(
        '.filter-bar button'
    )

    .forEach(btn => {

        btn.classList.remove(
            'active'
        );
    });

    if(el){

        el.classList.add(
            'active'
        );
    }

    loadOrders();
}

// ================= LOAD ORDERS =================

function loadOrders() {

    // date
    const date =
    document.getElementById(
        "dateFilter"
    ).value;

    // status
    const statusFilter =
    document.getElementById(
        "statusFilter"
    ).value;

    // build URL
    const url =
    `get_phieubep.php?date=${date}&status=${statusFilter}`;

    fetch(url)

    .then(res => res.json())

    .then(data => {

        const container =
        document.getElementById(
            'orders'
        );

        // không có đơn
        if (
            !data ||
            data.length === 0
        ) {

            container.innerHTML =
            `
            <p style="text-align:center">
                Không có đơn
            </p>
            `;

            return;
        }

        let html = '';

        data.forEach(order => {

            const status =
            Number(
                order.TrangThai
            );

            // class
            let cardClass = '';

            if(status === 0){

                cardClass =
                'processing';
            }

            else if(status === 1){

                cardClass =
                'done';
            }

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

        <pre class="ticket-text">

${order.NoiDung}

        </pre>

    </div>
`;

            // button DONE
            if(status === 0){

                html += `

<button
class="btn btn-done"

data-table="${order.idBan}"

onclick="
updateStatus(
${order.id},
1,
this
)
">

HOÀN THÀNH

</button>
`;
            }

            html += `

</div>
`;
        });

        container.innerHTML =
        html;
    })

    .catch(err => {

        console.error(
            "❌ Lỗi loadOrders:",
            err
        );
    });
}

// ================= UPDATE STATUS =================

function updateStatus(
    id,
    status,
    btn
){

    console.log(
        "CLICK:",
        id,
        status
    );

    // loading
    if(btn){

        btn.disabled = true;

        btn.innerText =
        "ĐANG XỬ LÝ...";
    }

    fetch(
        'update_status.php',
        {

            method: 'POST',

            headers: {
                'Content-Type':
                'application/x-www-form-urlencoded'
            },

            body:
            `id=${id}&status=${status}`
        }
    )

    .then(res => res.text())

    .then(data => {

        console.log(
            "SERVER:",
            data
        );

        // toast kitchen
        showToast(
            "Món đã hoàn thành!"
        );

        // báo cho tables
        // lấy danh sách chuông cũ
        let doneTables =
        JSON.parse(
        localStorage.getItem(
        "tableDoneList"
    ) || "[]"
);

// thêm bàn mới nếu chưa có
    if(
    !doneTables.includes(
        btn.dataset.table
    )
){

    doneTables.push(
        btn.dataset.table
    );
}

// lưu lại
    localStorage.setItem(

    "tableDoneList",

    JSON.stringify(
        doneTables
    )
);

        // toast tables
        localStorage.setItem(
            "doneToast",
            `Bàn ${btn.dataset.table} đã hoàn thành món`
        );

        // hiệu ứng done
        if(
            status === 1
            &&
            btn
        ){

            btn.innerText =
            "ĐÃ XONG";

            btn.style.background =
            "#16a34a";
        }

        // reload
        setTimeout(() => {

            loadOrders();

        }, 500);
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

    setTimeout(() => {

        toast.classList.remove(
            "show"
        );

    }, 2500);
}

// global
window.updateStatus =
updateStatus;