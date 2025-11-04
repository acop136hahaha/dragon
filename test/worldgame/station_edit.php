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
$stmt=$db_link->prepare("UPDATE `station` SET `stationName`=? WHERE `cId`=?");
$stmt->bind_param("si",$_POST["stationname"],$_GET["id"]);
$stmt->execute();
$stmt->close();
header("Location: station.php");

}
$stmt = $db_link->prepare("SELECT * FROM station WHERE cId = ?");
$stmt->bind_param("i", $_GET["id"]);
$stmt->execute();
$stmt->bind_result($id,$name);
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
  <h2>修改<?php echo $name;?></h2>
  <form method="POST">
    站點名稱：<input type="text" name="stationname" value="<?php echo $name; ?>" required><br><br>
    <button type="submit" style="padding: 12px 20px;font_size:20px;" >更新</button>
    <a href="road.php" class="no" >取消</a>
  </form>
</main>
</body>
</html>







