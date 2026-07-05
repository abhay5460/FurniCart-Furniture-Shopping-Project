<?php session_start(); ?>
<?php
$cn = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_error());
$country_id = $_GET['country_id'];
$sql = "select * from country where country_id='$country_id'";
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
            <h1 class="wc-page-title">Edit country</h1>
            <p class="wc-page-sub">Update country name</p>
        </div>
    </div>

    <div class="wc-card">
        <form action="edit_country1.php" method="post">
            <input type="hidden" name="country_id" value="<?php echo htmlspecialchars((string) $rec['country_id'], ENT_QUOTES, 'UTF-8'); ?>"/>
            <div style="max-width:420px;">
                <label class="wc-label" for="country_name">Country name</label>
                <input id="country_name" type="text" required value="<?php echo htmlspecialchars($rec['country_name'], ENT_QUOTES, 'UTF-8'); ?>" name="country_name"/>
            </div>
            <div class="wc-form-actions">
                <a class="wc-btn wc-btn-secondary" href="country.php">Back</a>
                <input type="submit" class="wc-btn wc-btn-primary" value="save"/>
            </div>
        </form>
    </div>
</div>

<?php include_once("inc/footer.php"); ?>
