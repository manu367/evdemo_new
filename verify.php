<?php

session_start();
//if($_SESSION[userid])
//{
//header("Location:index.php?msg=Session with UserID $_SESSION[userid] is Already loged in, To login pls logout previous session first");
//}
//else 
//{

$today = date("Y-m-j");

//$userid = $_POST['userid'];
//$password1 = $_POST['pwd'];

require_once("includes/logindbconnect.php");
include "includes/application_params_server.php";
global $link1;

$userid = mysqli_real_escape_string($link1,$_POST['userid']);
$password1 = mysqli_real_escape_string($link1,$_POST['pwd']);


// Admin User Login add zone id 30jan\\
$query_aut="Select * from user_master where usercode='$userid' and status='A' and type='admin'";

$result_aut=mysqli_query($link1,$query_aut);
if(!$result_aut){
    header('Location: index.php?msg=10');
    exit();
}

$arr_res_aut=mysqli_fetch_assoc($result_aut);

$numrow=mysqli_num_rows($result_aut);

//// if password matched
if($arr_res_aut['password']==$password1 && $password1 !='' && $numrow > 0){
$_SESSION['userid']= $arr_res_aut['usercode'];
$twostepverify = $arr_res_aut['additional_otp_login'];
		/// check if there is 2 step verification with OTP

		if($twostepverify == "Y"){
			header("Location:verifyotp.php?token=".bin2hex(random_bytes(32))."&id=".base64_encode($arr_res_aut['usercode'])."&rs=1");
			exit;
		}else{

$_SESSION['client_name']="Okaya";
$_SESSION['uid']=$arr_res_aut['userid'];
$_SESSION['userid']=$arr_res_aut['usercode'];
$_SESSION['uname']=$arr_res_aut['username'];
$_SESSION['utype']=$arr_res_aut['type'];
$_SESSION['city']=$arr_res_aut['cityid'];
$_SESSION['state']=$arr_res_aut['stateid'];
$_SESSION['def_loc']=$arr_res_aut['locationid'];
$_SESSION['designationid']=$arr_res_aut['designationid'];
$_SESSION['out_war']=$arr_res_aut['out_war'];
$_SESSION['zoneid']=$arr_res_aut['zoneid'];
$_SESSION['change_pwd']=$arr_res_aut['change_flag'];
$_SESSION['stype']=1;

//  location in SESSION   \\
$qry_usr="select locationid from access_location where status='Y' and uid='$_SESSION[userid]' group by uid,locationid";
$result_usr=mysqli_query($link1,$qry_usr);
if(!$result_usr){
    header('Location: index.php?msg=10');
    exit();
}

while($arr_usr=mysqli_fetch_array($result_usr)){
	if($arr_usr['locationid']!=''){
        if($_SESSION['location']==""){
            $_SESSION['location'].="'".$arr_usr['locationid']."'";
        }else{
            $_SESSION['location'].=",'".$arr_usr['locationid']."'";
        }
    }
}
header("Location:admin/welcome.php");
exit;
        }
}
//  PRODUCT in SESSION   \\
$qry_usr="select productid from access_product where status='Y' and uid='$_SESSION[userid]' group by uid,productid";
$result_usr=mysqli_query($link1,$qry_usr) or die("Error 2".mysqli_error($link1));

