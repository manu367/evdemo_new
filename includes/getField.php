<?php
session_start();
require_once("../includes/dbconnect.php");
require_once("common_function.php");
$today_mm=date("Y-m");
switch($_REQUEST["action"]){


#############################################################
	
case chkAdminUserName:
$level_query="SELECT usercode FROM user_master where usercode='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "1";
}else{
echo "0";
}
break;

############
case getSolution:
echo "<select  name='SolutionGiven' id='SolutionGiven' class='required' style='width:150px'  ><option value=''>Please Select</option>";
$solution_query="select solution from sol_mapping where status='A' and fault3='".$_REQUEST['value']."'";
$check_solution=mysqli_query($link1,$solution_query);
while($br_solution = mysqli_fetch_array($check_solution)){
$solution_details=mysqli_fetch_array(mysqli_query($link1,"SELECT id,solution FROM solution_master WHERE status = 'A' and id='".$br_solution['solution']."'")); 
echo "<option value='".$solution_details[0]."'";
if($row['solutiongiven']==$solution_details[0]){ echo "selected";}
echo  ">";
echo $solution_details[1]."</option>";
}
echo "</select>";
break;
		
case getProblem_Obserb:
if($_REQUEST['value']=='1'){
	$fault_type='F1';
}
else if($_REQUEST['value']=='14'){  //// previosuly 16 is write there which is wrong because in first observation table 14 is for NVC///
	$fault_type='NVC';
}
echo "<select  name='ProblemObserved' id='ProblemObserved' class='required' style='width:150px'  ><option value=''>Please Select</option>";
$reason_query="select fault from product_fault_mapping where status='A' and product='".$_REQUEST['product_id']."' and fault in (select reasonid from reason_master where fault_type='".$fault_type."' and status='A')";
$check1=mysqli_query($link1,$reason_query);
while($br = mysqli_fetch_array($check1)){
$reason_details=mysqli_fetch_array(mysqli_query($link1,"select reasonid,reason from reason_master where reasonid='".$br['fault']."'")); 
echo "<option value='".$reason_details[0]."'";
if($row['fault1']==$reason_details[0]){ echo "selected";}
echo  ">";
echo $reason_details[1]."</option>";
}
echo "</select>";
break;
		

case getProblem:

$sql_pro="select productid from product_master where productname='".$_REQUEST[value]."'";	
$rs_pro=mysqli_query($link1,$sql_pro) or die(mysqli_error($link1));
$row_pro=mysqli_fetch_assoc($rs_pro);
 
$sql_pb="select name from product_problem_mapping where product='".$row_pro['productid']."'  and status = 'A' ";
$rs_pb=mysqli_query($link1,$sql_pb) or die(mysqli_error($link1));
echo "<option value=''>please select--</option>";
while($row_pb=mysqli_fetch_assoc($rs_pb)){
echo "<option value='".$row_pb[name]."'";
echo  ">";
echo $row_pb[name]."</option>";
}
break;

case getCityDel1:
if($_POST['value2']){
$val = "class = 'form-control'";
}else {
$val = "";
}
echo "<select  name='cityDel' id='cityDel' $val onchange='return getDelName(this.value);'><option value=''>Select City</option>";
$model_query="SELECT cityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($_REQUEST[cityDel]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;


case newwarrantycheck:
$warranty = "";
$warrantyval = "";
 $level_query="select model , start_date from warranty_data_wp where serial_no='$_REQUEST[serial]'  order by sno desc ";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
 $checkdata = mysqli_fetch_array($check2);
if($br>0){
 
   $warr_cal  = daysDifference($dop, $checkdata['start_date']);
  $datacheck = mysqli_fetch_array(mysqli_query($link1 , "select warrantymonth from model_master where modelcode = '".$checkdata['model']."'  "));
    $warranty_check  = $datacheck[warrantymonth] *30;
  
  if($warranty_check >= $warr_cal){
  $warranty = "IN";
   }
  else {
  $warranty = "OUT";
  
   }
$warrantyval = $warranty ;
}else{
 $warrantyval = "OUT" ;
}
echo $warrantyval ;
break;

case bindata:
//echo $model_query="SELECT distinct(dealer_name) from installation_master where dealer_state='$_REQUEST[value2]' and dealer_city='$_REQUEST[value]' order by dealer_name asc";
echo "<select  name='bin_name' id='bin_name' class='form-control' onChange='getBinsize(this.value);'>";
$model_query="SELECT distinct(bin_name) from bin_master where bin_location='$_REQUEST[value]'  order by bin_name asc";
$check1=mysqli_query($link1,$model_query) or die(mysqli_error($link1));
echo "<option value=''>Please Select</option>";
while($br = mysqli_fetch_array($check1)){

echo "<option value='".$br[0]."'";
if($_REQUEST[bininfo]==$br[0]){ echo "selected";}
echo  ">";
echo $br[0]."</option>";
}
echo "</select>";
break;

case bindatasize:

 $model_query="SELECT bin_size from bin_master where bin_name='$_REQUEST[value]' and bin_location = '$_REQUEST[bin_loc]'  ";
$check1=mysqli_query($link1,$model_query) or die(mysqli_error($link1));
$br = mysqli_fetch_array($check1);
echo $br[0];

break;

case getAvailablenew:
if($_REQUEST[value]=="FAULTY"){$reqqty="faultyqty";}else {$reqqty="okqty";}
  $model_query="SELECT $reqqty FROM wh_inventory  where partid='$_REQUEST[value2]' and w_code='$_SESSION[parentcode]'";
 $check1=mysqli_query($link1,$model_query);
$br = mysqli_fetch_array($check1);
 $model_query2="SELECT saleprice FROM  part_master where partid='$_REQUEST[value2]'";
$check2=mysqli_query($link1,$model_query2);
$br2 = mysqli_fetch_array($check2);
echo $br[0]."~".$br2[0];
break;

/*case impage_uploader:
$imgpath=mysqli_query($link1,"select serial_file_name from entry_data_image where serial_no='$_REQUEST[value]'");
while ($img = mysqli_fetch_array($imgpath)){
$path="../download/images_serial/".$img[serial_file_name];	
echo "<a href='#' onClick=";
echo '"javascript:window.open(';
echo "'$path','ViewImage','toolbar=no, status=no, resizable=yes, scrollbars=auto, width=460,height=420,top=50,left=350')";
echo '"><img src="$path" width="50px" height="50px"/></a>';
}
//echo "^";
echo "<input type='button' name='img_upload' id='img_upload' value='Upload Image' onClick=";
echo '"window.open(';
echo "'imageuploader_serial.php?serial_no=$_REQUEST[value]', 'myWin', 'toolbar=No, status=No, resizable=no, scrollbars=yes, width=870, height=550, top=100, left=340');return false";
echo '"/>';
echo "^";
$imgpath1=mysqli_query($link1,"select sku_file_name from entry_data_image where serial_no='$_REQUEST[value]'");
while ($img1 = mysqli_fetch_array($imgpath1)){
$path1="../download/images_sku/".$img1[sku_file_name];	
echo "<a href='#' onClick=";
echo '"javascript:window.open(';
echo "'$path1','ViewImage','toolbar=no, status=no, resizable=yes, scrollbars=auto, width=460,height=420,top=50,left=350')";
echo '"><img src="$path1" width="50px" height="50px"/></a>';
}
//echo "^";
echo "<input type='button' name='img_upload' id='img_upload' value='Upload Image' onClick=";
echo '"window.open(';
echo "'imageuploader_sku.php?serial_no=$_REQUEST[value]', 'myWin', 'toolbar=No, status=No, resizable=no, scrollbars=yes, width=870, height=550, top=100, left=340');return false";
echo '"/>';
break;*/


case getDelName:
//echo $model_query="SELECT distinct(dealer_name) from installation_master where dealer_state='$_REQUEST[value2]' and dealer_city='$_REQUEST[value]' order by dealer_name asc";
echo "<select  name='dealer_name' id='dealer_name'>";
$model_query="SELECT distinct(dealer_name) from installation_master where dealer_state='$_REQUEST[value2]' and dealer_city='$_REQUEST[value]' order by dealer_name asc";
$check1=mysqli_query($link1,$model_query) or die(mysqli_error($link1));
echo "<option value=''>All Dealers</option>";
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($_REQUEST[dealer_name]==$br[0]){ echo "selected";}
echo  ">";
echo $br[0]."</option>";
}
echo "</select>";
break;
// User Name \\
case chkUserName:
$level_query="SELECT usercode FROM user_master where usercode='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "0";
}else{
echo "1";
}
break;

//Install Detail
case getInstallDetail:
$install_1="SELECT * FROM installation_master where serial_no='$_REQUEST[value]'";
$install2=mysqli_query($link1,$install_1);
$install23 = mysqli_fetch_array($install2);
//echo "select * from model_master where modelid='$install23[model]'";
$model_1=mysqli_fetch_array(mysqli_query($link1,"select * from model_master where modelid='$install23[model]'"));
echo $install23['installation_id']."^".$install23['date_intallation']."^".$model_1['model']."^".$model_1['modelid']."^".$model_1['warrantymonth'];
break;
//
case getAMCAmount:
$amt1="SELECT * FROM amc_type_master where codeid='$_REQUEST[value]'";
$amt12=mysqli_query($link1,$amt1);
$row_amt=mysqli_num_rows($amt12);
if($row_amt>0)
{
$amt123 = mysqli_fetch_array($amt12);
echo $amt123['amount'];
}
else
{
	echo '';
}
break;
//
//
case getBTMAmount:
$amt1="SELECT * FROM btm_type_master where sapcode='$_REQUEST[value]'";
$amt12=mysqli_query($link1,$amt1);
$row_amt=mysqli_num_rows($amt12);
if($row_amt>0)
{
$amt123 = mysqli_fetch_array($amt12);
echo $amt123['amount'];
}
else
{
	echo '';
}
break;
//
// Part Name Check \\
case chkPartName:
$level_query="SELECT partname FROM part_master where partname='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "1";
}else{
echo "0";
}
break;


// Part Name Recheck Check at edit \\
case rechkPartName:
$level_query="SELECT partname FROM part_master where partname='$_REQUEST[value]' and partname!='$_REQUEST[value2]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "1";
}else{
echo "0";
}
break;


// Part Code Check \\
case chkPartCode:
$level_query="SELECT partcode FROM part_master where partcode='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "1";
}else{
echo "0";
}
break;

// Location Name \\
case chkLocationName:
$level_query="SELECT locationname FROM location_master where locationname='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "1";
}else{
echo "0";
}
break;


case chkContactNo:
echo $level_query="SELECT mobile FROM customer_master where mobile='".$_REQUEST['value']."' and mobile!='9999999999'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "0";
}else{
echo "1";
}
break;

//// Check Contact Number at the Time of Edit \\\
case chkContactNoEdit:
$level_query="SELECT mobile FROM ev_customer_master where mobile='$_REQUEST[value]' and id!='$_REQUEST[value2]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "0";
}else{
echo "1";
}
break;

//// Assign Engg \\\\
case getEngAssign:
$usr="update complaints_master set engg_assign='$_REQUEST[value]', status='2' where id='$_REQUEST[target]'";
$res_add=mysqli_query($link1,$usr) or die(mysqli_error($link1));
storeTracation("$_REQUEST[value3]","$_REQUEST[value5]","Awaiting Engg Visit","Pending","$_REQUEST[value4]",$_SESSION[userid],"$_REQUEST[value2]");
//echo $_REQUEST['value2']."^".$_REQUEST['target']."^".$_REQUEST['value4']."^".$_REQUEST['value6']."^".$_REQUEST['value7']."^".$_REQUEST['value8']."^".$_REQUEST['value9']."^".$_REQUEST['value10']."^".$_REQUEST['value11']."^".$_REQUEST['value12'];
echo $_REQUEST['value2']."^".$_REQUEST['target']."^".$_REQUEST['value4']."^".$_REQUEST['value6']."^".$_REQUEST['value7'];
break;

////////// Customer Details by Contact No \\\\\\\\\\\\\\\\\\\			
case chkCustomerData:
 $level_query="SELECT * FROM customer_master where mobile='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
if($br['stateid'] != ''){
$statename = mysqli_fetch_array(mysqli_query($link1 , " select state from state_master where stateid = '".$br['stateid']."' "));
}
if($br['cityid'] != ''){
$cityname = mysqli_fetch_array(mysqli_query($link1 , " select city from city_master where cityid = '".$br['cityid']."' "));
}
echo $br['customer_name']."^".$br['customer_id']."^".$br['type']."^".$br['email']."^".$br['address1']."^".$br['address2']."^".$br['cityid']."^".$br['area']."^".$br['landmark']."^".$br['pincode']."^".$br['prefix']."^".$br['phone']."^".$br['id']."^".$br['stateid']."^".$statename['state']."^".$cityname['city'];
break;

case chkComplaintNoData:
$comp="select * from complaints_master where job_no='$_REQUEST[value]'";
$res_comp=mysqli_query($link1,$comp) or die(mysqli_error($link1)); 
$brc = mysqli_fetch_array($res_comp);

