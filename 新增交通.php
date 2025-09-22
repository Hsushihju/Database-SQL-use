<?php
require_once 'auth.php';
checkAdmin(); // 檢查管理員權限

$conn = mysqli_connect("localhost", "A", "", "japan_trip");
mysqli_query($conn, "SET NAMES utf8");

// 如果是從表單送出才執行新增
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 再次檢查權限（AJAX請求）
    checkAdminAjax();
    
    // 取得 POST 資料，使用 null coalescing operator 避免 undefined index
    $name = $_POST['name'] ?? '';
    $fee = $_POST['fee'] ?? '';
    $speed = $_POST['speed'] ?? '';

    if ($name && $fee && $speed) {
        // 查目前最大 id 並 +1
        $result = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM 交通");
        $row = mysqli_fetch_assoc($result);
        $new_id = $row['max_id'] + 1;

        // 使用 $new_id 插入
        $sql = "INSERT INTO 交通 (id, 名稱, 費用, 時速)
                VALUES ('$new_id', '$name', '$fee', '$speed')";

        if (mysqli_query($conn, $sql)) {
            echo "新增成功，ID 為：$new_id";
            exit;
        } else {
            echo "新增失敗：" . mysqli_error($conn);
            exit;
        }
    } else {
        echo "請填寫必要欄位（名稱、費用、時速）。";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>新增交通</title>
    <link rel="stylesheet" href="表單.CSS">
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
            color: #e74c3c;
        }
    </style>
</head>
<body>
    <div class="user-info">
        <span class="user-type">管理員</span>
        <a href="index.php" style="margin-left: 10px; font-size: 12px;">返回首頁</a>
    </div>

    <!-- 表單區塊 -->
    <h2>新增交通</h2>
    <form action="新增交通.php" method="post" id="addForm">
        <label>名稱：</label>
        <input type="text" name="name" placeholder="名稱" required><br>
        
        <label>費用：</label>
        <input type="text" name="fee" placeholder="費用" required><br>
        
        <label>時速：</label>
        <input type="text" name="speed" placeholder="時速" required><br>
     
        <div class="actions">
            <button type="submit" class="left">新增</button>
            <a href="交通.php" class="right">取消</a>
        </div>
    </form>
    
    <script>
    document.getElementById("addForm").addEventListener("submit", function(e) {
        e.preventDefault(); // 防止預設提交

        const formData = new FormData(this);

        fetch("新增交通.php", {
            method: "POST",
            body: formData
        })
        .then(res => res.text())
        .then(text => {
            if (text.includes("新增成功")) {
                alert(text); // 顯示成功訊息
                window.location.href = "交通.php"; // 返回原頁
            } else {
                alert("⚠️ " + text); // 顯示錯誤訊息
            }
        });
    });
    </script>
</body>
</html>