while($arr_usr=mysqli_fetch_array($result_usr)){
    if($_SESSION['product']==""){ $_SESSION['product'].="'".$arr_usr['productid']."'";
    }
    else{
        $_SESSION['product'].=",'".$arr_usr['productid']."'";
    }
}
  $query_aut="Select * from user_master where usercode='$userid' and status='A' and type='user' ";
  $result_aut=mysqli_query($link1,$query_aut) or die("Error 3".mysqli_error($link1));
  $arr_res_aut=mysqli_fetch_assoc($result_aut);
  if($arr_res_aut['password']==$password1){
      $_SESSION['userid']= $arr_res_aut['usercode'];
      $twostepverify = $arr_res_aut['additional_otp_login'];
      if($twostepverify == "Y"){
          header("Location:verifyotp.php?token=".bin2hex(random_bytes(32))."&id=".base64_encode($arr_res_aut['usercode'])."&rs=2");
          exit;
      }else {
          session_start();
          $_SESSION['client_name']="Okaya";
          $_SESSION['uid']=$arr_res_aut['userid'];
          $_SESSION['userid']=$arr_res_aut['usercode'];
          $_SESSION['uname']=$arr_res_aut['username'];
          $_SESSION['utype']=$arr_res_aut['type'];
          $_SESSION['city']=$arr_res_aut['cityid'];
          $_SESSION['state']=$arr_res_aut['stateid'];
          $_SESSION['def_loc']=$arr_res_aut['locationid'];
          $_SESSION['designationid']=$arr_res_aut['designationid'];
          $_SESSION['asc_code']=$arr_res_aut['create_by'];
          $_SESSION['mapped_location']=$arr_res_aut['create_by'];
          $_SESSION['zoneid']=$arr_res_aut['zoneid'];
          $_SESSION['out_war']=$arr_res_aut['out_war'];
          $_SESSION['change_pwd']=$arr_res_aut['change_flag'];
          $_SESSION['id_type']= "DWHU";
          $_SESSION['locusertype']="LOCATION";
          $_SESSION['stype']=2;
          //  locaton in SESSION   \\
          $qry_usr="select locationid from access_location where status='Y' and uid='$_SESSION[userid]' group by uid,locationid";
          $result_usr=mysqli_query($link1,$qry_usr) or die("Error 4".mysqli_error($link1));
          while($arr_usr=mysqli_fetch_array($result_usr)){
              if($arr_usr['locationid']!=''){
                  if($_SESSION['location']==""){
                      $_SESSION['location'].="'".$arr_usr['locationid']."'";
                  }else{
                      $_SESSION['location'].=",'".$arr_usr['locationid']."'";
                  }
              }

          }

//  PRODUCT in SESSION   \\

          $qry_usr="select productid from access_product where status='Y' and uid='$_SESSION[userid]' group by uid,productid";
          $result_usr=mysqli_query($link1,$qry_usr) or die("Error 2".mysqli_error($link1));
          while($arr_usr=mysqli_fetch_array($result_usr)){
              if($_SESSION['product']==""){
                  $_SESSION['product'].="'".$arr_usr['productid']."'";
              }else{
                  $_SESSION['product'].=",'".$arr_usr['productid']."'";
              }
          }

          $qry_usr="select cityid from access_city where status='Y' and uid='$_SESSION[userid]' group by uid,cityid";
          $result_usr=mysqli_query($link1,$qry_usr) or die("Error 4".mysqli_error($link1));
          while($arr_usr=mysqli_fetch_array($result_usr)){
              if($arr_usr['cityid']!=''){
                  if($_SESSION['cityid']==""){
                      $_SESSION['cityid'].="'".$arr_usr['cityid']."'";
                  }else{
                      $_SESSION['cityid'].=",'".$arr_usr['cityid']."'";
                  }
              }
          }

          if($arr_res_aut['ev_type'] == 'Y') {
              header("Location:ev_1_task/home_dashboard.php");
              exit;
          }
          if($_SESSION['change_pwd']==""){
              header("Location:../change_password.php");
              exit;
          }else{
              header("Location:start.php");
              exit;
          }
      }
  }

  // User Login \\
// Location Admin User login \\
 $query_aut="Select * from location_master where userid='$userid' and status='A'";
  $result_aut=mysqli_query($link1,$query_aut) or die("Error 5".mysqli_error($link1));
  $arr_res_aut=mysqli_fetch_assoc($result_aut);
  $numrow=mysqli_num_rows($result_aut);
  //// if password matched

