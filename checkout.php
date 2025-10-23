<?php
session_start();
include 'config.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout | Mashallah Boutique Center</title>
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
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .btn {
            padding: 0.8rem 2rem;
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
        }

        .btn-success {
            background: #27ae60;
            color: var(--white);
        }

        .btn-success:hover {
            background: #219a52;
        }

        /* Checkout Header */
        .checkout-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 120px 0 60px;
            text-align: center;
        }

        .checkout-header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        /* Checkout Content */
        .checkout-content {
            padding: 60px 0;
        }

        .checkout-container {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .checkout-form {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .checkout-form h2 {
            color: var(--primary);
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: var(--dark);
            font-weight: 600;
        }

        .form-control {
            width: 100%;
            padding: 1rem;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
        }

        textarea.form-control {
            min-height: 100px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
        }

        .order-summary {
            background: var(--white);
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }

        .order-items {
            margin-bottom: 2rem;
        }

        .order-item {
            display: flex;
            justify-content: space-between;
            padding: 1rem 0;
            border-bottom: 1px solid #e0e0e0;
        }

        .order-total {
            border-top: 2px solid var(--primary);
            padding-top: 1rem;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

        .grand-total {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary);
        }

        .empty-cart {
            text-align: center;
            padding: 3rem 2rem;
            color: var(--gray);
        }

        .empty-cart i {
            font-size: 4rem;
            margin-bottom: 1rem;
            color: var(--primary);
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

        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: var(--gray);
        }

        /* Success Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }

        .modal-content {
            background: var(--white);
            border-radius: 20px;
            padding: 3rem;
            text-align: center;
            max-width: 500px;
            width: 90%;
        }

        .modal-icon {
            font-size: 4rem;
            color: #27ae60;
            margin-bottom: 1rem;
        }

        /* Loading Spinner */
        .loading {
            display: none;
            text-align: center;
            padding: 2rem;
        }

        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f3f3;
            border-top: 4px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin: 0 auto 1rem;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        @media (max-width: 768px) {
            .checkout-container {
                grid-template-columns: 1fr;
            }
            .form-row {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <!-- Navigation -->
    <nav class="navbar">
        <div class="container nav-container">
            <a href="index.php" class="logo">
                <img src="https://i.postimg.cc/0yTrQDjy/Navy-White-Elegant-Modern-Fashion-Boutique-Logo.png" alt="Mashallah Boutique">
                <span class="logo-text">Mashallah Boutique</span>
            </a>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="shop.php">Shop</a>
                <a href="about.php">About</a>
                <a href="contact.php">Contact</a>
                <a href="cart.php">Cart</a>
            </div>
        </div>
    </nav>

    <!-- Checkout Header -->
    <section class="checkout-header">
        <div class="container">
            <h1>Checkout</h1>
            <p>Complete your order and we'll contact you soon</p>
        </div>
    </section>

    <!-- Checkout Content -->
    <section class="checkout-content">
        <div class="container">
            <!-- Empty Cart State -->
            <div class="empty-cart" id="emptyCart">
                <i class="fas fa-shopping-cart"></i>
                <h3>Your Cart is Empty</h3>
                <p>Add products to your cart first!</p>
                <a href="shop.php" class="btn btn-primary">Start Shopping</a>
            </div>

            <!-- Loading State -->
            <div class="loading" id="loadingState">
                <div class="spinner"></div>
                <p>Submitting your order...</p>
            </div>

            <!-- Checkout Form -->
            <div class="checkout-container" id="checkoutContainer" style="display: none;">
                <div class="checkout-form">
                    <h2><i class="fas fa-user"></i> Customer Information</h2>
                    <form id="checkoutForm">
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" class="form-control" required placeholder="Enter your full name">
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number *</label>
                                <input type="tel" id="phone" name="phone" class="form-control" required placeholder="Enter your WhatsApp number">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="email">Email Address (Optional)</label>
                            <input type="email" id="email" name="email" class="form-control" placeholder="Enter your email address">
                        </div>

                        <div class="form-group">
                            <label for="address">Delivery Address *</label>
                            <textarea id="address" name="address" class="form-control" required placeholder="Enter your complete delivery address"></textarea>
                        </div>

                        <div class="form-group">
                            <label for="city">City *</label>
                            <select id="city" name="city" class="form-control" required>
                                <option value="">Select your city</option>
                                <option value="karachi">Karachi</option>
                                <option value="lahore">Lahore</option>
                                <option value="islamabad">Islamabad</option>
                                <option value="rawalpindi">Rawalpindi</option>
                                <option value="faisalabad">Faisalabad</option>
                                <option value="multan">Multan</option>
                                <option value="other">Other City</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="message">Additional Instructions (Optional)</label>
                            <textarea id="message" name="message" class="form-control" placeholder="Any special instructions..."></textarea>
                        </div>

                        <button type="submit" class="btn btn-success" style="width: 100%; padding: 1.2rem; font-size: 1.1rem;">
                            <i class="fas fa-paper-plane"></i> Place Order
                        </button>

                        <p style="text-align: center; margin-top: 1rem; color: var(--gray); font-size: 0.9rem;">
                            <i class="fas fa-info-circle"></i> We'll contact you on WhatsApp to confirm your order
                        </p>
                    </form>
                </div>

                <!-- Order Summary -->
                <div class="order-summary">
                    <h2><i class="fas fa-receipt"></i> Order Summary</h2>
                    <div class="order-items" id="orderItems">
                        <!-- Order items will be loaded here -->
                    </div>

                    <div class="order-total">
                        <div class="total-row">
                            <span>Subtotal:</span>
                            <span id="subtotal">Rs. 0</span>
                        </div>
                        <div class="total-row">
                            <span>Shipping:</span>
                            <span>Rs. 200</span>
                        </div>
                        <div class="total-row grand-total">
                            <span>Total Amount:</span>
                            <span id="grandTotal">Rs. 0</span>
                        </div>
                    </div>

                    <div style="background: var(--light); padding: 1rem; border-radius: 10px; margin-top: 1rem;">
                        <h4><i class="fas fa-info-circle"></i> Order Process</h4>
                        <p style="font-size: 0.9rem; margin: 0;">
                            1. Place order<br>
                            2. We contact you on WhatsApp<br>
                            3. Confirm details & payment<br>
                            4. We deliver to your address
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Modal -->
    <div id="successModal" class="modal">
        <div class="modal-content">
            <div class="modal-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <h3>Order Submitted Successfully!</h3>
            <p>Your order has been submitted to the admin panel.</p>
            <p><strong>Order ID: <span id="orderId"></span></strong></p>
            <p>We will contact you on WhatsApp within 24 hours to confirm your order.</p>
            <div style="margin-top: 2rem;">
                <a href="index.php" class="btn btn-primary">
                    <i class="fas fa-home"></i> Back to Home
                </a>
                <a href="shop.php" class="btn btn-success" style="margin-left: 1rem;">
                    <i class="fas fa-shopping-bag"></i> Continue Shopping
                </a>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Mashallah Boutique</h3>
                    <p>Your destination for elegant traditional wear since 2015.</p>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <p><i class="fas fa-phone"></i> +92 314 2007505</p>
                    <p><i class="fas fa-map-marker-alt"></i> Orangi Town, Karachi</p>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 Mashallah Boutique Center. All rights reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Load order summary
        function loadOrderSummary() {
            const cart = JSON.parse(localStorage.getItem('mashallah_cart')) || [];
            const emptyCart = document.getElementById('emptyCart');
            const checkoutContainer = document.getElementById('checkoutContainer');
            const loadingState = document.getElementById('loadingState');

            if (cart.length === 0) {
                emptyCart.style.display = 'block';
                checkoutContainer.style.display = 'none';
                loadingState.style.display = 'none';
                return;
            }

            emptyCart.style.display = 'none';
            checkoutContainer.style.display = 'grid';
            loadingState.style.display = 'none';

            let subtotal = 0;
            const orderItems = document.getElementById('orderItems');
            orderItems.innerHTML = '';

            cart.forEach(item => {
                const itemTotal = parseInt(item.price) * item.quantity;
                subtotal += itemTotal;
                
                const orderItem = document.createElement('div');
                orderItem.className = 'order-item';
                orderItem.innerHTML = `
                    <div>
                        <strong>${item.name}</strong><br>
                        <small>Quantity: ${item.quantity} | Rs. ${parseInt(item.price).toLocaleString()} each</small>
                    </div>
                    <div style="font-weight: 600; color: var(--secondary);">
                        Rs. ${itemTotal.toLocaleString()}
                    </div>
                `;
                orderItems.appendChild(orderItem);
            });

            const grandTotal = subtotal + 200;
            document.getElementById('subtotal').textContent = 'Rs. ' + subtotal.toLocaleString();
            document.getElementById('grandTotal').textContent = 'Rs. ' + grandTotal.toLocaleString();
        }

        // Submit order to admin panel
        document.getElementById('checkoutForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            const cart = JSON.parse(localStorage.getItem('mashallah_cart')) || [];
            if (cart.length === 0) {
                alert('Your cart is empty!');
                return;
            }

            // Show loading
            const checkoutContainer = document.getElementById('checkoutContainer');
            const loadingState = document.getElementById('loadingState');
            checkoutContainer.style.display = 'none';
            loadingState.style.display = 'block';

            const formData = new FormData(this);
            
            // Calculate totals
            const subtotal = cart.reduce((sum, item) => sum + (parseInt(item.price) * item.quantity), 0);
            const grandTotal = subtotal + 200;

            // Create order data
            const orderData = {
                customer: {
                    name: formData.get('name'),
                    phone: formData.get('phone'),
                    email: formData.get('email') || 'Not provided',
                    address: formData.get('address'),
                    city: formData.get('city'),
                    message: formData.get('message') || 'No additional instructions'
                },
                items: cart,
                subtotal: subtotal,
                shipping: 200,
                total: grandTotal,
                order_date: new Date().toISOString(),
                order_id: 'MB-' + Date.now().toString().slice(-8),
                status: 'new'
            };

            // Save order to localStorage (this is the admin panel database)
            let orders = JSON.parse(localStorage.getItem('mashallah_orders')) || [];
            orders.push(orderData);
            localStorage.setItem('mashallah_orders', JSON.stringify(orders));

            // Clear cart
            localStorage.removeItem('mashallah_cart');

            // Simulate processing delay
            setTimeout(() => {
                // Show success modal
                document.getElementById('orderId').textContent = orderData.order_id;
                document.getElementById('successModal').style.display = 'flex';
                loadingState.style.display = 'none';
            }, 1500);
        });

        // Close modal when clicking outside
        window.addEventListener('click', function(event) {
            const modal = document.getElementById('successModal');
            if (event.target === modal) {
                modal.style.display = 'none';
                window.location.href = 'index.php';
            }
        });

        // Initialize on page load
        document.addEventListener('DOMContentLoaded', loadOrderSummary);
    </script>
</body>
</html>