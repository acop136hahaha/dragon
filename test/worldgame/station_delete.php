<?php
include_once("db.php");
session_start();
if (!isset($_SESSION['islogin']) || $_SESSION['islogin'] !== true) {
  header("Location: login.php");
  exit;
}



$stmt=$db_link->prepare("DELETE FROM `station` WHERE `cId`=?");
$id = $_GET['id'] ;
$stmt->bind_param("i",$id);
$stmt->execute();
$stmt->close();

header("Location: station.php");
exit;






?>