<?php
/**
 * Dynamic footer links — categories from DB; Products/Services use real routes (search, categorywise, mailto, sitemap).
 */
$footer_db = @mysqli_connect('localhost:3307', 'root', '', 'project');
$footer_categories = [];
if ($footer_db) {
    $fcq = mysqli_query($footer_db, 'SELECT category_name FROM category ORDER BY category_name ASC');
    if ($fcq) {
        while ($fc_row = mysqli_fetch_assoc($fcq)) {
            $footer_categories[] = $fc_row['category_name'];
        }
    }
    mysqli_close($footer_db);
}

$footer_popular_order = ['sofa', 'WardDrope', 'stool', 'bed'];
$footer_category_labels = [
    'sofa' => "Sofas",
    'WardDrope' => 'Wardrobes',
    'stool' => "Tables",
    'bed' => 'Beds',
    'diningTable' => 'Kitchen & dining',
];

$footer_product_links = [
    ['href' => 'categorywise.php?category=diningTable', 'label' => 'Dining table'],
    ['href' => 'search.php?search=' . rawurlencode('shoe cabinet'), 'label' => 'Shoe cabinet'],
    ['href' => 'search.php?search=' . rawurlencode('bookcase'), 'label' => 'Bookcase'],
    ['href' => 'index.php?search=' . rawurlencode('center table'), 'label' => 'Center table'],
];

$footer_service_links = [
    ['href' => 'categorywise.php?category=sofa', 'label' => 'Prices drop'],
    ['href' => 'index.php', 'label' => 'New products'],
    ['href' => 'categorywise.php?category=bed', 'label' => 'Best sales'],
    ['href' => 'about.php', 'label' => 'About us'],
];
?>

<!-- <footer style="margin-top: 100px; padding-top: 40px; border-top: 1px solid #e5e7eb;"> -->
    <!-- <style>
      .footer-nav .container {
        display: flex !important;
        flex-wrap: wrap !important;
        gap: 30px !important;
        justify-content: space-between !important;
      }
      .footer-nav-list {
        min-width: 0 !important; 
        width: auto !important; 
        flex: 1 1 160px !important;
        display: block !important; 
        margin-bottom: 30px !important;
      }
      .footer-nav-list.brand-col {
        flex: 0 0 280px !important;
        max-width: 280px !important;
      }
      @media (max-width: 768px) {
        .footer-nav-list.brand-col {
          flex: 1 1 100% !important;
          max-width: 100% !important;
        }
      }
    </style> -->
    <footer class="premium-footer">
 <style>
footer{
    margin-top:100px;
    padding-top:40px;

   background:
linear-gradient(
    135deg,
    #0f172a 0%,
    #111827 25%,
    #1e293b 50%,
    #0f172a 100%
);

background-attachment: fixed;

    border-top:4px solid #c9a227;
    box-shadow:0 -10px 30px rgba(0,0,0,0.25);
    position:relative;
    overflow:hidden;
}

footer::before{
    content:"";
    position:absolute;
    top:0;
    left:0;
    width:100%;
    height:1px;

    background:linear-gradient(
        90deg,
        transparent,
        rgba(201,162,39,0.8),
        transparent
    );
}

footer::after{
    content:"";
    position:absolute;
    top:-150px;
    right:-150px;
    width:300px;
    height:300px;
    border-radius:50%;

    background:rgba(201,162,39,0.05);
    filter:blur(50px);
    pointer-events:none;
}

.footer-nav{
    padding:30px 0;
    position:relative;
    z-index:2;
}

.footer-nav .container{
    display:flex !important;
    flex-wrap:wrap !important;
    gap:30px !important;
    justify-content:space-between !important;
}

.footer-nav-list{
    min-width:0 !important;
    width:auto !important;
    flex:1 1 160px !important;
    display:block !important;
    margin-bottom:30px !important;
}

.footer-nav-list.brand-col{
    flex:0 0 280px !important;
    max-width:280px !important;
}

.nav-title{
    color:#c9a227 !important;
    font-size:18px;
    font-weight:700;
    margin-bottom:18px;
    letter-spacing:1px;
    text-transform:uppercase;
    text-shadow:0 0 8px rgba(201,162,39,0.15);
}

.footer-nav-link{
    color:#d6d6d6 !important;
    transition:all .3s ease;
}

.footer-nav-link:hover{
    color:#d4b54c !important;
    transform:translateX(3px);
}

.footer-nav-item a{
    text-decoration:none;
}

.footer-nav-item p{
    margin:0;
}

.brand-col h2{
    color:#ffffff !important;
}

.brand-col strong{
    color:#c9a227;
}

.social-link{
    margin-top:20px !important;
}

.social-link a{
    width:42px;
    height:42px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:rgba(255,255,255,0.08);
    border-radius:50%;
    color:#ffffff !important;
    transition:all .3s ease;
}

.social-link a:hover{
    background:#c9a227;
    color:#111111 !important;
    transform:translateY(-4px);
}

.icon-box{
    color:#c9a227;
    font-size:20px;
}

.footer-nav-item.flex{
    display:flex;
    align-items:flex-start;
    gap:10px;
}

address.content{
    color:#d6d6d6;
    font-style:normal;
}

.copyright{
    text-align:center;
    color:#bdbdbd;
    border-top:1px solid rgba(255,255,255,0.08);
    padding:20px 0;
    margin:0;
    position:relative;
    z-index:2;
}

