const checkoutItems = document.getElementById('checkout-items');
const checkoutTotal = document.getElementById('checkout-total');

let cart = JSON.parse(localStorage.getItem("cart")) || [];

// ===== LOAD CHECKOUT ITEMS =====
function loadCheckout() {

  if (!checkoutItems) return;

  checkoutItems.innerHTML = "";

  if (cart.length === 0) {
    checkoutItems.innerHTML = "<p>Your cart is empty</p>";
    checkoutTotal.innerText = "0";
    return;
  }

  let total = 0;

  cart.forEach(item => {

    let itemTotal = item.price * item.qty;
    total += itemTotal;

    const div = document.createElement("div");
    div.classList.add("checkout-row");

    div.innerHTML = `
      <span>${item.name} x${item.qty}</span>
      <span>₹${itemTotal}</span>
    `;

    checkoutItems.appendChild(div);
  });

  checkoutTotal.innerText = total;
}

loadCheckout();

document.getElementById("checkout-form").addEventListener("submit", function () {

  let cart = JSON.parse(localStorage.getItem("cart")) || [];

  // 👉 send cart to PHP
  document.getElementById("cart-data").value = JSON.stringify(cart);

});
// ===== BEFORE FORM SUBMIT (IMPORTANT FIX) =====
document.getElementById("checkout-form").addEventListener("submit", function () {

  // 👉 Send total to PHP hidden field
  const totalText = document.getElementById("checkout-total").innerText;
  const cleanTotal = totalText.replace(/[^\d]/g, "");

  document.getElementById("hidden-total").value = cleanTotal;

  // 👉 Clear cart AFTER submit
  localStorage.removeItem("cart");

});