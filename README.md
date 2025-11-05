# 🫒 Bafa Olive Store - Premium E-Commerce Website

A beautiful, modern, mobile-first landing page for an olive products shop built with HTML, PHP, CSS, and JavaScript. Features stunning animations, responsive design, and email notifications via Resend API.

## ✨ Features

- **Beautiful Modern Design**: Clean, minimalist interface with smooth animations
- **Mobile-First Responsive**: Optimized for all devices (mobile, tablet, desktop)
- **Animated Background**: Floating olive elements with parallax effects
- **Product Showcase**: 3 premium products with detailed pages
- **Shopping Cart**: Real-time cart updates with quantity management
- **Checkout System**: Multi-step checkout process
- **Email Notifications**: Automated order emails using Resend API
- **Bank Transfer Payment**: Display bank details for EFT/Havale payments
- **Order Confirmation**: Beautiful confirmation page with print functionality

## 🛍️ Products

1. **Premium Olive Oil** (1L) - 499₺
2. **Natural Olive Soap** (1kg) - 199₺
3. **Fresh Olives** (1kg) - 99₺

**Business Rules**: Maximum 2 units per product per order.

## 📁 Project Structure

```
BRILIDEE2/
├── index.php                 # Main landing page
├── about.php                 # About us page
├── product-detail.php        # Product detail pages
├── checkout.php              # Checkout page
├── process-order.php         # Order processing script
├── order-confirmation.php    # Order confirmation page
├── css/
│   ├── style.css            # Main styles with animations
│   ├── about.css            # About page styles
│   ├── product.css          # Product detail styles
│   ├── checkout.css         # Checkout page styles
│   └── confirmation.css     # Confirmation page styles
├── js/
│   ├── main.js              # Main JavaScript & cart functionality
│   ├── about.js             # About page animations
│   ├── product.js           # Product page functionality
│   └── checkout.js          # Checkout form validation
└── images/                   # Product images directory
```

## 🚀 Installation & Setup

### Prerequisites

- PHP 7.4 or higher
- cPanel hosting account
- Resend API key (included in code)

### Installation Steps

1. **Upload Files to cPanel**
   ```
   Upload all files to your public_html directory via cPanel File Manager or FTP
   ```

2. **Set Permissions**
   ```
   Ensure PHP files have 644 permissions
   Ensure directories have 755 permissions
   ```

3. **Configure Email Settings**

   The email settings are already configured in `process-order.php`:
   - Resend API Key: `re_a4aAn6Cn_3BZryagdccszuQubuwoaa6Y5`
   - Notification Email: `cdenizcandurgun@gmail.com`

   To change these, edit lines 8-10 in `process-order.php`:
   ```php
   define('RESEND_API_KEY', 'your-api-key-here');
   define('NOTIFICATION_EMAIL', 'your-email@example.com');
   define('FROM_EMAIL', 'orders@bafaolive.com');
   ```

4. **Update Bank Details (Optional)**

   Bank transfer details are set in:
   - `process-order.php` (for email)
   - `order-confirmation.php` (for display)

   Current details:
   - Bank: TÜRKİYE İŞ BANKASI
   - IBAN: TR11 0006 4000 0013 4260 6872 71

5. **Add Product Images (Optional)**

   Add your product images to the `images/` directory:
   - `olive-oil.jpg` - Olive oil product image
   - `olive-soap.jpg` - Olive soap product image
   - `olives.jpg` - Fresh olives product image
   - `hero-olive.jpg` - Hero section image
   - `olive-grove.jpg` - About page image

   **Note**: SVG placeholders are used if images are missing

6. **Test the Website**

   Visit your website URL and test:
   - Product browsing
   - Add to cart functionality
   - Checkout process
   - Order submission
   - Email notifications

## 💻 Usage

### Customer Flow

1. **Browse Products**: View products on the landing page
2. **Product Details**: Click on products to see detailed information
3. **Add to Cart**: Select quantity (max 2) and add to cart
4. **Checkout**: Fill in delivery information
5. **Confirmation**: Receive order details and bank transfer information
6. **Payment**: Complete bank transfer using provided details

### Admin Flow

When a customer places an order:
1. Email notification sent to `cdenizcandurgun@gmail.com`
2. Email contains:
   - Order ID
   - Customer information
   - Order items and total
   - Bank transfer details
3. Admin verifies payment and processes order

## 🎨 Customization

### Colors

Edit CSS variables in `css/style.css`:
```css
:root {
    --primary-color: #6B8E23;      /* Main green color */
    --primary-dark: #556B2F;       /* Darker green */
    --primary-light: #9ACD32;      /* Lighter green */
    --secondary-color: #D2691E;    /* Accent orange */
    --accent-color: #FFD700;       /* Gold accent */
}
```

### Products

To change product details, edit:
- `index.php` (main product cards)
- `product-detail.php` (detailed information)
- `js/main.js` (prices and names)

### Text Content

All text can be edited directly in the PHP files:
- `index.php` - Landing page content
- `about.php` - About us content
- `product-detail.php` - Product descriptions

## 📱 Responsive Design

The site is fully responsive with breakpoints:
- Mobile: < 768px
- Tablet: 768px - 1024px
- Desktop: > 1024px

## 🔒 Security Features

- Input sanitization and validation
- XSS protection
- SQL injection prevention (no database used)
- Session management
- Secure email transmission via Resend API

## 🌟 Key Features Explained

### Animated Background
Floating olive shapes with parallax effect on scroll

### Cart Management
- Real-time cart updates
- Quantity limits (max 2 per product)
- Session storage for cart persistence
- Animated cart summary

### Email Notifications
Professional HTML emails sent via Resend API containing:
- Order details
- Customer information
- Bank transfer instructions
- Formatted and branded design

### Order Confirmation
- Printable order summary
- Copy-to-clipboard functionality for IBAN and Order ID
- Clear payment instructions
- Order tracking information

## 🐛 Troubleshooting

### Emails Not Sending

1. Check Resend API key is correct
2. Verify cURL is enabled in PHP
3. Check email delivery logs in Resend dashboard
4. Ensure `FROM_EMAIL` domain is verified in Resend

### Cart Not Working

1. Ensure JavaScript is enabled
2. Clear browser cache
3. Check browser console for errors
4. Verify session storage is enabled

### Images Not Loading

1. Upload images to `images/` directory
2. Check file permissions (644)
3. Verify image filenames match code
4. SVG placeholders will show if images missing

## 📞 Support

For issues or questions:
- Email: cdenizcandurgun@gmail.com
- Check browser console for JavaScript errors
- Review PHP error logs in cPanel

## 📄 License

This project is proprietary software for Bafa Olive Store.

## 🎯 Future Enhancements

Potential improvements:
- Database integration for order management
- Customer accounts and order history
- Payment gateway integration (credit card)
- Inventory management system
- Admin dashboard
- Multi-language support
- Product reviews and ratings

---

**Built with ❤️ for Bafa Olive Store**

*Last Updated: November 2024*
