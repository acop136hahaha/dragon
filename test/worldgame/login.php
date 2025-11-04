
<!DOCTYPE html>
<html lang="zh-Hant">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>大眾運輸查詢系統</title>
 <link rel="stylesheet" href="style.css">
 <script>
  function makecaptcha(){
    let num=Math.floor(9000*Math.random()+1000);
    document.getElementById("captcha").innerText=num;
    document.getElementById("input_hidden").value=num;


  }
  window.onload = makecaptcha;

 </script>
</head>
<body>
  <?php
include_once("db.php");
session_start();
if(isset($_POST["submit"]) && $_POST["submit"]=="submit"){
  if(isset($_POST["ass"])&&isset($_POST["password"])&&isset($_POST["input_hidden"])&&isset($_POST["captcha_input"])){
    if($_POST["ass"]=="admin"&&$_POST["password"]=="1234" &&$_POST["input_hidden"]==$_POST["captcha_input"]){
      $_SESSION["islogin"]=true;
      header("Location:road.php");
      exit();
    }
  }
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
?>

  <main>
    <h1>登入系統</h1>
    <form action="login.php" method="post">
    <input id="ass" name="ass"type="text" placeholder="請輸入帳號" required>
    <input id="password" name="password" type="password" placeholder="請輸入密碼" required>
    <input name="captcha_input" type="text" placeholder="請輸入驗證碼" required>
    <button type="button" style="box-shadow:0 2px 4px rgba(0,0,0,0.2) ;font-size:16px" onclick="makecaptcha()">重新產生</button>
    <span id="captcha" style="padding:10px 18px; background-color:yellow;border-radius:5px; font-size:23px;margin:5px 10px; box-shadow:0 2px 4px rgba(0,0,0,0.2)"></span><br/>
    <input type="hidden" name="input_hidden" id="input_hidden">
    <br/>
    <input class="submit" type="submit" value="登入" ></input>
    <input type="hidden" value="submit" name="submit">

    </form>

   
  </main>
</body>
</html>

