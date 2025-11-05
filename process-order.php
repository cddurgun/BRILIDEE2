<?php
/**
 * Order Processing Script with Resend Email Integration
 * Bafa Olive Store
 */

// Configuration
define('RESEND_API_KEY', 're_a4aAn6Cn_3BZryagdccszuQubuwoaa6Y5');
define('NOTIFICATION_EMAIL', 'cdenizcandurgun@gmail.com');
define('FROM_EMAIL', 'orders@bafaolive.com');

// Start session
session_start();

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

// Sanitize and validate input
function sanitize_input($data) {
    return htmlspecialchars(strip_tags(trim($data)));
}

// Collect form data
$customer_data = [
    'full_name' => sanitize_input($_POST['full_name'] ?? ''),
    'email' => filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL),
    'phone' => sanitize_input($_POST['phone'] ?? ''),
    'address' => sanitize_input($_POST['address'] ?? ''),
    'city' => sanitize_input($_POST['city'] ?? ''),
    'postal_code' => sanitize_input($_POST['postal_code'] ?? ''),
    'notes' => sanitize_input($_POST['notes'] ?? '')
];

// Validate required fields
$required_fields = ['full_name', 'email', 'phone', 'address', 'city', 'postal_code'];
$errors = [];

foreach ($required_fields as $field) {
    if (empty($customer_data[$field])) {
        $errors[] = "Missing required field: $field";
    }
}

// Validate email
if (!filter_var($customer_data['email'], FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Invalid email address";
}

// Get order data
$order_data = json_decode($_POST['order_data'] ?? '[]', true);

if (empty($order_data)) {
    $errors[] = "No items in order";
}

// If there are errors, redirect back
if (!empty($errors)) {
    $_SESSION['errors'] = $errors;
    header('Location: checkout.php');
    exit;
}

// Generate order ID
$order_id = 'BOS-' . date('Ymd') . '-' . strtoupper(substr(uniqid(), -6));

// Calculate totals
$subtotal = 0;
foreach ($order_data as $item) {
    $subtotal += $item['total'];
}

// Store order in session for confirmation page
$_SESSION['order'] = [
    'order_id' => $order_id,
    'customer' => $customer_data,
    'items' => $order_data,
    'subtotal' => $subtotal,
    'total' => $subtotal,
    'date' => date('Y-m-d H:i:s')
];

// Bank details
$bank_details = [
    'bank_name' => 'TÜRKİYE İŞ BANKASI',
    'iban' => 'TR11 0006 4000 0013 4260 6872 71',
    'account_holder' => 'Bafa Olive Store'
];

// Send email notification using Resend API
$email_sent = sendEmailNotification($order_id, $customer_data, $order_data, $subtotal, $bank_details);

// Redirect to confirmation page
header('Location: order-confirmation.php');
exit;

/**
 * Send email notification using Resend API
 */
function sendEmailNotification($order_id, $customer, $items, $total, $bank_details) {
    // Prepare email HTML content
    $html_content = generateEmailHTML($order_id, $customer, $items, $total, $bank_details);

    // Prepare email data
    $email_data = [
        'from' => FROM_EMAIL,
        'to' => [NOTIFICATION_EMAIL],
        'subject' => "New Order: $order_id - Bafa Olive Store",
        'html' => $html_content
    ];

    // Initialize cURL
    $ch = curl_init('https://api.resend.com/emails');

    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Authorization: Bearer ' . RESEND_API_KEY,
        'Content-Type: application/json'
    ]);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($email_data));

    // Execute request
    $response = curl_exec($ch);
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);

    curl_close($ch);

    // Log result (optional - for debugging)
    if ($http_code === 200) {
        error_log("Email sent successfully for order: $order_id");
        return true;
    } else {
        error_log("Failed to send email for order: $order_id. Response: $response");
        return false;
    }
}

/**
 * Generate HTML email content
 */
