window.cart = JSON.parse(localStorage.getItem("cart")) || [];

window.updateCartCount = function(){
  let count = document.getElementById("cart-count");
  if(count){
    let totalQty = cart.reduce((sum,item)=> sum + item.qty, 0);
    count.innerText = totalQty;
  }
}

window.addToCart = function(name, price){
  let existing = cart.find(item => item.name === name);

  if(existing){
    existing.qty += 1;
  } else {
    cart.push({name:name, price:price, qty:1});
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  updateCartCount();
  showNotification(name + " added to cart");
}

window.displayCart = function(){
  let cartItems = document.getElementById("cart-items");
  let totalElement = document.getElementById("cart-total");

  if(!cartItems) return;

  cartItems.innerHTML = "";
  let total = 0;

  if(cart.length === 0){
    cartItems.innerHTML = "<p>Your cart is empty</p>";
    if(totalElement) totalElement.innerText = "₹0";
    return;
  }

  cart.forEach((item,index)=>{
    let itemTotal = item.price * item.qty;
    total += itemTotal;

    cartItems.innerHTML += `
      <div class="cart-item">
        <div class="cart-row">
          <span class="cart-item-name">${item.name}</span>
          <span class="cart-item-price">₹${item.price}</span>
        </div>

        <div class="cart-row-2">
          <div class="cart-item-quantity">
            <button onclick="changeQty(${index}, -1)">-</button>
            <span>${item.qty}</span>
            <button onclick="changeQty(${index}, 1)">+</button>
          </div>

          <span>₹${itemTotal}</span>
          <button onclick="removeItem(${index})">Remove</button>
        </div>
      </div>
    `;
  });

  if(totalElement) totalElement.innerText = "₹" + total;
}

window.changeQty = function(index, change){
  cart[index].qty += change;

  if(cart[index].qty <= 0){
    cart.splice(index,1);
  }

  localStorage.setItem("cart", JSON.stringify(cart));
  displayCart();
  updateCartCount();
}

window.removeItem = function(index){
  cart.splice(index,1);
  localStorage.setItem("cart", JSON.stringify(cart));
  displayCart();
  updateCartCount();
}

window.clearCart = function(){
  cart = [];
  localStorage.setItem("cart", JSON.stringify(cart));
  displayCart();
  updateCartCount();
}

window.showNotification = function(text){
  let note = document.createElement("div");
  note.className = "notification show";
  note.innerText = text;
  document.body.appendChild(note);

  setTimeout(()=>{
    note.remove();
  },2000);
}

updateCartCount();
displayCart();