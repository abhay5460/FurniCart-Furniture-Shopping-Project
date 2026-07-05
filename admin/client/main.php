<?php
// Root-relative URL prefix for images (fixes ./ resolution when CSS var(--cat-bg) fails in some browsers)
$category_url_prefix = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '/')), '/');
?>
<main>
<style>
/* =========================
   PREMIUM HERO SLIDER
========================= */

.hero-slider-wrap{
    position:relative;
    width:100%;
    height:85vh;
    min-height:650px;
    max-height:850px;
    overflow:hidden;
    background:#0f1114;
    border-radius:0 0 40px 40px;
}

.hero-slider-wrap::after{
    content:'';
    position:absolute;
    inset:0;
    background:
    radial-gradient(circle at top right,
    rgba(212,176,106,.10),
    transparent 35%);
    pointer-events:none;
    z-index:2;
}

/* =========================
   SLIDES
========================= */

.hero-slide{
    position:absolute;
    inset:0;
    display:flex;
    opacity:0;
    visibility:hidden;
    transition:opacity .8s ease, visibility .8s ease;
    z-index:1;
}

.hero-slide.active{
    opacity:1;
    visibility:visible;
    z-index:3;
}

/* Luxury Backgrounds */

.hero-slide[data-slide="1"]{
    background:linear-gradient(135deg,#111827,#1f2937);
}

.hero-slide[data-slide="2"]{
    background:linear-gradient(135deg,#2b2118,#453322);
}

.hero-slide[data-slide="3"]{
    background:linear-gradient(135deg,#102a27,#1d4d47);
}

/* =========================
   CONTENT
========================= */

.hero-content{
    flex:1;
    display:flex;
    flex-direction:column;
    justify-content:center;
    padding:0 10%;
    position:relative;
    z-index:5;
    max-width:52%;
}

.hero-label{
    color:#d4b06a;
    font-size:12px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:4px;
    margin-bottom:24px;

    opacity:0;
    transform:translateY(25px);
    transition:.6s ease .2s;
}

.hero-title{
    color:#fff;
    font-family:'Playfair Display',serif;
    font-size:clamp(52px,6vw,84px);
    line-height:1.05;
    font-weight:700;
    margin-bottom:25px;
    letter-spacing:-2px;

    opacity:0;
    transform:translateY(25px);
    transition:.6s ease .3s;
}

.hero-title .accent{
    color:#d4b06a;
    font-style:italic;
    font-weight:500;
}

.hero-desc{
    color:rgba(255,255,255,.82);
    font-size:18px;
    line-height:1.9;
    max-width:550px;
    margin-bottom:40px;

    opacity:0;
    transform:translateY(25px);
    transition:.6s ease .4s;
}

.hero-actions{
    display:flex;
    gap:15px;

    opacity:0;
    transform:translateY(25px);
    transition:.6s ease .5s;
}

.hero-slide.active .hero-label,
.hero-slide.active .hero-title,
.hero-slide.active .hero-desc,
.hero-slide.active .hero-actions{
    opacity:1;
    transform:translateY(0);
}

/* =========================
   BUTTONS
========================= */

.hero-btn{
    padding:16px 34px;
    border-radius:50px;
    font-size:13px;
    font-weight:700;
    text-transform:uppercase;
    letter-spacing:1px;
    text-decoration:none;
    transition:.35s ease;
}

.hero-btn.primary{
    background:#d4b06a;
    color:#fff;
    border:2px solid #d4b06a;
    box-shadow:0 10px 25px rgba(212,176,106,.35);
}

.hero-btn.primary:hover{
    transform:translateY(-3px);
    box-shadow:0 18px 35px rgba(212,176,106,.45);
}

.hero-btn.secondary{
    background:rgba(255,255,255,.08);
    color:#fff;
    border:1px solid rgba(255,255,255,.25);
    backdrop-filter:blur(10px);
}

.hero-btn.secondary:hover{
    background:rgba(255,255,255,.15);
}

/* =========================
   IMAGE AREA
========================= */

.hero-image-wrap{
    flex:1;
    position:relative;
    overflow:hidden;
}

.hero-image-wrap::before{
    content:'';
    position:absolute;
    left:0;
    top:0;
    width:280px;
    height:100%;
    z-index:2;
}

.hero-slide[data-slide="1"] .hero-image-wrap::before{
    background:linear-gradient(to right,#111827 0%,transparent 100%);
}

.hero-slide[data-slide="2"] .hero-image-wrap::before{
    background:linear-gradient(to right,#2b2118 0%,transparent 100%);
}

.hero-slide[data-slide="3"] .hero-image-wrap::before{
    background:linear-gradient(to right,#102a27 0%,transparent 100%);
}

.hero-img{
    width:100%;
    height:100%;
    object-fit:cover;
    object-position:center;
    transform:scale(1.08);
    transition:transform 8s ease;
    filter:brightness(.95);
}

.hero-slide.active .hero-img{
    transform:scale(1);
}

/* =========================
   NAVIGATION ARROWS
========================= */

.hero-nav{
    position:absolute;
    top:50%;
    transform:translateY(-50%);
    width:60px;
    height:60px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
    backdrop-filter:blur(12px);
    border:1px solid rgba(255,255,255,.15);

    display:flex;
    align-items:center;
    justify-content:center;

    color:#fff;
    font-size:26px;
    cursor:pointer;
    z-index:20;
    transition:.3s ease;
}

.hero-nav:hover{
    background:#d4b06a;
    border-color:#d4b06a;
    transform:translateY(-50%) scale(1.08);
}

.hero-nav.prev{
    left:30px;
}

.hero-nav.next{
    right:30px;
}

/* =========================
   DOTS
========================= */

.hero-dots{
    position:absolute;
    bottom:35px;
    left:50%;
    transform:translateX(-50%);
    display:flex;
    gap:12px;
    z-index:20;
}

.hero-dot{
    width:12px;
    height:12px;
    border-radius:50%;
    background:rgba(255,255,255,.25);
    cursor:pointer;
    transition:.3s ease;
}

.hero-dot.active{
    background:#d4b06a;
    transform:scale(1.6);
    box-shadow:0 0 15px rgba(212,176,106,.7);
}

/* =========================
   TABLET
========================= */

@media(max-width:991px){

    .hero-content{
        max-width:100%;
        padding:0 8%;
        background:rgba(0,0,0,.25);
    }

    .hero-image-wrap{
        position:absolute;
        inset:0;
        z-index:1;
    }

    .hero-image-wrap::before{
        display:none;
    }
}

/* =========================
   MOBILE
========================= */

@media(max-width:768px){

    .hero-slider-wrap{
        min-height:600px;
        border-radius:0;
    }

    .hero-content{
        padding:0 25px;
    }

    .hero-title{
        font-size:42px;
    }

    .hero-desc{
        font-size:15px;
    }

    .hero-actions{
        flex-direction:column;
    }

    .hero-btn{
        text-align:center;
    }

    .hero-nav{
        display:none;
    }
}
</style>
<!-- <style>
/* Modern Hero Slider */
.hero-slider-wrap {
    position: relative;
    width: 100%;
    height: 75vh;
    min-height: 500px;
    max-height: 700px;
    overflow: hidden;
    background: #111;
}

.hero-slide {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    display: flex;
    opacity: 0;
    visibility: hidden;
    transition: opacity 0.8s ease-in-out, visibility 0.8s ease-in-out;
    z-index: 1;
}

.hero-slide.active {
    opacity: 1;
    visibility: visible;
    z-index: 2;
}

/* Background colors per slide */
.hero-slide[data-slide="1"] { background-color: #1a1e24; /* Dark Blue */ }
.hero-slide[data-slide="2"] { background-color: #241d1a; /* Dark Brown */ }
.hero-slide[data-slide="3"] { background-color: #162422; /* Dark Teal */ }

/* Left Content Area */
.hero-content {
    flex: 1;
    display: flex;
    flex-direction: column;
    justify-content: center;
    padding: 0 8% 0 10%;
    position: relative;
    z-index: 3;
    max-width: 50%;
}

.hero-label {
    color: #c8a96e;
    font-size: 13px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 3px;
    margin-bottom: 20px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.6s ease 0.3s;
}

.hero-title {
    color: #fff;
    font-family: 'Playfair Display', Georgia, serif;
    font-size: clamp(40px, 5vw, 65px);
    line-height: 1.1;
    font-weight: 700;
    margin-bottom: 20px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.6s ease 0.4s;
}

.hero-title .accent {
    color: #c8a96e;
    font-style: italic;
    font-weight: 400;
}

.hero-desc {
    color: #cbd5e1;
    font-size: 16px;
    line-height: 1.6;
    margin-bottom: 40px;
    max-width: 450px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.6s ease 0.5s;
}

.hero-actions {
    display: flex;
    gap: 15px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.6s ease 0.6s;
}

.hero-slide.active .hero-label,
.hero-slide.active .hero-title,
.hero-slide.active .hero-desc,
.hero-slide.active .hero-actions {
    opacity: 1;
    transform: translateY(0);
}

.hero-btn {
    padding: 14px 32px;
    font-size: 14px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-decoration: none;
    transition: all 0.3s ease;
    border-radius: 4px;
}

.hero-btn.primary {
    background: #c8a96e;
    color: #fff;
    border: 2px solid #c8a96e;
}

.hero-btn.primary:hover {
    background: #b59862;
    border-color: #b59862;
}

.hero-btn.secondary {
    background: transparent;
    color: #fff;
    border: 2px solid rgba(255, 255, 255, 0.3);
}

.hero-btn.secondary:hover {
    border-color: #fff;
    background: rgba(255, 255, 255, 0.1);
}

/* Right Image Area */
.hero-image-wrap {
    flex: 1;
    position: relative;
    overflow: hidden;
}

.hero-image-wrap::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 250px;
    height: 100%;
    z-index: 2;
}

.hero-slide[data-slide="1"] .hero-image-wrap::before { background: linear-gradient(to right, #1a1e24 0%, transparent 100%); }
.hero-slide[data-slide="2"] .hero-image-wrap::before { background: linear-gradient(to right, #241d1a 0%, transparent 100%); }
.hero-slide[data-slide="3"] .hero-image-wrap::before { background: linear-gradient(to right, #162422 0%, transparent 100%); }

.hero-img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transform: scale(1.05);
    transition: transform 6s ease-out;
}

.hero-slide.active .hero-img {
    transform: scale(1);
}

/* Controls */
.hero-nav {
    position: absolute;
    top: 50%;
    transform: translateY(-50%);
    width: 50px;
    height: 50px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: #fff;
    font-size: 24px;
    cursor: pointer;
    z-index: 10;
    transition: all 0.3s ease;
    backdrop-filter: blur(4px);
}

.hero-nav:hover {
    background: #c8a96e;
    border-color: #c8a96e;
}

.hero-nav.prev { left: 30px; }
.hero-nav.next { right: 30px; }

/* Dots */
.hero-dots {
    position: absolute;
    bottom: 30px;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    gap: 12px;
    z-index: 10;
}

.hero-dot {
    width: 10px;
    height: 10px;
    border-radius: 50%;
    background: rgba(255, 255, 255, 0.3);
    cursor: pointer;
    transition: all 0.3s ease;
}

.hero-dot.active {
    background: #c8a96e;
    transform: scale(1.3);
}

@media (max-width: 991px) {
    .hero-content { max-width: 100%; padding: 0 10%; z-index: 3;}
    .hero-slide[data-slide="1"] .hero-content { background: linear-gradient(to right, #1a1e24 40%, rgba(26,30,36,0.5) 100%); }
    .hero-slide[data-slide="2"] .hero-content { background: linear-gradient(to right, #241d1a 40%, rgba(36,29,26,0.5) 100%); }
    .hero-slide[data-slide="3"] .hero-content { background: linear-gradient(to right, #162422 40%, rgba(22,36,34,0.5) 100%); }
    .hero-image-wrap { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 1; }
    .hero-slide[data-slide="1"] .hero-image-wrap::before,
    .hero-slide[data-slide="2"] .hero-image-wrap::before,
    .hero-slide[data-slide="3"] .hero-image-wrap::before { display: none; }
}

@media (max-width: 768px) {
    .hero-title { font-size: 36px; }
    .hero-desc { font-size: 15px; }
    .hero-actions { flex-direction: column; }
    .hero-btn { text-align: center; }
    .hero-nav { display: none; }
}
</style> -->

<div class="hero-slider-wrap">
    
    <!-- Slide 1: Living Room -->
    <div class="hero-slide active" data-slide="1">
        <!-- <div class="hero-content">
            <div class="hero-label">New Collection 2026</div>
            <h2 class="hero-title">Elevate Your <br><span class="accent">Living Space</span></h2>
            <p class="hero-desc">Discover our premium range of handcrafted sofas and living room essentials designed for unparalleled comfort and modern aesthetics.</p>
            <div class="hero-actions">
                <a href="categorywise.php?category=sofa" class="hero-btn primary">Shop Now</a>
                <a href="#site-cat-heading" class="hero-btn secondary">Explore</a>
            </div>
        </div> -->
        <div class="hero-content">
            <div class="hero-label">Premium Furniture Collection</div>

            <h2 class="hero-title">
                Design Your Perfect
                <br><span class="accent">Dream Home</span>
            </h2>

            <p class="hero-desc">
                Discover beautifully crafted furniture for every room.
                From elegant sofas and stylish wardrobes to comfortable beds
                and dining sets, FurniCart brings comfort and sophistication
                to your living space.
            </p>

            <div class="hero-actions">
                <a href="categorywise.php?category=sofa" class="hero-btn primary">Shop Collection</a>
                <a href="#site-cat-heading" class="hero-btn secondary">Browse Categories</a>
            </div>
        </div>
        <div class="hero-image-wrap">
            <img src="<?php echo htmlspecialchars($category_url_prefix . '/images/L1.jpg', ENT_QUOTES, 'UTF-8'); ?>" alt="Living Room Furniture" class="hero-img">
        </div>
    </div>

    <!-- Slide 2: Wardrobes -->
    <div class="hero-slide" data-slide="2">
        <div class="hero-content">
            <div class="hero-label">Smart Storage</div>
            <h2 class="hero-title">Bespoke <br><span class="accent">Timeless Design</span></h2>
            <p class="hero-desc">Organize your life with our exquisitely crafted wardrobes. Seamlessly blending functionality with minimalist design.</p>
            <div class="hero-actions">
                <a href="categorywise.php?category=WardDrope" class="hero-btn primary">Shop Collection</a>
                <a href="#site-cat-heading" class="hero-btn secondary">Browse Categories</a>
            </div>
        </div>
        <div class="hero-image-wrap">
            <img src="<?php echo htmlspecialchars($category_url_prefix . '/images/L2.jpg', ENT_QUOTES, 'UTF-8'); ?>" alt="Modern Wardrobe" class="hero-img">
        </div>
    </div>

    <!-- Slide 3: Dining -->
    <div class="hero-slide" data-slide="3">
        <div class="hero-content">
            <div class="hero-label">Dining Collection</div>
            <h2 class="hero-title">Where Every Meal<br><span class="accent">Becomes Special</span></h2>
            <p class="hero-desc">   Discover elegant dining tables crafted to bring family and friends
            together. Combining timeless design, lasting durability, and everyday
            comfort for memorable dining experiences.</p>
            <div class="hero-actions">
                <a href="categorywise.php?category=diningTable" class="hero-btn primary">Shop Collection</a>
                <a href="#site-cat-heading" class="hero-btn secondary">Browse Categories</a>
            </div>
        </div>
        <div class="hero-image-wrap">
            <img src="<?php echo htmlspecialchars($category_url_prefix . '/images/L3.jpg', ENT_QUOTES, 'UTF-8'); ?>" alt="Dining Table" class="hero-img">
        </div>
    </div>

    <!-- Navigation -->
    <div class="hero-nav prev" onclick="nextSlide(-1)"><ion-icon name="chevron-back-outline"></ion-icon></div>
    <div class="hero-nav next" onclick="nextSlide(1)"><ion-icon name="chevron-forward-outline"></ion-icon></div>

    <!-- Dots -->
    <div class="hero-dots">
        <div class="hero-dot active" onclick="setSlide(0)"></div>
        <div class="hero-dot" onclick="setSlide(1)"></div>
        <div class="hero-dot" onclick="setSlide(2)"></div>
    </div>
</div>

<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.hero-dot');
    let slideInterval;

    function showSlide(index) {
        slides.forEach(s => s.classList.remove('active'));
        dots.forEach(d => d.classList.remove('active'));
        
        currentSlide = (index + slides.length) % slides.length;
        
        slides[currentSlide].classList.add('active');
        dots[currentSlide].classList.add('active');
    }

    function nextSlide(dir) {
        showSlide(currentSlide + dir);
        resetInterval();
    }

    function setSlide(index) {
        showSlide(index);
        resetInterval();
    }

    function resetInterval() {
        clearInterval(slideInterval);
        slideInterval = setInterval(() => nextSlide(1), 4000);
    }

    // Initialize auto-play
    resetInterval();
</script>

    <section class="site-category-showcase" aria-labelledby="site-cat-heading">
        <div class="container">
            <p class="site-category-showcase__eyebrow">Curated for you</p>
            <h2 id="site-cat-heading" class="site-category-showcase__title">Shop by category</h2>
            <div class="site-category-grid">
                <a class="site-category-card" href="index.php">
                    <span class="site-category-card__media" style="background-image: url('<?php echo htmlspecialchars($category_url_prefix . '/assets/images/BANNER.jpg', ENT_QUOTES, 'UTF-8'); ?>');" aria-hidden="true"></span>
                    <span class="site-category-card__gradient" aria-hidden="true"></span>
                    <span class="site-category-card__label">Home <ion-icon name="arrow-forward-outline"></ion-icon></span>
                </a>
                <a class="site-category-card" href="categorywise.php?category=sofa">
                    <span class="site-category-card__media" style="background-image: url('<?php echo htmlspecialchars($category_url_prefix . '/images/duplex-sofa.jpg', ENT_QUOTES, 'UTF-8'); ?>');" aria-hidden="true"></span>
                    <span class="site-category-card__gradient" aria-hidden="true"></span>
                    <span class="site-category-card__label">sofa &amp; sitting <ion-icon name="arrow-forward-outline"></ion-icon></span>
                </a>
                <a class="site-category-card" href="categorywise.php?category=WardDrope">
                    <span class="site-category-card__media" style="background-image: url('<?php echo htmlspecialchars($category_url_prefix . '/images/21.webp', ENT_QUOTES, 'UTF-8'); ?>');" aria-hidden="true"></span>
                    <span class="site-category-card__gradient" aria-hidden="true"></span>
                    <span class="site-category-card__label">Wardrobes <ion-icon name="arrow-forward-outline"></ion-icon></span>
                </a>
                <a class="site-category-card" href="categorywise.php?category=bed">
                    <span class="site-category-card__media" style="background-image: url('<?php echo htmlspecialchars($category_url_prefix . '/images/bd4.jpg', ENT_QUOTES, 'UTF-8'); ?>');" aria-hidden="true"></span>
                    <span class="site-category-card__gradient" aria-hidden="true"></span>
                    <span class="site-category-card__label">Bed <ion-icon name="arrow-forward-outline"></ion-icon></span>
                </a>
                <a class="site-category-card" href="categorywise.php?category=diningTable">
                    <span class="site-category-card__media" style="background-image: url('<?php echo htmlspecialchars($category_url_prefix . '/images/table.jpg', ENT_QUOTES, 'UTF-8'); ?>');" aria-hidden="true"></span>
                    <span class="site-category-card__gradient" aria-hidden="true"></span>
                    <span class="site-category-card__label">Kitchen &amp; Dining <ion-icon name="arrow-forward-outline"></ion-icon></span>
                </a>
                <a class="site-category-card" href="categorywise.php?category=stool">
                    <span class="site-category-card__media" style="background-image: url('<?php echo htmlspecialchars($category_url_prefix . '/images/chair.jpg', ENT_QUOTES, 'UTF-8'); ?>');" aria-hidden="true"></span>
                    <span class="site-category-card__gradient" aria-hidden="true"></span>
                    <span class="site-category-card__label">Chair <ion-icon name="arrow-forward-outline"></ion-icon></span>
                </a>
            </div>
        </div>
    </section>

    <?php include_once("display.php") ?>

</main>
