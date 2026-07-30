<?php 
//$db_user='cs_okaya_usr';
//$db_pass='3x^4nQr06';

$db_user='root';
$db_pass='';


$db_host='localhost';
$db = "evdemo1_demo";

$link1 = mysqli_connect($db_host, $db_user, $db_pass,$db) or die("Unable to connect to MySQL");
// Time Zone \\
$time_zone=time() + 0;	
date_default_timezone_set ("Asia/Calcutta");
?>