$cust="select * from customer_master where id='$brc[customer_id]'";
$res_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1)); 
$br = mysqli_fetch_array($res_cust);

$cust="select * from payment_received where job_no='$brc[job_no]'";
$res_pay=mysqli_query($link1,$cust) or die(mysqli_error($link1)); 
$inv=mysqli_fetch_array($res_pay);

echo $br['customer_name']."^".$br['customer_id']."^".$br['type']."^".$br['email']."^".$br['address1']."^".$br['address2']."^".getCityId($br['cityid'])."^".$br['area']."^".$br['landmark']."^".$br['pincode']."^".$br['prefix']."^".$br['mobile']."^".$br['id']."^".$brc['serial_no']."^".$brc['productid']."^".$brc['modelid']."^".getStateId($br['stateid'],"state")."^".$brc['open_date']."^".$brc['open_time']."^".getUserId($brc['engg_assign'],"username")."^".$brc['invoice_flag']."^".$brc['invoice_no']."^".$brc['job_no']."^".$inv['cr_date']."^".$inv['cr_no']."^".$inv['amt_received']."^".$brc['warranty_status'];
break;

/////////////// AMC Detail By AMC No \\\\\\\\\\\\\\\\\\\\\\\
case chkAMCData:
$level_query="SELECT * FROM amc where amcid='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2); 	 	 	
echo $br['purchase_date']."^".$br['amc_start_date']."^".$br['amc_end_date']."^".$br['status'];
break;

////////////// product details as per serial no \\\\\\\\\\\\\\\\			
case chkProductSno:
$level_query="SELECT productname,productid FROM product_master where productcode='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
echo $br['productname']."^".$br['productid']."^".$_REQUEST['target'];
break;

////////////// Part Details by Partcode \\\\\\\\\\\\\\\\
case getPartDetails:
$level_query="SELECT saleprice FROM part_master where partcode='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
echo $br['saleprice']."^".$_REQUEST['target'];
break;

////////////// Part Details by Partid \\\\\\\\\\\\\\\\
case getPartDetailsID:
$level_query="SELECT saleprice FROM part_master where partid='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
echo $br['saleprice']."^".$_REQUEST['target'];
break;
///////////////////////////////////////////////////////
////////////// Part Details by Partid \\\\\\\\\\\\\\\\
case getPartDetailsID_test:
$level_query="SELECT saleprice FROM part_master where partid='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
$okqty_query="SELECT okqty FROM wh_inventory where partid='$_REQUEST[value]' and w_code='$_REQUEST[value2]'";
$check3=mysqli_query($link1,$okqty_query);
$br_okqty = mysqli_fetch_array($check3);
echo $br['saleprice']."^".$_REQUEST['target']."^".$br_okqty['okqty'];
break;

////////////// product details as per serial no \\\\\\\\\\\\\\\\			
case chkModelSno:
$level_query="SELECT model,modelid,warrantymonth FROM model_master where modelcode='$_REQUEST[value]' and productcode='$_REQUEST[value2]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
echo $br['model']."^".$br['modelid']."^".$br['warrantymonth']."^".$_REQUEST['target'];
break;

////////////// Plant details as per serial no \\\\\\\\\\\\\\\\			
case chkPlantSno:
$level_query="SELECT companyname,companyid FROM company_master where companycode='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
echo $br['companyname']."^".$br['companyid']."^".$_REQUEST['target'];
break;


////////////// Plant details as per serial no \\\\\\\\\\\\\\\\				
case getWarrantyDataSno:
$model_query="SELECT warrantymonth FROM model_master where modelcode='$_REQUEST[value2]'";
$check3=mysqli_query($link1,$model_query) or die(mysqli_error($link1)); 
$br_model = mysqli_fetch_array($check3);
$dateOneMonthAdded = strtotime(date("Y-m", strtotime($_REQUEST[value3])) . "+$br_model[warrantymonth] month");
$mfd_exp=date('Y-m', $dateOneMonthAdded);
$query="update product_registered set end_date='$mfd_exp' where serial_no='$_REQUEST[value]'";
$war_add=mysqli_query($link1,$query)or die(mysqli_error($link1)); 


$ex_war="select war_month from warranty_master  where serial_no='$_REQUEST[value]'";
$war_ex=mysqli_query($link1,$ex_war)or die(mysqli_error($link1)); 
$br_ex= mysqli_fetch_array($war_ex);
if($br_ex[war_month]==""){$extdwar="0";}else {$extdwar="$br_ex[war_month]";}

$level_query="SELECT * FROM product_registered where serial_no='$_REQUEST[value]'";
$check1=mysqli_query($link1,$level_query) or die(mysqli_error($link1)); 
$br = mysqli_fetch_array($check1);
$amc_query="SELECT * FROM amc where serial_no='$_REQUEST[value]'";
$check2=mysqli_query($link1,$amc_query) or die(mysqli_error($link1)); 
$br_amc = mysqli_fetch_array($check2);
//installation_date purchase_date warranty_end_date end_date
//purchase_date  amc_start_date  amc_end_date  amcid
echo $br['installation_date']."^".$br['purchase_date']."^".$br['warranty_end_date']."^".$br['end_date']."^".$br_amc['purchase_date']."^".$br_amc['amc_start_date']."^".$br_amc['amc_end_date']."^".$br_amc['amcid']."^".$br_model['warrantymonth']."^".$today_mm."^".$_REQUEST['target']."^".$_REQUEST['value3']."^".$extdwar."^"."end";
break;


case getModel:
echo "<select name='model' class='GN_style' style='width:165px;'><option value=''>Please Select</option>";
$model_query="SELECT distinct model,make FROM model_master where make='$_REQUEST[value]' order by model";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[model]."'>";
echo $br['model']."</option>";
}
echo "</select>";
break;

////////////// Check Serial NO is Registered or Not \\\\\\\\\\\\\\\\\\\\\\\\\\
case chkSerialExist:
$level_query="SELECT serial_no FROM product_registered where serial_no='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "1";
}else{
echo "0";
}
break;
//////////////////////////////////////////////
////////////// Check Serial NO is already registered for install or Not \\\\\\\\\\\\\\\\\\\\\\\\\\
case checkserial:
$level_query="SELECT serial_no FROM installation_master where serial_no='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "1";
}else{
echo "0";
}
break;
//////////////////////////////////////////////////////////////////////////////

////////// Customer Details by Contact No \\\\\\\\\\\\\\\\\\\			
case getCutomerDetail:
////////////// Check Serial NO is Registered or Not \\\\\\\\\\\\\\\\\\\\\\\\\\
$level_query="SELECT customer_id FROM product_registered where serial_no='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
$brc = mysqli_fetch_array($check2);
if($br>0){
$level_query="SELECT * FROM customer_master where id='$brc[customer_id]'";
$check2=mysqli_query($link1,$level_query);
$br_cust = mysqli_fetch_array($check2);
if($br_cust['stateid'] != ''){
$statename = mysqli_fetch_array(mysqli_query($link1 , " select state from state_master where stateid = '".$br_cust['stateid']."' "));
}
if($br_cust['cityid'] != ''){
$cityname = mysqli_fetch_array(mysqli_query($link1 , " select city from city_master where cityid = '".$br_cust['cityid']."' "));
}
echo $br_cust['customer_name']."^".$br_cust['customer_id']."^".$br_cust['type']."^".$br_cust['email']."^".$br_cust['address1']."^".$br_cust['address2']."^".$br_cust['cityid']."^".$br_cust['area']."^".$br_cust['landmark']."^".$br_cust['pincode']."^".$br_cust['prefix']."^".$br_cust['phone']."^".$br_cust['id']."^".$br_cust['mobile']."^".$statename['state']."^".$cityname['city'];
}else{
echo "^"."^"."^"."^"."^"."^"."^"."^"."^"."^"."^"."^"."^"."^"."^";
}
break;


////////// Customer Details by Contact No \\\\\\\\\\\\\\\\\\\			
case getSerialpromodel:
////////////// Check Serial NO in warranty data battery \\\\\\\\\\\\\\\\\\\\\\\\\\
$level_query="SELECT model FROM warranty_data_battery where serial_no='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_num_rows($check2);
$brc = mysqli_fetch_array($check2);

////////////// Check Serial NO in warranty data wp \\\\\\\\\\\\\\\\\\\\\\\\\\
$level_querywp="SELECT model FROM warranty_data_wp where serial_no='$_REQUEST[value]'";
$check2wp=mysqli_query($link1,$level_querywp);
$brwp = mysqli_num_rows($check2wp);
$brcwp = mysqli_fetch_array($check2wp);

if($br>0){
 $data = mysqli_fetch_array(mysqli_query($link1 , " select modeltype , modelid , model from model_master where modelcode = '".$brc['model']."' "));
 $details = mysqli_fetch_array(mysqli_query($link1 , "select productid , productname from product_master where productid = '".$data['modeltype']."' "));
 echo $details['productid']."^".$details['productname']."^".$data['modelid']."^".$data['model'];
}
else if($brwp >0){
$datawp = mysqli_fetch_array(mysqli_query($link1 , " select modeltype , modelid, model from model_master where modelcode = '".$brcwp['model']."' "));
 $detailswp = mysqli_fetch_array(mysqli_query($link1 , "select productid , productname from product_master where productid = '".$datawp['modeltype']."' "));

echo $detailswp['productid']."^".$detailswp['productname']."^".$datawp['modelid']."^".$datawp['model'];
}
else {

echo "No"."^"."1";
}

break;


////////// Customer Details by Contact No \\\\\\\\\\\\\\\\\\\			
case getCutomerDetail_battery:
////////////// Check Serial NO is Registered or Not \\\\\\\\\\\\\\\\\\\\\\\\\\
$level_query="SELECT customer_id,modelid FROM complaints_master where serial_no='$_REQUEST[value]' order by id desc ";
$check2=mysqli_query($link1,$level_query) or die(mysqli_error($link1));
$br = mysqli_num_rows($check2);
$brc = mysqli_fetch_array($check2);
if($br>0){
$sl="select model,modeltype,modelid from model_master where modelcode='$brc[modelid]'";
$rm=mysqli_query($link1,$sl) or die(mysqli_error($link1));
$row_m=mysqli_fetch_assoc($rm);	
	
$level_query="SELECT * FROM customer_master where id='$brc[customer_id]'";
$check2=mysqli_query($link1,$level_query);
$br_cust = mysqli_fetch_array($check2);
$product=getProductId($row_m[modeltype],productname);

echo $br_cust['customer_name']."^".$br_cust['customer_id']."^".$br_cust['type']."^".$br_cust['email']."^".$br_cust['address1']."^".$br_cust['address2']."^".$br_cust['cityid']."^".$br_cust['area']."^".$br_cust['landmark']."^".$br_cust['pincode']."^".$br_cust['prefix']."^".$br_cust['phone']."^".$br_cust['id']."^".$br_cust['mobile']."^".$row_m['model']."^".$row_m['modelid']."^".$product."^".$row_m['modeltype']."^".$br_cust['stateid'];
}else{
echo "^"."^"."^"."^"."^"."^"."^"."^"."^"."^"."^"."^"."^";
}
break;


