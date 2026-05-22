// ================= INIT =================
document.addEventListener("DOMContentLoaded", () => {
    window.currentCart = CART_DATA || [];
    renderCart(window.currentCart);
});

// ================= ADD =================
function addToCart(id, name, price, btn) {

    let qty = btn.parentElement.querySelector('.qty').value;

    fetch(`orders.php?table=${TABLE_ID}&category=${CATEGORY_ID}`, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=add&id=${id}&name=${encodeURIComponent(name)}&price=${price}&qty=${qty}`
    })
    .then(res => res.json())
    .then(data => {
        window.currentCart = data.cart;
        renderCart(data.cart);
        showToast("Đã thêm món!");
    });
}

// ================= REMOVE =================
function removeItem(index) {

    fetch(`orders.php?table=${TABLE_ID}&category=${CATEGORY_ID}`, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=remove&index=${index}`
    })
    .then(res => res.json())
    .then(data => {
        window.currentCart = data.cart;
        renderCart(data.cart);
        showToast("Đã xóa món!");
    });
}

// ================= ORDER =================
function sendOrder() {

    const btn = document.getElementById("orderBtn");

    // chưa có món
    if (!window.currentCart || window.currentCart.length === 0) {

        showToast("Giỏ hàng chưa có món!");

        if (btn) {
            btn.classList.add("shake");
            setTimeout(() => btn.classList.remove("shake"), 400);
        }

        return;
    }

    // gửi request
    fetch(`orders.php?table=${TABLE_ID}`, {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=order`
    })
    .then(res => res.json())
    .then(data => {

        if (data.status === 'empty') {

            showToast("Giỏ hàng trống!");

            return;
        }

        showToast("Đã gửi món xuống bếp!");

    setTimeout(() => {

    // toast success
    sessionStorage.setItem(
        "orderSuccess",
        "1"
    );

    // lưu bàn vừa order
    localStorage.setItem(
        "lastTable",
        TABLE_ID
    );

    // quay lại tables
    window.location.href =
    "tables.php";

}, 800);
    });
}

// ================= RENDER =================
function renderCart(cart) {

    let html = '<h3>Giỏ hàng</h3>';
    let total = 0;

    cart.forEach((item, index) => {

        let sub = item.price * item.qty;
        total += sub;

        html += `
        <div>
            ${item.name} x${item.qty} = ${sub.toLocaleString()} đ
            <button onclick="removeItem(${index})">❌</button>
        </div>
        `;
    });

    html += `
    <hr>
    <h4>Tổng: ${total.toLocaleString()} đ</h4>
    <button id="orderBtn" onclick="sendOrder()">Đặt món</button>
    `;

    document.getElementById('cartBox').innerHTML = html;
}

// ================= TOAST =================
function showToast(message) {

    let toast = document.getElementById("toast");

    // nếu chưa có thì tạo luôn
    if (!toast) {
        toast = document.createElement("div");
        toast.id = "toast";
        toast.className = "toast";
        document.body.appendChild(toast);
    }

    toast.innerText = message;
    toast.classList.add("show");

    setTimeout(() => {
        toast.classList.remove("show");
    }, 2500);
}

function checkout() {

    if (!confirm("Xác nhận thanh toán?")) return;

    fetch('', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: `action=checkout`
    })
    .then(res => res.json())
    .then(data => {

        if (data.status === 'success') {

            alert("Thanh toán thành công!");

            // reload lại bàn
            window.location.href = "tables.php";
        }
    });
}