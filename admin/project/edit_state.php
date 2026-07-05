<?php session_start(); ?>
<?php
$cn = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_error());
$state_id = $_GET['state_id'];
$sql = "select * from state where state_id='$state_id'";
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
            <h1 class="wc-page-title">Edit state</h1>
            <p class="wc-page-sub">Update state and country</p>
        </div>
    </div>

    <div class="wc-card">
        <form action="edit_state1.php" method="post">
            <input type="hidden" name="state_id" value="<?php echo htmlspecialchars((string) $rec['state_id'], ENT_QUOTES, 'UTF-8'); ?>"/>
            <div class="wc-form-grid" style="grid-template-columns: 1fr 1fr;">
                <div>
                    <label class="wc-label" for="state_name">State name</label>
                    <input id="state_name" type="text" required value="<?php echo htmlspecialchars($rec['state_name'], ENT_QUOTES, 'UTF-8'); ?>" name="state_name"/>
                </div>
                <div>
                    <label class="wc-label" for="country_id">Country</label>
                    <select id="country_id" name="country_id">
                        <?php
                        $cn = mysqli_connect("localhost:3307", "root", "", "project");
                        $sql = "select * from country";
                        $result = mysqli_query($cn, $sql);
                        while ($arr = mysqli_fetch_array($result)) {
                        ?>
                        <option <?php if ($arr['country_id'] == $rec['country_id']) {
                            echo "selected";
                        } ?> value="<?php echo (int) $arr['country_id']; ?>"><?php echo htmlspecialchars($arr['country_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php
                        }
                        mysqli_close($cn);
                        ?>
                    </select>
                </div>
            </div>
            <div class="wc-form-actions">
                <a class="wc-btn wc-btn-secondary" href="state.php">Back</a>
                <input type="submit" class="wc-btn wc-btn-primary" value="save"/>
            </div>
        </form>
    </div>
</div>

<?php include_once("inc/footer.php"); ?>
