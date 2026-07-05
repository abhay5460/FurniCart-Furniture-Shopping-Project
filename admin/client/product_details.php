<?php
session_start();
include_once("header.php");

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$product_id = (int)$_GET['id'];
$en = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_error($en));

function table_exists($conn, $table_name)
{
    $safe = mysqli_real_escape_string($conn, $table_name);
    $res = mysqli_query($conn, "SHOW TABLES LIKE '$safe'");
    return $res && mysqli_num_rows($res) > 0;
}

function get_table_columns($conn, $table_name)
{
    $columns = [];
    $safe = mysqli_real_escape_string($conn, $table_name);
    $res = mysqli_query($conn, "SHOW COLUMNS FROM `$safe`");
    if ($res) {
        while ($row = mysqli_fetch_assoc($res)) {
            $columns[] = $row['Field'];
        }
    }
    return $columns;
}

function first_existing_column($columns, $candidates)
{
    foreach ($candidates as $candidate) {
        if (in_array($candidate, $columns, true)) {
            return $candidate;
        }
    }
    return null;
}

$product_columns = get_table_columns($en, "product");
$select_fields = [
    "p.product_id",
    "p.product_name",
    "p.product_price",
    "p.product_quantity",
    "p.product_size",
    "p.Brand",
    "p.Material",
    "p.Weight",
    "p.Roomtype",
    "p.Warranty",
    "p.Assembly",
    "p.pro_description",
    "pi.product_img"
];
if (in_array("category", $product_columns, true)) {
    $select_fields[] = "p.category";
}
if (in_array("original_price", $product_columns, true)) {
    $select_fields[] = "p.original_price";
}
$product_sql = "SELECT " . implode(", ", $select_fields) . "
FROM product p
LEFT JOIN product_image pi ON p.product_id = pi.product_id
WHERE p.product_id = $product_id
LIMIT 1";
$product_result = mysqli_query($en, $product_sql);
$product_row = $product_result ? mysqli_fetch_assoc($product_result) : null;

if (!$product_row) {
    header("Location: index.php");
    exit();
}

$product_name = $product_row['product_name'];
$product_price = (float)$product_row['product_price'];
$product_img = $product_row['product_img'];
$product_size = $product_row['product_size'];
$product_quantity = isset($product_row['product_quantity']) ? (int)$product_row['product_quantity'] : 0;
$brand = $product_row['Brand'];
$material = $product_row['Material'];
$weight = $product_row['Weight'];
$room_type = $product_row['Roomtype'];
$warranty = $product_row['Warranty'];
$assembly = $product_row['Assembly'];
$category = !empty($product_row['category']) ? $product_row['category'] : "Sofa";
$description = !empty($product_row['pro_description']) ? $product_row['pro_description'] : "Indulge in the luxurious feel of premium fabrics and expertly crafted frames, offering unparalleled support and durability. From sleek minimalist designs to plush, inviting styles, our range caters to diverse tastes and interior preferences. Create a focal point in your room with our statement sofas, featuring striking details and impeccable craftsmanship.";

$default_original_price = $product_price > 0 ? ceil($product_price / 0.77) : 0;
$original_price = $default_original_price;
if (isset($product_row['original_price']) && is_numeric($product_row['original_price']) && (float)$product_row['original_price'] > $product_price) {
    $original_price = (float)$product_row['original_price'];
}
$discount_percent = ($original_price > 0 && $original_price > $product_price) ? round((($original_price - $product_price) / $original_price) * 100) : 0;

$color_options = [];
$size_options = [];

if (table_exists($en, "customization")) {
    $custom_cols = get_table_columns($en, "customization");
    $color_col = first_existing_column($custom_cols, ["customization_color", "color"]);
    $size_col = first_existing_column($custom_cols, ["customization_size", "size"]);
    $product_col = first_existing_column($custom_cols, ["product_id"]);

    if ($product_col && $color_col) {
        $q = "SELECT DISTINCT `$color_col` AS val FROM customization WHERE `$product_col` = $product_id AND `$color_col` IS NOT NULL AND `$color_col` <> ''";
        $r = mysqli_query($en, $q);
        if ($r) {
            while ($row = mysqli_fetch_assoc($r)) {
                $color_options[] = $row['val'];
            }
        }
    }
    if ($product_col && $size_col) {
        $q = "SELECT DISTINCT `$size_col` AS val FROM customization WHERE `$product_col` = $product_id AND `$size_col` IS NOT NULL AND `$size_col` <> ''";
        $r = mysqli_query($en, $q);
        if ($r) {
            while ($row = mysqli_fetch_assoc($r)) {
                $size_options[] = $row['val'];
            }
        }
    }
}

if (empty($color_options)) {
    $color_options = ["Black", "Olive", "Blue", "Tan", "Dark Green"];
}
if (empty($size_options)) {
    $size_options = ["Small", "Medium", "Large", "Custom"];
}

$dimension_size_options = [];
$word_size_labels = ["small", "medium", "large", "custom"];
foreach ($size_options as $size_value) {
    $size_text = trim((string)$size_value);
    if ($size_text === "") {
        continue;
    }
    $size_key = strtolower($size_text);
    if (in_array($size_key, $word_size_labels, true)) {
        continue;
    }
    if (strpos($size_key, "x") !== false || strpos($size_key, "h") !== false || strpos($size_key, "w") !== false) {
        if (!in_array($size_text, $dimension_size_options, true)) {
            $dimension_size_options[] = $size_text;
        }
    }
}
if (empty($dimension_size_options)) {
    $dimension_size_options[] = !empty(trim((string)$product_size)) ? trim((string)$product_size) : "Standard Size";
}

