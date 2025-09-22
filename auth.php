<?php
// 權限檢查公用檔案
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 檢查是否已登入
function checkLogin() {
    if (!isset($_SESSION['user_type'])) {
        header("Location: login.php");
        exit;
    }
}

// 檢查是否為管理員
function checkAdmin() {
    checkLogin();
    if ($_SESSION['user_type'] != 'admin') {
        echo "<script>
            alert('❌ 您沒有權限執行此操作！\\n只有管理員才能使用此功能。');
            history.back();
        </script>";
        exit;
    }
}

// 檢查管理員權限（用於AJAX）
function checkAdminAjax() {
    checkLogin();
    if ($_SESSION['user_type'] != 'admin') {
        echo json_encode(["success" => false, "error" => "您沒有權限執行此操作！"]);
        exit;
    }
}

// 獲取用戶類型
function getUserType() {
    return $_SESSION['user_type'] ?? 'guest';
}

// 獲取用戶名稱
function getUsername() {
    return $_SESSION['username'] ?? '訪客';
}

// 檢查是否為管理員（回傳布林值）
function isAdmin() {
    return isset($_SESSION['user_type']) && $_SESSION['user_type'] == 'admin';
}

function getLoginStatus() {
    if (isset($_SESSION['username'])) {
        return "<div class='login-status'>👤 已登入：{$_SESSION['username']}</div>";
    } else {
        return "<div class='login-status'>🔒 尚未登入</div>";
    }
}
?>