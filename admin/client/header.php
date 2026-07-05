<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$client_logged_in = !empty($_SESSION['email']);
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?php echo isset($page_title) ? htmlspecialchars((string) $page_title, ENT_QUOTES, 'UTF-8') . ' · ' : ''; ?>FurniCart</title>

  <!-- <link rel="shortcut icon" href="./assets/images/logo/favicon.ico" type="image/x-icon"> -->

  <link rel="stylesheet" href="./assets/css/style-prefix.css">
  <link rel="stylesheet" href="./assets/css/site-editorial.css">

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">

</head>

<body class="site-body">


  <div class="overlay" data-overlay></div>

  <div id="site-announcement" class="site-announcement" hidden>
    <div class="site-announcement__inner">
      <p class="site-announcement__text">Free delivery across world on orders above ₹30,000 — Crafted to elevate every home.</p>
      <button type="button" class="site-announcement__close" aria-label="Close promotion">&times;</button>
    </div>
  </div>
  <script>
  (function () {
    try {
      var k = 'woodcraft_announcement_dismissed';
      var bar = document.getElementById('site-announcement');
      if (!bar || sessionStorage.getItem(k)) return;
      bar.hidden = false;
      var btn = bar.querySelector('.site-announcement__close');
      if (btn) btn.addEventListener('click', function () {
        sessionStorage.setItem(k, '1');
        bar.remove();
      });
    } catch (e) {}
  })();
  </script>

  <header class="site-header">

    <div class="site-header__brand-row">
      <div class="container site-header__brand-grid">

        <button type="button" class="site-header__hamburger action-btn" data-mobile-menu-open-btn aria-label="Open menu">
          <ion-icon name="menu-outline"></ion-icon>
        </button>

        <div class="site-header__tools site-header__tools--left">
          <form class="site-header__search-form" action="search.php" method="get">
            <input type="search" name="search" class="site-header__search-input search-field" placeholder="Search…" autocomplete="off">
            <button class="site-header__search-submit search-btn" type="submit" aria-label="Search">
              <ion-icon name="search-outline"></ion-icon>
            </button>
          </form>

          <a href="favorites.php" id="favoritesLink" class="site-header__icon-link" aria-label="Wishlist">
            <ion-icon name="heart-outline"></ion-icon>
            <?php
            $conn = mysqli_connect("localhost:3307", "root", "", "project");
            $liked_count = 0;
            if ($conn && !empty($_SESSION['user_id'])) {
                $uid = (int) $_SESSION['user_id'];
                $liked_query = "SELECT COUNT(*) as liked_count FROM liked_pro WHERE user_id = $uid";
                $liked_result = mysqli_query($conn, $liked_query);
                if ($liked_result && $row = mysqli_fetch_assoc($liked_result)) {
                    $liked_count = $row['liked_count'];
                }
            }
            echo "<span class='count' id='likedCount'>$liked_count</span>";
            ?>
          </a>

          <a href="cart.php" id="cartLink" class="site-header__icon-link" aria-label="Cart">
            <ion-icon name="bag-handle-outline"></ion-icon>
            <?php
            $itemCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;
            echo "<span class='count' id='cartCount'>$itemCount</span>";
            ?>
          </a>
        </div>

        <a href="index.php" class="site-header__brand-center">
          <span class="site-header__brand-name">FurniCart</span>
          <span class="site-header__brand-tagline">Royal Furniture</span>
        </a>

        <div class="site-header__tools site-header__tools--right">
          <?php if ($client_logged_in) : ?>
          <a href="profile.php" class="site-header__profile" aria-label="My account" title="My account">
            <ion-icon name="person-circle-outline"></ion-icon>
          </a>
          <?php else : ?>
          <a href="login/login-user.php" class="site-header__signin">Sign In</a>
          <?php endif; ?>
        </div>

      </div>
    </div>

    <nav class="desktop-navigation-menu site-desktop-nav" aria-label="Main">
      <div class="container">
        <ul class="desktop-menu-category-list">
          <li class="menu-category">
            <a href="index.php" class="menu-title">Home</a>
          </li>
          <li class="menu-category">
            <a href="about.php" class="menu-title">About Us</a>
          </li>
          <li class="menu-category">
            <a href="categorywise.php?category=sofa" class="menu-title">sofa & sitting</a>
          </li>
          <li class="menu-category">
            <a href="categorywise.php?category=WardDrope" class="menu-title ">Wardrobes</a>
          </li>
          <li class="menu-category">
            <a href="categorywise.php?category=bed" class="menu-title">Bed</a>
          </li>
          <li class="menu-category">
            <a href="categorywise.php?category=diningTable" class="menu-title">Kitchen & Dining</a>
          </li>
          <li class="menu-category">
            <a href="categorywise.php?category=stool" class="menu-title">Chair</a>
          </li>
        </ul>
      </div>
    </nav>

    <div class="mobile-bottom-navigation site-mobile-bottom-nav--legacy">

      <button class="action-btn" data-mobile-menu-open-btn>
        <ion-icon name="menu-outline"></ion-icon>
      </button>

      <button class="action-btn">
        <ion-icon name="bag-handle-outline"></ion-icon>
        <span class="count">0</span>
      </button>

      <button class="action-btn">
        <ion-icon name="home-outline"></ion-icon>
      </button>

      <button class="action-btn">
        <ion-icon name="heart-outline"></ion-icon>
        <span class="count">0</span>
      </button>

      <button class="action-btn" data-mobile-menu-open-btn>
        <ion-icon name="grid-outline"></ion-icon>
      </button>

    </div>

    <nav class="mobile-navigation-menu  has-scrollbar" data-mobile-menu>

      <div class="menu-top">
        <h2 class="menu-title">Menu</h2>

        <button class="menu-close-btn" data-mobile-menu-close-btn>
          <ion-icon name="close-outline"></ion-icon>
        </button>
      </div>

      <ul class="mobile-menu-category-list site-mobile-flat-nav">

        <li class="menu-category">
          <a href="index.php" class="menu-title">Home</a>
        </li>

        <li class="menu-category">
            <a href="about.php" class="menu-title">About Us</a>
        </li>

        <li class="menu-category">
          <a href="categorywise.php?category=sofa" class="menu-title">sofa & sitting</a>
        </li>

        <li class="menu-category">
          <a href="categorywise.php?category=WardDrope" class="menu-title">Wardrobes</a>
        </li>

        <li class="menu-category">
          <a href="categorywise.php?category=bed" class="menu-title">Bed</a>
        </li>

        <li class="menu-category">
          <a href="categorywise.php?category=diningTable" class="menu-title">Kitchen & Dining</a>
        </li>

        <li class="menu-category">
          <a href="categorywise.php?category=stool" class="menu-title">Chair</a>
        </li>
      
        <?php if ($client_logged_in) : ?>
        <li class="menu-category">
          <a href="profile.php" class="menu-title">My account</a>
        </li>
        <li class="menu-category">
          <a href="login/logout-user.php" class="menu-title">Sign out</a>
        </li>
        <?php endif; ?>

      </ul>

    </nav>

  </header>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.site-desktop-nav a.menu-title').forEach(function (a) {
      var href = a.getAttribute('href');
      if (!href || href === '#') return;
      try {
        var abs = new URL(href, window.location.href);
        if (abs.pathname === window.location.pathname && abs.search === window.location.search) {
          a.classList.add('is-active');
        }
      } catch (e) {}
    });
  });
  </script>
