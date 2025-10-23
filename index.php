<?php
// config.php include karo
include('config.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mashallah Boutique Center | Elegant Women's Fashion</title>
    <link rel="icon" href="https://i.postimg.cc/0yTrQDjy/Navy-White-Elegant-Modern-Fashion-Boutique-Logo.png" type="image/jpeg" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Dancing+Script:wght@700&family=Playfair+Display:wght@700&family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/gsap.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.4/ScrollTrigger.min.js"></script>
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
            overflow-x: hidden;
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
            box-shadow: 0 2px 15px rgba(0,0,0,0.1);
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            transition: var(--transition);
        }

        .navbar.scrolled {
            padding: 0.5rem 0;
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }

        .nav-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 0;
            transition: var(--transition);
        }

        .navbar.scrolled .nav-container {
            padding: 0.5rem 0;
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
            transition: var(--transition);
        }

        .navbar.scrolled .logo img {
            height: 40px;
        }

        .logo-text {
            font-size: 1.8rem;
            color: var(--primary);
            font-weight: bold;
            transition: var(--transition);
        }

        .navbar.scrolled .logo-text {
            font-size: 1.5rem;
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
            padding: 0.5rem 0;
        }

        .nav-links a:hover {
            color: var(--primary);
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: var(--primary);
            transition: var(--transition);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-links a.active {
            color: var(--primary);
        }

        .nav-links a.active::after {
            width: 100%;
        }

        .btn {
            padding: 0.7rem 1.8rem;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-block;
            text-align: center;
            font-size: 1rem;
        }

        .btn-primary {
            background: var(--primary);
            color: var(--white);
            box-shadow: 0 4px 15px rgba(139, 69, 19, 0.3);
        }

        .btn-primary:hover {
            background: var(--secondary);
            transform: translateY(-3px);
            box-shadow: 0 6px 20px rgba(139, 69, 19, 0.4);
        }

        .btn-outline {
            border: 2px solid var(--primary);
            color: var(--primary);
            background: transparent;
        }

        .btn-outline:hover {
            background: var(--primary);
            color: var(--white);
            transform: translateY(-3px);
        }

        /* Hero Section */
        .hero {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 180px 0 120px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,1000 1000,0 1000,1000"/></svg>');
        }

        .hero-content {
            position: relative;
            z-index: 1;
        }

        .hero-content h1 {
            font-size: 4.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.3);
            line-height: 1.2;
        }

        .hero-content p {
            font-size: 1.4rem;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            font-weight: 400;
        }

        .hero-buttons {
            display: flex;
            gap: 1.5rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        /* Features Section */
        .features {
            padding: 100px 0;
            background: var(--white);
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1rem;
            position: relative;
            display: inline-block;
        }

        .section-title h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 4px;
            background: var(--accent);
        }

        .section-title p {
            font-size: 1.2rem;
            color: var(--gray);
            max-width: 700px;
            margin: 0 auto;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
        }

        .feature-card {
            background: var(--light);
            padding: 3rem 2rem;
            border-radius: 20px;
            text-align: center;
            transition: var(--transition);
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--primary);
            transform: scaleX(0);
            transition: var(--transition);
        }

        .feature-card:hover {
            transform: translateY(-10px);
            border-color: var(--primary);
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .feature-card:hover::before {
            transform: scaleX(1);
        }

        .feature-icon {
            width: 90px;
            height: 90px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--white);
            font-size: 2.2rem;
            transition: var(--transition);
        }

        .feature-card:hover .feature-icon {
            background: var(--secondary);
            transform: rotateY(180deg);
        }

        .feature-card h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.6rem;
        }

        .feature-card p {
            color: var(--text);
            line-height: 1.7;
            font-size: 1rem;
        }

        /* Why Choose Us Section */
        .why-choose-us {
            padding: 100px 0;
            background: var(--light);
        }

        .why-choose-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
        }

        .why-choose-text h2 {
            font-size: 3rem;
            color: var(--primary);
            margin-bottom: 1.5rem;
            position: relative;
        }

        .why-choose-text h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 80px;
            height: 4px;
            background: var(--accent);
        }

        .why-choose-text p {
            font-size: 1.1rem;
            color: var(--text);
            margin-bottom: 2rem;
            line-height: 1.8;
        }

        .benefits-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-top: 2rem;
        }

        .benefit-item {
            display: flex;
            align-items: flex-start;
            gap: 1rem;
            padding: 1.5rem;
            background: var(--white);
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.08);
            transition: var(--transition);
            border-left: 4px solid var(--primary);
        }

        .benefit-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
        }

        .benefit-icon {
            width: 55px;
            height: 55px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.3rem;
            flex-shrink: 0;
            transition: var(--transition);
        }

        .benefit-item:hover .benefit-icon {
            background: var(--secondary);
            transform: scale(1.1);
        }

        .benefit-content h4 {
            color: var(--primary);
            margin-bottom: 0.5rem;
            font-size: 1.2rem;
        }

        .benefit-content p {
            font-size: 0.95rem;
            color: var(--text);
            margin: 0;
            line-height: 1.6;
        }

        .why-choose-image {
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            border-radius: 20px;
            height: 500px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 4rem;
            position: relative;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }

        .why-choose-image::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0,0,0,0.1);
        }

        /* Stats Section */
        .stats {
            padding: 100px 0;
            background: linear-gradient(135deg, var(--dark) 0%, var(--primary) 100%);
            color: var(--white);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .stats::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,0 1000,1000 0,1000"/></svg>');
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 2rem;
            position: relative;
            z-index: 1;
        }

        .stat-item {
            padding: 2.5rem 1rem;
            position: relative;
        }

        .stat-item::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--accent);
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 700;
            color: var(--accent);
            margin-bottom: 0.5rem;
            display: block;
        }

        .stat-label {
            font-size: 1.2rem;
            opacity: 0.9;
            font-weight: 600;
        }

        /* Testimonials */
        .testimonials {
            padding: 100px 0;
            background: var(--white);
        }

        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2.5rem;
        }

        .testimonial-card {
            background: var(--light);
            padding: 2.5rem;
            border-radius: 15px;
            border-left: 4px solid var(--primary);
            position: relative;
            transition: var(--transition);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        }

        .testimonial-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
        }

        .testimonial-card::before {
            content: '\201C';
            position: absolute;
            top: 10px;
            right: 20px;
            font-size: 5rem;
            color: rgba(139, 69, 19, 0.1);
            font-family: Georgia, serif;
            line-height: 1;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            color: var(--text);
            line-height: 1.7;
            position: relative;
            z-index: 1;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .author-avatar {
            width: 60px;
            height: 60px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-weight: bold;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .author-info h4 {
            color: var(--primary);
            margin-bottom: 0.25rem;
            font-size: 1.1rem;
        }

        .author-info p {
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Collections Section */
        .collections {
            padding: 100px 0;
            background: var(--light);
        }

        .collections-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2rem;
        }

        .collection-card {
            background: var(--white);
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 10px 25px rgba(0,0,0,0.08);
            transition: var(--transition);
            position: relative;
        }

        .collection-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .collection-image {
            height: 250px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 3rem;
        }

        .collection-content {
            padding: 1.5rem;
        }

        .collection-content h3 {
            color: var(--primary);
            margin-bottom: 0.5rem;
            font-size: 1.4rem;
        }

        .collection-content p {
            color: var(--text);
            margin-bottom: 1rem;
            font-size: 0.95rem;
            line-height: 1.6;
        }

        .collection-link {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .collection-link:hover {
            gap: 0.8rem;
            color: var(--secondary);
        }

        /* CTA Section */
        .cta {
            padding: 100px 0;
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .cta::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,0 1000,1000 0,1000"/></svg>');
        }

        .cta-content {
            position: relative;
            z-index: 1;
        }

        .cta h2 {
            font-size: 3rem;
            margin-bottom: 1rem;
        }

        .cta p {
            font-size: 1.3rem;
            margin-bottom: 2.5rem;
            opacity: 0.95;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Footer */
        footer {
            background: var(--dark);
            color: var(--white);
            padding: 80px 0 20px;
            position: relative;
        }

        footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: var(--accent);
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }

        .footer-column h3 {
            color: var(--accent);
            margin-bottom: 1.5rem;
            font-size: 1.4rem;
            position: relative;
            display: inline-block;
        }

        .footer-column h3::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 0;
            width: 40px;
            height: 3px;
            background: var(--primary);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: var(--light);
            text-decoration: none;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .footer-links a i {
            width: 20px;
            text-align: center;
        }

        .footer-links a:hover {
            color: var(--accent);
            transform: translateX(5px);
        }

        .social-links {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }

        .social-links a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 45px;
            height: 45px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50%;
            text-decoration: none;
            transition: var(--transition);
            font-size: 1.2rem;
        }

        .social-links a:hover {
            background: var(--accent);
            color: var(--dark);
            transform: translateY(-5px);
        }

        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255,255,255,0.1);
            color: var(--gray);
            font-size: 0.9rem;
        }

        /* Back to Top Button */
        .back-to-top {
            position: fixed;
            bottom: 30px;
            right: 30px;
            width: 50px;
            height: 50px;
            background: var(--primary);
            color: var(--white);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 1.2rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.2);
            transition: var(--transition);
            opacity: 0;
            visibility: hidden;
            z-index: 999;
        }

        .back-to-top.active {
            opacity: 1;
            visibility: visible;
        }

        .back-to-top:hover {
            background: var(--secondary);
            transform: translateY(-5px);
        }

        /* Mobile Menu */
        .mobile-menu-btn {
            display: none;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: var(--primary);
            cursor: pointer;
            width: 40px;
            height: 40px;
            border-radius: 5px;
            transition: var(--transition);
        }

        .mobile-menu-btn:hover {
            background: rgba(139, 69, 19, 0.1);
        }

        /* Loading State */
        .loading {
            opacity: 0.7;
            pointer-events: none;
            position: relative;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            margin: -10px 0 0 -10px;
            border: 2px solid transparent;
            border-top: 2px solid var(--white);
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        /* Mobile Navigation */
        @media (max-width: 768px) {
            .nav-links {
                display: none;
                position: absolute;
                top: 100%;
                left: 0;
                width: 100%;
                background: var(--white);
                flex-direction: column;
                padding: 2rem;
                box-shadow: 0 5px 15px rgba(0,0,0,0.1);
                z-index: 1000;
                gap: 1.5rem;
            }

            .nav-links.active {
                display: flex;
            }

            .mobile-menu-btn {
                display: block;
            }

            .hero {
                padding: 150px 0 80px;
            }

            .hero-content h1 {
                font-size: 2.8rem;
            }

            .hero-content p {
                font-size: 1.1rem;
            }

            .section-title h2 {
                font-size: 2.5rem;
            }

            .hero-buttons {
                flex-direction: column;
                align-items: center;
            }

            .hero-buttons .btn {
                width: 220px;
            }

            .why-choose-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .why-choose-text h2 {
                font-size: 2.5rem;
            }

            .benefits-grid {
                grid-template-columns: 1fr;
            }

            .why-choose-image {
                height: 300px;
                order: -1;
            }

            .features-grid, .testimonials-grid, .collections-grid {
                grid-template-columns: 1fr;
            }

            .footer-content {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .cta h2 {
                font-size: 2.5rem;
            }

            .cta p {
                font-size: 1.1rem;
            }
        }

        /* Small Mobile */
        @media (max-width: 480px) {
            .hero-content h1 {
                font-size: 2.2rem;
            }

            .section-title h2 {
                font-size: 2rem;
            }

            .why-choose-text h2 {
                font-size: 2rem;
            }

            .cta h2 {
                font-size: 2rem;
            }

            .feature-card, .testimonial-card {
                padding: 2rem 1.5rem;
            }

            .benefit-item {
                padding: 1.2rem;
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

            <div class="nav-links" id="navLinks">
                <a href="index.php" class="active">Home</a>
                <a href="shop.php">Shop</a>
                <a href="about.php">About</a>
                <a href="contact.php">Contact</a>
                <a href="cart.php">Cart</a>
            </div>

            <button class="mobile-menu-btn" id="mobileMenuBtn">
                <i class="fas fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container hero-content">
            <h1 class="logo-font">Elegance in Every Stitch</h1>
            <p>Discover our exclusive collection of traditional and contemporary women's fashion, crafted with passion and perfection since 2015</p>
            <div class="hero-buttons">
                <a href="shop.php" class="btn btn-primary">Shop Collection</a>
                <a href="about.php" class="btn btn-outline">Our Story</a>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>Why Choose Mashallah Boutique?</h2>
                <p>Experience the perfect blend of tradition and contemporary fashion</p>
            </div>
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h3>Premium Quality</h3>
                    <p>Every piece is crafted with the finest materials and attention to detail, ensuring exceptional quality and durability that lasts for years.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <h3>Authentic Designs</h3>
                    <p>Our collections feature authentic traditional designs blended with modern aesthetics for the contemporary woman who values heritage.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3>Customer First</h3>
                    <p>We prioritize your satisfaction with personalized service and support throughout your shopping journey, ensuring a delightful experience.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Why Choose Us Section -->
    <section class="why-choose-us">
        <div class="container">
            <div class="why-choose-content">
                <div class="why-choose-text">
                    <h2>Why Mashallah Boutique Stands Out</h2>
                    <p>With over 9 years of excellence in traditional fashion, we have built a reputation for quality, authenticity, and unmatched customer service. Our commitment to preserving cultural heritage while embracing modern trends makes us the preferred choice for discerning customers.</p>
                    
                    <div class="benefits-grid">
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-chess-queen"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>Royal Craftsmanship</h4>
                                <p>Each garment showcases intricate embroidery and premium fabrics fit for royalty, with attention to every detail.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-clock"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>Timeless Designs</h4>
                                <p>Our collections blend traditional elegance with contemporary style that never goes out of fashion.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-user-check"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>Perfect Fit Guarantee</h4>
                                <p>Custom tailoring services ensure every outfit fits you perfectly and enhances your natural beauty.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-truck"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>Nationwide Delivery</h4>
                                <p>Fast and reliable delivery across Pakistan with secure packaging and real-time tracking.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>Best Value</h4>
                                <p>Premium quality at affordable prices with regular discounts and special offers for loyal customers.</p>
                            </div>
                        </div>
                        <div class="benefit-item">
                            <div class="benefit-icon">
                                <i class="fas fa-headset"></i>
                            </div>
                            <div class="benefit-content">
                                <h4>24/7 Support</h4>
                                <p>Dedicated customer support team available round the clock for your queries and assistance.</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="why-choose-image">
                    <i class="fas fa-crown"></i>
                </div>
            </div>
        </div>
    </section>

    <!-- Collections Section -->
    <section class="collections">
        <div class="container">
            <div class="section-title">
                <h2>Our Exclusive Collections</h2>
                <p>Discover our carefully curated fashion collections for every occasion</p>
            </div>
            <div class="collections-grid">
                <div class="collection-card">
                    <div class="collection-image">
                        <i class="fas fa-vest"></i>
                    </div>
                    <div class="collection-content">
                        <h3>Traditional Wear</h3>
                        <p>Exquisite collection of traditional outfits including sarees, lehengas, and shararas with intricate embroidery.</p>
                        <a href="shop.php" class="collection-link">Explore <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="collection-card">
                    <div class="collection-image">
                        <i class="fas fa-tshirt"></i>
                    </div>
                    <div class="collection-content">
                        <h3>Contemporary Fashion</h3>
                        <p>Modern interpretations of traditional wear, perfect for today's fashion-forward woman.</p>
                        <a href="shop.php" class="collection-link">Explore <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="collection-card">
                    <div class="collection-image">
                        <i class="fas fa-gem"></i>
                    </div>
                    <div class="collection-content">
                        <h3>Bridal Collection</h3>
                        <p>Luxurious bridal wear with premium fabrics, intricate work, and custom design options.</p>
                        <a href="shop.php" class="collection-link">Explore <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
                <div class="collection-card">
                    <div class="collection-image">
                        <i class="fas fa-ring"></i>
                    </div>
                    <div class="collection-content">
                        <h3>Accessories</h3>
                        <p>Complete your look with our selection of traditional jewelry, bags, and other accessories.</p>
                        <a href="shop.php" class="collection-link">Explore <i class="fas fa-arrow-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-item">
                    <span class="stat-number">9+</span>
                    <div class="stat-label">Years Experience</div>
                </div>
                <div class="stat-item">
                    <span class="stat-number">5000+</span>
                    <div class="stat-label">Happy Customers</div>
                </div>
                <div class="stat-item">
                    <span class="stat-number">100%</span>
                    <div class="stat-label">Quality Guarantee</div>
                </div>
                <div class="stat-item">
                    <span class="stat-number">24/7</span>
                    <div class="stat-label">Customer Support</div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonials -->
    <section class="testimonials">
        <div class="container">
            <div class="section-title">
                <h2>What Our Customers Say</h2>
                <p>Real experiences from our valued customers</p>
            </div>
            <div class="testimonials-grid">
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "The quality of the Banarasi saree I purchased exceeded my expectations. The craftsmanship is exceptional and the fabric feels luxurious. Mashallah Boutique has become my trusted destination for all traditional wear. Their attention to detail is remarkable!"
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">AF</div>
                        <div class="author-info">
                            <h4>Ayesha Farooq</h4>
                            <p>Karachi</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "Mashallah Boutique has become my go-to for all traditional wear. Their collection is always updated with the latest trends while maintaining authenticity. The customer service is outstanding and they helped me choose the perfect outfit for my sister's wedding. Highly recommended!"
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">SR</div>
                        <div class="author-info">
                            <h4>Sana Rehman</h4>
                            <p>Lahore</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-card">
                    <div class="testimonial-text">
                        "The attention to detail in their embroidery work is remarkable. I ordered a custom lehenga and it was delivered before the deadline. The fit was perfect and I received countless compliments at the event. The quality is worth every penny. Will definitely shop again!"
                    </div>
                    <div class="testimonial-author">
                        <div class="author-avatar">FA</div>
                        <div class="author-info">
                            <h4>Fatima Ahmed</h4>
                            <p>Islamabad</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container cta-content">
            <h2>Ready to Elevate Your Style?</h2>
            <p>Join thousands of satisfied customers who trust Mashallah Boutique for their traditional fashion needs. Experience the perfect blend of tradition and contemporary elegance.</p>
            <div class="hero-buttons">
                <a href="shop.php" class="btn btn-primary">Start Shopping</a>
                <a href="contact.php" class="btn btn-outline">Get In Touch</a>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-column">
                    <h3>Mashallah Boutique</h3>
                    <p>Your destination for elegant traditional wear since 2015. We bring you the finest collection of authentic Pakistani and Indian fashion with a modern touch.</p>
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
                        <li><a href="index.php"><i class="fas fa-home"></i> Home</a></li>
                        <li><a href="shop.php"><i class="fas fa-shopping-bag"></i> Shop Collection</a></li>
                        <li><a href="about.php"><i class="fas fa-info-circle"></i> About Us</a></li>
                        <li><a href="contact.php"><i class="fas fa-envelope"></i> Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-shipping-fast"></i> Shipping Information</a></li>
                        <li><a href="#"><i class="fas fa-exchange-alt"></i> Returns & Exchanges</a></li>
                        <li><a href="#"><i class="fas fa-ruler-combined"></i> Size Guide</a></li>
                        <li><a href="#"><i class="fas fa-question-circle"></i> FAQs</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul class="footer-links">
                        <li><a href="#"><i class="fas fa-map-marker-alt"></i> Sector 11/2, near Dubai Center, Orangi Town, Karachi</a></li>
                        <li><a href="tel:+923142007505"><i class="fas fa-phone"></i> +92 314 2007505</a></li>
                        <li><a href="mailto:ayanali7509@gmail.com"><i class="fas fa-envelope"></i> ayanali7509@gmail.com</a></li>
                        <li><a href="#"><i class="fas fa-clock"></i> Mon-Sun: 9:00 AM - 9:00 PM</a></li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 Mashallah Boutique Center By MUHAMMAD ISHAQUE. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Back to Top Button -->
    <a href="#" class="back-to-top" id="backToTop">
        <i class="fas fa-chevron-up"></i>
    </a>

    <script>
        // Mobile menu functionality
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobileMenuBtn');
            const navLinks = document.getElementById('navLinks');
            const backToTop = document.getElementById('backToTop');
            const navbar = document.querySelector('.navbar');

            // Mobile menu toggle
            if (mobileMenuBtn && navLinks) {
                mobileMenuBtn.addEventListener('click', function() {
                    navLinks.classList.toggle('active');
                    const icon = this.querySelector('i');
                    if (navLinks.classList.contains('active')) {
                        icon.classList.remove('fa-bars');
                        icon.classList.add('fa-times');
                    } else {
                        icon.classList.remove('fa-times');
                        icon.classList.add('fa-bars');
                    }
                });

                // Close mobile menu when clicking on a link
                const navLinksList = navLinks.querySelectorAll('a');
                navLinksList.forEach(link => {
                    link.addEventListener('click', () => {
                        navLinks.classList.remove('active');
                        mobileMenuBtn.querySelector('i').classList.remove('fa-times');
                        mobileMenuBtn.querySelector('i').classList.add('fa-bars');
                    });
                });
            }

            // Navbar scroll effect
            window.addEventListener('scroll', function() {
                if (window.scrollY > 100) {
                    navbar.classList.add('scrolled');
                    backToTop.classList.add('active');
                } else {
                    navbar.classList.remove('scrolled');
                    backToTop.classList.remove('active');
                }
            });

            // Back to top functionality
            backToTop.addEventListener('click', function(e) {
                e.preventDefault();
                window.scrollTo({
                    top: 0,
                    behavior: 'smooth'
                });
            });

            // GSAP Animations
            if (typeof gsap !== 'undefined' && typeof ScrollTrigger !== 'undefined') {
                gsap.registerPlugin(ScrollTrigger);

                // Hero animation
                gsap.from('.hero-content', {
                    duration: 1.5,
                    y: 50,
                    opacity: 0,
                    ease: "power3.out"
                });

                // Features animation
                gsap.from('.feature-card', {
                    scrollTrigger: {
                        trigger: '.features',
                        start: "top 80%",
                        end: "bottom 20%",
                        toggleActions: "play none none reverse"
                    },
                    duration: 0.8,
                    y: 30,
                    opacity: 0,
                    stagger: 0.2,
                    ease: "power2.out"
                });

                // Why Choose Us animation
                gsap.from('.why-choose-text', {
                    scrollTrigger: {
                        trigger: '.why-choose-us',
                        start: "top 80%",
                        end: "bottom 20%",
                        toggleActions: "play none none reverse"
                    },
                    duration: 1,
                    x: -50,
                    opacity: 0,
                    ease: "power2.out"
                });

                gsap.from('.benefit-item', {
                    scrollTrigger: {
                        trigger: '.why-choose-us',
                        start: "top 80%",
                        end: "bottom 20%",
                        toggleActions: "play none none reverse"
                    },
                    duration: 0.8,
                    y: 30,
                    opacity: 0,
                    stagger: 0.1,
                    ease: "power2.out"
                });

                gsap.from('.why-choose-image', {
                    scrollTrigger: {
                        trigger: '.why-choose-us',
                        start: "top 80%",
                        end: "bottom 20%",
                        toggleActions: "play none none reverse"
                    },
                    duration: 1,
                    x: 50,
                    opacity: 0,
                    ease: "power2.out"
                });

                // Collections animation
                gsap.from('.collection-card', {
                    scrollTrigger: {
                        trigger: '.collections',
                        start: "top 80%",
                        end: "bottom 20%",
                        toggleActions: "play none none reverse"
                    },
                    duration: 0.8,
                    y: 30,
                    opacity: 0,
                    stagger: 0.2,
                    ease: "power2.out"
                });

                // Stats animation
                gsap.from('.stat-item', {
                    scrollTrigger: {
                        trigger: '.stats',
                        start: "top 80%",
                        end: "bottom 20%",
                        toggleActions: "play none none reverse"
                    },
                    duration: 1,
                    scale: 0.8,
                    opacity: 0,
                    stagger: 0.2,
                    ease: "back.out(1.7)"
                });

                // Testimonials animation
                gsap.from('.testimonial-card', {
                    scrollTrigger: {
                        trigger: '.testimonials',
                        start: "top 80%",
                        end: "bottom 20%",
                        toggleActions: "play none none reverse"
                    },
                    duration: 0.8,
                    x: -30,
                    opacity: 0,
                    stagger: 0.2,
                    ease: "power2.out"
                });
            }

            // Smooth scrolling for anchor links
            document.querySelectorAll('a[href^="#"]').forEach(anchor => {
                anchor.addEventListener('click', function (e) {
                    if (this.getAttribute('href') !== '#') {
                        e.preventDefault();
                        const target = document.querySelector(this.getAttribute('href'));
                        if (target) {
                            target.scrollIntoView({
                                behavior: 'smooth',
                                block: 'start'
                            });
                        }
                    }
                });
            });

            // Add loading state to buttons
            document.querySelectorAll('.btn').forEach(button => {
                button.addEventListener('click', function(e) {
                    if (this.getAttribute('href') === '#' || !this.getAttribute('href')) {
                        e.preventDefault();
                    }
                    
                    // Add loading state
                    this.classList.add('loading');
                    setTimeout(() => {
                        this.classList.remove('loading');
                    }, 1500);
                });
            });
        });

        // Handle page loading
        window.addEventListener('load', function() {
            document.body.classList.add('loaded');
        });
    </script>
</body>
</html>