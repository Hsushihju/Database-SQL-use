
<?php
session_start();

// 登出邏輯：如果網址參數為 ?logout=1
if (isset($_GET['logout']) && $_GET['logout'] == 1) {
    session_destroy(); // 清除所有 session
    header("Location: login.php"); // 導回登入頁
    exit;
}
require_once 'auth.php';
checkLogin();

$conn = mysqli_connect("localhost", "A", "", "japan_trip");
mysqli_query($conn, "SET NAMES utf8");

// 查詢處理
$keyword = $_POST['search'] ?? '';
$keyword_safe = mysqli_real_escape_string($conn, $keyword);
$sql = "SELECT * FROM 起始位置";
if (!empty($keyword)) {
    $sql .= " WHERE 名稱 LIKE '%$keyword_safe%'";
}
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>起始位置管理</title>
    <link rel="stylesheet" href="管理系統.css">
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
    </style>
</head>
<body>
    <div class="user-info">
        <span class="user-type"><?= isAdmin() ? '管理員' : '一般用戶' ?></span>
        <a href="?logout=1" class="logout-btn" onclick="return confirm('確定要登出嗎？')">登出</a>
    </div>

    <h2>📍 起始位置管理系統</h2>

    
        <a href="新增起始位置.php" class="btn">新增起始位置</a>
    

    <!-- 搜尋表單 -->
    <form method="POST" action="">
        搜尋起始位置名稱：
        <input type="text" name="search" placeholder="請輸入關鍵字" value="<?= htmlspecialchars($keyword) ?>">
        <input type="submit" value="查詢">
        <a href="起始位置.php" class="btn-inline">查看全部</a>
    </form>

    <hr>

    <!-- 顯示起始位置資料 -->
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="spot-card">
            <strong>名稱：</strong> <?= htmlspecialchars($row['名稱']) ?><br>
            <strong>費用：</strong> <?= htmlspecialchars($row['費用']) ?> 円<br>
            <strong>介紹：</strong> <?= nl2br(htmlspecialchars($row['介紹'])) ?><br>
            <strong>位置：</strong> <?= htmlspecialchars($row['位置']) ?><br>
            <strong>經緯度：</strong> <?= htmlspecialchars($row['經度']) ?>, <?= htmlspecialchars($row['緯度']) ?><br>

            <?php if (isAdmin()): ?>
                <a href="修改起始位置.php?id=<?= $row['id'] ?>">✏ 修改</a> |
                <a href="刪除起始位置.php?id=<?= $row['id'] ?>" onclick="return confirm('確定要刪除嗎？')">🗑 刪除</a>
            <?php else: ?>
                <a href="#" onclick="alert('❌ 您沒有權限修改！'); return false;" style="color: #bbb;">✏ 修改</a> |
                <a href="#" onclick="alert('❌ 您沒有權限刪除！'); return false;" style="color: #bbb;">🗑 刪除</a>
            <?php endif; ?>
        </div>
    <?php } ?>

    <div class="footer">
        <a href="index.php" class="btn">🏠 返回首頁</a>
    </div>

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
    </script>
</body>
</html>
