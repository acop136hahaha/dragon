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


if($_SERVER["REQUEST_METHOD"]=="POST"){
    if(isset($_POST["stationName_hidden"]) && $_POST["stationName_hidden"]=="stationName_hidden"){
        $stmt=$db_link->prepare("INSERT INTO `car`(`stationName`) VALUES (?)");
        $stmt->bind_param("s",$_POST["stationName"]);
        $stmt->execute();
        $stmt->close();
        header("Location:station.php");
        exit();
    }else
    if(isset($_POST["back"]) && $_POST["back"]=="back"){
        header("Location:station.php");
        exit();
    }
}

?>


<main style="width:300px">
    <h3><p  style="padding: 10px 5px; margin:15px auto;font-size:20px;text-align:center; ">新增站點</p></h3>
</main>

<main>
 
   
 <form method="post" >
    站點名稱:<input type="text" id="stationName" name="stationName"> 
    <button type="submit" >送出</button>
    <input type="hidden" value="stationName_hidden" name="stationName_hidden" >
</form>
    <form method="post" >
    <button type="submit" >返回上一頁</button>
    <input type="hidden" value="back" name="back" >
</form>
    
</main>



