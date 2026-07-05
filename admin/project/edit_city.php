<?php session_start(); ?>
<?php
$cn = mysqli_connect("localhost:3307", "root", "", "project") or die(mysqli_error());
$city_id = $_GET['city_id'];
$sql = "select * from city where city_id='$city_id'";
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
            <h1 class="wc-page-title">Edit city</h1>
            <p class="wc-page-sub">Update city and state</p>
        </div>
    </div>

    <div class="wc-card">
        <form action="edit_city1.php" method="post">
            <input type="hidden" name="city_id" value="<?php echo htmlspecialchars((string) $rec['city_id'], ENT_QUOTES, 'UTF-8'); ?>"/>
            <div class="wc-form-grid" style="grid-template-columns: 1fr 1fr;">
                <div>
                    <label class="wc-label" for="city_name">City name</label>
                    <input id="city_name" type="text" required value="<?php echo htmlspecialchars($rec['city_name'], ENT_QUOTES, 'UTF-8'); ?>" name="city_name"/>
                </div>
                <div>
                    <label class="wc-label" for="state_id">State</label>
                    <select id="state_id" name="state_id">
                        <?php
                        $cn = mysqli_connect("localhost", "root", "", "project");
                        $sql = "select * from state";
                        $result = mysqli_query($cn, $sql);
                        while ($arr = mysqli_fetch_array($result)) {
                        ?>
                        <option <?php if ($arr['state_id'] == $rec['state_id']) {
                            echo "selected";
                        } ?> value="<?php echo (int) $arr['state_id']; ?>"><?php echo htmlspecialchars($arr['state_name'], ENT_QUOTES, 'UTF-8'); ?></option>
                        <?php
                        }
                        mysqli_close($cn);
                        ?>
                    </select>
                </div>
            </div>
            <div class="wc-form-actions">
                <a class="wc-btn wc-btn-secondary" href="city.php">Back</a>
                <input type="submit" class="wc-btn wc-btn-primary" value="save"/>
            </div>
        </form>
    </div>
</div>

<?php include_once("inc/footer.php"); ?>
