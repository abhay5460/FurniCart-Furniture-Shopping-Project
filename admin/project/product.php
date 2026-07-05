<?php session_start(); ?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<!-- ── Page styles ── -->
<style>
.pg-form-grid {
  display: grid;
  grid-template-columns: repeat(3, 1fr);
  gap: 16px 20px;
  margin-bottom: 20px;
}
@media (max-width: 900px) { .pg-form-grid { grid-template-columns: repeat(2, 1fr); } }
@media (max-width: 580px) { .pg-form-grid { grid-template-columns: 1fr; } }

.pg-label {
  display: block;
  font-size: 11px;
  font-weight: 600;
  color: #6b7280;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  margin-bottom: 6px;
}
.pg-input, .pg-select {
  width: 100%;
  height: 40px;
  padding: 0 12px;
  border: 0.5px solid #e5e7eb;
  border-radius: 8px;
  font-size: 13px;
  color: #1e2130;
  background: #fff;
  outline: none;
  transition: border-color 0.18s, box-shadow 0.18s;
  font-family: 'Inter', sans-serif;
}
.pg-input:focus, .pg-select:focus {
  border-color: #b8943f;
  box-shadow: 0 0 0 3px rgba(184,148,63,0.12);
}
.pg-input[type="file"] { height: auto; padding: 8px 12px; cursor: pointer; }
.pg-form-actions {
  display: flex;
  justify-content: flex-end;
  gap: 10px;
  padding-top: 4px;
}
.btn-primary-wc {
  background: #1a1a2e;
  color: #fff;
  border: none;
  padding: 10px 22px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  font-family: 'Inter', sans-serif;
  transition: background 0.18s;
}
.btn-primary-wc:hover { background: #2d2d4e; }
.btn-cancel-wc {
  color: #1a1a2e;
  background: none;
  border: 0.5px solid #1a1a2e;
  padding: 10px 18px;
  border-radius: 8px;
  font-size: 13px;
  font-weight: 500;
  cursor: pointer;
  font-family: 'Inter', sans-serif;
}

/* Table styles */
.pg-table-header {
  display: flex;
  align-items: center;
  justify-content: space-between;
  margin-bottom: 16px;
  flex-wrap: wrap;
  gap: 10px;
}
.pg-table-title { font-size: 15px; font-weight: 600; color: #1e2130; margin: 0; }
.pg-table-count { font-size: 12px; color: #9ca3af; margin: 3px 0 0; }
.pg-search {
  padding: 8px 14px;
  border: 0.5px solid #e5e7eb;
  border-radius: 8px;
  font-size: 13px;
  width: 220px;
  outline: none;
  font-family: 'Inter', sans-serif;
  color: #1e2130;
}
.pg-search:focus { border-color: #b8943f; box-shadow: 0 0 0 3px rgba(184,148,63,0.12); }
.pg-table { width: 100%; border-collapse: collapse; font-size: 13px; }
.pg-table th {
  padding: 10px 14px;
  font-size: 11px;
  font-weight: 500;
  color: #9ca3af;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  text-align: left;
  background: #f8f9fb;
  border-bottom: 0.5px solid #e5e7eb;
  white-space: nowrap;
}
.pg-table td {
  padding: 12px 14px;
  color: #374151;
  border-bottom: 0.5px solid #f0f0f0;
  vertical-align: middle;
}
.pg-table tbody tr:last-child td { border-bottom: none; }
.pg-table tbody tr:hover td { background: #f8f9fb; }
.pg-product-img { width: 44px; height: 44px; object-fit: cover; border-radius: 8px; border: 0.5px solid #e5e7eb; }

/* Category pills */
.cat-pill {
  display: inline-block;
  padding: 3px 10px;
  border-radius: 20px;
  font-size: 11px;
  font-weight: 600;
}
.cat-sofa      { background: #e1f5ee; color: #0f6e56; }
.cat-stool     { background: #fef3c7; color: #92400e; }
.cat-chair     { background: #ede9fe; color: #5b21b6; }
.cat-diningtable, .cat-table { background: #dbeafe; color: #1e40af; }
.cat-bed       { background: #fce7f3; color: #9d174d; }
.cat-wardrope, .cat-cabinet { background: #f0fdf4; color: #166534; }
.cat-default   { background: #f3f4f6; color: #374151; }

/* Out of stock badge */
.oos-badge { background: #FCEBEB; color: #791F1F; padding: 2px 8px; border-radius: 12px; font-size: 11px; font-weight: 600; }

/* Action links */
.action-edit { color: #1a1a2e; font-size: 12px; font-weight: 500; text-decoration: none; border: 0.5px solid #1a1a2e; padding: 4px 12px; border-radius: 6px; }
.action-edit:hover { background: #1a1a2e; color: #fff; }
.action-del  { color: #c0392b; font-size: 12px; font-weight: 500; text-decoration: none; background: none; border: none; cursor: pointer; padding: 4px 4px; }
.action-del:hover { text-decoration: underline; }
.action-sep  { color: #d1d5db; margin: 0 2px; }

/* Success message */
.pg-msg-success { color: #22c55e; font-size: 13px; margin-top: 12px; padding: 10px 14px; background: #f0fdf4; border-radius: 8px; border-left: 3px solid #22c55e; }
</style>

<!-- ── Add Product Card ────────────────────── -->
<div class="wc-card" style="margin-bottom:20px;">
  <h2 class="wc-card-title" style="margin-bottom:18px;">Add New Product</h2>
  <form action="ins_product.php" method="post" enctype="multipart/form-data">
    <div class="pg-form-grid">
      <div>
        <label class="pg-label" for="product_name">Product Name</label>
        <input class="pg-input" id="product_name" type="text" name="product_name" placeholder="e.g. Sleek Sofa" required>
      </div>
      <div>
        <label class="pg-label" for="product_size">Size</label>
        <input class="pg-input" id="product_size" type="text" name="product_size" placeholder="H 80 x W 120 x D 60" required>
      </div>
      <div>
        <label class="pg-label" for="product_quantity">Quantity</label>
        <input class="pg-input" id="product_quantity" type="text" name="product_quantity" placeholder="1" required>
      </div>
      <div>
        <label class="pg-label" for="category_id">Category</label>
        <select class="pg-select" id="category_id" name="category_id" required>
          <option value="" disabled selected>Select category</option>
          <?php
          $cn = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_connect_error());
          $res = mysqli_query($cn, "SELECT * FROM category");
          while ($arr = mysqli_fetch_array($res)) {
            echo '<option value="' . (int)$arr['category_id'] . '">' . htmlspecialchars($arr['category_name'], ENT_QUOTES, 'UTF-8') . '</option>';
          }
          mysqli_close($cn);
          ?>
        </select>
      </div>
      <div>
        <label class="pg-label" for="product_price">Price (₹)</label>
        <input class="pg-input" id="product_price" type="text" name="product_price" placeholder="0" required>
      </div>
      <div>
        <label class="pg-label" for="file">Product Image</label>
        <input class="pg-input" id="file" type="file" name="file" required>
      </div>
    </div>
    <div class="pg-form-actions">
      <button type="reset" class="btn-cancel-wc">Cancel</button>
      <input class="btn-primary-wc" type="submit" value="Add Product" name="btn">
    </div>
    <?php
    if (isset($_SESSION['msg'])) {
      echo '<p class="pg-msg-success">' . htmlspecialchars((string)$_SESSION['msg'], ENT_QUOTES, 'UTF-8') . '</p>';
      unset($_SESSION['msg']);
    }
    ?>
  </form>
</div>

<!-- ── Products Table Card ────────────────── -->
<?php
$cn2 = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_connect_error());
$sql = "SELECT p.product_id, category_name, product_name, product_price, product_quantity, product_size, product_img
        FROM product p, category c, product_image pi
        WHERE p.category_id = c.category_id AND p.product_id = pi.product_id";
$result = mysqli_query($cn2, $sql);
$rowCount = mysqli_num_rows($result);
?>

<div class="wc-card">
  <div class="pg-table-header">
    <div>
      <p class="pg-table-title">Products</p>
      <p class="pg-table-count"><?php echo (int)$rowCount; ?> items</p>
    </div>
    <input type="search" class="pg-search" id="wcProductSearch" placeholder="Search products…" autocomplete="off">
  </div>
  <div class="wc-table-wrap">
    <table class="pg-table" id="wcProductTable">
      <thead>
        <tr>
          <th>Image</th>
          <th>Product Name</th>
          <th>Size</th>
          <th>Qty</th>
          <th>Category</th>
          <th>Price</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php
        while ($row = mysqli_fetch_array($result)) {
          $catRaw = strtolower(trim((string)$row['category_name']));
          // Map to CSS class
          $catClass = 'cat-default';
          foreach (['sofa','stool','chair','diningtable','table','bed','wardrope','cabinet'] as $tok) {
            if (strpos($catRaw, $tok) !== false) { $catClass = 'cat-' . $tok; break; }
          }
          $qty = (int)$row['product_quantity'];
        ?>
        <tr>
          <td><img class="pg-product-img" src="../images/<?php echo htmlspecialchars($row['product_img'], ENT_QUOTES, 'UTF-8'); ?>" alt="product"></td>
          <td style="font-weight:500;"><?php echo htmlspecialchars(trim($row['product_name']), ENT_QUOTES, 'UTF-8'); ?></td>
          <td style="color:#6b7280;font-size:12px;"><?php echo htmlspecialchars($row['product_size'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td>
            <?php if ($qty === 0): ?>
              <span class="oos-badge">Out of stock</span>
            <?php else: ?>
              <?php echo $qty; ?>
            <?php endif; ?>
          </td>
          <td><span class="cat-pill <?php echo $catClass; ?>"><?php echo htmlspecialchars($row['category_name'], ENT_QUOTES, 'UTF-8'); ?></span></td>
          <td style="font-weight:600;">₹<?php echo number_format((float)$row['product_price']); ?></td>
          <td>
            <a class="action-edit" href="edit_product.php?product_id=<?php echo (int)$row['product_id']; ?>">Edit</a>
            <span class="action-sep">|</span>
            <a class="action-del" href="del_product.php?product_id=<?php echo (int)$row['product_id']; ?>" onclick="return confirm('Delete this product?')">Delete</a>
          </td>
        </tr>
        <?php } mysqli_close($cn2); ?>
      </tbody>
    </table>
  </div>
</div>

<script>
(function () {
  var q = document.getElementById('wcProductSearch');
  var table = document.getElementById('wcProductTable');
  if (!q || !table) return;
  q.addEventListener('input', function () {
    var term = q.value.toLowerCase();
    table.querySelectorAll('tbody tr').forEach(function (tr) {
      tr.style.display = !term || tr.textContent.toLowerCase().includes(term) ? '' : 'none';
    });
  });
})();
</script>

<?php include_once("inc/footer.php"); ?>
