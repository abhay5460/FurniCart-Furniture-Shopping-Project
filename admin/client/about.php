
<?php
$page_title = "About Us";
include 'header.php';
?>

<style>
.about-page{
    background:#f8f6f3;
    padding-bottom:60px;
}

/* HERO */
.about-hero{
    position:relative;
    height:550px;
    background:url('images/new_chair (1).jpg') center center/cover no-repeat;
    display:flex;
    align-items:center;
    justify-content:center;
    text-align:center;
    overflow:hidden;
}

.about-hero::before{
    content:'';
    position:absolute;
    inset:0;
    background:rgba(0,0,0,.55);
}

.about-hero-content{
    position:relative;
    z-index:2;
    max-width:900px;
    padding:20px;
    color:#fff;
}

.about-hero-content h1{
    font-size:65px;
    margin-bottom:20px;
    font-weight:700;
    letter-spacing:2px;
}

.about-hero-content p{
    font-size:20px;
    line-height:1.8;
}

.about-container{
    max-width:1300px;
    margin:auto;
    padding:80px 25px;
}

/* STORY */

.about-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:60px;
    align-items:center;
    margin-bottom:100px;
}

.about-content h2{
    font-size:42px;
    color:#222;
    margin-bottom:25px;
}

.about-content p{
    color:#666;
    font-size:17px;
    line-height:1.9;
    margin-bottom:20px;
}

.about-image img{
    width:100%;
    border-radius:20px;
    box-shadow:0 20px 50px rgba(0,0,0,.12);
    transition:.4s;
}

.about-image img:hover{
    transform:scale(1.03);
}

/* STATS */

.stats-grid{
    display:grid;
    grid-template-columns:repeat(4,1fr);
    gap:25px;
    margin-bottom:100px;
}

.stat-card{
    background:#fff;
    padding:35px;
    text-align:center;
    border-radius:20px;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.stat-card h3{
    color:#8b5e3c;
    font-size:40px;
    margin-bottom:10px;
}

.stat-card p{
    color:#666;
}

/* FEATURES */

.section-title{
    text-align:center;
    font-size:42px;
    color:#222;
    margin-bottom:50px;
}

.about-features{
    display:grid;
    grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
    gap:25px;
    margin-bottom:100px;
}

.feature-box{
    background:#fff;
    padding:40px 30px;
    border-radius:20px;
    text-align:center;
    transition:.4s;
    box-shadow:0 10px 25px rgba(0,0,0,.08);
}

.feature-box:hover{
    transform:translateY(-10px);
}

.feature-box ion-icon{
    font-size:55px;
    color:#8b5e3c;
    margin-bottom:15px;
}

.feature-box h3{
    margin-bottom:12px;
    color:#222;
}

.feature-box p{
    color:#666;
    line-height:1.8;
}

/* MISSION */

.mission-section{
    background:#fff;
    border-radius:25px;
    padding:70px;
    box-shadow:0 10px 30px rgba(0,0,0,.08);
    margin-bottom:100px;
}

.mission-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:50px;
}

.mission-box h3{
    color:#8b5e3c;
    font-size:30px;
    margin-bottom:15px;
}

.mission-box p{
    color:#666;
    line-height:1.9;
}

/* CTA */

.about-cta{
    text-align:center;
    background:#2c241d;
    color:#fff;
    padding:70px 30px;
    border-radius:25px;
}

.about-cta h2{
    font-size:42px;
    margin-bottom:15px;
}

.about-cta p{
    font-size:18px;
    margin-bottom:30px;
}

.about-btn{
    display:inline-block;
    padding:14px 35px;
    background:#8b5e3c;
    color:#fff;
    text-decoration:none;
    border-radius:50px;
    transition:.3s;
}

.about-btn:hover{
    background:#6d462a;
}

/* RESPONSIVE */

