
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
$sql = "
SELECT 
    行程.id,
    行程.名稱 AS 行程名稱,
    行程.費用,
    行程.距離,
    行程.時間,
    景點.名稱 AS 景點名稱,
    起始位置.名稱 AS 起始位置名稱,
    交通.名稱 AS 交通名稱
FROM 行程
JOIN 景點 ON 行程.景點_id = 景點.id
JOIN 起始位置 ON 行程.起始位置_id = 起始位置.id
JOIN 交通 ON 行程.交通_id = 交通.id
";
if (!empty($keyword)) {
    $sql .= " WHERE 行程.名稱 LIKE '%$keyword_safe%'";
}
$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>行程管理</title>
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
    
    <h2>📍 行程管理系統</h2>
    
        <a href="新增行程.php" class="btn">新增行程</a>
    

    <!-- 搜尋表單 -->
    <form method="POST" action="">
        搜尋行程名稱：
        <input type="text" name="search" placeholder="請輸入關鍵字" value="<?= htmlspecialchars($keyword) ?>">
        <input type="submit" value="查詢">
        <a href="行程.php" class="btn-inline">查看全部</a>
    </form>

    <hr>

    <!-- 顯示行程資料 -->
    <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <div class="spot-card">
            <strong>行程名稱：</strong> <?= htmlspecialchars($row['行程名稱']) ?><br>
            <strong>景點：</strong> <?= htmlspecialchars($row['景點名稱']) ?><br>
            <strong>起始位置：</strong> <?= htmlspecialchars($row['起始位置名稱']) ?><br>
            <strong>交通方式：</strong> <?= htmlspecialchars($row['交通名稱']) ?><br>
            <strong>距離：</strong> <?= htmlspecialchars($row['距離']) ?> km<br>
            <strong>時間：</strong> <?= htmlspecialchars($row['時間']) ?> 分鐘<br>
            <strong>費用：</strong> <?= htmlspecialchars($row['費用']) ?> 円<br>

            <?php if (isAdmin()): ?>
                <a href="修改行程.php?id=<?= $row['id'] ?>">✏ 修改</a> |
                <a href="刪除行程.php?id=<?= $row['id'] ?>" onclick="return confirm('確定要刪除嗎？')">🗑 刪除</a>
            <?php else: ?>
                <a href="#" onclick="alert('⚠️ 您沒有修改權限！'); return false;" style="opacity: 0.5; cursor: not-allowed;">✏ 修改</a> |
                <a href="#" onclick="alert('⚠️ 您沒有刪除權限！'); return false;" style="opacity: 0.5; cursor: not-allowed;">🗑 刪除</a>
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
