<?php
    include('config.php');
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop | Mashallah Boutique Center</title>
    <link rel="icon" href="https://i.postimg.cc/0yTrQDjy/Navy-White-Elegant-Modern-Fashion-Boutique-Logo.png" type="image/jpeg" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:wght@700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js"></script>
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

        .auth-buttons {
            display: flex;
            gap: 1rem;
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

        /* Store Header */
        .store-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 120px 0 60px;
            text-align: center;
        }

        .store-header h1 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        /* Store Content */
        .store-content {
            padding: 60px 0;
        }

        .store-sidebar {
            background: var(--white);
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            margin-bottom: 2rem;
        }

        .store-sidebar h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            border-bottom: 2px solid var(--accent);
            padding-bottom: 0.5rem;
        }

        .category-filters {
            list-style: none;
        }

        .category-filters li {
            margin-bottom: 0.5rem;
        }

        .category-filters a {
            color: var(--text);
            text-decoration: none;
            transition: var(--transition);
            display: block;
            padding: 0.5rem;
            border-radius: 5px;
        }

        .category-filters a:hover,
        .category-filters a.active {
            background: var(--primary);
            color: var(--white);
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 2rem;
            min-height: 400px;
        }

        .product-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .product-image-container {
            height: 300px;
            background: var(--light);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
            padding: 1rem;
        }

        .product-image {
            width: 100%;
            height: 100%;
            object-fit: contain;
            transition: var(--transition);
        }

        .product-card:hover .product-image {
            transform: scale(1.05);
        }

        .product-image-placeholder {
            font-size: 3rem;
            color: var(--primary);
        }

        .product-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--accent);
            color: var(--dark);
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .product-info {
            padding: 1.5rem;
            flex-grow: 1;
            display: flex;
            flex-direction: column;
        }

        .product-info h3 {
            color: var(--primary);
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }

        .product-description {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 1rem;
            flex-grow: 1;
        }

        .product-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--secondary);
            margin-bottom: 1rem;
        }

        .product-actions {
            display: flex;
            gap: 0.5rem;
            margin-top: auto;
        }

        .btn-sm {
            padding: 0.5rem 1rem;
            font-size: 0.9rem;
            flex: 1;
        }

        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            background: var(--white);
            border-radius: 15px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            grid-column: 1 / -1;
        }

        .empty-state i {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .empty-state h3 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .empty-state p {
            color: var(--gray);
            margin-bottom: 2rem;
        }

        /* Product Details Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.8);
            z-index: 2000;
            overflow-y: auto;
        }

        .modal-content {
            background: var(--white);
            margin: 2rem auto;
            border-radius: 20px;
            max-width: 1000px;
            position: relative;
            animation: modalSlideIn 0.3s ease;
        }

        @keyframes modalSlideIn {
            from {
                opacity: 0;
                transform: translateY(-50px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .close-modal {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: var(--primary);
            color: var(--white);
            border: none;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            cursor: pointer;
            z-index: 10;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }

        .product-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 0;
        }

        .product-gallery {
            background: var(--light);
            border-radius: 20px 0 0 20px;
            padding: 3rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-product-image {
            max-width: 100%;
            max-height: 500px;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 10px;
        }

        .product-info-details {
            padding: 3rem;
        }

        .product-title {
            font-size: 2rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .product-rating {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }

        .stars {
            color: var(--accent);
        }

        .review-count {
            color: var(--gray);
            font-size: 0.9rem;
        }

        .price-section {
            margin-bottom: 2rem;
        }

        .current-price {
            font-size: 2.5rem;
            color: var(--secondary);
            font-weight: bold;
            margin-right: 1rem;
        }

        .original-price {
            font-size: 1.5rem;
            color: var(--gray);
            text-decoration: line-through;
        }

        .discount-badge {
            background: #e74c3c;
            color: white;
            padding: 0.25rem 0.75rem;
            border-radius: 15px;
            font-size: 0.9rem;
            margin-left: 1rem;
        }

        .product-description-full {
            margin-bottom: 2rem;
            line-height: 1.8;
            color: var(--text);
        }

        .features-list {
            background: var(--light);
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .features-list h4 {
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .features-list ul {
            list-style: none;
            padding: 0;
        }

        .features-list li {
            padding: 0.5rem 0;
            border-bottom: 1px solid rgba(0,0,0,0.1);
        }

        .features-list li:last-child {
            border-bottom: none;
        }

        .features-list li::before {
            content: '✓';
            color: var(--primary);
            font-weight: bold;
            margin-right: 0.5rem;
        }

        .care-instructions {
            background: #f8f9fa;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
            border-left: 4px solid var(--primary);
        }

        .care-instructions h4 {
            color: var(--primary);
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .care-instructions h4 i {
            color: var(--secondary);
        }

        .care-instructions ul {
            list-style: none;
            padding: 0;
        }

        .care-instructions li {
            padding: 0.3rem 0;
            color: var(--dark);
            font-size: 0.9rem;
        }

        .care-instructions li::before {
            content: '•';
            color: var(--primary);
            font-weight: bold;
            margin-right: 0.5rem;
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 2rem;
        }

        .btn-large {
            padding: 1rem 2rem;
            font-size: 1.1rem;
            flex: 1;
        }

        .btn-success {
            background: #27ae60;
        }

        .btn-success:hover {
            background: #219a52;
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

        /* Loading State */
        .loading {
            text-align: center;
            padding: 2rem;
            color: var(--gray);
        }

        .loading i {
            font-size: 2rem;
            margin-bottom: 1rem;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
            }

            .store-header h1 {
                font-size: 2rem;
            }

            .products-grid {
                grid-template-columns: 1fr;
            }

            .product-details {
                grid-template-columns: 1fr;
            }

            .product-gallery {
                border-radius: 20px 20px 0 0;
                padding: 2rem;
            }

            .modal-product-image {
                max-height: 300px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .modal-content {
                margin: 1rem;
            }

            .product-image-container {
                height: 250px;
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
    <a href="cart.php">Cart</a>
</div>
            </div>
        </div>
    </nav>

    <!-- Store Header -->
    <section class="store-header">
        <div class="container">
            <h1 class="logo-font">Our Collection</h1>
            <p>Discover the perfect traditional wear for every occasion</p>
        </div>
    </section>

    <!-- Store Content -->
    <section class="store-content">
        <div class="container">
            <div class="store-sidebar">
                <h3>Categories</h3>
                <ul class="category-filters">
                    <li><a href="shop.php" class="<?php echo !isset($_GET['category']) ? 'active' : ''; ?>">All Products</a></li>
                    <li><a href="shop.php?category=1" class="<?php echo (isset($_GET['category']) && $_GET['category'] == 1) ? 'active' : ''; ?>">Indian Sari</a></li>
                    <li><a href="shop.php?category=2" class="<?php echo (isset($_GET['category']) && $_GET['category'] == 2) ? 'active' : ''; ?>">Salwar Kameez</a></li>
                    <li><a href="shop.php?category=3" class="<?php echo (isset($_GET['category']) && $_GET['category'] == 3) ? 'active' : ''; ?>">Sharara & Gharara</a></li>
                    <li><a href="shop.php?category=4" class="<?php echo (isset($_GET['category']) && $_GET['category'] == 4) ? 'active' : ''; ?>">Lehenga</a></li>
                </ul>
            </div>

            <!-- Products Grid -->
            <div class="products-grid" id="productsContainer">
                <!-- Products will be dynamically loaded here -->
            </div>
        </div>
    </section>

    <!-- Product Details Modal -->
    <div id="productModal" class="modal">
        <div class="modal-content">
            <button class="close-modal" onclick="closeModal()">
                <i class="fas fa-times"></i>
            </button>
            <div class="product-details" id="modalContent">
                <!-- Product details will be loaded here -->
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
                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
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
        // Category names mapping
        const categoryNames = {
            '1': 'Indian Sari',
            '2': 'Salwar Kameez', 
            '3': 'Sharara & Gharara',
            '4': 'Lehenga'
        };

        // Care Instructions (Fixed for all products)
        const careInstructions = [
            "DRY CLEAN RECOMMENDED.",
            "DO NOT USE ANY TYPE OF BLEACH OR STAIN REMOVING CHEMICALS",
            "BEFORE STITCHING FABRIC SHOULD BE SOAKED IN WATER.",
            "WASH AND SOAK COLORED AND WHITE FABRICS SEPARATELY.",
            "DO NOT OVER EXPOSE DAMP FABRIC TO STRONG SUNLIGHT.",
            "IRON AT MODERATE TEMPERATURE"
        ];

        // Load products from localStorage
        function loadProducts() {
            const productsContainer = document.getElementById('productsContainer');
            const urlParams = new URLSearchParams(window.location.search);
            const categoryFilter = urlParams.get('category');
            
            // Get products from localStorage
            const storedProducts = localStorage.getItem('mashallah_products');
            let products = storedProducts ? JSON.parse(storedProducts) : [];
            
            // Filter by category if specified
            if (categoryFilter) {
                products = products.filter(product => product.category == categoryFilter);
            }
            
            if (products.length === 0) {
                productsContainer.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-box-open"></i>
                        <h3>No Products Available</h3>
                        <p>${categoryFilter ? `No products found in ${categoryNames[categoryFilter]} category.` : 'Our collection is being curated. Please check back soon!'}</p>
                        ${categoryFilter ? `<a href="shop.php" class="btn btn-primary">View All Products</a>` : ''}
                    </div>
                `;
                return;
            }
            
            // Display products
            productsContainer.innerHTML = products.map(product => `
                <div class="product-card">
                    <div class="product-image-container">
                        ${product.image ? 
                            `<img src="${product.image}" alt="${product.name}" class="product-image" onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">` : 
                            ''
                        }
                        <div class="product-image-placeholder" style="${product.image ? 'display: none;' : ''}">
                            <i class="fas fa-tshirt"></i>
                        </div>
                        ${product.badge ? `<span class="product-badge">${product.badge}</span>` : ''}
                    </div>
                    <div class="product-info">
                        <h3>${product.name}</h3>
                        <p class="product-description">${product.description}</p>
                        <div class="product-price">Rs. ${parseInt(product.price).toLocaleString()}</div>
                        <div class="product-actions">
                            <button class="btn btn-primary btn-sm" onclick="addToCart('${product.id}')">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                            <button class="btn btn-outline btn-sm" onclick="viewProduct('${product.id}')">
                                <i class="fas fa-eye"></i> Details
                            </button>
                        </div>
                    </div>
                </div>
            `).join('');
            
            // Add animations
            gsap.from('.product-card', {
                duration: 0.8,
                y: 30,
                opacity: 0,
                stagger: 0.1,
                ease: "power2.out"
            });
        }

        // View product details in modal
        function viewProduct(productId) {
            const storedProducts = localStorage.getItem('mashallah_products');
            const products = storedProducts ? JSON.parse(storedProducts) : [];
            const product = products.find(p => p.id == productId);
            
            if (product) {
                // Calculate discount (for demo - you can add discount field in admin)
                const originalPrice = Math.round(parseInt(product.price) * 1.17); // 17% more for demo
                const discount = 17; // Static discount for demo
                
                const modalContent = document.getElementById('modalContent');
                modalContent.innerHTML = `
                    <div class="product-gallery">
                        ${product.image ? 
                            `<img src="${product.image}" alt="${product.name}" class="modal-product-image">` : 
                            `<i class="fas fa-tshirt product-image-placeholder" style="font-size: 8rem;"></i>`
                        }
                    </div>
                    <div class="product-info-details">
                        <h1 class="product-title">${product.name}</h1>
                        
                        <div class="product-rating">
                            <div class="stars">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <span class="review-count">(42 reviews)</span>
                        </div>
                        
                        <div class="price-section">
                            <span class="current-price">Rs. ${parseInt(product.price).toLocaleString()}</span>
                            <span class="original-price">Rs. ${originalPrice.toLocaleString()}</span>
                            <span class="discount-badge">${discount}% Off</span>
                        </div>
                        
                        <div class="product-description-full">
                            <p>${product.description}</p>
                          
                        </div>
                        
                        <div class="features-list">
                            <h4>Product Features</h4>
                            <ul>
                                <li>Premium quality materials</li>
                                <li>Heavyweight build for luxury feel</li>
                                <li>Attention to detail in craftsmanship</li>
                                <li>Secure master lock mechanism</li>
                                <li>High-grade chain for durability</li>
                                <li>Complimentary premium packaging</li>
                                <li>Available in multiple sizes</li>
                            </ul>
                        </div>
                        
                        <div class="care-instructions">
                            <h4><i class="fas fa-info-circle"></i> CARE INSTRUCTIONS</h4>
                            <ul>
                                ${careInstructions.map(instruction => `
                                    <li>${instruction}</li>
                                `).join('')}
                            </ul>
                        </div>
                        
                        <div class="action-buttons">
                            <button class="btn btn-primary btn-large" onclick="addToCart('${product.id}'); closeModal();">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                            <button class="btn btn-success btn-large" onclick="buyNow('${product.id}')">
                                <i class="fas fa-bolt"></i> Buy Now
                            </button>
                        </div>
                    </div>
                `;
                
                // Show modal
                document.getElementById('productModal').style.display = 'block';
                document.body.style.overflow = 'hidden';
            }
        }

        // Close modal
        function closeModal() {
            document.getElementById('productModal').style.display = 'none';
            document.body.style.overflow = 'auto';
        }

        // Close modal when clicking outside
        window.onclick = function(event) {
            const modal = document.getElementById('productModal');
            if (event.target === modal) {
                closeModal();
            }
        }

        // Add to cart function
        function addToCart(productId) {
            const storedProducts = localStorage.getItem('mashallah_products');
            const products = storedProducts ? JSON.parse(storedProducts) : [];
            const product = products.find(p => p.id == productId);
            
            if (product) {
                // Get existing cart or initialize
                let cart = JSON.parse(localStorage.getItem('mashallah_cart')) || [];
                
                // Check if product already in cart
                const existingItem = cart.find(item => item.id == productId);
                if (existingItem) {
                    existingItem.quantity += 1;
                } else {
                    cart.push({
                        ...product,
                        quantity: 1
                    });
                }
                
                // Save cart back to localStorage
                localStorage.setItem('mashallah_cart', JSON.stringify(cart));
                
                // Show success message
                showNotification('Product added to cart successfully!', 'success');
            }
        }

        // Buy now function
        function buyNow(productId) {
            addToCart(productId);
            // Redirect to checkout page (you can implement this)
            showNotification('Redirecting to checkout...', 'success');
            setTimeout(() => {
                // window.location.href = 'checkout.php';
                alert('Checkout page would open here in real implementation');
            }, 1000);
        }

        // Show notification
        function showNotification(message, type = 'info') {
            // Create notification element
            const notification = document.createElement('div');
            notification.style.cssText = `
                position: fixed;
                top: 100px;
                right: 20px;
                background: ${type === 'success' ? '#4CAF50' : '#2196F3'};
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
            loadProducts();
            
            // Animate store header
            gsap.from('.store-header h1', {
                duration: 1,
                y: 50,
                opacity: 0,
                ease: "power2.out"
            });
            
            gsap.from('.store-header p', {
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