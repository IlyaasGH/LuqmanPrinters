<?php
// Include configuration file
require_once 'includes/config.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Luqman Printers - Professional Printing Services</title>

    <!-- Favicon -->
    <link rel="icon" href="assets/images/favicon/LP_logo1.jpg" type="image/jpeg">
    <link rel="shortcut icon" href="assets/images/favicon/LP_logo1.jpg" type="image/jpeg">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&family=Montserrat:wght@400;500;700&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Poppins', sans-serif;
        }

        body {
            line-height: 1.6;
            color: #333;
            scroll-behavior: smooth;
            background-color: #f9f9f9;
        }

        .container {
            width: 90%;
            max-width: 1200px;
            margin: 0 auto;
        }

        header {
            background: linear-gradient(135deg, #3a1c71, #d76d77, #ffaf7b);
            color: white;
            padding: 1.2rem 0;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            position: fixed;
            width: 100%;
            z-index: 1000;
            transition: all 0.4s ease;
        }

        header.scrolled {
            padding: 0.8rem 0;
            background: rgba(58, 28, 113, 0.95);
            backdrop-filter: blur(10px);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            text-transform: uppercase;
            letter-spacing: 1px;
            background: linear-gradient(to right, #fff, #ddd);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }

        .logo i {
            margin-right: 10px;
            font-size: 1.8rem;
            color: #fff;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        nav ul {
            display: flex;
            list-style: none;
        }

        nav ul li {
            margin-left: 2.5rem;
            position: relative;
        }

        nav ul li::after {
            content: '';
            position: absolute;
            width: 0;
            height: 2px;
            background-color: white;
            bottom: -5px;
            left: 0;
            transition: width 0.3s ease;
        }

        nav ul li:hover::after {
            width: 100%;
        }

        nav a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 1 rem;
            transition: all 0.3s ease;
        }

        nav a:hover {
            color: #ffaf7b;
        }

        .hero {
            background-image: linear-gradient(rgba(0, 0, 0, 0.7), rgba(58, 28, 113, 0.8)), url('https://source.unsplash.com/random/1600x900/?printing,technology');
            height: 100vh;
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: white;
            display: flex;
            align-items: center;
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            width: 100%;
            height: 100%;
            background: radial-gradient(circle, transparent 20%, #000 150%);
            top: 0;
            left: 0;
        }

        .hero-content {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem;
            position: relative;
            z-index: 1;
            animation: fadeInUp 1.5s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(40px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero h1 {
            font-size: 4.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-family: 'Montserrat', sans-serif;
            text-transform: uppercase;
            letter-spacing: 2px;
            background: linear-gradient(to right, #fff, #ffaf7b);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            line-height: 1.2;
        }

        .hero p {
            font-size: 1.5rem;
            margin-bottom: 2rem;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0.9;
        }

        .btn {
            display: inline-block;
            background: linear-gradient(135deg, #d76d77, #ffaf7b);
            color: white;
            padding: 1rem 2rem;
            text-decoration: none;
            border-radius: 50px;
            margin: 0.5rem;
            transition: all 0.3s ease;
            font-size: 1.1rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 1px;
            box-shadow: 0 4px 15px rgba(215, 109, 119, 0.4);
            border: none;
            cursor: pointer;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(215, 109, 119, 0.6);
        }

        .btn::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #ffaf7b, #d76d77);
            transition: all 0.4s ease;
            z-index: -1;
        }

        .btn:hover::before {
            left: 0;
        }

        .btn-outline {
            background: transparent;
            border: 2px solid #ffaf7b;
            color: #fff;
        }

        section {
            padding: 7rem 0;
            position: relative;
        }

        section:not(.hero) {
            margin-top: 3rem;
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
            position: relative;
        }

        .section-title h2 {
            font-family: 'Montserrat', sans-serif;
            font-size: 2.5rem;
            font-weight: 700;
            color: #3a1c71;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 1rem;
            display: inline-block;
        }

        .section-title h2::after {
            content: '';
            display: block;
            width: 80px;
            height: 4px;
            background: linear-gradient(135deg, #d76d77, #ffaf7b);
            margin: 0.7rem auto 0;
            border-radius: 2px;
        }

        .section-title p {
            color: #666;
            font-size: 1.2rem;
            max-width: 600px;
            margin: 0 auto;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 2.5rem;
        }

        .service-card {
            background: white;
            border-radius: 10px;
            padding: 2.5rem 1.8rem;
            text-align: center;
            transition: all 0.4s ease;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 1;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 0;
            background: linear-gradient(135deg, #3a1c71, #d76d77);
            opacity: 0.05;
            transition: all 0.4s ease;
            z-index: -1;
        }

        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.1);
        }

        .service-card:hover::before {
            height: 100%;
        }

        .service-icon {
            font-size: 2.5rem;
            color: #3a1c71;
            margin-bottom: 1.5rem;
            transition: all 0.4s ease;
        }

        .service-card:hover .service-icon {
            color: #d76d77;
            transform: scale(1.1);
        }

        .service-card h3 {
            font-size: 1.5rem;
            font-weight: 600;
            margin-bottom: 1rem;
            font-family: 'Montserrat', sans-serif;
            color: #3a1c71;
        }

        .service-card p {
            color: #666;
            margin-bottom: 1.5rem;
        }

        .about-content {
            display: grid;
            grid-template-columns: 3fr 2fr;
            gap: 3rem;
            align-items: center;
        }

        .about-text h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem;
            color: #3a1c71;
            margin-bottom: 1rem;
        }

        .about-text p {
            margin-bottom: 1.5rem;
            color: #555;
        }

        .about-text ul {
            padding-left: 1.5rem;
            margin-bottom: 1.5rem;
            color: #555;
        }

        .about-text ul li {
            margin-bottom: 0.5rem;
        }

        .testimonial-section {
            background: linear-gradient(135deg, rgba(58, 28, 113, 0.05), rgba(215, 109, 119, 0.05));
            overflow: hidden;
            position: relative;
        }

        .testimonial-slider-container {
            position: relative;
            max-width: 1000px;
            margin: 0 auto;
            overflow: hidden;
        }

        .testimonial-slider {
            display: flex;
            transition: transform 0.5s ease;
        }

        .testimonial {
            min-width: 33.33%;
            padding: 0 1.5rem;
        }

        .testimonial-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
            position: relative;
        }

        .testimonial-card::before {
            content: '"';
            font-family: Georgia, serif;
            font-size: 5rem;
            color: rgba(215, 109, 119, 0.1);
            position: absolute;
            top: -10px;
            left: 10px;
            line-height: 1;
        }

        .testimonial-text {
            font-style: italic;
            margin-bottom: 1.5rem;
            color: #555;
        }

        .testimonial-author {
            display: flex;
            align-items: center;
        }

        .testimonial-author img {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            object-fit: cover;
            margin-right: 1rem;
        }

        .author-info h4 {
            font-family: 'Montserrat', sans-serif;
            color: #3a1c71;
            margin-bottom: 0.2rem;
        }

        .author-info p {
            color: #888;
            font-size: 0.9rem;
        }

        .slider-controls {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }

        .slider-btn {
            background: white;
            border: none;
            color: #3a1c71;
            font-size: 1.5rem;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            margin: 0 0.5rem;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }

        .slider-btn:hover {
            background: #d76d77;
            color: white;
            transform: translateY(-3px);
        }

        .testimonial-dots {
            display: flex;
            justify-content: center;
            margin-top: 1.5rem;
        }

        .testimonial-dot {
            width: 10px;
            height: 10px;
            border-radius: 50%;
            background: #ccc;
            margin: 0 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .testimonial-dot.active {
            background: #d76d77;
            transform: scale(1.3);
        }

        .creative-designs {
            text-align: center;
        }

        .designs-showcase {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
            margin-top: 3rem;
        }

        .design-item {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            height: 250px;
        }

        .design-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: all 0.5s ease;
        }

        .design-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(rgba(58, 28, 113, 0.8), rgba(215, 109, 119, 0.8));
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            padding: 1.5rem;
            color: white;
            opacity: 0;
            transition: all 0.5s ease;
        }

        .design-item:hover .design-overlay {
            opacity: 1;
        }

        .design-item:hover img {
            transform: scale(1.1);
        }

        .design-overlay h3 {
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
            transform: translateY(-20px);
            transition: all 0.5s ease;
        }

        .design-overlay p {
            font-size: 0.9rem;
            transform: translateY(20px);
            transition: all 0.5s ease;
            opacity: 0.8;
        }

        .design-item:hover .design-overlay h3,
        .design-item:hover .design-overlay p {
            transform: translateY(0);
        }

        .contact-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
        }

        .contact-form {
            background: white;
            padding: 2.5rem;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.05);
        }

        .contact-form h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem;
            color: #3a1c71;
            margin-bottom: 1.5rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #555;
        }

        .form-group input,
        .form-group textarea {
            width: 100%;
            padding: 0.8rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .form-group input:focus,
        .form-group textarea:focus {
            outline: none;
            border-color: #d76d77;
            box-shadow: 0 0 0 2px rgba(215, 109, 119, 0.2);
        }

        .contact-info {
            background: linear-gradient(135deg, #3a1c71, #d76d77);
            color: white;
            padding: 2.5rem;
            border-radius: 10px;
        }

        .contact-info h3 {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .info-item {
            display: flex;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .info-item i {
            font-size: 1.2rem;
            margin-right: 1rem;
            width: 30px;
            height: 30px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }

        .social-links {
            display: flex;
            margin-top: 2rem;
        }

        .social-links a {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 1rem;
            color: white;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-links a:hover {
            background: white;
            color: #3a1c71;
            transform: translateY(-3px);
        }

        footer {
            background: #222;
            color: #fff;
            padding: 5rem 0 2rem;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .footer-heading {
            font-family: 'Montserrat', sans-serif;
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            position: relative;
            padding-bottom: 10px;
        }

        .footer-heading::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 2px;
            background: linear-gradient(135deg, #d76d77, #ffaf7b);
        }

        .footer-links {
            list-style: none;
        }

        .footer-links li {
            margin-bottom: 1rem;
        }

        .footer-links a {
            color: #ccc;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .footer-links a:hover {
            color: #ffaf7b;
            padding-left: 5px;
        }

        .footer-bottom {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid #444;
            font-size: 0.9rem;
            color: #999;
        }

        .social-links-footer {
            display: flex;
            margin-top: 1.5rem;
        }

        .social-links-footer a {
            width: 36px;
            height: 36px;
            background: #333;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            margin-right: 0.8rem;
            color: #fff;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-links-footer a:hover {
            background: #d76d77;
            transform: translateY(-3px);
        }

        @media (max-width: 1200px) {
            .testimonial {
                min-width: 50%;
            }
        }

        @media (max-width: 768px) {
            .hero h1 {
                font-size: 2.5rem;
            }

            .about-content {
                grid-template-columns: 1fr;
            }

            .contact-wrapper {
                grid-template-columns: 1fr;
            }

            .testimonial {
                min-width: 100%;
            }

            nav ul {
                display: none;
            }
        }
    </style>
</head>

<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo"><img src="logo.png" alt="LP Logo" style="margin-right: 10px;">Luqman Printers</div>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="portfolio.html">Portfolio</a></li>
                    <li><a href="#creative-designs">Creative Designs</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero" id="home">
        <div class="hero-content">
            <h1>Quality Printing Solutions</h1>
            <p>We deliver exceptional printing services with precision, quality, and creativity. From business cards to large format prints, we bring your ideas to life.</p>
            <div>
                <a href="#services" class="btn">Our Services</a>
                <a href="quotation.php" class="btn btn-outline">Get a Quote</a>
            </div>
        </div>
    </section>

    <section id="services">
        <div class="container">
            <div class="section-title">
                <h2>Our Services</h2>
                <p>We provide a wide range of printing solutions tailored to meet your specific needs and requirements.</p>
            </div>

            <div class="services-grid">
                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-print"></i>
                    </div>
                    <h3>Offset Printing</h3>
                    <p>High-quality offset printing for brochures, magazines, catalogs, and other marketing materials with superior color reproduction.</p>
                    <a href="portfolio.php" class="btn">Learn More</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-laptop"></i>
                    </div>
                    <h3>Digital Printing</h3>
                    <p>Fast turnaround digital printing services for business cards, flyers, posters, and promotional materials with vibrant colors.</p>
                    <a href="portfolio.php" class="btn">Learn More</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-crop"></i>
                    </div>
                    <h3>Large Format</h3>
                    <p>Eye-catching banners, signage, exhibition displays, and billboards printed with precision for maximum impact.</p>
                    <a href="portfolio.php" class="btn">Learn More</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <h3>Packaging Solutions</h3>
                    <p>Custom packaging design and printing services that make your products stand out on shelves with premium quality.</p>
                    <a href="portfolio.php" class="btn">Learn More</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-recycle"></i>
                    </div>
                    <h3>Eco-Friendly Printing</h3>
                    <p>Sustainable printing options using recycled papers, vegetable-based inks, and environmentally friendly processes.</p>
                    <a href="portfolio.php" class="btn">Learn More</a>
                </div>

                <div class="service-card">
                    <div class="service-icon">
                        <i class="fas fa-pen-fancy"></i>
                    </div>
                    <h3>Graphic Design</h3>
                    <p>Professional graphic design services to create stunning visuals that communicate your brand message effectively.</p>
                    <a href="portfolio.php" class="btn">Learn More</a>
                </div>
            </div>
        </div>
    </section>

    <section id="about">
        <div class="container">
            <div class="about-content">
                <div class="about-text">
                    <div class="section-title" style="text-align: left; margin-bottom: 2rem;">
                        <h2>About Us</h2>
                    </div>
                    <h3>Professional Printing Services Since 1995</h3>
                    <p>Luqman Printers has been providing top-quality printing services for over 25 years. We combine the latest technology with traditional craftsmanship to deliver exceptional results for our clients.</p>
                    <p>Our team of experienced professionals is dedicated to bringing your creative vision to life with precision, attention to detail, and superior customer service.</p>
                    <ul>
                        <li>State-of-the-art printing equipment</li>
                        <li>Highly skilled and experienced team</li>
                        <li>Fast turnaround times without compromising quality</li>
                        <li>Competitive pricing with no hidden fees</li>
                        <li>Eco-friendly printing options</li>
                    </ul>
                    <a href="#contact" class="btn">Get In Touch</a>
                </div>
                <div class="about-image">
                    <img src="https://source.unsplash.com/random/600x400/?printing,press" alt="Printing Press" style="width: 100%; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
                </div>
            </div>
        </div>
    </section>

    <section id="testimonials" class="testimonial-section">
        <div class="container">
            <div class="section-title">
                <h2>Client Testimonials</h2>
                <p>Don't just take our word for it. Here's what our clients have to say about our services.</p>
            </div>

            <div class="testimonial-slider-container">
                <div class="testimonial-slider">
                    <div class="testimonial">
                        <div class="testimonial-card">
                            <p class="testimonial-text">"Luqman Printers delivered exceptional quality for our company brochures. Their attention to detail and customer service is outstanding. We'll definitely be using their services again."</p>
                            <div class="testimonial-author">
                                <img src="https://randomuser.me/api/portraits/women/32.jpg" alt="Client">
                                <div class="author-info">
                                    <h4>Sarah Johnson</h4>
                                    <p>Marketing Director, Tech Innovations</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial">
                        <div class="testimonial-card">
                            <p class="testimonial-text">"The team at Luqman Printers went above and beyond to meet our tight deadline. The quality of the prints exceeded our expectations. Highly recommended!"</p>
                            <div class="testimonial-author">
                                <img src="https://randomuser.me/api/portraits/men/45.jpg" alt="Client">
                                <div class="author-info">
                                    <h4>Michael Chen</h4>
                                    <p>Event Coordinator, Global Events</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="testimonial">
                        <div class="testimonial-card">
                            <p class="testimonial-text">"We've been working with Luqman Printers for our packaging needs for over 5 years. Their consistent quality and reliability make them our go-to printing partner."</p>
                            <div class="testimonial-author">
                                <img src="https://randomuser.me/api/portraits/women/68.jpg" alt="Client">
                                <div class="author-info">
                                    <h4>Amanda Roberts</h4>
                                    <p>Product Manager, Organic Foods</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="testimonial-dots">
                <span class="testimonial-dot active"></span>
                <span class="testimonial-dot"></span>
                <span class="testimonial-dot"></span>
            </div>
        </div>
    </section>

    <section id="creative-designs" class="creative-designs">
        <div class="container">
            <div class="section-title">
                <h2>Creative Designs</h2>
                <p>Explore some of our creative design work that has helped our clients stand out in their industries.</p>
            </div>

            <div class="designs-showcase">
                <div class="design-item">
                    <img src="https://source.unsplash.com/random/600x600/?brochure,design" alt="Brochure Design">
                    <div class="design-overlay">
                        <h3>Brochure Design</h3>
                        <p>Custom tri-fold brochure for a luxury real estate company</p>
                    </div>
                </div>

                <div class="design-item">
                    <img src="https://source.unsplash.com/random/600x600/?packaging,design" alt="Packaging Design">
                    <div class="design-overlay">
                        <h3>Product Packaging</h3>
                        <p>Eco-friendly packaging solution for an organic skincare brand</p>
                    </div>
                </div>

                <div class="design-item">
                    <img src="https://source.unsplash.com/random/600x600/?poster,design" alt="Poster Design">
                    <div class="design-overlay">
                        <h3>Event Poster</h3>
                        <p>Vibrant poster design for a music festival</p>
                    </div>
                </div>

                <div class="design-item">
                    <img src="https://source.unsplash.com/random/600x600/?banner,design" alt="Banner Design">
                    <div class="design-overlay">
                        <h3>Trade Show Banner</h3>
                        <p>Eye-catching display banner for a tech company</p>
                    </div>
                </div>
            </div>

            <div style="margin-top: 2.5rem;">
                <a href="portfolio.php" class="btn">View Our Portfolio</a>
            </div>
        </div>
    </section>

    <section id="contact">
        <div class="container">
            <div class="section-title">
                <h2>Contact Us</h2>
                <p>Have a project in mind? Get in touch with us for a free consultation and quote.</p>
                <div style="margin-top: 20px;">
                    <a href="quotation.php" class="btn">Request Detailed Quotation</a>
                </div>
            </div>

            <div class="contact-wrapper">
                <div class="contact-form">
                    <h3>Send Us a Message</h3>
                    <form>
                        <div class="form-group">
                            <label for="name">Your Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="service">Service Interested In</label>
                            <select id="service" name="service">
                                <option value="offset">Offset Printing</option>
                                <option value="digital">Digital Printing</option>
                                <option value="large-format">Large Format</option>
                                <option value="packaging">Packaging Solutions</option>
                                <option value="eco">Eco-Friendly Printing</option>
                                <option value="design">Graphic Design</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="message">Your Message</label>
                            <textarea id="message" name="message" rows="5" required></textarea>
                        </div>
                        <button type="submit" class="btn">Send Message</button>
                    </form>
                </div>

                <div class="contact-info">
                    <h3>Contact Information</h3>
                    <div class="info-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <p>123 Print Avenue, Design District<br>Lahore, Pakistan 54000</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-phone-alt"></i>
                        <p>+92 300 1234567<br>+92 42 35678901</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-envelope"></i>
                        <p>info@luqmanprinters.com<br>sales@luqmanprinters.com</p>
                    </div>
                    <div class="info-item">
                        <i class="fas fa-clock"></i>
                        <p>Monday - Friday: 9am - 6pm<br>Saturday: 10am - 4pm</p>
                    </div>

                    <div class="social-links">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div class="footer-about">
                    <h3 class="footer-heading">About Us</h3>
                    <p>Luqman Printers is a professional printing company offering high-quality printing services for businesses and individuals since 1995.</p>
                    <div class="social-links-footer">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="footer-links">
                    <h3 class="footer-heading">Quick Links</h3>
                    <ul>
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="portfolio.php">Portfolio</a></li>
                        <li><a href="#creative-designs">Creative Designs</a></li>
                        <li><a href="#testimonials">Testimonials</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>

                <div class="footer-links">
                    <h3 class="footer-heading">Our Services</h3>
                    <ul>
                        <li><a href="portfolio.php">Offset Printing</a></li>
                        <li><a href="portfolio.php">Digital Printing</a></li>
                        <li><a href="portfolio.php">Large Format</a></li>
                        <li><a href="portfolio.php">Packaging Solutions</a></li>
                        <li><a href="portfolio.php">Eco-Friendly Printing</a></li>
                        <li><a href="portfolio.php">Graphic Design</a></li>
                    </ul>
                </div>

                <div class="footer-contact">
                    <h3 class="footer-heading">Contact Us</h3>
                    <p><i class="fas fa-map-marker-alt"></i> 123 Print Avenue, Design District, Lahore</p>
                    <p><i class="fas fa-phone-alt"></i> +92 300 1234567</p>
                    <p><i class="fas fa-envelope"></i> info@luqmanprinters.com</p>
                    <p><i class="fas fa-clock"></i> Mon-Fri: 9am-6pm, Sat: 10am-4pm</p>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; 2023 Luqman Printers. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script>
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Testimonial slider functionality
        const slider = document.querySelector('.testimonial-slider');
        const dots = document.querySelectorAll('.testimonial-dot');
        let slideIndex = 0;
        const testimonials = document.querySelectorAll('.testimonial');
        const slideWidth = 100 / testimonials.length;

        function moveSlider(index) {
            slider.style.transform = `translateX(-${index * slideWidth}%)`;
            dots.forEach((dot, i) => {
                dot.classList.toggle('active', i === index);
            });
            slideIndex = index;
        }

        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                moveSlider(index);
            });
        });

        // Auto slide
        setInterval(() => {
            slideIndex = (slideIndex + 1) % testimonials.length;
            moveSlider(slideIndex);
        }, 5000);
    </script>
</body>

</html>

<!-- Services Section -->
<section id="services" style="background: linear-gradient(135deg, rgba(58, 28, 113, 0.05), rgba(215, 109, 119, 0.05));">
    <div class="container">
        <div class="section-title">
            <h2>Our Services</h2>
            <p>We provide comprehensive printing solutions to meet all your needs</p>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-print"></i></div>
                <h3>Digital Printing</h3>
                <p>High-quality digital printing with quick turnaround times for small to medium print runs.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-layer-group"></i></div>
                <h3>Offset Printing</h3>
                <p>Traditional offset printing for superior quality in large volume print jobs.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-ruler-combined"></i></div>
                <h3>Large Format</h3>
                <p>Eye-catching banners, posters, and signage for maximum visual impact.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-paint-brush"></i></div>
                <h3>Design Services</h3>
                <p>Professional graphic design to enhance your brand and marketing materials.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-recycle"></i></div>
                <h3>Eco-Friendly Options</h3>
                <p>Sustainable printing solutions with recycled materials and eco-friendly inks.</p>
            </div>
            <div class="service-card">
                <div class="service-icon"><i class="fas fa-truck"></i></div>
                <h3>Delivery Service</h3>
                <p>Reliable and timely delivery of your print materials to your location.</p>
            </div>
        </div>
    </div>
</section>

<!-- Portfolio Section Preview -->
<section id="portfolio-preview">
    <div class="container">
        <div class="section-title">
            <h2>Our Portfolio</h2>
            <p>Explore our gallery of exceptional printing projects delivered to satisfied clients</p>
        </div>
        <div class="services-grid">
            <div class="service-card" style="padding: 0; overflow: hidden;">
                <img src="https://source.unsplash.com/random/600x400/?business,cards" alt="Business Cards" style="width: 100%; height: 220px; object-fit: cover;">
                <div style="padding: 1.5rem;">
                    <h3>Premium Business Cards</h3>
                    <p>Gold foil stamping on premium black cardstock</p>
                </div>
            </div>
            <div class="service-card" style="padding: 0; overflow: hidden;">
                <img src="https://source.unsplash.com/random/600x400/?brochure" alt="Brochure Design" style="width: 100%; height: 220px; object-fit: cover;">
                <div style="padding: 1.5rem;">
                    <h3>Corporate Brochures</h3>
                    <p>Tri-fold design with spot UV coating</p>
                </div>
            </div>
            <div class="service-card" style="padding: 0; overflow: hidden;">
                <img src="https://source.unsplash.com/random/600x400/?banner,advertising" alt="Banner" style="width: 100%; height: 220px; object-fit: cover;">
                <div style="padding: 1.5rem;">
                    <h3>Event Banners</h3>
                    <p>Large format printing for trade show displays</p>
                </div>
            </div>
        </div>
        <div class="text-center" style="margin-top: 2rem;">
            <a href="portfolio.php" class="btn">View Full Portfolio</a>
        </div>
    </div>
</section>

<!-- About Section -->
<section id="about" style="background: linear-gradient(135deg, rgba(58, 28, 113, 0.05), rgba(215, 109, 119, 0.05));">
    <div class="container">
        <div class="section-title">
            <h2>About Us</h2>
            <p>Learn more about our commitment to quality and excellence</p>
        </div>
        <div class="about-content">
            <div class="about-text">
                <h3>Our Story</h3>
                <p>Luqman Printers was established with a vision to provide high-quality printing solutions with exceptional customer service. With years of experience in the industry, we have built a reputation for reliability, attention to detail, and innovative printing solutions.</p>

                <h3>Our Mission</h3>
                <p>Our mission is to help businesses and individuals communicate their message effectively through high-quality print materials. We are committed to using the latest technology and sustainable practices to deliver excellent results while minimizing our environmental impact.</p>

                <h3>Why Choose Us?</h3>
                <ul>
                    <li>Superior print quality and attention to detail</li>
                    <li>Comprehensive range of printing services</li>
                    <li>Competitive pricing and excellent value</li>
                    <li>Fast turnaround times and reliable delivery</li>
                    <li>Personalized customer service and support</li>
                </ul>
            </div>
            <div class="about-image">
                <img src="https://source.unsplash.com/random/600x800/?printing,press" alt="Printing Press" style="width: 100%; height: auto; border-radius: 10px; box-shadow: 0 5px 15px rgba(0,0,0,0.1);">
            </div>
        </div>
    </div>
</section>

<!-- Contact Section -->
<section id="contact">
    <div class="container">
        <div class="section-title">
            <h2>Contact Us</h2>
            <p>Get in touch with us for all your printing needs</p>
        </div>
        <div class="contact-wrapper">
            <div class="contact-form">
                <h3>Send us a Message</h3>
                <form id="contactForm" action="process-contact.php" method="post">
                    <div class="form-group">
                        <label for="name">Name</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>
                    <div class="form-group">
                        <label for="subject">Subject</label>
                        <input type="text" id="subject" name="subject" required>
                    </div>
                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn">Send Message</button>
                </form>
            </div>
            <div class="contact-info">
                <h3>Contact Information</h3>
                <div class="info-item">
                    <i class="fas fa-map-marker-alt"></i>
                    <span><?php echo SITE_ADDRESS; ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-phone"></i>
                    <span><?php echo SITE_PHONE; ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-envelope"></i>
                    <span><?php echo SITE_EMAIL; ?></span>
                </div>
                <div class="info-item">
                    <i class="fas fa-clock"></i>
                    <span>Mon-Fri: 9:00 AM - 6:00 PM</span>
                </div>
                <div class="social-links">
                    <a href="#"><i class="fab fa-facebook"></i></a>
                    <a href="#"><i class="fab fa-twitter"></i></a>
                    <a href="#"><i class="fab fa-instagram"></i></a>
                    <a href="#"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
// Include footer
include 'includes/footer.php';
?>