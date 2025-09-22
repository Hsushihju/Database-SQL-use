<?php 
session_start();
include 'auth.php'; // 引入權限檢查

// 檢查是否為管理員，不是的話拒絕存取
if (!isAdmin()) {
    echo "<script>alert('⚠️ 您沒有修改權限！'); window.location.href='交通.php';</script>";
    exit;
}

$conn = mysqli_connect("localhost", "A", "", "japan_trip");
mysqli_query($conn, "SET NAMES utf8");

// 編輯表單提交（AJAX 處理）
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $fee = $_POST['fee'];
    $speed = $_POST['speed'];

    $stmt = mysqli_prepare($conn, "UPDATE 交通 SET 名稱=?, 費用=?, 時速=? WHERE id=?");
    mysqli_stmt_bind_param($stmt, "sssi", $name, $fee, $speed, $id);

    if (mysqli_stmt_execute($stmt)) {
        echo json_encode(["success" => true]);
    } else {
        echo json_encode(["success" => false, "error" => mysqli_error($conn)]);
    }
    exit;
}

// 載入要編輯的資料
$id = $_GET['id'];
$sql = "SELECT * FROM 交通 WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$row = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>修改交通</title>
    <link rel="stylesheet" type="text/css" href="表單.css">
</head>
<body>

<h2>✏ 修改交通</h2>
<form id="editForm">
    <input type="hidden" name="id" value="<?= htmlspecialchars($row['id']) ?>">

    <label for="name">名稱：</label>
    <input type="text" name="name" id="name" value="<?= htmlspecialchars($row['名稱']) ?>" required>

    <label for="fee">費用：</label>
    <input type="number" name="fee" id="fee" value="<?= htmlspecialchars($row['費用']) ?>" required>

    <label for="speed">時速：</label>
    <input type="text" name="speed" id="speed" value="<?= htmlspecialchars($row['時速']) ?>" required>

    <div class="actions">
        <input type="submit" value="更新">
        <a href="交通.php" class="cancel">取消</a>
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
            window.location.href = "交通.php";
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
