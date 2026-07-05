<?php session_start(); ?>
<?php include_once("inc/header.php"); ?>
<?php include_once("inc/sidebar.php"); ?>
<?php include_once("inc/main.php"); ?>

<div class="wc-page">
    <div class="wc-page-head">
        <div>
            <h1 class="wc-page-title">State</h1>
            <p class="wc-page-sub">Manage states</p>
        </div>
    </div>

    <div class="wc-card">
        <h2 class="wc-card-title">Add state</h2>
        <form action="ins_state.php" method="post">
            <div class="wc-form-grid" style="grid-template-columns: 1fr 1fr;">
                <div>
                    <label class="wc-label" for="state_name">State name</label>
                    <input id="state_name" type="text" name="state_name" placeholder="State name" required>
                </div>
                <div>
                    <label class="wc-label" for="country_id">Country</label>
                    <select id="country_id" name="country_id" required>
                        <?php
                        $cn = mysqli_connect("localhost:3307", "root", "", "project");
                        $sql = "select * from country";
                        $result = mysqli_query($cn, $sql);
                        while ($arr = mysqli_fetch_array($result)) {
                        ?>
                            <option value="<?php echo (int) $arr['country_id']; ?>">
                                <?php echo htmlspecialchars($arr['country_name'], ENT_QUOTES, 'UTF-8'); ?>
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
    $cn = mysqli_connect("localhost:3307", "root", "", "project");
    $sql = "select s.state_id,s.state_name,c.country_name from state s,country c where c.country_id=s.country_id";
    $result = mysqli_query($cn, $sql);
    $n = mysqli_num_rows($result);
    ?>

    <div class="wc-card">
        <p class="wc-page-sub" style="margin:0 0 1rem;"><?php echo (int) $n; ?> records</p>
        <div class="wc-table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>State ID</th>
                        <th>State name</th>
                        <th>Country</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while ($row = mysqli_fetch_array($result)) {
                    ?>
                    <tr>
                        <td><?php echo (int) $row['state_id']; ?></td>
                        <td><?php echo htmlspecialchars($row['state_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td><?php echo htmlspecialchars($row['country_name'], ENT_QUOTES, 'UTF-8'); ?></td>
                        <td>
                            <span class="wc-actions">
                                <a class="wc-link-edit" href="edit_state.php?state_id=<?php echo (int) $row['state_id']; ?>">Edit</a>
                                <a class="wc-link-del" href="del_state.php?state_id=<?php echo (int) $row['state_id']; ?>">Delete</a>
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
