<?php
include_once("db.php");
session_start();
if($_SERVER["REQUEST_METHOD"]=="POST"){
    if($_POST["username"]=="admin"&&$_POST["password"]=="1234"){
        if(isset($_POST["captcha"])&&$_POST["captcha"]==$_POST["captcha_hidden"]){
            $_SESSION["islogin"]=true;
            header("Location:road.php");
            exit;
        }
    }
}

?>




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css"></link>
    <script>
        let num;
        function make(){
            num=Math.floor(Math.random()*9000+1000) ;
            document.getElementById("captcha").innerText=num;
            document.getElementById("captcha_hidden").value=num;

        }
        window.onload=make;
    </script>
</head>
<body>
    <nav>
        <h1 id="navbar">大眾運輸查詢系統</h1>
        <a href="login.php">登入</a>
    </nav>
    <form action="login.php" method="post">
    <div>
        <h3>登入系統</h3>
            <input type="text" placeholder="請輸入帳號" name="username">
            <input type="password" placeholder="請輸入密碼" name="password">
            <input type="text" placeholder="請輸入驗證碼" name="captcha">
            <input type="hidden"  name="captcha_hidden" id="captcha_hidden">
            <br/>
            <button type="button" onclick="make()">重新產生</button>
            <span id="captcha" class="captcha">6241</span>
            <br/>
            <input type="submit" value="登入" >
    </div>
    </form>







</body>
</html>
