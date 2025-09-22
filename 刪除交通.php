
<?php
include 'auth.php'; // 引入權限檢查

// 檢查是否為管理員，不是的話拒絕存取
if (!isAdmin()) {
    echo "<script>alert('⚠️ 您沒有刪除權限！'); window.location.href='交通.php';</script>";
    exit;
}

$conn = mysqli_connect("localhost", "A", "", "japan_trip");
mysqli_query($conn, "SET NAMES utf8");

// 刪除交通
$id = $_GET['id'];
$sql = "DELETE FROM 交通 WHERE id = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "i", $id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: 交通.php");
} else {
    echo "刪除失敗：" . mysqli_error($conn);
}
?>
