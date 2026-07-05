<?php include_once("header.php"); ?>

<html>

<head>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="./assets/css/product-cards.css">

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL" crossorigin="anonymous"></script>
</head>

<body>
    <div class="container">
        <?php
        $en = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_error($en));

        // Check if a category is set in the URL, default to "sofa" if not set
        $category_name = isset($_GET['category']) ? $_GET['category'] : "sofa";

        $sql = "SELECT p.product_id, p.product_name, c.category_name, p.product_price, pi.product_img , p.product_size, p.product_quantity
                FROM product p 
                INNER JOIN category c ON p.category_id = c.category_id
                INNER JOIN product_image pi ON p.product_id = pi.product_id
                WHERE c.category_name = '$category_name'";

        $result = mysqli_query($en, $sql);

        // Display the category name
        echo '<h2 class="mt-4">' . strtoupper($category_name) . '</h2>';
        echo '<div class="row">';

        while ($row = mysqli_fetch_array($result)) {

            $product_id = $row['product_id'];
            $product_name = $row['product_name'];
            $product_price = $row['product_price'];
            $product_img = $row['product_img'];
            $product_size = $row['product_size'];
            $product_quantity = (int)$row['product_quantity'];
            $is_out_of_stock = $product_quantity <= 0;

            // Display product information in cards
        ?>
            <div class="col-sm-6 col-md-4 col-lg-3">
                <article class="product-card">
                    <div class="product-card__media">
                        <a class="product-card__img-link" href="product_details.php?id=<?php echo $product_id; ?>">
                            <img class="product-card__img card-img" src="<?php echo "../images/$product_img"; ?>" width="100" height="300" alt="" style="<?php echo $is_out_of_stock ? 'filter:grayscale(40%);' : ''; ?>">
                        </a>
                        <div class="product-card__wish">
                            <a href="add_to_favorites.php?id=<?php echo $product_id; ?>" class="product-card__wish-link">
                                <button type="button" class="product-card__wish-btn action-btn" id="favoriteBtn-<?php echo $product_id; ?>" onclick="toggleFavorite(<?php echo $product_id; ?>)">
                                    <ion-icon name="heart-outline" id="heartIcon-<?php echo $product_id; ?>"></ion-icon>
                                </button>
                            </a>
                        </div>
                    </div>
                    <div class="product-card__body">
                        <span class="product-card__category"><?php echo $row['category_name']; ?></span>
                        <h3 class="product-card__title"><?php echo $product_name; ?></h3>
                        <p class="product-card__size"><?php echo $product_size; ?></p>
                        <div class="product-card__footer">
                            <span class="product-card__price">₹<?php echo $product_price; ?></span>
                            <?php if ($is_out_of_stock): ?>
                                <span class="product-card__cart-btn" style="background:#cfcfd4;cursor:not-allowed;">Out of Stock</span>
                            <?php else: ?>
                                <a href="add_to_cart.php?id=<?php echo $row['product_id']; ?>" class="product-card__cart-btn">
                                    <i class="fas fa-shopping-cart" aria-hidden="true"></i>
                                    Add to Cart
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
            </div>
        <?php
        }

        echo '</div>';

        // Close the database connection
        mysqli_close($en);
        ?>
    </div>
</body>

</html>

<?php include_once("footer.php"); ?>