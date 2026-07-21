<?php 
//$db_user='cs_okaya_usr';
//$db_pass='3x^4nQr06';

// $db_user='ev_admin';
// $db_pass='YG^Hc7djq6r_tyr8';


// $db_host='localhost';
// $db = "evdemo1_demo";

$db_user='root';
$db_pass='';
$db_host='localhost';
$db = "evdemo1_demo";
$link1 = mysqli_connect($db_host, $db_user, $db_pass,$db);

if (!$link1) {
    echo "Error in connecting DB: " . mysqli_connect_error();
	exit();
}

// Time Zone \\
$time_zone=time() + 0;	
date_default_timezone_set ("Asia/Calcutta");
// Session Check \\
//print_r($_SESSION);

if($_SESSION['userid']==""){
    header("Location:logout.php");
    exit;
}
?>
