<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['email'])) {
    header('Location: login/login-user.php');
    exit();
}

require_once __DIR__ . '/db_connection.php';

$email_session = (string) $_SESSION['email'];
$stmt = $conn->prepare('SELECT user_id, first_name, last_name, mobile, email, password FROM users WHERE email = ? LIMIT 1');
$stmt->execute([$email_session]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    session_destroy();
    header('Location: login/login-user.php');
    exit();
}

$user_id = (int) $user['user_id'];
$_SESSION['user_id'] = $user_id;
$_SESSION['name'] = trim($user['first_name'] . ' ' . $user['last_name']);

$flash_ok = '';
$flash_err = '';

function profile_format_inr($amount): string
{
    return '₹' . number_format((float) $amount, 0, '.', ',');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $fn = trim((string) ($_POST['first_name'] ?? ''));
        $ln = trim((string) ($_POST['last_name'] ?? ''));
        $mob = preg_replace('/\s+/', '', (string) ($_POST['mobile'] ?? ''));
        if ($fn === '' || $ln === '') {
            $flash_err = 'First and last name are required.';
        } elseif ($mob === '' || strlen($mob) !== 10 || !ctype_digit($mob)) {
            $flash_err = 'Enter a valid 10-digit mobile number.';
        } else {
            $up = $conn->prepare('UPDATE users SET first_name = ?, last_name = ?, mobile = ? WHERE user_id = ? AND email = ?');
            $up->execute([$fn, $ln, $mob, $user_id, $email_session]);
            $flash_ok = 'Your details have been saved.';
            $user['first_name'] = $fn;
            $user['last_name'] = $ln;
            $user['mobile'] = $mob;
            $_SESSION['name'] = trim($fn . ' ' . $ln);
        }
    } elseif (isset($_POST['update_password'])) {
        $current = (string) ($_POST['current_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['confirm_password'] ?? '');
        $hash = (string) $user['password'];
        if (!password_verify($current, $hash)) {
            $flash_err = 'Current password is incorrect.';
        } elseif (strlen($new) < 8) {
            $flash_err = 'New password must be at least 8 characters.';
        } elseif ($new !== $confirm) {
            $flash_err = 'New passwords do not match.';
        } elseif (!preg_match('/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z0-9]).{8,}$/', $new)) {
            $flash_err = 'Use upper & lower case letters, a number, and a symbol.';
        } else {
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            $pw = $conn->prepare('UPDATE users SET password = ? WHERE user_id = ?');
            $pw->execute([$newHash, $user_id]);
            $user['password'] = $newHash;
            $_SESSION['password'] = $new;
            $flash_ok = 'Password updated successfully.';
        }
    }
}

$orders = [];
$oq = $conn->prepare(
    'SELECT o.order_id, o.order_date, o.order_price,
            COALESCE(ot.status, "Placed") AS status
     FROM orders o
     RIGHT JOIN (
         SELECT order_id, status,
                ROW_NUMBER() OVER (PARTITION BY order_id ORDER BY updated_at DESC) AS rn
         FROM order_tracking
     ) ot ON ot.order_id = o.order_id AND ot.rn = 1
     WHERE o.customer_id = ?
     ORDER BY o.order_date DESC, o.order_id DESC
     LIMIT 50'
);
$oq->execute([$user_id]);
$orders = $oq->fetchAll(PDO::FETCH_ASSOC);

$page_title = 'My account';
include_once __DIR__ . '/header.php';
?>
<link rel="stylesheet" href="./assets/css/profile-page.css">

<main class="profile-page">
    <h1 class="profile-page__title">My account</h1>
    <p class="profile-page__intro">Manage your details and view orders. Signed in as <strong><?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?></strong>.</p>

    <?php if ($flash_ok !== '') : ?>
        <div class="profile-alert profile-alert--ok" role="status"><?php echo htmlspecialchars($flash_ok, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>
    <?php if ($flash_err !== '') : ?>
        <div class="profile-alert profile-alert--err" role="alert"><?php echo htmlspecialchars($flash_err, ENT_QUOTES, 'UTF-8'); ?></div>
    <?php endif; ?>

    <section class="profile-card" aria-labelledby="profile-details-heading">
        <h2 id="profile-details-heading" class="profile-card__title">Profile details</h2>
        <form method="post" action="profile.php" autocomplete="on">
            <input type="hidden" name="update_profile" value="1">
            <div class="profile-field-grid profile-field-grid--2">
                <div class="profile-field">
                    <label for="pf-first">First name</label>
                    <input type="text" id="pf-first" name="first_name" required maxlength="64" value="<?php echo htmlspecialchars($user['first_name'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="profile-field">
                    <label for="pf-last">Last name</label>
                    <input type="text" id="pf-last" name="last_name" required maxlength="64" value="<?php echo htmlspecialchars($user['last_name'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="profile-field">
                    <label for="pf-mobile">Mobile</label>
                    <input type="tel" id="pf-mobile" name="mobile" required maxlength="10" pattern="[0-9]{10}" inputmode="numeric" value="<?php echo htmlspecialchars($user['mobile'], ENT_QUOTES, 'UTF-8'); ?>">
                </div>
                <div class="profile-field">
                    <label for="pf-email">Email</label>
                    <input type="email" id="pf-email" name="email_display" readonly value="<?php echo htmlspecialchars($user['email'], ENT_QUOTES, 'UTF-8'); ?>" aria-readonly="true">
                </div>
            </div>
            <div class="profile-actions">
                <button type="submit" class="profile-btn profile-btn--primary">Save changes</button>
            </div>
        </form>
    </section>

    <section class="profile-card" aria-labelledby="profile-password-heading">
        <h2 id="profile-password-heading" class="profile-card__title">Change password</h2>
        <form method="post" action="profile.php" autocomplete="off">
            <input type="hidden" name="update_password" value="1">
            <div class="profile-field-grid">
                <div class="profile-field">
                    <label for="pf-cur-pw">Current password</label>
                    <input type="password" id="pf-cur-pw" name="current_password" required autocomplete="current-password">
                </div>
                <div class="profile-field">
                    <label for="pf-new-pw">New password</label>
                    <input type="password" id="pf-new-pw" name="new_password" required autocomplete="new-password" minlength="8">
                </div>
                <div class="profile-field">
                    <label for="pf-confirm-pw">Confirm new password</label>
                    <input type="password" id="pf-confirm-pw" name="confirm_password" required autocomplete="new-password" minlength="8">
                </div>
            </div>
            <div class="profile-actions">
                <button type="submit" class="profile-btn profile-btn--primary">Update password</button>
            </div>
        </form>
    </section>

    <section class="profile-card" aria-labelledby="profile-orders-heading">
        <h2 id="profile-orders-heading" class="profile-card__title">Order history</h2>
        <?php if (count($orders) === 0) : ?>
            <p class="profile-empty">You haven’t placed any orders yet. <a href="display.php">Browse products</a> or <a href="cart.php">view your cart</a>.</p>
        <?php else : ?>
            <div class="profile-orders">
                <table>
                    <thead>
                        <tr>
                            <th scope="col">Order</th>
                            <th scope="col">Date</th>
                            <th scope="col">Status</th>
                            <th scope="col">Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $o) : ?>
                            <?php
                            $status_raw = $o['status'] ?? 'Placed';
                            $status_cls = strtolower(preg_replace('/\s+/', '-', $status_raw));
                            ?>
                            <tr>
                                <td>
                                    <button type="button"
                                            class="order-id-link"
                                            data-order-id="<?php echo (int) $o['order_id']; ?>"
                                            aria-label="View details for order #<?php echo (int) $o['order_id']; ?>">
                                        #<?php echo (int) $o['order_id']; ?>
                                    </button>
                                </td>
                                <td><?php echo htmlspecialchars((string) $o['order_date'], ENT_QUOTES, 'UTF-8'); ?></td>
                                <td><span class="order-status-badge order-status-badge--<?php echo htmlspecialchars($status_cls, ENT_QUOTES, 'UTF-8'); ?>"><?php echo htmlspecialchars($status_raw, ENT_QUOTES, 'UTF-8'); ?></span></td>
                                <td class="profile-money"><?php echo htmlspecialchars(profile_format_inr($o['order_price']), ENT_QUOTES, 'UTF-8'); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <div class="profile-actions">
        <a class="profile-btn profile-btn--ghost" href="login/logout-user.php">Sign out</a>
        <a class="profile-btn profile-btn--ghost" href="index.php">Back to shop</a>
    </div>
</main>

<!-- ═══════════════════════ ORDER DETAIL MODAL ═══════════════════════ -->
<div id="orderModal" class="omodal-backdrop" role="dialog" aria-modal="true" aria-labelledby="omodal-title" hidden>
    <div class="omodal-card">

        <!-- Header -->
        <div class="omodal-header">
            <div>
                <h2 id="omodal-title" class="omodal-order-num">Order #—</h2>
                <p class="omodal-order-date">Placed on —</p>
            </div>
            <span id="omodal-status-badge" class="omodal-badge">—</span>
        </div>

        <!-- Items -->
        <div class="omodal-section">
            <h3 class="omodal-section-title">Items Ordered</h3>
            <div id="omodal-items" class="omodal-items"></div>
        </div>

        <!-- Status timeline -->
        <div class="omodal-section">
            <h3 class="omodal-section-title">Order Status</h3>
            <div class="omodal-timeline">
                <div class="omodal-step" data-step="placed">
                    <div class="omodal-step__dot"><svg viewBox="0 0 20 20" fill="currentColor" width="14" height="14"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg></div>
                    <span class="omodal-step__label">Placed</span>
                </div>
                <div class="omodal-step__line" data-after="placed"></div>
                <div class="omodal-step" data-step="processing">
                    <div class="omodal-step__dot"></div>
                    <span class="omodal-step__label">Processing</span>
                </div>
                <div class="omodal-step__line" data-after="processing"></div>
                <div class="omodal-step" data-step="shipped">
                    <div class="omodal-step__dot"></div>
                    <span class="omodal-step__label">Shipped</span>
                </div>
                <div class="omodal-step__line" data-after="shipped"></div>
                <div class="omodal-step" data-step="delivered">
                    <div class="omodal-step__dot"></div>
                    <span class="omodal-step__label">Delivered</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="omodal-footer">
            <div>
                <p class="omodal-total-label">Total</p>
                <p id="omodal-total" class="omodal-total-amount">₹—</p>
            </div>
            <button type="button" id="omodal-close" class="omodal-close-btn">Close</button>
        </div>

        <!-- Loading / error states -->
        <div id="omodal-loading" class="omodal-loading" hidden>
            <span class="omodal-spinner"></span> Loading&hellip;
        </div>
        <div id="omodal-error" class="omodal-error" hidden>Could not load order details.</div>

    </div>
</div>

<script>
(function () {
    'use strict';

    /* ── helpers ── */
    function fmt(n) {
        return '\u20B9' + Number(n).toLocaleString('en-IN');
    }
    function esc(str) {
        var d = document.createElement('div');
        d.textContent = String(str || '');
        return d.innerHTML;
    }

    /* ── status ordering ── */
    var STATUS_ORDER = ['placed', 'confirmed', 'processing', 'shipped', 'delivered'];
    var STEP_KEYS    = ['placed', 'processing', 'shipped', 'delivered']; // timeline steps

    function statusIndex(s) {
        var k = (s || '').toLowerCase().trim();
        // map synonyms
        if (k === 'confirmed') k = 'processing';
        var i = STATUS_ORDER.indexOf(k);
        return i === -1 ? 0 : i;
    }

    function stepReached(stepKey, statusRaw) {
        var currentIdx = statusIndex(statusRaw);
        var stepIdx    = statusIndex(stepKey);
        return currentIdx >= stepIdx;
    }

    /* ── DOM refs ── */
    var backdrop   = document.getElementById('orderModal');
    var card       = backdrop.querySelector('.omodal-card');
    var titleEl    = document.getElementById('omodal-title');
    var dateEl     = backdrop.querySelector('.omodal-order-date');
    var badgeEl    = document.getElementById('omodal-status-badge');
    var itemsEl    = document.getElementById('omodal-items');
    var totalEl    = document.getElementById('omodal-total');
    var loadingEl  = document.getElementById('omodal-loading');
    var errorEl    = document.getElementById('omodal-error');
    var closeBtn   = document.getElementById('omodal-close');
    var steps      = backdrop.querySelectorAll('.omodal-step');
    var stepLines  = backdrop.querySelectorAll('.omodal-step__line');

    /* ── open / close ── */
    function openModal() {
        backdrop.hidden = false;
        document.body.style.overflow = 'hidden';
        closeBtn.focus();
    }
    function closeModal() {
        backdrop.hidden = true;
        document.body.style.overflow = '';
    }

    closeBtn.addEventListener('click', closeModal);
    backdrop.addEventListener('click', function (e) {
        if (e.target === backdrop) closeModal();
    });
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !backdrop.hidden) closeModal();
    });

    /* ── render helpers ── */
    function setLoading(on) {
        loadingEl.hidden = !on;
        itemsEl.hidden   = on;
        errorEl.hidden   = true;
    }
    function setError() {
        loadingEl.hidden = true;
        itemsEl.hidden   = true;
        errorEl.hidden   = false;
    }

    function renderTimeline(status) {
        steps.forEach(function (step) {
            var key     = step.getAttribute('data-step');
            var reached = stepReached(key, status);
            step.classList.toggle('omodal-step--done', reached);
            step.classList.toggle('omodal-step--active', key === (status || '').toLowerCase().trim());
        });
        stepLines.forEach(function (line) {
            var afterKey = line.getAttribute('data-after');
            var reached  = stepReached(afterKey, status);
            // line is filled if the step AFTER it is reached
            var nextIdx  = STEP_KEYS.indexOf(afterKey);
            var nextKey  = nextIdx !== -1 && nextIdx < STEP_KEYS.length - 1 ? STEP_KEYS[nextIdx + 1] : afterKey;
            line.classList.toggle('omodal-step__line--done', stepReached(nextKey, status));
        });
    }

    // function renderItems(items) {
    //     if (!items || items.length === 0) {
    //         itemsEl.innerHTML = '<p style="color:#888;font-size:.875rem;">No item details found.</p>';
    //         return;
    //     }
    //     var html = '';
    //     items.forEach(function (item) {
    //         var img = item.product_img
    //             ? '../images/' + esc(item.product_img)
    //             : '../images/placeholder.jpg';
    //         var lineTotal = Number(item.product_price) * Number(item.product_quantity);
    //         html += '<div class="omodal-item">' +
    //             '<img class="omodal-item__img" src="' + img + '" alt="' + esc(item.product_name) + '" loading="lazy">' +
    //             '<div class="omodal-item__info">' +
    //                 '<p class="omodal-item__name">' + esc(item.product_name) + '</p>' +
    //                 '<p class="omodal-item__meta">Qty: ' + esc(item.product_quantity) + ' &middot; ' + fmt(item.product_price) + '</p>' +
    //             '</div>' +
    //             '<span class="omodal-item__price">' + fmt(lineTotal) + '</span>' +
    //         '</div>';
    //     });
    //     itemsEl.innerHTML = html;
    // }

    function renderItems(items) {
        if (!items || items.length === 0) {
            itemsEl.innerHTML =
                '<p style="color:#888;font-size:.875rem;">No item details found.</p>';
            return;
        }

        var html = '';

        // Order Summary Header
        html +=
            '<div class="omodal-summary">' +
                '<strong>' + items.length + ' Product(s) in this Order</strong>' +
            '</div>';

        items.forEach(function(item) {

            var img = item.product_img
                ? '../images/' + esc(item.product_img)
                : '../images/placeholder.jpg';

            var qty = Number(item.product_quantity) || 0;
            var price = Number(item.product_price) || 0;
            var lineTotal = qty * price;

            html +=
                '<div class="omodal-item">' +

                    '<img class="omodal-item__img" ' +
                    'src="' + img + '" ' +
                    'alt="' + esc(item.product_name) + '" ' +
                    'loading="lazy">' +

                    '<div class="omodal-item__info">' +
                        '<p class="omodal-item__name">' +
                            esc(item.product_name) +
                        '</p>' +

                        '<p class="omodal-item__meta">' +
                            'Quantity: <strong>' + qty + '</strong>' +
                            ' &nbsp;|&nbsp; ' +
                            'Unit Price: <strong>' + fmt(price) + '</strong>' +
                        '</p>' +
                    '</div>' +

                    '<span class="omodal-item__price">' +
                        fmt(lineTotal) +
                    '</span>' +

                '</div>';
        });

        itemsEl.innerHTML = html;
    }       

    function renderOrder(data) {
        titleEl.textContent = 'Order #' + data.order_id;
        dateEl.textContent  = 'Placed on ' + (data.order_date || '—');
        totalEl.textContent = fmt(data.order_price);

        var s = data.status || 'Placed';
        badgeEl.textContent = s;
        badgeEl.className   = 'omodal-badge omodal-badge--' + s.toLowerCase().replace(/\s+/g, '-');

        renderTimeline(s);
        renderItems(data.items);
        itemsEl.hidden = false;
    }

    /* ── fetch ── */
    function fetchOrder(orderId) {
        openModal();
        setLoading(true);

        fetch('get_order_details.php?order_id=' + encodeURIComponent(orderId), {
            credentials: 'same-origin'
        })
        .then(function (r) {
            if (!r.ok) throw new Error('HTTP ' + r.status);
            return r.json();
        })
        .then(function (data) {
            if (data.error) throw new Error(data.error);
            setLoading(false);
            renderOrder(data);
        })
        .catch(function () {
            setLoading(false);
            setError();
        });
    }

    /* ── wire up buttons ── */
    document.querySelectorAll('.order-id-link').forEach(function (btn) {
        btn.addEventListener('click', function () {
            fetchOrder(this.getAttribute('data-order-id'));
        });
    });
})();
</script>

<?php include_once __DIR__ . '/footer.php'; ?>