case getStateDD:
if($_POST['value2']){
$val = "class=' form-control selectpicker required' data-live-search='true'";
$function = "";
}
else { $val = "class='required' "; 
$function = "onchange='getCity(this.value);getDistrict(this.value);' ";
}
$countrycode = mysqli_fetch_array(mysqli_query($link1 , "select countrycode from country_master where countryid = '$_REQUEST[value]'"));
echo "<select  name='stateid' id='stateid' $val $function  ><option value=''>Select State</option>";
$model_query="SELECT stateid,state FROM state_master where countryid = '$_REQUEST[value]' order by state";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[stateid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
echo "</select>"."~".$countrycode[countrycode];
break;		



case getState:
if($_POST['value2']){
$var = "class='required form-control selectpicker' data-live-search='true'";
}
else{
$var = "class='required'";
}
echo "<select  name='state' id='state' $var onchange='getCity(this.value); getDistrict(this.value)'><option value=''>--Select State--</option>";
 $model_query="SELECT stateid,state FROM  state_master where countryid='$_REQUEST[value]' order by state";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[stateid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getState2:
echo "<select name='state2' id='state2' class='required' onchange='return getCity2(this.value);'><option value=''>--Select State--</option>";
$model_query="SELECT stateid,state FROM  state_master where countryid='$_REQUEST[value]' order by state";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[stateid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getState3:
echo "<select  name='state3' id='state3' class='required' onchange='return getCity3(this.value);'><option value=''>--Select State--</option>";
$model_query="SELECT stateid,state FROM  state_master where countryid='$_REQUEST[value]' order by state";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[stateid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getState_led:
//echo "select stateid from led_customer_master where mobile='$_REQUEST[mobile]'";
$chk_state=mysqli_fetch_array(mysqli_query($link1,"select stateid from led_customer_master where mobile='$_REQUEST[mobile]'"));
if($chk_state[stateid]!=''){
echo "<select  name='stateid' id='stateid' class='required' onchange='return getCity(this.value);' style='width:150px'>";
$model_query="SELECT stateid,state FROM  state_master where countryid='$_REQUEST[value]' and stateid='$chk_state[stateid]' order by state";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[stateid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
echo "</select>";	
}else{
echo "<select  name='stateid' id='stateid' class='required' onchange='return getCity(this.value);' style='width:150px'><option value=''>--Select State--</option>";
$model_query="SELECT stateid,state FROM  state_master where countryid='$_REQUEST[value]' order by state";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[stateid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
echo "<option value='Others'>Others</option>";
echo "</select>";
}
break;
case getCity:
if($_POST['value2']){
$val = "class=' form-control selectpicker required' data-live-search='true'";
$function = "";
}
else { $val = "class='required' "; 
$function = "onchange='getArea(this.value);getEngArea(this.value)' ";
}
echo "<select  name='city' id='city' $val $function  ><option value=''>Select City</option>";
 $model_query="SELECT cityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[cityid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getCityDealer:
if($_POST['value2']){
$val = "class=' form-control selectpicker required' data-live-search='true'";
$function = "";
}
else { $val = "class='required' "; 
$function = "onchange='getArea(this.value);getEngArea(this.value)' ";
}
echo "<select  name='city' id='city' $val $function  ><option value=''>Select City</option>";
 $model_query="SELECT newcityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[newcityid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getCitydltt:
echo "<select  name='city' id='city' width='200px'><option value=''>Select City</option>";
$model_query="SELECT cityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[cityid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
echo "</select>";
break;

case getCity_Replace:
echo "<select  name='city' id='city' style='width:250px' ><option value=''>Select City</option>";
$model_query="SELECT cityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($_POST['city']==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getCity1:

echo "<select  name='d_city' id='d_city' class='nreq'  style='width:250px'><option value=''>Select City</option>";
$model_query="SELECT cityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[cityid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getCityDel:
echo "<select  name='cityDel' id='cityDel' class='required'><option value=''>Select City</option>";
$model_query="SELECT cityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[cityid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getCity90:
echo "<select  name='city' id='city' class='required' onchange='return getEngName(this.value);'><option value=''>Select City</option>";
$model_query="SELECT cityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[cityid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getCity_led:
echo "<select  name='city' id='city' class='required' onchange='return getArea($link1,this.value);' style='width:150px' ><option value=''>Select City</option>";
$model_query="SELECT newcityid,city FROM city_master where stateid='".$_REQUEST['value']."' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br['0']."'";
if($row['cityid']==$br['0']){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case EngName2:
echo "<select  name='engname' id='engname' class='required' onChange='getAMCdate()'><option value=''>Please Select</option>";
$model_query="select userid,username from user_master where status='A' and designationid='5' and cityid='$_REQUEST[value]' order by username";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[userid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
echo "</select>";
break;

case getCity2:
echo "<select  name='city2' id='city2' class='required'><option value=''>Select City</option>";
$model_query="SELECT cityid,city FROM city_master where stateid='".$_REQUEST['value']."' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row['cityid']==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getCity3:
echo "<select  name='city3' id='city3' class='required'><option value=''>Select City</option>";
$model_query="SELECT cityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[cityid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getCost:
$part_query="SELECT * FROM partcode_master where partcode='$_REQUEST[value]'";
$check1=mysqli_query($link1,$part_query);
$br = mysqli_fetch_array($check1);
echo $br['price'];
break;

case getModelType:
$level_query="SELECT type FROM model_master where model='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
echo $br[type];
break;

// for Location Operations \\
// Get Parts on basis of Product
case getParts:
$tar=$_REQUEST[target];
echo "<select  name='item_id[$tar]' id='item_id[$tar]' onchange='return getField($_REQUEST[target],this.value);' style='width:500px;'><option value=''>Please Select--</option>";
$model_query="SELECT distinct (partid),partname FROM part_master where productid='$_REQUEST[value]' and status='A' order by partname";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[partid]."'>";
echo $br[partname].'-'.$br[partid]."</option>";
}
echo "</select>~".$_REQUEST[target];
break;


//
// Get Parts Based On Available Stock \\ 
case getPartsInStock:
$tar=$_REQUEST[target];
echo "<select  name='item_id[$tar]' id='item_id[$tar]' onchange='return getValueField($_REQUEST[target],this.value);' style='width:500px;'><option value=''>Please Select--</option>";
$model_query="SELECT a.partid, b.partname from wh_inventory a, part_master b where a.w_code='$_SESSION[userid]' and a.partid=b.partid and a.okqty >0 and b.productid='$_REQUEST[value]' and b.status='A' order by partname";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[partid]."'>";
echo $br[partname].'-'.$br[partid]."</option>";
}
echo "</select>~".$_REQUEST[target];
break;

case getTat:
$model_query="SELECT tat_time from activity_master where id='$_REQUEST[value]'";
$check1=mysqli_query($link1,$model_query);
$br = mysqli_fetch_array($check1);
echo $br[0];
break;

case getPlanDate:
$model_query="SELECT activity_name from activity_master where id='$_REQUEST[value]'";
$check1=mysqli_query($link1,$model_query);
$br = mysqli_fetch_array($check1);

if($br[0]=='Standard Check+Charger Installed')
{
$resultdate=date('Y-m-d', strtotime($_REQUEST[actualdate]. ' + 3 day'));	
}
else if($br[0]=='Standard Check+Charger To Be Installed')
{
	$resultdate=date('Y-m-d', strtotime($_REQUEST[actualdate]. ' + 1 day'));	
}
else
{
	$resultdate='';
}
echo $resultdate;
break;

case getCostValue:
$model_query="SELECT purchaseprice,saleprice from  part_master where partid='$_REQUEST[value]'";
$check1=mysqli_query($link1,$model_query);
$br = mysqli_fetch_array($check1);
echo $br[0]."~".$br[1];
break;

case getAvailable:
if($_REQUEST[value2]=="F"){$reqqty="faultyqty";}else {$reqqty="okqty";}
$model_query="SELECT $reqqty FROM wh_inventory  where partid='$_REQUEST[value]' and w_code='$_SESSION[parentcode]'";
$check1=mysqli_query($link1,$model_query);
$br = mysqli_fetch_array($check1);
$model_query2="SELECT saleprice FROM  part_master where partid='$_REQUEST[value]'";
$check2=mysqli_query($link1,$model_query2);
$br2 = mysqli_fetch_array($check2);
echo $br[0]."~".$br2[0];
break;


case getStockValue:
if($_REQUEST[value2]=="F"){$reqqty="faultyqty";} else if($_REQUEST[value2]=="M"){$reqqty="missingqty";} else if($_REQUEST[value2]=="B"){$reqqty="brokenqty";} else {$reqqty="okqty";}
$model_query="SELECT $reqqty FROM wh_inventory  where partid='$_REQUEST[value]' and w_code='$_SESSION[parentcode]'";
$check1=mysqli_query($link1,$model_query);
$br = mysqli_fetch_array($check1);
echo $br[0];
break;

/// Get Available Engg \\\
case getAvailableEng:
if($_REQUEST[value3]=="F"){$reqqty="faultyqty";} else {$reqqty="okqty";}
$model_query="SELECT $reqqty FROM wh_inventory where partid='$_REQUEST[value]' and w_code='$_REQUEST[value2]'";
$check1=mysqli_query($link1,$model_query);
$br = mysqli_fetch_array($check1);
$model_query2="SELECT saleprice FROM  part_master where partid='$_REQUEST[value]'";
$check2=mysqli_query($link1,$model_query2);
$br2 = mysqli_fetch_array($check2);
echo $br[0]."~".$br2[0];
break;

/// Get Engineer \\\
case getEngineer:
echo "<select  name='engineer' id='engineer' class='required'><option value=''>--Select Engineer--</option>";
$model_query="SELECT userid,username FROM user_master where designationid='5' and locationid='$_REQUEST[value]' order by username";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($_REQUEST[engineer]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
echo "</select>";
break;
///// get RESPONSE TAT and RESOLUTION TAT / /////////

case getTatDetail:
$model_query="SELECT stateid FROM  state_master where state='$_REQUEST[state]'";
$check1=mysqli_query($link1,$model_query);
$br = mysqli_fetch_array($check1);
//echo $br['stateid'];
$level_query="SELECT response_tat,resolution_tat FROM city_master where stateid='$br[stateid]' and city='$_REQUEST[city]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
$cat_his=mysqli_query($link1,"select * from warranty_data_battery_rep where (serial_no='$_REQUEST[value]' or serial_no_new='$_REQUEST[value]') order by sno desc")or die(mysqli_error($link1));
$get_oldserial=mysqli_fetch_array($cat_his);
echo $br['response_tat']."^".$br['resolution_tat']."^".$get_oldserial['serial_no'];
break; 

/// get AMC END DATE \\\
case getAMCend:
$value1=$_REQUEST[value1];
$value2=$_REQUEST[value2];
if($value1 && $value2){
$dateOneMonthAdded = strtotime(date("Y-m-d", strtotime($value2)) . "+$value1 month");
$amc_end=date('Y-m-d', $dateOneMonthAdded);
} else {
$amc_end='';
}
echo $amc_end;
break;
/// get Preventive Maintainance Date \\\
case getAMCdate:
$value1=4;
//$value1=$_REQUEST[value1];
$value2=$_REQUEST[value2];
$dateOneMonthAdded = strtotime(date("Y-m-d", strtotime($value2)) . "+4 month");
$amc_end1=date('Y-m-d', $dateOneMonthAdded);

$dateOneMonthAdded = strtotime(date("Y-m-d", strtotime($value2)) . "+8 month");
$amc_end2=date('Y-m-d', $dateOneMonthAdded);

$dateOneMonthAdded = strtotime(date("Y-m-d", strtotime($value2)) . "+12 month");
$amc_end3=date('Y-m-d', $dateOneMonthAdded);

$amcend=$amc_end1."~".$amc_end2."~".$amc_end3;
echo $amcend;
break;
////////////// State and city of Distributor Master as per SAP Code \\\\\\\\\\\\\\\\			
case state_city_dis:
$level_query="SELECT stateid,cityid,distributorname FROM distributor_master where distributorcode='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
$state1=mysqli_fetch_array(mysqli_query($link1,"select state from state_master where stateid='$br[stateid]'"));
$city=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid='$br[cityid]'"));
if($state1>0)
{  $st_data=$state1['state'];
}else{
	$st_data=$br['stateid'];
}
if($city>0)
{  $ct_data=$city['city'];
}else{
	$ct_data=$br['cityid'];
}	

echo $st_data."^".$ct_data."^".$br['distributorname'];
//echo $br['stateid']."^".$br['cityid']."^".$br['distributorname'];
break;
////////////// Warranty months and used months of serial no. \\\\\\\\\\\\\\\\			
case chkdiff_date:
$level_query="SELECT start_date,end_date FROM distributor_master where distributorcode='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
echo $br['stateid']."^".$br['cityid'];
break;

////get warranty days and months used/////////
case get_warranty_details:
$today=date("Y-m-d");

//echo "select start_date,end_date from warranty_data_battery_old where serial_no='$_REQUEST[value]'";
$cat_rep=mysqli_query($link1,"select start_date,end_date from warranty_data_battery where serial_no='$_REQUEST[value]' order by sno desc") or die(mysqli_error($link1));
if(mysqli_num_rows($cat_rep)>0){
	  $rowrep=mysqli_fetch_array($cat_rep);
	  $start_date=$rowrep['start_date'];
	  $end_date=$rowrep['end_date'];
	  $warr_days= monthDifference($start_date,$end_date);
	  $month_days= monthDifference($start_date,$today);
			}else  
			{// echo "select start_date,end_date from warranty_data_battery where serial_no='$_REQUEST[value]'";
	  $cat_call=mysqli_query($link1,"select start_date,end_date from warranty_data_battery_equal where serial_no='$_REQUEST[value]' order by sno desc")or die(mysqli_error($link1));
	  if (mysqli_num_rows($cat_call)>0){
	      $rowcat=mysqli_fetch_array($cat_call);
		   $start_date=$rowcat['start_date'];
	       $end_date=$rowcat['end_date'];
	       $warr_days= monthDifference($start_date,$end_date);
		   $month_days= monthDifference($start_date,$today);
	      
		}
        /*else{
			//echo "select start_date,end_date from warranty_data_battery_equal where serial_no='$_REQUEST[value]'";
	 	    $cat_call2=mysqli_query($link1,"select start_date,end_date from warranty_data_battery_equal where serial_no='$_REQUEST[value]' order by sno desc")or die(mysqli_error($link1));
		    if (mysqli_num_rows($cat_call2)>0){ 
			//echo"hello";
		     $rowcat=mysqli_fetch_array($cat_call2);
			 echo $rowrep['start_date'];
			 echo $rowrep['end_date'];
			 $start_date=$rowrep['start_date'];
	         $end_date=$rowrep['end_date'];
	         $warr_days= monthDifference($start_date,$end_date);
			 $month_days= monthDifference($start_date,$today);
			}
	        }*/
			}

			echo $warr_days."^".$month_days."^".$_REQUEST['ind']."^".$job_list['job_no'];
			break;
////end of warranty months and month used//////

////// get all complaints no///////////////
case get_job_no:
$tar=$_REQUEST[ind];
echo "<select  name='complaint_no[$tar]' id='complaint_no[$tar]' class='required' onchange='get_job_date(this.value,$tar);get_model(this.value,$tar)' style='width:95px'><option value=''>--Please Select--</option>";
$model_query="SELECT job_no FROM complaints_master where serial_no='$_REQUEST[value]'";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
echo  ">";
echo $br[0]."</option>";
}
echo "</select>"."^".$_REQUEST['ind'];
break;
////end of get all complaints no////////

case getJobDate:
$level_query="SELECT open_date,warranty_status,customer_id,modelid,engg_assign FROM complaints_master where job_no='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
$sql_cust=mysqli_query($link1,"select customer_name,mobile,stateid,cityid from customer_master where id='$br[customer_id]'") or die(mysqli_error($link1));
$row_cust=mysqli_fetch_assoc($sql_cust);
$cityid=ltrim($row_cust[cityid], '0');
$eng=getUserId($link1,$br[engg_assign],username);

echo $br['open_date']."^".$_REQUEST['ind']."^".$br['warranty_status']."^".$br['modelid']."^".$row_cust['customer_name']."^".$row_cust['mobile']."^".$row_cust['stateid']."^".$cityid."^".$eng;
break;

case getJobModel:
$tar=$_REQUEST[ind];
$model_query="SELECT modelid FROM complaints_master where job_no='$_REQUEST[value]'";
$check1=mysqli_fetch_array(mysqli_query($link1,$model_query));
$get_model=mysqli_query($link1,"select model from  model_master where modelcode='$check1[modelid]'");
$br = mysqli_fetch_array($get_model);
echo $br[0]."^".$_REQUEST['ind']."^".$check1[0];
break;

case jobNoFormat:
$today_y = date("Y");
$today_m = date("F"); 
$result_code=mysqli_query($link1,"select max(cnt) as a from battery_data_handling  where location_name='$_REQUEST[value]'");
$arr_result2=mysqli_fetch_array($result_code);
$code_id=$arr_result2[a]+1;
$y_query=mysqli_query($link1,"Select * from year_code_master where year='$today_y'");
$row_y=mysqli_fetch_array($y_query);
$m_code=mysqli_query($link1,"Select * from month_code_master where month='$today_m'");
$row_m=mysqli_fetch_array($m_code);
$myStr=$_REQUEST[value];
$result =substr($myStr,0, 3);
$pad=str_pad($code_id,3,"0",STR_PAD_LEFT);
$jobno=$myStr.$row_y[code].$row_m[code].$pad;
echo $jobno;

case getCCT:
$level_query="SELECT cct_code FROM eng_area_map where eng_id='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$br = mysqli_fetch_array($check2);
echo $br['cct_code'];
break;

case getArea_id:
$city=ltrim($_REQUEST[value],'0');
echo "<select  name='area_nm' id='area_nm'  ><option value=''>--Please Select--</option>";
echo $model_query="SELECT area_id,area_name FROM area_master_new where cityid='$city'";
$check1=mysqli_query($link1,$model_query) or die(mysqli_error($link1));
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[area_id]."'";
echo  ">";
echo $br[area_name]."</option>";
}
echo "</select>";
break;

case getEngArea:
$city=ltrim($_REQUEST[value],'0');
echo "<select  name='eng_area' id='eng_area' style='width:150px;'  ><option value=''>--Please Select--</option>";
echo $model_query="SELECT id,area_name,eng_code FROM engg_area where cityid='$city' and eng_code!='' and status='A' order by area_name asc";
$check1=mysqli_query($link1,$model_query) or die(mysqli_error($link1));
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[id]."'";
if($arr_usr[engarea]==$br[id]){ echo 'selected';}
echo  ">";
echo $br[area_name].'/'.$engname=getUserId($link1,$br[eng_code],"username");"</option>";
}
echo "</select>";
break;



case getArea_id_led:
echo "<select  name='area_nm' id='area_nm'  style='width:150px'><option value=''>--Please Select--</option>";
$model_query="SELECT area_id,area_name FROM area_master where newcityid='$_REQUEST[value]' order by area_name";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[area_id]."'";
echo  ">";
echo $br[area_name]."</option>";
}
echo "</select>";
break;

//// Assign Engg \\\\
case getEngAssign_led:
$usr="update led_query_master set assign_exec='$_REQUEST[value]', status='2' where id='$_REQUEST[target]'";
$res_add=mysqli_query($link1,$usr) or die(mysqli_error($link1));
$assign_to=getUserId($_REQUEST[value],username);
storeTracationLed("$_REQUEST[value3]","Awaiting Engg Visit","Pending",$_SESSION[userid],$assign_to,"","");
//echo $_REQUEST['value2']."^".$_REQUEST['target']."^".$_REQUEST['value4']."^".$_REQUEST['value6']."^".$_REQUEST['value7']."^".$_REQUEST['value8']."^".$_REQUEST['value9']."^".$_REQUEST['value10']."^".$_REQUEST['value11']."^".$_REQUEST['value12'];
echo $_REQUEST['value']."^".$_REQUEST['value2']."^".$_REQUEST['value3']."^".$_REQUEST['target']."^".$_REQUEST['value4']."^".$_REQUEST['value6']."^".$_REQUEST['value7'];
break;

case getEngReAssign_led:
echo $today=date('Y-m-d');

$today_time1=date("H:i:s");
//echo "select assign_exec from led_query_master where id='$_REQUEST[target]'";
$row=mysqli_fetch_array(mysqli_query($link1,"select assign_exec,job_no from led_query_master where id='$_REQUEST[target]'"));
//echo "update led_query_master set last_exec='$row[assign_exec]',assign_exec='$_REQUEST[value]', status='3',exec_assign_date='$today',exec_assign_time='$today_time1' where id='$_REQUEST[target]'";
$usr="update led_query_master set last_exec='$row[assign_exec]',assign_exec='$_REQUEST[value]', status='2',exec_reassign_date='$today',exec_reassign_time='$today_time1' where id='$_REQUEST[target]'";
$res_add=mysqli_query($link1,$usr) or die(mysqli_error($link1));
$assign_to=getUserId($_REQUEST[value],username);
storeTracationLed("$row[job_no]","Awaiting Engg Visit","Assigned",$_SESSION[userid],$assign_to,"","");
//echo $_REQUEST['value2']."^".$_REQUEST['target']."^".$_REQUEST['value4']."^".$_REQUEST['value6']."^".$_REQUEST['value7']."^".$_REQUEST['value8']."^".$_REQUEST['value9']."^".$_REQUEST['value10']."^".$_REQUEST['value11']."^".$_REQUEST['value12'];
echo $_REQUEST['value2']."^".$_REQUEST['target']."^".$_REQUEST['value4']."^".$_REQUEST['value6']."^".$_REQUEST['value7'];
break;

case chkledCustomerData:
$level_query="SELECT * FROM led_customer_master where mobile='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
if(mysqli_num_rows($check2)>0){
$br = mysqli_fetch_array($check2);
echo $br['customer_name']."^".$br['customer_id']."^".$br['type']."^".$br['email']."^".$br['address1']."^".$br['address2']."^".$br['stateid']."^".$br['cityid']."^".$br['areaid']."^".$br['landmark']."^".$br['pincode']."^".$br['prefix']."^".$br['phone']."^".$br['id']."^".$br['firm_name']."^".$br['countryid']."^".$br['alt_mobile']."^".$br['alt_mobile_sec'];
}
else{
	echo $_REQUEST[name]."^"."^"."^"."^"."^"."^"."^"."^"."^"."^"."^".$_REQUEST[prefix]."^"."^";
}
break;

case getmodel_led:
echo "<select  name='model' id='model'  style='width:200px'><option value=''>--Please Select--</option>";
$level_query= "select model,modelcode from model_master where modeltype='$_REQUEST[value]'";
$check1=mysqli_query($link1,$level_query);
echo "<option value='others'>Others</option>";
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[modelcode]."'";
echo  ">";
echo $br[model]."</option>";

}
echo "</select>";
break;

case getpart_led:
echo "<select  name='part' id='part' style='width:200px'><option value=''>--Please Select--</option>";
$level_query= "select partcode,partname from part_master  where productid='$_REQUEST[value]'";
$check1=mysqli_query($link1,$level_query);
echo "<option value='others'>Others</option>";
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[partcode]."'";
echo  ">";
echo $br[partname]."</option>";

}
echo "</select>";
break;

case getCity_n:
echo "<select  name='city_a' id='city_a' class='required'  ><option value=''>Select City</option>";
$model_query="SELECT cityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[cityid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getCity_led2:
echo "<select  name='city' id='city' class='required' onchange='return getArea($link1,this.value);' style='width:200px' ><option value=''>Select City</option>";
$model_query="SELECT newcityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row2[cityid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getCityBattery:
echo "<select  name='city[$_REQUEST[ind]]' id='city[$_REQUEST[ind]]' class='required'  style='width:150px' ><option value=''>Select City</option>";
$model_query="SELECT newcityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row2[cityid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}

echo "</select>"."^".$_REQUEST['ind'];
break;

case Distancecost:
if($_REQUEST[value]=='CAR CNG' ||$_REQUEST[value]=='CAR PETROL' || $_REQUEST[value]=='CAR DIESEL' ||  $_REQUEST[value]=='BIKE' ||  $_REQUEST[value]=='SCOOTER'){
 $level_query="SELECT per_km_rate FROM convience_master where vehicle_type='$_REQUEST[value]' and effect_date<='$_REQUEST[value1]'" ;
 $level2_query="SELECT per_km_rate FROM convience_history where vehicle_type='$_REQUEST[value]' and effect_date<='$_REQUEST[value1]'" ;
 $check1=mysqli_query($link1,$level_query);
$check2=mysqli_query($link1,$level2_query);
if(mysqli_num_rows($check1)>0){
$br = mysqli_fetch_array($check1);
}elseif(mysqli_num_rows($check2)>0){
$br=mysqli_fetch_array($check2);
}
echo $br['per_km_rate'];
}
break;
case getPartyInfo:
$str="";
$rs=mysqli_query($link1,"select area_name,id,cityid  from engg_area  where id='$_REQUEST[value1]'")or die(mysqli_error($link1));
     $br=mysqli_fetch_array($rs);
	 $city_ar=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid like '%$br[cityid]%'"));
  $str.=$br[0].",".$br[1].",".$city_ar[0];
 echo $str;

break;
case getHotelInfo:
$str="";
$rs=mysqli_query($link1,"select hotel_name,id,hotel_city  from hotel_master  where id='$_REQUEST[value1]'")or die(mysqli_error($link1));
     $br=mysqli_fetch_array($rs);
	 $city_ar=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid='$br[hotel_city]'"));
  $str.=$br[0].",".$br[1].",".$city_ar[0];
 echo $str;

break;
case getAreaInfo:
$str="";
$rs=mysqli_query($link1,"select area_name,area_id,newcityid,stateid  from area_master  where area_id='$_REQUEST[value1]'")or die(mysqli_error($link1));
     $br=mysqli_fetch_array($rs);
	 $city_ar=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid='$br[newcityid]'"));
	 $state_ar=mysqli_fetch_array(mysqli_query($link1,"select state from city_master where stateid='$br[stateid]'"));
  $str.=$br[0].",".$br[1].",".$city_ar[0].",".$state_ar[0];
 echo $str;

break;
case getDISTInfo:
$str="";
$rs=mysqli_query($link1,"select distributorname,distributorid,cityid  from distributor_master  where distributorid='$_REQUEST[value1]'")or die(mysqli_error($link1));
     $br=mysqli_fetch_array($rs);
	 $city_ar=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid='$br[cityid]'"));
  $str.=$br[0].",".$br[1].",".$city_ar[0];
 echo $str;

break;
case getLeadCusInfo:
$str="";
$rs=mysqli_query($link1,"select customer_name,id,cityid  from led_customer_master  where id='$_REQUEST[value1]'")or die(mysqli_error($link1));
     $br=mysqli_fetch_array($rs);
	 $city_ar=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid='$br[cityid]'"));
  $str.=$br[0].",".$br[1].",".$city_ar[0];
 echo $str;

break;
case getVendorInfo:
$str="";
$rs=mysqli_query($link1,"select name,partyid,cityid  from vender_master  where partyid='$_REQUEST[value1]'")or die(mysqli_error($link1));
     $br=mysqli_fetch_array($rs);
	 $city_ar=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid='$br[cityid]'"));
  $str.=$br[0].",".$br[1].",".$city_ar[0];
 echo $str;

break;
case getSourceInfo:
$str="";
$rs=mysqli_query($link1,"select id,sname  from source_master  where id='$_REQUEST[value1]'")or die(mysqli_error($link1));
     $br=mysqli_fetch_array($rs);
	 //$city_ar=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid='$br[hotel_city]'"));
  $str.=$br[0].",".$br[1];
 echo $str;

break;


case getCOMPANYInfo:
$str="";
$rs=mysqli_query($link1,"select companyname,companyid,companycode  from company_master  where companyid='$_REQUEST[value1]'")or die(mysqli_error($link1));
     $br=mysqli_fetch_array($rs);
	 //$city_ar=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid='$br[hotel_city]'"));
  $str.=$br[0].",".$br[1].",".$city_ar[0];
 echo $str;

break;


case getMODELInfo:
$str="";
$rs=mysqli_query($link1,"select model,modelid,modelcode  from model_master  where modelcode='$_REQUEST[value1]'");
     $br=mysqli_fetch_array($rs);
	 
  $str.=$br[0].",".$br[1].",".$br[2];
 echo $str;

break;


case getDistributorInfo:
$str="";
//echo "select distributorname,distributorid,cityid  from distributor_master  where distributorid='$_REQUEST[value]'";
$rs=mysqli_query($link1,"select distributorname,distributorid,cityid,address1,address2,phone,mobile,stateid,distributorcode  from distributor_master  where distributorid='$_REQUEST[value]'")or die(mysqli_error($link1));
     $br=mysqli_fetch_array($rs);
	 //$city_ar=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid='$br[cityid]'"));
  $str.=$br['distributorname']."^".$br['stateid']."^".$br['cityid']."^".$br['address1'].$br['address2']."^".$br['phone']."^".$br['mobile']."^".$br['distributorid']."^".$br['distributorcode'];
 echo $str;

break;
case getVenderInfo:
$str="";
//echo "select distributorname,distributorid,cityid  from distributor_master  where distributorid='$_REQUEST[value]'";
$rs=mysqli_query($link1,"select name,partyid,cityid,address1,address2,phone,mobile,stateid,sapcode  from vender_master  where partyid='$_REQUEST[value]'")or die(mysqli_error($link1));
     $br=mysqli_fetch_array($rs);
	 //$city_ar=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid='$br[cityid]'"));
  $str.=$br['name']."^".$br['stateid']."^".$br['cityid']."^".$br['address1'].$br['address2']."^".$br['phone']."^".$br['mobile']."^".$br['partyid']."^".$br['sapcode'];
 echo $str;

break;
case getDept_name:
$level_query="SELECT dept_id FROM lead_department_mapping where eng_id='$_REQUEST[value]' and status='A'";
$check2=mysqli_fetch_array(mysqli_query($link1,$level_query));
$getDept_nm=mysqli_query($link1,"select dname from lead_department where id='$check2[dept_id]'");
$str=mysqli_fetch_array($getDept_nm);
$exe_mobile=mysqli_query($link1,"select username,mobile from user_master where userid='$_REQUEST[value]'");
$get_mobileno=mysqli_fetch_array($exe_mobile);

echo $str[dname]."^".$get_mobileno['mobile']."^".$get_mobileno['username'];
break;

case gettend_AH:
$level_query="SELECT segment_ah FROM ta_segment_master where segment_id='$_REQUEST[value]' and status='A'";
$check2=mysqli_fetch_array(mysqli_query($link1,$level_query));
echo $check2['segment_ah']."~".$_REQUEST['ind'];
break;

case getAH_warr:
$warr_array=array();
$ind=$_REQUEST[ind];
$i = 0;
$level_query=mysqli_query($link1,"SELECT segment_ah,warranty1,warranty2 FROM ta_segment_master where segment_id='$_REQUEST[value]' and status='A'");
while ($check2 = mysqli_fetch_assoc($level_query))
{
    $warr_array[$i]['warranty1'] = $check2['warranty1'];
    $warr_array[$i]['warranty2'] = $check2['warranty2'];
    $i++;
	
}

echo "<select name='warranty[$ind]' id='warranty[$ind]' class='form-control' required ><option value=''>--None</option>";
echo  " <option value=".$warr_array[0]['warranty1'].">".$warr_array[0]['warranty1']."</option>";
echo  " <option value=".$warr_array[0]['warranty2'].">".$warr_array[0]['warranty2']."</option>";
echo "</select>"."~"."$ind";

break;

case getCity_tender:
echo "<select  name='city' id='city'  class='form-control' ><option value=''>Select City</option>";
$model_query="SELECT newcityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[cityid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;

case getCity_matrix:
echo "<select  name='city' id='city'  class='form-control' ><option value=''>Select City</option>";
$model_query="SELECT newcityid,city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[city]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}

echo "</select>";
break;

case getBlockserial:
//echo "select status from block_serial_no where serial_no='$_REQUEST[value]'";
$block_imei=mysqli_query($link1,"select status,remark from block_serial_no where serial_no='$_REQUEST[value]'");
if(mysqli_num_rows($block_imei)>0){
	$row=mysqli_fetch_array($block_imei);
	$block_status= $row['status']."^".$row['remark'];
}
else{
//echo "select job_no from complaints_master where serial_no='$_REQUEST[value]' and status!='6'"
	$block_job=mysqli_query($link1,"select job_no from complaints_master where serial_no='$_REQUEST[value]' and status!='6'");
	if(mysqli_num_rows($block_job)>0){
	$row=mysqli_fetch_array($block_job);
	$block_status="N"."^"."$row[job_no]";
}else {
	$block_status="N"."^"."";
	}
}
echo $block_status;
break;

case gettarget_User:
echo "<select  name='user_name' id='user_name' class='required' style='width:300px'  onchange='get_distributor(this.value);'><option value=''>Please Select</option>";
echo $model_query="select userid,usercode,username from user_master where status='A' and (designationid='15' or designationid='16' or designationid='29')  and stateid='$_REQUEST[value]' order by username";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[1]."'";
if($row[userid]==$br[1]){ echo "selected";}
echo  ">";
echo $br[2]."</option>";
}
echo "</select>";
break;

