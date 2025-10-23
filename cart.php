<?php
session_start();
include 'config.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shopping Cart | Mashallah Boutique Center</title>
    <link rel="icon" href="https://i.postimg.cc/0yTrQDjy/Navy-White-Elegant-Modern-Fashion-Boutique-Logo.png" type="image/jpeg" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:wght@700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #8B4513;
            --secondary: #D2691E;
            --accent: #FFD700;
            --light: #FFF8DC;
            --dark: #654321;
            --text: #333333;
            --white: #FFFFFF;
            --gray: #888888;
            --transition: all 0.3s ease;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: var(--text);
            background-color: var(--light);
            line-height: 1.6;
        }

        h1, h2, h3, h4 {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
        }

        .logo-font {
            font-family: 'Dancing Script', cursive;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Navigation */
        .navbar {
            background: var(--white);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
        }

        .logo img {
            height: 50px;
            width: auto;
        }

        .logo-text {
            font-size: 1.8rem;
            color: var(--primary);
            font-weight: bold;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: var(--text);
            font-weight: 600;
            transition: var(--transition);
            position: relative;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -5px;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: var(--transition);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .btn {
            padding: 0.5rem 1.5rem;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
        }

        .btn-primary:hover {
            background: var(--secondary);
            transform: translateY(-2px);
        }

        .btn-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
        }

        /* Cart Header */
        .cart-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 120px 0 60px;
            text-align: center;
        }

        .cart-header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        /* Cart Content */
        .cart-content {
            padding: 60px 0;
        }

        .cart-container {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 2rem;
        }

        .cart-items {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .cart-item {
            display: flex;
            gap: 1rem;
            padding: 1.5rem 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .cart-item:last-child {
            border-bottom: none;
        }

        .item-image {
            width: 100px;
            height: 100px;
            background: var(--light);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
        }

        .item-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .item-image i {
            font-size: 2rem;
            color: var(--primary);
        }

        .item-details {
            flex: 1;
        }

        .item-details h3 {
            color: var(--primary);
            margin-bottom: 0.5rem;
        }

        .item-price {
            color: var(--secondary);
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 1rem;
        }

        .item-quantity {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin: 1rem 0;
        }

        .quantity-btn {
            width: 30px;
            height: 30px;
            border: 1px solid var(--primary);
            background: transparent;
            border-radius: 5px;
            cursor: pointer;
            transition: var(--transition);
        }

        .quantity-btn:hover {
            background: var(--primary);
            color: var(--white);
        }

        .quantity-input {
            width: 50px;
            text-align: center;
            border: 1px solid #e0e0e0;
            border-radius: 5px;
            padding: 0.25rem;
        }

        .remove-btn {
            color: var(--gray);
            background: none;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            padding: 0.5rem;
            border-radius: 5px;
        }

        .remove-btn:hover {
            color: #ff4444;
            background: #ffeaea;
        }

        .cart-summary {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            height: fit-content;
        }

        .summary-item {
            display: flex;
            justify-content: space-between;
            margin-bottom: 1rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #e0e0e0;
        }

        .summary-total {
            display: flex;
            justify-content: space-between;
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--primary);
            margin: 1.5rem 0;
            padding-top: 1rem;
            border-top: 2px solid var(--primary);
        }

        .empty-cart {
            text-align: center;
            padding: 4rem 2rem;
        }

        .empty-cart i {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .empty-cart h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .empty-cart p {
            color: var(--gray);
            margin-bottom: 2rem;
        }

        .continue-shopping {
            text-align: center;
            margin-top: 2rem;
            padding-top: 2rem;
            border-top: 1px solid #e0e0e0;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            padding: 60px 0 20px;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .footer-column h3 {
            color: var(--accent);
            margin-bottom: 1rem;
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.5rem;
        }

        .footer-links a {
            color: var(--light);
            text-decoration: none;
            transition: var(--transition);
        }

        .footer-links a:hover {
            color: var(--accent);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50%;
            text-decoration: none;
            transition: var(--transition);
        }

        .social-links a:hover {
            background: var(--accent);
            color: var(--dark);
            transform: translateY(-3px);
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: var(--gray);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .cart-header h1 {
                font-size: 2rem;
            }

            .cart-container {
                grid-template-columns: 1fr;
            }

            .cart-item {
                flex-direction: column;
                text-align: center;
            }

            .item-quantity {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <img src="https://i.postimg.cc/0yTrQDjy/Navy-White-Elegant-Modern-Fashion-Boutique-Logo.png" alt="Mashallah Boutique Center">
                <span class="logo-text logo-font">Mashallah Boutique</span>
            </a>

            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="shop.php">Shop</a>
                <a href="about.php">About</a>
                <a href="contact.php">Contact</a>
                <a href="cart.php" class="active">Cart</a>
            </div>
        </div>
    </nav>

    <!-- Cart Header -->
    <section class="cart-header">
        <div class="container">
            <h1 class="logo-font">Shopping Cart</h1>
            <p>Review your selected items</p>
        </div>
    </section>

    <!-- Cart Content -->
    <section class="cart-content">
        <div class="container">
            <!-- Empty Cart State -->
            <div class="empty-cart" id="emptyCart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Your Cart is Empty</h3>
                <p>Add some beautiful traditional wear to your cart!</p>
                <a href="shop.php" class="btn btn-primary">Start Shopping</a>
            </div>

            <!-- Cart Items -->
            <div class="cart-container" id="cartContainer" style="display: none;">
                <div class="cart-items" id="cartItems">
                    <h2>Cart Items (<span id="cartCount">0</span>)</h2>
                    <!-- Cart items will be dynamically added here -->
                </div>

                <div class="cart-summary">
                    <h2>Order Summary</h2>
                    <div class="summary-item">
                        <span>Subtotal</span>
                        <span id="summarySubtotal">Rs. 0</span>
                    </div>
                    <div class="summary-item">
                        <span>Shipping</span>
                        <span>Rs. 200</span>
                    </div>
                    <div class="summary-item">
                        <span>Tax</span>
                        <span>Rs. 0</span>
                    </div>
                    <div class="summary-total">
                        <span>Total</span>
                        <span id="summaryTotal">Rs. 0</span>
                    </div>
                    <a href="checkout.php" class="btn btn-primary" style="width: 100%; margin-bottom: 1rem;">Proceed to Checkout</a>
                    <div class="continue-shopping">
                        <a href="shop.php" class="btn btn-outline" style="width: 100%;">
                            <i class="fas fa-arrow-left"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Mashallah Boutique</h3>
                    <p>Your destination for elegant traditional wear since 2015.</p>
                    <div class="social-links">
                        <a href="https://www.facebook.com/share/1CHS4o5Hzs/"><i class="fab fa-facebook-f"></i></a>
                        <a href="https://www.instagram.com/ayanishaque7505?igsh=YzljYTk1ODg3Zg=="><i class="fab fa-instagram"></i></a>
                        <a href="https://chat.whatsapp.com/HfxKwmEA9InL8Bc5rX8lx3?mode=r_c"><i class="fab fa-whatsapp"></i></a>
                        <a href="https://www.youtube.com/@mashallahboutiquecenter"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer-column">
                    <h3>Quick Links</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="shop.php">Shop</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="#">Shipping Info</a></li>
                        <li><a href="#">Returns</a></li>
                        <li><a href="#">Size Guide</a></li>
                        <li><a href="#">FAQs</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt"></i> Sector 11/2, Orangi Town, Karachi</li>
                        <li><i class="fas fa-phone"></i> +92 314 2007505</li>
                        <li><i class="fas fa-envelope"></i> ayanali7509@gmail.com</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 Mashallah Boutique Center. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Load cart items
        function loadCart() {
            const cart = JSON.parse(localStorage.getItem('mashallah_cart')) || [];
            const emptyCart = document.getElementById('emptyCart');
            const cartContainer = document.getElementById('cartContainer');
            const cartItems = document.getElementById('cartItems');
            const cartCount = document.getElementById('cartCount');

            if (cart.length === 0) {
                emptyCart.style.display = 'block';
                cartContainer.style.display = 'none';
                return;
            }

            emptyCart.style.display = 'none';
            cartContainer.style.display = 'grid';

            let subtotal = 0;
            cartCount.textContent = cart.reduce((total, item) => total + item.quantity, 0);

            // Clear existing items
            const existingItems = cartItems.querySelectorAll('.cart-item');
            existingItems.forEach(item => item.remove());

            // Add cart items
            cart.forEach(item => {
                const itemTotal = parseInt(item.price) * item.quantity;
                subtotal += itemTotal;
                
                const cartItem = document.createElement('div');
                cartItem.className = 'cart-item';
                cartItem.innerHTML = `
                    <div class="item-image">
                        ${item.image ? 
                            `<img src="${item.image}" alt="${item.name}" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">` : 
                            ''
                        }
                        <i class="fas fa-tshirt" style="${item.image ? 'display: none;' : ''}"></i>
                    </div>
                    <div class="item-details">
                        <h3>${item.name}</h3>
                        <div class="item-price">Rs. ${parseInt(item.price).toLocaleString()}</div>
                        <div class="item-quantity">
                            <button class="quantity-btn" onclick="updateQuantity('${item.id}', ${item.quantity - 1})">-</button>
                            <input type="number" class="quantity-input" value="${item.quantity}" min="1" onchange="updateQuantity('${item.id}', parseInt(this.value))">
                            <button class="quantity-btn" onclick="updateQuantity('${item.id}', ${item.quantity + 1})">+</button>
                        </div>
                        <button class="remove-btn" onclick="removeFromCart('${item.id}')">
                            <i class="fas fa-trash"></i> Remove Item
                        </button>
                    </div>
                `;
                cartItems.appendChild(cartItem);
            });

            const shipping = 200;
            const total = subtotal + shipping;

            document.getElementById('summarySubtotal').textContent = 'Rs. ' + subtotal.toLocaleString();
            document.getElementById('summaryTotal').textContent = 'Rs. ' + total.toLocaleString();
        }

        // Update quantity
        function updateQuantity(productId, newQuantity) {
            if (newQuantity < 1) {
                removeFromCart(productId);
                return;
            }
            
            let cart = JSON.parse(localStorage.getItem('mashallah_cart')) || [];
            const item = cart.find(item => item.id === productId);
            
            if (item) {
                item.quantity = newQuantity;
                localStorage.setItem('mashallah_cart', JSON.stringify(cart));
                loadCart();
                
                // Show notification
                showNotification('Quantity updated successfully!', 'success');
            }
        }

        // Remove from cart
        function removeFromCart(productId) {
            let cart = JSON.parse(localStorage.getItem('mashallah_cart')) || [];
            const itemIndex = cart.findIndex(item => item.id === productId);
            
            if (itemIndex !== -1) {
                const itemName = cart[itemIndex].name;
                cart.splice(itemIndex, 1);
                localStorage.setItem('mashallah_cart', JSON.stringify(cart));
                loadCart();
                
                // Show notification
                showNotification(`${itemName} removed from cart`, 'info');
            }
        }

        // Show notification
        function showNotification(message, type = 'info') {
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 20px;
                background: ${type === 'success' ? '#4CAF50' : type === 'error' ? '#f44336' : '#2196F3'};
                color: white;
                padding: 1rem 1.5rem;
                border-radius: 5px;
                box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                z-index: 10000;
                transform: translateX(100%);
                transition: transform 0.3s ease;
            `;
            notification.textContent = message;
            
            document.body.appendChild(notification);
            
            // Animate in
            setTimeout(() => {
                notification.style.transform = 'translateX(0)';
            }, 100);
            
            // Remove after 3 seconds
            setTimeout(() => {
                notification.style.transform = 'translateX(100%)';
                setTimeout(() => {
                    document.body.removeChild(notification);
                }, 300);
            }, 3000);
        }

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', function() {
            loadCart();
            
            // Add animations
            gsap.from('.cart-header h1', {
                duration: 1,
                y: 50,
                opacity: 0,
                ease: "power2.out"
            });
            
            gsap.from('.cart-header p', {
                duration: 1,
                y: 30,
                opacity: 0,
                delay: 0.3,
                ease: "power2.out"
            });
        });
    </script>
</body>
</html>