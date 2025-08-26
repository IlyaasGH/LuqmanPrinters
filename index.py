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
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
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
            background-image: linear-gradient(rgba(0,0,0,0.7), rgba(58, 28, 113, 0.8)), url('https://source.unsplash.com/random/1600x900/?printing,technology');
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
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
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
            box-shadow: 0 15px 30px rgba(58, 28, 113, 0.1);
        }
        
        .service-card:hover::before {
            height: 100%;
        }
        
        .service-card i {
            font-size: 3rem;
            color: #d76d77;
            margin-bottom: 1.5rem;
            transition: all 0.4s ease;
        }
        
        .service-card:hover i {
            color: #3a1c71;
            transform: scale(1.1);
        }
        
        .service-card h3 {
            font-size: 1.5rem;
            margin-bottom: 1rem;
            color: #333;
            transition: all 0.4s ease;
        }
        
        .service-card:hover h3 {
            color: #3a1c71;
        }
        
        .service-card p {
            color: #666;
            font-size: 1rem;
            line-height: 1.6;
        }
        
        .contact-section {
            background: linear-gradient(135deg, rgba(58, 28, 113, 0.1), rgba(215, 109, 119, 0.1));
            position: relative;
            overflow: hidden;
        }
        
        .contact-section::before {
            content: '';
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(58, 28, 113, 0.1), rgba(215, 109, 119, 0.1));
            top: -150px;
            left: -150px;
            z-index: 0;
        }
        
        .contact-section::after {
            content: '';
            position: absolute;
            width: 200px;
            height: 200px;
            border-radius: 50%;
            background: linear-gradient(135deg, rgba(255, 175, 123, 0.1), rgba(215, 109, 119, 0.1));
            bottom: -100px;
            right: -100px;
            z-index: 0;
        }
        
        .contact-container {
            position: relative;
            z-index: 1;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 3rem;
        }
        
        .contact-form {
            background: white;
            padding: 2.5rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #333;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 1rem;
            transition: all 0.3s ease;
        }
        
        .form-control:focus {
            border-color: #d76d77;
            box-shadow: 0 0 0 2px rgba(215, 109, 119, 0.1);
            outline: none;
        }
        
        .contact-info {
            display: grid;
            grid-template-columns: 1fr;
            gap: 2rem;
        }
        
        .contact-card {
            background: white;
            padding: 2rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            transition: all 0.3s ease;
        }
        
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.15);
        }
        
        .contact-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, #3a1c71, #d76d77);
            color: white;
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 1.5rem;
            font-size: 1.5rem;
        }
        
        .contact-text h3 {
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 1.3rem;
        }
        
        .contact-text p {
            color: #666;
            margin: 0;
        }
        
        /* Testimonial Section */
        .testimonial-section {
            background-color: #f9f9f9;
            position: relative;
            overflow: hidden;
        }
        
        .testimonial-container {
            position: relative;
            max-width: 1000px;
            margin: 0 auto;
            overflow: hidden;
        }
        
        .testimonial-slider {
            display: flex;
            width: 300%;
            transition: transform 0.5s ease;
        }
        
        .testimonial {
            width: 100%;
            padding: 0 2rem;
            text-align: center;
        }
        
        .testimonial-content {
            background: white;
            padding: 3rem 2rem;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            position: relative;
        }
        
        .testimonial-content::before {
            content: '"';
            position: absolute;
            top: 1.5rem;
            left: 2rem;
            font-size: 5rem;
            font-family: 'Georgia', serif;
            color: rgba(215, 109, 119, 0.1);
            line-height: 1;
        }
        
        .client-img {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            object-fit: cover;
            margin: 0 auto 1rem;
            border: 5px solid white;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        }
        
        .client-name {
            font-weight: 700;
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            color: #3a1c71;
        }
        
        .client-position {
            color: #d76d77;
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
        }
        
        .testimonial-quote {
            font-size: 1.1rem;
            color: #555;
            line-height: 1.8;
            font-style: italic;
        }
        
        .testimonial-controls {
            display: flex;
            justify-content: center;
            margin-top: 2rem;
        }
        
        .testimonial-control {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            border: none;
            cursor: pointer;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 0.5rem;
            color: #3a1c71;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .testimonial-control:hover {
            background: #3a1c71;
            color: white;
        }
        
        .testimonial-dots {
            display: flex;
            justify-content: center;
            margin-top: 1.5rem;
        }
        
        .testimonial-dot {
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: #ddd;
            margin: 0 0.3rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .testimonial-dot.active {
            background: #d76d77;
            transform: scale(1.3);
        }
        
        /* Footer */
        footer {
            background: linear-gradient(135deg, #3a1c71, #d76d77);
            color: white;
            padding: 4rem 0 2rem;
            position: relative;
            overflow: hidden;
        }
        
        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }
        
        .footer-logo {
            font-size: 2rem;
            font-weight: 700;
            font-family: 'Montserrat', sans-serif;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            white-space: nowrap;
        }
        
        .footer-logo i {
            margin-right: 10px;
            color: #ffaf7b;
        }
        
        .footer-text {
            margin-bottom: 1.5rem;
            line-height: 1.7;
            opacity: 0.8;
        }
        
        .footer-social {
            display: flex;
            margin-top: 1.5rem;
        }
        
        .social-link {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.1);
            color: white;
            display: flex;
            justify-content: center;
            align-items: center;
            margin-right: 1rem;
            transition: all 0.3s ease;
        }
        
        .social-link:hover {
            background: white;
            color: #d76d77;
            transform: translateY(-5px);
        }
        
        .footer-heading {
            font-size: 1.3rem;
            margin-bottom: 1.5rem;
            font-weight: 600;
            position: relative;
            padding-bottom: 0.8rem;
        }
        
        .footer-heading::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: 0;
            width: 50px;
            height: 2px;
            background: #ffaf7b;
        }
        
        .footer-links {
            list-style: none;
        }
        
        .footer-links li {
            margin-bottom: 1rem;
        }
        
        .footer-links a {
            color: white;
            opacity: 0.8;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-block;
        }
        
        .footer-links a:hover {
            opacity: 1;
            color: #ffaf7b;
            transform: translateX(5px);
        }
        
        .copyright {
            text-align: center;
            padding-top: 2rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            font-size: 0.9rem;
            opacity: 0.7;
        }
        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        @keyframes slideInLeft {
            from { transform: translateX(-50px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideInRight {
            from { transform: translateX(50px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        /* Responsive */
        @media (max-width: 992px) {
            .hero h1 {
                font-size: 3.5rem;
            }
            
            .hero p {
                font-size: 1.3rem;
            }
        }
        
        @media (max-width: 768px) {
            nav {
                flex-direction: column;
                gap: 1rem;
            }
            
            nav ul li {
                margin-left: 1.5rem;
            }
            
            .hero h1 {
                font-size: 3rem;
            }
            
            section {
                padding: 5rem 0;
            }
            
            .contact-container {
                grid-template-columns: 1fr;
            }
            
            .footer-content {
                grid-template-columns: 1fr;
                text-align: center;
            }
            
            .footer-heading::after {
                left: 50%;
                transform: translateX(-50%);
            }
            
            .footer-social {
                justify-content: center;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <div class="logo"><img src="logo.png" alt="LP Logo" style="margin-right: 10px; max-width: 15%;">Luqman Printers</div>
                <ul>
                    <li><a href="#home">Home</a></li>
                    <li><a href="#services">Services</a></li>
                    <li><a href="portfolio.php">Portfolio</a></li>
                    <li><a href="creative_design.php">Creative Designs</a></li>
                    <li><a href="#testimonials">Testimonials</a></li>
                    <li><a href="#about">About Us</a></li>
                    <li><a href="quotation.php">Quotation</a></li>
                </ul>
            </nav>
        </div>
    </header>

    <section id="home" class="hero">
        <div class="hero-content">
            <h1>Innovative Printing Solutions</h1>
            <p>Transform your ideas into stunning visual realities with our cutting-edge printing technology and creative expertise</p>
            <div class="hero-buttons">
                <a href="quotation.php" class="btn">Get a Quote</a>
                <a href="#services" class="btn btn-outline">Explore Services</a>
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
                    <i class="fas fa-print"></i>
                    <h3>Offset Printing</h3>
                    <p>High-quality offset printing for brochures, magazines, catalogs, and other marketing materials with superior color reproduction.</p>
                    <a href="portfolio.php" class="btn btn-sm">Learn More</a>
                </div>
                <div class="service-card">
                    <i class="fas fa-laptop"></i>
                    <h3>Digital Printing</h3>
                    <p>Fast turnaround digital printing services for business cards, flyers, posters, and promotional materials with vibrant colors.</p>
                    <a href="portfolio.php" class="btn btn-sm">Learn More</a>
                </div>
                <div class="service-card">
                    <i class="fas fa-box"></i>
                    <h3>Packaging Solutions</h3>
                    <p>Custom packaging design and printing services that make your products stand out on shelves with premium quality.</p>
                    <a href="portfolio.php" class="btn btn-sm">Learn More</a>
                </div>
                <div class="service-card">
                    <i class="fas fa-leaf"></i>
                    <h3>Eco-Friendly Printing</h3>
                    <p>Sustainable printing options using recycled papers, vegetable-based inks, and environmentally friendly processes.</p>
                    <a href="portfolio.php" class="btn btn-sm">Learn More</a>
                </div>
                <div class="service-card">
                    <i class="fas fa-pencil-alt"></i>
                    <h3>Graphic Design</h3>
                    <p>Professional graphic design services to create stunning visuals that communicate your brand message effectively.</p>
                    <a href="portfolio.php" class="btn btn-sm">Learn More</a>
                </div>
                <div class="service-card">
                    <i class="fas fa-tshirt"></i>
                    <h3>Custom Apparel</h3>
                    <p>Bring your designs to life on t-shirts, hoodies, and other garments with our high-quality textile printing services.</p>
                    <a href="portfolio.php" class="btn btn-sm">Learn More</a>
                </div>
            </div>
        </div>
    </section>
    
    <section id="portfolio" style="background: linear-gradient(135deg, rgba(58, 28, 113, 0.05), rgba(215, 109, 119, 0.05));">
        <div class="container">
            <div class="section-title">
                <h2>Our Portfolio</h2>
                <p>Explore our gallery of exceptional printing projects delivered to satisfied clients</p>
            </div>
            <div class="services-grid">
                <div class="service-card" style="padding: 0; overflow: hidden;">
                    <img src="assets/images/portfolio/offset/business_cards.jpg" alt="Business Cards" style="width: 100%; height: 220px; object-fit: cover;">
                    <div style="padding: 1.5rem;">
                        <h3>Premium Business Cards</h3>
                        <p>Gold foil stamping on premium black cardstock</p>
                        <a href="portfolio.php#offset" class="btn btn-sm">Learn More</a>
                    </div>
                </div>
                <div class="service-card" style="padding: 0; overflow: hidden;">
                    <img src="assets/images/portfolio/offset/brochures.jpg" alt="Brochure Design" style="width: 100%; height: 220px; object-fit: cover;">
                    <div style="padding: 1.5rem;">
                        <h3>Corporate Brochures</h3>
                        <p>Tri-fold design with spot UV coating</p>
                        <a href="portfolio.php#offset" class="btn btn-sm">Learn More</a>
                    </div>
                </div>
                <div class="service-card" style="padding: 0; overflow: hidden;">
                    <img src="assets/images/portfolio/digital/banners-posters.jpg" alt="Banner" style="width: 100%; height: 220px; object-fit: cover;">
                    <div style="padding: 1.5rem;">
                        <h3>Event Banners</h3>
                        <p>Large format printing for trade show displays</p>
                        <a href="portfolio.php#digital" class="btn btn-sm">Learn More</a>
                    </div>
                </div>
            </div>
            <div class="text-center" style="margin-top: 2rem;">
                <a href="portfolio.php" class="btn btn-primary">View Full Portfolio</a>
            </div>
        </div>
    </section>

    <section id="testimonials" class="testimonial-section">
        <div class="container">
            <div class="section-title">
                <h2>Client Testimonials</h2>
                <p>Hear what our satisfied clients have to say about their experience with Luqman Printers</p>
            </div>
            <div class="testimonial-container">
                <div class="testimonial-slider">
                    <div class="testimonial">
                        <div class="testimonial-content">
                            <img src="https://source.unsplash.com/random/100x100/?person,man" alt="Client" class="client-img">
                            <h4 class="client-name">Ahmed Hassan</h4>
                            <p class="client-position">Marketing Director, TechSolutions Inc.</p>
                            <p class="testimonial-quote">"Luqman Printers exceeded our expectations with their outstanding service and premium quality materials. Our marketing materials have never looked better, and they delivered everything ahead of schedule!"</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="testimonial-content">
                            <img src="https://source.unsplash.com/random/100x100/?person,woman" alt="Client" class="client-img">
                            <h4 class="client-name">Sarah Johnson</h4>
                            <p class="client-position">Events Coordinator, Creative Minds</p>
                            <p class="testimonial-quote">"I've worked with many printing companies, but none match the attention to detail and quality that Luqman Printers provides. Their team went above and beyond to meet our tight deadline for our annual conference materials."</p>
                        </div>
                    </div>
                    <div class="testimonial">
                        <div class="testimonial-content">
                            <img src="https://source.unsplash.com/random/100x100/?person,businessman" alt="Client" class="client-img">
                            <h4 class="client-name">Michael Rodriguez</h4>
                            <p class="client-position">Founder, Rodriguez Design Studio</p>
                            <p class="testimonial-quote">"As a design studio, print quality is paramount to us. Luqman Printers consistently delivers exceptional results that perfectly match our digital designs. Their color accuracy and attention to detail are unmatched."</p>
                        </div>
                    </div>
                </div>
                <div class="testimonial-controls">
                    <button class="testimonial-control prev"><i class="fas fa-chevron-left"></i></button>
                    <button class="testimonial-control next"><i class="fas fa-chevron-right"></i></button>
                </div>
                <div class="testimonial-dots">
                    <div class="testimonial-dot active"></div>
                    <div class="testimonial-dot"></div>
                    <div class="testimonial-dot"></div>
                </div>
            </div>
        </div>
    </section>

    <section id="about" style="background: linear-gradient(135deg, rgba(255, 175, 123, 0.1), rgba(215, 109, 119, 0.1));">
        <div class="container">
            <div class="section-title">
                <h2>About Luqman Printers</h2>
                <p>Your trusted partner for premium printing solutions since 2013</p>
            </div>
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 3rem; align-items: center;">
                <div style="animation: slideInLeft 1s ease;">
                    <h3 style="color: #3a1c71; margin-bottom: 1.5rem; font-size: 1.8rem;">Our Story</h3>
                    <p style="margin-bottom: 1.5rem;">Luqman Printers began as a small family business in 2013 with a single printing press and a passion for quality. Today, we've grown into a full-service printing company serving clients across the nation while maintaining our commitment to personalized service.</p>
                    <p style="margin-bottom: 1.5rem;">With over a decade of experience, our team of professionals ensures that every project is completed with precision and care, using state-of-the-art printing equipment and premium materials to deliver exceptional results that exceed our clients' expectations.</p>
                    <div style="display: flex; margin-top: 2rem;">
                        <div style="text-align: center; margin-right: 2rem;">
                            <h4 style="font-size: 2.5rem; color: #d76d77; margin-bottom: 0.5rem;">10+</h4>
                            <p>Years of Excellence</p>
                        </div>
                        <div style="text-align: center; margin-right: 2rem;">
                            <h4 style="font-size: 2.5rem; color: #d76d77; margin-bottom: 0.5rem;">500+</h4>
                            <p>Happy Clients</p>
                        </div>
                        <div style="text-align: center;">
                            <h4 style="font-size: 2.5rem; color: #d76d77; margin-bottom: 0.5rem;">5000+</h4>
                            <p>Projects Completed</p>
                        </div>
                    </div>
                </div>
                <div style="animation: slideInRight 1s ease;">
                    <img src="https://source.unsplash.com/random/600x400/?printing,press" alt="Printing Press" style="width: 100%; border-radius: 10px; box-shadow: 0 15px 30px rgba(0,0,0,0.1);">
                </div>
            </div>
        </div>
    </section>

    <section id="contact" class="contact-section">
        <div class="container">
            <div class="section-title">
                <h2>Contact Us</h2>
                <p>Reach out to us for a quote, consultation, or any inquiries</p>
            </div>
            <div class="contact-container">
                <div class="contact-form">
                    <h3 style="margin-bottom: 1.5rem; color: #3a1c71;">Send Us a Message</h3>
                    <form>
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" class="form-control" id="name" placeholder="Enter your name">
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" class="form-control" id="email" placeholder="Enter your email">
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" class="form-control" id="subject" placeholder="Enter subject">
                        </div>
                        <div class="form-group">
                            <label for="message">Message</label>
                            <textarea class="form-control" id="message" rows="5" placeholder="Enter your message"></textarea>
                        </div>
                        <button type="submit" class="btn" style="width: 100%;">Submit Message</button>
                    </form>
                </div>
                <div class="contact-info">
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Visit Our Shop</h3>
                            <p>123 Print Avenue</p>
                            <p>Business District</p>
                            <p>City, State 12345</p>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Business Hours</h3>
                            <p>Monday - Friday: 9am - 6pm</p>
                            <p>Saturday: 10am - 4pm</p>
                            <p>Sunday: Closed</p>
                        </div>
                    </div>
                    <div class="contact-card">
                        <div class="contact-icon">
                            <i class="fas fa-phone-alt"></i>
                        </div>
                        <div class="contact-text">
                            <h3>Get In Touch</h3>
                            <p>Phone: (123) 456-7890</p>
                            <p>Email: info@luqmanprinters.com</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container">
            <div class="footer-content">
                <div>
                    <div class="footer-logo"><i class="fas fa-print"></i> Luqman Printers</div>
                    <p class="footer-text">We provide premium printing solutions with attention to detail, quality materials, and exceptional customer service.</p>
                    <div class="footer-social">
                        <a href="#" class="social-link"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="social-link"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="footer-heading">Quick Links</h4>
                    <ul class="footer-links">
                        <li><a href="#home">Home</a></li>
                        <li><a href="#services">Services</a></li>
                        <li><a href="portfolio.php">Portfolio</a></li>
                        <li><a href="#about">About Us</a></li>
                        <li><a href="#contact">Contact</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-heading">Our Services</h4>
                    <ul class="footer-links">
                        <li><a href="#services">Business Cards</a></li>
                        <li><a href="#services">Brochures & Flyers</a></li>
                        <li><a href="#services">Banners & Signage</a></li>
                        <li><a href="#services">Custom Stationery</a></li>
                        <li><a href="#services">Books & Catalogs</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-heading">Newsletter</h4>
                    <p class="footer-text">Subscribe to our newsletter for the latest updates and offers.</p>
                    <form style="margin-top: 1.5rem; display: flex;">
                        <input type="email" placeholder="Enter your email" style="padding: 0.8rem; border: none; border-radius: 5px 0 0 5px; width: 70%;">
                        <button style="background: #ffaf7b; border: none; color: white; padding: 0.8rem; border-radius: 0 5px 5px 0; cursor: pointer;"><i class="fas fa-paper-plane"></i></button>
                    </form>
                </div>
            </div>
            <div class="copyright">
                <p>&copy; 2025 Luqman Printers. All rights reserved. </i></p>
            </div>
        </div>
    </footer>
    
    <script>
        // Header scroll effect
        window.addEventListener('scroll', function() {
            const header = document.querySelector('header');
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
        
        // Testimonial slider
        const slider = document.querySelector('.testimonial-slider');
        const dots = document.querySelectorAll('.testimonial-dot');
        const prevBtn = document.querySelector('.prev');
        const nextBtn = document.querySelector('.next');
        let currentSlide = 0;
        
        function updateSlider() {
            slider.style.transform = `translateX(-${currentSlide * 33.33}%)`;
            dots.forEach((dot, index) => {
                dot.classList.toggle('active', index === currentSlide);
            });
        }
        
        prevBtn.addEventListener('click', () => {
            currentSlide = (currentSlide - 1 + 3) % 3;
            updateSlider();
        });
        
        nextBtn.addEventListener('click', () => {
            currentSlide = (currentSlide + 1) % 3;
            updateSlider();
        });
        
        dots.forEach((dot, index) => {
            dot.addEventListener('click', () => {
                currentSlide = index;
                updateSlider();
            });
        });
        
        // Auto slide
        setInterval(() => {
            currentSlide = (currentSlide + 1) % 3;
            updateSlider();
        }, 6000);
    </script>
</body>
</html>
</body>
</html>