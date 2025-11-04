<?php
$db_link=mysqli_connect("127.0.0.1","root","","bus");

if(!$db_link){
    die("errowww");
}else{
    mysqli_query($db_link,"SET NAMES 'utf8'");
   // echo "hahaha";
}



?>