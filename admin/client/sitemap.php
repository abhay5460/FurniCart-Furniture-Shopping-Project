<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$page_title = 'Sitemap';
include_once __DIR__ . '/header.php';
?>
<main class="container" style="padding: 2rem 1rem 4rem; max-width: 720px;">
    <h1 style="font-family: 'Playfair Display', Georgia, serif; font-size: 1.75rem; margin-bottom: 1rem;">Sitemap</h1>
    <p style="color: #64748b; margin-bottom: 1.5rem;">Quick links across FurniCart.</p>
    <ul style="list-style: none; padding: 0; margin: 0; line-height: 2;">
        <li><a href="index.php">Home</a></li>
        <li><a href="display.php">Browse all products</a></li>
        <li><a href="search.php">Search</a></li>
        <li><a href="cart.php">Cart</a></li>
        <li><a href="favorites.php">Wishlist</a></li>
        <li><a href="login/login-user.php">Sign in</a></li>
    </ul>
    <h2 style="font-size: 1.1rem; margin: 2rem 0 0.75rem;">Categories</h2>
    <ul style="list-style: none; padding: 0; margin: 0; line-height: 2;">
        <?php
        $sm = @mysqli_connect('localhost:3307', 'root', '', 'project');
        if ($sm) {
            $rq = mysqli_query($sm, 'SELECT category_name FROM category ORDER BY category_name ASC');
            if ($rq) {
                while ($cr = mysqli_fetch_assoc($rq)) {
                    $cn = $cr['category_name'];
                    $href = 'categorywise.php?category=' . rawurlencode($cn);
                    echo '<li><a href="' . htmlspecialchars($href, ENT_QUOTES, 'UTF-8') . '">' . htmlspecialchars($cn, ENT_QUOTES, 'UTF-8') . '</a></li>';
                }
            }
            mysqli_close($sm);
        }
        ?>
    </ul>
</main>
<?php include_once __DIR__ . '/footer.php'; ?>
