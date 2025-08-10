// Main JavaScript functions for FIT Platform

// Mobile menu toggle
function toggleMobileMenu() {
  const menu = document.getElementById("mobile-menu")
  menu.classList.toggle("active")
}

// Add to cart function
function addToCart(productId, quantity = 1) {
  fetch("api/add-to-cart.php", {
    method: "POST",
    headers: {
      "Content-Type": "application/json",
    },
    body: JSON.stringify({
      product_id: productId,
      quantity: quantity,
    }),
  })
    .then((response) => response.json())
    .then((data) => {
      if (data.success) {
        showNotification("Product added to cart!", "success")
        updateCartCount()
      } else {
        showNotification("Error adding product to cart", "error")
      }
    })
    .catch((error) => {
      console.error("Error:", error)
      showNotification("Error adding product to cart", "error")
    })
}

// Show notification
function showNotification(message, type = "info") {
  const notification = document.createElement("div")
  notification.className = `fixed top-4 right-4 p-4 rounded-lg text-white z-50 ${
    type === "success" ? "bg-green-500" : type === "error" ? "bg-red-500" : "bg-blue-500"
  }`
  notification.textContent = message

  document.body.appendChild(notification)

  setTimeout(() => {
    notification.remove()
  }, 3000)
}

// Update cart count in navigation
function updateCartCount() {
  fetch("api/get-cart-count.php")
    .then((response) => response.json())
    .then((data) => {
      const cartCount = document.getElementById("cart-count")
      if (cartCount) {
        cartCount.textContent = data.count
      }
    })
}

// Initialize page
document.addEventListener("DOMContentLoaded", () => {
  // Update cart count on page load
  updateCartCount()

  // Add click handlers for add to cart buttons
  document.querySelectorAll(".add-to-cart-btn").forEach((button) => {
    button.addEventListener("click", function () {
      const productId = this.dataset.productId
      addToCart(productId)
    })
  })
})
