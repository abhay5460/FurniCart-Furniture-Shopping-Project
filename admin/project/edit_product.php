
<?php
session_start();

if (!isset($_GET['product_id'])) {
    header("Location: product.php");
    exit();
}

$product_id = $_GET['product_id'];

$cn = mysqli_connect("localhost:3307", "root", "", "project");
$sql = "SELECT p.product_id, p.category_id, category_name, product_name, product_price, product_quantity, product_size, product_img FROM product p, category c, product_image pi WHERE p.category_id = c.category_id AND p.product_id = pi.product_id AND p.product_id = $product_id";
$result = mysqli_query($cn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: product.php");
    exit();
}

$product = mysqli_fetch_assoc($result);

// Fetch categories for the dropdown
$cat_sql = "SELECT * FROM category";
$cat_result = mysqli_query($cn, $cat_sql);

if (isset($_POST['btn'])) {
    $product_name = mysqli_real_escape_string($cn, $_POST['product_name']);
    $product_size = mysqli_real_escape_string($cn, $_POST['product_size']);
    $product_quantity = mysqli_real_escape_string($cn, $_POST['product_quantity']);
    $category_name = mysqli_real_escape_string($cn, $_POST['category_name']);
    $product_price = mysqli_real_escape_string($cn, $_POST['product_price']);
    
    // Handle optional image upload
    $product_img = $product['product_img'];
    if (isset($_FILES['product_img']) && $_FILES['product_img']['size'] > 0) {
        $product_img = $_FILES['product_img']['name'];
        move_uploaded_file($_FILES['product_img']['tmp_name'], "../images/" . $product_img);
    }

    $update_sql = "UPDATE product p
    JOIN category c ON p.category_id = c.category_id
    JOIN product_image pi ON p.product_id = pi.product_id
    SET p.product_name = '$product_name', 
    p.product_size = '$product_size', 
    p.product_quantity = '$product_quantity', 
    p.product_price = '$product_price',
    pi.product_img = '$product_img',
    c.category_name = '$category_name'
    WHERE p.product_id = $product_id";

    if (mysqli_query($cn, $update_sql)) {
        $_SESSION['msg'] = "Product updated successfully!";
        header("Location: product.php");
        exit();
    } else {
        $_SESSION['msg'] = "Error updating product: " . mysqli_error($cn);
    }
}

mysqli_close($cn);
?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<style>
.wc-form-group { display: flex; flex-direction: column; gap: 6px; }
.wc-label { font-size: 11px; font-weight: 600; color: #9ca3af; text-transform: uppercase; letter-spacing: 0.05em; }
.wc-input, .wc-select { width: 100%; padding: 10px 14px; border: 1px solid #e5e7eb; border-radius: 8px; font-size: 13px; font-family: 'Inter', sans-serif; color: #1e2130; outline: none; transition: border-color 0.15s, box-shadow 0.15s; background: #fff; }
.wc-input:focus, .wc-select:focus { border-color: #b8943f; box-shadow: 0 0 0 3px rgba(184,148,63,0.12); }
.wc-select { appearance: none; background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='12' viewBox='0 0 24 24' fill='none' stroke='%236b7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpolyline points='6 9 12 15 18 9'/%3E%3C/svg%3E"); background-repeat: no-repeat; background-position: right 14px center; padding-right: 36px; cursor: pointer; }
.wc-form-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; }
.wc-form-actions { margin-top: 24px; padding-top: 20px; border-top: 1px solid #f3f4f6; display: flex; gap: 12px; align-items: center; justify-content: flex-end; }
.wc-btn { display: inline-flex; align-items: center; justify-content: center; padding: 10px 20px; border-radius: 8px; font-size: 13px; font-weight: 600; cursor: pointer; font-family: 'Inter', sans-serif; text-decoration: none; transition: all 0.2s; }
.wc-btn-primary { background: #1a1a2e; color: #fff; border: none; }
.wc-btn-primary:hover { background: #2d2d4e; }
.wc-btn-secondary { background: transparent; color: #374151; border: 1px solid #d1d5db; }
.wc-btn-secondary:hover { background: #f3f4f6; color: #111827; }
.wc-img-preview { width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #e5e7eb; background: #f9fafb; margin-bottom: 8px; display: block; }
.wc-hint { font-size: 11px; color: #6b7280; margin-top: 4px; }
</style>

<div class="wc-page">
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 20px; font-weight: 600; color: #1e2130; margin: 0 0 4px;">Edit product</h1>
        <p style="font-size: 13px; color: #6b7280; margin: 0;">Update product details</p>
    </div>

    <div class="wc-card">
        <form action="" method="post" enctype="multipart/form-data">
            <div class="wc-form-grid">
                <div class="wc-form-group">
                    <label class="wc-label" for="product_name">Product name</label>
                    <input class="wc-input" id="product_name" type="text" name="product_name" value="<?php echo htmlspecialchars($product['product_name'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                
                <div class="wc-form-group">
                    <label class="wc-label" for="category_name">Category name</label>
                    <select class="wc-select" id="category_name" name="category_name" required>
                        <?php 
                        if ($cat_result) {
                            while ($cat = mysqli_fetch_assoc($cat_result)) {
                                $selected = ($cat['category_name'] == $product['category_name']) ? 'selected' : '';
                                echo '<option value="' . htmlspecialchars($cat['category_name'], ENT_QUOTES, 'UTF-8') . '" ' . $selected . '>' . htmlspecialchars($cat['category_name'], ENT_QUOTES, 'UTF-8') . '</option>';
                            }
                        }
                        ?>
                    </select>
                </div>

                <div class="wc-form-group">
                    <label class="wc-label" for="product_price">Product price (₹)</label>
                    <input class="wc-input" id="product_price" type="number" name="product_price" value="<?php echo htmlspecialchars($product['product_price'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="wc-form-group">
                    <label class="wc-label" for="product_quantity">Product quantity</label>
                    <input class="wc-input" id="product_quantity" type="number" name="product_quantity" value="<?php echo htmlspecialchars($product['product_quantity'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="wc-form-group">
                    <label class="wc-label" for="product_size">Product size</label>
                    <input class="wc-input" id="product_size" type="text" name="product_size" value="<?php echo htmlspecialchars($product['product_size'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>

                <div class="wc-form-group">
                    <label class="wc-label" for="product_img">Product image</label>
                    <?php 
                    $img_src = !empty($product['product_img']) ? '../images/' . htmlspecialchars($product['product_img'], ENT_QUOTES, 'UTF-8') : '../images/placeholder.jpg';
                    ?>
                    <img src="<?php echo $img_src; ?>" alt="Current Product Image" class="wc-img-preview">
                    <input class="wc-input" style="padding: 6px 10px;" id="product_img" type="file" name="product_img" accept="image/*">
                    <div class="wc-hint">Leave empty to keep current image</div>
                </div>
            </div>
            
            <div class="wc-form-actions">
                <a class="wc-btn wc-btn-secondary" href="product.php">Cancel</a>
                <input class="wc-btn wc-btn-primary" type="submit" name="btn" value="Update Product">
            </div>
        </form>
        <?php
        if (isset($_SESSION['msg'])) {
            echo '<p style="margin-top: 16px; font-size: 13px; color: #16a34a; font-weight: 500;">' . htmlspecialchars((string) $_SESSION['msg'], ENT_QUOTES, 'UTF-8') . '</p>';
            unset($_SESSION['msg']);
        }
        ?>
    </div>
</div>

<?php include_once("inc/footer.php"); ?>
