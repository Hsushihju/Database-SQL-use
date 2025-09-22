<?php
$conn = mysqli_connect("localhost", "A", "", "japan_trip");
mysqli_query($conn, "SET NAMES utf8");


// 如果是從表單送出才執行新增
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // 取得 POST 資料，使用 null coalescing operator 避免 undefined index
    $name = $_POST['name'] ?? '';
    $fee = $_POST['fee'] ?? '';
    $desc = $_POST['desc'] ?? '';
    $location = $_POST['location'] ?? '';
    $lng = $_POST['lng'] ?? '';
    $lat = $_POST['lat'] ?? '';

    if ($name && $fee && $location) {
        // 查目前最大 id 並 +1
        $result = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM 景點");
        $row = mysqli_fetch_assoc($result);
        $new_id = $row['max_id'] + 1;

        // 使用 $new_id 插入
        $sql = "INSERT INTO 景點 (id, 名稱, 費用, 介紹, 位置, 經度, 緯度)
                VALUES ('$new_id', '$name', '$fee', '$desc', '$location', '$lng', '$lat')";

        if (mysqli_query($conn, $sql)) {
            echo "新增成功，ID 為：$new_id";
            exit;
        } else {
            echo "新增失敗：" . mysqli_error($conn);
            exit;
        }
    } else {
        echo "請填寫必要欄位（名稱、費用、位置）。";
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
<!-- 表單區塊 -->
<h2>新增景點</h2>
<form action="新增景點.php" method="post" id="addForm">
    名稱:<input type="text" name="name" placeholder="名稱"><br>
    費用:<input type="text" name="fee" placeholder="費用"><br>
    介紹:<input type="text" name="desc" placeholder="介紹"><br>
    位置:<input type="text" name="location" placeholder="位置"><br>
    經度:<input type="text" name="lng" placeholder="經度"><br>
    緯度:<input type="text" name="lat" placeholder="緯度"><br>
    <div class="actions">
        <button type="submit" class="left">新增</button>
        <a href="景點.php" class="right">取消</a>
    </div>
</form>
<script>
document.getElementById("addForm").addEventListener("submit", function(e) {
    e.preventDefault(); // 防止預設提交

    const formData = new FormData(this);

    fetch("新增景點.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(text => {
        if (text.includes("新增成功")) {
            alert(text); // 顯示成功訊息
            window.location.href = "景點.php"; // 返回原頁
        } else {
            alert("⚠️ " + text); // 顯示錯誤訊息
        }
    });
});
</script>

</body>
</html>

