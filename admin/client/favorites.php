<?php include_once("header.php"); ?>

<html>

<head>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/product-cards.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>

<body>
    <div class="container pb-5">
        <h2 class="mt-4 mb-3">Wishlist</h2>
        <p class="text-muted mb-4" style="font-family: Inter, system-ui, sans-serif; font-size: 0.95rem;">Items you’ve saved — same as across the shop.</p>

        <?php
        // Redirect guests to login
        if (empty($_SESSION['user_id'])) {
            echo '<div class="col-12"><p class="text-muted mb-0" style="font-family: Inter, system-ui, sans-serif;">Please <a href="login/login-user.php">log in</a> to view your wishlist.</p></div>';
        } else {
            $user_id = (int) $_SESSION['user_id'];
            $cn = mysqli_connect("localhost:3307", "root", "", "project");

            $sql = "SELECT p.product_id, p.product_name, p.product_price, p.product_size,
                           MIN(pi.product_img) AS product_img, c.category_name
                    FROM liked_pro l
                    INNER JOIN product p ON l.product_id = p.product_id
                    INNER JOIN category c ON p.category_id = c.category_id
                    INNER JOIN product_image pi ON p.product_id = pi.product_id
                    WHERE l.user_id = $user_id
                    GROUP BY p.product_id, p.product_name, p.product_price, p.product_size, c.category_name";

            $result = mysqli_query($cn, $sql);
        ?>
        <div class="row">
            <?php
            if ($result && mysqli_num_rows($result) > 0) {
                while ($row = mysqli_fetch_array($result)) {
                    $product_id = (int) $row['product_id'];
                    $product_name = $row['product_name'];
                    $category_name = $row['category_name'];
                    $product_price = $row['product_price'];
                    $product_size = $row['product_size'];
                    $product_img = $row['product_img'];
                    ?>
                    <div class="col-sm-6 col-md-4 col-lg-3">
                        <article class="product-card">
                            <div class="product-card__media">
                                <span class="product-card__badge" aria-hidden="true"></span>
                                <a class="product-card__img-link" href="product_details.php?id=<?php echo $product_id; ?>">
                                    <img class="product-card__img card-img"
                                         src="<?php echo htmlspecialchars("../images/$product_img", ENT_QUOTES, 'UTF-8'); ?>"
                                         width="100" height="300" alt="<?php echo htmlspecialchars((string) $product_name, ENT_QUOTES, 'UTF-8'); ?>">
                                </a>
                                <div class="product-card__wish">
                                    <a href="remove_from_favorites.php?id=<?php echo $product_id; ?>"
                                       class="product-card__wish-link"
                                       aria-label="Remove from wishlist">
                                        <span class="product-card__wish-btn action-btn liked" role="button">
                                            <ion-icon name="heart" aria-hidden="true"></ion-icon>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <div class="product-card__body">
                                <span class="product-card__category"><?php echo htmlspecialchars((string) $category_name, ENT_QUOTES, 'UTF-8'); ?></span>
                                <h3 class="product-card__title"><?php echo htmlspecialchars((string) $product_name, ENT_QUOTES, 'UTF-8'); ?></h3>
                                <p class="product-card__size"><?php echo htmlspecialchars((string) $product_size, ENT_QUOTES, 'UTF-8'); ?></p>
                                <div class="product-card__footer">
                                    <span class="product-card__price">₹<?php echo htmlspecialchars((string) $product_price, ENT_QUOTES, 'UTF-8'); ?></span>
                                    <a href="add_to_cart.php?id=<?php echo $product_id; ?>" class="product-card__cart-btn">
                                        <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                                        Add to Cart
                                    </a>
                                </div>
                            </div>
                        </article>
                    </div>
                    <?php
                }
                mysqli_close($cn);
            } else {
                mysqli_close($cn);
                ?>
                <div class="col-12">
                    <p class="text-muted mb-0" style="font-family: Inter, system-ui, sans-serif;">You haven’t added any items to your wishlist yet. <a href="index.php">Browse the shop</a>.</p>
                </div>
                <?php
            }
            ?>
        </div>
        <?php } ?>
    </div>

</body>

</html>

<?php include_once("footer.php"); ?>
