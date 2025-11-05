<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout - Bafa Olive Store</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/checkout.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <!-- Animated Background -->
    <div class="animated-bg">
        <div class="olive-float olive-1"></div>
        <div class="olive-float olive-2"></div>
        <div class="olive-float olive-3"></div>
    </div>

    <!-- Navigation -->
    <nav class="navbar">
        <div class="container">
            <div class="nav-content">
                <a href="index.php" class="logo">
                    <svg width="40" height="40" viewBox="0 0 40 40" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <ellipse cx="20" cy="22" rx="8" ry="12" fill="#6B8E23" opacity="0.9"/>
                        <circle cx="20" cy="10" r="3" fill="#8B4513"/>
                        <path d="M20 10 Q15 5, 10 8" stroke="#6B8E23" stroke-width="2" fill="none"/>
                    </svg>
                    <span>Bafa Olive Store</span>
                </a>
                <ul class="nav-menu">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#products">Products</a></li>
                    <li><a href="about.php">About Us</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Checkout Steps -->
    <section class="checkout-section">
        <div class="container">
            <div class="checkout-header">
                <h1>Checkout</h1>
                <div class="checkout-steps">
                    <div class="step active">
                        <div class="step-number">1</div>
                        <span>Order Details</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" id="step-2">
                        <div class="step-number">2</div>
                        <span>Customer Info</span>
                    </div>
                    <div class="step-line"></div>
                    <div class="step" id="step-3">
                        <div class="step-number">3</div>
                        <span>Confirmation</span>
                    </div>
                </div>
            </div>

            <div class="checkout-grid">
                <!-- Order Summary (Sidebar) -->
                <aside class="order-summary-sidebar">
                    <div class="summary-card">
                        <h2>Order Summary</h2>
                        <div id="order-items" class="order-items">
                            <!-- Items will be populated by JavaScript -->
                        </div>
                        <div class="summary-totals">
                            <div class="summary-row">
                                <span>Subtotal:</span>
                                <span id="subtotal">0₺</span>
                            </div>
                            <div class="summary-row">
                                <span>Shipping:</span>
                                <span class="text-green">Free</span>
                            </div>
                            <div class="summary-row total-row">
                                <span>Total:</span>
                                <span id="total">0₺</span>
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Checkout Form -->
                <div class="checkout-form-container">
                    <form id="checkout-form" class="checkout-form" method="POST" action="process-order.php">
                        <div class="form-section">
                            <h3>Contact Information</h3>
                            <div class="form-group">
                                <label for="full-name">Full Name *</label>
                                <input type="text" id="full-name" name="full_name" required placeholder="Enter your full name">
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="email">Email Address *</label>
                                    <input type="email" id="email" name="email" required placeholder="your@email.com">
                                </div>
                                <div class="form-group">
                                    <label for="phone">Phone Number *</label>
                                    <input type="tel" id="phone" name="phone" required placeholder="+90 5XX XXX XX XX">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Delivery Address</h3>
                            <div class="form-group">
                                <label for="address">Street Address *</label>
                                <textarea id="address" name="address" required rows="3" placeholder="Enter your complete address"></textarea>
                            </div>

                            <div class="form-row">
                                <div class="form-group">
                                    <label for="city">City *</label>
                                    <input type="text" id="city" name="city" required placeholder="City">
                                </div>
                                <div class="form-group">
                                    <label for="postal-code">Postal Code *</label>
                                    <input type="text" id="postal-code" name="postal_code" required placeholder="12345">
                                </div>
                            </div>
                        </div>

                        <div class="form-section">
                            <h3>Additional Notes</h3>
                            <div class="form-group">
                                <label for="notes">Order Notes (Optional)</label>
                                <textarea id="notes" name="notes" rows="3" placeholder="Any special instructions for your order?"></textarea>
                            </div>
                        </div>

                        <div class="payment-info-box">
                            <div class="payment-icon">💳</div>
                            <div>
                                <h4>Payment Method: Bank Transfer (EFT/Havale)</h4>
                                <p>After placing your order, you will receive bank details to complete the payment. Your order will be processed once payment is confirmed.</p>
                            </div>
                        </div>

                        <div class="form-actions">
                            <a href="index.php" class="btn btn-secondary">Back to Shop</a>
                            <button type="submit" class="btn btn-primary btn-large">Place Order</button>
                        </div>

                        <!-- Hidden field for order data -->
                        <input type="hidden" id="order-data" name="order_data">
                    </form>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="footer">
        <div class="container">
            <div class="footer-bottom">
                <p>&copy; 2024 Bafa Olive Store. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
    <script src="js/checkout.js"></script>
</body>
</html>
