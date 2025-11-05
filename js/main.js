/**
 * Bafa Olive Store - Main JavaScript
 * Cart functionality and animations
 */

// Product data
const products = {
    1: { name: 'Premium Olive Oil', price: 499, max: 2 },
    2: { name: 'Natural Olive Soap', price: 199, max: 2 },
    3: { name: 'Fresh Olives', price: 99, max: 2 }
};

// Cart state
let cart = {
    1: 0,
    2: 0,
    3: 0
};

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    initializeCart();
    initializeMobileMenu();
    initializeScrollAnimations();
    initializeSmoothScroll();
});

/**
 * Initialize cart functionality
 */
function initializeCart() {
    // Add event listeners to quantity buttons
    const minusButtons = document.querySelectorAll('.qty-btn.minus');
    const plusButtons = document.querySelectorAll('.qty-btn.plus');

    minusButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.product;
            updateQuantity(productId, -1);
        });
    });

    plusButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const productId = this.dataset.product;
            updateQuantity(productId, 1);
        });
    });

    // Checkout button
    const checkoutBtn = document.getElementById('checkout-btn');
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', proceedToCheckout);
    }

    updateCartSummary();
}

/**
 * Update product quantity
 */
function updateQuantity(productId, change) {
    const input = document.getElementById(`qty-${productId}`);
    const currentValue = parseInt(input.value);
    const newValue = Math.max(0, Math.min(2, currentValue + change));

    if (newValue !== currentValue) {
        input.value = newValue;
        cart[productId] = newValue;

        // Add animation
        input.classList.add('fade-in');
        setTimeout(() => input.classList.remove('fade-in'), 300);

        updateCartSummary();
    }
}

/**
 * Update cart summary
 */
function updateCartSummary() {
    let totalItems = 0;
    let totalPrice = 0;

    for (let id in cart) {
        const qty = cart[id];
        totalItems += qty;
        totalPrice += qty * products[id].price;
    }

    // Update UI
    const cartItemsText = document.getElementById('cart-items-text');
    const cartTotal = document.getElementById('cart-total');
    const checkoutBtn = document.getElementById('checkout-btn');
    const cartSummary = document.getElementById('cart-summary');

    if (cartItemsText) {
        cartItemsText.textContent = `${totalItems} ${totalItems === 1 ? 'item' : 'items'} selected`;
    }

    if (cartTotal) {
        cartTotal.textContent = `${totalPrice}₺`;

        // Animate total change
        cartTotal.classList.add('pulse');
        setTimeout(() => cartTotal.classList.remove('pulse'), 300);
    }

    if (checkoutBtn) {
        checkoutBtn.disabled = totalItems === 0;
    }

    // Show/hide cart summary
    if (cartSummary) {
        if (totalItems > 0) {
            cartSummary.classList.add('active');
        } else {
            cartSummary.classList.remove('active');
        }
    }
}

/**
 * Proceed to checkout
 */
function proceedToCheckout() {
    // Build order data
    const orderData = [];
    for (let id in cart) {
        if (cart[id] > 0) {
            orderData.push({
                id: id,
                name: products[id].name,
                quantity: cart[id],
                price: products[id].price,
                total: cart[id] * products[id].price
            });
        }
    }

    // Store in session storage
    sessionStorage.setItem('orderData', JSON.stringify(orderData));

    // Redirect to checkout
    window.location.href = 'checkout.php';
}

/**
 * Initialize mobile menu
 */
function initializeMobileMenu() {
    const menuToggle = document.querySelector('.mobile-menu-toggle');
    const navMenu = document.querySelector('.nav-menu');

    if (menuToggle && navMenu) {
        menuToggle.addEventListener('click', function() {
            navMenu.classList.toggle('active');
            this.classList.toggle('active');

            // Animate hamburger icon
            const spans = this.querySelectorAll('span');
            if (this.classList.contains('active')) {
                spans[0].style.transform = 'rotate(45deg) translateY(10px)';
                spans[1].style.opacity = '0';
                spans[2].style.transform = 'rotate(-45deg) translateY(-10px)';
            } else {
                spans[0].style.transform = '';
                spans[1].style.opacity = '1';
                spans[2].style.transform = '';
            }
        });
    }
}

/**
 * Initialize scroll animations
 */
function initializeScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('fade-in');
            }
        });
    }, observerOptions);

    // Observe elements
    const animatedElements = document.querySelectorAll('.product-card, .feature-card');
    animatedElements.forEach(el => observer.observe(el));
}

/**
 * Initialize smooth scroll
 */
function initializeSmoothScroll() {
    const links = document.querySelectorAll('a[href^="#"]');

    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');

            // Skip if it's just "#"
            if (href === '#') return;

            const target = document.querySelector(href);

            if (target) {
                e.preventDefault();

                const offsetTop = target.offsetTop - 80; // Account for fixed navbar

                window.scrollTo({
                    top: offsetTop,
                    behavior: 'smooth'
                });
            }
        });
    });
}

/**
 * Add to CSS for animation
 */
const style = document.createElement('style');
style.textContent = `
    @keyframes pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .pulse {
        animation: pulse 0.3s ease-in-out;
    }

    /* Mobile menu styles */
    @media (max-width: 767px) {
        .nav-menu {
            display: flex;
            flex-direction: column;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            background: white;
            box-shadow: 0 4px 20px rgba(0,0,0,0.1);
            padding: 1rem;
            gap: 1rem;
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
        }

        .nav-menu.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .mobile-menu-toggle.active span:nth-child(1) {
            transform: rotate(45deg) translateY(10px);
        }

        .mobile-menu-toggle.active span:nth-child(2) {
            opacity: 0;
        }

        .mobile-menu-toggle.active span:nth-child(3) {
            transform: rotate(-45deg) translateY(-10px);
        }
    }
`;
document.head.appendChild(style);

/**
 * Parallax effect on scroll
 */
window.addEventListener('scroll', function() {
    const scrolled = window.pageYOffset;
    const parallaxElements = document.querySelectorAll('.olive-float');

    parallaxElements.forEach((el, index) => {
        const speed = 0.5 + (index * 0.1);
        const yPos = -(scrolled * speed);
        el.style.transform = `translateY(${yPos}px)`;
    });
});

/**
 * Product card hover effect
 */
document.querySelectorAll('.product-card').forEach(card => {
    card.addEventListener('mouseenter', function() {
        this.style.transform = 'translateY(-8px) scale(1.02)';
    });

    card.addEventListener('mouseleave', function() {
        this.style.transform = '';
    });
});

/**
 * Add loading animation when navigating
 */
document.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', function(e) {
        // Skip for anchor links and external links
        const href = this.getAttribute('href');
        if (href && href.startsWith('#')) return;
        if (this.target === '_blank') return;

        // Add subtle loading effect
        document.body.style.opacity = '0.7';
    });
});
