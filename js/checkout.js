/**
 * Checkout Page JavaScript
 */

const products = {
    1: { name: 'Premium Olive Oil', price: 499 },
    2: { name: 'Natural Olive Soap', price: 199 },
    3: { name: 'Fresh Olives', price: 99 }
};

document.addEventListener('DOMContentLoaded', function() {
    loadOrderSummary();
    initializeCheckoutForm();
});

/**
 * Load order summary from session storage
 */
function loadOrderSummary() {
    const orderData = JSON.parse(sessionStorage.getItem('orderData') || '[]');

    if (orderData.length === 0) {
        showEmptyCart();
        return;
    }

    const orderItemsContainer = document.getElementById('order-items');
    const subtotalElement = document.getElementById('subtotal');
    const totalElement = document.getElementById('total');

    let html = '';
    let subtotal = 0;

    orderData.forEach(item => {
        const itemTotal = item.quantity * item.price;
        subtotal += itemTotal;

        html += `
            <div class="order-item">
                <div class="item-details">
                    <h4>${item.name}</h4>
                    <p>Quantity: ${item.quantity}</p>
                </div>
                <div class="item-price">
                    <span class="price">${itemTotal}₺</span>
                    <span class="quantity">${item.price}₺ × ${item.quantity}</span>
                </div>
            </div>
        `;
    });

    orderItemsContainer.innerHTML = html;
    subtotalElement.textContent = `${subtotal}₺`;
    totalElement.textContent = `${subtotal}₺`;

    // Store order data in hidden field
    document.getElementById('order-data').value = JSON.stringify(orderData);

    // Animate items
    setTimeout(() => {
        document.querySelectorAll('.order-item').forEach((item, index) => {
            item.style.animation = `fadeInUp 0.5s ease-out ${index * 0.1}s both`;
        });
    }, 100);
}

/**
 * Show empty cart message
 */
function showEmptyCart() {
    const container = document.querySelector('.checkout-grid');
    container.innerHTML = `
        <div class="empty-cart" style="grid-column: 1 / -1;">
            <div class="empty-cart-icon">🛒</div>
            <h2>Your Cart is Empty</h2>
            <p>Looks like you haven't added any items to your cart yet.</p>
            <a href="index.php#products" class="btn btn-primary">Start Shopping</a>
        </div>
    `;
}

/**
 * Initialize checkout form
 */
function initializeCheckoutForm() {
    const form = document.getElementById('checkout-form');

    if (!form) return;

    form.addEventListener('submit', function(e) {
        e.preventDefault();

        if (validateForm()) {
            // Add loading state
            form.classList.add('loading');

            // Update step
            updateStep(2);

            // Submit form after animation
            setTimeout(() => {
                form.submit();
            }, 500);
        }
    });

    // Real-time validation
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });

        input.addEventListener('input', function() {
            if (this.classList.contains('error')) {
                validateField(this);
            }
        });
    });

    // Phone number formatting
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 10) {
                value = value.substring(0, 10);
            }
            e.target.value = value;
        });
    }
}

/**
 * Validate entire form
 */
function validateForm() {
    const form = document.getElementById('checkout-form');
    const inputs = form.querySelectorAll('input[required], textarea[required]');

    let isValid = true;

    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });

    if (!isValid) {
        // Scroll to first error
        const firstError = form.querySelector('.error');
        if (firstError) {
            firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
        }
    }

    return isValid;
}

/**
 * Validate individual field
 */
function validateField(field) {
    const value = field.value.trim();
    let isValid = true;
    let errorMessage = '';

    // Remove existing error
    removeError(field);

    // Check if empty
    if (field.hasAttribute('required') && value === '') {
        isValid = false;
        errorMessage = 'This field is required';
    }

    // Email validation
    if (field.type === 'email' && value !== '') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            isValid = false;
            errorMessage = 'Please enter a valid email address';
        }
    }

    // Phone validation
    if (field.id === 'phone' && value !== '') {
        if (value.length < 10) {
            isValid = false;
            errorMessage = 'Please enter a valid phone number';
        }
    }

    if (!isValid) {
        showError(field, errorMessage);
    }

    return isValid;
}

/**
 * Show error message
 */
function showError(field, message) {
    field.classList.add('error');

    const errorElement = document.createElement('div');
    errorElement.className = 'error-message';
    errorElement.textContent = message;
    errorElement.style.cssText = `
        color: #e74c3c;
        font-size: 0.875rem;
        margin-top: 0.25rem;
        animation: fadeIn 0.3s ease-out;
    `;

    field.parentElement.appendChild(errorElement);
}

/**
 * Remove error message
 */
function removeError(field) {
    field.classList.remove('error');

    const errorMessage = field.parentElement.querySelector('.error-message');
    if (errorMessage) {
        errorMessage.remove();
    }
}

/**
 * Update checkout step
 */
function updateStep(stepNumber) {
    const steps = document.querySelectorAll('.step');
    steps.forEach((step, index) => {
        if (index < stepNumber) {
            step.classList.add('active');
        } else {
            step.classList.remove('active');
        }
    });
}

/**
 * Add animations
 */
const style = document.createElement('style');
style.textContent = `
    .error {
        border-color: #e74c3c !important;
        animation: shake 0.5s ease-out;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-10px); }
        75% { transform: translateX(10px); }
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(-5px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .order-item {
        opacity: 0;
    }
`;
document.head.appendChild(style);

/**
 * Save form data to session storage (for recovery)
 */
function saveFormData() {
    const form = document.getElementById('checkout-form');
    const formData = new FormData(form);
    const data = {};

    for (let [key, value] of formData.entries()) {
        data[key] = value;
    }

    sessionStorage.setItem('checkoutFormData', JSON.stringify(data));
}

/**
 * Load saved form data
 */
function loadSavedFormData() {
    const savedData = JSON.parse(sessionStorage.getItem('checkoutFormData') || '{}');

    for (let key in savedData) {
        const field = document.querySelector(`[name="${key}"]`);
        if (field && key !== 'order_data') {
            field.value = savedData[key];
        }
    }
}

// Auto-save form data
document.getElementById('checkout-form')?.addEventListener('input', function() {
    clearTimeout(window.formSaveTimeout);
    window.formSaveTimeout = setTimeout(saveFormData, 1000);
});

// Load saved data on page load
loadSavedFormData();
