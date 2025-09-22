
<?php
session_start();
$conn = mysqli_connect("localhost", "A", "", "japan_trip");
mysqli_query($conn, "SET NAMES utf8");

// 權限檢查
$is_logged_in = isset($_SESSION['username']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// 表單送出處理
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!$is_logged_in) {
        echo "⚠️ 請先登入才能新增起始位置。";
        exit;
    }

    $name = $_POST['name'] ?? '';
    $fee = $_POST['fee'] ?? '';
    $desc = $_POST['desc'] ?? '';
    $location = $_POST['location'] ?? '';
    $lng = $_POST['lng'] ?? '';
    $lat = $_POST['lat'] ?? '';

    if ($name && $fee && $location) {
        $result = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM 起始位置");
        $row = mysqli_fetch_assoc($result);
        $new_id = $row['max_id'] + 1;

        $sql = "INSERT INTO 起始位置 (id, 名稱, 費用, 介紹, 位置, 經度, 緯度)
                VALUES ('$new_id', '$name', '$fee', '$desc', '$location', '$lng', '$lat')";
        if (mysqli_query($conn, $sql)) {
            echo "新增成功，ID 為：$new_id";
            exit;
        } else {
            echo "新增失敗：" . mysqli_error($conn);
            exit;
        }
    } else {
        echo "⚠️ 請填寫必要欄位（名稱、費用、位置）。";
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>新增起始位置</title>
    <link rel="stylesheet" href="表單.CSS">
</head>
<body>
<h2>新增起始位置</h2>

<?php if (!$is_logged_in): ?>
    <p style="color:red;">⚠️ 您尚未登入，僅能瀏覽此頁面。</p>
<?php endif; ?>

<form action="新增起始位置.php" method="post" id="addForm">
    名稱:<input type="text" name="name" placeholder="名稱"><br>
    費用:<input type="text" name="fee" placeholder="費用"><br>
    介紹:<input type="text" name="desc" placeholder="介紹"><br>
    位置:<input type="text" name="location" placeholder="位置"><br>
    經度:<input type="text" name="lng" placeholder="經度"><br>
    緯度:<input type="text" name="lat" placeholder="緯度"><br>

    <div class="actions">
        <button type="submit" class="left">新增</button>
        <a href="起始位置.php" class="right">取消</a>
    </div>
</form>

<?php if ($is_logged_in): ?>
    <hr>
<h3>
    使用者：<?= htmlspecialchars($_SESSION['username']) ?>
    （<?= isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : '未定義' ?>）
</h3>    <?php if (!$is_admin): ?>
        <script>
            function noPermission() {
                alert("⚠️ 您沒有刪除或修改的權限！");
            }
        </script>
    <?php endif; ?>
<?php endif; ?>

<script>
document.getElementById("addForm").addEventListener("submit", function(e) {
    e.preventDefault();
    const formData = new FormData(this);
    fetch("新增起始位置.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(text => {
        if (text.includes("新增成功")) {
            alert(text);
            window.location.href = "起始位置.php";
        } else {
            alert("⚠️ " + text);
        }
    });
});
</script>
</body>
</html>
