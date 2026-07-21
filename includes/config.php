<?php
session_start();
include "dbconnect.php";
include "ApplicationCrashHandler.php";
include "common_function.php";
require_once("globalvariables.php");
include "status_master.php";

$today=date("Y-m-d");
$today_time=date("h:i a");
$today_t=date("Ymd");
if($_SESSION['userid']==""){
    header("location:../sessionExpire.php");
}
ob_start(); 
/*//echo "<script language='javascript' src='javascript\block.js'></script>";*/
function dt_format($dt_sel)
{
	return substr($dt_sel,8,2)."-".substr($dt_sel,5,2)."-".substr($dt_sel,0,4);
}
// location map to users \\
if($_SESSION['location']){
$user_location="'".$_SESSION['def_loc']."',".$_SESSION['location'];
}
else {
$user_location="'".$_SESSION['def_loc']."'";
	}

$crashHandler = new ApplicationCrashHandler($link1);
?>