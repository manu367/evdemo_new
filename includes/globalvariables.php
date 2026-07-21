<?php
//set_magic_quotes_runtime(0);
define("siteTitle", "Okaya EV");
define("BRANDNAME","OKAYA EV");
define("COMPANYNAME","OKAYA POWER GROUP");
define("SERIALNO","VIN / Chassis");
/////
$today=date("Y-m-d");
$todayt=date("Ymd");
$datetime=date("Y-m-d H:i:s");
$currtime=date("H:i:s");
$now=date("His");
$ip=$_SERVER['REMOTE_ADDR'];
if( isset($_SESSION['id_type']) && ($_SESSION['id_type']=="DL" || $_SESSION['id_type']=="DWH")){
    $menutab = "V";//// (V/H) this setting will change your application navigation like if you set this V then nav will display left vertical otherwise top horizontal.
    $screenwidth = "col-sm-9";//// if you set nav bar as V then it should be 9 otherwise it should 12
    }else{
    $menutab = "H";//// (V/H) this setting will change your application navigation like if you set this V then nav will display left vertical otherwise top horizontal.
    $screenwidth = "col-sm-12";//// if you set nav bar as V then it should be 9 otherwise it should 12
}
$textcls = "text-success";/// From here you can change your application text css dynamically
$panelcls = "success";/// From here you can change your application panel css dynamically
$btncolor = " btn-success";/// From here you can change your application all button css
$tableheadcolor = " btn-success";/// From here you can change your application all table header color which are showing in listing
$locationstr = "Location"; ///From here you can give name to operational users like location/ASC/Service location etc.
$imeitag = " Serial No. ";/// By using this bariable you can change imei with serial no. in whole application
///// page nav variable ///////////////////
if(isset($_REQUEST['pid']) && $_REQUEST['hid']){
    $pagenav = "&pid=".$_REQUEST['pid']."&hid=".$_REQUEST['hid'];
}
?>