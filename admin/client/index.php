<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$auth_registration_toast = '';
if (!empty($_SESSION['auth_toast_success'])) {
    $auth_registration_toast = (string) $_SESSION['auth_toast_success'];
    unset($_SESSION['auth_toast_success']);
}
$checkout_payment_success = isset($_GET['payment_success']) && $_GET['payment_success'] === '1';
include_once("header.php");
include_once("main.php");
include_once("footer.php");
if ($checkout_payment_success) {
    ?>
<script>
(function () {
  var iframe = document.createElement('iframe');
  iframe.setAttribute('hidden', '');
  iframe.style.cssText = 'position:absolute;width:0;height:0;border:0;';
  iframe.src = 'invoice-download.php';
  document.body.appendChild(iframe);
  if (window.history && window.history.replaceState) {
    window.history.replaceState({}, '', 'index.php');
  }
})();
</script>
    <?php
}
