<?php include_once("main.php") ?>
<html>

<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/product-cards.css">
</head>

<?php
// Establish the database connection at the very beginning
$en = mysqli_connect("localhost:3307", "root", "", "project");

// Check the connection
if (!$en) {
    die("Connection failed: " . mysqli_connect_error());
}

// Fetch wishlist count for the logged-in user only
$wishlist_count = 0;
if (!empty($_SESSION['user_id'])) {
    $uid = (int) $_SESSION['user_id'];
    $favorite_count_query = "SELECT COUNT(*) as wishlist_count FROM liked_pro WHERE user_id = $uid";
    $favorite_count_result = mysqli_query($en, $favorite_count_query);
    if ($favorite_count_result && $row = mysqli_fetch_assoc($favorite_count_result)) {
        $wishlist_count = $row['wishlist_count'];
    }
}

// Pagination setup
$products_per_page = 8;  // Number of products per page
if (isset($_GET['page']) && is_numeric($_GET['page'])) {
    $current_page = (int)$_GET['page'];
} else {
    $current_page = 1;
}
$offset = ($current_page - 1) * $products_per_page;

// Get the total number of products
$total_query = "SELECT COUNT(*) as total_products FROM product";
$total_result = mysqli_query($en, $total_query);
$total_row = mysqli_fetch_assoc($total_result);
$total_products = $total_row['total_products'];

// Calculate the total number of pages
$total_pages = ceil($total_products / $products_per_page);

// Retrieve products for the current page
$sql = "SELECT p.product_id, p.product_name, p.product_price, pi.product_img, p.product_size, p.product_quantity
        FROM product p
        JOIN product_image pi ON p.product_id = pi.product_id
        LIMIT $offset, $products_per_page";
$result = mysqli_query($en, $sql);

// Fetch this user's liked product IDs for heart-icon highlighting
$favorite_products = array();
if (!empty($_SESSION['user_id'])) {
    $uid = (int) $_SESSION['user_id'];
    $favorite_query = "SELECT product_id FROM liked_pro WHERE user_id = $uid";
    $favorite_result = mysqli_query($en, $favorite_query);
    if ($favorite_result && mysqli_num_rows($favorite_result) > 0) {
        while ($fav_row = mysqli_fetch_assoc($favorite_result)) {
            $favorite_products[] = $fav_row['product_id'];
        }
    }
}
?>

<body>
    <div class="container">
        <div class="row">
            <?php while ($row = mysqli_fetch_array($result)) {
                $product_id = $row['product_id'];
                $product_name = $row['product_name'];
                $product_price = $row['product_price'];
                $product_size = $row['product_size'];
                $product_img = $row['product_img'];
                $product_quantity = (int)$row['product_quantity'];
                $is_out_of_stock = $product_quantity <= 0;

                // Check if the product is in the favorites list
                $is_favorite = in_array($product_id, $favorite_products);
            ?>
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <article class="product-card">
                        <div class="product-card__media">
                            <a class="product-card__img-link" href="product_details.php?id=<?php echo $product_id; ?>">
                                <img class="product-card__img card-img" src="<?php echo "../images/$product_img"; ?>" width="100" height="300" alt="" style="<?php echo $is_out_of_stock ? 'filter:grayscale(40%);' : ''; ?>">
                            </a>
                            <div class="product-card__wish">
                                <a href="add_to_favorites.php?id=<?php echo $product_id; ?>" class="product-card__wish-link">
                                    <button type="button" class="product-card__wish-btn action-btn <?php if ($is_favorite) echo 'liked'; ?>" id="favoriteBtn-<?php echo $product_id; ?>" onclick="toggleFavorite(<?php echo $product_id; ?>)">
                                        <ion-icon name="heart-outline" id="heartIcon-<?php echo $product_id; ?>"></ion-icon>
                                    </button>
                                </a>
                            </div>
                        </div>
                        <div class="product-card__body">
                            <span class="product-card__category">Featured</span>
                            <h3 class="product-card__title"><?php echo $product_name; ?></h3>
                            <p class="product-card__size"><?php echo $product_size; ?></p>
                            <div class="product-card__footer">
                                <span class="product-card__price">₹<?php echo $product_price; ?></span>
                                <?php if ($is_out_of_stock): ?>
                                    <span class="product-card__cart-btn" style="background:#cfcfd4;cursor:not-allowed;">Out of Stock</span>
                                <?php else: ?>
                                    <a href="add_to_cart.php?id=<?php echo $product_id; ?>" class="product-card__cart-btn">
                                        <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                                        Add to Cart
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </article>
                </div>
            <?php } ?>
        </div>
        
        <!-- Pagination Controls -->
        <nav aria-label="Page navigation">
            <ul class="site-pagination">
                <?php if ($current_page > 1) { ?>
                    <li class="site-pagination__item">
                        <a class="site-pagination__link site-pagination__link--nav" href="?page=<?php echo $current_page - 1; ?>" aria-label="Previous">
                            <span aria-hidden="true">&laquo;</span>
                        </a>
                    </li>
                <?php } ?>

                <?php for ($i = 1; $i <= $total_pages; $i++) { ?>
                    <li class="site-pagination__item">
                        <a class="site-pagination__link <?php if ($i == $current_page) echo 'site-pagination__link--active'; ?>" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                    </li>
                <?php } ?>

                <?php if ($current_page < $total_pages) { ?>
                    <li class="site-pagination__item">
                        <a class="site-pagination__link site-pagination__link--nav" href="?page=<?php echo $current_page + 1; ?>" aria-label="Next">
                            <span aria-hidden="true">&raquo;</span>
                        </a>
                    </li>
                <?php } ?>
            </ul>
        </nav>
    </div>

    <script>
        // JavaScript function to toggle favorite
        function toggleFavorite(productId) {
            var icon = document.getElementById('heartIcon-' + productId);
            var btn = document.getElementById('favoriteBtn-' + productId);

            if (icon.classList.contains('liked')) {
                icon.classList.remove('liked');
                localStorage.removeItem('liked-' + productId);
            } else {
                icon.classList.add('liked');
                localStorage.setItem('liked-' + productId, 'true');
            }
        }

        // Restore liked state on page load
        window.onload = function() {
            var products = document.querySelectorAll('[id^="heartIcon-"]');
            products.forEach(function(product) {
                var productId = product.id.split('-')[1];
                var isLiked = localStorage.getItem('liked-' + productId);
                if (isLiked === 'true') {
                    product.classList.add('liked');
                }
            });
        };
    </script>
</body>

</html>
<?php include_once("footer.php") ?>
