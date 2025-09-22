<?php
include 'auth.php'; // 引入權限檢查

// 檢查是否為管理員，不是的話拒絕存取
if (!isAdmin()) {
    echo "<script>alert('⚠️ 您沒有修改權限！'); window.location.href='行程.php';</script>";
    exit;
}

$conn = mysqli_connect("localhost", "A", "", "japan_trip");
mysqli_query($conn, "SET NAMES utf8");

// 共用：下拉選單資料
$景點 = mysqli_query($conn, "SELECT id, 名稱, 經度, 緯度, 費用 FROM 景點");
$起始位置 = mysqli_query($conn, "SELECT id, 名稱, 經度, 緯度, 費用 FROM 起始位置");
$交通 = mysqli_query($conn, "SELECT id, 名稱, 費用, 時速 FROM 交通");

function 計算距離($lat1, $lng1, $lat2, $lng2) {
    $earthRadius = 6371;
    $lat1 = deg2rad($lat1);
    $lng1 = deg2rad($lng1);
    $lat2 = deg2rad($lat2);
    $lng2 = deg2rad($lng2);

    $dlat = $lat2 - $lat1;
    $dlng = $lng2 - $lng1;
    $a = sin($dlat/2)**2 + cos($lat1) * cos($lat2) * sin($dlng/2)**2;
    $c = 2 * atan2(sqrt($a), sqrt(1-$a));

    return round($earthRadius * $c, 2);
}

// 編輯表單提交（AJAX 處理）
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_SERVER['HTTP_X_REQUESTED_WITH'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $spot_id = $_POST['景點_id'];
    $start_id = $_POST['起始位置_id'];
    $trans_id = $_POST['交通_id'];

    // 查資料
    $spot = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM 景點 WHERE id = $spot_id"));
    $start = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM 起始位置 WHERE id = $start_id"));
    $trans = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM 交通 WHERE id = $trans_id"));

    $distance = 計算距離($spot['緯度'], $spot['經度'], $start['緯度'], $start['經度']);
    $time = ceil(($distance / ($trans['時速'] ?: 1)) * 60);
    $fee = round($spot['費用'] + $start['費用'] + ($trans['費用'] * $distance));

    // 更新資料
    $sql = "UPDATE 行程 
            SET 名稱='$name', 景點_id='$spot_id', 起始位置_id='$start_id', 交通_id='$trans_id',
                距離='$distance', 時間='$time', 費用='$fee'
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
    echo "<script>alert('⚠️ 無效的請求！'); window.location.href='行程.php';</script>";
    exit;
}

$id = $_GET['id'];
$row = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM 行程 WHERE id = $id"));

if (!$row) {
    echo "<script>alert('⚠️ 找不到該行程！'); window.location.href='行程.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>修改行程</title>
    <link rel="stylesheet" type="text/css" href="表單.css">
</head>
<body>
    <?= getLoginStatus() ?>
    
    <h2>✏ 修改行程</h2>
    <form method="POST" id="editForm">
        <input type="hidden" name="id" value="<?= $row['id'] ?>">

        <label>名稱：</label>
        <input type="text" name="name" value="<?= htmlspecialchars($row['名稱']) ?>" required>

        <label>景點：</label>
        <select name="景點_id" required>
            <?php mysqli_data_seek($景點, 0); while ($r = mysqli_fetch_assoc($景點)) { ?>
                <option value="<?= $r['id'] ?>" <?= $r['id'] == $row['景點_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['名稱']) ?>
                </option>
            <?php } ?>
        </select>

        <label>起始位置：</label>
        <select name="起始位置_id" required>
            <?php mysqli_data_seek($起始位置, 0); while ($r = mysqli_fetch_assoc($起始位置)) { ?>
                <option value="<?= $r['id'] ?>" <?= $r['id'] == $row['起始位置_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['名稱']) ?>
                </option>
            <?php } ?>
        </select>

        <label>交通方式：</label>
        <select name="交通_id" required>
            <?php mysqli_data_seek($交通, 0); while ($r = mysqli_fetch_assoc($交通)) { ?>
                <option value="<?= $r['id'] ?>" <?= $r['id'] == $row['交通_id'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($r['名稱']) ?>
                </option>
            <?php } ?>
        </select>
        
        <div class="actions">
            <input type="submit" value="更新" class="left">
            <a href="行程.php" class="right">取消</a>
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
            window.location.href = "行程.php";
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