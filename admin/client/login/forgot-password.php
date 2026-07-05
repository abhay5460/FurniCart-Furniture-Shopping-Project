<?php require_once "controllerUserData.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Forgot password</title>
    <link rel="stylesheet" href="auth-shared.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="auth-wrap">
        <div class="auth-card">
            <h1 class="auth-title">Forgot password</h1>
            <p class="auth-sub">Enter your email and we’ll send reset instructions.</p>

            <form id="forgotForm" action="forgot-password.php" method="POST" autocomplete="off" novalidate>
                <div class="auth-field">
                    <label class="auth-label" for="forgotEmail">Email</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input type="email" name="email" id="forgotEmail" placeholder="you@example.com" value="<?php echo htmlspecialchars($email); ?>">
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>

                <button type="submit" name="check-email" id="forgotSubmit" class="auth-btn" value="Continue">
                    <span class="auth-spinner" aria-hidden="true"></span>
                    <span class="auth-btn-text">Send reset instructions</span>
                </button>

                <div class="auth-links"><a href="login-user.php">Back to log in</a></div>
            </form>
        </div>
    </div>

    <script type="application/json" id="auth-server-payload"><?php echo json_encode([
        'errors' => array_values($errors),
    ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?></script>
    <script src="auth-common.js"></script>
    <script>
(function () {
  var V = window.AuthValidate;
  var form = document.getElementById('forgotForm');
  var emailIn = document.getElementById('forgotEmail');
  var btn = document.getElementById('forgotSubmit');

  AuthField.wire(emailIn, function (v) { return V.email(v); });

  try {
    var srv = JSON.parse(document.getElementById('auth-server-payload').textContent);
    if (srv.errors && srv.errors.length) {
      AuthToast.show('error', srv.errors[0]);
    }
  } catch (e) {}

  form.addEventListener('submit', function (e) {
    if (typeof fetch !== 'function') return;
    e.preventDefault();
    var em = V.email(emailIn.value);
    AuthField.setError(emailIn, em);
    if (em) return;

    AuthSubmitState(btn, true);
    fetch('forgot-password.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Auth-JSON': '1'
      },
      body: JSON.stringify({
        'check-email': 'Continue',
        email: emailIn.value.trim()
      })
    }).then(function (r) { return r.text(); }).then(function (text) {
      return text ? JSON.parse(text) : {};
    }).then(function (data) {
      AuthSubmitState(btn, false);
      if (data.ok) {
        var msg = data.message || 'Check your email.';
        AuthToast.show('success', msg);
        if (data.redirect) window.location.href = data.redirect;
      } else {
        AuthToast.show('error', data.message || 'Request failed.');
      }
    }).catch(function () {
      AuthSubmitState(btn, false);
      AuthToast.show('error', 'Could not read server response. Try again.');
    });
  });
})();
    </script>
</body>
</html>
