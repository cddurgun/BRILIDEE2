/**
 * Product Detail Page JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    initializeProductDetail();
});

let quantity = 1;

/**
 * Initialize product detail page
 */
function initializeProductDetail() {
    const minusBtn = document.getElementById('detail-minus');
    const plusBtn = document.getElementById('detail-plus');
    const qtyInput = document.getElementById('detail-qty');
    const addToCartBtn = document.getElementById('add-to-cart-btn');

    if (minusBtn) {
        minusBtn.addEventListener('click', function() {
            if (quantity > 1) {
                quantity--;
                updateDetailQuantity();
            }
        });
    }

    if (plusBtn) {
        plusBtn.addEventListener('click', function() {
            if (quantity < 2) {
                quantity++;
                updateDetailQuantity();
            }
        });
    }

    if (addToCartBtn) {
        addToCartBtn.addEventListener('click', addToCartFromDetail);
    }

    // Image zoom on hover (desktop only)
    if (window.innerWidth > 768) {
        initializeImageZoom();
    }
}

/**
 * Update quantity display
 */
function updateDetailQuantity() {
    const qtyInput = document.getElementById('detail-qty');
    const totalElement = document.getElementById('detail-total');

    if (qtyInput) {
        qtyInput.value = quantity;
        qtyInput.classList.add('fade-in');
        setTimeout(() => qtyInput.classList.remove('fade-in'), 300);
    }

    if (totalElement) {
        const total = quantity * productPrice;
        totalElement.textContent = `${total}₺`;
        totalElement.classList.add('pulse');
        setTimeout(() => totalElement.classList.remove('pulse'), 300);
    }
}

/**
 * Add to cart from detail page
 */
function addToCartFromDetail() {
    // Get existing cart from session storage or create new
    let cart = JSON.parse(sessionStorage.getItem('cart') || '{"1": 0, "2": 0, "3": 0}');

    // Check if adding this quantity would exceed max
    const currentQty = cart[productId] || 0;
    const newQty = currentQty + quantity;

    if (newQty > 2) {
        alert(`You can only order a maximum of 2 units of ${productName}. You currently have ${currentQty} in your cart.`);
        return;
    }

    // Update cart
    cart[productId] = newQty;
    sessionStorage.setItem('cart', JSON.stringify(cart));

    // Show success message
    showSuccessMessage();

    // Redirect to main page after short delay
    setTimeout(() => {
        window.location.href = 'index.php#products';
    }, 1500);
}

/**
 * Show success message
 */
function showSuccessMessage() {
    const button = document.getElementById('add-to-cart-btn');
    const originalText = button.textContent;

    button.textContent = '✓ Added to Cart!';
    button.style.background = '#4CAF50';
    button.disabled = true;

    // Create floating notification
    const notification = document.createElement('div');
    notification.style.cssText = `
        position: fixed;
        top: 100px;
        right: 20px;
        background: #4CAF50;
        color: white;
        padding: 1rem 2rem;
        border-radius: 8px;
        box-shadow: 0 4px 20px rgba(0,0,0,0.2);
        z-index: 10000;
        animation: slideInRight 0.5s ease-out;
    `;
    notification.textContent = `${quantity} × ${productName} added to cart!`;
    document.body.appendChild(notification);

    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.5s ease-out';
        setTimeout(() => notification.remove(), 500);
    }, 1000);
}

/**
 * Initialize image zoom effect
 */
function initializeImageZoom() {
    const mainImage = document.querySelector('.main-image img');

    if (!mainImage) return;

    mainImage.addEventListener('mousemove', function(e) {
        const rect = this.getBoundingClientRect();
        const x = e.clientX - rect.left;
        const y = e.clientY - rect.top;

        const xPercent = (x / rect.width) * 100;
        const yPercent = (y / rect.height) * 100;

        this.style.transformOrigin = `${xPercent}% ${yPercent}%`;
        this.style.transform = 'scale(1.5)';
    });

    mainImage.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
    });
}

// Add animation styles
const style = document.createElement('style');
style.textContent = `
    @keyframes slideInRight {
        from {
            transform: translateX(100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOutRight {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(100%);
            opacity: 0;
        }
    }

    .main-image img {
        transition: transform 0.3s ease;
        cursor: zoom-in;
    }

    .main-image img:hover {
        cursor: zoom-in;
    }
`;
document.head.appendChild(style);

// Load existing cart on page load
window.addEventListener('load', function() {
    const existingCart = JSON.parse(sessionStorage.getItem('cart') || '{"1": 0, "2": 0, "3": 0}');
    if (existingCart[productId] >= 2) {
        const addToCartBtn = document.getElementById('add-to-cart-btn');
        if (addToCartBtn) {
            addToCartBtn.textContent = 'Maximum Quantity Reached';
            addToCartBtn.disabled = true;
        }
    }
});