.copyright:hover{
    color:#d4b54c;
}

@media (max-width:768px){

    .footer-nav-list.brand-col{
        flex:1 1 100% !important;
        max-width:100% !important;
    }

    .footer-nav .container{
        gap:20px !important;
    }
}
</style>
    <div class="footer-nav">

      <div class="container">

        <!-- BRAND INFO COLUMN -->
        <ul class="footer-nav-list brand-col">
          <li class="footer-nav-item">
            <h2 class="nav-title" style="font-family: 'Playfair Display', Georgia, serif; font-size: 24px; text-transform: none; color: #fff; margin-bottom: 12px; letter-spacing: 0;">FurniCart</h2>
          </li>
          <li class="footer-nav-item">
            <p class="footer-nav-link" style="line-height: 1.6; text-transform: none; padding-right: 20px; white-space: normal; width: auto;">
              <strong>Royal Furniture</strong><br><br>
              Premium quality wooden furniture crafted to fit beautifully into your modern living spaces.
            </p>
          </li>
          <li>
          <ul class="social-link" style="margin-top: 20px; display: flex; gap: 10px;">
            <li class="footer-nav-item">
                <a href="https://www.facebook.com" target="_blank"
                  class="footer-nav-link" style="font-size:22px;">
                    <ion-icon name="logo-facebook"></ion-icon>
                </a>
            </li>

            <li class="footer-nav-item">
                <a href="https://www.instagram.com" target="_blank"
                  class="footer-nav-link" style="font-size:22px;">
                    <ion-icon name="logo-instagram"></ion-icon>
                </a>
            </li>

            <li class="footer-nav-item">
                <a href="https://www.pinterest.com" target="_blank"
                  class="footer-nav-link" style="font-size:22px;">
                    <ion-icon name="logo-pinterest"></ion-icon>
                </a>
            </li>
          </ul>
          </li>
        </ul>

        <ul class="footer-nav-list">

          <li class="footer-nav-item">
            <h2 class="nav-title">Popular Categories</h2>
          </li>
          <?php
          foreach ($footer_popular_order as $cat_key) {
              if (!in_array($cat_key, $footer_categories, true)) {
                  continue;
              }
              $label = $footer_category_labels[$cat_key] ?? $cat_key;
              $href = 'categorywise.php?category=' . rawurlencode($cat_key);
              ?>
          <li class="footer-nav-item">
            <a href="<?php echo htmlspecialchars($href, ENT_QUOTES, 'UTF-8'); ?>" class="menu-title text-decoration-none"><p class="footer-nav-link"><?php echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8'); ?></p></a>
          </li>
              <?php
          }
          ?>

        </ul>

        <ul class="footer-nav-list">

          <li class="footer-nav-item">
            <h2 class="nav-title">Products</h2>
          </li>
          <?php foreach ($footer_product_links as $plink) : ?>
          <li class="footer-nav-item">
            <a href="<?php echo htmlspecialchars($plink['href'], ENT_QUOTES, 'UTF-8'); ?>" class="menu-title text-decoration-none"><p class="footer-nav-link"><?php echo htmlspecialchars($plink['label'], ENT_QUOTES, 'UTF-8'); ?></p></a>
          </li>
          <?php endforeach; ?>

        </ul>


        <ul class="footer-nav-list">

          <li class="footer-nav-item">
            <h2 class="nav-title">Services</h2>
          </li>
          <?php foreach ($footer_service_links as $slink) : ?>
          <li class="footer-nav-item">
            <a href="<?php echo htmlspecialchars($slink['href'], ENT_QUOTES, 'UTF-8'); ?>" class="menu-title text-decoration-none"<?php echo strncmp($slink['href'], 'mailto:', 7) === 0 ? ' rel="noopener"' : ''; ?>><p class="footer-nav-link"><?php echo htmlspecialchars($slink['label'], ENT_QUOTES, 'UTF-8'); ?></p></a>
          </li>
          <?php endforeach; ?>

        </ul>

        <ul class="footer-nav-list">

          <li class="footer-nav-item">
            <h2 class="nav-title">Contact</h2>
          </li>

          <li class="footer-nav-item flex">
            <div class="icon-box">
              <ion-icon name="location-outline"></ion-icon>
            </div>

            <address class="content footer-nav-link">
             Thomas Power E-202 Ahmedabad Gujarat.
            </address>
          </li>

          <li class="footer-nav-item flex">
            <div class="icon-box">
              <ion-icon name="call-outline"></ion-icon>
            </div>

            <p class="footer-nav-link">(9302345678)</p>
          </li>

          <li class="footer-nav-item flex">
            <div class="icon-box">
              <ion-icon name="mail-outline"></ion-icon>
            </div>

            <p class="footer-nav-link">FurniCartfurniture@gmail.com</p>
          </li>

        </ul>

      </div>

    </div>

  

      <div class="container">

        

        <p class="copyright">
          Copyright &copy; FurniCart all rights reserved.
        </p>

      </div>

   

  </footer>
  

  <script src="./assets/js/script.js"></script>

  <?php if (!empty($auth_registration_toast ?? '')): ?>
  <link rel="stylesheet" href="./login/auth-shared.css">
  <script src="./login/auth-common.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      if (window.AuthToast) {
        AuthToast.show('success', <?php echo json_encode($auth_registration_toast, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>);
      }
    });
  </script>
  <?php endif; ?>

  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
 
</body>

</html>