<?php
session_start();
include_once("db_connection.php");

$cart_items = [];

if (isset($_SESSION['cart'])) {
    $cart_items = $_SESSION['cart'];
}

if (!isset($_SESSION['email'])) {
    header("Location:login/login-user.php");
    exit();
}

try {
    $pdo = new PDO("mysql:host=localhost:3307;dbname=project", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error: " . $e->getMessage());
}

$user_id = null;
$email = $_SESSION['email'];
$query_user = "SELECT user_id FROM users WHERE email = :email";
$stmt_user = $pdo->prepare($query_user);
$stmt_user->execute(['email' => $email]);
$row = $stmt_user->fetch(PDO::FETCH_ASSOC);
if ($row) {
    $user_id = $row['user_id'];
}

if ($user_id && !empty($_SESSION['cart_coupon_applied']) && ($_SESSION['cart_coupon_code'] ?? '') === 'NEW10') {
    $stmt_orders = $pdo->prepare("SELECT count(*) as count FROM orders WHERE customer_id = :user_id");
    $stmt_orders->execute(['user_id' => $user_id]);
    $order_count = $stmt_orders->fetch(PDO::FETCH_ASSOC);
    if ($order_count['count'] > 0) {
        unset($_SESSION['cart_coupon_applied']);
        unset($_SESSION['cart_coupon_code']);
    }
}

$merch_base = 0.0;
$checkout_lines = [];
foreach ($cart_items as $item) {
    $price = isset($item['custom_price']) ? (float)$item['custom_price'] : (float) $item['product_price'];
    $line_merch = $price * (int) $item['quantity'];
    $line_gst = $line_merch * (12.5 / 100);
    $line_total = $line_merch + $line_gst;
    $merch_base += $line_merch;
    $checkout_lines[] = [
        'name'       => (string) ($item['product_name'] ?? ''),
        'qty'        => (int) ($item['quantity'] ?? 1),
        'line_merch' => round($line_merch, 2),
        'line_total' => round($line_total, 2),
    ];
}
$gst_total  = round($merch_base * 0.125, 2);
$gross_total = $merch_base + $gst_total;  // subtotal incl. GST

$order_discount = 0.0;
if (!empty($_SESSION['cart_coupon_applied']) && ($_SESSION['cart_coupon_code'] ?? '') === 'NEW10') {
    $order_discount = round($gross_total * 0.10, 2);
}
$total_before_delivery = max(0.0, round($gross_total - $order_discount, 2));

if ($gross_total >= 50000) {
    $delivery_charge = 0.0;
} else {
    $delivery_charge = 499.0;
}

$order_price = $total_before_delivery + $delivery_charge;

$_SESSION['delivery_charge'] = $delivery_charge;
$_SESSION['user_id'] = $user_id;
$_SESSION['order_price'] = $order_price;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $_SESSION['email'] = $_POST['email'] ?? $_SESSION['email'];
    $_SESSION['phone'] = $_POST['pn'] ?? ($_SESSION['phone'] ?? '');
    $_SESSION['address'] = $_POST['address'] ?? ($_SESSION['address'] ?? '');
}

function checkout_format_inr(float $n): string
{
    return '₹' . number_format($n, 2);
}

$fname_value = isset($_SESSION['first_name']) ? (string) $_SESSION['first_name'] : '';
$email_value = isset($_SESSION['email']) ? (string) $_SESSION['email'] : '';
$cart_empty = empty($cart_items);
?>

<?php include_once("header.php") ?>

<link rel="stylesheet" href="./assets/css/checkout-page.css">

