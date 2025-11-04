<?php

$dba="127.0.0.1";
$dbb="root";
$dbc="";
$dbd="bus";

$db_link=mysqli_connect($dba,$dbb,$dbc,$dbd);

if(!$db_link)
{
    die("errow". mysqli_connect_error());
}else{
    mysqli_query($db_link,"SET NAMES 'utf8'");

}










?>
