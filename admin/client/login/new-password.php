<?php require_once "controllerUserData.php"; ?>
<?php
$has_valid_token = !empty($client_password_reset_row['email'] ?? null);
$has_session = !empty($_SESSION['email']);
$token_in_url = isset($_GET['token']) && is_string($_GET['token']) && trim($_GET['token']) !== '';
$invalid_token_msg = $token_in_url && !$has_valid_token;

$reset_tok_display = (string) $client_password_reset_token;
if ($reset_tok_display === '' && isset($_POST['reset_token']) && is_string($_POST['reset_token'])) {
    $reset_tok_display = normalize_reset_token($_POST['reset_token']);
}

if (!$has_valid_token && !$has_session) {
    if (!$token_in_url) {
        header('Location: login-user.php');
        exit();
    }
}

$show_form = $has_valid_token || $has_session || ($reset_tok_display !== '');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create a New Password - Woodcraft</title>
    <link rel="stylesheet" href="auth-shared.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .alert-success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; padding: 0.75rem 1rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; text-align: center; }
        .alert-danger { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; padding: 0.75rem 1rem; border-radius: 8px; font-size: 0.875rem; margin-bottom: 1rem; text-align: center; }
    </style>
</head>
<body class="auth-page">
    <div class="auth-wrap">
        <div class="auth-card">
            <h1 class="auth-title">New Password</h1>
            <p class="auth-sub">Create a new secure password for your Furnicart account.</p>

            <?php if ($invalid_token_msg) : ?>
                <div class="alert-danger">This reset link is invalid or has expired. <br><a href="forgot-password.php" style="color: #1c1917; text-decoration: underline; font-weight: 600; margin-top: 5px; display: inline-block;">Request a new one</a>.</div>
            <?php elseif ($show_form) : ?>
                
                <form action="new-password.php" method="POST" autocomplete="off">
                    <?php if(isset($_SESSION['info'])): ?>
                        <div class="alert-success">
                            <?php echo htmlspecialchars((string) $_SESSION['info'], ENT_QUOTES, 'UTF-8'); ?>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(count($errors) > 0): ?>
                        <div class="alert-danger">
                            <?php foreach($errors as $showerror){ echo htmlspecialchars((string) $showerror, ENT_QUOTES, 'UTF-8') . '<br>'; } ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($reset_tok_display !== '') : ?>
                        <input type="hidden" name="reset_token" value="<?php echo htmlspecialchars($reset_tok_display, ENT_QUOTES, 'UTF-8'); ?>">
                    <?php endif; ?>

                    <div class="auth-field">
                        <label class="auth-label" for="newPassword">New Password</label>
                        <div class="auth-input-wrap auth-input-password">
                            <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input type="password" name="password" id="newPassword" placeholder="Create new password" required>
                        </div>
                    </div>

                    <div class="auth-field">
                        <label class="auth-label" for="cPassword">Confirm Password</label>
                        <div class="auth-input-wrap auth-input-password">
                            <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input type="password" name="cpassword" id="cPassword" placeholder="Confirm your password" required>
                        </div>
                    </div>

                    <button type="submit" name="change-password" class="auth-btn">
                        <span class="auth-btn-text">Change Password</span>
                    </button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>
