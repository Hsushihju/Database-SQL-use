<?php
session_start();

// 處理登入
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';
    
    // 簡單的帳號密碼驗證
    if ($username == 'admin' && $password == 'admin123') {
        $_SESSION['user_type'] = 'admin';
        $_SESSION['username'] = 'admin';
        header("Location: index.php");
        exit;
    } elseif ($username == 'user' && $password == 'user123') {
        $_SESSION['user_type'] = 'user';
        $_SESSION['username'] = 'user';
        header("Location: index.php");
        exit;
    } else {
        $error = "帳號或密碼錯誤！";
    }
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>登入系統</title>
    <style>
        body {
            font-family: "Microsoft JhengHei", sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        
        .login-container {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
        }
        
        .login-title {
            text-align: center;
            color: #333;
            margin-bottom: 30px;
            font-size: 28px;
            font-weight: 600;
        }
        
        .form-group {
            margin-bottom: 20px;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        
        input[type="text"], input[type="password"] {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e1e1e1;
            border-radius: 10px;
            font-size: 16px;
            transition: border-color 0.3s ease;
            box-sizing: border-box;
        }
        
        input[type="text"]:focus, input[type="password"]:focus {
            outline: none;
            border-color: #667eea;
        }
        
        .login-btn {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 18px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.2s ease;
        }
        
        .login-btn:hover {
            transform: translateY(-2px);
        }
        
        .error {
            color: #e74c3c;
            text-align: center;
            margin-top: 15px;
            font-weight: 500;
        }
        
        .demo-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-top: 20px;
            font-size: 14px;
            color: #666;
        }
        
        .demo-info h4 {
            margin: 0 0 10px 0;
            color: #333;
        }
        
        .demo-account {
            margin: 8px 0;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <h2 class="login-title">🔐 旅遊系統登入</h2>
        
        <form method="POST">
            <div class="form-group">
                <label for="username">帳號：</label>
                <input type="text" id="username" name="username" required>
            </div>
            
            <div class="form-group">
                <label for="password">密碼：</label>
                <input type="password" id="password" name="password" required>
            </div>
            
            <button type="submit" class="login-btn">登入</button>
            
            <?php if (isset($error)): ?>
                <div class="error"><?= $error ?></div>
            <?php endif; ?>
        </form>
        
        <div class="demo-info">
            <h4>測試帳號：</h4>
            <div class="demo-account">
                <strong>管理員：</strong> admin / admin123<br>
                <small>可使用所有功能（查詢、新增、修改、刪除）</small>
            </div>
            <div class="demo-account">
                <strong>一般用戶：</strong> user / user123<br>
                <small>只能查詢，無法刪除、修改、新增</small>
            </div>
        </div>
    </div>
</body>
</html>