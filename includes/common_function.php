<?php
/////  to get installation data  \\\\\
function getInstallation($link1, $serial, $field)
{
    $sql = "SELECT `$field` FROM installation_master WHERE serial_no='".mysqli_real_escape_string($link1, $serial)."'";
    $rs = mysqli_query($link1, $sql);
    if ($row = mysqli_fetch_assoc($rs)) {
        return $row[$field];
    }
    return '';
}

function getBmtDetails(mysqli $link1, string $serial_no): string
{
    $sql = "SELECT amc_start_date, amc_end_date, contract_no
            FROM amc_battery
            WHERE serial_no = ?
            ORDER BY amcid DESC
            LIMIT 1";

    $stmt = mysqli_prepare($link1, $sql);

    if (!$stmt) {
        return "";
    }

    mysqli_stmt_bind_param($stmt, "s", $serial_no);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {
        return ($row['amc_start_date'] ?? '') . "~" .
            ($row['amc_end_date'] ?? '') . "~" .
            ($row['contract_no'] ?? '');
    }
    return "";
}

function getFullStatusbom(?string $gettingfor, mysqli $link1): array
{
    $arr_status = [];

    if (!empty($gettingfor)) {
        $sql = "SELECT statusid, displayname
                FROM status_master_bom
                WHERE usedin = ?
                ORDER BY displayname";

        $stmt = mysqli_prepare($link1, $sql);
        mysqli_stmt_bind_param($stmt, "s", $gettingfor);
    } else {
        $sql = "SELECT statusid, displayname
                FROM status_master_bom
                ORDER BY displayname";

        $stmt = mysqli_prepare($link1, $sql);
    }
    if (!$stmt) {
        return $arr_status;
    }
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($row = mysqli_fetch_assoc($result)) {
        $arr_status[$row['statusid']] = $row['displayname'];
    }
    mysqli_stmt_close($stmt);
    return $arr_status;
}

/////  to get zone Name  \\\\\
function getZoneId($link1, $zoneid, $field)
{
    $zoneid = mysqli_real_escape_string($link1, $zoneid);
    $sql = "SELECT `$field` FROM zone_master WHERE zone_id = '$zoneid' LIMIT 1";
    $rs = mysqli_query($link1, $sql) or die(mysqli_error($link1));
    if ($row = mysqli_fetch_assoc($rs)) {
        return $row[$field] ?? "";
    }
    return "";
}
///get geo detatils//

function getGeo($link1, $jobno, $field)
{
    $str = "";
    $jobno = mysqli_real_escape_string($link1, $jobno);
    $rs = mysqli_query($link1, "SELECT `$field` FROM geolocation WHERE job_no='$jobno'")
    or die(mysqli_error($link1));
    while ($row = mysqli_fetch_assoc($rs)) {
        $str .= $row[$field];
    }
    return $str;
}
/////////////////////////////
function getCityZone($link1, $city, $state)
{
    $city  = mysqli_real_escape_string($link1, $city);
    $state = mysqli_real_escape_string($link1, $state);

    $rs = mysqli_fetch_assoc(
        mysqli_query(
            $link1,
            "SELECT zone FROM city_master WHERE newcityid='$city' AND stateid='$state'"
        )
    );

    return $rs['zone'] ?? "";
}
////////////////state zone////
/////////////////////////////
function getStateZone($link1, $state)
{
    $state = mysqli_real_escape_string($link1, $state);

    $rs = mysqli_fetch_assoc(
        mysqli_query($link1, "SELECT zoneid FROM state_master WHERE stateid='$state'")
    );

    $zoneid = mysqli_real_escape_string($link1, $rs['zoneid'] ?? '');

    $row = mysqli_fetch_assoc(
        mysqli_query($link1, "SELECT zone FROM zone_master WHERE zone_id='$zoneid'")
    );

    return $row['zone'] ?? "";
}

////////////////////

function getDivision($link1, $did, $field){
    $did = mysqli_real_escape_string($link1, $did);
    $rs = mysqli_fetch_assoc(
        mysqli_query($link1, "SELECT `$field` FROM division_master WHERE id='$did'")
    );
    return $rs[$field] ?? "";
}

