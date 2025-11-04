<?php
include_once("db.php");
session_start();

if (!isset($_SESSION['islogin']) || $_SESSION['islogin'] !== true) {
  header("Location: login.php");
  exit;
}

echo '<header id="navbar">';
echo '<div id="logo">🚍 高雄大眾運輸</div>';
echo '<div>';
if (isset($_SESSION["islogin"]) && $_SESSION["islogin"] === true) {
    echo '<a href="logout.php">登出</a>';
    echo '<a href="road.php">系統管理</a>';

} else {
    echo '<a href="#">登入</a>';
}
echo '</div>';
echo '</header>';


if($_SERVER["REQUEST_METHOD"]=="POST"){
$stmt=$db_link->prepare("UPDATE `road` SET `croadname`=?,`cnumber`=? WHERE `cId`=?");
$stmt->bind_param("ssi",$_POST["roadname"],$_POST["number"],$_GET["id"]);
$stmt->execute();
$stmt->close();
header("Location: road.php");

}
$stmt = $db_link->prepare("SELECT * FROM road WHERE cId = ?");
$stmt->bind_param("i", $_GET["id"]);
$stmt->execute();
$stmt->bind_result($id,$name,$number);
$stmt->fetch();
?>

<!DOCTYPE html>
<html lang="zh-Hant">
<head>
    <link rel="stylesheet" href="style.css">
  <meta charset="UTF-8">
  <title>編輯路線</title>
</head>
<body>
    <main>
  <h2>編輯路線</h2>
  <form method="POST">
    路線名稱：<input type="text" name="roadname" value="<?php echo $name; ?>" required><br><br>
    站點數量：<input type="number" name="number" value="<?php echo $number; ?>" required><br><br>
    <button type="submit" style="padding: 12px 20px;font_size:20px;" >更新</button>
    <a href="road.php" class="no" >取消</a>
  </form>
</main>
</body>
</html>