function generateEmailHTML($order_id, $customer, $items, $total, $bank_details) {
    $items_html = '';

    foreach ($items as $item) {
        $items_html .= "
            <tr>
                <td style='padding: 15px; border-bottom: 1px solid #e5e5e5;'>
                    <strong>{$item['name']}</strong><br>
                    <span style='color: #666; font-size: 14px;'>Quantity: {$item['quantity']}</span>
                </td>
                <td style='padding: 15px; border-bottom: 1px solid #e5e5e5; text-align: right;'>
                    {$item['price']}₺ × {$item['quantity']}
                </td>
                <td style='padding: 15px; border-bottom: 1px solid #e5e5e5; text-align: right; font-weight: bold;'>
                    {$item['total']}₺
                </td>
            </tr>
        ";
    }

    $html = "
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset='UTF-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <title>New Order - Bafa Olive Store</title>
    </head>
    <body style='font-family: -apple-system, BlinkMacSystemFont, \"Segoe UI\", Roboto, sans-serif; line-height: 1.6; color: #333; max-width: 600px; margin: 0 auto; padding: 20px;'>
        <div style='background: linear-gradient(135deg, #6B8E23, #9ACD32); padding: 30px; text-align: center; border-radius: 10px 10px 0 0;'>
            <h1 style='color: white; margin: 0; font-size: 28px;'>🫒 Bafa Olive Store</h1>
            <p style='color: rgba(255,255,255,0.9); margin: 10px 0 0 0;'>New Order Received</p>
        </div>

        <div style='background: white; padding: 30px; border: 1px solid #e5e5e5; border-top: none;'>
            <div style='background: #f8f9fa; padding: 20px; border-radius: 8px; margin-bottom: 25px;'>
                <h2 style='margin: 0 0 15px 0; color: #2C3E20; font-size: 20px;'>Order Details</h2>
                <table style='width: 100%; border-collapse: collapse;'>
                    <tr>
                        <td style='padding: 8px 0; color: #666;'>Order ID:</td>
                        <td style='padding: 8px 0; font-weight: bold; text-align: right;'>$order_id</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; color: #666;'>Date:</td>
                        <td style='padding: 8px 0; text-align: right;'>" . date('d M Y, H:i') . "</td>
                    </tr>
                </table>
            </div>

            <h3 style='color: #2C3E20; border-bottom: 2px solid #6B8E23; padding-bottom: 10px; margin-bottom: 20px;'>Customer Information</h3>
            <table style='width: 100%; margin-bottom: 25px;'>
                <tr>
                    <td style='padding: 8px 0; color: #666; width: 120px;'>Name:</td>
                    <td style='padding: 8px 0; font-weight: 500;'>{$customer['full_name']}</td>
                </tr>
                <tr>
                    <td style='padding: 8px 0; color: #666;'>Email:</td>
                    <td style='padding: 8px 0;'><a href='mailto:{$customer['email']}' style='color: #6B8E23;'>{$customer['email']}</a></td>
                </tr>
                <tr>
                    <td style='padding: 8px 0; color: #666;'>Phone:</td>
                    <td style='padding: 8px 0;'>{$customer['phone']}</td>
                </tr>
                <tr>
                    <td style='padding: 8px 0; color: #666; vertical-align: top;'>Address:</td>
                    <td style='padding: 8px 0;'>{$customer['address']}<br>{$customer['city']}, {$customer['postal_code']}</td>
                </tr>
            </table>

            " . (!empty($customer['notes']) ? "
            <div style='background: #fff9e6; padding: 15px; border-radius: 8px; border-left: 4px solid #FFD700; margin-bottom: 25px;'>
                <strong style='color: #8B4513;'>Order Notes:</strong><br>
                <p style='margin: 5px 0 0 0; color: #666;'>{$customer['notes']}</p>
            </div>
            " : "") . "

            <h3 style='color: #2C3E20; border-bottom: 2px solid #6B8E23; padding-bottom: 10px; margin-bottom: 20px;'>Order Items</h3>
            <table style='width: 100%; border-collapse: collapse; margin-bottom: 25px;'>
                <thead>
                    <tr style='background: #f8f9fa;'>
                        <th style='padding: 12px 15px; text-align: left; border-bottom: 2px solid #6B8E23;'>Product</th>
                        <th style='padding: 12px 15px; text-align: right; border-bottom: 2px solid #6B8E23;'>Unit Price</th>
                        <th style='padding: 12px 15px; text-align: right; border-bottom: 2px solid #6B8E23;'>Total</th>
                    </tr>
                </thead>
                <tbody>
                    $items_html
                    <tr>
                        <td colspan='2' style='padding: 20px 15px 15px; text-align: right; font-size: 18px; font-weight: bold; color: #2C3E20;'>
                            Total Amount:
                        </td>
                        <td style='padding: 20px 15px 15px; text-align: right; font-size: 24px; font-weight: bold; color: #6B8E23;'>
                            {$total}₺
                        </td>
                    </tr>
                </tbody>
            </table>

            <div style='background: linear-gradient(135deg, rgba(107, 142, 35, 0.1), rgba(154, 205, 50, 0.1)); padding: 20px; border-radius: 8px; border: 2px solid #6B8E23;'>
                <h3 style='color: #2C3E20; margin: 0 0 15px 0;'>💳 Bank Transfer Details</h3>
                <p style='margin: 0 0 10px 0; color: #666; font-size: 14px;'>Please complete the payment using the following bank details:</p>
                <table style='width: 100%; background: white; padding: 15px; border-radius: 6px;'>
                    <tr>
                        <td style='padding: 8px 0; color: #666; font-weight: 500;'>Bank Name:</td>
                        <td style='padding: 8px 0; font-weight: bold;'>{$bank_details['bank_name']}</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; color: #666; font-weight: 500;'>IBAN:</td>
                        <td style='padding: 8px 0; font-family: monospace; font-weight: bold; color: #6B8E23;'>{$bank_details['iban']}</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; color: #666; font-weight: 500;'>Account Holder:</td>
                        <td style='padding: 8px 0; font-weight: bold;'>{$bank_details['account_holder']}</td>
                    </tr>
                    <tr>
                        <td style='padding: 8px 0; color: #666; font-weight: 500;'>Reference:</td>
                        <td style='padding: 8px 0; font-weight: bold;'>$order_id</td>
                    </tr>
                </table>
                <p style='margin: 15px 0 0 0; color: #8B4513; font-size: 13px;'>⚠️ Please include the Order ID in the transfer description.</p>
            </div>
        </div>

        <div style='background: #2C3E20; color: rgba(255,255,255,0.8); padding: 20px; text-align: center; border-radius: 0 0 10px 10px; font-size: 14px;'>
            <p style='margin: 0 0 10px 0;'>Bafa Olive Store - Premium Aegean Olive Products</p>
            <p style='margin: 0; font-size: 12px;'>📍 Bafa, Aydın, Turkey | 📧 info@bafaolive.com</p>
        </div>
    </body>
    </html>
    ";

    return $html;
}
?>
