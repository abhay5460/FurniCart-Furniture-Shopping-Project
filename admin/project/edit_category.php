<?php session_start(); ?>
<?php
$cn = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_error());
$category_id = $_GET['category_id'];
$sql = "select * from category where category_id='$category_id'";
$result = mysqli_query($cn, $sql);
$rec = mysqli_fetch_array($result);
mysqli_close($cn);
?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<div class="wc-page">
    <div class="wc-page-head">
        <div>
            <h1 class="wc-page-title">Edit category</h1>
            <p class="wc-page-sub">Update category name</p>
        </div>
    </div>

    <div class="wc-card">
        <form action="edit_category1.php" method="post">
            <input type="hidden" name="category_id" value="<?php echo htmlspecialchars((string) $rec['category_id'], ENT_QUOTES, 'UTF-8'); ?>"/>
            <div style="max-width:420px;">
                <label class="wc-label" for="category_name">Category name</label>
                <input id="category_name" type="text" required value="<?php echo htmlspecialchars($rec['category_name'], ENT_QUOTES, 'UTF-8'); ?>" name="category_name"/>
            </div>
            <div class="wc-form-actions">
                <a class="wc-btn wc-btn-secondary" href="category.php">Back</a>
                <input type="submit" class="wc-btn wc-btn-primary" value="save"/>
            </div>
        </form>
    </div>
</div>

<?php include_once("inc/footer.php"); ?>