<main class="checkout-page">
  <div class="checkout-page__inner">
    <h1 class="checkout-page__title">Checkout</h1>

    <form name="myForm" method="POST" action="success.php" id="checkout-form" class="checkout-page__layout">
      <div class="checkout-page__billing">
        <h2 class="checkout-page__section-title">Billing details</h2>

        <div class="checkout-page__field-grid">
          <div class="checkout-page__field-row">
            <div class="checkout-page__field">
              <label for="checkout-fname">First name<abbr class="checkout-page__req" title="required">*</abbr></label>
              <input class="checkout-page__input" type="text" id="checkout-fname" name="fname" required autocomplete="given-name" placeholder="First name" value="<?php echo htmlspecialchars($fname_value); ?>">
            </div>
            <div class="checkout-page__field">
              <label for="checkout-lname">Last name<span class="checkout-page__optional-hint"> (optional)</span></label>
              <input class="checkout-page__input" type="text" id="checkout-lname" name="lname" autocomplete="family-name" placeholder="Last name" value="">
            </div>
          </div>

          <div class="checkout-page__field-row checkout-page__field-row--full">
            <div class="checkout-page__field">
              <label for="checkout-country">Country / Region</label>
              <div class="checkout-page__static-field" id="checkout-country" aria-readonly="true">India</div>
            </div>
          </div>

          <div class="checkout-page__field-row">
            <div class="checkout-page__field">
              <label for="checkout-city">Town / City<span class="checkout-page__optional-hint"> (optional)</span></label>
              <input class="checkout-page__input" type="text" id="checkout-city" name="city" autocomplete="address-level2" placeholder="Town / City">
            </div>
            <div class="checkout-page__field">
              <label for="checkout-pin">Pin code<abbr class="checkout-page__req" title="required">*</abbr></label>
              <input class="checkout-page__input" type="text" id="checkout-pin" name="pin" required pattern="[0-9]{6}" title="Please enter a 6-digit pin code" inputmode="numeric" autocomplete="postal-code" placeholder="Pin code">
            </div>
          </div>

          <div class="checkout-page__field-row">
            <div class="checkout-page__field">
              <label for="checkout-pn">Phone number<abbr class="checkout-page__req" title="required">*</abbr></label>
              <input class="checkout-page__input" type="text" id="checkout-pn" name="pn" required pattern="[0-9]{10}" title="Please enter a 10-digit phone number" inputmode="numeric" autocomplete="tel" placeholder="Phone number">
            </div>
            <div class="checkout-page__field">
              <label for="checkout-email">Email address<abbr class="checkout-page__req" title="required">*</abbr></label>
              <input class="checkout-page__input" type="email" id="checkout-email" name="email" required autocomplete="email" placeholder="Email address" value="<?php echo htmlspecialchars($email_value); ?>">
            </div>
          </div>

          <div class="checkout-page__field-row checkout-page__field-row--full">
            <div class="checkout-page__field">
              <label for="checkout-address">Address<abbr class="checkout-page__req" title="required">*</abbr></label>
              <textarea class="checkout-page__textarea" id="checkout-address" name="address" required rows="4" autocomplete="street-address" placeholder="Full address, delivery notes, or landmark"></textarea>
            </div>
          </div>
        </div>
      </div>

      <aside class="checkout-page__summary" aria-labelledby="checkout-order-heading">
        <div class="checkout-page__summary-card">
          <h2 class="checkout-page__summary-title" id="checkout-order-heading">Your order</h2>
          <div class="checkout-page__divider"></div>

          <?php if ($cart_empty) { ?>
            <p class="checkout-page__empty-msg">Your cart is empty.</p>
          <?php } else { ?>
            <div class="checkout-page__order-head">
              <span>Product</span>
              <span>Price</span>
            </div>
            <div class="checkout-page__divider"></div>

            <?php foreach ($checkout_lines as $line) { ?>
              <div class="checkout-page__order-line">
                <div class="checkout-page__order-line-name">
                  <?php echo htmlspecialchars($line['name']); ?>
                  <span class="checkout-page__order-line-qty"> × <?php echo (int) $line['qty']; ?></span>
                </div>
                <div class="checkout-page__order-line-price checkout-page__money"><?php echo htmlspecialchars(checkout_format_inr($line['line_merch'])); ?></div>
              </div>
            <?php } ?>

            <div class="checkout-page__divider"></div>
            <div class="checkout-page__totals-row">
              <span>Price <span style="font-size:0.85em;color:#888;">(excl. GST)</span></span>
              <span class="checkout-page__money"><?php echo htmlspecialchars(checkout_format_inr($merch_base)); ?></span>
            </div>
            <div class="checkout-page__totals-row">
              <span>GST <span style="font-size:0.85em;color:#888;">(12.5%)</span></span>
              <span class="checkout-page__money"><?php echo htmlspecialchars(checkout_format_inr($gst_total)); ?></span>
            </div>
            <div class="checkout-page__divider"></div>
            <div class="checkout-page__totals-row">
              <span>Subtotal <span style="font-size:0.85em;color:#888;">(incl. GST)</span></span>
              <span class="checkout-page__money"><?php echo htmlspecialchars(checkout_format_inr($gross_total)); ?></span>
            </div>
            <?php if ($order_discount > 0) { ?>
              <div class="checkout-page__totals-row checkout-page__totals-row--discount">
                <span>Discount (10%)</span>
                <span class="checkout-page__money">−<?php echo htmlspecialchars(checkout_format_inr($order_discount)); ?></span>
              </div>
            <?php } ?>
            <div class="checkout-page__totals-row">
              <span>Delivery Charges</span>
              <span class="checkout-page__money">
                <?php if ($delivery_charge == 0): ?>
                  <span style="color: green; font-weight: 500;">FREE</span>
                <?php else: ?>
                  ₹<?= number_format($delivery_charge, 2) ?>
                <?php endif; ?>
              </span>
            </div>
            <div class="checkout-page__divider"></div>
            <div class="checkout-page__totals-row checkout-page__totals-row--total">
              <span>Total</span>
              <span class="checkout-page__money"><?php echo htmlspecialchars(checkout_format_inr($order_price)); ?></span>
            </div>
          <?php } ?>

          <div class="checkout-page__payment">
            <div class="checkout-page__pay-row">
              <input type="radio" name="checkout_pay_method" id="checkout-pay-razorpay" value="razorpay" checked>
              <label class="checkout-page__pay-label" for="checkout-pay-razorpay">Credit Card / Debit Card / NetBanking</label>
              <span class="checkout-page__pay-brand">Pay by Razorpay</span>
            </div>
            <p class="checkout-page__pay-desc">Pay securely by Credit or Debit card or Internet Banking through Razorpay.</p>
          </div>

          <button type="button" class="checkout-page__pay-btn" id="rzp-button" <?php echo $cart_empty ? 'disabled' : ''; ?>>Proceed to Payment</button>
        </div>
      </aside>
    </form>
  </div>
