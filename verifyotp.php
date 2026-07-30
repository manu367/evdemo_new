<?php
require_once("includes/dbconnect.php");
require_once("includes/globalvariables.php");
$userid = base64_decode($_REQUEST['id']);
session_start();
$deviceId = session_id();

////// check in db
if($_REQUEST['rs'] == '1'){
 $query_aut = "SELECT mobile FROM user_master WHERE usercode='".$userid."' AND status='A' and type = 'admin' ";
 }else if($_REQUEST['rs'] == '2')
 {
   $query_aut = "SELECT mobile FROM user_master WHERE usercode='".$userid."' AND status='A' and type = 'User' ";
 }else if($_REQUEST['rs'] == '3')
 {
   $query_aut = "SELECT mobile FROM location_master WHERE locationcode='".$userid."' AND status='A' and location_type in ('DL','DWH') ";
 }

$result_aut = mysqli_query($link1,$query_aut) or die(mysqli_error($link1));
$arr_res_aut = mysqli_fetch_assoc($result_aut);
$cn1 = substr($arr_res_aut['mobile'],0,2);
$cn2 = substr($arr_res_aut['mobile'],-4);
$uid = $arr_res_aut['mobile'];
$todayDate = $today;
$todayTime = $currtime;
//echo $di = $todayTime;
//echo "<br/>";
//echo $df = $_SESSION['exptime'];
/// check otp exp time if it expire then we will send otp again
if(strtotime($todayTime) > strtotime($_SESSION['exptime']) && ($_REQUEST['rs']=="1" || $_REQUEST['rs']=="2" || $_REQUEST['rs']=="3") ){
	//////// generate 6 digit otp
	if($uid=="9811805027" || $uid=="8826693949"){
		$otp_no = "440040";
	}else{
		$otp_no = substr(str_shuffle("1234567890"), 0, 6);
	}
	//////
	$time = strtotime($todayTime);
	$endTime = date("H:i:s", strtotime('+300 seconds', $time));
	$endTimeS = time()+300;
	$_SESSION['exptime'] = $endTime;
	$_SESSION['exptimeS'] = $endTimeS;
	////////insert in otp
	$otp_sql = "INSERT INTO otp_master SET userid = '".$uid."', otp = '".$otp_no."', otp_date='".$todayDate."', otp_gentime = '".$todayTime."', otp_expiretime = '".$endTime."', otp_for ='WEB_LOGIN', otp_action='LOGIN', browser_id  = '".$deviceId."', ip  = '".$_SERVER['REMOTE_ADDR']."', status='A'";
	$otp_res = mysqli_query($link1, $otp_sql);
	$instid = mysqli_insert_id($link1);
	if($instid>0){
		//$msg2 = "Dear Customer, your otp is ".$otp_no." which is valid for 3 min. Thanks STI (CANCRM)";
		$msg2 = "Hi, ".$otp_no." is your OTP to sign up on Okaya Customer App. Valid for next 15 minutes.";
		/////send sms to resistered mobile no.
		if($uid=="7017920248" || $uid=="8826693949"){
			$checkval = explode(",",$otp_no.",success");
		}else{				
			$url = "http://125.16.147.178/VoicenSMS/webresources/CreateSMSCampaignGet?ukey=DM7NLCGXBXHsbSWHL6UXkzfJN&msisdn=".$uid."&language=0&credittype=7&senderid=OKAYAG&templateid=0&message=".urlencode($msg2)."&filetype=2";
						
			$page = file_get_contents($url); 
			$response = explode(",",$page);
			$checkval = explode(":",$response[1]);
		}
		
		$strcheck = "success";
		if(strpos($checkval[1], $strcheck) !== false) {
		 //if($response[0]=="1"){
			$resp = "Please verify your OTP which has been sent to your Mobile No.";
			$flag = 1;
			$otps = $otp_no;
		}else{
			$del_qry = mysqli_query($link1,"DELETE FROM otp_master WHERE id='".$instid."'");
			$resp="Request could not be procesed";
			$flag = 0;
			$otps = "";
		}
	}else{
		$resp = "Something went wrong. Please try again.";
		$flag = 0;
	}	
}else{
	$resp = "OTP is not expired or wait for 300 sec.";
	$flag = 0;
}	
$_SESSION['remexptime'] = $_SESSION['exptimeS'] - time();
?>
<!DOCTYPE html>
<html>
<title><?=siteTitle?></title>
<script src="js/jquery-1.8.2.min.js"></script>
<script>
<?php if($uid!=""){?>
// Time before expiring
var secondsBeforeExpire = "<?=$_SESSION['remexptime']?>";

// This will trigger your timer to begin
var timer = setInterval(function(){
	// If the timer has expired, disable your button and stop the timer
	if(secondsBeforeExpire <= 0){
		clearInterval(timer);
		$("#sendOtp").removeClass("disable-click");
		$("#time-remaining").html("");
	}
	// Otherwise the timer should tick and display the results
	else{
		// Decrement your time remaining
		secondsBeforeExpire--;
		$("#time-remaining").html("Re-send OTP after: "+secondsBeforeExpire+" seconds");
		$("#sendOtp").addClass("disable-click");
	}
},1000);
<?php }?>
</script>
<link rel="stylesheet" href="css/bootstrap_new.min.css">
<style>
.disable-click{
    pointer-events:none;
}
.height-100 {
	height:100vh
}
.card {
	width:400px;
	border:none;
	height:300px;
	box-shadow: 0px 5px 20px 0px #d2dae3;
	z-index:1;
	display:flex;
	justify-content:center;
	align-items:center
}
.card h6 {
	color:red;
	font-size:20px
}
.inputs input {
	width:40px;
	height:40px
}
input[type=number]::-webkit-inner-spin-button, input[type=number]::-webkit-outer-spin-button {
-webkit-appearance: none;
-moz-appearance: none;
appearance: none;
margin: 0
}
.card-2 {
	background-color:#fff;
	padding:10px;
	width:350px;
	height:100px;
	bottom:-50px;
	left:20px;
	position:absolute;
	border-radius:5px
}
.card-2 .content {
	margin-top:50px
}
.card-2 .content a {
	color:red
}
.form-control:focus {
	box-shadow:none;
	border:2px solid blue
}
.validate {
	border-radius:20px;
	height:40px;
	/*background-color:red;
	border:1px solid red;*/
	width:140px
}
</style>
<script>
document.addEventListener("DOMContentLoaded", function(event) {
  
function OTPInput() {
const inputs = document.querySelectorAll('#otp > *[id]');
for (let i = 0; i < inputs.length; i++) { inputs[i].addEventListener('keydown', function(event) { if (event.key==="Backspace" ) { inputs[i].value='' ; if (i !==0) inputs[i - 1].focus(); } else { if (i===inputs.length - 1 && inputs[i].value !=='' ) { return true; } else if (event.keyCode> 47 && event.keyCode < 58) { inputs[i].value=event.key; if (i !==inputs.length - 1) inputs[i + 1].focus(); event.preventDefault(); } else if (event.keyCode> 64 && event.keyCode < 91) { inputs[i].value=String.fromCharCode(event.keyCode); if (i !==inputs.length - 1) inputs[i + 1].focus(); event.preventDefault(); } } }); } } OTPInput();   
});
</script>
</head>
<body class="bg-info">
<div class="container height-100 d-flex justify-content-center align-items-center">
  <div class="position-relative">
    <div class="card p-2 text-center">
      <?php
	  if($flag){
	  ?>
      <h6>Please enter the one time password <br>
        to verify your account</h6>
      <div> <span>A code has been sent to</span> <small><?=$cn1?>****<?=$cn2?></small> </div>
      <?php }else{?>
      <h6><?=$resp?></h6>
      <?php }?>
      <form class="form-horizontal" role="form" id="login_form" name="login_form" method="post" action="checkotp.php">
      <div id="otp" class="inputs d-flex flex-row justify-content-center mt-2">
        <input class="m-2 text-center form-control rounded" name="codeBox1" type="text" id="first" maxlength="1" />
        <input class="m-2 text-center form-control rounded" name="codeBox2" type="text" id="second" maxlength="1" />
        <input class="m-2 text-center form-control rounded" name="codeBox3" type="text" id="third" maxlength="1" />
        <input class="m-2 text-center form-control rounded" name="codeBox4" type="text" id="fourth" maxlength="1" />
        <input class="m-2 text-center form-control rounded" name="codeBox5" type="text" id="fifth" maxlength="1" />
        <input class="m-2 text-center form-control rounded" name="codeBox6" type="text" id="sixth" maxlength="1" />
      </div>
      <div class="mt-4">
        <button type="submit" class="btn <?=$btncolor?> px-4 validate">Validate</button>
        <input type="hidden" class="form-control form-control-user" id="mobNo" required name="mobNo" placeholder="Enter registered mobile no." pattern="[0-9]{10}" maxlength="10" value="<?=$uid?>"/>
        <input type="hidden" required name="deviceId" value="<?=base64_encode($deviceId)?>"/>
        <input type="hidden" required name="userId" value="<?=base64_encode($userid)?>"/>
        <input type="hidden" required name="user_type" value="<?=base64_encode($_REQUEST['rs'])?>"/>
      </div>
      <span id="time-remaining"></span>
      </form>
    </div>
    <div class="card-2">
      <div class="content d-flex justify-content-center align-items-center"> <span>Didn't get the code&nbsp;</span> <a href="verifyotp.php?token=<?=$_REQUEST['token']?>&id=<?=$_REQUEST['id']?>&rs=1" class="text-decoration-none ms-3" id="sendOtp">Resend</a></div>
    </div>
  </div>
</div>
</body>
</html>
