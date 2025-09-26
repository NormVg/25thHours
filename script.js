function updateCartCount() {
    fetch('cart_count.php')
        .then(response => response.text())
        .then(count => {
            const cartCount = document.querySelector('.cart-count');
            if (cartCount) {
                cartCount.textContent = count;
                cartCount.style.display = count > 0 ? 'flex' : 'none';
            }
        })
        .catch(error => console.log('Error updating cart count:', error));
}

function validateForm(formId) {
    const form = document.getElementById(formId);
    if (!form) return true;
    
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    let isValid = true;
    
    inputs.forEach(input => {
        if (!input.value.trim()) {
            input.style.borderColor = '#ff6b9d';
            isValid = false;
        } else {
            input.style.borderColor = '#ffb3d1';
        }
    });
    
    return isValid;
}

function filterProducts() {
    const searchTerm = document.getElementById('search').value.toLowerCase();
    const category = document.getElementById('category').value;
    const products = document.querySelectorAll('.product-card');
    
    products.forEach(product => {
        const name = product.querySelector('.product-name').textContent.toLowerCase();
        const productCategory = product.dataset.category;
        
        const matchesSearch = name.includes(searchTerm);
        const matchesCategory = category === 'all' || productCategory === category;
        
        if (matchesSearch && matchesCategory) {
            product.style.display = 'block';
        } else {
            product.style.display = 'none';
        }
    });
}

function updateQuantity(productId, change) {
    const quantityInput = document.getElementById('quantity_' + productId);
    const currentQuantity = parseInt(quantityInput.value);
    const newQuantity = currentQuantity + change;
    
    if (newQuantity >= 1) {
        quantityInput.value = newQuantity;
    }
}

function removeFromCart(productId) {
    if (confirm('Are you sure you want to remove this item from your cart?')) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = 'cart_actions.php';
        
        const actionInput = document.createElement('input');
        actionInput.type = 'hidden';
        actionInput.name = 'action';
        actionInput.value = 'remove';
        
        const productInput = document.createElement('input');
        productInput.type = 'hidden';
        productInput.name = 'product_id';
        productInput.value = productId;
        
        form.appendChild(actionInput);
        form.appendChild(productInput);
        document.body.appendChild(form);
        form.submit();
    }
}

function updateCartItem(productId) {
    const quantityInput = document.getElementById('quantity_' + productId);
    const quantity = quantityInput.value;
    
    if (quantity < 1) {
        alert('Quantity must be at least 1');
        return;
    }
    
    const form = document.createElement('form');
    form.method = 'POST';
    form.action = 'cart_actions.php';
    
    const actionInput = document.createElement('input');
    actionInput.type = 'hidden';
    actionInput.name = 'action';
    actionInput.value = 'update';
    
    const productInput = document.createElement('input');
    productInput.type = 'hidden';
    productInput.name = 'product_id';
    productInput.value = productId;
    
    const quantityFormInput = document.createElement('input');
    quantityFormInput.type = 'hidden';
    quantityFormInput.name = 'quantity';
    quantityFormInput.value = quantity;
    
    form.appendChild(actionInput);
    form.appendChild(productInput);
    form.appendChild(quantityFormInput);
    document.body.appendChild(form);
    form.submit();
}

document.addEventListener('DOMContentLoaded', function() {
    updateCartCount();
    
    const searchInput = document.getElementById('search');
    const categorySelect = document.getElementById('category');
    
    if (searchInput) {
        searchInput.addEventListener('input', filterProducts);
    }
    
    if (categorySelect) {
        categorySelect.addEventListener('change', filterProducts);
    }
    
    const checkoutForm = document.getElementById('checkout-form');
    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function(e) {
            if (!validateForm('checkout-form')) {
                e.preventDefault();
                alert('Please fill in all required fields');
            }
        });
    }
});