$selected_color = isset($_POST['selected_color']) ? trim($_POST['selected_color']) : $color_options[0];
$selected_size = isset($_POST['selected_size']) ? trim($_POST['selected_size']) : "Medium";
if ($selected_size === "") {
    $selected_size = "Medium";
}
$selected_info_size = $dimension_size_options[0];

$review_table = table_exists($en, "reviews") ? "reviews" : (table_exists($en, "feedback") ? "feedback" : null);
$review_rows = [];
$avg_rating = 4.2;
$review_count = 0;

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['review_submit']) && $review_table === "reviews") {
    $review_columns = get_table_columns($en, "reviews");
    $product_col = first_existing_column($review_columns, ["product_id"]);
    $name_col = first_existing_column($review_columns, ["user_name", "username", "name"]);
    $rating_col = first_existing_column($review_columns, ["rating", "star_rating"]);
    $text_col = first_existing_column($review_columns, ["review_text", "review", "feedback_description", "comment"]);
    $date_col = first_existing_column($review_columns, ["review_date", "created_at", "feedback_date", "date"]);

    if ($product_col && $name_col && $rating_col && $text_col && $date_col) {
        $user_name = mysqli_real_escape_string($en, trim($_POST['review_user']));
        $rating = (int)$_POST['review_rating'];
        $rating = max(1, min(5, $rating));
        $review_text = mysqli_real_escape_string($en, trim($_POST['review_text']));
        if ($user_name !== "" && $review_text !== "") {
            $insert_review_sql = "INSERT INTO reviews (`$product_col`, `$name_col`, `$rating_col`, `$text_col`, `$date_col`) VALUES ($product_id, '$user_name', $rating, '$review_text', NOW())";
            mysqli_query($en, $insert_review_sql);
        }
    }
} elseif ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['review_submit']) && $review_table === "feedback") {
    $feedback_text = mysqli_real_escape_string($en, trim($_POST['review_text']));
    $feedback_user = trim($_POST['review_user']);
    $feedback_rating = (int)$_POST['review_rating'];
    $feedback_rating = max(1, min(5, $feedback_rating));
    if ($feedback_text !== "") {
        $prefix = $feedback_user !== "" ? ($feedback_user . " (" . $feedback_rating . "/5): ") : "";
        $insert_feedback_sql = "INSERT INTO feedback (product_id, feedback_description, feedback_date) VALUES ($product_id, '" . mysqli_real_escape_string($en, $prefix . $feedback_text) . "', NOW())";
        mysqli_query($en, $insert_feedback_sql);
    }
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['customization_submit']) && table_exists($en, "customization")) {
    $query1 = "SELECT MAX(customer_id) AS cid FROM customer";
    $result1 = mysqli_query($en, $query1);
    $row1 = $result1 ? mysqli_fetch_assoc($result1) : null;
    $cid = $row1 ? (int)$row1['cid'] : 0;
    $raw_customization_size = isset($_POST['custom_size']) ? $_POST['custom_size'] : "";
    $custom_h = isset($_POST['custom_h']) ? (int)$_POST['custom_h'] : 0;
    $custom_w = isset($_POST['custom_w']) ? (int)$_POST['custom_w'] : 0;
    $custom_d = isset($_POST['custom_d']) ? (int)$_POST['custom_d'] : 0;
    if (strtolower(trim($raw_customization_size)) === "custom" && $custom_h > 0 && $custom_w > 0 && $custom_d > 0) {
        $raw_customization_size = "Custom (H {$custom_h} x W {$custom_w} x D {$custom_d} cm)";
    }
    $customization_size = mysqli_real_escape_string($en, $raw_customization_size);
    $customization_color = mysqli_real_escape_string($en, $_POST['custom_color']);
    if ($cid > 0) {
        $insert_query = "INSERT INTO customization (product_id, customer_id, customization_size, customization_color, customization_date) VALUES ('$product_id', '$cid', '$customization_size', '$customization_color', NOW())";
        mysqli_query($en, $insert_query);
    }
}

if ($review_table === "reviews") {
    $cols = get_table_columns($en, "reviews");
    $product_col = first_existing_column($cols, ["product_id"]);
    $name_col = first_existing_column($cols, ["user_name", "username", "name"]);
    $rating_col = first_existing_column($cols, ["rating", "star_rating"]);
    $text_col = first_existing_column($cols, ["review_text", "review", "comment", "feedback_description"]);
    $date_col = first_existing_column($cols, ["review_date", "created_at", "date", "feedback_date"]);

    if ($product_col && $name_col && $rating_col && $text_col && $date_col) {
        $summary_query = mysqli_query($en, "SELECT AVG(`$rating_col`) AS avg_rating, COUNT(*) AS review_count FROM reviews WHERE `$product_col` = $product_id");
        if ($summary_query) {
            $summary_row = mysqli_fetch_assoc($summary_query);
            if ($summary_row && $summary_row['review_count'] > 0) {
                $avg_rating = round((float)$summary_row['avg_rating'], 1);
                $review_count = (int)$summary_row['review_count'];
            }
        }

        $review_query = mysqli_query($en, "SELECT `$name_col` AS reviewer_name, `$rating_col` AS reviewer_rating, `$text_col` AS reviewer_text, `$date_col` AS reviewer_date FROM reviews WHERE `$product_col` = $product_id ORDER BY `$date_col` DESC");
        if ($review_query) {
            while ($r = mysqli_fetch_assoc($review_query)) {
                $review_rows[] = $r;
            }
        }
    }
} elseif ($review_table === "feedback") {
    $review_query = mysqli_query($en, "SELECT feedback_description AS reviewer_text, feedback_date AS reviewer_date FROM feedback WHERE product_id = $product_id ORDER BY feedback_date DESC");
    if ($review_query) {
        while ($r = mysqli_fetch_assoc($review_query)) {
            $review_rows[] = [
                "reviewer_name" => "Customer",
                "reviewer_rating" => 5,
                "reviewer_text" => $r['reviewer_text'],
                "reviewer_date" => $r['reviewer_date']
            ];
        }
    }
    $review_count = count($review_rows);
    $avg_rating = $review_count > 0 ? 5.0 : 4.2;
}

