<?php
session_start();
include __DIR__ . '/connect/connection.php';

$verifyError = '';

if (isset($_POST['verify'])) {
    $otp = $_SESSION['otp'] ?? null;
    $email = $_SESSION['mail'] ?? '';
    $otp_code = $_POST['otp_code'] ?? '';

    if ($otp === null || $email === '') {
        $verifyError = 'Session expired. Start verification again.';
    } elseif ((string) $otp !== (string) $otp_code) {
        $verifyError = 'Invalid verification code.';
    } else {
        $email_esc = mysqli_real_escape_string($connect, (string) $email);
        mysqli_query($connect, "UPDATE users SET status = 1 WHERE email = '$email_esc'");
        header('Location: index.php');
        exit();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Verify account</title>
    <link rel="icon" href="Favicon.png">
    <link rel="stylesheet" href="assets/auth-shared.css">
    <link rel="stylesheet" href="assets/auth-page.css">
</head>
<body class="auth-page">
    <div class="auth-wrap">
        <div class="auth-card">
            <h1 class="auth-title">Enter verification code</h1>
            <p class="auth-sub">Type the code we sent you to finish setting up your account.</p>

            <?php if ($verifyError !== '') : ?>
                <div class="auth-alert auth-alert--error" role="alert"><?php echo htmlspecialchars($verifyError, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form method="post" action="verification.php" id="verifyForm" autocomplete="off" novalidate>
                <div class="auth-field">
                    <label class="auth-label" for="otp">Verification code</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="text" name="otp_code" id="otp" inputmode="numeric" required autofocus placeholder="Enter code" autocomplete="one-time-code" value="<?php echo htmlspecialchars($_POST['otp_code'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>
                <button type="submit" class="auth-btn" name="verify" value="Verify" id="verifyBtn">
                    <span class="auth-spinner" aria-hidden="true"></span>
                    <span class="auth-btn-text">Verify</span>
                </button>
                <div class="auth-links"><a href="index.php">Back to sign in</a></div>
            </form>
        </div>
    </div>
    <script src="assets/auth-common.js"></script>
    <script>
(function () {
  var form = document.getElementById('verifyForm');
  var inp = document.getElementById('otp');
  var btn = document.getElementById('verifyBtn');
  if (!form || !inp) return;
  function err(v) {
    v = (v || '').trim();
    if (!v) return 'Code is required.';
    return '';
  }
  form.addEventListener('submit', function (e) {
    var m = err(inp.value);
    AuthField.setError(inp, m);
    if (m) { e.preventDefault(); return; }
    AuthSubmitState(btn, true);
  });
  inp.addEventListener('input', function () {
    if (inp.closest('.auth-field').classList.contains('auth-has-error')) {
      AuthField.setError(inp, err(inp.value));
    }
  });
})();
    </script>
</body>
</html>
