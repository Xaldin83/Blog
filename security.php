<?php
require "connect.php"; 
session_start();
if($_SESSION){
$id = $_SESSION['id'];
}else{header("location: index.php");}
?>