</main>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
(function () {
  var totalAmount = <?php echo json_encode($order_price); ?>;
  var firstName = <?php echo json_encode($fname_value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
  var emailVal = <?php echo json_encode($email_value, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;

  var options = {
    key: "rzp_test_WnZlc10PwV3Ipz",
    amount: Math.round(Number(totalAmount) * 100),
    currency: "INR",
    name: "WOODCRAFT FURNITURE",
    description: "Payment for your order",
    handler: function (response) {
      window.location.href = "success.php?payment_id=" + encodeURIComponent(response.razorpay_payment_id);
    },
    prefill: {
      name: firstName,
      email: emailVal
    },
    theme: {
      color: "#8B6914"
    }
  };

  document.addEventListener("DOMContentLoaded", function () {
    var btn = document.getElementById("rzp-button");
    var form = document.getElementById("checkout-form");
    if (!btn || btn.disabled) return;
    var rzp = new Razorpay(options);
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      if (form && !form.checkValidity()) {
        form.reportValidity();
        return;
      }
      var fd = new FormData(form);
      fetch("checkout-save-session.php", {
        method: "POST",
        body: fd,
        credentials: "same-origin"
      }).finally(function () {
        rzp.open();
      });
    });
  });
})();
</script>

<?php include_once("footer.php") ?>
