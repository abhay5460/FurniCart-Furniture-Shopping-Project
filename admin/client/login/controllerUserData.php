<?php 
if (!ob_get_level()) {
    ob_start();
}
session_start();
require "connection.php";
require_once __DIR__ . '/client_mail.php';
require_once __DIR__ . '/client_password_reset.php';

$client_password_reset_token = '';
$client_password_reset_row = null;
if (
    ($_SERVER['REQUEST_METHOD'] ?? '') === 'GET'
    && isset($_GET['token'])
    && is_string($_GET['token'])
    && strpos((string) ($_SERVER['SCRIPT_NAME'] ?? ''), 'new-password.php') !== false
) {
    $tn = normalize_reset_token($_GET['token']);
    if ($tn !== '') {
        $client_password_reset_token = $tn;
        $client_password_reset_row = client_fetch_valid_client_token($con, $tn);
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ct = $_SERVER['CONTENT_TYPE'] ?? '';
    if (stripos($ct, 'application/json') !== false) {
        $raw = file_get_contents('php://input');
        if ($raw !== false && $raw !== '') {
            $decoded = json_decode($raw, true);
            if (is_array($decoded)) {
                $_POST = array_replace($_POST, $decoded);
            }
        }
    }
}

function auth_wants_json() {
    if (!empty($_SERVER['HTTP_X_AUTH_JSON'])) {
        return true;
    }
    $a = $_SERVER['HTTP_ACCEPT'] ?? '';
    if (stripos($a, 'application/json') !== false) {
        return true;
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $ct = $_SERVER['CONTENT_TYPE'] ?? '';
        if (stripos($ct, 'application/json') !== false) {
            return true;
        }
    }
    return false;
}

/** True when the request targets this machine (XAMPP / local dev — mail() rarely works). */
function auth_is_localhost() {
    $host = strtolower($_SERVER['HTTP_HOST'] ?? '');
    if (preg_match('/^(localhost:3307|127\.0\.0\.1|\[::1\])(:\d+)?$/', $host)) {
        return true;
    }
    $addr = $_SERVER['SERVER_ADDR'] ?? '';
    return $addr === '127.0.0.1' || $addr === '::1';
}

function auth_mail_plain($to, $subject, $body) {
    $to = trim($to);
    if ($to === '') {
        return false;
    }
    $headers = "MIME-Version: 1.0\r\n"
        . "Content-Type: text/plain; charset=UTF-8\r\n"
        . "From: Woodcraft <noreply@localhost>\r\n";
    return @mail($to, $subject, $body, $headers);
}

function auth_json_response($ok, $message, $extra = []) {
    while (ob_get_level() > 0) {
        ob_end_clean();
    }
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge([
        'ok' => $ok,
        'message' => $message,
    ], $extra));
    exit();
}

function auth_first_error($errors) {
    if (!is_array($errors) || count($errors) === 0) {
        return 'Something went wrong.';
    }
    return (string) reset($errors);
}

/** @return array{0:string,1:string,2:string} first, last, mobile raw trimmed */
function auth_parse_signup_profile($post) {
    $first = trim($post['first_name'] ?? '');
    $last = trim($post['last_name'] ?? '');
    $mobile = trim(preg_replace('/\s+/', '', $post['mobile'] ?? ''));
    if ($first === '' && $last === '' && $mobile === '' && !empty($post['name'])) {
        $combined = trim($post['name']);
        $parts = preg_split('/\s*·\s*/u', $combined);
        $main = trim($parts[0] ?? '');
        if (isset($parts[1]) && $parts[1] !== '') {
            $mobile = trim(preg_replace('/\s+/', '', $parts[1]));
        }
        $nameBits = preg_split('/\s+/', $main, 2);
        $first = $nameBits[0] ?? '';
        $last = isset($nameBits[1]) ? $nameBits[1] : '';
    }
    return [$first, $last, $mobile];
}