case gettarget_User2:
echo "<select  name='user_name' id='user_name' class='required' style='width:300px' ><option value=''>Please Select</option>";
echo $model_query="select userid,usercode,username from user_master where status='A' and (designationid='15' or designationid='16' or designationid='29')  and stateid='$_REQUEST[value]' order by username";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[1]."'";
if($row[userid]==$br[1]){ echo "selected";}
echo  ">";
echo $br[2]."</option>";
}
echo "</select>";
break;

case gettarget_User3:
$user_arr=array();
echo "<select  name='user_name' id='user_name' class='required' style='width:300px' onchange='fill_userid(this.value)' ><option value=''>Please Select</option>";
 $user_data=mysqli_query($link1,"select userid from mapped_bm_master where status='Y' and user_stateid='$_REQUEST[value]' and mapped_code='$_SESSION[userid]' order by userid");
if(mysqli_num_rows($user_data)>0){
	while($user_in=mysqli_fetch_array($user_data)){
		$user_arr[]=$user_in['userid'];
	}
	foreach($user_arr as &$value){
   $value = "'$value'";
}
	$user_array=implode(",",$user_arr);
	
}
$model_query="select userid,usercode,username from user_master where status='A' and usercode in($user_array) order by username";

$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[1]."'";
if($_POST[user_name]==$br[1]){ echo "selected";}
echo  ">";
echo $br[2]."</option>";
}
echo "</select>";
break;

