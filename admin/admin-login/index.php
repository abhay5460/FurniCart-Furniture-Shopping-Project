<?php
session_start();

if (isset($_GET['logout'])) {
    $_SESSION = [];
    session_destroy();
    header('Location: index.php');
    exit();
}

include __DIR__ . '/connect/connection.php';

$loginError = '';
$passwordResetBanner = isset($_GET['reset']) && $_GET['reset'] === '1';

if (isset($_POST['login'])) {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $connect->prepare('SELECT * FROM admin WHERE admin_email = ?');
    $stmt->bind_param('s', $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $fetch = $result->fetch_assoc();
        $db_password = $fetch['admin_password'];

        if ($password == $db_password) {
            $_SESSION['admin_id'] = $fetch['admin_id'];
            $_SESSION['admin_email'] = $fetch['admin_email'];
            $_SESSION['admin_name'] = $fetch['admin_name'];

            header('Location: ../project/chart.php');
            exit();
        }
        $loginError = 'Email or password is incorrect. Please try again.';
    } else {
        $loginError = 'No account found for that email.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin sign in</title>
    <link rel="icon" href="Favicon.png">
    <link rel="stylesheet" href="assets/auth-shared.css">
    <link rel="stylesheet" href="assets/auth-page.css">
</head>
<body class="auth-page">
    <div class="auth-wrap">
        <div class="auth-card">
            <h1 class="auth-title">Admin sign in</h1>
            <p class="auth-sub">Use your admin email and password to continue.</p>

            <?php if ($passwordResetBanner) : ?>
                <div class="auth-alert auth-alert--success" role="status">Your password was reset. You can log in with your new password.</div>
            <?php endif; ?>
            <?php if ($loginError !== '') : ?>
                <div class="auth-alert auth-alert--error" role="alert"><?php echo htmlspecialchars($loginError, ENT_QUOTES, 'UTF-8'); ?></div>
            <?php endif; ?>

            <form id="adminLoginForm" method="post" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF'] ?? 'index.php', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off" novalidate>
                <div class="auth-field">
                    <label class="auth-label" for="adminEmail">Email</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                        <input type="email" name="email" id="adminEmail" placeholder="you@example.com" value="" required autofocus>
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>

                <div class="auth-field">
                    <label class="auth-label" for="adminPassword">Password</label>
                    <div class="auth-input-wrap auth-input-password">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="password" name="password" id="adminPassword" placeholder="Password" autocomplete="current-password" required>
                        <button type="button" class="auth-toggle-pass" id="adminPassToggle" aria-label="Show password">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                        </button>
                    </div>
                    <div class="auth-field-error" role="alert"></div>
                </div>

                <div class="auth-forgot"><a href="recover_psw.php">Forgot password?</a></div>

                <input type="submit" name="login" id="adminLoginSubmit" class="auth-btn" value="Sign in">
            </form>
        </div>
    </div>

    <script src="assets/auth-common.js"></script>
    <script>
(function () {
  var form = document.getElementById('adminLoginForm');
  if (!form) return;
  var emailIn = document.getElementById('adminEmail');
  var pass = document.getElementById('adminPassword');
  var toggle = document.getElementById('adminPassToggle');
  var V = window.AuthValidate;

  AuthField.wire(emailIn, function (v) { return V.email(v); });
  AuthPasswordToggle(toggle, pass);

  if (window.history && window.history.replaceState && /[?&]reset=1/.test(window.location.search)) {
    window.history.replaceState({}, '', 'index.php');
  }

  function adminPasswordRequired(v) {
    if (!((v || '').trim())) return 'Password is required.';
    return '';
  }

  AuthField.wire(pass, adminPasswordRequired);

  form.addEventListener('submit', function (e) {
    var em = V.email(emailIn.value);
    var pm = adminPasswordRequired(pass.value);
    AuthField.setError(emailIn, em);
    AuthField.setError(pass, pm);
    if (em || pm) {
      e.preventDefault();
    }
  });
})();
    </script>
</body>
</html>
