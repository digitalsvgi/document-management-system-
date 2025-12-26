<?php
session_start();
require_once __DIR__ . '/../includes/db.php';

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'institution_admin';
$institution_id = $_POST['institution_id'] ?? null;

if (!$email || !$password) {
    $_SESSION['error'] = 'All fields are required';
    header('Location: index.php');
    exit;
}

/* ✅ SUPER ADMIN LOGIN */
if ($role === 'super_admin') {

    $stmt = $pdo->prepare("
        SELECT * FROM users 
        WHERE email = ? AND role = 'super_admin'
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

/* ✅ MANAGEMENT LOGIN */
} elseif ($role === 'management') {

    $stmt = $pdo->prepare("
        SELECT * FROM users 
        WHERE email = ? AND role = 'management'
        LIMIT 1
    ");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

/* ✅ INSTITUTION ADMIN LOGIN */
} else {

    if (!$institution_id) {
        $_SESSION['error'] = 'Please select an institution';
        header('Location: index.php');
        exit;
    }

    $stmt = $pdo->prepare("
        SELECT * FROM users
        WHERE email = ?
          AND institution_id = ?
          AND role = 'institution_admin'
        LIMIT 1
    ");
    $stmt->execute([$email, $institution_id]);
    $user = $stmt->fetch();
}

/* ❌ User not found */
if (!$user) {
    $_SESSION['error'] = 'Invalid credentials';
    header('Location: index.php');
    exit;
}

/* ❌ Password check */
if (!password_verify($password, $user['password'])) {
    $_SESSION['error'] = 'Invalid credentials';
    header('Location: index.php');
    exit;
}

/* ✅ SESSION SET (FINAL & CLEAN) */
$_SESSION['user_id'] = $user['id'];
$_SESSION['role'] = $user['role'];
$_SESSION['institution_id'] = $user['institution_id'] ?? null;

/* ✅ REDIRECT */
header('Location: dashboard.php');
exit;
