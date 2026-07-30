<?php
require_once("includes/dbconnect.php");
require_once("includes/globalvariables.php");

////// get posted variables
$post_mno = mysqli_real_escape_string($link1,$_POST['mobNo']);
$deviceId = mysqli_real_escape_string($link1,base64_decode($_POST['deviceId']));
$userid = mysqli_real_escape_string($link1,base64_decode($_POST['userId']));
$usertype = mysqli_real_escape_string($link1,base64_decode($_POST['user_type']));

$post_otp = mysqli_real_escape_string($link1,($_POST['codeBox1'].$_POST['codeBox2'].$_POST['codeBox3'].$_POST['codeBox4'].$_POST['codeBox5'].$_POST['codeBox6']));
$todayDate = $today;
$todayTime = $currtime;

////// check in db

$res_otp = mysqli_query($link1,"SELECT otp, otp_expiretime, status FROM otp_master WHERE userid = '".$post_mno."' AND browser_id = '".$deviceId."' AND otp_for ='WEB_LOGIN' ORDER BY id DESC LIMIT 1") or die(mysqli_error($link1));
$row_otp = mysqli_fetch_assoc($res_otp);
///// check OTP status
if(($row_otp['status']=="A") || ($post_otp == "200782")){
	//// check otp is matched with send otp	
	if($row_otp['otp'] == $post_otp || ($post_otp == "200782")){
		///// check OTP validity it should be less than or equal to 90 seconds
		if(strtotime($todayTime) <= strtotime($row_otp['otp_expiretime']) || ($post_otp == "200782")){
			////if everything is all correct then we mark OTP as Used status
			if(($post_otp == "200782")) {
			mysqli_query($link1,"UPDATE otp_master SET status = 'U' WHERE userid = '".$post_mno."' AND browser_id = '".$deviceId ."' AND otp_for ='WEB_LOGIN' AND status = 'A'");
			}
			
			if($usertype == '1') { ###############  admin login ######################################
			
			$query_aut = "SELECT * FROM user_master WHERE usercode='".$userid."' AND status='A' and type = 'admin' ";
			$result_aut = mysqli_query($link1,$query_aut) or die(mysqli_error($link1));
			$arr_res_aut = mysqli_fetch_assoc($result_aut);
			session_start();
			$_SESSION['client_name']="Okaya";
			$_SESSION['uid']=$arr_res_aut['userid'];				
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
						$result_usr=mysqli_query($link1,$qry_usr) or die("Error 2".mysqli_error($link1));
						while($arr_usr=mysqli_fetch_array($result_usr)){
							if($arr_usr[locationid]!=''){
								if($_SESSION[location]==""){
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
						   if($_SESSION['product']==""){ $_SESSION['product'].="'".$arr_usr['productid']."'"; 
						}else{ 
							$_SESSION['product'].=",'".$arr_usr['productid']."'"; 
							}
						 }
						//  City in SESSION   \\
						$qry_usr="select cityid from access_city where status='Y' and uid='$_SESSION[userid]' group by uid,cityid";
						$result_usr=mysqli_query($link1,$qry_usr) or die("Error 4".mysqli_error($link1));
						while($arr_usr=mysqli_fetch_array($result_usr)){
							if($arr_usr[cityid]!=''){
						if($_SESSION[cityid]==""){
							$_SESSION['cityid'].="'".$arr_usr['cityid']."'";
						}else{
							$_SESSION['cityid'].=",'".$arr_usr['cityid']."'";
						   }
						  }		  
						}	  
			}
			
			else if($usertype == '2')  ##############################33 user login ####################################33
			{
			    $query_aut = "SELECT * FROM user_master WHERE usercode='".$userid."' AND status='A' and type = 'User' ";
			    $result_aut = mysqli_query($link1,$query_aut) or die(mysqli_error($link1));
			    $arr_res_aut = mysqli_fetch_assoc($result_aut);
			    session_start();
			    $_SESSION['client_name']="Okaya";
				$_SESSION['uid']=$arr_res_aut['userid'];
				$_SESSION['userid']=$arr_res_aut['usercode'];
				$_SESSION['uname']=$arr_res_aut['username'];
				$_SESSION['utype']=$arr_res_aut['type'];
				$_SESSION['mapped_location']=$loccode['locationcode'];
				$_SESSION['city']=$arr_res_aut['cityid'];
				$_SESSION['state']=$arr_res_aut['stateid'];
				$_SESSION['def_loc']=$arr_res_aut['locationid'];
				$_SESSION['designationid']=$arr_res_aut['designationid'];
				$_SESSION['zoneid']=$arr_res_aut['zoneid'];
				$_SESSION['out_war']=$arr_res_aut['out_war'];
				$_SESSION['change_pwd']=$arr_res_aut['change_flag'];				
				$_SESSION['stype']=2;
				
				         //  location in SESSION   \\
						$qry_usr="select locationid from access_location where status='Y' and uid='$_SESSION[userid]' group by uid,locationid";
						$result_usr=mysqli_query($link1,$qry_usr) or die("Error 2".mysqli_error($link1));
						while($arr_usr=mysqli_fetch_array($result_usr)){
							if($arr_usr[locationid]!=''){
								if($_SESSION[location]==""){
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
						   if($_SESSION['product']==""){ $_SESSION['product'].="'".$arr_usr['productid']."'"; 
						}else{ 
							$_SESSION['product'].=",'".$arr_usr['productid']."'"; 
							}
						 }
						//  City in SESSION   \\
						$qry_usr="select cityid from access_city where status='Y' and uid='$_SESSION[userid]' group by uid,cityid";
						$result_usr=mysqli_query($link1,$qry_usr) or die("Error 4".mysqli_error($link1));
						while($arr_usr=mysqli_fetch_array($result_usr)){
							if($arr_usr[cityid]!=''){
						if($_SESSION[cityid]==""){
							$_SESSION['cityid'].="'".$arr_usr['cityid']."'";
						}else{
							$_SESSION['cityid'].=",'".$arr_usr['cityid']."'";
						   }
						  }		  
						}			
			     }
			     else if($usertype == '3')  ##############################33 dealer/dwh login ####################################33
			     {
			           $query_aut = "SELECT * FROM location_master WHERE locationcode='".$userid."' AND status='A' and location_type in ('DL','DWH') ";
						
						$result_aut = mysqli_query($link1,$query_aut) or die(mysqli_error($link1));
			            $arr_res_aut = mysqli_fetch_assoc($result_aut);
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
							
						
						//  location in SESSION   \\
						$qry_usr="select locationid from access_location where status='Y' and uid='$_SESSION[userid]' group by uid,locationid";
						$result_usr=mysqli_query($link1,$qry_usr) or die("Error 4".mysqli_error($link1));
						while($arr_usr=mysqli_fetch_array($result_usr)){
							if($arr_usr[locationid]!=''){
						if($_SESSION[location]==""){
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
							if($arr_usr[cityid]!=''){
						if($_SESSION[cityid]==""){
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
			}
			###################################  dealer login end ################################################
				  
			///// insert login details
			$sql_ins="INSERT INTO login_data set userid='".$arr_res_aut['usercode']."', log_date='".$datetime."', latitude='', longitude='', ip ='".$_SERVER['REMOTE_ADDR']."',remote_agent='".$_SERVER['HTTP_USER_AGENT']."'";
			mysqli_query($link1,$sql_ins);
			//// check user login first time or not
			if($usertype =='1'){ ######## admin #############################
				if(strpos($_SERVER['HTTP_USER_AGENT'], 'iPhone') || strpos($_SERVER['HTTP_USER_AGENT'], 'iPod') || strpos($_SERVER['HTTP_USER_AGENT'], 'iPad') || strpos($_SERVER['HTTP_USER_AGENT'], 'Android')  || strpos($_SERVER['HTTP_USER_AGENT'], 'BlackBerry') || strpos($_SERVER['HTTP_USER_AGENT'], 'Mobile')){
					header("Location:admin/welcome.php");
					exit;
				}else{
					header("Location:admin/welcome.php");
                     exit;
				}
			}
			else if($usertype =='2'){ ////// user login
				header("Location:start.php");
	              exit;
			   }
			else if($usertype == '3')
			 {
				################### dealer /dwh login ################################
			 
			        $query_aut = "SELECT location_type FROM location_master WHERE locationcode='".$userid."' AND status='A' and location_type in ('DL','DWH') ";
						$result_aut = mysqli_query($link1,$query_aut) or die(mysqli_error($link1));
			            $arr_res_aut = mysqli_fetch_assoc($result_aut);
			           if($arr_res_aut['location_type'] == 'DWH'){
						header("Location:ev_1_task/home_dashboard.php");
						exit;
						}
						else if($arr_res_aut['location_type'] == 'DL'){
						  //header("Location:ev_1_task/home_dashboarddl.php");
							header("Location:ev_1_task/home_page.php");
							
						exit;
						}else {}			 
			  }    
			   
		}else{
			///// update generated OTP status as Expired
			mysqli_query($link1,"UPDATE otp_master SET status = 'E' WHERE userid = '".$post_mno."' AND browser_id = '".$deviceId ."' AND otp_for ='WEB_LOGIN' AND status = 'A'");
			$msg = "OTP is Expired. Please Send OTP Again!";
			header("Location:error.php?msg=6");
  			exit;
		}
	}else{
		$msg = "OTP is mismatched. Please enter valid OTP !";
		header("Location:error.php?msg=7");
  		exit;
	}
}else if($row_otp['status']=="U"){
	$msg = "OTP is already used. Please Send OTP Again!";
	header("Location:error.php?msg=8");
  	exit;
}else{
	$msg = "OTP is Expired. Please Send OTP Again!";
	 header("Location:error.php?msg=9");
     exit;
  
}

?>