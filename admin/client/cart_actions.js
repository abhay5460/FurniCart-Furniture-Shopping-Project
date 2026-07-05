function updateQuantity(productId, action) {
    // Retrieve current quantity from the DOM
    const quantityInput = document.querySelector(`[data-product-id="${productId}"] .quantity-input`);
    let currentQuantity = parseInt(quantityInput.value);
  
    // Validate and update quantity based on action
    if (action === "plus") {
      currentQuantity++;
    } else if (action === "minus" && currentQuantity > 1) {
      currentQuantity--;
    } else {
      return; // Do nothing if quantity is already at 1 or action is invalid
    }
  
    // Update DOM and send AJAX request to update database
    quantityInput.value = currentQuantity;
  
    // Send AJAX request to update database
    sendAjaxRequest(productId, currentQuantity);
  }
  
  function sendAjaxRequest(productId, quantity) {
    const xhr = new XMLHttpRequest();
  
    xhr.open("POST", "update_cart.php", true);
    xhr.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
  
    xhr.onload = function () {
      if (xhr.status === 200) {
        // Handle successful response
        console.log("Quantity updated successfully");
      } else {
        // Handle error response
        console.error("Error updating quantity:", xhr.responseText);
      }
    };
  
    xhr.onerror = function () {
      console.error("Error sending AJAX request");
    };
  
    xhr.send(`product_id=${productId}&quantity=${quantity}`);
  }
  
  // Add event listeners to quantity buttons
  const quantityButtons = document.querySelectorAll(".quantity-button");
  quantityButtons.forEach(button => {
    button.addEventListener("click", () => {
      const productId = button.dataset.productId;
      const action = button.dataset.action;
      updateQuantity(productId, action);
    });
  });
  