<?php
session_start();
include __DIR__ . '/connect/connection.php';
require_once __DIR__ . '/password_reset_helpers.php';

ensure_password_resets_table($connect);

/**
 * Token: prefer POST body (hidden field) on submit — do not tie this to isset($_POST['reset'])
 * because disabling the submit button can omit the submit control from the POST payload.
 */
$token = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fromPost = normalize_reset_token((string) ($_POST['reset_token'] ?? ''));
    if ($fromPost !== '') {
        $token = $fromPost;
    }
}
if ($token === '') {
    $getTok = $_GET['token'] ?? null;
    if (!empty($getTok) && is_string($getTok)) {
        $token = normalize_reset_token($getTok);
    }
}

$postError = '';

$row = ($token !== '') ? fetch_valid_token($connect, $token) : null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_token'])) {
    if (!$row) {
        $postError = 'This reset link is invalid or has expired. Request a new one from the forgot password page.';
    } else {
        $psw = (string) ($_POST['password'] ?? '');
        $passwordRegex = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+])[A-Za-z\d!@#$%^&*()_+]{8,}$/';
        if (!preg_match($passwordRegex, $psw)) {
            $postError = 'Password must be at least 8 characters and include lowercase, uppercase, numbers, and special symbols.';
        } else {
            $email = $row['email'];
            $kind = $row['reset_kind'];

            if ($kind === 'admin') {
                $stmt = $connect->prepare('UPDATE admin SET admin_password = ? WHERE admin_email = ?');
                $stmt->bind_param('ss', $psw, $email);
                $stmt->execute();
            } else {
                $hash = password_hash($psw, PASSWORD_DEFAULT);
                $stmt = $connect->prepare('UPDATE users SET password = ? WHERE email = ?');
                $stmt->bind_param('ss', $hash, $email);
                $stmt->execute();
            }

            delete_reset_token($connect, $token);

            header('Location: index.php?reset=1');
            exit();
        }
    }

    if ($postError !== '' && $token !== '') {
        $row = fetch_valid_token($connect, $token);
    }
}

$showForm = ($row !== null);
$pageError = '';

if (!$showForm && $postError === '') {
    if ($token !== '') {
        $pageError = 'This reset link is invalid or has expired.';
    } elseif ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        $pageError = 'Missing reset token. Open the link from your email.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Set a new password</title>
    <link rel="icon" href="Favicon.png">
    <link rel="stylesheet" href="assets/auth-shared.css">
    <link rel="stylesheet" href="assets/auth-page.css">
</head>
<body class="auth-page">
    <div class="auth-wrap">
        <div class="auth-card">
            <h1 class="auth-title">Set a new password</h1>
            <p class="auth-sub">Choose a strong password you don’t use elsewhere.</p>

            <?php if ($postError !== '') : ?>
                <div class="auth-alert auth-alert--error" role="alert"><?php echo htmlspecialchars($postError, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <?php if (!$showForm) : ?>
                <?php if ($pageError !== '') : ?>
                    <div class="auth-alert auth-alert--error" role="alert"><?php echo htmlspecialchars($pageError, ENT_QUOTES, 'UTF-8'); ?></div>
                <?php endif; ?>
                <p class="auth-links" style="margin-top:0"><a href="recover_psw.php">Request a new reset link</a></p>
            <?php else : ?>
                <form method="post" action="reset_psw.php" name="resetForm" id="resetForm" autocomplete="off" novalidate>
                    <input type="hidden" name="reset_token" value="<?php echo htmlspecialchars($token, ENT_QUOTES, 'UTF-8'); ?>">

                    <div class="auth-field">
                        <label class="auth-label" for="newPassword">New password</label>
                        <div class="auth-input-wrap auth-input-password">
                            <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            <input type="password" name="password" id="newPassword" required autofocus autocomplete="new-password" placeholder="New password">
                            <button type="button" class="auth-toggle-pass" id="newPassToggle" aria-label="Show password">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                        <div class="auth-field-error" role="alert"></div>
                    </div>

                    <input type="submit" name="reset" class="auth-btn" value="Update password" id="resetSubmitBtn">

                    <div class="auth-links"><a href="index.php">Back to sign in</a></div>
                </form>
            <?php endif; ?>
        </div>
    </div>

    <script src="assets/auth-common.js"></script>
    <script>
(function () {
  var form = document.getElementById('resetForm');
  if (!form) return;
  var pass = document.getElementById('newPassword');
  var toggle = document.getElementById('newPassToggle');
  var re = /^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*()_+])[A-Za-z\d!@#$%^&*()_+]{8,}$/;

  AuthPasswordToggle(toggle, pass);
  form.addEventListener('submit', function (e) {
    if (!re.test(pass.value)) {
      e.preventDefault();
      AuthField.setError(pass, 'Password must be at least 8 characters and include lowercase, uppercase, numbers, and special symbols.');
      if (window.AuthToast) AuthToast.show('error', 'Please meet the password requirements before continuing.');
      return;
    }
    AuthField.setError(pass, '');
  });
})();
    </script>
</body>
</html>
