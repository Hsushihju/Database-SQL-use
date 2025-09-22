
<?php
include 'auth.php'; // 引入權限檢查

// 檢查是否為管理員，不是的話拒絕存取
if (!isAdmin()) {
    echo "<script>alert('⚠️ 您沒有修改權限！'); window.location.href='起始位置.php';</script>";
    exit;
}

$conn = mysqli_connect("localhost", "A", "", "japan_trip");
mysqli_query($conn, "SET NAMES utf8");

// 編輯表單提交（AJAX 處理）
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $fee = $_POST['fee'];
    $desc = $_POST['desc'];
    $location = $_POST['location'];
    $lng = $_POST['lng'];
    $lat = $_POST['lat'];

    $sql = "UPDATE 起始位置 SET 名稱='$name', 費用='$fee', 介紹='$desc', 位置='$location', 經度='$lng', 緯度='$lat'
            WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($conn)]);
    }
    exit;
}

// 載入要編輯的資料
if (!isset($_GET['id'])) {
    echo "<script>alert('⚠️ 無效的請求！'); window.location.href='起始位置.php';</script>";
    exit;
}

$id = $_GET['id'];
$sql = "SELECT * FROM 起始位置 WHERE id = $id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

if (!$row) {
    echo "<script>alert('⚠️ 找不到該起始位置！'); window.location.href='起始位置.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>修改起始位置</title>
    <link rel="stylesheet" type="text/css" href="表單.css">
</head>
<body>
    <?= getLoginStatus() ?>
    
    <h2>✏ 修改起始位置</h2>
    <form method="POST" id="editForm">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">
        名稱：<input type="text" name="name" value="<?= htmlspecialchars($row['名稱']) ?>" required><br>
        費用：<input type="number" name="fee" value="<?= htmlspecialchars($row['費用']) ?>" required><br>
        介紹：<input type="text" name="desc" value="<?= htmlspecialchars($row['介紹']) ?>"><br>
        位置：<input type="text" name="location" value="<?= htmlspecialchars($row['位置']) ?>" required><br>
        經度：<input type="text" name="lng" value="<?= htmlspecialchars($row['經度']) ?>"><br>
        緯度：<input type="text" name="lat" value="<?= htmlspecialchars($row['緯度']) ?>"><br>
        <div class="actions">
            <input type="submit" value="更新" class="left">
            <a href="起始位置.php" class="right">取消</a>
        </div>
    </form>

    <script>
    document.getElementById("editForm").addEventListener("submit", function(e) {
        e.preventDefault(); // 阻止表單預設提交

        const formData = new FormData(this);

        fetch(window.location.href, {
            method: "POST",
            headers: {
                "X-Requested-With": "XMLHttpRequest" // 告訴 PHP 這是 AJAX 請求
            },
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                alert("✅ 修改成功！");
                window.location.href = "起始位置.php";
            } else {
                alert("❌ 修改失敗：" + data.error);
            }
        })
        .catch(error => {
            alert("發生錯誤：" + error);
        });
    });
    </script>

</body>
</html>
