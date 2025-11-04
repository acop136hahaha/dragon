<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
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


$stmt=$db_link->prepare("INSERT INTO `road`( `croadname`, `cnumber`) VALUES ('?','?')");
$stmt->bind_param("si",)








?>
</body>
</html>