if($arr_res_aut['password']==$password1 && $password1 !='' && $numrow > 0){
    if($arr_res_aut['location_type'] != 'ASP' && $arr_res_aut['location_type'] != 'WH' && $arr_res_aut['location_type'] != 'DL' && $arr_res_aut['location_type'] != 'DWH'){ ///// check whether location is not asp and wh ///////////////////////////////////
        session_start();
        $_SESSION['client_name']="Okaya";
        $_SESSION['parentcode']=$arr_res_aut['userid'];
        $_SESSION['asc_code']=$arr_res_aut['userid'];
        $_SESSION['uid']=$arr_res_aut['userid'];
        $_SESSION['userid']=$arr_res_aut['userid'];
        $_SESSION['uname']=$arr_res_aut['locationname'];
        $_SESSION['utype']=$arr_res_aut['type'];
        $_SESSION['id_type']=$arr_res_aut['location_type'];
        $_SESSION['city']=$arr_res_aut['cityid'];
        $_SESSION['stateid']=$arr_res_aut['stateid'];//edit by shalini on 19-05-23
        $_SESSION['state']=$arr_res_aut['stateid'];
        $_SESSION['def_loc']=$arr_res_aut['locationid'];
        $_SESSION['designationid']=$arr_res_aut['designationid'];
        $_SESSION['change_pwd']=$arr_res_aut['change_flag'];
        $_SESSION['stype']=3;


        //  location in SESSION   \\
        $qry_usr="select locationid from access_location where status='Y' and uid='$_SESSION[userid]' group by uid,locationid";
        $result_usr=mysqli_query($link1,$qry_usr) or die("Error 4".mysqli_error($link1));
        while($arr_usr=mysqli_fetch_array($result_usr)){
            if($arr_usr['locationid']!=''){
                if($_SESSION['location']==""){
                    $_SESSION['location'].="'".$arr_usr['locationid']."'";
                }else{
                    $_SESSION['location'].=",'".$arr_usr['locationid']."'";
                }
            }
        }


        //  PRODUCT in SESSION   \\
        $qry_usr="select productid from access_product where status='Y' and uid='$_SESSION[userid]' group by uid,productid";
        $result_usr=mysqli_query($link1,$qry_usr) or die("Error 2".mysqli_error($link1));
        while($arr_usr=mysqli_fetch_array($result_usr)){
            if($_SESSION['product']==""){
                $_SESSION['product'].="'".$arr_usr['productid']."'";
            }else{
                $_SESSION['product'].=",'".$arr_usr['productid']."'";
            }
        }
        if($arr_res_aut['first_login']=='Y') {
            header("Location:../location/welcome.php");
            exit;
        }
        else {
            header("Location:../changepwdloc.php");
            exit;
        }
    }
    else if($arr_res_aut['location_type'] == 'ASP' || $arr_res_aut['location_type'] == 'WH' || $arr_res_aut['location_type'] == 'DL' || $arr_res_aut['location_type'] == 'DWH'){
	$_SESSION['userid']= $arr_res_aut['locationcode'];
    $twostepverify = $arr_res_aut['additional_otp_login'];
    if($twostepverify == "Y"){
        header("Location:verifyotp.php?token=".bin2hex(random_bytes(32))."&id=".base64_encode($arr_res_aut['locationcode'])."&rs=3");
        exit;
    } else {
        session_start();
        $_SESSION['client_name']="Okaya";
        $_SESSION['parentcode']=$arr_res_aut['userid'];
        $_SESSION['uid']=$arr_res_aut['userid'];
        $_SESSION['asc_code']=$arr_res_aut['userid'];
        $_SESSION['userid']=$arr_res_aut['userid'];
        $_SESSION['uname']=$arr_res_aut['locationname'];
        $_SESSION['utype']=$arr_res_aut['type'];
        $_SESSION['id_type']=$arr_res_aut['location_type'];
        $_SESSION['city']=$arr_res_aut['cityid'];
        $_SESSION['state']=$arr_res_aut['stateid'];
        $_SESSION['stateid']=$arr_res_aut['stateid'];//edit by shalini on 19-05-23
        $_SESSION['def_loc']=$arr_res_aut['locationid'];
        $_SESSION['gstno']=$arr_res_aut['gst_no'];
        $_SESSION['designationid']=$arr_res_aut['designationid'];
        $_SESSION['id_type']= $arr_res_aut['location_type'];
        $_SESSION['gstno']=$arr_res_aut['gst_no'];
        $_SESSION['locusertype']= "LOCATION";
        $_SESSION['mapped_location']=$arr_res_aut['userid'];
        $_SESSION['stype']=3;
        $sql_ins="insert into login_data set userid='".$userid."',ip='".$_SERVER['REMOTE_ADDR']."'";
        mysqli_query($link1,$sql_ins);

        $qry_usr="select locationid from access_location where status='Y' and uid='$_SESSION[userid]' group by uid,locationid";
        $result_usr=mysqli_query($link1,$qry_usr) or die("Error 4".mysqli_error($link1));
        while($arr_usr=mysqli_fetch_array($result_usr)){
            if($arr_usr['locationid']!=''){
                if($_SESSION['location']==""){
                    $_SESSION['location'].="'".$arr_usr['locationid']."'";
                }else{
                    $_SESSION['location'].=",'".$arr_usr['locationid']."'";
                }
            }
        }
//  City in SESSION   \\
 $qry_usr="select cityid from access_city where status='Y' and uid='$_SESSION[userid]' group by uid,cityid";

$result_usr=mysqli_query($link1,$qry_usr) or die("Error 4".mysqli_error($link1));
while($arr_usr=mysqli_fetch_array($result_usr)){
	if($arr_usr['cityid']!=''){
if($_SESSION['cityid']==""){
$_SESSION['cityid'].="'".$arr_usr['cityid']."'";
}else{
$_SESSION['cityid'].=",'".$arr_usr['cityid']."'";
}
}
}

//  PRODUCT in SESSION   \\
$qry_usr="select productid from access_product where status='Y' and uid='$_SESSION[userid]' group by uid,productid";
$result_usr=mysqli_query($link1,$qry_usr) or die("Error 2".mysqli_error($link1));
while($arr_usr=mysqli_fetch_array($result_usr)){if($_SESSION['product']==""){ $_SESSION['product'].="'".$arr_usr['productid']."'"; 
}else{ 
$_SESSION['product'].=",'".$arr_usr['productid']."'"; 
}
}
if($arr_res_aut['location_type'] == 'ASP'){

if($arr_res_aut['first_login']=='Y') {
header("Location:../asp/home2.php");
exit;
}
else {
header("Location:../changepwdnew.php");
exit;
  }
}
else if($arr_res_aut['location_type'] == 'DWH'){
header("Location:ev_1_task/home_dashboard.php");
exit;
}
else if($arr_res_aut['location_type'] == 'DL'){
if($arr_res_aut['locationcode'] == 'ML539')
{
header("Location:ev_1_task/home_page.php");
exit;
}else {
header("Location:ev_1_task/home_dashboarddl.php");
exit;
}
}
else {
header("Location:../wh/home2.php");
exit;
}
			}
}
else {}
}
// Location Admin User login \\

