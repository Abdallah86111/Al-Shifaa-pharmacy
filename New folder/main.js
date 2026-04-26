// open & close cart
var cart = document.querySelector('.cart');

function open_cart() {
    cart.classList.add("active");
}
function close_cart() {
    cart.classList.remove("active");
}

// ================= CART STORAGE =================
var all_products_json;
var items_in_cart = document.querySelector(".items_in_cart");

// تحميل الكارت من localStorage
let product_cart = JSON.parse(localStorage.getItem("product_cart")) || [];
// Ensure product_cart is an array and remove invalid entries
if (!Array.isArray(product_cart)) product_cart = [];
product_cart = product_cart.filter(p => p && typeof p === 'object');

// ================= ADD TO CART =================
function addToCart(id, btn) {
    console.log('addToCart called with id:', id, 'all_products_json exists:', !!all_products_json);
    // Support either: addToCart(index, btn) where all_products_json[index] exists,
    // or addToCart(productObject, btn) where productObject has {img, name, price}
    let productToAdd = null;
    if (typeof id === 'number' && Array.isArray(all_products_json) && all_products_json[id]) {
        productToAdd = all_products_json[id];
    } else if (id && typeof id === 'object') {
        productToAdd = id;
    }
    if (!productToAdd) {
        console.warn('No product found to add for id:', id);
        return;
    }
    // ensure price is numeric and provide defaults
    productToAdd.price = Number(productToAdd.price) || 0;
    if (!productToAdd.img) productToAdd.img = 'placeholder.png';
    if (!productToAdd.name) productToAdd.name = 'Product';
    // push a shallow copy to avoid accidental mutations
    product_cart.push(Object.assign({}, productToAdd));
    localStorage.setItem("product_cart", JSON.stringify(product_cart));
    if (btn && btn.classList) btn.classList.add("active");
    getCartItems();
}

// ================= CART ELEMENTS =================
let count_items = document.querySelector(".count_items");
let count_item_card = document.querySelector(".count_item_card");
let price_cart_head = document.querySelector(".price_cart_head");
let price_cart_tottal = document.querySelector(".price_cart_tottal");

// ================= RENDER CART =================
function getCartItems() {
    let total_price = 0;
    let items_c = "";

    for (let i = 0; i < product_cart.length; i++) {
        const p = product_cart[i];
        if (!p || typeof p !== 'object') continue;
        const img = p.img || 'placeholder.png';
        const name = p.name || 'Product';
        const price = Number(p.price) || 0;
        items_c += `
        <div class="item_cart">
            <img src="${img}" alt="">
            <div class="content">
                <h4>${name}</h4>
                <p class="price_cart">${price} L.E</p>
            </div>
            <button onclick="remove_from_cart(${i})" class="delete_item">
                <i class="fa-solid fa-trash-can"></i>
            </button>
        </div>
        `;
        total_price += price;
    }

    items_in_cart.innerHTML = items_c;
    price_cart_head.innerHTML = total_price + " L.E";
    count_items.innerHTML = product_cart.length;
    count_item_card.innerHTML = `(${product_cart.length} item in cart)`;
    price_cart_tottal.innerHTML = total_price + " L.E";
}

// ================= REMOVE ITEM =================
function remove_from_cart(index) {
    product_cart.splice(index, 1);
    localStorage.setItem("product_cart", JSON.stringify(product_cart));
    getCartItems();

    let addToCartButtons = document.querySelectorAll(".fa-cart-arrow-down");
    addToCartButtons.forEach(btn => btn.classList.remove("active"));
}

// ================= LOAD CART ON PAGE LOAD =================
getCartItems();

// ================= WHATSAPP ORDER =================
function proceedToWhatsApp() {
    if (product_cart.length === 0) {
        alert("Your cart is empty!");
        return;
    }

    let message = "Hello, I would like to order the following items:\n\n";
    let total = 0;

    product_cart.forEach(item => {
        message += `${item.name} - ${item.price} L.E\n`;
        total += item.price;
    });

    message += `\nTotal: ${total} L.E`;

    const encodedMessage = encodeURIComponent(message);
    const phone = "201060238378";

    window.open(`https://wa.me/${phone}?text=${encodedMessage}`, "_blank");
}

// زرار Checkout
document.querySelector('.btn_cart').addEventListener('click', proceedToWhatsApp);
