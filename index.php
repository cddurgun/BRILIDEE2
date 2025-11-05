<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bafa Olive Store - Premium Aegean Olive Products</title>
    <meta name="description" content="Fresh Aegean olive products. Limited seasonal stock. Premium olive oil, natural soap, and fresh olives from Turkey.">
    <link rel="stylesheet" href="css/style.css">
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
        <div class="olive-float olive-4"></div>
        <div class="olive-float olive-5"></div>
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
                    <li><a href="index.php" class="active">Home</a></li>
                    <li><a href="#products">Products</a></li>
                    <li><a href="about.php">About Us</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
                <button class="mobile-menu-toggle" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1 class="hero-title">
                    <span class="title-line">Bafa Olive Store</span>
                </h1>
                <p class="hero-subtitle">Fresh Aegean olive products. Limited seasonal stock.</p>
                <p class="hero-description">
                    Experience the authentic taste of Turkey's finest olive products,
                    handcrafted with tradition and delivered with care.
                </p>
                <div class="hero-cta">
                    <a href="#products" class="btn btn-primary">Shop Now</a>
                    <a href="about.php" class="btn btn-secondary">Our Story</a>
                </div>
            </div>
            <div class="hero-image">
                <div class="floating-card">
                    <img src="images/hero-olive.jpg" alt="Premium Turkish Olives" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22600%22%3E%3Crect fill=%22%23f0f4f0%22 width=%22600%22 height=%22600%22/%3E%3Cellipse cx=%22300%22 cy=%22320%22 rx=%22100%22 ry=%22150%22 fill=%22%236B8E23%22 opacity=%220.8%22/%3E%3Ccircle cx=%22300%22 cy=%22200%22 r=%2230%22 fill=%22%238B4513%22/%3E%3Cpath d=%22M300 200 Q250 150, 200 180%22 stroke=%22%236B8E23%22 stroke-width=%228%22 fill=%22none%22/%3E%3C/svg%3E'">
                </div>
            </div>
        </div>
    </section>

    <!-- Products Section -->
    <section id="products" class="products-section">
        <div class="container">
            <div class="section-header">
                <h2 class="section-title">Our Premium Products</h2>
                <p class="section-subtitle">Handpicked selection from the Aegean region</p>
            </div>

            <div class="products-grid">
                <!-- Product 1: Olive Oil -->
                <div class="product-card" data-product="olive-oil">
                    <div class="product-image">
                        <img src="images/olive-oil.jpg" alt="Premium Turkish Olive Oil" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22400%22%3E%3Crect fill=%22%23f8f9f0%22 width=%22400%22 height=%22400%22/%3E%3Crect x=%22150%22 y=%2280%22 width=%22100%22 height=%22240%22 rx=%2210%22 fill=%22%23DEB887%22 opacity=%220.3%22/%3E%3Crect x=%22155%22 y=%22130%22 width=%2290%22 height=%22180%22 fill=%22%23FFD700%22 opacity=%220.6%22/%3E%3Crect x=%22170%22 y=%2260%22 width=%2260%22 height=%2230%22 fill=%22%238B4513%22/%3E%3Ctext x=%22200%22 y=%22360%22 text-anchor=%22middle%22 font-family=%22Arial%22 font-size=%2216%22 fill=%22%23666%22%3EOlive Oil%3C/text%3E%3C/svg%3E'">
                        <div class="product-badge">Limited</div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">Premium Olive Oil</h3>
                        <p class="product-description">Extra virgin olive oil from century-old trees. Cold-pressed for maximum flavor and nutrition.</p>
                        <div class="product-meta">
                            <span class="product-volume">1 Liter</span>
                            <span class="product-rating">★★★★★</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="price">499₺</span>
                                <span class="price-label">per bottle</span>
                            </div>
                            <div class="product-quantity">
                                <button class="qty-btn minus" data-product="1">−</button>
                                <input type="number" class="qty-input" id="qty-1" value="0" min="0" max="2" readonly>
                                <button class="qty-btn plus" data-product="1">+</button>
                            </div>
                        </div>
                        <a href="product-detail.php?id=1" class="btn-link">View Details →</a>
                    </div>
                </div>

                <!-- Product 2: Olive Soap -->
                <div class="product-card" data-product="olive-soap">
                    <div class="product-image">
                        <img src="images/olive-soap.jpg" alt="Natural Olive Oil Soap" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22400%22%3E%3Crect fill=%22%23f0f4f0%22 width=%22400%22 height=%22400%22/%3E%3Crect x=%22120%22 y=%22140%22 width=%22160%22 height=%2280%22 rx=%2210%22 fill=%22%23D2B48C%22/%3E%3Crect x=%22125%22 y=%22145%22 width=%22150%22 height=%2270%22 rx=%228%22 fill=%22%23DEB887%22/%3E%3Cellipse cx=%22100%22 cy=%22280%22 rx=%2215%22 ry=%2220%22 fill=%22%236B8E23%22/%3E%3Cellipse cx=%22130%22 cy=%22290%22 rx=%2212%22 ry=%2218%22 fill=%22%232F4F2F%22/%3E%3Ctext x=%22200%22 y=%22360%22 text-anchor=%22middle%22 font-family=%22Arial%22 font-size=%2216%22 fill=%22%23666%22%3EOlive Soap%3C/text%3E%3C/svg%3E'">
                        <div class="product-badge badge-popular">Popular</div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">Natural Olive Soap</h3>
                        <p class="product-description">Handmade traditional soap with pure olive oil. Gentle on skin, rich in antioxidants.</p>
                        <div class="product-meta">
                            <span class="product-volume">1 Kilogram</span>
                            <span class="product-rating">★★★★★</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="price">199₺</span>
                                <span class="price-label">per kg</span>
                            </div>
                            <div class="product-quantity">
                                <button class="qty-btn minus" data-product="2">−</button>
                                <input type="number" class="qty-input" id="qty-2" value="0" min="0" max="2" readonly>
                                <button class="qty-btn plus" data-product="2">+</button>
                            </div>
                        </div>
                        <a href="product-detail.php?id=2" class="btn-link">View Details →</a>
                    </div>
                </div>

                <!-- Product 3: Olives -->
                <div class="product-card" data-product="olives">
                    <div class="product-image">
                        <img src="images/olives.jpg" alt="Fresh Turkish Olives" onerror="this.src='data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22400%22 height=%22400%22%3E%3Crect fill=%22%23faf9f5%22 width=%22400%22 height=%22400%22/%3E%3Cellipse cx=%22200%22 cy=%22240%22 rx=%22120%22 ry=%2280%22 fill=%22%23D2B48C%22 opacity=%220.4%22/%3E%3Cellipse cx=%22180%22 cy=%22200%22 rx=%2225%22 ry=%2235%22 fill=%22%236B8E23%22/%3E%3Cellipse cx=%22220%22 cy=%22210%22 rx=%2228%22 ry=%2238%22 fill=%22%232F4F2F%22/%3E%3Cellipse cx=%22200%22 cy=%22240%22 rx=%2230%22 ry=%2240%22 fill=%22%236B8E23%22/%3E%3Cellipse cx=%22170%22 cy=%22250%22 rx=%2226%22 ry=%2236%22 fill=%22%23556B2F%22/%3E%3Cellipse cx=%22230%22 cy=%22245%22 rx=%2224%22 ry=%2234%22 fill=%22%233D5C3D%22/%3E%3Ctext x=%22200%22 y=%22360%22 text-anchor=%22middle%22 font-family=%22Arial%22 font-size=%2216%22 fill=%22%23666%22%3EFresh Olives%3C/text%3E%3C/svg%3E'">
                        <div class="product-badge badge-new">New</div>
                    </div>
                    <div class="product-info">
                        <h3 class="product-name">Fresh Olives</h3>
                        <p class="product-description">Mix of green and black olives, naturally cured. Perfect for tables and mezze platters.</p>
                        <div class="product-meta">
                            <span class="product-volume">1 Kilogram</span>
                            <span class="product-rating">★★★★★</span>
                        </div>
                        <div class="product-footer">
                            <div class="product-price">
                                <span class="price">99₺</span>
                                <span class="price-label">per kg</span>
                            </div>
                            <div class="product-quantity">
                                <button class="qty-btn minus" data-product="3">−</button>
                                <input type="number" class="qty-input" id="qty-3" value="0" min="0" max="2" readonly>
                                <button class="qty-btn plus" data-product="3">+</button>
                            </div>
                        </div>
                        <a href="product-detail.php?id=3" class="btn-link">View Details →</a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Cart Summary -->
    <div id="cart-summary" class="cart-summary">
        <div class="container">
            <div class="cart-content">
                <div class="cart-info">
                    <h3>Your Order</h3>
                    <p id="cart-items-text">0 items selected</p>
                </div>
                <div class="cart-total">
                    <span class="total-label">Total:</span>
                    <span id="cart-total" class="total-amount">0₺</span>
                </div>
                <button id="checkout-btn" class="btn btn-primary" disabled>Proceed to Checkout</button>
            </div>
        </div>
    </div>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">🌿</div>
                    <h3>100% Natural</h3>
                    <p>Pure ingredients from organic farms</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🏛️</div>
                    <h3>Traditional</h3>
                    <p>Time-honored production methods</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🚚</div>
                    <h3>Fast Delivery</h3>
                    <p>Fresh products delivered quickly</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">🛡️</div>
                    <h3>Quality Assured</h3>
                    <p>Every product tested and certified</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <h3>Bafa Olive Store</h3>
                    <p>Premium Aegean olive products, delivered with tradition and care.</p>
                    <div class="social-links">
                        <a href="#" aria-label="Facebook">📘</a>
                        <a href="#" aria-label="Instagram">📷</a>
                        <a href="#" aria-label="Twitter">🐦</a>
                    </div>
                </div>
                <div class="footer-section">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="#products">Products</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Contact</h4>
                    <ul>
                        <li>📧 info@bafaolive.com</li>
                        <li>📱 +90 XXX XXX XX XX</li>
                        <li>📍 Bafa, Aydın, Turkey</li>
                    </ul>
                </div>
                <div class="footer-section">
                    <h4>Payment Info</h4>
                    <p>We accept bank transfers (EFT/Havale) only.</p>
                    <p class="payment-note">Secure and direct payment to our account.</p>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2024 Bafa Olive Store. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script src="js/main.js"></script>
</body>
</html>