//// get Part Type details \\\\
function getPartType($link1,$typeid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from part_type_master where typeid='$typeid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get City Id form City NAme \\\\\




function getCityID1($link1, $cityid, $field)
{
    $str = "";
    $field = preg_replace('/[^a-zA-Z0-9_]/', '', $field);
    $cityid = mysqli_real_escape_string($link1, $cityid);

    $rs = mysqli_query($link1, "SELECT `$field` FROM city_master WHERE cityid='$cityid'")
    or die(mysqli_error($link1));
    while ($row = mysqli_fetch_assoc($rs)) {
        $str .= $row[$field];
    }

    return $str;
}

function getCityID2($link1,$cityid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from city_master where id='$cityid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get Sate Id form State NAme \\\\\
function getStateName($link1,$statename){
$str="";
$rs=mysqli_query($link1,"select stateid from state_master where state='$statename'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[stateid];
}
return $str;
}
//// get Unit details \\\\
function getUnit($link1,$unitid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from unit_master where unitid='$unitid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
//// get model details \\\\
function getModelDetails($link1,$modelid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from model_master where model='$modelid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
//// get Dealer/Distt Details \\\\
function getDealer($link1,$did){
$str="";
$cust="select * from distributor_master where distributorcode='$did'";
$result_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1));
if (mysqli_num_rows($result_cust) >0){
$row=mysqli_fetch_array($result_cust);	
$str=$row[distributorname]."<br />".$row[mobile];
}else {
$str="NA";
}
return $str;
}
function getDealer_replace($link1,$did,$field){
$str="";
$cust="select $field from distributor_master where distributorcode='$did'";
$result_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1));
if (mysqli_num_rows($result_cust) >0){
$row=mysqli_fetch_array($result_cust);	
$str=$row[$field];
}else {
$str="NA";
}
return $str;
}
function getCustomer($link1,$f1){
$str="";
$cust="select * from customer_master where id='$f1'";
$result_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1));
$row2=mysqli_fetch_array($result_cust);
$city=getCityID($link1,$row2[cityid],city);
$state=getStateId($link1,$row2[stateid],state);
$str=$row2[customer_name]."<br />".$row2[address1]."<br />".$row2[address2]." ".$row2[pincode]."<br />".$city.", ".$state."<br />".$row2[mobile]."<br />".$row2[alt_mobile];
return $str;
}
/////  Date Diffrence \\\\\
function daysDifference($endDate, $beginDate){   
if($endDate!='' && $beginDate!=''){
//explode the date by "-" and storing to array   
$date_parts1=explode("-", $beginDate);   $date_parts2=explode("-", $endDate);   
//gregoriantojd() Converts a Gregorian date to Julian Day Count   
$start_date=gregoriantojd($date_parts1[1], $date_parts1[2], $date_parts1[0]);   
$end_date=gregoriantojd($date_parts2[1], $date_parts2[2], $date_parts2[0]);   
return $end_date - $start_date;
}
}
//// get month differance \\\\
function monthDifference($beginDate, $endDate){
if($endDate!='' && $beginDate!=''){
$ts1 = strtotime($beginDate);
$ts2 = strtotime($endDate);
$year1 = date('Y', $ts1);
$year2 = date('Y', $ts2);
$month1 = date('m', $ts1);
$month2 = date('m', $ts2);
$diff = (($year2 - $year1) * 12) + ($month2 - $month1);
}
else {
$diff="NA";
}
return $diff;
}
//// get Serial No Status \\\\
function getCallStatus($link1,$serial){
$str="";
$cust="select serial_no from complaints_master where serial_no='$serial' and status!='6'";
$result_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1));
if (mysqli_num_rows($result_cust)==0){
$str="Y";
}else {
$str="N";
}
return $str;
}
///// COMPLAINT HISTORY \\\\\
function storeTracation($link1,$job_no,$activity,$status,$outcome,$warranty,$update_by,$assigned){
$today_1=date("Y-m-d H:i:s");
mysqli_query($link1,"insert into call_history set job_no='$job_no', activity='$activity', status='$status', outcome='$outcome', warranty='$warranty', updated_by='$update_by', assigned_to='$assigned', update_date='$today_1'")or die(mysqli_error($link1));
}
///// COMPLAINT HISTORY \\\\\
/////  to get City Name form City ID \\\\\
function getCityID($link1,$cityid){
$str="";
$rs=mysqli_query($link1,"select city from city_master where cityid='$cityid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[city];
}
return $str;
}
///// to get Engineer of the City  \\\\\
function getCityEngg($link1,$cityid){
$str="";
$rs=mysqli_query($link1,"select userid from user_master where cityid='$cityid' and designationid='5'")or die(mysqli_error($link1));
if (mysqli_num_rows($rs)==1){
$row=mysqli_fetch_array($rs);
$str=$row[mobile];
}else {
$str="0";
}
return $str;
}
function DateAdd($cdate,$madd,$field,$ind){
$date = "$cdate";
$newdate = strtotime ( '+$madd month' , strtotime ( $date ) ) ;
return $newdate = date ( 'Y-m-d' , $newdate );
}
/////  to get Country Name form Country ID \\\\\
function getCountryId($link1,$countryid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from country_master where countryid='$countryid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get State Name form State ID \\\\\
function getStateId($link1,$stateid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from state_master where stateid='$stateid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get Product details form Product ID \\\\\
function getProductId($link1,$productid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from product_master where productid='$productid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get User details form User ID \\\\\
function getUserId($link1,$userid,$field){
$str="";
//echo "select $field from user_master where userid='$userid'";
$rs=mysqli_query($link1,"select $field from user_master where userid='$userid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get User details form User ID \\\\\
function getUserCode($link1,$userid,$field){
$str="";
//echo "select $field from user_master where usercode='$userid'" ;
$rs=mysqli_query($link1,"select $field from user_master where usercode='$userid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get Location Name for UserID \\\\\
function getUserLocation($link1,$userid,$field){
$locationid=getUserId($link1,$userid,locationid);
$str="";
$rs=mysqli_query($link1,"select $field from location_master where locationid='$locationid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get Location Name for UserID \\\\\
/////  to get Model details form Model ID \\\\\
function getModelId($link1,$modelid,$field){

$str="";
$rs=mysqli_query($link1,"select $field from model_master where modelcode='$modelid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
function getModelId1($link1,$modelid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from model_master where modelid='$modelid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}

/////  to get Amc details form Amc ID \\\\\
function getAmcId($link1,$amcid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from amc_master where amcid='$amcid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
// to get amc type////////////
function getAmcType($link1,$amcid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from amc_type_master where codeid='$amcid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
// to get BTM type////////////
function getBtmType($link1,$amcid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from btm_type_master where sapcode='$amcid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}

/////  to get Location details form Location ID \\\\\
function getLocationId($link1,$locationid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from location_master where locationid='".$locationid."' ")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get Location details form Location Code \\\\\
function getLocationCode($link1,$locationid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from location_master where userid='$locationid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
///////// to get location details from location code...
function getLocationGetCode($link1,$locationcode,$field){
$str="";
$rs=mysqli_query($link1,"select $field from location_master where locationcode='$locationcode'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get Company details form Company Code \\\\\
function getCompanyCode($link1,$companycode,$field){
$str="";
$rs=mysqli_query($link1,"select $field from company_master where companycode='$companycode'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
function getCompanyData($link1,$companyid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from company_master where companyid='$companyid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
function getSourceData($link1,$sourceid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from source_master where id='$sourceid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
// get category \\	
function getCategory($link1,$field){
$str="";
$rs=mysqli_query($link1,"select categoryname from category_master where categoryid='$field'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row['categoryname'];
}
return $str;
}
function getcollpartynm($link1,$party_id,$party_type){
	$str="";
	if($party_type=='D'){
	$party=	mysqli_fetch_array(mysqli_query($link1,"select distributorname,mobile,address1,address2,cityid,stateid,pincode from distributor_master where distributorid='$party_id'"));
	}
	else if($party_type=='V'){
	$party=	mysqli_fetch_array(mysqli_query($link1,"select name,mobile,address1,address2,cityid,stateid,pincode from vender_master where partyid='$party_id'"));
	}
	 $str=$party[0]."^".$party[1]."^".$party[2]."^".$party[3]."^".$party[4]."^".$party[5]."^".$party[6];
	return $str;
}


/////  to get Solution details form Solution Id \\\\\
function getSolutionId($link1,$solutionid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from solution_master where id='$solutionid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get Reason details form Reason Id \\\\\
function getReasonId($link1,$reasonid,$field){
$str="";

$rs=mysqli_query($link1,"select $field from reason_master where reasonid='$reasonid'")or die(mysqli_error($link1));
$row_cnt=mysqli_num_rows($rs);
if($row_cnt>0)
{
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}	
}
else
{
$str.=$reasonid;
}
return $str;
}

////// get activity Details \\\\\\\\\\\\
function getActivity($link1,$activityid){
$str="";
$rs=mysqli_query($link1,"select activity_name from activity_master where id='$activityid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[activity_name];
}
return $str;
}
/////  to get Failure details form Failure Id \\\\\
function getFailureId($link1,$failureid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from failure_master where failureid='$failureid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
function getProblemId($link1,$voc,$field){
$str="";
$rs=mysqli_query($link1,"select $field from voc_master where vocid='$voc'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
function getDesignation($link1,$id){
$str="";
$rs=mysqli_query($link1,"select dname from designation_master where id='$id'")or die(mysqli_error($link1));
$row=mysqli_fetch_array($rs);
$str.=$row[0];
return $str;
}
///// Part Master \\\\\
function getPartDetail($link1,$part,$field){
$str="";
$rs=mysqli_query($link1,"select $field from part_master where partcode='$part'")or die(mysqli_error($link1));
$row=mysqli_fetch_array($rs);
$str.=$row[0];
return $str;
}
function getPartDetailID($link1,$part,$field){
$str="";
$rs=mysqli_query($link1,"select $field from part_master where partid='$part'")or die(mysqli_error($link1));
$row=mysqli_fetch_array($rs);
$str=$row[0];
if ($str){
$str=$row[0];
}else{
$str=$part;	
}
return $str;
}
// Party By ID \\
function getPartyID($link1,$party,$field){
$str="";
$rs=mysqli_query($link1,"select $field from vender_master where partyid='$party'")or die(mysqli_error($link1));
$row=mysqli_fetch_array($rs);
$str.=$row[0];
return $str;
}
function getPartyID2($link1,$party,$field){
$str="";
$rs=mysqli_query($link1,"select $field from distributor_master where distributorid='$party'")or die(mysqli_error($link1));
$row=mysqli_fetch_array($rs);
$str.=$row[0];
return $str;
}
function getCustomerType($link1,$type,$field){
$str="";
$rs=mysqli_query($link1,"select $field from customer_type_master where id='$type'")or die(mysqli_error($link1));
$row=mysqli_fetch_array($rs);
$str.=$row[0];
return $str;
}
// response TAT, resolution TAT By CityID \\
function getTatDetail($link1,$cityid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from city_master where cityid='$cityid'")or die(mysqli_error($link1));
$row=mysqli_fetch_array($rs);
$str.=$row[0];
return $str;
}
// response TAT, resolution TAT By CityID \\
function getTatDetailstate($link1,$stateid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from state_master where stateid='$stateid'")or die(mysqli_error($link1));
$row=mysqli_fetch_array($rs);
$str.=$row[0];
return $str;
}



/////  to get AnyData details form AnyThing \\\\\
function getAnything($link1,$f1,$f2,$f3,$f4){
$str="";
$rs=mysqli_query($link1,"select $f1 from $f2 where $f3='$f4'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$f1];
}
return $str;
}
function getCustomerDetail($link1,$f1){
$str="";
$cust="select * from customer_master where id='$f1'";
$result_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1));
$row2=mysqli_fetch_array($result_cust);
$city=getCityID($link1,$row2[cityid],city);
$state=getStateId($link1,$row2[stateid],state);
$str=$row2[customer_name]."^".$row2[customer_id]."^".$row2[address1]."^".$row2[address2]."^".$row2[pincode]."^".$city."^".$state."^".$row2[mobile]."^".$row2[area_id]."^".$row2[newarea];
return $str;
}

//// get STOCK \\\\
function getPartStock($link1,$f1,$f2){
$str="";
if($f2=="O"){$stock="okqty";} else if($f2=="F"){$stock="faultyqty";}else {}
$cust="select $stock from wh_inventory where w_code='$_SESSION[parentcode]' and partid='$f1'";
$result_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1));
$row2=mysqli_fetch_array($result_cust);
if($row2[$stock]){$str=$row2[$stock];}else {$str=0;}
return $str;
}
//// get User STOCK \\\\
function getPartStockUser($link1,$f1,$f2,$f3){
$str="";
if($f2=="O"){$stock="okqty";} else if($f2=="F"){$stock="faultyqty";}else {}
$cust="select $stock from wh_inventory where w_code='$f3' and partid='$f1'";
$result_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1));
$row2=mysqli_fetch_array($result_cust);
if($row2[$stock]){$str=$row2[$stock];}else {$str=0;}
return $str;
}
//// get CR NO \\\\
function getCrJob($link1,$f1,$f2){
$str="";
$cust="select cr_no from payment_received where job_no='$f1' and invoice_no='$f2'";
$result_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1));
$row2=mysqli_fetch_array($result_cust);
$str=$row2[cr_no];
return $str;
}
//// get OK STOCK \\\\
function getOKPartStock($link1,$f1){
$str="";
$cust="select okqty from wh_inventory where w_code='$_SESSION[parentcode]' and partid='$f1'";
$result_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1));
$row2=mysqli_fetch_array($result_cust);
if($row2[okqty]){$str=$row2[okqty];}else {$str=0;}
return $str;
}
// number to words \\
// number to words \\
function number_to_words($number)
{
if ($number > 999999999)
{
throw new Exception("Number is out of range");
}
$Gn = floor($number / 1000000);  /* Millions (giga) */
$number -= $Gn * 1000000;
$Pn = floor($number / 100000);  /* Lakh (giga) */
$number -= $Pn * 100000;
$kn = floor($number / 1000);     /* Thousands (kilo) */
$number -= $kn * 1000;
$Hn = floor($number / 100);      /* Hundreds (hecto) */
$number -= $Hn * 100;
$Dn = floor($number / 10);       /* Tens (deca) */
$n = $number % 10;               /* Ones */
$cn = round(($number-floor($number))*100); /* Cents */
$result = ""; 
if ($Gn)
{  $result .= number_to_words($Gn) . " Million";  } 
if ($Pn)
{  $result .= number_to_words($Pn) . " Lakh";  } 
if ($kn)
{  $result .= (empty($result) ? "" : " ") . number_to_words($kn) . " Thousand"; } 
if ($Hn)
{  $result .= (empty($result) ? "" : " ") . number_to_words($Hn) . " Hundred";  } 
$ones = array("", "One", "Two", "Three", "Four", "Five", "Six",
"Seven", "Eight", "Nine", "Ten", "Eleven", "Twelve", "Thirteen",
"Fourteen", "Fifteen", "Sixteen", "Seventeen", "Eightteen",
"Nineteen");
$tens = array("", "", "Twenty", "Thirty", "Fourty", "Fifty", "Sixty",
"Seventy", "Eigthy", "Ninety"); 
if ($Dn || $n)
{
if (!empty($result))
{  $result .= " ";
} 
if ($Dn < 2)
{  $result .= $ones[$Dn * 10 + $n];
}
else
{  $result .= $tens[$Dn];
if ($n)
{  $result .= "-" . $ones[$n];
}
}
}
if ($cn)
{
if (!empty($result))
{  $result .= ' and ';
}
$title = $cn==1 ? 'paisa': 'paise';
$result .= strtolower(number_to_words($cn)).' '.$title;
}
if (empty($result))
{  $result = "zero"; } 
return $result;
}
/////////////////////////////////////////////////////////
function getLedReasonId($link1,$reasonid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from led_reason_master where reasonid='$reasonid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////////////////////////////////////////////////
function getLedCloseReasonId($link1,$reasonid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from led_close_reason_master where reasonid='$reasonid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
///// LED Query HISTORY \\\\\
function storeTracationLed($link1,$job_no,$activity,$status,$update_by,$assigned,$remark,$reason){
$today_1=date("Y-m-d H:i:s");
mysqli_query($link1,"insert into led_query_history set job_no='$job_no', activity='$activity', status='$status', updated_by='$update_by', assigned_to='$assigned', remark='$remark', reason='$reason', update_date='$today_1'")or die(mysqli_error($link1));
}
///// LED Query HISTORY \\\\\
function getCustomerDetailLed($link1,$f1){
$str="";
$cust="select * from led_customer_master where id='$f1'";
$result_cust=mysqli_query($link1,$cust) or die(mysqli_error($link1));
$row2=mysqli_fetch_array($result_cust);
$city=getCity_led($link1,$row2[cityid],city);
$state=getStateId($link1,$row2[stateid],state);
$str=$row2[customer_name]."^".$row2[customer_id]."^".$row2[address1]."^".$row2[address2]."^".$row2[pincode]."^".$city."^".$state."^".$row2[mobile];
return $str;
}
function LedCustomerRecord($link1,$id,$field){
	$leddetail=mysqli_query($link1,"select $field from led_customer_master where id='$id'");
	$leddata=mysqli_fetch_array($leddetail);
	return $leddata[$field];
	
}

function CustomerRecord($link1,$id,$field){
	$leddetail=mysqli_query($link1,"select $field from customer_master where id='$id'");
	$leddata=mysqli_fetch_array($leddetail);
	return $leddata[$field];
	
}
function getStatus_led($statusid){
	if($statusid=="0"){ $mystatus="Open";}
else if($statusid=="2"){ $mystatus="Assigned";}
else if($statusid=="1"){ $mystatus="Funnel/Pending";}
else if($statusid=="3"){ $mystatus="Convert";}
else if($statusid=="4"){ $mystatus="RWR";}
else if($statusid=="5"){ $mystatus="BER";}
else if($statusid=="6"){ $mystatus="Closed";}
else if($statusid=="7"){ $mystatus="Handover";}
else if($statusid=="11"){ $mystatus="Non Contactable";}
else {$mystatus="NA";}
return $mystatus;
}
function getCity_led($link1,$cityid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from city_master where newcityid='$cityid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
/////  to get User details form User ID \\\\\
function getUserCode_sap($link1,$userid,$field){
$str="";
$rs=mysqli_query($link1,"select $field from user_master where sapcode='$userid' and status='A'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
$str.=$row[$field];
}
return $str;
}
function getLowerDesignation($link1){
$userid=$_SESSION[designationid]+1;
$str="";
$rs=mysqli_query($link1,"select details from designation_master where id='$userid'")or die(mysqli_error($link1));
while($row=mysqli_fetch_array($rs)){
return $str.=$row[details];
}
}
function storeTracationDLTT($link1,$job_no,$activity,$status,$update_by,$assigned,$remark,$reason){
$today_1=date("Y-m-d H:i:s");
mysqli_query($link1,"insert into dltt_history set created_id='$job_no', activity='$activity', status='$status', updated_by='$update_by', assigned_to='$assigned', remark='$remark', reason='$reason', update_date='$today_1'")or die(mysqli_error($link1));
}

function get_comp($link1,$job_no,$field){
	$data_sh=mysqli_query($link1,"select $field from battery_data_handling where job_no='$job_no'");
	$res=mysqli_fetch_array($data_sh);
	return $res[$field];
	
}

///// function to get validation from jobsheet data for complaint match/////////////////////////////
function getcomplaintValidate($imei_sno,$contact_no,$veh_no,$email_id,$link1){
	if($contact_no){ 
		$srch_criteria = "contact_no='".$contact_no."'";
	}else if($imei_sno) { 
		$srch_criteria = "imei='".$imei_sno."'";
	}else if($veh_no) { 
		$srch_criteria = "veh_no='".$veh_no."'";
	}
	else if($email_id) { 
		$srch_criteria = "email='".$email_id."'";
	}
	
	////get access brand details

		

	
	///// check if any entry is found in JD
	///// make array of job data
	$jobno_arr = array();
	$brand_arr = array();
	$customer_arr = array();
	$opendate_arr = array();
	$closedate_arr = array();
	$modelid_arr = array();
	$model_arr = array();
	$status_arr = array();
	$dop_arr = array();
	$imei_arr = array();
	$wsd_arr = array();
         $prod_arr = array();
		 $veh_no = array();
	//echo "SELECT job_no,brand_id,imei,customer_name,open_date,close_date,dop,activation,model_id,model,warranty_days,status ,product_id FROM evr_jobsheet_data where ".$srch_criteria." and ".$brd1." order by job_id desc";
	$res_job = mysqli_query($link1,"SELECT job_no,brand_id,product_id,imei,customer_name,open_date,close_date,dop,activation,model_id,model,warranty_days,status,veh_no FROM evr_jobsheet_data where ".$srch_criteria." and call_type not in ('Unsold Call' ,'PDI') order by job_id desc");
	
	while($row_job = mysqli_fetch_assoc($res_job)){
		$jobno_arr[] = $row_job['job_no'];
		$brand_arr[] = $row_job['brand_id'];
		$customer_arr[] = $row_job['customer_name'];
		$opendate_arr[] = $row_job['open_date'];
		$closedate_arr[] = $row_job['close_date'];
		$modelid_arr[] = $row_job['model_id'];
		$model_arr[] = $row_job['model'];
		$status_arr[] = $row_job['status'];	
		$dop_arr[] = $row_job['dop'];
		$imei_arr[] = $row_job['imei']; 
		$wsd_arr[] =  $row_job['warranty_days'];
                $prod_arr[] =  $row_job['product_id'];
				$veh_no[] = $row_job['veh_no'];
	}
	if(count($status_arr) > 0){
		/////check post brand id is matched with job brand id
	
			////check if the latest job pucnh by same credentials and having status handover (statusid = 10) only then job will be re-create
			if($status_arr[0] == 10){
				///// job can be re-create
				//return "Y~RepeatCall~".$jobno_arr."~".$customer_arr."~".$opendate_arr."~".$closedate_arr."~".$model_arr."~".$status_arr;
				return array("Y","RepeatCall",$jobno_arr,$customer_arr,$opendate_arr,$closedate_arr,$modelid_arr,$model_arr,$status_arr,$dop_arr,$imei_arr,$wsd_arr,$prod_arr,$veh_no);
			}else{
				return array("Y","RepeatCall",$jobno_arr,$customer_arr,$opendate_arr,$closedate_arr,$modelid_arr,$model_arr,$status_arr,$dop_arr,$imei_arr,$wsd_arr,$prod_arr,$veh_no);
			}
		}
	else{
		$return_msg = "No Job found in Job Data for these credentials.";
		return array("NF",$return_msg,"","","","","","","","","","");
	}
}

function day_exchange($day){
	if($day=='M'){$new="Mon";}
	else if($day=='T'){$new="Tue";}
	else if($day=='W'){$new="Wed";}
	else if($day=='TH'){$new="Thu";}
	else if($day=='F'){$new="Fri";}
	else if($day=='S'){$new="Sat";}
	else if($day=='SU'){$new="Sun";}
	return $new;
}
///// function to get validation from product Register for complaint match/////////////////////////////
function getcustomerValidate($imei_sno,$mobileno,$coustmerid,$link1){
	if($imei_sno){ 
		$srch_criteria = "serial_no='".$imei_sno."'";
	}else if($mobileno){
	    $srch_criteria = "mobile_no='".$mobileno."'";
	 }
	else{ 
		$srch_criteria = "customer_id ='".$coustmerid."'";
	}
	///// check if any entry is found in JD
	///// make array of job data
	$id_arr = array();
	$serial_arr = array();
	$product_arr = array();
	$customerid_arr = array();
	$purdate_arr = array();
	$veh_no = array();
	$eng_no = array();
	$warratydate_arr = array();
	$modelid_arr = array();
	$inv_arr = array();
	
	////get access brand details
	
	
	$res_pro = mysqli_query($link1,"SELECT * FROM evr_product_registered where ".$srch_criteria."  order by id desc");
	while($row_pro = mysqli_fetch_assoc($res_pro)){
	    $id_arr[] = $row_pro['id'];
		$serial_arr[] = $row_pro['serial_no'];
		$product_arr[] = $row_pro['product_id'];
		$customerid_arr[] = $row_pro['customer_id'];
		$purdate_arr[] = $row_pro['purchase_date'];
		$veh_no[] = $row_pro['veh_no'];
		$eng_no[] = $row_pro['eng_no'];
		$modelid_arr[] = $row_pro['model_id'];
		$warratydate_arr[] = $row_pro['warranty_end_date'];
		$inv_arr[] = $row_pro['challan_no'];
	}
	if(count($serial_arr) > 0){
	
				return array("Y","success",$serial_arr,$product_arr,$customerid_arr,$purdate_arr,$modelid_arr,$veh_no,$eng_no,$warratydate_arr, $id_arr,$inv_arr);
			
		}
	else{
		$return_msg = "No Product Found.";
		return array("NF",$return_msg,"","","","","","","","");
	}
}


function again_day_exchange($day){
	
	if($day=='Mon'){$new="M";}
	else if($day=='Tue'){$new="T";}
	else if($day=='Wed'){$new="W";}
	else if($day=='Thu'){$new="TH";}
	else if($day=='Fri'){$new="F";}
	else if($day=='Sat'){$new="S";}
	else if($day=='Sun'){$new="SU";}
	return $new;
}


function getDistrict($link1,$districtid){
$str="";
$rs=mysqli_query($link1,"select district from district_master where districtid='$districtid'")or die(mysqli_error($link1));
$row=mysqli_fetch_array($rs);
$str.=$row[district];

return $str;
}

function getArea($link1,$areaid){
$str="";
$rs=mysqli_query($link1,"select area_name from area_master where area_id='$areaid'")or die(mysqli_error($link1));
$row=mysqli_fetch_array($rs);
$str.=$row[area_name];

return $str;
}

function getArea_n($link1,$areaid){
$str="";
$rs=mysqli_query($link1,"select area_name from area_master_new where area_id='$areaid'")or die(mysqli_error($link1));
$row=mysqli_fetch_array($rs);
$str.=$row[area_name];

return $str;
}

/////////////   add new function ///////////////////////////////////////////
///// Function to get status name on the statusid base//

function getTabRights($uid,$link1){

	$arr_tab = array();
    $sql="select tabid, status from access_tab where userid = '".$uid."' and status='1'";
	$result_set = mysqli_query($link1,$sql) or die(mysqli_error($link1));
	while($row_set=mysqli_fetch_assoc($result_set)){
		$arr_tab[$row_set['tabid']] = $row_set['status'];
	}
	return $arr_tab;
}

function getAccessProduct($userid,$link1){
	$product_str="";
	$res_product=mysqli_query($link1,"select productid from access_product where uid in ('".$userid."') and status='Y'")or die(mysqli_error($link1));
	//if(mysqli_num_rows($res_product)>0){
	while($row_product=mysqli_fetch_assoc($res_product)){
	   if($product_str==""){
		   $product_str.="'".$row_product['productid']."'";
	   }else{
		   $product_str.=",'".$row_product['productid']."'";
		  
	   }
	}

	/*}else{
		$product_str="''";
	}*/
	return $product_str;
}

//// get access brand ////
function getAccessBrand($userid,$link1){
	$brand_str="";
	
	$res_brand=mysqli_query($link1,"select brand_id from access_brand where location_code in ('".$userid."' ) and status='Y'")or die(mysqli_error($link1));
/*	if(mysqli_num_rows($res_brand)>0){*/
	while($row_brand=mysqli_fetch_assoc($res_brand)){
	   if($brand_str==""){
		   $brand_str.="'".$row_brand['brand_id']."'";
	   }else{
		   $brand_str.=",'".$row_brand['brand_id']."'";
	   }
	}
	/*}else{
		$brand_str="''";
	}*/
	return $brand_str;
}


///// generic function /////////////////////////////////////////////////

function getAnyDetails($keyid,$fields,$lookupname,$tbname,$link1){
	///// check no. of column
	$chk_keyword = substr_count($fields, ',');
   	if($chk_keyword > 0){
		$explodee = explode(",",$fields);
   		$tb_details = mysqli_fetch_array(mysqli_query($link1,"select ".$fields." from ".$tbname." where ".$lookupname." = '".$keyid."'"));
   		$rtn_str = "";
   		for($k=0;$k < count($explodee);$k++){
       		if($rtn_str==""){
          		$rtn_str.= $tb_details[$k];
	   		}
       		else{
          		$rtn_str.= "~".$tb_details[$k];
			}
		}
	}
	else{
	
		$tb_details = mysqli_fetch_array(mysqli_query($link1,"select ".$fields." from ".$tbname." where ".$lookupname." = '".$keyid."'"));
		$rtn_str = $tb_details[$fields];
	}
   return $rtn_str;
}


//////////// Function to hold the purchase qty in current stock ////////
function holdStockQty($locationcode,$prodcode,$reqqty,$link1,$errorflag){
	$flag=$errorflag;
	$query="UPDATE client_inventory set hold_okqty=hold_okqty+'".$reqqty."' where location_code ='".$locationcode."' and partcode='".$prodcode."'";
	$result=mysqli_query($link1,$query);
	//// check if query is not executed
    if (!$result) {
	     $flag = false;
         echo "Error details: " . mysqli_error($link1) . ".";
	}
	return $flag;
}

   
    //// get access location ////
function getAccessLocation($userid,$link1){
	$loction_str="";
	
	$res_parent=mysqli_query($link1,"select wh_location from map_wh_location where location_code='".$userid."' and status='Y'")or die(mysqli_error($link1));
	if(mysqli_num_rows($res_parent)>0){
	while($row_parent=mysqli_fetch_assoc($res_parent)){
	   if($loction_str==""){
		   $loction_str.="'".$row_parent['wh_location']."'";
	   }else{
		   $loction_str.=",'".$row_parent['wh_location']."'";
	   }
	}
	}else{
		$loction_str="''";
	}
	return $loction_str;
}   

function set_history($party_id,$status_id, $trans_no, $trans_type,$link1)
 {
 	mysqli_query($link1,"insert into sf_status_history set party_id='".$party_id."', status_id='".$status_id."', trans_no='".$trans_no."', trans_type='".$trans_type."'") or die(mysqli_error($link1));
 }

//////////// Function to release the purchase qty from current stock ////////
function releaseStockQty($locationcode,$prodcode,$reqqty,$link1,$errorflag){
	$flag=$errorflag;
	$query="UPDATE client_inventory set hold_okqty=hold_okqty-'".$reqqty."' where location_code='".$locationcode."' and partcode='".$prodcode."'";
	$result=mysqli_query($link1,$query);
	//// check if query is not executed
    if (!$result) {
	     $flag = false;
         echo "Error details: " . mysqli_error($link1) . ".";
	}
	return $flag;
}

function approvalActivity($refno,$reftype,$refdate,$refstatus,$uid,$actionTaken,$remark,$systemIp,$link1,$errorflag){
	$todayDate=date("Y-m-d");
	$todayTime=date("H:i:s");
	$flag=$errorflag;
	$query="INSERT INTO approval_activity set ref_no='".$refno."',ref_type='".$reftype."',ref_date='".$refdate."',ref_status='".$refstatus."',entry_date='".$todayDate."',action_by='".$uid."',action_taken='".$actionTaken."',action_date='".$todayDate."',action_time='".$todayTime."',action_remark='".$remark."',action_ip='".$systemIp."'";
	$result=mysqli_query($link1,$query);
	//// check if query is not executed
	if (!$result) {
		$flag = false;
		echo "Error detailsAA: " . mysqli_error($link1) . ".";
	}
	return $flag;
}


//////// function to capture approval activities /////
function approvalActivitydms($refno,$refdate,$reqtype,$uid,$actionTaken,$actiondate,$actiontime,$actionrmk,$systemIp,$link1,$errorflag){
	$flag=$errorflag;
	$query="INSERT INTO approval_activities set ref_no='".$refno."',ref_date='".$refdate."',req_type='".$reqtype."',action_by='".$uid."',action_taken='".$actionTaken."',action_date='".$actiondate."',action_time='".$actiontime."',action_remark='".$actionrmk."',action_ip='".$systemIp."'";
	$result=mysqli_query($link1,$query);
	//// check if query is not executed
    if (!$result) {
	     $flag = false;
         echo "Error details: " . mysqli_error($link1) . ".";
	}
	return $flag;
}


 ///// written by shekhar on 19 feb 2019
function getProcessStatus($sid,$link1){
	$res = mysqli_query($link1,"select status_name from sf_process_status where id='".$sid."'");
	$row = mysqli_fetch_assoc($res);
	if($row['status_name']){
		return $row['status_name'];
	}else{
		return $sid;
	}
}

function get_status($status_id,$link1)
 {
	 $status=mysqli_query($link1,"select status_name from sf_status_master where id='".$status_id."'") or die(mysqli_error($link1));
	 $srow=mysqli_fetch_assoc($status);
	 $status_type=$srow['status_name'];
	 return $status_type;
 }
 
  function get_leadsource($id,$link1)
 {
	$sql=mysqli_query($link1,"select * from sf_source_master where id='".$id."'"); 
	$row=mysqli_fetch_assoc($sql);
	return $row['source'];
 }
 
 function get_communication($id,$link1)
 {
	$sql=mysqli_query($link1,"select * from sf_tbl_comm_type where id='".$id."'"); 
	$row=mysqli_fetch_assoc($sql);
	return $row['comm_type'];
 }
/////// function to capture daily activities /////

function dailyActivity($uid,$refno,$activityType,$actionTaken,$systemIp,$link1,$errorflag){

	$todayDate=date("Y-m-d");

	$todayTime=date("H:i:s");

	$flag=$errorflag;

	$query="INSERT INTO daily_activities set userid='".$uid."',ref_no='".$refno."',activity_type='".$activityType."',action_taken='".$actionTaken."',update_date='".$todayDate."',update_time='".$todayTime."',system_ip='".$systemIp."'";

	$result=mysqli_query($link1,$query);

	//// check if query is not executed

    if (!$result) {

	     $flag = false;

         echo "Error detailsDA: " . mysqli_error($link1) . ".";

	}

	return $flag;

}

function getdispatchstatus($var){
 if($var==1){
  $status="Pending";
 }else if($var==2){
  $status="Processed";
 }else if($var==3){
  $status="Dispatched";
 }else if($var==4){
  $status="Received";
 }else if($var==5){
  $status="Cancelled";
 }else if($var==6){
  $status="Partial Processed";
 }else if($var==7){
  $status="Pending For Approval";
 }else if($var==8){
  $status="Pending For Finance Approval";
 }else if($var==9){
  $status="Pending For Gate Entry";
 }else if($var==10){
  $status="Partial Received";
 }else if($var==11){
  $status="Missing";
 }
	else if($var==12){

		$status="CN Generated";

	}
	else if($var==13){

		$status="Pending for Receive";

	}
	else if($var==14){

		$status="Dealer Appointment Request Approved";

	}
	else if($var==15){

		$status="Dealer Appointment Request Rejected";

	}
	else if($var==16){

		$status="Dealer Creation Approved";

	}
	else if($var==17){

		$status="Dealer Creation Rejected";

	}else if($var==18){

		$status="Payment Confirmed";

	}
else if($var==19){

		$status="SAP Code Created";

	}
else if($var==20){

		$status="GO Live Done";

	}
else if($var==21){

		$status="Final ID Created";

	}
	else if($var == 'AC'){
	$status="Pending For Admin Approval";
	
	 }
	 else if($var == 'H'){
	$status="Dealer Creation Hold";
	
	 }
	else{

		$status="-";

	}

	return $status;

}
/////////// ///////

///// function to get address ////

function getLocationDispAddress($locid,$link1){

   $user_details=mysqli_fetch_array(mysqli_query($link1,"select locationname,address1,cityid,email,mobile,pincode,stateid from location_master where locationcode='".$locid."'"));

   $user_city=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where cityid='".$user_details['cityid']."' and stateid = '".$user_details['stateid']."' "));

if($user_city['city'] == ''){
        $city=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where newcityid='".$user_details['cityid']."'"));
		$citydata = $city['city'];
     }else {
	    $citydata = $user_city['city'];
	    }


$rtn_str=$user_details['locationname']."</br>".$user_details['address1'].",<br/>City:".$citydata.",<br/>Pincode:".$user_details['pincode']."</br>".$user_details['email']."</br>".$user_details['mobile'];

   return $rtn_str;

}

//////// set currency format /////

function currencyFormat($amttt){

	return "<i class='fa fa-inr' aria-hidden='true'></i> ".number_format($amttt,'2','.','');

}
/////////////////////

////// function to get inventory

function getInventory($locationcode,$partcode,$fields,$link1){

	$explodee=explode(",",$fields);

   	$user_details = mysqli_fetch_array(mysqli_query($link1,"select ".$fields." from client_inventory where location_code='".$locationcode."' and partcode='".$partcode."'"));

   	$rtn_str="";

   	for($k=0;$k < count($explodee);$k++){

    	if($rtn_str==""){

          $rtn_str.=$user_details[$k];

	   	}

       	else{

          $rtn_str.="~".$user_details[$k];

	   	}

   	}

   	return $rtn_str;

}


//////////////// FUnction for insert into store stock for Stock Leadger/////////////////

function stockLedger($inv_no,$inv_date,$itemcode,$from_party,$to_party,$stock_transfer,$stock_type,$type_name,$action_taken,$qty,$price,$create_by,$createdate,$createtime,$ip,$link1,$errorflag){

	$flag=$errorflag;
	if (strpos($to_party, '~') !== false) {
    	$expltopty = explode("~",$to_party);
		$toparty = $expltopty[0];
		$ownercode = $expltopty[1]; 
	}else{
		$toparty = $to_party;
		$ownercode = ""; 
	}
	
    $result=mysqli_query($link1,"insert into stock_ledger set reference_no='".$inv_no."',reference_date='".$inv_date."',partcode='".$itemcode."',from_party='".$from_party."', to_party='".$toparty."',owner_code='".$ownercode."',stock_transfer='".$stock_transfer."',stock_type='".$stock_type."',type_of_transfer='".$type_name."',action_taken='".$action_taken."',qty='".$qty."',rate='".$price."',create_by='".$create_by."',create_date='".$createdate."',create_time='".$createtime."',ip='".$ip."'");

	//// check if query is not executed

    if (!$result) {

	     $flag = false;


         echo "Error detailsSL: " . mysqli_error($link1) . "";

	}

	return $flag;

}


///// Function to get brand name on the brandid base//

function getBrandArray($link1){

	$arr_status = array();

	$result_set = mysqli_query($link1,"select brandid, brandname from brand_master") or die(mysqli_error($link1));

	while($row_set=mysqli_fetch_assoc($result_set)){

		$arr_status[$row_set['brandid']] = $row_set['brandname'];

	}

	return $arr_status;

}

///// Function to get product name on the productid base//

function getProductArray($link1){

	$arr_status = array();

	$result_set = mysqli_query($link1,"select productid, productname from product_master") or die(mysqli_error($link1));

	while($row_set=mysqli_fetch_assoc($result_set)){

		$arr_status[$row_set['productid']] = $row_set['productname'];

	}

	return $arr_status;

}


////////////////////////////////////////////// for color ///////////////// develop by 

function cellColor($cells,$color){

    global $objPHPExcel;



    $objPHPExcel->getActiveSheet()->getStyle($cells)->getFill()->applyFromArray(array(

        'type' => PHPExcel_Style_Fill::FILL_SOLID,

        'startcolor' => array(

             'rgb' => $color

        )

    ));

}



	function callHistory($job_no,$location_code,$status,$activity,$outcome,$updateby,$warrantystatus,$remark,$travelkm,$travel,$ip,$link1,$errorflag){
	
		$todayDate=date("Y-m-d");
	
		$todayTime=date("H:i:s");
	
		$flag=$errorflag;
	
		$query="INSERT INTO call_history set job_no='".$job_no."',location='".$location_code."',status='".$status."',activity='".$activity."',outcome='".$outcome."',updated_by='".$updateby."', warranty='".$warrantystatus."', remark='".$remark."', ip='".$ip."',travel_km='".$travelkm."',travel='".$travel."'";
	
		$result=mysqli_query($link1,$query);
	
		//// check if query is not executed
	
		if (!$result) {
	
			 $flag = false;
	
			 echo "Error detailsCH: " . mysqli_error($link1) . ".";
	
		}
	
		return $flag;
	
	}


	function getLocationAddress($locid,$link1){
	
	   $user_details=mysqli_fetch_array(mysqli_query($link1,"select locationname,address1,cityid,email,phone,gst_no,pincode from location_master where locationcode='$locid'"));
	
	$user_city=mysqli_fetch_array(mysqli_query($link1,"select city from city_master where cityid='$user_details[cityid]'"));
	
	$rtn_str=$user_details['locationname']."</br>".$user_details['address1'].",".$user_city['city'].",".$user_details['pincode']."</br>".$user_details['email']."</br>".$user_details['phone']."</br>".$user_details['gst_no'];
	
	   return $rtn_str;
	
	}

   /////////////////////////////////////////////////

///// Function to get job status name on the statusid base//

function getJobStatus($link1){

	$arr_status = array();

	$result_set = mysqli_query($link1,"select status_id, display_status, main_status_id from evr_jobstatus_master") or die(mysqli_error($link1));

	while($row_set=mysqli_fetch_assoc($result_set)){

		$arr_status[$row_set['status_id']][$row_set['main_status_id']] = $row_set['display_status'];

	}

	return $arr_status;

}

function evrcallHistory($job_no,$location_code,$status,$activity,$outcome,$updateby,$warrantystatus,$remark,$travelkm,$travel,$ip,$link1,$errorflag){

	$todayDate=date("Y-m-d");

	$todayTime=date("H:i:s");

	$flag=$errorflag;

	$query="INSERT INTO evr_call_history set job_no='".$job_no."',location_code='".$location_code."',status='".$status."',activity='".$activity."',outcome='".$outcome."',updated_by='".$updateby."', warranty_status='".$warrantystatus."', remark='".$remark."', ip='".$ip."',travel_km='".$travelkm."',travel='".$travel."'";

	$result=mysqli_query($link1,$query);

	//// check if query is not executed

    if (!$result) {

	     $flag = false;

         echo "Error Error detailsCH: " . mysqli_error($link1) . ".";

	}

	return $flag;

}

///////  added by priya on 15 feb 2021 //////////////////////
function fetchJobStatus($status, $link1){

	$arr_status = array();

	$result_set = mysqli_query($link1,"select status_id, display_status, main_status_id from evr_jobstatus_master where status_id = '".$status."' ") or die(mysqli_error($link1));

	while($row_set=mysqli_fetch_assoc($result_set)){

		$arr_status = $row_set['display_status'];

	}

	return $arr_status;

}
   
   ////////////////////////////////GET STOCK mOVEMENT//////////////


function stock_movement($partcode,$location_code,$type,$tracation_type,$fromdate,$todate,$s_type,$link1){

if($tracation_type == 'Faulty Part P2C Receive')
{
$stocktype = "Faulty";
}
else {
$stocktype =  "OK";
}

if($tracation_type != 'Stock Convert'){

if($s_type=='opening'){
$daterange = "create_date < '".$fromdate."' and stock_transfer='".$type."' and type_of_transfer='".$tracation_type."' and stock_type='".$stocktype."' ";
}else{
$daterange = "create_date  >= '".$fromdate."' and create_date  <= '".$todate."'  and stock_transfer='".$type."' and type_of_transfer='".$tracation_type."'  and stock_type='".$stocktype."'";
}
}
else {
if($s_type=='opening'){
$daterange = "create_date < '".$fromdate."' and  type_of_transfer='".$tracation_type."' and stock_type='".$type."' ";
}else{
$daterange = "create_date  >= '".$fromdate."' and create_date  <= '".$todate."'  and type_of_transfer='".$tracation_type."'  and stock_type='".$type."'";
}


}
	
     $query="select sum(qty) as tot_qty from stock_ledger where partcode='".$partcode."' and create_by='".$location_code."' and ".$daterange." group by partcode";

	$result=mysqli_query($link1,$query);
	$row=mysqli_fetch_array($result);

	//// check if query is not executed

    if (mysqli_num_rows($result)==0) {

	  $sum_qty=0;
	}
	else{
	$sum_qty=$row['tot_qty'];
	}

	return $sum_qty;

}

 /// functiom to get any party details///
function getAnyParty($code,$link1){
$str="";
$rs=mysqli_query($link1,"select customer_name,cityid,stateid,customer_id  from ev_customer_master  where customer_id='$code'")or die(mysqli_error($link1));
$rs_vend=mysqli_query($link1,"select name,cityid,stateid  from vender_master  where partyid='$code'")or die(mysqli_error($link1));
$rs_loc=mysqli_query($link1,"select locationname,cityid,stateid  from location_master  where locationcode='$code'")or die(mysqli_error($link1));
if(mysqli_num_rows($rs)>0){
$br=mysqli_fetch_array($rs);
$str.=$br[0].",".$br[1].",".$br[2].",".$br[3];
}
elseif(mysqli_num_rows($rs_vend)>0){
$br=mysqli_fetch_array($rs_vend);
$str.=$br[0].",".$br[1].",".$br[2].",".$code;
}
elseif(mysqli_num_rows($rs_loc)>0){
$br=mysqli_fetch_array($rs_loc);
$str.=$br[0].",".$br[1].",".$br[2].",".$code;
}
else {}
return $str;
}   
  
//////// function to capture call history  FOR EV END CUSTOMER/////

function callHistoryEVR($job_no,$location_code,$status,$activity,$outcome,$updateby,$warrantystatus,$remark,$travelkm,$travel,$ip,$link1,$errorflag){

	$todayDate=date("Y-m-d");

	$todayTime=date("H:i:s");

	$flag=$errorflag;

	$query="INSERT INTO evr_call_history set job_no='".$job_no."',location_code='".$location_code."',status='".$status."',activity='".$activity."',outcome='".$outcome."',updated_by='".$updateby."', warranty_status='".$warrantystatus."', remark='".$remark."', ip='".$ip."',travel_km='".$travelkm."',travel='".$travel."'";

	$result=mysqli_query($link1,$query);

	//// check if query is not executed

    if (!$result) {

	     $flag = false;

         echo "Error detailsCH: " . mysqli_error($link1) . ".";

	}

	return $flag;

}  

//////////// Function2 to release the purchase qty from current stock ////////
function releaseStock($locationcode,$prodcode,$okqty,$damageqty,$missingqty,$link1,$errorflag){
	$flag=$errorflag;
	$query="UPDATE client_inventory set okqty=okqty-'".$okqty."',broken=broken-'".$damageqty."',missing=missing-'".$missingqty."' where location_code='".$locationcode."' and partcode='".$prodcode."'";
	$result=mysqli_query($link1,$query);
	//// check if query is not executed
    if (!$result) {
	     $flag = false;
         echo "Error details: " . mysqli_error($link1) . ".";
	}
	return $flag;
}

//// get access state ////

function getAccessState($userid,$link1){

	$state_str="";

	$res_state=mysqli_query($link1,"select state from access_state where uid='".$userid."' and status='Y' group by state")or die(mysqli_error($link1));

	if(mysqli_num_rows($res_state)>0){

	while($row_state=mysqli_fetch_assoc($res_state)){
	
	$state_acc=mysqli_fetch_array(mysqli_query($link1,"Select stateid from state_master where  state='$row_state[state]' "));

	   if($state_str==""){

		   $state_str.="'".$state_acc['stateid']."'";

	   }else{

		   $state_str.=",'".$state_acc['stateid']."'";

	   }

	}

	}else{

		$state_str="''";

	}

	return $state_str;

}

function getCountryByState($link1, $countryid, $fields = [])
{
    $countryid = (int)$countryid;
    $states = trim(getAccessState($_SESSION['userid'], $link1));
    if (empty($states)) {
        return [];
    }
    // Agar fields empty ho to default *
    $fieldList = '*';
    if (!empty($fields) && is_array($fields)) {
        $fieldList = implode(', ', array_map('trim', $fields));
    }
    $sql = "SELECT $fieldList
            FROM state_master
            WHERE countryid = '$countryid'
            AND stateid IN ($states)
            ORDER BY state";

    $result = mysqli_query($link1, $sql);

    $data=[];
    while ($row = mysqli_fetch_assoc($result)) {
        $data[]=$row;
    }

    return $data;
}

function getStatebyCities($link1, $stateid, $fields = [])
{
    $stateid = (int)$stateid;

    $cities = getAccessCity($_SESSION['userid'], $link1);

    if (empty($cities)) {
        return [];
    }

    // Get only cityid column
    $cityIds = array_column($cities, 'cityid');

    // Quote values for SQL
    $cityIds = array_map(function ($id) use ($link1) {
        return "'" . mysqli_real_escape_string($link1, $id) . "'";
    }, $cityIds);

    $cityList = implode(',', $cityIds);

    // Fields
    if (is_string($fields) && !empty($fields)) {
        $fieldList = $fields;
    } elseif (is_array($fields) && !empty($fields)) {
        $fieldList = implode(', ', array_map('trim', $fields));
    } else {
        $fieldList = '*';
    }

    $sql = "SELECT $fieldList
            FROM city_master
            WHERE stateid = '$stateid'
            AND cityid IN ($cityList)
            ORDER BY city ASC";

    $result = mysqli_query($link1, $sql);

    $data = [];

    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }

    return $data;
}

function getAccessEng($userid,$link1){

	$eng_str="";
	
	$res_eng=mysqli_query($link1,"select engg from access_engg where uid='".$userid."' and status='Y' group by engg")or die(mysqli_error($link1));

	if(mysqli_num_rows($res_eng)>0){

	while($row_eng=mysqli_fetch_assoc($res_eng)){
	
    $state_acc=mysqli_fetch_array(mysqli_query($link1,"Select userid from user_master where  (usercode ='".$row_eng[engg]."' )"));
	   if($eng_str==""){

		   $eng_str.="'".$state_acc['userid']."'";

	   }else{

		   $eng_str.=",'".$state_acc['userid']."'";

	   }

	}

	}else{

		$eng_str="''";

	}

	return $eng_str;

}

function getAccessCity($userid, $link1)
{
    $city_str = [];

    $res_state = mysqli_query(
        $link1,
        "SELECT cityid
         FROM access_city
         WHERE uid='$userid'
         AND status='Y'
         GROUP BY cityid"
    ) or die(mysqli_error($link1));

    if (mysqli_num_rows($res_state) > 0) {

        while ($row_state = mysqli_fetch_assoc($res_state)) {

            $cityResult = mysqli_query(
                $link1,
                "SELECT id, cityid
                 FROM city_master
                 WHERE cityid='" . mysqli_real_escape_string($link1, $row_state['cityid']) . "'
                 ORDER BY id 
                 LIMIT 1"
            );

            if ($cityResult && mysqli_num_rows($cityResult) > 0) {

                $state_acc = mysqli_fetch_assoc($cityResult);

                $city_str[] = [
                    'id'     => $state_acc['id'],
                    'cityid' => $state_acc['cityid']
                ];
            }
        }
    }

    return $city_str;
}

function getCityName($link, $cityid)
{
    $cityid = mysqli_real_escape_string($link, $cityid);

    $sql = "SELECT city
            FROM city_master
            WHERE cityid = '$cityid'
            LIMIT 1";

    $result = mysqli_query($link, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['city'];
    }

    return "--";
}

function getAccessCitynew($userid,$link1){

	$city_str="";

	$res_state=mysqli_query($link1,"select cityid from access_city where uid='".$userid."' and status='Y' group by cityid")or die(mysqli_error($link1));
      //  $cityval_1 =  "0000";
	if(mysqli_num_rows($res_state)>0){

	while($row_state=mysqli_fetch_assoc($res_state)){

	$state_acc=mysqli_fetch_array(mysqli_query($link1,"Select cityid from city_master where  (cityid='".$row_state[cityid]."'  )"));

	   if($city_str==""){

		   $city_str.="'".$state_acc[cityid]."'";

	   }else{

		   $city_str.=",'".$state_acc[cityid]."'";

	   }

	}

	}else{

		$city_str="''";

	}

	return $city_str;

}


 function filo_details_asp($location_code,$partcode,$qty, $link1){
	$res_challan = mysqli_query($link1,"SELECT id,type,ref_sno,challan_no,partcode,price,sale_date,pty_receive_date,document_type,(okqty- fifi_ty) as qty FROM evr_fifo_list where location_code='".$location_code."' and partcode='".$partcode."' and okqty != fifi_ty ") or die(mysqli_error());
			$row_challan = mysqli_fetch_assoc($res_challan);
			
			return 		$return_data = $row_challan['challan_no']."~".$row_challan['qty']."~".$row_challan['price']."~".$row_challan['partcode']."~".$row_challan['pty_receive_date']."~".$row_challan['ref_sno']."~".$row_challan['sale_date']."~".$row_challan['id']."~".$doc_type[$k];
}



function filo_details($location_code,$partcode,$qty, $link1){
	///// check if any entry is found in JD
	///// make array of challan data qty for fifo
	$f_challan_no = array(); //// make array for challan no
	$f_partcode = array();  //// make array for partcode
	$f_qty = array();  		//// make array for qty
	$f_price = array();  	//// make array for price
	$f_date = array();
	$r_date = array(); 
	$r_type = array(); 
	$r_old_ref = array();  
	$doc_type = array(); 	//// make array for date 
	$return_data= array();	//// make array final result for return data
	/// check product item for deassinding order form billing product data
	//echo ""SELECT id,challan_no,partcode,price,sale_date,(okqty-return_qty_fifo) as qty FROM evr_billing_product_items where to_location='".$location_code."' and partcode='".$partcode."' and status='4' and  stock_type='".$stock_type."' and fifo_apply='Y' order by id desc"; 
	$res_challan = mysqli_query($link1,"SELECT id,type,ref_sno,challan_no,partcode,price,sale_date,pty_receive_date,document_type,(okqty- fifi_ty) as qty FROM fifo_list where location_code='".$location_code."' and partcode='".$partcode."' order by id desc") or die(mysqli_error());
			while($row_challan = mysqli_fetch_assoc($res_challan)){
			if($row_challan['qty']>0){
				 $f_challan_no[] = $row_challan['challan_no'];
				 $f_partcode[] = $row_challan['partcode'];
				 $f_qty[] = $row_challan['qty'];
				 $f_price[] = $row_challan['price'];
				 $f_date[] = $row_challan['sale_date'];
				 $f_id[] = $row_challan['ref_sno'];
				  $r_date[] = $row_challan['pty_receive_date'];
				  $r_type []= $row_challan['type'];
				  $r_old_ref[]=$row_challan['ref_sno'];
				  $doc_type[]= $row_challan['document_type'];
				 }
			}    
			        /// count all challan for partcode and qty present in  billing product data
					for($k=0; $k<count($f_challan_no) ; $k++){
					           ////// asign value in remaning qty from billing product qty 
					           $rem_qty=$f_qty[$k];
							        /////check post qty is less than present in remaing qty
									if($rem_qty > $qty){
										$return_data[] = $f_challan_no[$k]."~".$f_qty[$k]."~".$f_price[$k]."~".$f_partcode[$k]."~".$f_date[$k]."~".$f_id[$k]."~".$r_date[$k]."~".$r_type[$k]."~".$r_old_ref[$k]."~".$doc_type[$k];
										break;
									}
									 /////check post qty is equal present in remaing qty
									 else if($rem_qty == $qty){
										$return_data[] = $f_challan_no[$k]."~".$f_qty[$k]."~".$f_price[$k]."~".$f_partcode[$k]."~".$f_date[$k]."~".$f_id[$k]."~".$r_date[$k]."~".$r_type[$k]."~".$r_old_ref[$k]."~".$doc_type[$k];
										break;
										
									}else{
										$return_data[] = $f_challan_no[$k]."~".$f_qty[$k]."~".$f_price[$k]."~".$f_partcode[$k]."~".$f_date[$k]."~".$f_id[$k]."~".$r_date[$k]."~".$r_type[$k]."~".$r_old_ref[$k]."~".$doc_type[$k];
										$qty = $qty - $rem_qty;				
									}
					
					}
					return $return_data;
}
///// COMPLAINT HISTORY \\\\\
function storeUserHistory($link1,$userid,$activity,$updateby,$ip){

mysqli_query($link1,"insert into user_history set userid='".$userid."', activity='".$activity."', update_by ='".$updateby."', ip='".$ip."'")or die(mysqli_error($link1));
}

/////// function to send SMS written by shekhar on 20 april 2021
function sendSMSByURL($mobile_no,$msg,$templateid){
	$curl = curl_init();
	curl_setopt_array($curl, array(
	CURLOPT_URL =>'http://125.16.147.178/VoicenSMS/webresources/CreateSMSCampaignGet?ukey=DM7NLCGXBXHsbSWHL6UXkzfJN&msisdn='.$mobile_no.'&language=0&credittype=2&senderid=OKAYAG&templateid='.$templateid.'&message='.urlencode($msg).'&filetype=2',
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'GET',
	));
	$response = curl_exec($curl);
	curl_close($curl);
	////// check whether response is ok or not so we will take last 10 character sub string from response it should be in today date format like YYYY_MM_DD
	$respdate = substr($response,-10);
	if($respdate == date("Y_m_d")){
		return "1~".$response;
	}else{
		return "0~Bad URL";
	}
}

/////// function to send SMS written by shekhar on 20 april 2021
function sendSMSByURLClosure($mobile_no,$msg){
	$curl = curl_init();
	curl_setopt_array($curl, array(
	CURLOPT_URL =>'http://125.16.147.178/VoicenSMS/webresources/CreateSMSCampaignGet?ukey=DM7NLCGXBXHsbSWHL6UXkzfJN&msisdn='.$mobile_no.'&language=0&credittype=7&senderid=OKAYAP&templateid=29333&message='.urlencode($msg).'&filetype=2',
	
	
	  CURLOPT_RETURNTRANSFER => true,
	  CURLOPT_ENCODING => '',
	  CURLOPT_MAXREDIRS => 10,
	  CURLOPT_TIMEOUT => 0,
	  CURLOPT_FOLLOWLOCATION => true,
	  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
	  CURLOPT_CUSTOMREQUEST => 'GET',
	));
	$response = curl_exec($curl);
	curl_close($curl);
	////// check whether response is ok or not so we will take last 10 character sub string from response it should be in today date format like YYYY_MM_DD
	$respdate = substr($response,-10);
	if($respdate == date("Y_m_d")){
		return "1~".$response;
	}else{
		return "0~Bad URL";
	}
}

function timeDiff($time1, $time2, $precision = 6) {
    // If not numeric then convert texts to unix timestamps
    if (!is_int($time1)) {
      $time1 = strtotime($time1);
    }
    if (!is_int($time2)) {
      $time2 = strtotime($time2);
    }
    // If time1 is bigger than time2
    // Then swap time1 and time2
    if ($time1 > $time2) {
      $ttime = $time1;
      $time1 = $time2;
      $time2 = $ttime;
    }
}


###################### check whether user has acces to tab or not ##################################################

function is_access_allowed_v3($link1, $fun_id, $for, $user, $usertype)
{
    $resp = false;

    $fun_id = mysqli_real_escape_string($link1, $fun_id);
    $user   = mysqli_real_escape_string($link1, $user);

    if ($for == "u") {
        $sql = "SELECT * FROM access_rights_master
                WHERE uid LIKE '$user'
                AND task_id LIKE '$fun_id'
                AND status LIKE 'Y'";
    }
    /*
    elseif ($for == "l" && $usertype == NULL) {
        $sql = "SELECT * FROM access_report
                WHERE uid LIKE '$user'
                AND report_id LIKE '$fun_id'
                AND status LIKE 'Y'";
    }
    */
    elseif ($for == "a") {
        $sql = "SELECT * FROM access_master_mgt
                WHERE uid LIKE '$user'
                AND report_id LIKE '$fun_id'
                AND status LIKE 'Y'";
    }
    elseif ($for == "d") {
        $sql = "SELECT * FROM access_tab
                WHERE userid LIKE '$user'
                AND tabid LIKE '$fun_id'
                AND status LIKE '1'";
    }
    else {
        return $resp;
    }

    $res = mysqli_query($link1, $sql) or die(mysqli_error($link1));

    if ($res && mysqli_num_rows($res) > 0) {
        $resp = true;
    }

    return $resp;
}
function access_check_v3($link1, $fun_arr, $userid = '', $usertype)
{
    $resp = false;

    foreach ($fun_arr as $for => $fun_ids) {
        foreach ($fun_ids as $fun_id) {
            $ac_ver = is_access_allowed_v3($link1, $fun_id, $for, $userid, $usertype);
            if ($ac_ver === true) {
                $resp = true;
                break;
            }
        }

        if ($resp === true) {
            break;
        }
    }

    if ($resp === false) {

        $sessionUser = mysqli_real_escape_string($link1, $_SESSION['userid'] ?? '');
        $remoteIp    = mysqli_real_escape_string($link1, $_SERVER['REMOTE_ADDR'] ?? '');
        $browser     = mysqli_real_escape_string($link1, $_SERVER['HTTP_USER_AGENT'] ?? '');

        $req_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http")
            . "://" . ($_SERVER['HTTP_HOST'] ?? '') . ($_SERVER['REQUEST_URI'] ?? '');

        $req_link = mysqli_real_escape_string($link1, $req_link);

        echo '<div style="text-align:center;color:#ff4e4e;margin:60px 0px;">
                <h2>CAUTION!</h2><br>
                Our system has detected you are trying to do an unauthorised activity.
                Please don\'t do this again. your id is deactivate now so please contact to administration to activate your id.
                <br><br>
                <span style="color:#756e6e;">
                    User: ' . htmlspecialchars($_SESSION['userid'] ?? '') . ' |
                    IP: ' . htmlspecialchars($_SERVER['REMOTE_ADDR'] ?? '') . ' |
                    Activity Time: ' . date("Y-m-d H:i:s") . '
                </span>
              </div>';

        mysqli_query(
            $link1,
            "INSERT INTO log_unauth_act
             SET userid='$sessionUser',
                 url='$req_link',
                 datetime='" . date("Y-m-d H:i:s") . "',
                 ip='$remoteIp',
                 browser='$browser'"
        );

        $checkUser = mysqli_query(
            $link1,
            "SELECT usercode
             FROM user_master
             WHERE usercode='$sessionUser'
             AND create_by NOT LIKE 'ML%'"
        );

        if ($checkUser && mysqli_num_rows($checkUser) > 0) {

            mysqli_query(
                $link1,
                "UPDATE user_master
                 SET status='D'
                 WHERE usercode='$sessionUser'"
            );

        } else {

            mysqli_query(
                $link1,
                "UPDATE location_master
                 SET status='D'
                 WHERE locationcode='$sessionUser'"
            );
        }

        mysqli_query(
            $link1,
            "INSERT INTO daily_activities
             SET userid='$sessionUser',
                 ref_no='$sessionUser',
                 activity_type='Unauthorised Page Access',
                 action_taken='Deactive',
                 update_date='" . date("Y-m-d") . "',
                 update_time='" . date("H:i:s") . "',
                 system_ip='$remoteIp'"
        );

        session_destroy();
    }

    return $resp;
}

function sendSMSByURLN($mobile_no, $msg, $templateid)
{
    $mobile_no = rawurlencode(trim($mobile_no));
    $templateid = rawurlencode(trim($templateid));

    $url = "http://125.16.147.178/VoicenSMS/webresources/CreateSMSCampaignGet"
        . "?ukey=DM7NLCGXBXHsbSWHL6UXkzfJN"
        . "&msisdn=" . $mobile_no
        . "&language=0"
        . "&credittype=7"
        . "&senderid=OKAYAG"
        . "&templateid=" . $templateid
        . "&message=" . urlencode($msg)
        . "&filetype=2";

    $curl = curl_init();

    curl_setopt_array($curl, array(
        CURLOPT_URL => $url,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 30,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
    ));

    $response = curl_exec($curl);

    if ($response === false) {
        $error = curl_error($curl);
        curl_close($curl);
        return "0~" . $error;
    }

    curl_close($curl);

    // Check whether response contains today's date at the end (YYYY_MM_DD)
    $respdate = substr(trim($response), -10);

    if ($respdate === date("Y_m_d")) {
        return "1~" . $response;
    }

    return "0~Bad URL";
}

function callHistoryTRC($job_no, $location_code, $status, $activity, $outcome, $updateby, $warrantystatus, $remark, $travelkm, $travel, $ip, $link1, $errorflag)
{
    $todayDate = date("Y-m-d");
    $todayTime = date("H:i:s");
    $flag = $errorflag;

    $job_no         = mysqli_real_escape_string($link1, $job_no);
    $location_code  = mysqli_real_escape_string($link1, $location_code);
    $status         = mysqli_real_escape_string($link1, $status);
    $activity       = mysqli_real_escape_string($link1, $activity);
    $outcome        = mysqli_real_escape_string($link1, $outcome);
    $updateby       = mysqli_real_escape_string($link1, $updateby);
    $warrantystatus = mysqli_real_escape_string($link1, $warrantystatus);
    $remark         = mysqli_real_escape_string($link1, $remark);
    $travelkm       = mysqli_real_escape_string($link1, $travelkm);
    $travel         = mysqli_real_escape_string($link1, $travel);
    $ip             = mysqli_real_escape_string($link1, $ip);

    $query = "INSERT INTO call_history_trc SET
                job_no='$job_no',
                location_code='$location_code',
                status='$status',
                activity='$activity',
                outcome='$outcome',
                updated_by='$updateby',
                warranty_status='$warrantystatus',
                remark='$remark',
                ip='$ip',
                travel_km='$travelkm',
                travel='$travel'";

    $result = mysqli_query($link1, $query);
    if (!$result) {
        $flag = false;
     //   echo "Error detailsCH: " . mysqli_error($link1) . ".";
    }

    return $flag;
}

?>