function auth_user_display_name($row) {
    if (!$row || !is_array($row)) {
        return '';
    }
    $fn = trim($row['first_name'] ?? '');
    $ln = trim($row['last_name'] ?? '');
    $full = trim($fn . ' ' . $ln);
    return $full !== '' ? $full : (string) ($row['name'] ?? '');
}

$email = "";
$name = "";
$errors = array();

//if user signup button
if(isset($_POST['signup'])){
    list($first_raw, $last_raw, $mobile_raw) = auth_parse_signup_profile($_POST);
    $first = mysqli_real_escape_string($con, $first_raw);
    $last = mysqli_real_escape_string($con, $last_raw);
    $mobile = mysqli_real_escape_string($con, $mobile_raw);
    $email_raw = trim($_POST['email'] ?? '');
    $email_esc = mysqli_real_escape_string($con, $email_raw);
    $password_in = (string) ($_POST['password'] ?? '');
    $cpassword_in = (string) ($_POST['cpassword'] ?? '');
    $name = mysqli_real_escape_string($con, trim($_POST['name'] ?? ($first_raw . ' ' . $last_raw)));
    $email = $email_raw;

    if($first_raw === '' || $last_raw === ''){
        $errors['name'] = "First and last name are required.";
    }
    if($mobile_raw === '' || strlen($mobile_raw) !== 10 || !ctype_digit($mobile_raw)){
        $errors['mobile'] = "Valid 10-digit mobile number is required.";
    }
    if($password_in !== $cpassword_in){
        $errors['password'] = "Confirm password not matched!";
    }
    $email_check = "SELECT user_id FROM users WHERE email = '$email_esc'";
    $res = mysqli_query($con, $email_check);
    if($res && mysqli_num_rows($res) > 0){
        $errors['email'] = "Email that you have entered is already exist!";
    } elseif (!$res) {
        $errors['db-error'] = "Unable to verify email. Please try again.";
    }
    if(count($errors) === 0){
        $encpass = password_hash($password_in, PASSWORD_BCRYPT);
        $encpass_db = mysqli_real_escape_string($con, $encpass);
        $code = random_int(100000, 999999);
        $status = 0;
        $insert_data = "INSERT INTO users (first_name, last_name, mobile, email, password, code, status)
                        VALUES ('$first', '$last', '$mobile', '$email_esc', '$encpass_db', $code, $status)";
        $data_check = mysqli_query($con, $insert_data);
        if($data_check){
            $new_user_id = (int) mysqli_insert_id($con);
            $mail_result = client_send_verification_otp_email($email_raw, (string) $code);

            if ($mail_result !== true) {
                mysqli_query($con, "DELETE FROM users WHERE user_id = $new_user_id LIMIT 1");
                $errors['otp-error'] = is_string($mail_result)
                    ? ('Could not send email: ' . $mail_result)
                    : 'Failed to send verification email. Check SMTP settings in admin-login/config/mail_config.local.php.';
            } else {
                unset($_SESSION['dev_verification_code']);
                $_SESSION['info'] = 'We\'ve sent a verification code to ' . $email_raw;
                $_SESSION['email'] = $email_raw;
                $_SESSION['password'] = $password_in;
                if (auth_wants_json()) {
                    auth_json_response(true, 'Verification code sent to your email.', ['redirect' => 'user-otp.php']);
                }
                header('location: user-otp.php');
                exit();
            }
        }else{
            $errors['db-error'] = "Failed while inserting data into database!";
        }
    }
    if (count($errors) > 0 && auth_wants_json()) {
        auth_json_response(false, auth_first_error($errors));
    }

}
    //if user click verification code submit button
    if(isset($_POST['check'])){
        $_SESSION['info'] = "";
        $otp_code = mysqli_real_escape_string($con, $_POST['otp']);
        $check_code = "SELECT * FROM users WHERE code = $otp_code";
        $code_res = mysqli_query($con, $check_code);
        if($code_res && mysqli_num_rows($code_res) > 0){
            $fetch_data = mysqli_fetch_assoc($code_res);
            $fetch_code = (int) $fetch_data['code'];
            $email = $fetch_data['email'];
            $code = 0;
            $status = 1;
            $update_otp = "UPDATE users SET code = $code, status = $status WHERE code = $fetch_code";
            $update_res = mysqli_query($con, $update_otp);
            if($update_res){
                unset($_SESSION['dev_verification_code']);
                $_SESSION['name'] = auth_user_display_name($fetch_data);
                $_SESSION['email'] = $email;
                $_SESSION['user_id'] = (int) ($fetch_data['user_id'] ?? 0);
                $_SESSION['auth_toast_success'] = "Registration successful! Welcome aboard.";
                header('location: ../index.php');
                exit();
            }else{
                $errors['otp-error'] = "Failed while updating code!";
            }
        }else{
            $errors['otp-error'] = "You've entered incorrect code!";
        }
    }

    //if user click login button
    if(isset($_POST['login'])){
        $email_raw = trim($_POST['email'] ?? '');
        $email_esc = mysqli_real_escape_string($con, $email_raw);
        $email = $email_raw;
        $password_in = (string) ($_POST['password'] ?? '');
        $check_email = "SELECT * FROM users WHERE email = '$email_esc'";
        $res = mysqli_query($con, $check_email);
        if($res && mysqli_num_rows($res) > 0){
            $fetch = mysqli_fetch_assoc($res);
            $fetch_pass = $fetch['password'];
            if(password_verify($password_in, $fetch_pass)){
                $_SESSION['email'] = $email_raw;
                $status = (int) $fetch['status'];
                if($status === 1){
                  $_SESSION['email'] = $email_raw;
                  $_SESSION['password'] = $password_in;
                  $_SESSION['name'] = auth_user_display_name($fetch);
                  $_SESSION['user_id'] = (int) ($fetch['user_id'] ?? 0);
                    if (auth_wants_json()) {
                        auth_json_response(true, "Login successful.", ['redirect' => '../index.php']);
                    }
                    header('location: ../index.php');
                    exit();
                }else{
                    $info = "It's look like you haven't still verify your email - $email_raw";
                    $_SESSION['info'] = $info;
                    if (auth_wants_json()) {
                        auth_json_response(true, $info, ['redirect' => 'user-otp.php']);
                    }
                    header('location: user-otp.php');
                    exit();
                }
            }else{
                $errors['email'] = "Incorrect email or password!";
            }
        }elseif (!$res) {
            $errors['email'] = "Unable to sign in. Please try again.";
        }else{
            $errors['email'] = "It's look like you're not yet a member! Click on the bottom link to signup.";
        }
        if (count($errors) > 0 && auth_wants_json()) {
            auth_json_response(false, auth_first_error($errors));
        }
    }

    //if user click continue button in forgot password form
    if(isset($_POST['check-email'])){
        $email_raw = trim($_POST['email'] ?? '');
        $email_esc = mysqli_real_escape_string($con, $email_raw);
        $email = $email_raw;
        $check_email = "SELECT * FROM users WHERE email='$email_esc'";
        $run_sql = mysqli_query($con, $check_email);
        if($run_sql && mysqli_num_rows($run_sql) > 0){
            $fetch_user = mysqli_fetch_assoc($run_sql);
            if ((int) ($fetch_user['status'] ?? 0) !== 1) {
                $errors['email'] = "Your account must be verified before you can reset your password.";
            } else {
                ensure_password_resets_table($con);
                client_ensure_client_reset_kind_enum($con);
                $token = bin2hex(random_bytes(32));
                invalidate_existing_tokens($con, $email_raw, 'client');
                insert_reset_token($con, $email_raw, $token, 'client', 3600);
                $resetUrl = client_login_base_url() . '/new-password.php?' . http_build_query(['token' => $token]);
                $mail_result = client_send_client_reset_link_email($email_raw, $resetUrl);
                if ($mail_result !== true) {
                    $del = $con->prepare('DELETE FROM password_resets WHERE email = ? AND reset_kind = ?');
                    $rk = 'client';
                    $del->bind_param('ss', $email_raw, $rk);
                    $del->execute();
                    $errors['otp-error'] = is_string($mail_result)
                        ? ('Could not send email: ' . $mail_result)
                        : 'Failed to send reset email. Check SMTP settings.';
                } else {
                    unset($_SESSION['dev_reset_code']);
                    $_SESSION['info'] = 'Check your email for a link to reset your password.';
                    if (auth_wants_json()) {
                        auth_json_response(
                            true,
                            'If an account exists for that email, we sent reset instructions.',
                            ['redirect' => 'login-user.php?reset_sent=1']
                        );
                    }
                    header('location: login-user.php?reset_sent=1');
                    exit();
                }
            }
        }elseif (!$run_sql) {
            $errors['email'] = "Unable to look up that email. Please try again.";
        }else{
            $errors['email'] = "No account found for that email address.";
        }
        if (count($errors) > 0 && auth_wants_json()) {
            auth_json_response(false, auth_first_error($errors));
        }
    }

    //if user click check reset otp button
    if(isset($_POST['check-reset-otp'])){
        $_SESSION['info'] = "";
        $otp_code = mysqli_real_escape_string($con, $_POST['otp']);
        $check_code = "SELECT * FROM users WHERE code = $otp_code";
        $code_res = mysqli_query($con, $check_code);
        if($code_res && mysqli_num_rows($code_res) > 0){
            $fetch_data = mysqli_fetch_assoc($code_res);
            $email = $fetch_data['email'];
            $_SESSION['email'] = $email;
            unset($_SESSION['dev_reset_code']);
            $info = "Please create a new password that you don't use on any other site.";
            $_SESSION['info'] = $info;
            header('location: new-password.php');
            exit();
        }else{
            $errors['otp-error'] = "You've entered incorrect code!";
        }
    }

    //if user click change password button
    if(isset($_POST['change-password'])){
        $_SESSION['info'] = "";
        $password_in = (string) ($_POST['password'] ?? '');
        $cpassword_in = (string) ($_POST['cpassword'] ?? '');
        if($password_in !== $cpassword_in){
            $errors['password'] = "Confirm password not matched!";
        }else{
            $reset_tok = normalize_reset_token((string) ($_POST['reset_token'] ?? ''));
            $email_from_token = null;
            if ($reset_tok !== '') {
                $rowtok = client_fetch_valid_client_token($con, $reset_tok);
                if (!$rowtok || ($rowtok['reset_kind'] ?? '') !== 'client' || ($rowtok['email'] ?? '') === '') {
                    $errors['db-error'] = "This reset link is invalid or has expired. Request a new one from forgot password.";
                } else {
                    $email_from_token = (string) $rowtok['email'];
                }
            }
            $email_esc = '';
            if (count($errors) === 0) {
                if ($email_from_token !== null) {
                    $email_esc = mysqli_real_escape_string($con, $email_from_token);
                } else {
                    $email_esc = mysqli_real_escape_string($con, $_SESSION['email'] ?? '');
                    if ($email_esc === '') {
                        $errors['db-error'] = "Session expired. Open the reset link from your email again.";
                    }
                }
            }
            if (count($errors) === 0) {
                $code = 0;
                $encpass = password_hash($password_in, PASSWORD_BCRYPT);
                $encpass_db = mysqli_real_escape_string($con, $encpass);
                $update_pass = "UPDATE users SET code = $code, password = '$encpass_db' WHERE email = '$email_esc'";
                $run_query = mysqli_query($con, $update_pass);
                if($run_query){
                    if ($reset_tok !== '') {
                        delete_reset_token($con, $reset_tok);
                    }
                    $info = "Your password changed. Now you can login with your new password.";
                    $_SESSION['info'] = $info;
                    $_SESSION['email'] = $email_from_token !== null ? $email_from_token : ($_SESSION['email'] ?? '');
                    header('Location: password-changed.php');
                    exit();
                }else{
                    $errors['db-error'] = "Failed to change your password!";
                }
            }
        }
    }
    
   //if login now button click
    if(isset($_POST['login-now'])){
        header('Location: login-user.php');
        exit();
    }

