<?php
session_start();
error_reporting(0);
if(strlen($_SESSION['alogin'])==0){
    header('location:index.php');
    exit;
}
// Redirect this alias to the existing create-hotel page to avoid duplication
header('Location: create-hotel.php');
exit;
