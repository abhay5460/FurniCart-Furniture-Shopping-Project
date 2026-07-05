<?php session_start(); ?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<div class="wc-page">
    <div class="wc-page-head">
        <div>
            <h1 class="wc-page-title">City</h1>
            <p class="wc-page-sub">Manage cities</p>
        </div>
    </div>

    <div class="wc-card">
        <h2 class="wc-card-title">Add city</h2>
        <form action="ins_city.php" method="post">
            <div class="wc-form-grid" style="grid-template-columns: 1fr 1fr;">
                <div>
                    <label class="wc-label" for="city_name">City name</label>
                    <input id="city_name" type="text" name="city_name" placeholder="City name" required>
                </div>
                <div>
                    <label class="wc-label" for="state_id">State</label>
                    <select id="state_id" name="state_id" required>
                        <?php
                        $cn = mysqli_connect("localhost", "root", "", "project") or die(mysqli_error());
                        $sql = "select * from state";
                        $result = mysqli_query($cn, $sql);
                        while ($arr = mysqli_fetch_array($result)) {
                        ?>
                            <option value="<?php echo (int) $arr['state_id']; ?>">
                                <?php echo htmlspecialchars($arr['state_name'], ENT_QUOTES, 'UTF-8'); ?>
                            </option>
                        <?php
                        }
                        mysqli_close($cn);
                        ?>
                    </select>
                </div>
            </div>
            <div class="wc-form-actions">
                <input class="wc-btn wc-btn-primary" type="submit" value="submit" name="btn">
            </div>
        </form>
        <?php
        if (isset($_SESSION['msg'])) {
            echo '<p class="wc-page-sub" style="margin-top:1rem;color:#1d9e75;">' . htmlspecialchars((string) $_SESSION['msg'], ENT_QUOTES, 'UTF-8') . '</p>';
            unset($_SESSION['msg']);
        }
        ?>
    </div>

    <?php
    $cn = mysqli_connect("localhost", "root", "", "project") or die(mysqli_error());
    $sql = "select c.city_id,c.city_name,s.state_name from state s,city c where c.state_id=s.state_id";
    $result = mysqli_query($cn, $sql);
    $n = mysqli_num_rows($result);
    ?>

    <div class="wc-card">
        <p class="wc-page-sub" style="margin:0 0 1rem;"><?php echo (int) $n; ?> records</p>
        <div class="wc-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>City ID</th>
                        <th>City name</th>
                        <th>State</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = mysqli_fetch_array($result)) {
                    ?>
                    <tr>
                        <td><?php echo (int) $row['city_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['city_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['state_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <span class="wc-actions">
                                <a class="wc-link-edit" href="edit_city.php?city_id=<?php echo (int) $row['city_id']; ?>">Edit</a>
                                <a class="wc-link-del" href="del_city.php?city_id=<?php echo (int) $row['city_id']; ?>">Delete</a>
                            </span>
                        </td>
                    </tr>
                    <?php
                    }
                    mysqli_close($cn);
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include_once("inc/footer.php"); ?>
