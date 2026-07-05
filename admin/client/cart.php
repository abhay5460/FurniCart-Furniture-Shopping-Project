<?php
session_start();
$cn = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_connect_error($cn));
// Include database connection
include_once("db_connection.php");

// Initialize an empty array for cart items
$cart_items = [];

// Check if cart items are stored in the session
if (isset($_SESSION['cart'])) {
    $cart_items = $_SESSION['cart'];
}

// Check if a product ID is provided for removal
if (isset($_GET['remove_id'])) {
    $remove_id = $_GET['remove_id'];
    // Find the index of the item with the specified product ID in the cart array
    $index = array_search($remove_id, array_column($cart_items, 'product_id'));

    // If the item is found and its quantity is more than 1, decrement the quantity
    if ($index !== false && $cart_items[$index]['quantity'] > 1) {
        $cart_items[$index]['quantity']--;

        // Update the session variable
        $_SESSION['cart'] = $cart_items;
    } elseif ($index !== false && $cart_items[$index]['quantity'] == 1) {
        // If the quantity is 1, remove the entire item from the cart
        unset($cart_items[$index]);
        // Reindex the array after removing the item
        $cart_items = array_values($cart_items);
        // Update the session variable
        $_SESSION['cart'] = $cart_items;
    }
}

if (empty($_SESSION['cart'])) {
    unset($_SESSION['cart_coupon_applied'], $_SESSION['cart_coupon_code']);
}

// Validate coupon if applied
if (!empty($_SESSION['cart_coupon_applied']) && ($_SESSION['cart_coupon_code'] ?? '') === 'NEW10') {
    if (!isset($_SESSION['email'])) {
        unset($_SESSION['cart_coupon_applied'], $_SESSION['cart_coupon_code']);
    } else {
        $email = $_SESSION['email'];
        $stmt_user = $conn->prepare("SELECT user_id FROM users WHERE email = ?");
        $stmt_user->execute([$email]);
        $user_row = $stmt_user->fetch(PDO::FETCH_ASSOC);
        if ($user_row) {
            $user_id = $user_row['user_id'];
            $stmt_orders = $conn->prepare("SELECT count(*) as count FROM orders WHERE customer_id = ?");
            $stmt_orders->execute([$user_id]);
            $order_row = $stmt_orders->fetch(PDO::FETCH_ASSOC);
            if ($order_row && $order_row['count'] > 0) {
                unset($_SESSION['cart_coupon_applied'], $_SESSION['cart_coupon_code']);
            }
        }
    }
}
?>

<?php include_once("header.php") ?>

<link rel="stylesheet" href="./assets/css/cart-page.css">

<div class="cart-page__toast-host" id="cart-toast-host" aria-live="polite"></div>

