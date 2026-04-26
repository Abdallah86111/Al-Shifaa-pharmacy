// ================= OPEN & CLOSE CART =================
const cart = document.querySelector(".cart");

function open_cart() {
    cart.classList.add("active");
}
function close_cart() {
    cart.classList.remove("active");
}

// ================= STORAGE =================
let product_cart = JSON.parse(localStorage.getItem("product_cart")) || [];
const items_in_cart = document.querySelector(".items_in_cart");

// ================= ADD TO CART (DB) =================
function addToCart(id, btn) {

    fetch("get_product.php", {
        method: "POST",
        headers: { "Content-Type": "application/x-www-form-urlencoded" },
        body: "id=" + id
    })
    .then(res => res.json())
    .then(product => {

        if (!product || !product.id) {
            console.log("Product not found");
            return;
        }

        let existing = product_cart.find(p => p.id == product.id);

        if (existing) {
            existing.quantity += 1;
        } else {
            product_cart.push({
                id: product.id,
                name: product.name,
                price: Number(product.price),
                img: "uploaded_img/" + product.image,
                quantity: 1
            });
        }

        localStorage.setItem("product_cart", JSON.stringify(product_cart));
        btn.classList.add("active");
        renderCart();
    });
}

// ================= RENDER CART =================
function renderCart() {

    let total = 0;
    items_in_cart.innerHTML = "";

    product_cart.forEach((item, index) => {
        total += item.price * item.quantity;

        items_in_cart.innerHTML += `
            <div class="item_cart">
                <img src="${item.img}">
                <div>
                    <p>${item.name}</p>
                    <span>${item.price} L.E × ${item.quantity}</span>
                </div>
                <button onclick="removeItem(${index})">
                    <i class="fa-solid fa-trash"></i>
                </button>
            </div>
        `;
    });

    document.querySelector(".price_cart_tottal").innerText = total + " L.E";
    document.querySelector(".price_cart_head").innerText = total + " L.E";
    document.querySelector(".count_items").innerText = product_cart.length;
    document.querySelector(".count_item_card").innerText =
        `(${product_cart.length} item in cart)`;
}

// ================= REMOVE =================
function removeItem(index) {
    product_cart.splice(index, 1);
    localStorage.setItem("product_cart", JSON.stringify(product_cart));
    renderCart();
}

// ================= LOAD =================
window.onload = renderCart;
