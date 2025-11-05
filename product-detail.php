<?php
// Product details
$products = [
    1 => [
        'name' => 'Premium Olive Oil',
        'description' => 'Extra virgin olive oil from century-old trees',
        'long_description' => 'Our Premium Olive Oil is cold-pressed within 24 hours of harvest to preserve its rich flavor and nutritional value. Sourced from century-old olive trees in the Bafa region, this extra virgin oil features a perfect balance of fruity and peppery notes.',
        'price' => 499,
        'volume' => '1 Liter',
        'image' => 'olive-oil.jpg',
        'features' => [
            'Extra Virgin Quality',
            'Cold-Pressed',
            'Acidity < 0.8%',
            'Rich in Antioxidants',
            'Perfect for Cooking & Dressing'
        ],
        'badge' => 'Limited'
    ],
    2 => [
        'name' => 'Natural Olive Soap',
        'description' => 'Handmade traditional soap with pure olive oil',
        'long_description' => 'Our Natural Olive Soap is handcrafted using traditional methods passed down through generations. Made with 100% pure olive oil, this soap is gentle on all skin types and rich in moisturizing properties. Free from harsh chemicals and synthetic fragrances.',
        'price' => 199,
        'volume' => '1 Kilogram',
        'image' => 'olive-soap.jpg',
        'features' => [
            '100% Natural Ingredients',
            'Handmade with Care',
            'Gentle on Skin',
            'Rich in Vitamin E',
            'No Synthetic Additives'
        ],
        'badge' => 'Popular'
    ],
    3 => [
        'name' => 'Fresh Olives',
        'description' => 'Mix of green and black olives, naturally cured',
        'long_description' => 'Our Fresh Olives are a carefully curated mix of green and black varieties, naturally cured using traditional Mediterranean methods. Perfect for mezze platters, salads, or enjoying on their own. Each olive is hand-selected for optimal size and flavor.',
        'price' => 99,
        'volume' => '1 Kilogram',
        'image' => 'olives.jpg',
        'features' => [
            'Naturally Cured',
            'Hand-Selected',
            'Rich Flavor Profile',
            'Perfect for Mezze',
            'High in Healthy Fats'
        ],
        'badge' => 'New'
    ]
];

$productId = isset($_GET['id']) ? intval($_GET['id']) : 1;
if (!isset($products[$productId])) {
    header('Location: index.php');
    exit;
}