case gettarget_User4:
$user_arr=array();
echo "<select  name='user_name' id='user_name' class='required' style='width:300px' onchange='fill_userid(this.value)' ><option value=''>Please Select</option>";
 $user_data=mysqli_query($link1,"select userid from mapped_bm_master where status='Y' and user_stateid='$_REQUEST[value]' and mapped_code='$_SESSION[userid]' order by userid");
if(mysqli_num_rows($user_data)>0){
	while($user_in=mysqli_fetch_array($user_data)){
		$user_arr[]=$user_in['userid'];
	}
	foreach($user_arr as &$value){
   $value = "'$value'";
}
	$user_array=implode(",",$user_arr);
	
}
 $model_query="select userid,usercode,username from user_master where status='A' and usercode in($user_array) order by username";

$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[1]."'";
if($_POST['user_name']==$br[1]){ echo "selected";}
echo  ">";
echo $br[2]."</option>";
}
echo "</select>";
break;

case gettarget_User5:
$user_arr=array();
echo "<select  name='user_name' id='user_name' class='required' style='width:300px' onchange='get_distributor(this.value)' ><option value=''>Please Select</option>";
 $user_data=mysqli_query($link1,"select userid from mapped_bm_master where status='Y' and user_stateid='$_REQUEST[value]' and mapped_code='$_SESSION[userid]' order by userid");
if(mysqli_num_rows($user_data)>0){
	while($user_in=mysqli_fetch_array($user_data)){
		$user_arr[]=$user_in['userid'];
	}
	foreach($user_arr as &$value){
   $value = "'$value'";
}
	$user_array=implode(",",$user_arr);
	
}
$model_query="select userid,usercode,username from user_master where status='A' and usercode in($user_array) order by username";

$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[1]."'";
if($_POST[user_name]==$br[1]){ echo "selected";}
echo  ">";
echo $br[2]."</option>";
}
echo "</select>";
break;

case gettarget_User6:
echo "<select  name='user_name' id='user_name' class='required' style='width:300px'  onchange='open_tab(this.value);get_distributor(this.value);'><option value=''>Please Select</option>";
echo $model_query="select userid,usercode,username from user_master where status='A' and (designationid='15' or designationid='16' or designationid='29')  and stateid='$_REQUEST[value]' order by username";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[1]."'";
if($row[userid]==$br[1]){ echo "selected";}
echo  ">";
echo $br[2]."</option>";
}
echo "</select>";
break;
case gettarget_Distri:
echo "<select  name='party_name' id='party_name' class='required' style='width:300px'><option value=''>Please Select</option>";
echo "select uid from mapped_user where status='Y' and mapped_code='$_REQUEST[value]' order by uid";
$model_query=mysqli_query($link1,"select uid from mapped_user where status='Y' and mapped_code='$_REQUEST[value]' order by uid") or die("err1".mysqli_error($link1));
echo $a=mysqli_num_rows($model_query);
if(mysqli_num_rows($model_query)>0){while($get_uid=mysqli_fetch_array($model_query)){
echo $get_name="select username,usercode from user_master where usercode='$get_uid[uid]'";
$br=mysqli_fetch_array(mysqli_query($link1,$get_name)) or die("erer2".mysqli_error($link1));
//echo "<option value='".$br[1]."'>".$br[0]."</option>";
  echo "<option value='$br[1]'>$br[0]</option>";

}}
echo "</select>";
break;

case gettarget_Distrinew:
echo "<select  name='party_name2' id='party_name2' class='required' style='width:300px'><option value=''>Please Select</option>";
echo "select uid from mapped_user where status='Y' and mapped_code='$_REQUEST[value]' order by uid";
$model_query=mysqli_query($link1,"select uid from mapped_user where status='Y' and mapped_code='$_REQUEST[value]' order by uid") or die("err1".mysqli_error($link1));
echo $a=mysqli_num_rows($model_query);
if(mysqli_num_rows($model_query)>0){while($get_uid=mysqli_fetch_array($model_query)){
echo $get_name="select username,usercode from user_master where usercode='$get_uid[uid]'";
$br=mysqli_fetch_array(mysqli_query($link1,$get_name)) or die("erer2".mysqli_error($link1));
//echo "<option value='".$br[1]."'>".$br[0]."</option>";
  echo "<option value='$br[1]'>$br[0]</option>";

}}
echo "</select>";
break;

case get_battery_distributor:
echo "<select  name='party_sap' id='party_sap'  onChange='get_sap_code(this.value)'  style='width:200px'><option value=''>Please Select</option>";
$model_query="Select distributorcode from distributor_master where status='active' and stateid='$_REQUEST[value]' order by distributorcode";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[distributorcode]."'";
echo  ">";
echo $br[distributorcode]."</option>";
}
echo "</select>"."^".$_REQUEST[value];
break;

//testng//
case get_battery_distributor_test:
echo "<input list='party_name' name='party_name' onChange='get_sap_code_test(this.value)' style='width:200px'>
  <datalist id='party_name'>";
$model_query="Select distributorcode,distributorname from distributor_master where status='active' and stateid='$_REQUEST[value]' order by distributorcode";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[distributorname]."-".$br[distributorcode]."'";
echo  ">";
echo $br[distributorname]."</option>";
}
echo "</datalist>"."^".$_REQUEST[value];
break;
//

//testng//
case get_battery_eng:
echo "<select name='eng_name[$_REQUEST[ind1]]' id='eng_name[$_REQUEST[ind1]]' style='width:200px'>";
echo "<option value=''>Please Select</option>";
$model_query="Select userid,username from user_master where status='A' and stateid='$_REQUEST[value]' and designationid='5' order by username";
$check1=mysqli_query($link1,$model_query) or die(mysqli_error($link1));
while($br = mysqli_fetch_array($check1)){
	
echo "<option value='".$br[userid]."'";
echo  ">";
echo $br[username]."</option>";
}
echo "</select>"."^".$_REQUEST[value];
break;
//