// Location sub user login \\
 $query_aut="Select * from location_user_master where usercode='$userid' and status='A'";
$result_aut=mysqli_query($link1,$query_aut) or die("Error 6".mysqli_error($link1));
$arr_res_aut=mysqli_fetch_assoc($result_aut);
if($arr_res_aut['password']==$password1){
session_start();
$_SESSION['client_name']="Okaya";
$_SESSION['uname']=$arr_res_aut['username'];
$_SESSION['tabuserid']=$arr_res_aut['usercode'];
$_SESSION['uid']=$arr_res_aut['usercode'];
$_SESSION['userid']=$arr_res_aut['parentcode'];
$_SESSION['parentcode']=$arr_res_aut['parentcode'];
$_SESSION['city']=$arr_res_aut['cityid'];
$_SESSION['state']=$arr_res_aut['stateid'];
$_SESSION['stateid']=$arr_res_aut['stateid'];//edit by shalini on 19-05-23	
$_SESSION['def_loc']=$arr_res_aut['locationid'];
$_SESSION['designationid']=$arr_res_aut['designationid'];
$_SESSION['id_type']= $arr_res_aut['type'];
$_SESSION['locusertype']= "LOCATION";
$_SESSION['stype']=4;
//  location in SESSION   \\
$qry_usr="select locationid from access_location where status='Y' and uid='$_SESSION[uid]' group by uid,locationid";
$result_usr=mysqli_query($link1,$qry_usr) or die("Error 4".mysqli_error($link1));
while($arr_usr=mysqli_fetch_array($result_usr)){
	if($arr_usr['locationid']!=''){
if($_SESSION['location']==""){
$_SESSION['location'].="'".$arr_usr['locationid']."'";
}else{
$_SESSION['location'].=",'".$arr_usr['locationid']."'";
}
}
}

//  PRODUCT in SESSION   \\
$qry_usr="select productid from access_product where status='Y' and uid='$_SESSION[uid]' group by uid,productid";
$result_usr=mysqli_query($link1,$qry_usr) or die("Error 2".mysqli_error($link1));
while($arr_usr=mysqli_fetch_array($result_usr)){if($_SESSION['product']==""){ $_SESSION['product'].="'".$arr_usr['productid']."'"; 
}else{ 
$_SESSION['product'].=",'".$arr_usr['productid']."'"; 
}
}
header("Location:../wh/home2.php");
exit;
}
else
{
header("Location:error.php");
exit;
}
// Location sub user login \\
//}
?>
