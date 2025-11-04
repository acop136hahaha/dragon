<?php
include_once("db.php");
session_start();

if (!isset($_SESSION['islogin']) || $_SESSION['islogin'] !== true) {
  header("Location: login.php");
  exit;
}

// 更新資料（POST）
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $db_link->prepare("UPDATE car SET runtime = ? WHERE cId = ?");
    $stmt->bind_param("ii", $_POST["runtime"], $_GET["id"]);
    $stmt->execute();
    $stmt->close();
    header("Location: car.php");
    exit;
}

// 取得原本資料
$stmt = $db_link->prepare("SELECT name, runtime FROM car WHERE cId = ?");
$stmt->bind_param("i", $_GET["id"]);
$stmt->execute();
$stmt->bind_result($name, $runtime);
$stmt->fetch();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8" />
  <title>編輯車輛行駛時間</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
<header id="navbar">
  <div id="logo">🚍 高雄大眾運輸</div>
  <div>
    <a href="logout.php">登出</a>
    <a href="road.php">系統管理</a>
  </div>
</header>

<main>
  <h2>編輯「<?php echo $name; ?>」的行駛時間</h2>
  <form method="POST">
    行駛時間（分鐘）：<input type="number" step="1" name="runtime" value="<?php echo $runtime; ?>" required><br><br>
    <button type="submit" style="padding: 12px 20px;">更新</button>
    <a href="car.php" class="no">取消</a>
  </form>
</main>
</body>
</html>








