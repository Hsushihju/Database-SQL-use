
<?php
session_start();
$conn = mysqli_connect("localhost", "A", "", "japan_trip");
mysqli_query($conn, "SET NAMES utf8");

// 權限檢查
$is_logged_in = isset($_SESSION['username']);
$is_admin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';

// 查詢資料做下拉選單
$景點 = mysqli_query($conn, "SELECT id, 名稱 FROM 景點");
$起始位置 = mysqli_query($conn, "SELECT id, 名稱 FROM 起始位置");
$交通 = mysqli_query($conn, "SELECT id, 名稱 FROM 交通");

function 計算距離($lat1, $lng1, $lat2, $lng2) {
    $earthRadius = 6371; // 地球半徑，單位：公里
    $lat1 = deg2rad($lat1);
    $lng1 = deg2rad($lng1);
    $lat2 = deg2rad($lat2);
    $lng2 = deg2rad($lng2);

    $dlat = $lat2 - $lat1;
    $dlng = $lng2 - $lng1;

    $a = sin($dlat/2)**2 + cos($lat1) * cos($lat2) * sin($dlng/2)**2;
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    return round($earthRadius * $c, 2); // 四捨五入到小數第2位
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (!$is_logged_in) {
        echo "⚠️ 請先登入才能新增行程。";
        exit;
    }

    $name = $_POST['name'] ?? '';
    $景點_id = $_POST['景點_id'] ?? '';
    $起始位置_id = $_POST['起始位置_id'] ?? '';
    $交通_id = $_POST['交通_id'] ?? '';

    if ($name && $景點_id && $起始位置_id && $交通_id) {
        // 抓三個關聯資料
        $res1 = mysqli_query($conn, "SELECT 經度, 緯度, 費用 FROM 景點 WHERE id = $景點_id");
        $res2 = mysqli_query($conn, "SELECT 經度, 緯度, 費用 FROM 起始位置 WHERE id = $起始位置_id");
        $res3 = mysqli_query($conn, "SELECT 費用, 時速 FROM 交通 WHERE id = $交通_id");

        $spot = mysqli_fetch_assoc($res1);
        $start = mysqli_fetch_assoc($res2);
        $trans = mysqli_fetch_assoc($res3);

        // 計算距離（公里）
        $distance = 計算距離($spot['緯度'], $spot['經度'], $start['緯度'], $start['經度']);

        // 計算時間（分鐘）
        $speed = $trans['時速'] ?: 1; // 避免除以0
        $time = ceil(($distance / $speed) * 60);

        // 計算費用
        $fee = $spot['費用'] + $start['費用'] + ($trans['費用'] * $distance);
        $fee = round($fee);

        // 查目前最大 id 並 +1
        $result = mysqli_query($conn, "SELECT MAX(id) AS max_id FROM 行程");
        $row = mysqli_fetch_assoc($result);
        $new_id = $row['max_id'] + 1;

        // 插入資料
        $sql = "INSERT INTO 行程 (id, 名稱, 景點_id, 起始位置_id, 交通_id, 距離, 時間, 費用)
                VALUES ('$new_id', '$name', '$景點_id', '$起始位置_id', '$交通_id', '$distance', '$time', '$fee')";

        if (mysqli_query($conn, $sql)) {
            echo "✅ 新增成功，ID 為：$new_id";
            exit;
        } else {
            echo "❌ 新增失敗：" . mysqli_error($conn);
            exit;
        }
    } else {
        echo "⚠️ 請選擇所有欄位。";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <meta charset="UTF-8">
    <title>新增行程</title>
    <link rel="stylesheet" href="表單.CSS">
</head>
<body>
<h2>新增行程</h2>

<?php if (!$is_logged_in): ?>
    <p style="color:red;">⚠️ 您尚未登入，僅能瀏覽此頁面。</p>
<?php endif; ?>

<form action="新增行程.php" method="post" id="addForm">
    行程名稱：<input type="text" name="name" placeholder="行程名稱"><br><br>

    景點：
    <select name="景點_id">
        <option value="">請選擇</option>
        <?php mysqli_data_seek($景點, 0); while ($row = mysqli_fetch_assoc($景點)) { ?>
            <option value="<?= $row['id'] ?>"><?= $row['名稱'] ?></option>
        <?php } ?>
    </select><br><br>

    起始位置：
    <select name="起始位置_id">
        <option value="">請選擇</option>
        <?php mysqli_data_seek($起始位置, 0); while ($row = mysqli_fetch_assoc($起始位置)) { ?>
            <option value="<?= $row['id'] ?>"><?= $row['名稱'] ?></option>
        <?php } ?>
    </select><br><br>

    交通方式：
    <select name="交通_id">
        <option value="">請選擇</option>
        <?php mysqli_data_seek($交通, 0); while ($row = mysqli_fetch_assoc($交通)) { ?>
            <option value="<?= $row['id'] ?>"><?= $row['名稱'] ?></option>
        <?php } ?>
    </select>
    <div class="actions">
        <button type="submit" class="left">新增</button>
        <a href="行程.php" class="right">取消</a>
    </div>
</form>

<?php if ($is_logged_in): ?>
    <hr>
    <h3>
    使用者：<?= htmlspecialchars($_SESSION['username']) ?>
    （<?= isset($_SESSION['role']) ? htmlspecialchars($_SESSION['role']) : '未定義' ?>）
</h3>
    <?php if (!$is_admin): ?>
        <script>
            function noPermission() {
                alert("⚠️ 您沒有刪除或修改的權限！");
            }
        </script>
    <?php endif; ?>
<?php endif; ?>

<script>
document.getElementById("addForm").addEventListener("submit", function(e) {
    e.preventDefault(); // 防止預設提交

    const formData = new FormData(this);

    fetch("新增行程.php", {
        method: "POST",
        body: formData
    })
    .then(res => res.text())
    .then(text => {
        if (text.includes("新增成功")) {
            alert(text); // 顯示成功訊息
            window.location.href = "行程.php"; // 返回原頁
        } else {
            alert("⚠️ " + text); // 顯示錯誤訊息
        }
    });
});
</script>

</body>
</html>
