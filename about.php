<?php
session_start();
include 'config.php';

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us | Mashallah Boutique Center</title>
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

        /* About Header */
        .about-header {
            background: linear-gradient(135deg, var(--primary) 0%, var(--secondary) 100%);
            color: var(--white);
            padding: 120px 0 80px;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .about-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 1000"><polygon fill="rgba(255,255,255,0.05)" points="0,0 1000,1000 0,1000"/></svg>');
        }

        .about-header-content {
            position: relative;
            z-index: 1;
        }

        .about-header h1 {
            font-size: 3.5rem;
            margin-bottom: 1.5rem;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .about-header p {
            font-size: 1.3rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
        }

        /* About Content */
        .about-content {
            padding: 80px 0;
        }

        .story-section {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
            align-items: center;
            margin-bottom: 80px;
        }

        .story-text h2 {
            font-size: 2.8rem;
            color: var(--primary);
            margin-bottom: 2rem;
            position: relative;
        }

        .story-text h2::after {
            content: '';
            position: absolute;
            bottom: -10px;
            left: 0;
            width: 80px;
            height: 4px;
            background: var(--accent);
        }

        .story-text p {
            margin-bottom: 1.5rem;
            font-size: 1.1rem;
            line-height: 1.8;
        }

        .story-image {
            position: relative;
        }

        .image-placeholder {
            height: 400px;
            background: linear-gradient(45deg, var(--primary), var(--secondary));
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--white);
            font-size: 1.2rem;
        }

        .image-placeholder i {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        /* Mission Vision */
        .mission-vision {
            background: var(--white);
            padding: 80px 0;
            border-radius: 30px;
            margin: 80px 0;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .mv-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 4rem;
        }

        .mv-card {
            text-align: center;
            padding: 2rem;
        }

        .mv-icon {
            width: 100px;
            height: 100px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 2rem;
            color: var(--white);
            font-size: 2.5rem;
        }

        .mv-card h3 {
            color: var(--primary);
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }

        .mv-card p {
            line-height: 1.8;
            color: var(--text);
        }

        /* Values Section */
        .values-section {
            margin: 80px 0;
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-size: 2.8rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .section-title p {
            font-size: 1.2rem;
            color: var(--gray);
            max-width: 600px;
            margin: 0 auto;
        }

        .values-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
        }

        .value-card {
            background: var(--white);
            padding: 2.5rem 2rem;
            border-radius: 20px;
            text-align: center;
            transition: var(--transition);
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            border: 2px solid transparent;
        }

        .value-card:hover {
            transform: translateY(-8px);
            border-color: var(--primary);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .value-icon {
            width: 80px;
            height: 80px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--white);
            font-size: 2rem;
        }

        .value-card h3 {
            color: var(--primary);
            margin-bottom: 1rem;
            font-size: 1.5rem;
        }

        .value-card p {
            color: var(--text);
            line-height: 1.7;
        }

        /* Team Section */
        .team-section {
            margin: 80px 0;
        }

        .team-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 2.5rem;
        }

        .team-member {
            background: var(--white);
            padding: 2.5rem 2rem;
            border-radius: 20px;
            text-align: center;
            transition: var(--transition);
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }

        .team-member:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 35px rgba(0,0,0,0.15);
        }

        .member-avatar {
            width: 120px;
            height: 120px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
            color: var(--white);
            font-size: 3rem;
            border: 4px solid var(--accent);
        }

        .team-member h3 {
            color: var(--primary);
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
        }

        .member-role {
            color: var(--secondary);
            font-weight: 600;
            margin-bottom: 1rem;
            font-size: 1.1rem;
        }

        .team-member p {
            color: var(--text);
            line-height: 1.7;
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

            .about-header h1 {
                font-size: 2.5rem;
            }

            .story-section {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .mv-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }

            .story-text h2 {
                font-size: 2.2rem;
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

    <!-- About Header -->
    <section class="about-header">
        <div class="container about-header-content">
            <h1 class="logo-font">Our Story</h1>
            <p>Discover the journey of Mashallah Boutique - where tradition meets contemporary elegance</p>
        </div>
    </section>

    <!-- About Content -->
    <section class="about-content">
        <div class="container">
            <!-- Story Section -->
            <div class="story-section">
                <div class="story-text">
                    <h2>From Humble Beginnings</h2>
                    <p>Founded in 2015 by Muhammad Ishaque, Mashallah Boutique began as a small dream in the heart of Karachi's Orangi Town. What started as a modest shop with a handful of traditional outfits has blossomed into a beloved destination for women seeking quality, affordable fashion that celebrates modesty and elegance.</p>
                    <p>Our journey has been one of passion, dedication, and a deep commitment to serving our community. Every garment tells a story of craftsmanship and care, reflecting our dedication to providing the finest modest fashion to women across Pakistan.</p>
                    <p>Over the years, we have grown from a single store to a recognized name in women's fashion, but our core values remain unchanged. We continue to prioritize quality, affordability, and customer satisfaction above all else.</p>
                </div>
                <div class="story-image">
                    <div class="image-placeholder">
                        <div>
                            <i class="fas fa-store"></i>
                            <p>Our First Store - 2015</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Mission & Vision -->
            <div class="mission-vision">
                <div class="container">
                    <div class="mv-grid">
                        <div class="mv-card">
                            <div class="mv-icon">
                                <i class="fas fa-bullseye"></i>
                            </div>
                            <h3>Our Mission</h3>
                            <p>To provide high-quality, modest fashion that empowers women to express their individuality while staying true to their cultural heritage. We believe every woman deserves to feel beautiful and confident without compromising her values or her budget.</p>
                        </div>
                        <div class="mv-card">
                            <div class="mv-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <h3>Our Vision</h3>
                            <p>To become the leading destination for traditional women's fashion in Pakistan, known for our exceptional quality, authentic designs, and unwavering commitment to customer satisfaction. We envision creating a community where tradition and modernity coexist beautifully.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Values Section -->
            <div class="values-section">
                <div class="section-title">
                    <h2>Our Core Values</h2>
                    <p>The principles that guide everything we do</p>
                </div>
                <div class="values-grid">
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h3>Quality First</h3>
                        <p>We never compromise on quality. Every piece in our collection is carefully crafted using the finest materials and attention to detail, ensuring exceptional quality and durability that our customers can trust.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-heart"></i>
                        </div>
                        <h3>Customer Love</h3>
                        <p>Our customers are at the heart of everything we do. We strive to exceed expectations and build lasting relationships through personalized service and genuine care for each individual's needs.</p>
                    </div>
                    <div class="value-card">
                        <div class="value-icon">
                            <i class="fas fa-gem"></i>
                        </div>
                        <h3>Authenticity</h3>
                        <p>We stay true to our roots while embracing contemporary trends. Our designs reflect authentic cultural heritage while incorporating modern aesthetics that appeal to today's woman.</p>
                    </div>
                </div>
            </div>

            <!-- Team Section -->
            <div class="team-section">
                <div class="section-title">
                    <h2>Meet Our Founder</h2>
                    <p>The visionary behind Mashallah Boutique</p>
                </div>
                <div class="team-grid">
                    <div class="team-member">
                        <div class="member-avatar">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <h3>Muhammad Ishaque</h3>
                        <div class="member-role">Founder & CEO</div>
                        <p>With over 9 years of experience in the fashion industry, Muhammad Ishaque established Mashallah Boutique with a vision to provide quality modest fashion to the women of Karachi. His dedication to quality and customer satisfaction has been the driving force behind our success and growth.</p>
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
                    <p>Your destination for elegant traditional wear since 2015. We bring you the finest collection of authentic Pakistani and Indian fashion.</p>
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
                        <li><a href="store.php">Shop Collection</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="contact.php">Contact</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Customer Service</h3>
                    <ul class="footer-links">
                        <li><a href="#">Shipping Information</a></li>
                        <li><a href="#">Returns & Exchanges</a></li>
                        <li><a href="#">Size Guide</a></li>
                        <li><a href="#">FAQs</a></li>
                    </ul>
                </div>
                <div class="footer-column">
                    <h3>Contact Info</h3>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt"></i> Sector 11/2, near Dubai Center, Orangi Town, Karachi</li>
                        <li><i class="fas fa-phone"></i> +92 314 2007505</li>
                        <li><i class="fas fa-envelope"></i> ayanali7509@gmail.com</li>
                        <li><i class="fas fa-clock"></i> Mon-Sun: 9:00 AM - 9:00 PM</li>
                    </ul>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 Mashallah Boutique Center By MUHAMMAD ISHAQUE. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // GSAP Animations
        gsap.registerPlugin(ScrollTrigger);

        // Header animation
        gsap.from('.about-header-content', {
            duration: 1.5,
            y: 50,
            opacity: 0,
            ease: "power3.out"
        });

        // Story section animation
        gsap.from('.story-text', {
            scrollTrigger: {
                trigger: '.story-section',
                start: "top 80%"
            },
            duration: 1,
            x: -50,
            opacity: 0,
            ease: "power2.out"
        });

        gsap.from('.story-image', {
            scrollTrigger: {
                trigger: '.story-section',
                start: "top 80%"
            },
            duration: 1,
            x: 50,
            opacity: 0,
            ease: "power2.out"
        });

        // Mission Vision animation
        gsap.from('.mv-card', {
            scrollTrigger: {
                trigger: '.mission-vision',
                start: "top 80%"
            },
            duration: 0.8,
            y: 30,
            opacity: 0,
            stagger: 0.3,
            ease: "power2.out"
        });

        // Values animation
        gsap.from('.value-card', {
            scrollTrigger: {
                trigger: '.values-section',
                start: "top 80%"
            },
            duration: 0.8,
            y: 30,
            opacity: 0,
            stagger: 0.2,
            ease: "power2.out"
        });

        // Team animation
        gsap.from('.team-member', {
            scrollTrigger: {
                trigger: '.team-section',
                start: "top 80%"
            },
            duration: 1,
            scale: 0.9,
            opacity: 0,
            ease: "back.out(1.7)"
        });
    </script>
</body>
</html>