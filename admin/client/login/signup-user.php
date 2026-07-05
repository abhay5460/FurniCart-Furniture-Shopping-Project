<?php require_once "controllerUserData.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create account</title>
    <link rel="stylesheet" href="auth-shared.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="auth-page">
    <div class="auth-wrap">
        <div class="auth-card">
            <h1 class="auth-title">Create account</h1>
            <p class="auth-sub">Join in a few steps — verify your email to finish.</p>

            <form id="signupForm" action="signup-user.php" method="POST" autocomplete="off" novalidate>
                <input type="hidden" name="name" id="regNameHidden" value="<?php echo htmlspecialchars($name); ?>">

                <div class="auth-field">
                    <label class="auth-label" for="regFirst">First name</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input type="text" id="regFirst" placeholder="First name" value="" maxlength="80" required>
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="regLast">Last name</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                        <input type="text" id="regLast" placeholder="Last name" value="" maxlength="80" required>
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="regMobile">Mobile number</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                        <input type="tel" id="regMobile" inputmode="numeric" placeholder="10-digit mobile" value="" maxlength="10" required>
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="regEmail">Email</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input type="email" name="email" id="regEmail" placeholder="you@example.com" value="<?php echo htmlspecialchars($email); ?>">
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="regPassword">Password</label>
                    <div class="auth-input-wrap auth-input-password">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" name="password" id="regPassword" placeholder="Create a strong password" autocomplete="new-password">
                        <button type="button" class="auth-toggle-pass" aria-label="Show password">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                    <div class="auth-strength">
                        <div class="auth-strength-bar"><div class="auth-strength-fill" id="regStrengthFill"></div></div>
                        <div class="auth-strength-label" id="regStrengthLabel"></div>
                    </div>
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="regCPassword">Confirm password</label>
                    <div class="auth-input-wrap auth-input-password">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" name="cpassword" id="regCPassword" placeholder="Repeat password" autocomplete="new-password">
                        <button type="button" class="auth-toggle-pass" aria-label="Show password">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>

                <button type="submit" name="signup" id="regSubmit" class="auth-btn" value="Signup">
                    <span class="auth-spinner" aria-hidden="true"></span>
                    <span class="auth-btn-text">Sign up</span>
                </button>

                <div class="auth-links">Already a member? <a href="login-user.php">Log in</a></div>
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
  var form = document.getElementById('signupForm');
  var hiddenName = document.getElementById('regNameHidden');
  var first = document.getElementById('regFirst');
  var last = document.getElementById('regLast');
  var mobile = document.getElementById('regMobile');
  var emailIn = document.getElementById('regEmail');
  var pass = document.getElementById('regPassword');
  var cpass = document.getElementById('regCPassword');
  var btn = document.getElementById('regSubmit');

  function syncName() {
    var f = first.value.trim();
    var l = last.value.trim();
    var m = mobile.value.trim().replace(/\s/g, '');
    hiddenName.value = [f, l].filter(Boolean).join(' ') + (m ? ' · ' + m : '');
  }

  ['input', 'blur'].forEach(function (ev) {
    first.addEventListener(ev, syncName);
    last.addEventListener(ev, syncName);
    mobile.addEventListener(ev, syncName);
  });

  AuthField.wire(first, function (v) { return V.firstName(v); });
  AuthField.wire(last, function (v) { return V.lastName(v); });
  AuthField.wire(mobile, function (v) { return V.mobile(v); });
  AuthField.wire(emailIn, function (v) { return V.email(v); });
  AuthField.wire(pass, function (v) { return V.passwordRegister(v); });

  cpass.addEventListener('blur', function () {
    var msg = V.passwordRegister(pass.value);
    if (msg) { AuthField.setError(cpass, msg); return; }
    if (cpass.value !== pass.value) AuthField.setError(cpass, 'Passwords do not match.');
    else AuthField.setError(cpass, '');
  });
  cpass.addEventListener('input', function () {
    var wrap = cpass.closest('.auth-field');
    if (wrap && wrap.classList.contains('auth-has-error')) {
      cpass.dispatchEvent(new Event('blur'));
    }
  });

  var toggles = form.querySelectorAll('.auth-toggle-pass');
  AuthPasswordToggle(toggles[0], pass);
  AuthPasswordToggle(toggles[1], cpass);
  AuthStrength(pass, document.getElementById('regStrengthFill'), document.getElementById('regStrengthLabel'));

  try {
    var srv = JSON.parse(document.getElementById('auth-server-payload').textContent);
    if (srv.errors && srv.errors.length) {
      AuthToast.show('error', srv.errors[0]);
    }
  } catch (e) {}

  form.addEventListener('submit', function (e) {
    syncName();
    if (typeof fetch !== 'function') return;
    e.preventDefault();
    var ok = true;
    var checks = [
      [first, function () { return V.firstName(first.value); }],
      [last, function () { return V.lastName(last.value); }],
      [mobile, function () { return V.mobile(mobile.value); }],
      [emailIn, function () { return V.email(emailIn.value); }],
      [pass, function () { return V.passwordRegister(pass.value); }]
    ];
    checks.forEach(function (pair) {
      var msg = pair[1]();
      AuthField.setError(pair[0], msg);
      if (msg) ok = false;
    });
    var cmsg = V.passwordRegister(pass.value);
    if (cmsg) { AuthField.setError(cpass, cmsg); ok = false; }
    else if (cpass.value !== pass.value) { AuthField.setError(cpass, 'Passwords do not match.'); ok = false; }
    else AuthField.setError(cpass, '');
    if (!ok) return;

    AuthSubmitState(btn, true);
    fetch('signup-user.php', {
      method: 'POST',
      credentials: 'same-origin',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-Auth-JSON': '1'
      },
      body: JSON.stringify({
        signup: 'Signup',
        first_name: first.value.trim(),
        last_name: last.value.trim(),
        mobile: mobile.value.trim().replace(/\s/g, ''),
        name: hiddenName.value,
        email: emailIn.value.trim(),
        password: pass.value,
        cpassword: cpass.value
      })
    }).then(function (r) { return r.text(); }).then(function (text) {
      var data;
      try {
        data = text ? JSON.parse(text) : {};
      } catch (e) {
        throw e;
      }
      return data;
    }).then(function (data) {
      AuthSubmitState(btn, false);
      if (data.ok) {
        var msg = data.message || 'Success.';
        AuthToast.show('success', msg);
        if (data.redirect) window.location.href = data.redirect;
      } else {
        AuthToast.show('error', data.message || 'Sign up failed.');
      }
    }).catch(function () {
      AuthSubmitState(btn, false);
      AuthToast.show('error', 'Could not read server response. Try again or open the verification page if you were redirected.');
    });
  });
})();
    </script>
</body>
</html>