@media(max-width:992px){

    .about-grid,
    .mission-grid{
        grid-template-columns:1fr;
    }

    .stats-grid{
        grid-template-columns:repeat(2,1fr);
    }

    .about-hero-content h1{
        font-size:48px;
    }
}

@media(max-width:576px){

    .about-hero{
        height:420px;
    }

    .about-hero-content h1{
        font-size:36px;
    }

    .stats-grid{
        grid-template-columns:1fr;
    }

    .mission-section{
        padding:35px;
    }
}
</style>

<div class="about-page">

    <section class="about-hero">
        <div class="about-hero-content">
            <h1>About FurniCart</h1>
            <p>
                Premium furniture crafted with elegance, comfort,
                and timeless design to transform every house into a home.
            </p>
        </div>
    </section>

    <div class="about-container">

        <!-- STORY -->
        <div class="about-grid">

            <div class="about-content">
                <h2>Our Story</h2>

                <p>
                    FurniCart was created with a passion for delivering
                    stylish, durable, and affordable furniture for modern
                    homes. We believe every home deserves furniture that
                    reflects comfort, functionality, and personality.
                </p>

                <p>
                    From luxurious sofas and elegant dining tables to
                    premium beds and wardrobes, every product is selected
                    with quality and craftsmanship in mind.
                </p>

                <p>
                    Our goal is to help customers create beautiful living
                    spaces through exceptional furniture and outstanding
                    service.
                </p>
            </div>

            <div class="about-image">
                <img src="images/new.jpg" alt="FurniCart Furniture">
            </div>

        </div>

        <!-- STATS -->
        <div class="stats-grid">

            <div class="stat-card">
                <h3>10K+</h3>
                <p>Happy Customers</p>
            </div>

            <div class="stat-card">
                <h3>500+</h3>
                <p>Furniture Designs</p>
            </div>

            <div class="stat-card">
                <h3>15+</h3>
                <p>Years Experience</p>
            </div>

            <div class="stat-card">
                <h3>100%</h3>
                <p>Quality Assurance</p>
            </div>

        </div>

        <!-- FEATURES -->
        <h2 class="section-title">Why Choose FurniCart?</h2>

        <div class="about-features">

            <div class="feature-box">
                <ion-icon name="diamond-outline"></ion-icon>
                <h3>Premium Quality</h3>
                <p>Expertly crafted furniture using high-quality materials.</p>
            </div>

            <div class="feature-box">
                <ion-icon name="car-outline"></ion-icon>
                <h3>Fast Delivery</h3>
                <p>Reliable and secure delivery directly to your doorstep.</p>
            </div>

            <div class="feature-box">
                <ion-icon name="shield-checkmark-outline"></ion-icon>
                <h3>Trusted Service</h3>
                <p>Dedicated support focused on customer satisfaction.</p>
            </div>

            <div class="feature-box">
                <ion-icon name="home-outline"></ion-icon>
                <h3>Modern Designs</h3>
                <p>Contemporary furniture designed for modern lifestyles.</p>
            </div>

        </div>

        <!-- MISSION -->
        <div class="mission-section">

            <div class="mission-grid">

                <div class="mission-box">
                    <h3>Our Mission</h3>
                    <p>
                        To provide premium furniture that combines
                        craftsmanship, comfort, affordability, and
                        innovation for every home.
                    </p>
                </div>

                <div class="mission-box">
                    <h3>Our Vision</h3>
                    <p>
                        To become the most trusted furniture destination
                        by offering exceptional quality, modern designs,
                        and outstanding customer experiences.
                    </p>
                </div>

            </div>

        </div>

        <!-- CTA -->
        <div class="about-cta">
            <h2>Create Your Dream Home Today</h2>
            <p>
                Explore our premium collection of furniture designed to
                bring beauty, comfort, and functionality to your space.
            </p>

            <a href="index.php" class="about-btn">
                Shop Now
            </a>
        </div>

    </div>

</div>

<?php include 'footer.php'; ?>
```
