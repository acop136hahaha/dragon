
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>大眾運輸查詢系統</title>
 <link rel="stylesheet" href="style.css">

 <script>
  function tostation(){
    window.location.href="station.php";
  }
   function toroad(){
    window.location.href="road.php";
  }
 </script>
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
    echo '<a href="login.php">登入</a>';
}
echo '</div>';
echo '</header>';
?>
<div class="pagebox">
  <div class="page"><button onclick="toroad()">路線管理</button></div>
  <div class="page"><button style="background-color:blue;">車輛管理</button></div>
  <div class="page"><button onclick="tostation()">站點管理</button></div>
  <div class="page"><button>表單管理</button></div>

</div>
  <div style="padding: 10px 5px; margin:15px auto;font-size:20px;text-align:center;    border: 1px solid black;width:475px; background-color:white"><h3>車輛管理<a href="road_add.php" class="add">新增</a></div>
  <?php
  echo  "<table class=\"road\">";
  echo"<tr>";
  echo  "<th>路線</th>";
  echo  "<th>車牌</th>";
  echo  "<th>已行駛時間</th>";
  echo  "<th>操作</th>";
  echo"</tr>";

  $result = $db_link->query("
  SELECT car.*, road.croadname
  FROM car
  JOIN road ON car.roadid = road.cId
");

while($row = $result->fetch_assoc()) {
  echo "<tr>";
  echo "<td>{$row['croadname']}</td>"; // 直接用原始欄位名稱取值
  echo "<td>{$row['name']}</td>";
  echo "<td>{$row['runtime']}</td>";
  echo "<td>
          <a class=\"edit\" href='car_edit.php?id={$row['cId']}'>編輯</a>&nbsp;
          <a class=\"delete\" href='car_delete.php?id={$row['cId']}'>刪除</a>
        </td>";
  echo "</tr>";
}
echo "</table>";
?>














</body>
</html>