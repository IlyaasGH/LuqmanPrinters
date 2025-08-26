<?php
// Creative & Design Page for Luqman Printers
$current_page = 'creative_design';
$page_title = 'Creative & Design Services';
$additional_css = ['creative_design'];
$additional_js = [];

require_once 'includes/config.php';
require_once 'includes/functions.php';
include 'includes/header.php';
?>

<style>
    .creative-section {
        display: flex;
        flex-wrap: wrap;
        gap: 2.5rem;
        justify-content: center;
        margin: 3rem 0 4rem 0;
    }

    .creative-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 8px 32px rgba(44, 62, 80, 0.12);
        overflow: hidden;
        max-width: 540px;
        min-width: 320px;
        margin: 1rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        transition: box-shadow 0.3s, transform 0.3s;
        position: relative;
        cursor: pointer;
        opacity: 0;
        transform: translateY(40px) scale(0.98);
        animation: fadeInUp 0.7s forwards;
    }

    .creative-card:nth-child(1) {
        animation-delay: 0.1s;
    }

    .creative-card:nth-child(2) {
        animation-delay: 0.3s;
    }

    .creative-card:nth-child(3) {
        animation-delay: 0.5s;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    .creative-card:hover {
        box-shadow: 0 24px 64px rgba(44, 62, 80, 0.22);
        transform: translateY(-10px) scale(1.04);
    }

    .creative-card img {
        width: 100%;
        height: 270px;
        object-fit: cover;
        border-top-left-radius: 18px;
        border-top-right-radius: 18px;
        transition: filter 0.4s, transform 0.4s;
    }

    .creative-card:hover img {
        filter: brightness(0.92) blur(1px);
        transform: scale(1.04) rotate(-1deg);
    }

    /* Creative animated background container */
    .creative-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .bubbles-bg {
        width: 100vw;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 0;
        pointer-events: none;
    }

    /* Card content styles */
    .creative-card-content {
        padding: 2.2rem 2rem 2rem 2rem;
        text-align: left;
        width: 100%;
        position: relative;
        z-index: 2;
    }

    .creative-card-title {
        color: #1cb0f6;
        font-size: 1.5rem;
        font-weight: 700;
        letter-spacing: 1px;
        margin-bottom: 0.7rem;
        font-family: 'Montserrat', sans-serif;
        transition: color 0.3s;
    }

    .creative-card:hover .creative-card-title {
        color: #8fd14f;
    }

    .creative-bg {
        position: fixed;
        top: 0;
        left: 0;
        width: 100vw;
        height: 100vh;
        z-index: 0;
        pointer-events: none;
        overflow: hidden;
    }

    .bubbles-bg {
        width: 100vw;
        height: 100vh;
        position: fixed;
        top: 0;
        left: 0;
        z-index: 0;
        pointer-events: none;
    }

    color: #222;
    }

    box-shadow: 0 6px 18px rgba(44, 62, 80, 0.13);
    }

    @media (max-width: 900px) {
        .creative-section {
            flex-direction: column;
            align-items: center;
        }

        .creative-card {
            max-width: 98vw;
        }
    }
</style>
<div class="creative-bg"></div>
<svg class="bubbles-bg" width="100%" height="100%" viewBox="0 0 1920 1080" preserveAspectRatio="none">
    <circle cx="300" cy="200" r="60" fill="#1cb0f6" opacity="0.13">
        <animate attributeName="cy" values="200;900;200" dur="12s" repeatCount="indefinite" />
    </circle>
    <circle cx="1600" cy="400" r="90" fill="#8fd14f" opacity="0.11">
        <animate attributeName="cy" values="400;1000;400" dur="16s" repeatCount="indefinite" />
    </circle>
    <circle cx="900" cy="900" r="50" fill="#d76d77" opacity="0.10">
        <animate attributeName="cy" values="900;200;900" dur="14s" repeatCount="indefinite" />
    </circle>
    <circle cx="1200" cy="200" r="40" fill="#ffaf7b" opacity="0.13">
        <animate attributeName="cy" values="200;800;200" dur="10s" repeatCount="indefinite" />
    </circle>
    <circle cx="600" cy="700" r="70" fill="#3a1c71" opacity="0.09">
        <animate attributeName="cy" values="700;300;700" dur="18s" repeatCount="indefinite" />
    </circle>
</svg>

<div style="position:relative;min-height:100vh;">
    <main>
        <div class="container">
            <div class="section-title" style="margin-top:2.5rem;">
                <h2>Creative & Design Services</h2>
                <p>Bring your brand to life with our professional creative and design solutions. From logo creation to stunning graphics, we help you stand out.</p>
            </div>
            <div class="creative-section">
                <div class="creative-card">
                    <img src="assets/images/creative/logo-creation.jpg" alt="Logo Creation">
                    <div class="creative-card-content">
                        <div class="creative-card-title">LOGO CREATION</div>
                        <div class="creative-card-desc">
                            Create a logo that stands out. Our expert team incorporates your vision to craft a unique logo that represents your brand and makes an impact.
                        </div>
                        <a href="quotation.php?service=logo" class="creative-btn">LEARN MORE</a>
                    </div>
                </div>
                <div class="creative-card">
                    <img src="assets/images/creative/graphic-design.jpg" alt="Creative Graphic Design">
                    <div class="creative-card-content">
                        <div class="creative-card-title">CREATIVE GRAPHIC DESIGN</div>
                        <div class="creative-card-desc">
                            Unleash your brand’s potential with innovative graphic design. Our creative team turns your ideas into stunning assets that captivate your audience.
                        </div>
                        <a href="quotation.php?service=graphic" class="creative-btn">LEARN MORE</a>
                    </div>
                </div>
                <div class="creative-card">
                    <img src="assets/images/creative/recycled-handmade.jpg" alt="Recycled & Handmade Products">
                    <div class="creative-card-content">
                        <div class="creative-card-title">RECYCLED HANDMADE PRODUCTS PLANNING & DESIGNE</div>
                        <div class="creative-card-desc">
                            Discover our unique range of recycled and handmade products. Each item is crafted with care from repurposed materials, combining eco-friendly practices with creative design. Choose from custom notepads, gift boxes, packaging, and more—perfect for those who value sustainability and originality.
                        </div>
                        <a href="quotation.php?service=recycled" class="creative-btn">LEARN MORE</a>
                    </div>
                </div>
            </div>
        </div>
    </main>
</div>

<?php include 'includes/footer.php'; ?>