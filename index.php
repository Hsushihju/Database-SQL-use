<?php
session_start();

// 處理登出
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: login.php");
    exit;
}

// 如果沒有登入，重定向到登入頁面
if (!isset($_SESSION['user_type'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8" />
    <title>旅遊首頁</title>
    <style>
        body {
            font-family: "Microsoft JhengHei", sans-serif;
            background: #f5f8fb;
            margin: 0;
            padding: 40px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }
        
        .user-info {
            position: fixed;
            top: 20px;
            right: 20px;
            background: white;
            padding: 15px 20px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
            font-size: 14px;
        }
        
        .user-type {
            font-weight: bold;
            color: <?= $_SESSION['user_type'] == 'admin' ? '#e74c3c' : '#3498db' ?>;
        }
        
        .logout-btn {
            background: #e74c3c;
            color: white;
            text-decoration: none;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            margin-left: 10px;
        }
        
        .logout-btn:hover {
            background: #c0392b;
        }
        
        h2.main-title {
            font-size: 3rem;
            margin-bottom: 50px;
            color: #34495e;
            margin-top: 60px;
        }
        
        .nav-links {
            width: 100%;
            max-width: 400px;
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        
        .nav-links a {
            display: block;
            padding: 15px 30px;
            background: #a9cce3;
            color: #2c3e50;
            text-decoration: none;
            font-size: 1.8rem;
            font-weight: 600;
            border-radius: 10px;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
            text-align: center;
            user-select: none;
            transition: background-color 0.3s ease, box-shadow 0.3s ease;
        }
        
        .nav-links a:hover {
            background: #7ea9d6;
            box-shadow: 0 5px 12px rgba(0,0,0,0.15);
            color: #1b2838;
        }
        
        @media (max-width: 480px) {
            .nav-links {
                max-width: 100%;
            }
            .nav-links a {
                font-size: 1.5rem;
                padding: 12px 20px;
            }
            .user-info {
                position: relative;
                top: auto;
                right: auto;
                margin-bottom: 20px;
            }
        }
    </style>
</head>
<body>
    <div class="user-info">
        歡迎，<span class="user-type"><?= $_SESSION['user_type'] == 'admin' ? '管理員' : '一般用戶' ?></span>
        <a href="?logout=1" class="logout-btn" onclick="return confirm('確定要登出嗎？')">登出</a>
    </div>
    
    <h2 class="main-title">旅遊</h2>
    <nav class="nav-links">
        <a href="景點.php">景點</a>
        <a href="起始位置.php">起始位置</a>
        <a href="交通.php">交通</a>
        <a href="行程.php">行程</a>
    </nav>
</body>
</html>