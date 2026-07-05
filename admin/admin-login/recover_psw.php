<?php
session_start();

require_once __DIR__ . '/password_reset_helpers.php';
require_once __DIR__ . '/send_reset_email.php';

$recoverError = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['recover'])) {
    include __DIR__ . '/connect/connection.php';

    $email = trim((string) ($_POST['email'] ?? ''));

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $recoverError = 'Please enter a valid email address.';
    } else {
        ensure_password_resets_table($connect);

        $kind = null;

        $stmtAdmin = $connect->prepare('SELECT admin_email FROM admin WHERE admin_email = ? LIMIT 1');
        $stmtAdmin->bind_param('s', $email);
        $stmtAdmin->execute();
        $adminRes = $stmtAdmin->get_result();
        if ($adminRes && $adminRes->num_rows > 0) {
            $kind = 'admin';
        }

        if ($kind === null) {
            $stmtUser = $connect->prepare('SELECT email, status FROM users WHERE email = ? LIMIT 1');
            $stmtUser->bind_param('s', $email);
            $stmtUser->execute();
            $userRes = $stmtUser->get_result();
            $userRow = $userRes ? $userRes->fetch_assoc() : null;

            if (!$userRow) {
                $recoverError = 'No account found for that email.';
            } elseif ((int) $userRow['status'] !== 1) {
                $recoverError = 'Your account must be verified before you can reset your password.';
            } else {
                $kind = 'user';
            }
        }

        if ($kind !== null) {
            $token = bin2hex(random_bytes(32));
            invalidate_existing_tokens($connect, $email, $kind);
            insert_reset_token($connect, $email, $token, $kind);

            $resetUrl = admin_login_base_url() . '/reset_psw.php?' . http_build_query(['token' => $token]);

            $sendResult = send_password_reset_email($email, $resetUrl);

            if ($sendResult !== true) {
                $recoverError = is_string($sendResult) ? ('Unable to send email: ' . $sendResult) : 'Unable to send email.';
            } else {
                header('Location: notification.html');
                exit();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Forgot password</title>
    <link rel="icon" href="Favicon.png">
    <link rel="stylesheet" href="assets/auth-shared.css">
    <link rel="stylesheet" href="assets/auth-page.css">
</head>
<body class="auth-page">
    <div class="auth-wrap">
        <div class="auth-card">
            <h1 class="auth-title">Forgot password</h1>
            <p class="auth-sub">Enter your email and we’ll send you a reset link.</p>

            <?php if ($recoverError !== '') : ?>
                <div class="auth-alert auth-alert--error" role="alert"><?php echo htmlspecialchars($recoverError, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="post" action="recover_psw.php" autocomplete="off" novalidate id="recoverForm">
                <div class="auth-field">
                    <label class="auth-label" for="recoverEmail">Email</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input type="email" name="email" id="recoverEmail" placeholder="you@example.com" required autofocus value="<?php echo htmlspecialchars($_POST['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>

                <input type="submit" name="recover" class="auth-btn" id="recoverSubmit" value="Send reset link">

                <div class="auth-links"><a href="index.php">Back to sign in</a></div>
            </form>
        </div>
    </div>

    <script src="assets/auth-common.js"></script>
    <script>
(function () {
  var form = document.getElementById('recoverForm');
  var emailIn = document.getElementById('recoverEmail');
  var V = window.AuthValidate;
  AuthField.wire(emailIn, function (v) { return V.email(v); });
  form.addEventListener('submit', function (e) {
    var em = V.email(emailIn.value);
    AuthField.setError(emailIn, em);
    if (em) {
      e.preventDefault();
    }
  });
})();
    </script>
</body>
</html>
