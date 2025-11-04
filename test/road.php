<?php
include_once("db.php");
session_start();
if(!$_SESSION["islogin"]){
    header("Location:login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css"></link>

</head>
<body>
    
    <nav>
        <span>
        <img src="logo.png" style="width:85px;position:absolute;left:220px; top:5px;">
        <h1 id="navbar">大眾運輸查詢系統</h1>
        </span>
        <span>
        <a href="logout.php">登出</a>&nbsp&nbsp&nbsp
        <a href="road.php">系統管理</a>
        </span>
    </nav>
    <?php
include_once("db.php");
$result=$db_link->query("SELECT * FROM `road`");
while($row=$result->fetch_assoc()){
    echo $row["croadname"]."<br/>";
    echo $row["cnumber"]."<br/>";
    echo "======";
}


?>
</body>
</html>