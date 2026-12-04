<?php
require_once __DIR__ . '/../config/db.php';

if (($_GET['action'] ?? '') === 'logout') {
    unset($_SESSION['user_id'], $_SESSION['user_name']);
    header('Location: ../index.php');
    exit;
}

header('Content-Type: application/json; charset=utf-8');
$input = json_decode(file_get_contents('php://input'), true) ?: $_POST;
$action = $input['action'] ?? '';

if ($action === 'login') {
    $email = trim($input['email'] ?? '');
    $pass  = $input['password'] ?? '';

    $stmt = $pdo->prepare("SELECT id, full_name, password_hash FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user_id'] = (int)$user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        echo json_encode(['success' => true]);
        exit;
    }
    echo json_encode(['success' => false, 'message' => 'بيانات الدخول غير صحيحة.'], JSON_UNESCAPED_UNICODE);
    exit;
}

if ($action === 'register') {
    $name  = trim($input['full_name'] ?? '');
    $email = trim($input['email'] ?? '');
    $pass  = $input['password'] ?? '';

    if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 6) {
        echo json_encode(['success' => false, 'message' => 'يرجى إدخال بيانات صحيحة.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $chk = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $chk->execute([$email]);
    if ($chk->fetch()) {
        echo json_encode(['success' => false, 'message' => 'البريد الإلكتروني مسجل مسبقاً.'], JSON_UNESCAPED_UNICODE);
        exit;
    }

    $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, password_hash($pass, PASSWORD_DEFAULT)]);
    $_SESSION['user_id'] = (int)$pdo->lastInsertId();
    $_SESSION['user_name'] = $name;

    echo json_encode(['success' => true]);
    exit;
}
