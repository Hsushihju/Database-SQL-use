<?php
session_start();

// 登出邏輯：如果網址參數為 ?logout=1
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    session_destroy(); // 清除所有 session
    header("Location: login.php"); // 導回登入頁
    exit;
}
require_once 'auth.php';
checkLogin(); // 確保已登入

$conn = mysqli_connect("localhost", "A", "", "japan_trip");
mysqli_query($conn, "SET NAMES utf8");

// 查詢處理
if (isset($_POST['search'])) {
    $keyword = mysqli_real_escape_string($conn, $_POST['search']);
    $sql = "SELECT * FROM 交通 WHERE 名稱 LIKE '%$keyword%'";
} else {
    $sql = "SELECT * FROM 交通";
}
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>交通管理</title>
    <link rel="stylesheet" href="管理系統.CSS">
    <style>
        .user-info {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 10px 15px;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            font-size: 14px;
            z-index: 1000;
        }
        
        .user-type {
            font-weight: bold;
            color: <?= isAdmin() ? '#e74c3c' : '#3498db' ?>;
        }
        
        .restricted-btn {
            opacity: 0.5;
            cursor: not-allowed;
        }
        
        .admin-only {
            <?= !isAdmin() ? 'display: none;' : '' ?>
        }
    </style>
</head>
<body>
    <div class="user-info">
        <span class="user-type"><?= isAdmin() ? '管理員' : '一般用戶' ?></span>
        <a href="?logout=1" class="logout-btn" onclick="return confirm('確定要登出嗎？')">登出</a>
    </div>

    <h2>📍 交通管理系統</h2>
    
  
    <a href="新增交通.php" class="btn">新增交通</a>

    <!-- 搜尋表單 - 所有用戶都可使用 -->
    <form method="POST" action="">
        搜尋交通名稱：
        <input type="text" name="search" placeholder="請輸入關鍵字">
        <input type="submit" value="查詢">
        <a href="交通.php" class="btn-inline">查看全部</a>
    </form>

    <hr>

    <!-- 顯示交通資料 -->
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="spot-card">
            <strong>名稱：</strong> <?= $row['名稱'] ?><br>
            <strong>費用：</strong> <?= $row['費用'] ?> 円<br>
            <strong>時速：</strong> <?= $row['時速'] ?><br>
    
            <?php if (isAdmin()): ?>
                <!-- 管理員可以看到修改和刪除按鈕 -->
                <a href="修改交通.php?id=<?= $row['id'] ?>">✏ 修改</a> |
                <a href="刪除交通.php?id=<?= $row['id'] ?>" onclick="return confirm('確定要刪除嗎？')">🗑 刪除</a>
            <?php else: ?>
                <!-- 一般用戶看到但無法使用的按鈕 -->
                <a href="#" onclick="showNoPermission()" style="color: #bbb; cursor: not-allowed;">✏ 修改</a> |
                <a href="#" onclick="showNoPermission()" style="color: #bbb; cursor: not-allowed;">🗑 刪除</a>
            <?php endif; ?>
        </div>
    <?php } ?>

    <div class="footer">
        <a href="index.php" class="btn">🏠 返回首頁</a>
    </div>
    
    <!-- 右下角：固定半透明按鈕 (跳到頁面最底部) -->
    <div class="scroll-buttons">
        <button class="btn" onclick="scrollToTop()">▲</button>
        <button class="btn" onclick="scrollToBottom()">▼</button>
    </div>

    <script>
        function scrollToTop() {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        function scrollToBottom() {
            window.scrollTo({ top: document.body.scrollHeight, behavior: 'smooth' });
        }
        
        function showNoPermission() {
            alert('❌ 您沒有權限執行此操作！\n只有管理員才能修改或刪除資料。');
            return false;
        }
    </script>
</body>
</html>