$product = $products[$productId];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $product['name']; ?> - Bafa Olive Store</title>
    <meta name="description" content="<?php echo $product['description']; ?>">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/product.css">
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
                    <li><a href="index.php">Home</a></li>
                    <li><a href="index.php#products">Products</a></li>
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

    <!-- Breadcrumb -->
    <div class="breadcrumb">
        <div class="container">
            <a href="index.php">Home</a>
            <span>/</span>
            <a href="index.php#products">Products</a>
            <span>/</span>
            <span><?php echo $product['name']; ?></span>
        </div>
    </div>

    <!-- Product Detail -->
    <section class="product-detail">
        <div class="container">
            <div class="product-detail-grid">
                <div class="product-detail-image">
                    <div class="main-image">
                        <?php
                        $placeholders = [
                            1 => 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22600%22%3E%3Crect fill=%22%23f8f9f0%22 width=%22600%22 height=%22600%22/%3E%3Crect x=%22225%22 y=%22120%22 width=%22150%22 height=%22360%22 rx=%2215%22 fill=%22%23DEB887%22 opacity=%220.3%22/%3E%3Crect x=%22232%22 y=%22195%22 width=%22136%22 height=%22270%22 fill=%22%23FFD700%22 opacity=%220.6%22/%3E%3Crect x=%22255%22 y=%2290%22 width=%2290%22 height=%2245%22 fill=%22%238B4513%22/%3E%3Ctext x=%22300%22 y=%22540%22 text-anchor=%22middle%22 font-family=%22Arial%22 font-size=%2224%22 fill=%22%23666%22%3EPremium Olive Oil%3C/text%3E%3C/svg%3E',
                            2 => 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22600%22%3E%3Crect fill=%22%23f0f4f0%22 width=%22600%22 height=%22600%22/%3E%3Crect x=%22180%22 y=%22210%22 width=%22240%22 height=%22120%22 rx=%2215%22 fill=%22%23D2B48C%22/%3E%3Crect x=%22187%22 y=%22217%22 width=%22226%22 height=%22106%22 rx=%2212%22 fill=%22%23DEB887%22/%3E%3Cellipse cx=%22150%22 cy=%22420%22 rx=%2222%22 ry=%2230%22 fill=%22%236B8E23%22/%3E%3Cellipse cx=%22195%22 cy=%22435%22 rx=%2218%22 ry=%2227%22 fill=%22%232F4F2F%22/%3E%3Ctext x=%22300%22 y=%22540%22 text-anchor=%22middle%22 font-family=%22Arial%22 font-size=%2224%22 fill=%22%23666%22%3ENatural Olive Soap%3C/text%3E%3C/svg%3E',
                            3 => 'data:image/svg+xml,%3Csvg xmlns=%22http://www.w3.org/2000/svg%22 width=%22600%22 height=%22600%22%3E%3Crect fill=%22%23faf9f5%22 width=%22600%22 height=%22600%22/%3E%3Cellipse cx=%22300%22 cy=%22320%22 rx=%22180%22 ry=%22120%22 fill=%22%23D2B48C%22 opacity=%220.4%22/%3E%3Cellipse cx=%22270%22 cy=%22280%22 rx=%2237%22 ry=%2252%22 fill=%22%236B8E23%22/%3E%3Cellipse cx=%22330%22 cy=%22295%22 rx=%2242%22 ry=%2257%22 fill=%22%232F4F2F%22/%3E%3Cellipse cx=%22300%22 cy=%22340%22 rx=%2245%22 ry=%2260%22 fill=%22%236B8E23%22/%3E%3Cellipse cx=%22255%22 cy=%22360%22 rx=%2239%22 ry=%2254%22 fill=%22%23556B2F%22/%3E%3Cellipse cx=%22345%22 cy=%22350%22 rx=%2236%22 ry=%2251%22 fill=%22%233D5C3D%22/%3E%3Ctext x=%22300%22 y=%22540%22 text-anchor=%22middle%22 font-family=%22Arial%22 font-size=%2224%22 fill=%22%23666%22%3EFresh Olives%3C/text%3E%3C/svg%3E'
                        ];
                        ?>
                        <img src="images/<?php echo $product['image']; ?>" alt="<?php echo $product['name']; ?>" onerror="this.src='<?php echo $placeholders[$productId]; ?>'">
                        <?php if ($product['badge']): ?>
                        <div class="product-badge <?php echo $product['badge'] === 'Popular' ? 'badge-popular' : ($product['badge'] === 'New' ? 'badge-new' : ''); ?>">
                            <?php echo $product['badge']; ?>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="product-detail-info">
                    <h1 class="product-title"><?php echo $product['name']; ?></h1>
                    <div class="product-rating">
                        <span class="stars">★★★★★</span>
                        <span class="rating-text">(5.0) • <?php echo rand(50, 200); ?> reviews</span>
                    </div>

                    <div class="product-price-section">
                        <span class="price-large"><?php echo $product['price']; ?>₺</span>
                        <span class="price-volume"><?php echo $product['volume']; ?></span>
                    </div>

                    <p class="product-description-long"><?php echo $product['long_description']; ?></p>

                    <div class="product-features">
                        <h3>Key Features:</h3>
                        <ul>
                            <?php foreach ($product['features'] as $feature): ?>
                            <li>✓ <?php echo $feature; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="product-purchase">
                        <div class="quantity-selector">
                            <label>Quantity (Max 2):</label>
                            <div class="quantity-controls">
                                <button class="qty-btn minus" id="detail-minus">−</button>
                                <input type="number" class="qty-input" id="detail-qty" value="1" min="1" max="2" readonly>
                                <button class="qty-btn plus" id="detail-plus">+</button>
                            </div>
                        </div>

                        <div class="total-price">
                            <span>Total:</span>
                            <span id="detail-total" class="total-amount"><?php echo $product['price']; ?>₺</span>
                        </div>

                        <button id="add-to-cart-btn" class="btn btn-primary btn-large">Add to Cart</button>
                        <a href="index.php#products" class="btn btn-secondary btn-large">Continue Shopping</a>
                    </div>

                    <div class="product-info-box">
                        <div class="info-item">
                            <strong>🚚 Delivery:</strong> 2-4 business days
                        </div>
                        <div class="info-item">
                            <strong>💳 Payment:</strong> Bank transfer (EFT/Havale)
                        </div>
                        <div class="info-item">
                            <strong>🔒 Secure:</strong> Safe and encrypted transactions
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Related Products -->
    <section class="related-products">
        <div class="container">
            <h2 class="section-title">You May Also Like</h2>
            <div class="products-grid">
                <?php
                foreach ($products as $id => $relatedProduct) {
                    if ($id != $productId):
                ?>
                <a href="product-detail.php?id=<?php echo $id; ?>" class="related-product-card">
                    <div class="product-image">
                        <img src="images/<?php echo $relatedProduct['image']; ?>" alt="<?php echo $relatedProduct['name']; ?>" onerror="this.src='<?php echo $placeholders[$id]; ?>'">
                    </div>
                    <h3><?php echo $relatedProduct['name']; ?></h3>
                    <p class="price"><?php echo $relatedProduct['price']; ?>₺</p>
                </a>
                <?php
                    endif;
                }
                ?>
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
                        <li><a href="index.php#products">Products</a></li>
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

    <script>
        const productPrice = <?php echo $product['price']; ?>;
        const productId = <?php echo $productId; ?>;
        const productName = "<?php echo $product['name']; ?>";
    </script>
    <script src="js/main.js"></script>
    <script src="js/product.js"></script>
</body>
</html>