case get_battery_location:
echo "Location:"."<select  name='location_id' id='location_id'  onChange='job_no_format(this.value)'  style='width:200px'><option value=''>Please Select</option>";
$model_query="Select locationcode,locationname from location_master where status='A' and stateid='$_REQUEST[value]'";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
echo  ">";
echo $br[1]."</option>";
}
echo "</select>";
break;

case get_battery_location1:
echo "<select  name='location_id' id='location_id'  style='width:200px'><option value=''>Please Select</option>";
$model_query="Select locationcode,locationname from location_master where status='A' and stateid='$_REQUEST[value]'";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
echo  ">";
echo $br[1]."</option>";
}
echo "</select>";
break;

case first_serialchk:
$first=mysqli_query($link1,"select * from complaints_master_battery where serial_no='$_REQUEST[value]'");
if(mysqli_num_rows($first)>0){
	echo "Serial Exist"."^".$_REQUEST[index]."^".$_REQUEST[value];
}else{
	echo "Not Exist"."^".$_REQUEST[index]."^".$_REQUEST[value];
}


case getusername:
$user_nm=mysqli_query($link1,"select * from user_master where sapcode='$_REQUEST[value]'");
$name=mysqli_fetch_array($user_nm);
echo $name['username'];
break;

case getDLuser:
$user_nm=mysqli_query($link1,"select * from user_master where sapcode='$_REQUEST[value]'");
$name=mysqli_fetch_array($user_nm);
echo $name['username']."^".$name['cityid']."^".$name['stateid']."^".$name['address1']."^".$name['mobile'];
break;

case getUserData:
$user_nm=mysqli_query($link1,"select * from user_master where sapcode='$_REQUEST[value]'");
$name=mysqli_fetch_array($user_nm);
$ho_name=mysqli_fetch_array(mysqli_query($link1,"select username from user_master where usercode='$name[ho_cordinatorid]'"));
echo $name['username']."^".$name['ho_cordinatorid']."^".$ho_name['username'];
break;

case GetTASKRow:
$date = isset($_GET['createdate']) ? $_GET['createdate'] : date('Y-m-d');
$next_date = date('Y-m-d', strtotime($date .' +1 day'));
$dd= date('D', strtotime($next_date));
$xx=$_REQUEST[xx]+1;
echo "<tr width='58%' style='border:groove'>";
echo "<td>"."</td>";
echo "<td>" ."<input type='text' name='taskdate$xx;' id='taskdate$xx' value='$next_date' readonly='readonly'  style='background-color:#DADDC1'/>"."</td>";
echo "<td>" ."<input type='text' name='taskday$xx' id='taskday$xx' value='$dd' readonly='readonly' style='background-color:#DADDC1'/>". "</td>";
echo "<td>"."<input type='text' name='schedule$xx' id='schedule$xx'  value='$day[$dd]' readonly='readonly' style='width:100px; background-color:#F1D1E8'/>". "</td>";
echo "<td>"."<input type='checkbox'  name='task_done$xx' id='task_done$xx' value='Y' if (in_array($x,$new_array)){echo 'checked';} onclick='show_time(this.value,$xx);'/>"."</td>";
echo "<td>"."<input type='text' name='current_time$xx' id='current_time$xx'  value='$curr_time' readonly='readonly' style='display:none; width:100px; background-color:#C0C0C0' />"."</td>";
echo "<td>"."<input type='hidden'  name='datetime.$xx' id='datetime.$xx' value='$today.' '.$curr_time' readonly='readonly'/>"."</td>";
echo "</tr>";
     

break;

case contactperson:
$contact=mysqli_fetch_array(mysqli_query($link1,"select username,userid,designationid,email,mobile from user_master where userid='$_REQUEST[value]'"));
$desig=mysqli_fetch_array(mysqli_query($link1,"select dname from designation_master where id='$contact[designationid]'"));
echo  $desig[0]."^".$contact[3]."^".$contact[4];
break;

case getCustomer_typeData:
echo "<select  name='cus_id' id='cus_id'  style='width:250px'><option value=''>All</option>";
$model_query="select id,customer_id from led_customer_master where customer_id!='' and type='$_REQUEST[value]' order by id";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
echo  ">";
echo $br[1]."</option>";
}
echo "</select>";

break;
case tender_opendel:
$open=mysqli_fetch_array(mysqli_query($link1,"select tid from ta_tender_opening_data where id='$_REQUEST[value]'"));
$del_tid=mysqli_query($link1,"update ta_tender_opening_data set del_tid='$open[tid]' ,tid='' where id ='$_REQUEST[value]'");
echo "changed";
break; 

case tender_productdel:
$product=mysqli_fetch_array(mysqli_query($link1,"select tid from ta_tender_product where id='$_REQUEST[value]'"));
$del_tid=mysqli_query($link1,"update ta_tender_product set del_tid='$product[tid]' ,tid='' where id ='$_REQUEST[value]'");
echo "deleted";
break;

case get_serial_model:

$model=mysqli_query($link1,"select model from warranty_data_battery where serial_no='$_REQUEST[value]'");
$mod=mysqli_fetch_array($model);
$name=mysqli_fetch_array(mysqli_query($link1,"select modelcode from model_master where modelcode='$mod[0]'"));
echo $name[0]."^".$_REQUEST[ind];
break;

case getpartdata:
$ind=$_REQUEST[ind];
$part=$_REQUEST[value];

echo "<select  name='item_id[$ind]' id='item_id[$ind]'  style='width:500px'><option value=''>Please Select</option>";

if($part=='Spare'){$table="part_master"; $field="partid,partname,partcode"; $order="partname";}
else if($part=='Tool'){$table="toolkit_master"; $field="toolid,toolname,toolcode";$order="toolname";}
else if($part='Stationary'){$table="stationary_master"; $field="id,name,code";$order="name";}

$part_query="select $field from $table where status='A' order by $order ";
$check1=mysqli_query($link1,$part_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
echo  ">";
echo $br[1]."(".$br[2].")"."</option>";
}
echo "</select>"."~".$_REQUEST[ind];
break;

case getmodel_wp:
$material=mysqli_query($link1,"select material_no from sales_data_upload_new");
if(mysqli_num_rows($material)>0){
	while($row=mysqli_fetch_array($material)){
	 $mat_arr[]=$row['material_no'];
	 }
	 foreach($mat_arr as $value){
   $value = "'$value'";
}
	$mat_array=implode(",",$mat_arr);
}
//print_r($mat_array);

if($_REQUEST[value]!='ALL'){$warranty="and warrantymonth='$_REQUEST[value]'";}else{$warranty="";}
	
//echo "select model,new_modelcode from model_master where new_modelcode in($mat_array) $warranty";
 $model=mysqli_query($link1,"select model,new_modelcode from model_master where new_modelcode in($mat_array) $warranty");
echo "<select  name='model_id[]' id='model_id[]' multiple  style='height:100px'><option value=''>Please Select</option>";
 $model_query="select model,new_modelcode from model_master where new_modelcode in($mat_array) $warranty ";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[new_modelcode]."'";
echo  ">";
echo $br[model]."</option>";
}
echo "</select>";
break;
//get Model //

case getserialmodel:
if($_REQUEST[value]=='9312706767') {
	echo "test"."^"."test1234";
	}else {
 $open_date=$_REQUEST['open_date'];
$today=date("Y-m-d");
$model=mysqli_query($link1,"select model,start_date,end_date from warranty_data_battery where serial_no='$_REQUEST[value]' order by sno desc");
$test1=mysqli_num_rows($model);
$model1=mysqli_query($link1,"select model,start_date,end_date from warranty_data_battery_equal where serial_no='$_REQUEST[value]'");
$test2=mysqli_num_rows($model1);
if($test1!=0){
$mod=mysqli_fetch_assoc($model);
$finalenddate=$mod['end_date'];
if($finalenddate >= $open_date && $open_date!=''){
	$warranty="IN";
	}else {$sql_pro="select productcode from model_master where modelcode='$mod[model]'";
		$rs_pro=mysqli_query($link1,$sql_pro) or die(mysqli_error($link1));
		$row_pro=mysqli_fetch_assoc($rs_pro);
		 
		 $sql_gr="select grace_period from product_master where productcode='$row_pro[productcode]'";
		 $rs_gr=mysqli_query($link1,$sql_gr) or die(mysqli_error($link1));
		 $row_gr=mysqli_fetch_assoc($rs_gr);
		 $grace=$row_gr[grace_period];
		
		$indb*=0;
	
	$wpdate=date('Y-m-d', strtotime("+".$grace." days", strtotime($finalenddate)));
	if($finalenddate>$open_date) {
	$warranty="In GP";
		}else {
			$warranty="OUT";
			}}
$name=mysqli_fetch_array(mysqli_query($link1,"select model from model_master where modelcode='$mod[model]'"));
echo $name['model']."^".$mod['model']."^".$finalenddate."^".$warranty;	
}elseif($test2!=0){
$mod=mysqli_fetch_assoc($model1);
$finalenddate=$mod['end_date'];
if($finalenddate >= $open_date && $open_date!=''){
	$warranty="IN";
	}else {$sql_pro="select productcode from model_master where modelcode='$mod[model]'";
		$rs_pro=mysqli_query($link1,$sql_pro) or die (mysqli_error($link1));
		$row_pro=mysqli_fetch_assoc($rs_pro);
		 
		 $sql_gr="select grace_period from product_master where productcode='$row_pro[productcode]'";
		 $rs_gr=mysqli_query($link1,$sql_gr) or die(mysqli_error($link1));
		 $row_gr=mysqli_fetch_assoc($rs_gr);
		 $grace=$row_gr[grace_period];
		
		$indb*=0;
	
	$wpdate=date('Y-m-d', strtotime("+".$grace." days", strtotime($finalenddate)));
	if($wpdate>$open_date) {
	$warranty="In GP";
		}else {
			$warranty="OUT";
			}}
$name=mysqli_fetch_assoc(mysqli_query($link1,"select model from model_master where modelcode='$mod[model]'"));
echo $name['model']."^".$mod['model']."^".$finalenddate."^".$warranty;
}}
break;


case getamc_date:
 $sql="select amc_duration,amc_start_date,amc_end_date from amc where serial_no='$_REQUEST[value]'";
 $rs=mysqli_query($link1,$sql) or die(mysqli_error($link1));
  if(mysqli_num_rows($rs)>0){
 $row=mysqli_fetch_assoc($rs);
 
 echo $row[amc_duration]."^".$row[amc_start_date]."^".$row[amc_end_date];
 }
 break;
 //install date//
 case getinstall_date:
 $sql="select date_intallation from installation_master where serial_no='$_REQUEST[value]'";
 $rs=mysqli_query($link1,$sql) or die(mysqli_error($link1));
 if(mysqli_num_rows($rs)>0){
 $row=mysqli_fetch_assoc($rs);
 echo $row[date_intallation];
 }
 break;

case getserialmodel_nasaka:
$open_date=$_REQUEST['open_date'];
if($_REQUEST[value]=='9312706868') {
	echo "test"."^"."test1234";
	}else {
$model=mysqli_query($link1,"select model,end_date from warranty_data_wp where serial_no='$_REQUEST[value]'order by sno desc");
$test1=mysqli_num_rows($model);
if($test1>0) {
$mod=mysqli_fetch_array($model);
$finalenddate=$mod['end_date'];


$sql="select date_intallation from installation_master where serial_no='$_REQUEST[value]'";
 $rs=mysqli_query($link1,$sql) or die(mysqli_error($link1));
 if(mysqli_num_rows($rs)>0){
 $row=mysqli_fetch_assoc($rs);
 $finalenddate=$row['date_intallation'];
 }
 
 $sql="select amc_end_date from amc where serial_no='$_REQUEST[value]'";
 $rs=mysqli_query($link1,$sql) or die(mysqli_error($link1));
  if(mysqli_num_rows($rs)>0){
 $row=mysqli_fetch_assoc($rs);
$finalenddate=$row['amc_end_date'];
}
if($open_date>$finalenddate && $open_date!=''){
$warranty="OUT";
}else {
$warranty="IN";	
}
$name=mysqli_fetch_array(mysqli_query($link1,"select model from model_master where modelcode='$mod[0]'"));
echo $name[0]."^".$mod[0]."^".$finalenddate."^".$warranty."^".$open_date;

}}

break;

case getcustomer:

$sql_install="select installation_id from installation_master where customer_mobile='$_REQUEST[value]'";
$rs_ins=mysqli_query($link1,$sql_install) or die(mysqli_error($link1));
if(mysqli_num_rows($rs_ins)>0){
$sql="select * from customer_master where mobile='$_REQUEST[value]'";
$rs=mysqli_query($link1,$sql) or die(mysqli_error($link1));
if(mysqli_num_rows($rs)>0){
$br=mysqli_fetch_assoc($rs);

echo $br['customer_name']."^".$br['customer_id']."^".$br['type']."^".$br['email']."^".$br['address1']."^".$br['address2']."^".$br['stateid']."^".$br['cityid']."^".$br['areaid']."^".$br['landmark']."^".$br['pincode']."^".$br['prefix']."^".$br['phone']."^".$br['id']."^".$br['firm_name']."^".$br['countryid']."^".$br['alt_mobile']."^".$br['alt_mobile_sec'];

}}
break;

