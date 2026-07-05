<?php require_once "controllerUserData.php"; ?>
<?php 
$email = $_SESSION['email'] ?? '';
if ($email === '' || $email === false) {
  header('Location: login-user.php');
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Code Verification - FurniCart</title>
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
            <h1 class="auth-title">Verify your email</h1>
            <p class="auth-sub">Enter the verification code sent to your email.</p>

            <form action="user-otp.php" method="POST" autocomplete="off">
                <?php if(isset($_SESSION['info'])): ?>
                    <div class="alert-success">
                        <?php echo htmlspecialchars($_SESSION['info']); ?>
                    </div>
                <?php endif; ?>
                
                <?php if(count($errors) > 0): ?>
                    <div class="alert-danger">
                        <?php foreach($errors as $showerror){ echo htmlspecialchars($showerror) . '<br>'; } ?>
                    </div>
                <?php endif; ?>

                <div class="auth-field">
                    <label class="auth-label" for="otpCode">Verification Code</label>
                    <div class="auth-input-wrap">
                        <svg class="auth-input-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                        <input type="number" name="otp" id="otpCode" placeholder="Enter verification code" required>
                    </div>
                </div>

                <button type="submit" name="check" class="auth-btn">
                    <span class="auth-btn-text">Submit Code</span>
                </button>
            </form>
        </div>
    </div>
</body>
</html>