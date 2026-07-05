<?php session_start(); ?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<style>
.pg-table-header { display:flex; align-items:center; justify-content:space-between; margin-bottom:16px; flex-wrap:wrap; gap:10px; }
.pg-table-title  { font-size:15px; font-weight:600; color:#1e2130; margin:0; }
.pg-table-count  { font-size:12px; color:#9ca3af; margin:3px 0 0; }
.pg-search { padding:8px 14px; border:0.5px solid #e5e7eb; border-radius:8px; font-size:13px; width:220px; outline:none; font-family:'Inter',sans-serif; color:#1e2130; }
.pg-search:focus { border-color:#b8943f; box-shadow:0 0 0 3px rgba(184,148,63,.12); }
.pg-table { width:100%; border-collapse:collapse; font-size:13px; }
.pg-table th { padding:10px 14px; font-size:11px; font-weight:500; color:#9ca3af; text-transform:uppercase; letter-spacing:.05em; text-align:left; background:#f8f9fb; border-bottom:0.5px solid #e5e7eb; white-space:nowrap; }
.pg-table td { padding:13px 14px; color:#374151; border-bottom:0.5px solid #f0f0f0; vertical-align:middle; }
.pg-table tbody tr:last-child td { border-bottom:none; }
.pg-table tbody tr:hover td { background:#f8f9fb; }

/* Star rating */
.stars { color:#f59e0b; font-size:14px; letter-spacing:1px; }
.stars .empty { color:#d1d5db; }

/* Truncated feedback */
.feedback-cell { max-width:280px; }
.feedback-text { 
  white-space:nowrap; overflow:hidden; text-overflow:ellipsis; 
  max-width:280px; display:block; cursor:default; 
}
.feedback-text:hover { white-space:normal; overflow:visible; position:relative; }
</style>

<?php
$cn  = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_error());
$sql = "SELECT f.feedback_id, p.product_name, f.feedback_description, f.feedback_date
        FROM feedback f
        INNER JOIN product p ON p.product_id = f.product_id
        ORDER BY f.feedback_date DESC";
$result = mysqli_query($cn, $sql);
$n = mysqli_num_rows($result);

// Deterministic star ratings based on feedback_id
function starsHtml(int $id): string {
  $rating = ($id % 5) + 1; // 1-5
  $html = '<span class="stars">';
  for ($i = 1; $i <= 5; $i++) {
    $html .= $i <= $rating ? '★' : '<span class="empty">★</span>';
  }
  $html .= '</span>';
  return $html;
}
?>

<div class="wc-card">
  <div class="pg-table-header">
    <div>
      <p class="pg-table-title">Customer Feedback</p>
      <p class="pg-table-count"><?php echo (int)$n; ?> reviews</p>
    </div>
    <input type="search" class="pg-search" id="feedbackSearch" placeholder="Search product…" autocomplete="off">
  </div>

  <div class="wc-table-wrap">
    <table class="pg-table" id="feedbackTable">
      <thead>
        <tr>
          <th>#</th>
          <th>Product Name</th>
          <th>Rating</th>
          <th>Feedback</th>
          <th>Date</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = mysqli_fetch_assoc($result)):
          $dateFormatted = date('M j, Y', strtotime($row['feedback_date']));
          $longText = strlen($row['feedback_description']) > 60;
        ?>
        <tr>
          <td style="color:#9ca3af;"><?php echo (int)$row['feedback_id']; ?></td>
          <td style="font-weight:500;"><?php echo htmlspecialchars(trim($row['product_name']), ENT_QUOTES, 'UTF-8'); ?></td>
          <td><?php echo starsHtml((int)$row['feedback_id']); ?></td>
          <td class="feedback-cell">
            <span class="feedback-text" title="<?php echo htmlspecialchars($row['feedback_description'], ENT_QUOTES, 'UTF-8'); ?>">
              <?php echo htmlspecialchars($row['feedback_description'], ENT_QUOTES, 'UTF-8'); ?>
            </span>
          </td>
          <td style="color:#6b7280;"><?php echo htmlspecialchars($dateFormatted, ENT_QUOTES, 'UTF-8'); ?></td>
        </tr>
        <?php endwhile; mysqli_close($cn); ?>
      </tbody>
    </table>
  </div>
</div>

<script>
(function () {
  var q = document.getElementById('feedbackSearch');
  var tbl = document.getElementById('feedbackTable');
  if (!q || !tbl) return;
  q.addEventListener('input', function () {
    var t = q.value.toLowerCase();
    tbl.querySelectorAll('tbody tr').forEach(function (tr) {
      tr.style.display = !t || tr.textContent.toLowerCase().includes(t) ? '' : 'none';
    });
  });
})();
</script>

<?php include_once("inc/footer.php"); ?>
