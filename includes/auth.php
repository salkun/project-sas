<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function isAdmin() {
    return isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ../login.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if (!isAdmin()) {
        header('Location: ../pages/dashboard.php?error=unauthorized');
        exit;
    }
}

function login($email, $password) {
    $db = getDB();
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND password = ?");
    $stmt->execute([$email, $password]);
    $user = $stmt->fetch();
    if ($user) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        return true;
    }
    return false;
}

function logout() {
    session_destroy();
    header('Location: ../index.php');
    exit;
}

function getDashboardStats() {
    $db = getDB();
    $stats = [];
    $stats['total_items'] = $db->query("SELECT COUNT(*) FROM items WHERE status='active'")->fetchColumn();
    $stats['total_categories'] = $db->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $stats['low_stock'] = $db->query("SELECT COUNT(*) FROM items WHERE quantity <= 5 AND status='active'")->fetchColumn();
    $stats['total_value'] = $db->query("SELECT SUM(quantity * price) FROM items WHERE status='active'")->fetchColumn() ?? 0;
    $stats['recent_transactions'] = $db->query("SELECT t.*, i.name as item_name, u.name as user_name FROM transactions t LEFT JOIN items i ON t.item_id=i.id LEFT JOIN users u ON t.user_id=u.id ORDER BY t.created_at DESC LIMIT 5")->fetchAll();
    return $stats;
}
?>