<main class="cart-page">
  <div class="container cart-page__inner">
    <h1 class="cart-page__title">Cart</h1>

    <div class="cart-page__columns">
      <div class="cart-page__col cart-page__col--main">
        <?php
        $merch_subtotal = 0;
        $coupon_applied = !empty($_SESSION['cart_coupon_applied']) && ($_SESSION['cart_coupon_code'] ?? '') === 'NEW10';
        if (!empty($cart_items)) {
        ?>
        <div class="cart-page__table-wrap">
          <table class="cart-page__table">
            <thead>
              <tr>
                <th scope="col">Product</th>
                <th scope="col">Quantity</th>
                <th scope="col">Total</th>
                <th scope="col"></th>
              </tr>
            </thead>
            <tbody>
              <?php
              foreach ($cart_items as $item) {
                  $product_id = $item['product_id'];
                  $unit_price = isset($item['custom_price']) ? (float)$item['custom_price'] : (float)$item['product_price'];
                  $customization_id = isset($item['customization_id']) ? (int)$item['customization_id'] : 0;
                  $color = isset($item['customization_color']) ? $item['customization_color'] : "";
                  $size = isset($item['customization_size']) ? $item['customization_size'] : "";

                  if ($customization_id > 0 && ($color === "" || $size === "")) {
                      $query = "SELECT customization_color, customization_size FROM customization WHERE customization_id = " . $customization_id . " LIMIT 1";
                      $result = mysqli_query($cn, $query);
                      $customization = $result ? mysqli_fetch_assoc($result) : null;
                      if ($customization) {
                          $color = $customization['customization_color'];
                          $size = $customization['customization_size'];
                      }
                  }

                  // Accumulate raw base total only — GST is applied once in totals block
                  $merch_subtotal += $unit_price * $item['quantity'];

                  $form_id = 'cart-item-form-' . (int) $product_id;
                  $pid = (int) $product_id;
              ?>              <tr class="cart-item-row" data-cart-row data-product-id="<?php echo $pid; ?>" data-unit-price="<?php echo htmlspecialchars((string) $unit_price); ?>" data-price="<?php echo htmlspecialchars((string) $unit_price); ?>">
                <td class="cart-page__cell cart-page__cell--product">
                  <form id="<?php echo htmlspecialchars($form_id); ?>" method="post" action="" class="cart-page__row-form"></form>
                  <input type="hidden" form="<?php echo htmlspecialchars($form_id); ?>" name="product_id" value="<?php echo htmlspecialchars($item['product_id']); ?>" />

                  <div class="cart-page__product-visual">
                    <img class="cart-page__thumb" src="<?php echo "images/$item[product_img]"; ?>" alt="" width="50" height="60" />
                    <div class="cart-page__product-meta">
                      <input type="text" disabled class="cart-page__product-name" value="<?php echo htmlspecialchars($item['product_name']); ?>" name="product_name" form="<?php echo htmlspecialchars($form_id); ?>" />
                      <?php if ($customization_id > 0 && $color !== "" && $size !== ""): ?>
                        <div style="font-size:12px;color:#7a7a7a;font-style:italic;">Customized: <?php echo htmlspecialchars($color); ?> | <?php echo htmlspecialchars($size); ?></div>
                      <?php endif; ?>
                      <span class="cart-page__unit-price">₹<?php echo number_format($unit_price, 2); ?></span>
                    </div>
                  </div>

                  <div class="cart-page__visually-hidden">
                    <input type="text" disabled class="form-control" value="<?php echo htmlspecialchars((string)$unit_price); ?>" name="product_price" id="price-<?php echo $pid; ?>" form="<?php echo htmlspecialchars($form_id); ?>" />
                    <input type="text" disabled class="form-control" name="tex" id="tex-<?php echo $pid; ?>" value="12.5%" form="<?php echo htmlspecialchars($form_id); ?>" />
                    <input type="text" disabled class="form-control" name="total" value="<?php echo htmlspecialchars($color); ?>" id="total-color-<?php echo $pid; ?>" form="<?php echo htmlspecialchars($form_id); ?>" />
                    <input type="text" disabled class="form-control" name="total" value="<?php echo htmlspecialchars($size); ?>" id="total-size-<?php echo $pid; ?>" form="<?php echo htmlspecialchars($form_id); ?>" />
                  </div>
                </td>
                <td class="cart-page__cell cart-page__cell--qty">
                  <div class="cart-page__stepper" data-cart-stepper data-product-id="<?php echo $pid; ?>">
                    <button type="button" class="cart-page__stepper-btn" data-step="-1" aria-label="Decrease quantity">−</button>
                    <input type="number" min="1" class="cart-page__qty-input qty-input" value="<?php echo htmlspecialchars($item['quantity']); ?>" name="product_quantity" id="qty-<?php echo $pid; ?>" form="<?php echo htmlspecialchars($form_id); ?>" />
                    <button type="button" class="cart-page__stepper-btn" data-step="1" aria-label="Increase quantity">+</button>
                  </div>
                </td>
                <td class="cart-page__cell cart-page__cell--row-total">
                  <span class="row-total">₹<?php echo number_format($unit_price * $item['quantity'], 2); ?></span>
                </td>
                <td class="cart-page__cell cart-page__cell--remove">
                  <a href="?remove_id=<?php echo htmlspecialchars($item['product_id']); ?>" class="cart-page__remove" aria-label="Remove item">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true">
                      <path d="M3 6h18M8 6V4h8v2M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6M10 11v6M14 11v6"/>
                    </svg>
                  </a>
                </td> </td>
              </tr>
              <?php } ?>
            </tbody>
          </table>
          <div class="cart-page__coupon-row">
            <div class="cart-page__coupon-fields">
              <input type="text" class="cart-page__coupon-input" id="cart-coupon-input" placeholder="Coupon code" autocomplete="off" <?php echo $coupon_applied ? 'disabled' : ''; ?> />
              <button type="button" class="cart-page__btn cart-page__btn--dark" id="cart-coupon-apply" <?php echo $coupon_applied ? 'disabled' : ''; ?>>Apply coupon</button>
            </div>
            <button type="button" class="cart-page__coupon-remove<?php echo $coupon_applied ? '' : ' is-hidden'; ?>" id="cart-coupon-remove" aria-label="Remove applied coupon">Remove coupon</button>
          </div>
        </div>

        <div class="cart-page__actions">
          <a href="index.php">Continue Shopping</a>
          <a href="checkout.php">Check-Out</a>
        </div>

        <?php
            // All calculations from raw base price — GST applied once here
            $gst_amount       = round($merch_subtotal * 0.125, 2);
            $gross_total      = $merch_subtotal + $gst_amount;   // subtotal incl. GST
            $discount_amt     = 0.0;
            if ($coupon_applied) {
                $discount_amt = round($gross_total * 0.10, 2);
            }
            $total_before_delivery = max(0.0, round($gross_total - $discount_amt, 2));
            $delivery_charge  = ($gross_total >= 50000) ? 0.0 : 499.0;
            $final_total      = $total_before_delivery + $delivery_charge;
        } else {
            echo '<p class="cart-page__empty">Your cart is empty.</p>';
        }
        ?>
      </div>

      <?php if (!empty($cart_items)) { ?>
      <aside class="cart-page__col cart-page__col--aside" aria-labelledby="cart-totals-heading">
        <div class="cart-page__totals">
          <h2 class="cart-page__totals-title" id="cart-totals-heading">Cart totals</h2>
          <div class="cart-page__totals-divider"></div>
          
          <div class="cart-page__totals-row">
            <span>Price <span class="cart-page__totals-hint" style="font-size: 0.85em; color: #888;">(excl. GST)</span></span>
            <span id="cart-base-price">₹<?php echo htmlspecialchars(number_format($merch_subtotal, 2)); ?></span>
          </div>
          <div class="cart-page__totals-row">
            <span>GST <span class="cart-page__totals-hint" style="font-size: 0.85em; color: #888;">(12.5%)</span></span>
            <span id="cart-gst">₹<?php echo htmlspecialchars(number_format($gst_amount, 2)); ?></span>
          </div>
          <div class="cart-page__totals-divider"></div>

          <div class="cart-page__totals-row">
            <span>Subtotal <span class="cart-page__totals-hint" style="font-size: 0.85em; color: #888;">(incl. GST)</span></span>
            <span id="cart-subtotal">₹<?php echo htmlspecialchars(number_format($gross_total, 2)); ?></span>
          </div>
          <div class="cart-page__totals-row cart-page__totals-row--discount <?php echo $discount_amt > 0 ? '' : 'is-hidden'; ?>" id="cart-summary-discount-row">
            <span>Discount (10%)</span>
            <span id="cart-summary-discount">−₹<?php echo htmlspecialchars(number_format($discount_amt, 2)); ?></span>
          </div>

          <div class="cart-page__totals-row">
            <span>Delivery Charges</span>
            <span id="cart-delivery">
                <?php if ($delivery_charge == 0): ?>
                  <span style="color: green; font-weight: 500;">FREE</span>
                <?php else: ?>
                  ₹<?= number_format($delivery_charge, 2) ?>
                <?php endif; ?>
            </span>
          </div>

          <div class="cart-page__totals-divider"></div>
          <div class="cart-page__totals-row cart-page__totals-row--emph">
            <span>Total</span>
            <span id="cart-total">₹<?php echo htmlspecialchars(number_format($final_total, 2)); ?></span>
          </div>
          <div class="cart-page__totals-divider"></div>
          <a class="cart-page__checkout" href="checkout.php">Proceed to checkout</a>
        </div>
      </aside>
      <?php } ?>
    </div>
  </div>
</main>

<script>
window.__CART_INITIAL__ = <?php echo json_encode([
    'couponApplied' => !empty($coupon_applied),
], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
</script>
<script src="./assets/js/cart-page.js" defer></script>

<?php include_once("footer.php") ?>
