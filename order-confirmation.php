<?php
session_start();

// Check if order exists
if (!isset($_SESSION['order'])) {
    header('Location: index.php');
    exit;
}

$order = $_SESSION['order'];
$bank_details = [
    'bank_name' => 'TÜRKİYE İŞ BANKASI',
    'iban' => 'TR11 0006 4000 0013 4260 6872 71',
    'account_holder' => 'Bafa Olive Store'
];
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Confirmation - Bafa Olive Store</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/confirmation.css">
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
            </div>
        </div>
    </nav>

    <!-- Confirmation Content -->
    <section class="confirmation-section">
        <div class="container">
            <!-- Success Message -->
            <div class="success-banner">
                <div class="success-icon">✓</div>
                <h1>Order Placed Successfully!</h1>
                <p>Thank you for your order, <?php echo htmlspecialchars($order['customer']['full_name']); ?>!</p>
            </div>

            <!-- Order Summary -->
            <div class="confirmation-grid">
                <div class="confirmation-card">
                    <div class="card-header">
                        <h2>Order Details</h2>
                        <div class="order-id-badge">
                            <span>Order ID:</span>
                            <strong><?php echo $order['order_id']; ?></strong>
                        </div>
                    </div>

                    <div class="order-info-section">
                        <h3>Customer Information</h3>
                        <div class="info-grid">
                            <div class="info-item">
                                <span class="label">Name:</span>
                                <span class="value"><?php echo htmlspecialchars($order['customer']['full_name']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Email:</span>
                                <span class="value"><?php echo htmlspecialchars($order['customer']['email']); ?></span>
                            </div>
                            <div class="info-item">
                                <span class="label">Phone:</span>
                                <span class="value"><?php echo htmlspecialchars($order['customer']['phone']); ?></span>
                            </div>
                            <div class="info-item full-width">
                                <span class="label">Delivery Address:</span>
                                <span class="value">
                                    <?php echo htmlspecialchars($order['customer']['address']); ?><br>
                                    <?php echo htmlspecialchars($order['customer']['city']); ?>,
                                    <?php echo htmlspecialchars($order['customer']['postal_code']); ?>
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="order-items-section">
                        <h3>Order Items</h3>
                        <table class="items-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Quantity</th>
                                    <th>Price</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($order['items'] as $item): ?>
                                <tr>
                                    <td><strong><?php echo htmlspecialchars($item['name']); ?></strong></td>
                                    <td><?php echo $item['quantity']; ?></td>
                                    <td><?php echo $item['price']; ?>₺</td>
                                    <td><strong><?php echo $item['total']; ?>₺</strong></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3"><strong>Total Amount:</strong></td>
                                    <td><strong class="total-amount"><?php echo $order['total']; ?>₺</strong></td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- Payment Instructions -->
                <div class="payment-card">
                    <div class="payment-header">
                        <div class="payment-icon-large">💳</div>
                        <h2>Complete Your Payment</h2>
                        <p>Please transfer the amount to complete your order</p>
                    </div>

                    <div class="bank-details">
                        <h3>Bank Transfer Details</h3>
                        <div class="detail-row">
                            <span class="detail-label">Bank Name:</span>
                            <span class="detail-value"><?php echo $bank_details['bank_name']; ?></span>
                        </div>
                        <div class="detail-row highlight">
                            <span class="detail-label">IBAN:</span>
                            <span class="detail-value iban"><?php echo $bank_details['iban']; ?></span>
                            <button class="copy-btn" onclick="copyIBAN()">Copy</button>
                        </div>
                        <div class="detail-row">
                            <span class="detail-label">Account Holder:</span>
                            <span class="detail-value"><?php echo $bank_details['account_holder']; ?></span>
                        </div>
                        <div class="detail-row highlight">
                            <span class="detail-label">Reference:</span>
                            <span class="detail-value reference"><?php echo $order['order_id']; ?></span>
                            <button class="copy-btn" onclick="copyReference()">Copy</button>
                        </div>
                        <div class="detail-row amount">
                            <span class="detail-label">Amount to Transfer:</span>
                            <span class="detail-value amount-value"><?php echo $order['total']; ?>₺</span>
                        </div>
                    </div>

                    <div class="payment-instructions">
                        <h4>Payment Instructions:</h4>
                        <ol>
                            <li>Transfer the exact amount to the bank account above</li>
                            <li>Include the Order ID <strong><?php echo $order['order_id']; ?></strong> in the transfer description</li>
                            <li>We will process your order within 24 hours after receiving payment</li>
                            <li>You will receive a confirmation email once payment is verified</li>
                        </ol>
                    </div>

                    <div class="alert-box">
                        <strong>⚠️ Important:</strong> Please keep your order ID for reference. Your order will be processed after payment confirmation.
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <button onclick="window.print()" class="btn btn-secondary">
                    🖨️ Print Order Details
                </button>
                <a href="index.php" class="btn btn-primary">
                    Continue Shopping
                </a>
            </div>

            <!-- Email Confirmation Notice -->
            <div class="email-notice">
                <div class="notice-icon">📧</div>
                <div>
                    <h4>Order Confirmation Email Sent</h4>
                    <p>We've sent an email to <strong><?php echo htmlspecialchars($order['customer']['email']); ?></strong> with your order details and payment instructions.</p>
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

    <script>
        // Copy IBAN to clipboard
        function copyIBAN() {
            const iban = '<?php echo $bank_details['iban']; ?>';
            navigator.clipboard.writeText(iban).then(() => {
                showCopyNotification('IBAN copied to clipboard!');
            });
        }

        // Copy reference to clipboard
        function copyReference() {
            const reference = '<?php echo $order['order_id']; ?>';
            navigator.clipboard.writeText(reference).then(() => {
                showCopyNotification('Order ID copied to clipboard!');
            });
        }

        // Show copy notification
        function showCopyNotification(message) {
            const notification = document.createElement('div');
            notification.className = 'copy-notification';
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.classList.add('show');
            }, 10);

            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => notification.remove(), 300);
            }, 2000);
        }

        // Clear session storage cart
        sessionStorage.removeItem('orderData');
        sessionStorage.removeItem('cart');
        sessionStorage.removeItem('checkoutFormData');

        // Animate success icon
        window.addEventListener('load', function() {
            const successIcon = document.querySelector('.success-icon');
            successIcon.style.animation = 'scaleIn 0.5s cubic-bezier(0.68, -0.55, 0.265, 1.55) 0.3s both';
        });
    </script>

    <style>
        @keyframes scaleIn {
            from {
                transform: scale(0);
                opacity: 0;
            }
            to {
                transform: scale(1);
                opacity: 1;
            }
        }

        .copy-notification {
            position: fixed;
            bottom: 30px;
            right: 30px;
            background: #4CAF50;
            color: white;
            padding: 1rem 1.5rem;
            border-radius: 8px;
            box-shadow: 0 4px 20px rgba(0,0,0,0.2);
            transform: translateY(100px);
            opacity: 0;
            transition: all 0.3s ease;
            z-index: 10000;
        }

        .copy-notification.show {
            transform: translateY(0);
            opacity: 1;
        }

        @media print {
            .navbar, .footer, .action-buttons, .copy-btn {
                display: none !important;
            }
        }
    </style>
</body>
</html>
<?php
// Clear the order from session after displaying
// unset($_SESSION['order']);
?>
