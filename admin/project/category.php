<?php session_start(); ?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<style>
.pg-label { display:block; font-size:11px; font-weight:600; color:#6b7280; text-transform:uppercase; letter-spacing:.05em; margin-bottom:6px; }
.pg-input  { width:100%; height:40px; padding:0 12px; border:0.5px solid #e5e7eb; border-radius:8px; font-size:13px; color:#1e2130; background:#fff; outline:none; transition:border-color .18s,box-shadow .18s; font-family:'Inter',sans-serif; }
.pg-input:focus { border-color:#b8943f; box-shadow:0 0 0 3px rgba(184,148,63,.12); }
.btn-primary-wc { background:#1a1a2e; color:#fff; border:none; padding:10px 22px; border-radius:8px; font-size:13px; font-weight:500; cursor:pointer; font-family:'Inter',sans-serif; transition:background .18s; }
.btn-primary-wc:hover { background:#2d2d4e; }

/* Inline add form */
.cat-add-form { display:flex; align-items:flex-end; gap:12px; flex-wrap:wrap; }
.cat-add-form > div { flex:1; min-width:200px; }

/* Table */
.pg-table-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px; }
.pg-table-title  { font-size:15px; font-weight:600; color:#1e2130; margin:0; }
.pg-table-count  { font-size:12px; color:#9ca3af; margin:3px 0 0; }
.pg-table { width:100%; border-collapse:collapse; font-size:13px; }
.pg-table th { padding:10px 14px; font-size:11px; font-weight:500; color:#9ca3af; text-transform:uppercase; letter-spacing:.05em; text-align:left; background:#f8f9fb; border-bottom:0.5px solid #e5e7eb; }
.pg-table td { padding:12px 14px; color:#374151; border-bottom:0.5px solid #f0f0f0; vertical-align:middle; }
.pg-table tbody tr:last-child td { border-bottom:none; }
.pg-table tbody tr:hover td { background:#f8f9fb; }
.action-edit { color:#1a1a2e; font-size:12px; font-weight:500; text-decoration:none; border:0.5px solid #1a1a2e; padding:4px 12px; border-radius:6px; }
.action-edit:hover { background:#1a1a2e; color:#fff; }
.action-del  { color:#c0392b; font-size:12px; font-weight:500; text-decoration:none; }
.action-del:hover  { text-decoration:underline; }
.action-sep  { color:#d1d5db; margin:0 4px; }
.pg-msg-success { color:#22c55e; font-size:13px; margin-top:12px; padding:10px 14px; background:#f0fdf4; border-radius:8px; border-left:3px solid #22c55e; }
</style>

<!-- ── Add Category Card ─────────────────── -->
<div class="wc-card" style="margin-bottom:20px;">
  <h2 class="wc-card-title" style="margin-bottom:18px;">Add Category</h2>
  <form action="ins_category.php" method="post">
    <div class="cat-add-form">
      <div>
        <label class="pg-label" for="category_name">Category name</label>
        <input class="pg-input" id="category_name" type="text" name="category_name" placeholder="e.g. Dining Table" required>
      </div>
      <div style="flex:0;">
        <input class="btn-primary-wc" type="submit" value="Add Category" name="btn">
      </div>
    </div>
    <?php
    if (isset($_SESSION['msg'])) {
      echo '<p class="pg-msg-success">' . htmlspecialchars((string)$_SESSION['msg'], ENT_QUOTES, 'UTF-8') . '</p>';
      unset($_SESSION['msg']);
    }
    ?>
  </form>
</div>

<!-- ── Category Table Card ──────────────── -->
<?php
$cn = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_connect_error());
$sql    = "SELECT * FROM category";
$result = mysqli_query($cn, $sql);
$n      = mysqli_num_rows($result);
?>

<div class="wc-card">
  <div class="pg-table-header">
    <div>
      <p class="pg-table-title">All Categories</p>
      <p class="pg-table-count"><?php echo (int)$n; ?> categories</p>
    </div>
  </div>
  <div class="wc-table-wrap">
    <table class="pg-table">
      <thead>
        <tr>
          <th>#</th>
          <th>Category Name</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td style="color:#9ca3af;"><?php echo (int)$row['category_id']; ?></td>
          <td style="font-weight:600;"><?php echo htmlspecialchars($row['category_name'], ENT_QUOTES, 'UTF-8'); ?></td>
          <td>
            <a class="action-edit" href="edit_category.php?category_id=<?php echo (int)$row['category_id']; ?>">Edit</a>
            <span class="action-sep">|</span>
            <a class="action-del" href="del_category.php?category_id=<?php echo (int)$row['category_id']; ?>" onclick="return confirm('Delete this category?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; mysqli_close($cn); ?>
      </tbody>
    </table>
  </div>
</div>

<?php include_once("inc/footer.php"); ?>
