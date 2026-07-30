<?php
require_once("includes/config.php");
$chkquery1="Select  locationcode,mobile,location_type from location_master where userid='".$_SESSION['userid']."' ";
	$check1=mysqli_query($link1,$chkquery1);
	$data = mysqli_fetch_array($check1);

if(!empty($_POST['newpwd'])){
	/////// check old password is correct or not
	$chkquery="Select  locationcode,mobile from location_master where userid='".$_SESSION['userid']."' and password='".$_POST['oldpwd']."'";
	$check=mysqli_query($link1,$chkquery);
	$data = mysqli_fetch_array($check);
	//// old password should be matched
	if(mysqli_num_rows($check)==1){
	  ///// check password should not be equal to userid
	  if($_POST['newpwd']!=$_SESSION['userid'] && $_POST['newpwd']!="MK@123" && $_POST['newpwd']!="mk@123"){
		///// if everything is OK then proceed to change password
	  $query="UPDATE location_master set password='".$_POST['newpwd']."' ,first_login='Y' , mobile = '".$_POST['mobile']."' , update_by = '".$_SESSION['userid']."'   where userid='".$_SESSION['userid']."' and password='".$_POST['oldpwd']."'";

		$result=mysqli_query($link1,$query);
		$msg="Your password has sucessfully changed.";
		
	                	if($_POST['loctype'] == 'DWH'){
						header("Location:ev_1_task/home_dashboard.php");
						exit;
						}
						else if($_POST['loctype'] == 'DL'){
						header("Location:ev_1_task/home_dashboarddl.php");
						exit;
						}
		
	  }
	  else{
	    $msg="New password can not be as user id. Please try something else.";
		
	  }
	}
	else{
		$msg="Invalid current password.";
	}
	///// move to parent page
        header("Location:changepwdnew.php?msg=$msg");
         exit;
}
?>
<!DOCTYPE html>
<html>
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width, initial-scale=1">
 <link rel="shortcut icon" href="images/titleimg.png" type="image/png">
 <script src="js_new/jquery.js"></script>
 <link href="css_new/font-awesome.min.css" rel="stylesheet">
 <link href="css_new/abc.css" rel="stylesheet">
 <script src="js_new/bootstrap.min.js"></script>
 <link href="css_new/abc2.css" rel="stylesheet">
 <link rel="stylesheet" href="css_new/bootstrap.min.css">
 <script>
$(document).ready(function(){
    $("#form1").validate();
});
</script>
<script src="js_new/frmvalidate.js"></script>
<script type="text/javascript" src="js_new/jquery.validate.js"></script>
<title>Change Password</title>
</head>
<body>
<div class="container-fluid">
  <div class="row content">
	
     <div class="<?=$screenwidth?> tab-pane fade in active" id="home">
      <?php if($_REQUEST['msg']){?><br>
      <h4 align="center" style="color:#FF0000"><?=$_REQUEST['msg']?></h4>
      <?php }?>
    <br/><br/><br/>
    <div class="container bootstrap snippet" style="width:1150px;">
    <form class="form-group" role="form" name="form1" action="" method="post">
    <div class="row">
        <div class="col-xs-12 col-sm-12 col-md-6 col-md-offset-2">
            <div class="panel panel-info">
                <div class="panel-heading">
                    <h3 class="panel-title">
                        <i class="fa fa-th fa-lg" aria-hidden="true"></i>
                        Change password   
                    </h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-xs-6 col-sm-6 col-md-6 separator social-login-box"> <br>
                           <img alt="" class="img-thumbnail" src="images/usrpwd.png">                        
                        </div>
                        <div style="margin-top:80px;" class="col-xs-6 col-sm-6 col-md-6 login-box">
						 <div class="form-group">
                            <div class="input-group">
                              <div class="input-group-addon">Userid</div>
                              <input class="form-control"  type="text" placeholder="Userid" id="userid" name="userid" value="<?=$_SESSION['userid']?>">
                            </div>
                          </div>
                         <div class="form-group">
                            <div class="input-group">
                              <div class="input-group-addon">Old Password</div>
                              <input class="form-control required" required type="password" placeholder="Current Password" id="oldpwd" name="oldpwd">
                            </div>
                          </div>
                          <div class="form-group">
                            <div class="input-group">
                              <div class="input-group-addon"><i class="fa fa-sign-in fa-lg" aria-hidden="true"></i></div>
                              <input class="form-control required" required type="password" placeholder="New Password" id="newpwd" name="newpwd">
                            </div>
                          </div>
						   <div class="form-group">
                            <div class="input-group">
                              <div class="input-group-addon">Mobile</div>
                              <input class="form-control"  type="digits" placeholder="Mobile No." id="mobile" name="mobile" value="<?=$data['mobile']?>" maxlength="10">
                            </div>
                          </div>	
                        </div>
                    </div>
                </div>
                <div class="panel-footer">
                    <div class="row">
                        <div class="col-xs-6 col-sm-6 col-md-6"></div>
                        <div class="col-xs-6 col-sm-6 col-md-6">
							<input type = "hidden" name="loctype" id="loctype" value="<?=$data['location_type']?>" />
                            <button class="btn<?=$btncolor?>" type="submit" name="save">
                            <span class="btn-save-label"><i class="fa fa-floppy-o" aria-hidden="true"></i></span> save</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
     </form>
</div>
    </div>
  </div>
</div>

</body>
</html>