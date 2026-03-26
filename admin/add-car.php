<?php
session_start();
error_reporting(0);
if(strlen($_SESSION['alogin'])==0){
    header('location:index.php');
    exit;
}
// Redirect alias to existing create-car page
header('Location: create-car.php');
exit;
