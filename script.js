let cart = [];

function addToCart(product, price) {
  cart.push({ product, price });
 displayCart();

}

function displayCart() {
  const cartDiv = document.getElementById("cart-items");
  const totalDiv = document.getElementById("total");

  if (!cartDiv || !totalDiv) return;

  cartDiv.innerHTML = cart.map(item => `<p>${item.product} - ₹${item.price}</p>`).join('');
  const total = cart.reduce((sum, item) => sum + item.price, 0);
  totalDiv.innerHTML = `<h4>Total: ₹${total}</h4>`;
}

function showPayment() {
  const paySection = document.getElementById("payment");
  if (paySection) paySection.style.display = "block";
}

  