case getinstall:
 $sql="select date_intallation,remark,model from installation_master where customer_mobile='$_REQUEST[value]'";
 $rs=mysqli_query($link1,$sql) or die(mysqli_error($link1));
 if(mysqli_num_rows($rs)>0){
 $row=mysqli_fetch_assoc($rs);
$name=mysqli_fetch_array(mysqli_query($link1,"select model from model_master where modelid='$row[model]'")); 
 
 echo $row[date_intallation]."^".$row[remark]."^".$row[model]."^".$name[0];
 
 }

break;

    case getcustomeramc:

            $sql_chk="select job_no from led_query_master where customer_contact='$_REQUEST[value]' and (status!='6' and status!='cancel')";
            $rs_chk=mysqli_query($link1,$sql_chk);
            if(mysqli_num_rows($rs_chk)>0) {
            	$row_chk=mysqli_fetch_assoc($rs_chk);
            	
            	echo $row_chk['job_no']."^"."N";
            	
            	}else{
            $sql="select * from customer_master where mobile='$_REQUEST[value]' order by id desc";
            $rs=mysqli_query($link1,$sql) or die(mysqli_error($link1));
            if(mysqli_num_rows($rs)>0){
                $br=mysqli_fetch_assoc($rs);
                $sql_amc="select amc_end_date,instal_date,serial_no,model_id,amcid,customer_id from amc where customer_id='$br[id]'";
                $rs_amc=mysqli_query($link1,$sql_amc) or die(mysqli_error($link1));
                if(mysqli_num_rows($rs_amc)>0){
               $rowamc=mysqli_fetch_assoc($rs_amc);
               $name=mysqli_fetch_array(mysqli_query($link1,"select model,modelcode from model_master where modelid='$rowamc[model_id]'")); 
               $city=getCityID($br['cityid']);
               $state=getStateId($br['stateid'],'state');
                //$br=mysqli_fetch_assoc($rs);

             echo $br['customer_name']."^".$br['customer_id']."^".$br['type']."^".$br['email']."^".$br['address1']."^".$br['address2']."^".$br['stateid']."^".$br['cityid']."^".$br['areaid']."^".$br['landmark']."^".$br['pincode']."^".$br['prefix']."^".$br['phone']."^".$br['id']."^".$br['firm_name']."^".$br['countryid']."^".$br['alt_mobile']."^".$br['alt_mobile_sec']."^".$name[1]."^".$name[0]."^".$rowamc[amcid]."^".$rowamc[serial_no]."^".$rowamc[product_id]."^".$state."^".$city."^".$rowamc[instal_date]."^".$rowamc[amc_end_date];

            }}else{
            $sql_amc="select amc_end_date,instal_date,serial_no,model_id,amcid,customer_id from amc where contact_no='$_REQUEST[value]'";
                $rs_amc=mysqli_query($link1,$sql_amc) or die(mysqli_error($link1));
                if(mysqli_num_rows($rs_amc)>0){
                	$rowamc=mysqli_fetch_assoc($rs_amc);
                $sql="select * from customer_master where id='$rowamc[customer_id]' order by id desc";	
                $rs=mysqli_query($link1,$sql) or die(mysqli_error($link1));
            if(mysqli_num_rows($rs)>0){
            	$br=mysqli_fetch_assoc($rs);
                $name=mysqli_fetch_array(mysqli_query($link1,"select model,modelcode from model_master where modelid='$rowamc[model_id]'")); 
                $city=getCityID($br['cityid']);
                $state=getStateId($br['stateid'],'state');

                echo $br['customer_name']."^".$br['customer_id']."^".$br['type']."^".$br['email']."^".$br['address1']."^".$br['address2']."^".$br['stateid']."^".$br['cityid']."^".$br['areaid']."^".$br['landmark']."^".$br['pincode']."^".$br['prefix']."^".$br['phone']."^".$br['id']."^".$br['firm_name']."^".$br['countryid']."^".$br['alt_mobile']."^".$br['alt_mobile_sec']."^".$name[1]."^".$name[0]."^".$rowamc[amcid]."^".$rowamc[serial_no]."^".$rowamc[product_id]."^".$state."^".$city."^".$rowamc[instal_date]."^".$rowamc[amc_end_date];
            
            
            }}}}
        break;

    case getinstalldata:
    
    
   $sql_chk="select job_no from led_query_master where customer_contact='$_REQUEST[value]' and (status!='6' and status!='cancel')";
            $rs_chk=mysqli_query($link1,$sql_chk);
            if(mysqli_num_rows($rs_chk)>0) {
            	$row_chk=mysqli_fetch_assoc($rs_chk);
            	
            	echo $row_chk['job_no']."^"."N";
            	
            	} else{
    
    
       $sql="select * from customer_master where mobile='$_REQUEST[value]'";
            $rs=mysqli_query($link1,$sql) or die(mysqli_error($link1));
            if(mysqli_num_rows($rs)>0){
                $br=mysqli_fetch_assoc($rs);
                $sql_inst="select serial_no,customer_id,product_name,date_intallation,remark,model,installation_id,installation_card_date,mfd_expiry_date from installation_master where customer_id='$br[id]'";
                $rs_inst=mysqli_query($link1,$sql_inst) or die(mysqli_error($link1));
                if(mysqli_num_rows($rs_inst)>0){
                $row=mysqli_fetch_assoc($rs_inst);
                $name=mysqli_fetch_array(mysqli_query($link1,"select model,modelcode from model_master where modelid='$row[model]'")); 
                $city=getCityID($br['cityid']);
                $state=getStateId($br['stateid'],'state');

                echo $br['customer_name']."^".$br['customer_id']."^".$br['type']."^".$br['email']."^".$br['address1']."^".$br['address2']."^".$br['stateid']."^".$br['cityid']."^".$br['areaid']."^".$br['landmark']."^".$br['pincode']."^".$br['prefix']."^".$br['phone']."^".$br['id']."^".$br['firm_name']."^".$br['countryid']."^".$br['alt_mobile']."^".$br['alt_mobile_sec']."^".$row[date_intallation]."^".$row[remark]."^".$name[1]."^".$name[0]."^".$row[installation_id]."^".$row[serial_no]."^".$row[product_name]."^".$state."^".$city."^".$row[mfd_expiry_date]."^".$row[installation_card_date];

            }}}
        break;
        
        
case get_tt:
echo "<select name='tt_subject' id='tt_subject' class='required'>" ;
echo "<option value=''>Please Select</option>"; 
$sql="select id,tt_subject from tt_subject_master where status='A' and divisionid='$_REQUEST[value]'";
$rs=mysqli_query($link1,$sql) or die(mysqli_error($link1));         
if(mysqli_num_rows($rs)>0){        
while($row=mysqli_fetch_assoc($rs)) {
	echo "<option value='$row[tt_subject]'>$row[tt_subject]</option>";
}}
	echo "</select>";

break;

case hoaction:
if($_REQUEST[job]!=''){
$sql="update complaints_master_wp set status='$_REQUEST[value]',hostatus='N' where job_no='$_REQUEST[job]'";
mysqli_query($link1,$sql) or die(mysqli_error($link1));
echo "complaint updated successfully";
}
break;

case hoclose:
if($_REQUEST[job]!=''){
$sql="update complaints_master_wp set hostatus='$_REQUEST[value]' where job_no='$_REQUEST[job]'";
mysqli_query($link1,$sql) or die(mysqli_error($link1));
echo "Y";
}else {
	echo "N";
}
break;
///ho action okaya///
case hoactionokaya:
if($_REQUEST[job]!=''){
$sql="update complaints_master set status='$_REQUEST[value]',hostatus='N' where job_no='$_REQUEST[job]'";
mysqli_query($link1,$sql) or die(mysqli_error($link1));
echo "complaint updated successfully";
}
break;

case hocloseokaya:
if($_REQUEST[job]!=''){
$sql="update complaints_master set hostatus='$_REQUEST[value]' where job_no='$_REQUEST[job]'";
mysqli_query($link1,$sql) or die(mysqli_error($link1));
echo "Y";
}else {
	echo "N";
}
break;

case honvcokaya:
if($_REQUEST[job]!=''){
$sql="update complaints_master set honvc='$_REQUEST[value]' where job_no='$_REQUEST[job]'";
mysqli_query($link1,$sql) or die(mysqli_error($link1));
echo "Y";
}else {
	echo "N";
}
break;

case honvcnasaka:
if($_REQUEST[job]!=''){
$sql="update complaints_master_wp set honvc='$_REQUEST[value]' where job_no='$_REQUEST[job]'";
mysqli_query($link1,$sql) or die(mysqli_error($link1));
echo "Y";
}else {
	echo "N";
}
break;

case getDistrict:
if($_POST['value2']){
$val = "class='form-control required'";
}else {
$val = "class='required'";
}
echo "<select  name='districtid' id='districtid' $val style='width:150px'><option value=''>--Select District--</option>";
echo $model_query="SELECT districtid,district FROM  district_master where stateid='$_REQUEST[value]' order by districtid";
$check1=mysqli_query($link1,$model_query) or die(mysqli_error($link1));
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[districtid]==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}

echo "</select>";
break;

//ho verify//
case ho_verify:

if($_REQUEST['job']){
echo $sql="update complaints_master set hostatus='$_REQUEST[value]' where job_no='$_REQUEST[job]'";
mysqli_query($link1,$sql) or die(mysqli_error($link1));
echo "complaint updated successfully";
}
break;

case finalstatus:
if($_REQUEST[job]!=''){
 $sql="update complaints_master set final_status='$_REQUEST[value]' where job_no='$_REQUEST[job]'";
mysqli_query($link1,$sql) or die(mysqli_error($link1));
echo "complaint updated successfully";
}
break;



case ho_verifynasaka:
if($_REQUEST[job]!=''){
$sql="update complaints_master_wp set hostatus='$_REQUEST[value]' where job_no='$_REQUEST[job]'";
mysqli_query($link1,$sql) or die(mysqli_error($link1));
echo "complaint updated successfully";
}
break;

case finalstatusnasaka:
if($_REQUEST[job]!=''){
$sql="update complaints_master_wp set final_status='$_REQUEST[value]' where job_no='$_REQUEST[job]'";
mysqli_query($link1,$sql) or die(mysqli_error($link1));
echo "complaint updated successfully";
}
break;


case getBlockserialnasaka:
//echo "select status from block_serial_no where serial_no='$_REQUEST[value]'";

	$block_job=mysqli_query($link1,"select job_no from complaints_master_wp where serial_no='$_REQUEST[value]' and status!='6'");
	if(mysqli_num_rows($block_job)>0){
	$row=mysqli_fetch_array($block_job);
	$block_status="N"."^"."$row[job_no]";
}else {
	$block_status="N"."^"."";
	}

echo $block_status;
break;

case getseriacustnasaka:
$sql_chk="select customer_id,customer_name from serial_data_wp where serial_no='$_REQUEST[value]'";
$rs_chk=mysqli_query($link1,$sql_chk) or die(mysqli_error($link1));
if(mysqli_num_rows($rs_chk)>0) {
$row_chk=mysqli_fetch_assoc($rs_chk);

echo $row_chk[customer_id]."^".$row_chk[customer_name];
}
break;

case getseriacust:

// $sql_chk="select customer_id,customer_name from serial_data where serial_no='$_REQUEST[value]'";
$sql_chk="select customer_id,customer_mobile from commissioning_master where serial_no='$_REQUEST[value]'"; 
$rs_chk=mysqli_query($link1,$sql_chk) or die(mysqli_error($link1));

$sql_chk1="select customer_id,mobile from product_registered where serial_no='$_REQUEST[value]'"; 
$rs_chk1=mysqli_query($link1,$sql_chk1) or die(mysqli_error($link1));
		
$sql_chk_old="select customer_id,customer_name,mobile from serial_data where serial_no='$_REQUEST[value]'";
$rs_chk_old=mysqli_query($link1,$sql_chk_old) or die(mysqli_error($link1));
		
if(mysqli_num_rows($rs_chk_old)>0) {
$row_chk_old=mysqli_fetch_assoc($rs_chk_old);

echo $row_chk_old['customer_id']."^".$row_chk_old['customer_name']."^".$row_chk_old['mobile'];
}
else if(mysqli_num_rows($rs_chk)>0) {
$row_chk=mysqli_fetch_assoc($rs_chk);

echo $row_chk['customer_id']."^".$row_chk['customer_mobile'];
}
else if(mysqli_num_rows($rs_chk1)>0){

$row_chk1=mysqli_fetch_assoc($rs_chk1);

echo $row_chk1['customer_id']."^".$row_chk1['mobile'];
}
		
break;


case get_replserial_model:

