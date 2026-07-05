<?php
/**
 * Persists checkout billing fields to $_SESSION before Razorpay redirect (GET-only success URL).
 */
session_start();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'message' => 'Method not allowed']);
    exit;
}

if (!isset($_SESSION['email'])) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'message' => 'Forbidden']);
    exit;
}

if (isset($_POST['fname'])) {
    $_SESSION['first_name'] = trim((string) $_POST['fname']);
}
if (isset($_POST['email'])) {
    $_SESSION['email'] = trim((string) $_POST['email']);
}
if (isset($_POST['pn'])) {
    $_SESSION['phone'] = trim((string) $_POST['pn']);
}
if (isset($_POST['pin'])) {
    $_SESSION['pin'] = trim((string) $_POST['pin']);
}
if (isset($_POST['address'])) {
    $_SESSION['address'] = trim((string) $_POST['address']);
}
if (isset($_POST['lname'])) {
    $_SESSION['last_name'] = trim((string) $_POST['lname']);
}

echo json_encode(['ok' => true]);