function initials_from_name($name)
{
    $parts = preg_split('/\s+/', trim($name));
    $initials = "";
    foreach ($parts as $part) {
        if ($part !== "") {
            $initials .= strtoupper(substr($part, 0, 1));
        }
        if (strlen($initials) >= 2) {
            break;
        }
    }
    return $initials !== "" ? $initials : "U";
}

function star_text($rating)
{
    $rating_int = (int)round($rating);
    $rating_int = max(0, min(5, $rating_int));
    return str_repeat("★", $rating_int) . str_repeat("☆", 5 - $rating_int);
}

function color_to_hex($color_name)
{
    $map = [
        "black" => "#111111",
        "olive" => "#7c7d53",
        "blue" => "#6e8795",
        "tan" => "#b79f7f",
        "dark green" => "#4f6852",
        "green" => "#5d7759",
        "charcoal grey" => "#4a4f58",
        "beige" => "#c6b59b",
        "brown" => "#7c5a3c",
        "grey" => "#888888"
    ];
    $k = strtolower(trim($color_name));
    return isset($map[$k]) ? $map[$k] : "#9a9a9a";
}

$display_price = number_format($product_price);
$display_original_price = number_format($original_price);
$is_in_stock = $product_quantity > 0;
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Details</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <style>
        body { background: #f0ece4; color: #1b1b20; }
        .full-width-page { width: 100%; padding: 20px 28px 40px; }
        .breadcrumb-line { font-size: 13px; color: #77777d; margin-bottom: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; display: flex; align-items: center; gap: 0; }
        .breadcrumb-line a, .breadcrumb-line span { color: #77777d; text-decoration: none; display: inline; }
        .crumb-sep { display: inline-block; margin: 0 6px; color: #8a8a90; }
        .top-layout { display: grid; grid-template-columns: 55% 45%; width: 100%; gap: 18px; }
        .image-area { position: relative; background: #f6f3ee; border: 1px solid #e5e5e5; min-height: 560px; display: flex; align-items: center; justify-content: center; }
        .wishlist-btn { position: absolute; top: 16px; right: 16px; width: 38px; height: 38px; border: 1px solid #d7d7d9; border-radius: 50%; background: #fff; color: #1a1a2e; font-size: 20px; }
        .main-image { max-width: 88%; max-height: 500px; object-fit: contain; }
        .info-panel { background: #fff; border: 1px solid #e5e5e5; padding: 24px; }
        .stock-badge { color: #2f9e44; font-size: 12px; font-weight: 700; letter-spacing: .06em; display: inline-block; margin-bottom: 8px; }
        .product-title { font-size: 36px; line-height: 1.15; margin-bottom: 8px; }
        .rating-line { color: #66666c; margin-bottom: 16px; }
        .stars { color: #b8943f; margin-right: 8px; }
        .price-row { display: flex; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 18px; }
        .current-price { font-size: 34px; font-weight: 700; color: #1a1a2e; }
        .old-price { text-decoration: line-through; color: #7a7a80; font-size: 19px; }
        .save-badge { font-size: 13px; color: #2f9e44; background: #e2f4e4; font-weight: 700; border-radius: 999px; padding: 4px 10px; }
        .spec-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px 14px; margin-bottom: 18px; }
        .spec-label { display: block; font-size: 11px; letter-spacing: .08em; color: #87878d; font-weight: 700; text-transform: uppercase; }
        .spec-value { display: block; font-size: 15px; font-weight: 700; color: #222228; }
        .section-label { font-size: 12px; color: #56565d; font-weight: 700; letter-spacing: .08em; margin-bottom: 8px; }
        .color-swatches { display: flex; gap: 9px; flex-wrap: wrap; margin-bottom: 16px; }
        .swatch { width: 26px; height: 26px; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 0 0 1px #cfcfd2; cursor: pointer; }
        .swatch.active { box-shadow: 0 0 0 2px #1a1a2e; }
        .size-pills { display: flex; gap: 9px; flex-wrap: wrap; margin-bottom: 18px; }
        .size-pill { border: 1px solid #d7d7db; border-radius: 999px; padding: 8px 16px; background: #fff; color: #222228; cursor: pointer; font-size: 13px; }
        .size-pill.active { background: #1a1a2e; border-color: #1a1a2e; color: #fff; }
        .cta-row { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 16px; }
        .btn-cart, .btn-buy, .btn-submit, .btn-custom { width: 100%; border: none; border-radius: 8px; padding: 12px 14px; font-weight: 600; text-align: center; text-decoration: none; display: inline-block; }
        .btn-cart, .btn-submit { background: #1a1a2e; color: #fff; }
        .btn-buy { background: #b8943f; color: #fff; }
        .btn-disabled { background: #a8a8ad !important; color: #f2f2f2 !important; pointer-events: none; cursor: not-allowed; }
        .btn-custom { background: #1a1a2e; color: #b8943f; }
        .out-of-stock-note { margin-top: 8px; color: #b3261e; font-size: 13px; font-weight: 600; }
        .trust-row { border-top: 1px solid #e5e5e5; padding-top: 14px; display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .trust-card { background: #fff; border: 1px solid #e5e5e5; text-align: center; padding: 10px 8px; font-size: 12px; }
        .trust-sub { display: block; color: #818188; font-size: 11px; margin-top: 2px; }
        .tabs-wrap { margin-top: 20px; width: 100%; max-width: none; margin-left: 0; margin-right: 0; padding: 0; }
        .tabs-wrap .nav { width: 100%; max-width: none; margin: 0; padding: 0; }
        .nav-tabs { border-bottom: 1px solid #e5e5e5; width: 100%; max-width: none; margin-left: 0; margin-right: 0; }
        .nav-tabs .nav-link { border: none; border-bottom: 3px solid transparent; color: #68686e; font-weight: 600; padding: 10px 16px; background: transparent; }
        .nav-tabs .nav-link.active { color: #1a1a2e; border-bottom-color: #1a1a2e; font-weight: 700; }
        .tab-card { background: #f7f7f7; border: 1px solid #e5e5e5; padding: 0; margin-top: 12px; width: 100%; max-width: none; margin-left: 0; margin-right: 0; }
        .tab-card .tab-pane { width: 100%; max-width: none; margin-left: 0; margin-right: 0; padding: 24px 40px; }
        .details-grid { display: grid; grid-template-columns: 1fr 1fr; border-top: 1px solid #e5e5e5; width: 100%; }
        .detail-cell { padding: 12px 8px; border-bottom: 1px solid #e5e5e5; }
        .review-layout, .custom-layout { display: grid; grid-template-columns: 55% 45%; gap: 16px; width: 100%; }
        .review-card { background: #fff; border: 1px solid #e5e5e5; padding: 12px; margin-bottom: 12px; }
        .review-head { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; }
        .review-user { display: flex; align-items: center; font-weight: 700; }
        .avatar { width: 34px; height: 34px; border-radius: 50%; background: #e8e8eb; display: inline-flex; align-items: center; justify-content: center; margin-right: 8px; }
        .review-date { font-size: 12px; color: #8a8a90; }
        .review-stars { color: #b8943f; }
        .star-select { font-size: 24px; color: #b8943f; letter-spacing: 2px; cursor: pointer; user-select: none; }
        .summary-panel { background: #f3f3f3; border: 1px solid #e5e5e5; padding: 14px; }
        .custom-size-pills { display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 14px; }
        .custom-size-pill { border: 1px solid #d7d7db; border-radius: 999px; padding: 8px 16px; background: #fff; color: #222228; cursor: pointer; font-size: 13px; }
        .custom-size-pill.active { background: #1a1a2e; border-color: #1a1a2e; color: #fff; }
        .custom-dim-box { border: 1px solid #e5e5e5; background: #fff; padding: 12px; margin-bottom: 14px; display: none; }
        .custom-dim-title { font-size: 13px; font-weight: 600; margin-bottom: 10px; color: #3f3f46; }
        .custom-dim-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .custom-dim-preview { margin-top: 10px; font-size: 13px; color: #585860; }
        .custom-error { margin-top: 8px; color: #c62828; font-size: 13px; min-height: 18px; }
        .custom-toast {
            position: fixed; right: 20px; bottom: 20px; z-index: 9999;
            padding: 10px 14px; border-radius: 8px; color: #fff; font-size: 13px;
            opacity: 0; transform: translateY(8px); transition: all .2s ease;
        }
        .custom-toast.show { opacity: 1; transform: translateY(0); }
        .custom-toast.success { background: #2f9e44; }
        .custom-toast.error { background: #c62828; }
        .summary-title { font-size: 13px; letter-spacing: .08em; font-weight: 800; margin-bottom: 8px; }
        .summary-row { border-bottom: 1px solid #e5e5e5; padding: 10px 0; display: flex; justify-content: space-between; }
        .summary-row:last-child { border-bottom: none; }
        .lead-time { color: #5f7f44; font-weight: 700; }
        .custom-price { font-weight: 800; color: #1a1a2e; }
        @media (max-width: 1100px) {
            .top-layout { grid-template-columns: 1fr; }
            .tab-card .tab-pane { padding: 20px; }
            .review-layout, .custom-layout, .cta-row { grid-template-columns: 1fr; }
            .trust-row { grid-template-columns: repeat(2, 1fr); }
            .custom-dim-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>
    <div class="full-width-page">
        <div class="breadcrumb-line">
            <a href="index.php">Home</a><span class="crumb-sep">/</span><a href="category.php?category=sofa-sitting">Sofa &amp; Sitting</a><span class="crumb-sep">/</span><span><?php echo htmlspecialchars($product_name); ?></span>
        </div>

        <section class="top-layout">
            <div class="image-area">
                <button class="wishlist-btn" type="button" title="Wishlist">&#9825;</button>
                <img class="main-image" src="../images/<?php echo htmlspecialchars($product_img); ?>" alt="<?php echo htmlspecialchars($product_name); ?>">
            </div>

            <div class="info-panel">
                <?php if ($is_in_stock): ?>
                    <span class="stock-badge">&#10003; IN STOCK</span>
                <?php else: ?>
                    <span class="stock-badge" style="color:#c62828;">&#10007; OUT OF STOCK</span>
                <?php endif; ?>
                <h1 class="product-title"><?php echo htmlspecialchars($product_name); ?></h1>
                <div class="rating-line">
                    <span class="stars"><?php echo star_text($avg_rating); ?></span>
                    <?php echo number_format($avg_rating, 1); ?> · <?php echo (int)$review_count; ?> reviews
                </div>

                <div class="price-row">
                    <span class="current-price">₹<?php echo $display_price; ?></span>
                    <span class="old-price">₹<?php echo $display_original_price; ?></span>
                    <span class="save-badge">Save <?php echo $discount_percent; ?>%</span>
                </div>

                <div class="spec-grid">
                    <div><span class="spec-label">BRAND</span><span class="spec-value"><?php echo htmlspecialchars($brand); ?></span></div>
                    <div><span class="spec-label">MATERIAL</span><span class="spec-value"><?php echo htmlspecialchars($material); ?></span></div>
                    <div><span class="spec-label">WEIGHT</span><span class="spec-value"><?php echo htmlspecialchars($weight); ?></span></div>
                    <div><span class="spec-label">ROOM TYPE</span><span class="spec-value"><?php echo htmlspecialchars($room_type); ?></span></div>
                    <div><span class="spec-label">WARRANTY</span><span class="spec-value"><?php echo htmlspecialchars($warranty); ?></span></div>
                    <div><span class="spec-label">SIZE</span><span class="spec-value"><?php echo htmlspecialchars($product_size); ?></span></div>
                </div>

                <div class="section-label">COLOR</div>
                <div class="color-swatches" id="colorSwatches">
                    <?php foreach ($color_options as $index => $color): ?>
                        <?php $active = ($color === $selected_color) || ($index === 0 && empty($selected_color)); ?>
                        <button class="swatch<?php echo $active ? ' active' : ''; ?>" type="button" data-color="<?php echo htmlspecialchars($color); ?>" style="background: <?php echo color_to_hex($color); ?>;" title="<?php echo htmlspecialchars($color); ?>"></button>
                    <?php endforeach; ?>
                </div>

                <div class="section-label">SIZE</div>
                <div class="size-pills" id="sizePills">
                    <?php foreach ($dimension_size_options as $index => $size): ?>
                        <button class="size-pill<?php echo $index === 0 ? ' active' : ''; ?>" type="button" data-size="<?php echo htmlspecialchars($size); ?>"><?php echo htmlspecialchars($size); ?></button>
                    <?php endforeach; ?>
                </div>

                <input type="hidden" id="selectedColor" value="<?php echo htmlspecialchars($selected_color); ?>">
                <input type="hidden" id="selectedSize" value="<?php echo htmlspecialchars($selected_size); ?>">
                <input type="hidden" id="selectedInfoSize" value="<?php echo htmlspecialchars($selected_info_size); ?>">

                <div class="cta-row">
                    <a id="addToCartBtn" class="btn-cart<?php echo $is_in_stock ? '' : ' btn-disabled'; ?>" href="<?php echo $is_in_stock ? 'add_to_cart.php?id=' . $product_id . '&color=' . urlencode($selected_color) . '&size=' . urlencode($selected_info_size) : 'javascript:void(0)'; ?>">Add to Cart</a>
                    <a id="buyNowBtn" class="btn-buy<?php echo $is_in_stock ? '' : ' btn-disabled'; ?>" href="<?php echo $is_in_stock ? 'checkout.php?id=' . $product_id . '&color=' . urlencode($selected_color) . '&size=' . urlencode($selected_info_size) . '&buy_now=1' : 'javascript:void(0)'; ?>">Buy Now</a>
                </div>
                <?php if (!$is_in_stock): ?>
                    <div class="out-of-stock-note">This product is currently unavailable</div>
                <?php endif; ?>

                <div class="trust-row">
                    <div class="trust-card">🚚 Free Delivery<span class="trust-sub">Above ₹50K</span></div>
                    <div class="trust-card">🔄 7 Day<span class="trust-sub">Delivery</span></div>
                    <div class="trust-card">🔒 Secure Pay<span class="trust-sub">100% safe</span></div>
                    <div class="trust-card">🔧 Assembly<span class="trust-sub">By Carpentero</span></div>
                </div>
            </div>
        </section>

        <section class="tabs-wrap">
            <ul class="nav nav-tabs">
                <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tabDetails" type="button">Product Details</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabDescription" type="button">Description</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabReviews" type="button">Reviews (<?php echo (int)$review_count; ?>)</button></li>
                <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tabCustomization" type="button">Customization</button></li>
            </ul>

            <div class="tab-content tab-card">
                <div class="tab-pane fade show active" id="tabDetails">
                    <div class="details-grid">
                        <div class="detail-cell"><span class="spec-label">BRAND</span><span class="spec-value"><?php echo htmlspecialchars($brand); ?></span></div>
                        <div class="detail-cell"><span class="spec-label">MATERIAL</span><span class="spec-value"><?php echo htmlspecialchars($material); ?></span></div>
                        <div class="detail-cell"><span class="spec-label">WEIGHT</span><span class="spec-value"><?php echo htmlspecialchars($weight); ?></span></div>
                        <div class="detail-cell"><span class="spec-label">ROOM TYPE</span><span class="spec-value"><?php echo htmlspecialchars($room_type); ?></span></div>
                        <div class="detail-cell"><span class="spec-label">WARRANTY</span><span class="spec-value"><?php echo htmlspecialchars($warranty); ?></span></div>
                        <div class="detail-cell"><span class="spec-label">ASSEMBLY</span><span class="spec-value"><?php echo htmlspecialchars($assembly); ?></span></div>
                        <div class="detail-cell"><span class="spec-label">PRODUCT SIZE</span><span class="spec-value"><?php echo htmlspecialchars($product_size); ?></span></div>
                        <div class="detail-cell"><span class="spec-label">CATEGORY</span><span class="spec-value"><?php echo htmlspecialchars($category); ?></span></div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tabDescription">
                    <p class="mb-0"><?php echo htmlspecialchars($description); ?></p>
                </div>

                <div class="tab-pane fade" id="tabReviews">
                    <div class="review-layout">
                        <div>
                            <?php if (!empty($review_rows)): ?>
                                <?php foreach ($review_rows as $review): ?>
                                    <?php
                                    $name = isset($review['reviewer_name']) && $review['reviewer_name'] !== "" ? $review['reviewer_name'] : "Customer";
                                    $rating = isset($review['reviewer_rating']) ? (int)$review['reviewer_rating'] : 5;
                                    $text = isset($review['reviewer_text']) ? $review['reviewer_text'] : "";
                                    $date = isset($review['reviewer_date']) ? date("M d, Y", strtotime($review['reviewer_date'])) : date("M d, Y");
                                    ?>
                                    <div class="review-card">
                                        <div class="review-head">
                                            <div class="review-user"><span class="avatar"><?php echo htmlspecialchars(initials_from_name($name)); ?></span><?php echo htmlspecialchars($name); ?></div>
                                            <div class="review-date"><?php echo htmlspecialchars($date); ?></div>
                                        </div>
                                        <div class="review-stars"><?php echo star_text($rating); ?></div>
                                        <p class="mb-0 mt-2"><?php echo htmlspecialchars($text); ?></p>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="review-card">No reviews available yet.</div>
                            <?php endif; ?>
                        </div>

                        <div>
                            <h5 class="mb-3">Leave a Review</h5>
                            <?php if ($review_table === null): ?>
                                <div class="review-card">Review submission is currently unavailable because no review table was found.</div>
                            <?php else: ?>
                                <form method="post" action="">
                                    <div class="mb-2">
                                        <input type="text" class="form-control" name="review_user" placeholder="Your name" required>
                                    </div>
                                    <div class="star-select" id="starSelector">☆☆☆☆☆</div>
                                    <input type="hidden" id="reviewRating" name="review_rating" value="5">
                                    <textarea class="form-control mt-3 mb-3" name="review_text" rows="5" placeholder="Describe your experience with this product..." required></textarea>
                                    <button type="submit" class="btn-submit" name="review_submit">Submit Review</button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="tabCustomization">
                    <div class="custom-layout">
                        <div>
                            <h5 class="mb-3">Customise your order</h5>
                            <form method="post" action="" id="customizationForm">
                                <label class="section-label">SELECT COLOR</label>
                                <select class="form-select mb-3" name="custom_color" id="customColorSelect">
                                    <?php foreach ($color_options as $color): ?>
                                        <option value="<?php echo htmlspecialchars($color); ?>" <?php echo $color === $selected_color ? "selected" : ""; ?>><?php echo htmlspecialchars($color); ?></option>
                                    <?php endforeach; ?>
                                </select>
                                <label class="section-label">SELECT SIZE</label>
                                <div class="custom-size-pills" id="customSizePills">
                                    <?php $pill_sizes = ["Small", "Medium", "Large", "Custom"]; ?>
                                    <?php foreach ($pill_sizes as $pill_size): ?>
                                        <button class="custom-size-pill<?php echo strcasecmp($selected_size, $pill_size) === 0 ? " active" : ""; ?>" type="button" data-size="<?php echo htmlspecialchars($pill_size); ?>"><?php echo htmlspecialchars($pill_size); ?></button>
                                    <?php endforeach; ?>
                                </div>
                                <input type="hidden" name="custom_size" id="customSizeInput" value="<?php echo htmlspecialchars($selected_size); ?>">
                                <div class="custom-dim-box" id="customDimBox">
                                    <div class="custom-dim-title">Enter custom dimensions (cm)</div>
                                    <div class="custom-dim-grid">
                                        <input type="number" class="form-control" id="customHeightInput" name="custom_h" placeholder="e.g. 89" min="1">
                                        <input type="number" class="form-control" id="customWidthInput" name="custom_w" placeholder="e.g. 76" min="1">
                                        <input type="number" class="form-control" id="customDepthInput" name="custom_d" placeholder="e.g. 71" min="1">
                                    </div>
                                    <div class="custom-dim-preview" id="customDimPreview">H 89 x W 76 x D 71 cm</div>
                                </div>
                                <button type="button" class="btn-custom" name="customization_submit" id="confirmCustomizationBtn">Confirm Customization</button>
                                <div class="custom-error" id="customizationError"></div>
                            </form>
                        </div>
                        <div class="summary-panel">
                            <div class="summary-title">CUSTOM ORDER SUMMARY</div>
                            <div class="summary-row"><span>Color</span><span id="summaryColor"><?php echo htmlspecialchars($selected_color); ?></span></div>
                            <div class="summary-row"><span>Size</span><span id="summarySize"><?php echo htmlspecialchars($selected_size); ?></span></div>
                            <div class="summary-row"><span>Lead Time</span><span class="lead-time">10-14 days</span></div>
                            <div class="summary-row"><span>Custom Price</span><span class="custom-price" id="summaryPrice">₹<?php echo number_format((int)round($product_price)); ?></span></div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script>
        (function () {
            const productId = <?php echo (int)$product_id; ?>;
            const selectedColorInput = document.getElementById("selectedColor");
            const selectedSizeInput = document.getElementById("selectedSize");
            const selectedInfoSizeInput = document.getElementById("selectedInfoSize");
            const addToCartBtn = document.getElementById("addToCartBtn");
            const buyNowBtn = document.getElementById("buyNowBtn");
            const customizationForm = document.getElementById("customizationForm");
            const confirmCustomizationBtn = document.getElementById("confirmCustomizationBtn");
            const customizationError = document.getElementById("customizationError");
            const swatches = document.querySelectorAll("#colorSwatches .swatch");
            const sizePills = document.querySelectorAll("#sizePills .size-pill");
            const customColorSelect = document.getElementById("customColorSelect");
            const customSizeInput = document.getElementById("customSizeInput");
            const customSizePills = document.querySelectorAll("#customSizePills .custom-size-pill");
            const customDimBox = document.getElementById("customDimBox");
            const customHeightInput = document.getElementById("customHeightInput");
            const customWidthInput = document.getElementById("customWidthInput");
            const customDepthInput = document.getElementById("customDepthInput");
            const customDimPreview = document.getElementById("customDimPreview");
            const summaryColor = document.getElementById("summaryColor");
            const summarySize = document.getElementById("summarySize");
            const summaryPrice = document.getElementById("summaryPrice");
            const originalPrice = <?php echo (float)$product_price; ?>;
            const addToCartBase = "add_to_cart.php?id=<?php echo $product_id; ?>";
            const buyNowBase = "checkout.php?id=<?php echo $product_id; ?>&buy_now=1";

            function encode(value) {
                return encodeURIComponent(value || "");
            }

            function customPriceForSize(size) {
                const key = (size || "").toLowerCase();
                const map = { small: 0.85, medium: 1.0, large: 1.3, custom: 1.2 };
                return Math.round(originalPrice * (map[key] || 1.0));
            }

            function updateButtons() {
                const color = selectedColorInput.value;
                const size = selectedInfoSizeInput ? selectedInfoSizeInput.value : selectedSizeInput.value;
                addToCartBtn.href = addToCartBase + "&color=" + encode(color) + "&size=" + encode(size);
                buyNowBtn.href = buyNowBase + "&color=" + encode(color) + "&size=" + encode(size);
            }

            function updateSummary() {
                if (summaryColor) summaryColor.textContent = customColorSelect.value;
                if (summarySize) summarySize.textContent = selectedSizeInput.value;
                if (summaryPrice) summaryPrice.textContent = "₹" + customPriceForSize(selectedSizeInput.value).toLocaleString("en-IN");
            }

            function showToast(message, type) {
                const toast = document.createElement("div");
                toast.className = "custom-toast " + (type === "error" ? "error" : "success");
                toast.textContent = message;
                document.body.appendChild(toast);
                requestAnimationFrame(function () { toast.classList.add("show"); });
                setTimeout(function () {
                    toast.classList.remove("show");
                    setTimeout(function () { toast.remove(); }, 220);
                }, 2200);
            }

            function updateCustomDimPreview() {
                if (!customDimPreview) return;
                const h = (customHeightInput && customHeightInput.value) ? customHeightInput.value : "89";
                const w = (customWidthInput && customWidthInput.value) ? customWidthInput.value : "76";
                const d = (customDepthInput && customDepthInput.value) ? customDepthInput.value : "71";
                customDimPreview.textContent = "H " + h + " x W " + w + " x D " + d + " cm";
            }

            function syncCustomSizeUI(size) {
                if (customSizeInput) customSizeInput.value = size;
                customSizePills.forEach(function (pill) {
                    pill.classList.toggle("active", pill.getAttribute("data-size") === size);
                });
                if (customDimBox) {
                    customDimBox.style.display = size.toLowerCase() === "custom" ? "block" : "none";
                }
            }

            function validateCustomization() {
                if (customizationError) customizationError.textContent = "";
                const color = customColorSelect ? customColorSelect.value.trim() : "";
                const size = selectedSizeInput.value.trim();
                if (!color) {
                    if (customizationError) customizationError.textContent = "Please select a color.";
                    return false;
                }
                if (!size) {
                    if (customizationError) customizationError.textContent = "Please select a size.";
                    return false;
                }
                if (size.toLowerCase() === "custom") {
                    const h = customHeightInput ? customHeightInput.value.trim() : "";
                    const w = customWidthInput ? customWidthInput.value.trim() : "";
                    const d = customDepthInput ? customDepthInput.value.trim() : "";
                    if (!h || !w || !d) {
                        if (customizationError) customizationError.textContent = "Please enter Height, Width, and Depth for custom size.";
                        return false;
                    }
                }
                return true;
            }

            function getCustomizationSizePayload() {
                const size = selectedSizeInput.value.trim();
                if (size.toLowerCase() !== "custom") return size.toLowerCase();
                const h = customHeightInput ? customHeightInput.value.trim() : "";
                const w = customWidthInput ? customWidthInput.value.trim() : "";
                const d = customDepthInput ? customDepthInput.value.trim() : "";
                return "Custom (H" + h + " x W" + w + " x D" + d + " cm)";
            }

            function incrementCartCount() {
                const candidates = document.querySelectorAll("[data-cart-count], #cart-count, .cart-count, .cart-badge");
                candidates.forEach(function (el) {
                    const val = parseInt((el.textContent || "").replace(/[^\d]/g, ""), 10);
                    if (!isNaN(val)) el.textContent = String(val + 1);
                });
            }

            swatches.forEach(function (swatch) {
                swatch.addEventListener("click", function () {
                    swatches.forEach(function (item) { item.classList.remove("active"); });
                    swatch.classList.add("active");
                    const color = swatch.getAttribute("data-color");
                    selectedColorInput.value = color;
                    if (customColorSelect) customColorSelect.value = color;
                    updateButtons();
                    updateSummary();
                });
            });

            sizePills.forEach(function (pill) {
                pill.addEventListener("click", function () {
                    sizePills.forEach(function (item) { item.classList.remove("active"); });
                    pill.classList.add("active");
                    const size = pill.getAttribute("data-size");
                    if (selectedInfoSizeInput) {
                        selectedInfoSizeInput.value = size;
                    }
                    updateButtons();
                });
            });

            if (customColorSelect) {
                customColorSelect.addEventListener("change", function () {
                    selectedColorInput.value = customColorSelect.value;
                    swatches.forEach(function (item) {
                        item.classList.toggle("active", item.getAttribute("data-color") === customColorSelect.value);
                    });
                    updateButtons();
                    updateSummary();
                });
            }

            customSizePills.forEach(function (pill) {
                pill.addEventListener("click", function () {
                    const size = pill.getAttribute("data-size");
                    selectedSizeInput.value = size;
                    sizePills.forEach(function (item) {
                        item.classList.toggle("active", item.getAttribute("data-size") === size);
                    });
                    syncCustomSizeUI(size);
                    updateButtons();
                    updateSummary();
                });
            });

            [customHeightInput, customWidthInput, customDepthInput].forEach(function (input) {
                if (!input) return;
                input.addEventListener("input", updateCustomDimPreview);
            });

            if (confirmCustomizationBtn && customizationForm) {
                confirmCustomizationBtn.addEventListener("click", function () {
                    if (!validateCustomization()) return;
                    const payload = new URLSearchParams();
                    payload.append("product_id", String(productId));
                    payload.append("customization_color", customColorSelect.value.trim());
                    payload.append("customization_size", getCustomizationSizePayload());
                    payload.append("custom_price", String(customPriceForSize(selectedSizeInput.value)));

                    confirmCustomizationBtn.disabled = true;
                    fetch("save_customization.php", {
                        method: "POST",
                        headers: { "Content-Type": "application/x-www-form-urlencoded;charset=UTF-8" },
                        body: payload.toString()
                    })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                        if (data.status === "success") {
                            const customPriceValue = customPriceForSize(selectedSizeInput.value);
                            const addParams = new URLSearchParams();
                            addParams.append("id", String(productId));
                            addParams.append("color", customColorSelect.value.trim());
                            addParams.append("size", getCustomizationSizePayload());
                            addParams.append("custom_price", String(customPriceValue));
                            if (data.customization_id) {
                                addParams.append("customization_id", String(data.customization_id));
                            }

                            fetch("add_to_cart.php?" + addParams.toString(), { method: "GET" })
                                .then(function () {
                                    showToast("Customized product added to cart!", "success");
                                    incrementCartCount();
                                    const oldText = confirmCustomizationBtn.textContent;
                                    confirmCustomizationBtn.textContent = "Added to Cart ✓";
                                    setTimeout(function () { confirmCustomizationBtn.textContent = oldText; }, 3000);
                                    if (customizationError) customizationError.textContent = "";
                                })
                                .catch(function () {
                                    if (customizationError) customizationError.textContent = "Customization saved, but cart update failed.";
                                    showToast("Customization saved, but cart update failed.", "error");
                                });
                        } else {
                            if (customizationError) customizationError.textContent = data.message || "Unable to save customization.";
                            showToast(data.message || "Unable to save customization.", "error");
                        }
                    })
                    .catch(function () {
                        if (customizationError) customizationError.textContent = "Something went wrong. Please try again.";
                        showToast("Something went wrong. Please try again.", "error");
                    })
                    .finally(function () {
                        confirmCustomizationBtn.disabled = false;
                    });
                });
            }

            const starSelector = document.getElementById("starSelector");
            const reviewRating = document.getElementById("reviewRating");
            if (starSelector && reviewRating) {
                let selected = 5;
                function paintStars(count) {
                    starSelector.textContent = "★★★★★".slice(0, count) + "☆☆☆☆☆".slice(0, 5 - count);
                }
                paintStars(selected);
                starSelector.addEventListener("click", function (e) {
                    const rect = starSelector.getBoundingClientRect();
                    const x = e.clientX - rect.left;
                    const starWidth = rect.width / 5;
                    selected = Math.max(1, Math.min(5, Math.ceil(x / starWidth)));
                    reviewRating.value = selected;
                    paintStars(selected);
                });
            }

            updateButtons();
            syncCustomSizeUI(selectedSizeInput.value);
            updateCustomDimPreview();
            updateSummary();
        })();
    </script>
</body>
</html>

<?php include_once("footer.php"); ?>