$model=mysqli_query($link1,"select model from warranty_data_battery where serial_no='$_REQUEST[value]' and start_date!='0000-00-00' and end_date!='0000-00-00' order by sno desc");
$model_equal=mysqli_query($link1,"select model from warranty_data_battery_equal where serial_no='$_REQUEST[value]' and start_date!='0000-00-00' and end_date!='0000-00-00' order by sno desc");

if(mysqli_num_rows($model)>0){
$mod=mysqli_fetch_array($model);
}
else if(mysqli_num_rows($model_equal)>0){
$mod=mysqli_fetch_array($model_equal);
}
else {
$model=mysqli_query($link1,"select model from warranty_data_batteryjan2020 where serial_no='$_REQUEST[value]' and start_date!='0000-00-00' and end_date!='0000-00-00' order by sno desc");	
$mod=mysqli_fetch_array($model);	
	}
$name=mysqli_fetch_array(mysqli_query($link1,"select model,price,modeltype from model_master where modelcode='$mod[0]'"));
$productid=$name[2];
$productname=getProductId($link1,$productid,"productname");
echo $name[0]."^".$mod[0]."^".$name[1]."^".$productid."^".$productname;
break;
///////////////////////////////////

case getModelPrice:
	$name=mysqli_fetch_array(mysqli_query($link1,"select price,modeltype from model_master where modelcode='$_REQUEST[modelid]'"));
	$productid=$name[1];
	$productname=getProductId($link1,$productid,"productname");
	echo $name[0]."^".$productid."^".$productname;
break;			
//////////////check e-rikshaw no//////////////
case chk_erickshaw_no:
//echo "pp";
$erickshaw_query="SELECT erickshw_no FROM erickshaw_master where erickshw_no='$_REQUEST[value]' ";
$check2=mysqli_query($link1,$erickshaw_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "1";
}else{
echo "0";
}
break;
/////////////////////////check e_rickshaw mobile no//////////////////
case chkmobile_no:
//echo "prag";
$erickshaw_query="SELECT mobile FROM erickshaw_master where mobile='$_REQUEST[value]'";
$check2=mysqli_query($link1,$erickshaw_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "1";
}else{
echo "0";
}
break;
///////////////////checking alternate no existance
case chkalternate_no:
//echo "prag";
$erickshaw_query="SELECT alternate_number FROM erickshaw_master where alternate_number='$_REQUEST[value]'";
$check2=mysqli_query($link1,$erickshaw_query);
$br = mysqli_num_rows($check2);
if($br>0){
echo "1";
}else{
echo "0";
}
break;
////////////////////////

case getvalidate_cust:

$sql_cust="select customer_id from customer_master where customer_id='$_REQUEST[value]'";
$rs_cust=mysqli_query($link1,$sql_cust) or die(mysqli_error($link1));
if(mysqli_num_rows($rs_cust)>0) {
$row_cust=mysqli_fetch_assoc($rs_cust);
 echo $row_cust[customer_id]."~".$_REQUEST[value];	
} 
	
break;

case getupdate_cust:

$sql_name="select customer_name,mobile,id from customer_master where customer_id='$_REQUEST[cust_id]'";
$rs_name=mysqli_query($link1,$sql_name) or die(mysqli_error($link1));
if(mysqli_num_rows($rs_name)>0) {
$row_name=mysqli_fetch_assoc($rs_name);
}
$sql_cust="update serial_data set customer_id='$row_name[id]',customer_name='$row_name[customer_name]' where serial_no='$_REQUEST[serial_no]'";
$rs_cust=mysqli_query($link1,$sql_cust) or die(mysqli_error($link1));

echo $_REQUEST[cust_id]."~".$_REQUEST[serial_no]."~".$row_name[customer_name]."~".$row_name[mobile];	
 
	
break;


case getreconsider:

$sql_repl="select * from replacement_request_data where request_id='$_REQUEST[value]'";
$rs_repl=mysqli_query($link1,$sql_repl) or die(mysqli_error($link1));
if(mysqli_num_rows($rs_repl)>0) {
$row_repl=mysqli_fetch_assoc($rs_repl);
}
$sql_req="insert into replacement_request_data_rej set request_id='$row_repl[request_id]',location_id='$row_repl[location_id]',eng_id='$row_repl[eng_id]',model_id='$row_repl[model_id]',old_serial='$row_repl[old_serial]',job_no='$row_repl[job_no]',remark='$row_repl[remark]',status='$row_repl[status]',request_date='$row_repl[request_date]',request_by='$row_repl[request_by]',claim_flag='$row_repl[claim_flag]',approval_date='$row_repl[approval_date]',approval_remark='$row_repl[approval_remark]',approved_by='$row_repl[approved_by]',approval_no='$row_repl[approval_no]',new_serial='$row_repl[new_serial]',new_modelid='$row_repl[new_modelid]',dealer_id='$row_repl[dealer_id]',faulty_dispatch_flag='$row_repl[faulty_dispatch_flag]',docket_no='$row_repl[docket_no]',dispatch_by='$row_repl[dispatch_by]',dispatch_date='$row_repl[dispatch_date]',update_date='$row_repl[update_date]',file1='$row_repl[file1]',file2='$row_repl[file2]',file3='$row_repl[file3]',file4='$row_repl[file4]',file5='$row_repl[file5]',reason='$row_repl[reason]',rej_reason='$row_repl[rej_reason]',rej_other='$row_repl[rej_other]',repl_status='$row_repl[repl_status]',replacedby='$row_repl[replacedby]',repl_by_dist ='$row_repl[repl_by_dist]',repl_by_cfa='$row_repl[repl_by_cfa]',repl_date='$row_repl[repl_date]',invoice='$row_repl[invoice]',opg_van='$row_repl[opg_van]'";  
mysqli_query($link1,$sql_req) or die(mysqli_error($link1));

$usr_add2="update replacement_request_data set rej_other='',rej_reason='',reason='',status='Approval Pending',approval_date='', approval_remark='',approved_by='',approval_no='',new_serial='',new_modelid='',file1='',file2='',file3='',file4='',file5='' where request_id='$_REQUEST[value]'";

$res_add2=mysqli_query($link1,$usr_add2) or die("error s1".mysqli_error($link1));	
 
echo "request successfully updated";
	
break;

case getpartdatanew:
$ind=$_REQUEST['ind'];
$type=$_REQUEST['value'];

echo "<select  name='item_id[$ind]' id='item_id[$ind]'  style='width:500px'  class='form-control selectpicker required' data-live-search='true'><option value=''>Please Select</option>";



$part_query="select partid,partname,partcode from part_master where status='A' and type='".$type."' order by partname ";
$check1=mysqli_query($link1,$part_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
echo  ">";
echo $br[1]."(".$br[2].")"."</option>";
}
echo "</select>"."~".$_REQUEST['ind'];
break;

case getupdate_custnasaka:

$sql_name="select customer_name,mobile,id from customer_master where customer_id='$_REQUEST[cust_id]'";
$rs_name=mysqli_query($link1,$sql_name) or die(mysqli_error($link1));
if(mysqli_num_rows($rs_name)>0) {
$row_name=mysqli_fetch_assoc($rs_name);
}
$sql_cust="update serial_data_wp set customer_id='$row_name[id]',customer_name='$row_name[customer_name]' where serial_no='$_REQUEST[serial_no]'";
$rs_cust=mysqli_query($link1,$sql_cust) or die(mysqli_error($link1));

echo $_REQUEST[cust_id]."~".$_REQUEST[serial_no]."~".$row_name[customer_name]."~".$row_name[mobile];	
 
	
break;

case get_product_category:
//echo"p";
$productid=$_REQUEST[data];
$index_val=$_REQUEST[index];
//echo $productid;
//echo $index_val;
echo "<select name='prod_category[$index_val]' id='prod_category[$index_val] onchange='getcategory(this.value);'> <option value=''>none</option> ";                    
$qry1 ="select categoryname,categoryid from category_master where categoryid='$productid'";
$qry_read1= mysqli_query($link1,$qry1);

if(mysqli_num_rows($qry_read1)>0)
{

$row_data = mysqli_fetch_array($qry_read1);
echo "<option value='".$row_data[1]."'";
if($_REQUEST[prod_category]==$row_data[0]){ echo "selected";}
echo  ">";
echo $row_data[0]."</option>";
}
echo "</select>";
break;

//echo "~";

case get_product_model:
$productid=$_REQUEST[data];
$index_val=$_REQUEST[index];

echo "<select name='model[$index_val]' id='model[$index_val]' ><option value=''>none</option>"; 
$qry1 ="select productid,model,modelid from model_master where modeltype='$productid'";
$qry_read1= mysqli_query($link1,$qry1);

 while($row_data =mysqli_fetch_array($qry_read1)){

echo "<option value='".$row_data[2]."'";
if($_REQUEST[model]==$row_data[1]){ echo "selected";}
echo  ">";
echo $row_data[1]."</option>";
}
echo "</select>";

break;

case getcomplaints:
$value=$_REQUEST[value];
if (strpos($value, 'OP') !== false){
$comp="select * from complaints_master where job_no='$_REQUEST[value]'";
}else {
$comp="select * from complaints_master where job_no='$_REQUEST[value]'";	
	}
$res_comp=mysqli_query($link1,$comp) or die(mysqli_error($link1)); 
$brc = mysqli_fetch_array($res_comp);
if($brc[customer_id]){
$cust="select * from customer_master where id='$brc[customer_id]'";
$res_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1)); 
$br = mysqli_fetch_array($res_cust);

$city="select city from city_master where cityid='$br[cityid]'";
$rs_city=mysqli_query($link1,$city) or die(mysqli_error($link1));
$row_city=mysqli_fetch_assoc($rs_city);

echo $br['customer_name']."~".$br['stateid']."~".$br['cityid']."~".$br['mobile']."~".$row_city['city'];
}
else {

$comp="select * from evr_jobsheet_data where job_no='$_REQUEST[value]'";
$res_comp=mysqli_query($link1,$comp) or die(mysqli_error($link1)); 
$brc = mysqli_fetch_array($res_comp);
$cust="select * from ev_customer_master where mobile='$brc[contact_no]'";
$res_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1)); 
$br = mysqli_fetch_array($res_cust);

$city="select city from city_master where cityid='$br[cityid]'";
$rs_city=mysqli_query($link1,$city) or die(mysqli_error($link1));
$row_city=mysqli_fetch_assoc($rs_city);

echo $br['customer_name']."~".$br['stateid']."~".$br['cityid']."~".$br['mobile']."~".$row_city['city'];
}		

break;

case getcomplaints_new :
	$value=$_REQUEST[value];
	
	if (strpos($value, 'Li') !== false){
	    $comp="select * from complaints_master where job_no='$_REQUEST[value]'";
		$type = "Li";
	}else {
	    $comp="select * from complaints_master where job_no like 'CS%'";
	    $type = "CS";
		}
	$res_comp=mysqli_query($link1,$comp) or die(mysqli_error($link1)); 
	$brc = mysqli_fetch_array($res_comp);
	
	$cust="select * from customer_master where id='$brc[customer_id]'";
	$res_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1)); 
	$br = mysqli_fetch_array($res_cust);
	
	$city="select city from city_master where cityid='$br[cityid]'";
	$rs_city=mysqli_query($link1,$city) or die(mysqli_error($link1));
	$row_city=mysqli_fetch_assoc($rs_city);
	
	echo $br['customer_name']."~".$br['stateid']."~".$br['cityid']."~".$br['mobile']."~".$row_city['city']."~".$type;		 
	break;

case getstatedealer:
	echo "<select  name='mapped_dealer' id='mapped_dealer' required='required'><option value=''>Please Select</option>";
if($_REQUEST['value']!=''){ 
$model_query="SELECT locationcode ,locationname FROM location_master where status='A' and stateid='".$_REQUEST['value']."' and location_type = 'DL'  order by locationname";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row['locationcode']==$br[0]){ echo "selected";}
echo  ">";
echo $br[1]."</option>";
}
}
echo "</select>";
break;

case getCityName:
echo "<select  name='city' id='city' class='required' style='width:180px' ><option value=''>Select City</option>";
$model_query="SELECT city FROM city_master where stateid='$_REQUEST[value]' order by city";
$check1=mysqli_query($link1,$model_query);
while($br = mysqli_fetch_array($check1)){
echo "<option value='".$br[0]."'";
if($row[city]==$br[0]){ echo "selected";}
echo  ">";
echo $br[0]."</option>";
}
//echo "<option value='Others'>Others</option>";
echo "</select>";
break;
		
case getDealerData:
$level_query="SELECT * FROM location_master where locationcode='$_REQUEST[value]'";
$check2=mysqli_query($link1,$level_query);
$dl_data=mysqli_fetch_array($check2);

$city = mysqli_fetch_array(mysqli_query($link1 , "select cityid,city from city_master where newcityid = '".$dl_data[cityid]."'  and stateid = '".$dl_data['stateid']."' "));

echo $dl_data['mobile']."^".$dl_data['stateid']."^".$city['cityid']."^".$city['city'];
break;		

// all case end \\

}
?>