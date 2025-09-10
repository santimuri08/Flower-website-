/**
 * Timeless Boutiques - Cart JavaScript
 * Handles shopping cart functionality
 */

document.addEventListener('DOMContentLoaded', function() {
    // Handle quantity buttons on product detail page
    const quantityInput = document.getElementById('quantity');
    if (quantityInput) {
        const quantityBtns = document.querySelectorAll('.quantity-btn');
        
        quantityBtns.forEach(button => {
            button.addEventListener('click', function() {
                const action = this.dataset.action;
                let currentValue = parseInt(quantityInput.value);
                const maxValue = parseInt(quantityInput.getAttribute('max') || 100);
                
                if (action === 'increase' && currentValue < maxValue) {
                    quantityInput.value = currentValue + 1;
                } else if (action === 'decrease' && currentValue > 1) {
                    quantityInput.value = currentValue - 1;
                }
            });
        });
    }
    
    // Add to cart form handling
    const addToCartForm = document.getElementById('add-to-cart-form');
    if (addToCartForm) {
        addToCartForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            const productId = formData.get('product_id');
            const quantity = formData.get('quantity');
            
            // Convert FormData to JSON
            const jsonData = {
                action: 'add',
                product_id: productId,
                quantity: quantity
            };
            
            // Send AJAX request
            fetch(siteUrl + '/api/cart.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify(jsonData)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    showMessage('success', 'Product added to cart successfully!');
                    
                    // Reload page after short delay to update cart count
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    showMessage('danger', data.message || 'Failed to add product to cart.');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                showMessage('danger', 'An error occurred. Please try again.');
            });
        });
    }
    
    // Handle quantity updates in cart page
    const cartQuantityInputs = document.querySelectorAll('.shopping-cart .quantity-input');
    if (cartQuantityInputs.length > 0) {
        cartQuantityInputs.forEach(input => {
            input.addEventListener('change', function() {
                const cartItemId = this.dataset.cartItemId;
                const quantity = parseInt(this.value);
                
                if (quantity < 1) {
                    this.value = 1;
                    return;
                }
                
                updateCartItemQuantity(cartItemId, quantity);
            });
        });
        
        // Quantity increment/decrement buttons
        const cartQuantityBtns = document.querySelectorAll('.shopping-cart .quantity-btn');
        cartQuantityBtns.forEach(button => {
            button.addEventListener('click', function() {
                const action = this.dataset.action;
                const cartItemId = this.dataset.cartItemId;
                const inputElement = document.querySelector(`.quantity-input[data-cart-item-id="${cartItemId}"]`);
                
                let currentValue = parseInt(inputElement.value);
                let newValue = currentValue;
                
                if (action === 'increase') {
                    newValue = currentValue + 1;
                } else if (action === 'decrease' && currentValue > 1) {
                    newValue = currentValue - 1;
                }
                
                if (newValue !== currentValue) {
                    inputElement.value = newValue;
                    updateCartItemQuantity(cartItemId, newValue);
                }
            });
        });
        
        // Remove item buttons
        const removeItemBtns = document.querySelectorAll('.remove-item-btn');
        removeItemBtns.forEach(button => {
            button.addEventListener('click', function() {
                const cartItemId = this.dataset.cartItemId;
                
                if (confirm('Are you sure you want to remove this item from your cart?')) {
                    removeCartItem(cartItemId);
                }
            });
        });
    }
    
    // Function to update cart item quantity
    function updateCartItemQuantity(cartItemId, quantity) {
        fetch(siteUrl + '/api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'update',
                cart_item_id: cartItemId,
                quantity: quantity
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload page to update cart totals
                window.location.reload();
            } else {
                showMessage('danger', data.message || 'Failed to update cart.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('danger', 'An error occurred. Please try again.');
        });
    }
    
    // Function to remove cart item
    function removeCartItem(cartItemId) {
        fetch(siteUrl + '/api/cart.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                action: 'remove',
                cart_item_id: cartItemId
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                // Reload page to update cart
                window.location.reload();
            } else {
                showMessage('danger', data.message || 'Failed to remove item from cart.');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showMessage('danger', 'An error occurred. Please try again.');
        });
    }
    
    // Function to show messages
    function showMessage(type, message) {
        // Check if message container exists, create if not
        let messageContainer = document.querySelector('.message-container');
        if (!messageContainer) {
            messageContainer = document.createElement('div');
            messageContainer.className = 'message-container position-fixed top-0 end-0 p-3';
            messageContainer.style.zIndex = '9999';
            document.body.appendChild(messageContainer);
        }
        
        // Create toast element
        const toastId = 'toast-' + Date.now();
        const toast = document.createElement('div');
        toast.className = `toast align-items-center text-white bg-${type} border-0`;
        toast.id = toastId;
        toast.setAttribute('role', 'alert');
        toast.setAttribute('aria-live', 'assertive');
        toast.setAttribute('aria-atomic', 'true');
        
        // Toast content
        toast.innerHTML = `
            <div class="d-flex">
                <div class="toast-body">
                    ${message}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
            </div>
        `;
        
        // Add toast to container
        messageContainer.appendChild(toast);
        
        // Initialize and show the toast
        const bsToast = new bootstrap.Toast(toast, {
            autohide: true,
            delay: 5000
        });
        bsToast.show();
        
        // Remove toast element after it's hidden
        toast.addEventListener('hidden.bs.toast', function() {
            toast.remove();
        });
    }
});