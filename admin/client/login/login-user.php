<?php require_once "controllerUserData.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log in</title>
    <link rel="stylesheet" href="auth-shared.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="auth-wrap">
        <div class="auth-card">
            <h1 class="auth-title">Welcome back</h1>
            <p class="auth-sub">Log in with your email and password.</p>

            <form id="loginForm" action="login-user.php" method="POST" autocomplete="off" novalidate>
                <div class="auth-field">
                    <label class="auth-label" for="loginEmail">Email</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input type="email" name="email" id="loginEmail" placeholder="you@example.com" value="<?php echo htmlspecialchars($email); ?>">
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="loginPassword">Password</label>
                    <div class="auth-input-wrap auth-input-password">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" name="password" id="loginPassword" placeholder="Password" autocomplete="current-password">
                        <button type="button" class="auth-toggle-pass" aria-label="Show password">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>

                <div class="auth-forgot"><a href="forgot-password.php">Forgot password?</a></div>

                <button type="submit" name="login" id="loginSubmit" class="auth-btn" value="Login">
                    <span class="auth-spinner" aria-hidden="true"></span>
                    <span class="auth-btn-text">Log in</span>
                </button>

                <div class="auth-links">New here? <a href="signup-user.php">Create an account</a></div>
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
  var form = document.getElementById('loginForm');
  var emailIn = document.getElementById('loginEmail');
  var pass = document.getElementById('loginPassword');
  var btn = document.getElementById('loginSubmit');

  AuthField.wire(emailIn, function (v) { return V.email(v); });
  AuthField.wire(pass, function (v) { return V.passwordLogin(v); });
  AuthPasswordToggle(form.querySelector('.auth-toggle-pass'), pass);

  try {
    var srv = JSON.parse(document.getElementById('auth-server-payload').textContent);
    if (srv.errors && srv.errors.length) {
      AuthToast.show('error', srv.errors[0]);
    }
  } catch (e) {}

  form.addEventListener('submit', function (e) {
    if (typeof fetch !== 'function') return;
    e.preventDefault();
    var ok = true;
    var em = V.email(emailIn.value);
    var pm = V.passwordLogin(pass.value);
    AuthField.setError(emailIn, em);
    AuthField.setError(pass, pm);
    if (em || pm) ok = false;
    if (!ok) return;

    AuthSubmitState(btn, true);
    fetch('login-user.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Auth-JSON': '1'
      },
      body: JSON.stringify({
        login: 'Login',
        email: emailIn.value.trim(),
        password: pass.value
      })
    }).then(function (r) { return r.text(); }).then(function (text) {
      return text ? JSON.parse(text) : {};
    }).then(function (data) {
      AuthSubmitState(btn, false);
      if (data.ok) {
        AuthToast.show('success', data.message || 'Logged in.');
        if (data.redirect) window.location.href = data.redirect;
      } else {
        AuthToast.show('error', data.message || 'Login failed.');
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
