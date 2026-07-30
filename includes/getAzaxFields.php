<?php

require_once("dbconnect.php");

session_start();



//////////////////  Get state by selecting country dropdown

if($_POST['cntryid']){
     echo "<select name='locationstate' id='locationstate' class='form-control required' onchange='get_citydiv();get_distdiv();' required><option value=''>--Please Select--</option>";

     $state_query="select stateid, state from state_master where countryid='".$_POST['cntryid']."' order by state";
     $state_res=mysqli_query($link1,$state_query);
     while($row_res = mysqli_fetch_array($state_res)){
           echo "<option value='".$row_res['stateid']."'>";
           echo $row_res['state']."</option>";
	 }
     echo "</select>";
}

if($_POST['zone']){
     echo "<select name='locationstate' id='locationstate' class='form-control required' onchange='get_citydiv();get_disdiv();' required><option value=''>--Please Select--</option>";

     $state_query="select stateid, state from state_master where zoneid='".$_POST['zone']."' order by state";
     $state_res=mysqli_query($link1,$state_query);
     while($row_res = mysqli_fetch_array($state_res)){
           echo "<option value='".$row_res['stateid']."'>";
           echo $row_res['state']."</option>";
	 }
     echo "</select>";
}

if($_POST['saleszone']){
     echo "<select name='locationstate' id='locationstate' class='form-control required' onchange='get_citydiv();get_disdiv();' required><option value=''>--Please Select--</option>";

     $state_query="select stateid, state from state_master where sales_zoneid ='".$_POST['saleszone']."' order by state";
     $state_res=mysqli_query($link1,$state_query);
     while($row_res = mysqli_fetch_array($state_res)){
           echo "<option value='".$row_res['stateid']."'>";
           echo $row_res['state']."</option>";
	 }
     echo "</select>";
}

if($_POST['districtstate']){
     echo "<select  name='locationdistrict' id='locationdistrict' class='form-control required' required><option value=''>--Please Select--</option>";
      $city_query="SELECT districtid, district FROM district_master where stateid='".$_POST['districtstate']."'  order by district";
     $city_res=mysqli_query($link1,$city_query);
     while($row_city = mysqli_fetch_array($city_res)){
           echo "<option value='".$row_city['districtid']."'>";
           echo $row_city['district']."</option>";

	 }
           echo "<option value='Others'>Others</option>";
      echo "</select>";

}

if($_POST['scmvalidate']){
	$res_prod = mysqli_query($link1,"select scm_code from evr_jobsheet_data  where scm_code = '".$_POST['scmvalidate']."' and job_no = '".$_POST['job_no']."'  ");
	$count_acees = mysqli_fetch_array($res_prod);
	if($count_acees['scm_code'] == $_POST['scmvalidate']){
		$data = "Yes";
	}else{
		$data = "No";
	}
	echo $data;
}

//////////////////  Get city by selecting state	dropdown
if($_POST['state']){
     echo "<select  name='locationcity' id='locationcity' class='form-control required' required><option value=''>--Please Select--</option>";
      $city_query="SELECT cityid, city FROM city_master where stateid='".$_POST['state']."' group by city order by city";
     $city_res=mysqli_query($link1,$city_query);
     while($row_city = mysqli_fetch_array($city_res)){
           echo "<option value='".$row_city['cityid']."'>";
           echo $row_city['city']."</option>";

	 }
           echo "<option value='Others'>Others</option>";
      echo "</select>";

}

if($_POST['sf_reason']){

  if($_POST['sf_reason'] == '9' && $_POST['userval'] != ''){
     $usertye = " and lead_type = '".$_POST['userval']."'";
   }else {
     $usertye = "and 1";
     }
	
	if($_POST['pur_int'] != ''){
     $interest_pur = " and interested_purchase = '".$_POST['pur_int']."'";
   }else {
     $interest_pur = "";
     }

echo "<select  name='sf_reason' id='sf_reason' class='form-control'><option value=''>Please Select </option>";
	 $location_query = "SELECT * FROM sf_reason_master where lead_status='".$_POST['sf_reason']."' and status = 'Y' $usertye  $interest_pur order by reason";
    $loc_res=mysqli_query($link1,$location_query);
    while($loc_info = mysqli_fetch_array($loc_res)){
    	echo "<option value='".$loc_info['reason']."'>";
        echo $loc_info['reason']."</option>";
	}
    echo "</select>";
}

if($_POST['district']){
     echo "<select  name='locationdistrict' id='locationdistrict' class='form-control required' required><option value=''>--Please Select--</option>";
      $city_query="SELECT districtid, district FROM district_master where stateid='".$_POST['state']."'  order by district";
     $city_res=mysqli_query($link1,$city_query);
     while($row_city = mysqli_fetch_array($city_res)){
           echo "<option value='".$row_city['districtid']."'>";
           echo $row_city['district']."</option>";

	 }
           echo "<option value='Others'>Others</option>";
      echo "</select>";

}

//////////  get discount ////////////////////////////////////////////
if($_POST['discount']){

     $acc_query="SELECT discount FROM discount_master where userid = '".$_POST['discount']."'  ";
     $acc_res=mysqli_query($link1,$acc_query);
     $row_acc = mysqli_fetch_array($acc_res);

     echo $row_acc['discount'];


}



/////////////// new function for product  //////////////////////////////////////////////////////////////////
 
 if($_POST['categorydata23']){

$indx  =$_POST['indxx'];

if($indx!=""){

  echo "<select  name='prod_code[$indx]' id='prod_code[$indx]' class='form-control selectpicker'  data-live-search='true' onChange='getmodel($indx);'><option value='' >Please Select Category</option>";

   $acc_query="SELECT distinct(productid),productname FROM product_master where categoryid ='".$_POST['categorydata23']."'  and status='A' ";

     $acc_res=mysqli_query($link1,$acc_query);

     while($row_acc = mysqli_fetch_array($acc_res)){

           echo "<option value='".$row_acc['productid']."'>";

           echo $row_acc['productname'].'('.$row_acc['productid'].')'."</option>";

	 }

      echo "</select>~".$_POST['indxx'];
	   }
}
 
////////////////////////////////////////////////////////////////////////////////////////////////////////////
//////////////////  Check duplicate SAP Code
if($_POST['sapcode']){
	// echo "akl";
	 //echo "SELECT locationid from location_master where sapcode='".strtoupper($_POST['sapcode'])."'";
	$sapcode_query="SELECT locationid from location_master where sapcode='".strtoupper($_POST['sapcode'])."'";
	$sapcode_res=mysqli_query($link1,$sapcode_query);
	$sapcode_row = mysqli_num_rows($sapcode_res);
	echo $sapcode_row;
}



/////////////// new function for product  //////////////////////////////////////////////////////////////////
 
 if($_POST['bankid']){


   $acc_query="SELECT account_no FROM bank_master where id ='".$_POST['bankid']."'  and status='A' ";

     $acc_res=mysqli_query($link1,$acc_query);

    $row_acc = mysqli_fetch_array($acc_res);


      echo $row_acc['account_no'];



}
 
////////////////////////////////////////////////////////////////////////////////////////////////////////////
if($_POST["scanimeisale"]){
	//echo "SELECT id,owner_code,prod_code,imei1 FROM billing_imei_data WHERE imei1 = '".$_POST["scanimei"]."' order by id desc".$_POST['reqowner'];
	$res_imei = mysqli_query($link1,"SELECT id,owner_code,prod_code,imei1, battery_no , motar_no , charger_no , controller_no FROM billing_imei_data WHERE imei1 = '".$_POST["scanimeisale"]."' order by id desc");
	if(mysqli_num_rows($res_imei)>0){
		$row_imei = mysqli_fetch_assoc($res_imei);
		///// check IMEI owner
		//echo $_POST['reqowner']." == ".$row_imei["owner_code"]."<br><br>";
		if($_POST['reqowner'] == $row_imei["owner_code"]){
			///// check IMEI belongs to requested model
			if($_POST['reqmodel'] == $row_imei["prod_code"]){
				//echo "Correct~".$_POST["indx"]."~success~fa-check-circle";
                         echo "Correct~".$_POST["indx"]."~success~fa-check-circle~$row_imei[battery_no]~$row_imei[motar_no]~$row_imei[charger_no]~$row_imei[controller_no]";
			}else{
				echo "Wrong IMEI picked~".$_POST["indx"]."~warning~fa-exclamation";	
			}
		}else{
			echo "Not in stock~".$_POST["indx"]."~danger~fa-ban";
		}
	}else{
		echo "Not found in DB~".$_POST["indx"]."~danger~fa-ban";
	}
}


////////////  new function for model ///////////////////////////////////////////////////////////



if($_POST['productinfo']){

$indx  =$_POST['indxx'];

if($indx!=""){

  echo "<select  name='model[$indx]' id='model[$indx]' class='form-control selectpicker'  data-live-search='true'><option value='' >Please Select Model</option>";

    $acc_query="SELECT distinct(modelcode),model FROM model_master where modeltype ='".$_POST['productinfo']."' and productid = '".$_POST['categorydata']."'  and status='A' ";

     $acc_res=mysqli_query($link1,$acc_query);

     while($row_acc = mysqli_fetch_array($acc_res)){

           echo "<option value='".$row_acc['modelcode']."'>";

           echo $row_acc['model'].'('.$row_acc['modelcode'].')'."</option>";



	 }



      echo "</select>~".$_POST['indxx'];



	   }
	   }  
 
 
 
 
 
 //////////////////////////////////////////////////////////////////////////////////////////////////////////////



if($_POST['statemanual']){



     echo "<select  name='locationcity' id='locationcity' class='form-control required'   onChange='get_cityArea()' required><option value=''>--Please Select--</option>";



     $city_query="SELECT cityid, city FROM city_master where stateid='".$_POST['statemanual']."' group by city order by city";



     $city_res=mysqli_query($link1,$city_query);



     while($row_city = mysqli_fetch_array($city_res)){



           echo "<option value='".$row_city['cityid']."'>";



           echo $row_city['city']."</option>";



	 }



           echo "<option value='Others'>Others</option>";



     echo "</select>";



}

/////////////////////////Tag Repalcement/////////////////////

if($_POST['replacemodel_eng']){



	echo "<select name='rep_part' class='required form-control' id='rep_part' style='width:150px;' onChange='getstock(this.value);'><option value=''>Please Select Type</option>";



	//$sql_rplc = "SELECT partcode,part_name FROM partcode_master where model_id like '%".$_POST['replacemodel']."%' and status='1' and part_category in ('BOX','UNIT')";

	 $sql_rplc = "SELECT ci.partcode, pm.part_name, pm.customer_price, ci.okqty, pm.vendor_partcode FROM user_inventory ci, partcode_master pm where ci.partcode=pm.partcode and pm.model_id like '%".$_POST['modelcode']."%' and pm.part_category in ('TAG') and  ci.okqty > 0  and ci.location_code='".$_POST['locationcode']."' and ci.locationuser_code ='".$_POST['eng_id']."' order by pm.part_name";



	$res_rplc = mysqli_query($link1,$sql_rplc);



	while($row_rplc = mysqli_fetch_array($res_rplc)){



		echo "<option value='".$row_rplc[0]."'>";



		echo $row_rplc[1].'('.$row_rplc[4].')'." | ".$row_rplc[0]."</option>";



	}



	echo "</select>";



}

/////////////////////////// TAG Serail No/////////////////
if($_POST['replacTagNo']){



	echo "<select name='rep_tagno' class='required form-control' id='rep_tagno' style='width:150px;' ><option value=''>Please Tag</option>";



	//$sql_rplc = "SELECT partcode,part_name FROM partcode_master where model_id like '%".$_POST['replacemodel']."%' and status='1' and part_category in ('BOX','UNIT')";

	$sql_rplc = "SELECT imei1 from imei_details_eng where status='1' and partcode='".$_POST['replacTagNo']."' and locationuser_code='".$_POST['eng_id']."' and location_code='".$_POST['locationcode']."' and stock_type='ok'";



	$res_rplc = mysqli_query($link1,$sql_rplc);



	while($row_rplc = mysqli_fetch_array($res_rplc)){



		echo "<option value='".$row_rplc['imei1']."'>";



		echo $row_rplc['imei1']."</option>";



	}



	echo "</select>";



}

//////////////////  Get model on basis of product and brand dropdown///// develope by vikas



if($_POST['modelinfostn']){



$indx  =$_POST['indxx'];

 $stocktype  = $_POST['stocktype'];

     echo "<select  name='partcode[$indx]' id='partcode[$indx]' class='form-control selectpicker' data-live-search='true' onChange='getAvlStk($indx)'><option value='' >Please Select Partcode</option>";

  $acc_query="select partcode, partname,brand_id from part_master where modelid Like '%".$_POST['modelinfostn']."%' and status='A' and partcode in( select partcode from client_inventory where location_code='".$_SESSION['userid']."' and okqty > 0) group by partcode order by partname";



     $acc_res=mysqli_query($link1,$acc_query);

     while($row_acc = mysqli_fetch_array($acc_res)){
           echo "<option value='".$row_acc['partcode']."'>";

           echo $row_acc['partname']."(". $row_acc['partcode'].")</option>";
	 }

    echo "</select>~".$_POST['indxx'];



}


/////////////////////////////////////////////////////////////user stock partcode////////////////////////////////

if($_POST['modelinfostneng']){
 $indx  =$_POST['indxx'];
 $stocktype  = $_POST['stocktype'];

     echo "<select  name='partcode[$indx]' id='partcode[$indx]' class='form-control selectpicker'  onChange='getAvlStk($indx)'><option value='' >Please Select Partcode</option>";
  $acc_query="select partcode, partname,brand_id from part_master where modelid Like '%".$_POST['modelinfostneng']."%' and status='A' and partcode in( select partcode from user_inventory where locationuser_code ='".$_POST['usercode']."' and okqty > 0) group by partcode order by partname";

     $acc_res=mysqli_query($link1,$acc_query);
     while($row_acc = mysqli_fetch_array($acc_res)){
           echo "<option value='".$row_acc['partcode']."'>";
           echo $row_acc['partname']."(". $row_acc['partcode'].")</option>";
	 }

    echo "</select>~".$_POST['indxx'];
}

//////////////////  Get district by selecting state	dropdown
if($_POST['state2']){



     echo "<select  name='locationdistrict' id='locationdistrict' class='form-control required' required><option value=''>--Please Select--</option>";



     $city_query="SELECT districtid, district FROM district_master where stateid='".$_POST['state2']."'  group by district order by district";



     $city_res=mysqli_query($link1,$city_query);



     while($row_city = mysqli_fetch_array($city_res)){



           echo "<option value='".$row_city['districtid']."'>";



           echo $row_city['district']."</option>";



	 }



           echo "<option value='Others'>Others</option>";



     echo "</select>";



}

/////////////   get available stock and part description for stock adjustment////////////////////
 
 if($_POST['avlstock']){
 
    $stk_query="SELECT okqty, broken, missing FROM client_inventory where  partcode='".$_POST['avlstock']."' and location_code='".$_POST['location']."'";

     $stk_res=mysqli_query($link1,$stk_query);

	 $stk_row = mysqli_fetch_array($stk_res);
	 
	 $sql = mysqli_fetch_array(mysqli_query($link1,"select partname,hsn_code,mileage from part_master where partcode = '".$_POST['avlstock']."' "));

	 echo $stk_row[0]."~".$stk_row[1]."~".$stk_row[2]."~".$sql[0]."~".$_POST['indxx']."~".$sql['partname']."~".$sql['hsn_code']."~".$sql['mileage'];
}
//////////////////  Get Parent Location by selecting location type dropdown
if($_POST['loctype']){



     echo "<select  name='parentid' id='parentid' class='form-control required' required><option value=''>--Please Select--</option>";



     $parent_query="SELECT uid,name,city,state FROM asc_master where user_level<'".$_POST['loctype']."' order by id_type,name";



     $parent_res=mysqli_query($link1,$parent_query);



     while($row_parent = mysqli_fetch_array($parent_res)){



           echo "<option value='".$row_parent[uid]."'>";



           echo $row_parent['name'].",".$row_parent['city'].",".$row_parent['state']."</option>";



	 }



	 echo "<option value='NONE'>NONE</option>";



	       //if($_POST['loctype']==1){ echo "<option value='NONE'>NONE</option>";}



     echo "</select>";



}

////////////////////////////Stock List updated/////////////////////////////





 if($_POST['modelbilling']){



	$indx=$_POST['indxx'];

 	if($_REQUEST['dup_part']!=""){

		 	$dup_part="and partcode not in('".$_REQUEST['dup_part']."')";

		 }else{

			 $dup_part="";

		 }

$stocktype=$_REQUEST[stock];

     echo "<select  name='partcode[$indx]' id='partcode[$indx]' class='form-control selectpicker' data-live-search='true' onChange='getAvlStk($indx)' style='width:60px;text-align:left;padding: 2px'><option value='' >Please Select Partcode</option>";



  $acc_query="select partcode, partname,brand_id, partcode from part_master where modelid Like '%".$_POST['modelbilling']."%' and partcode in( select partcode from client_inventory where location_code='".$_SESSION['userid']."' and okqty > 0) ".$dup_part." group by partcode order by partname ";



     $acc_res=mysqli_query($link1,$acc_query);



     while($row_acc = mysqli_fetch_array($acc_res)){



           echo "<option value='".$row_acc['partcode']."'>";



           echo $row_acc['partname']."(".$row_acc['partcode'].")</option>";



	 }



      echo "</select>~".$indx;







}



if($_POST['stocklist']){



    $stk_query="update  client_inventory set list_qty='".$_POST['stocklist']."',list_price='".$_POST['lprice']."'  where  id='".$_POST['indxx']."' and location_code='".$_POST['location']."'";



     $stk_res=mysqli_query($link1,$stk_query);



	



	 echo "Updated"."~".$_POST['indxx'];



}

//////////////////  Get available stock of product for selected location ///// develope by priya



if($_POST['locstk']){

     $stk_query="SELECT ".$_POST['stktype']." FROM client_inventory where  partcode='".$_POST['locstk']."' and location_code='".$_POST['location']."'";
     $stk_res=mysqli_query($link1,$stk_query);
	 $stk_row = mysqli_fetch_array($stk_res);
     
	////////   fetch price of partcode ///////////////////////////////
	//$price = mysqli_fetch_array(mysql_query($link1 ," select asp_price   from part_master where partcode = '".$_POST['locstk']."' "));


	 echo $stk_row[0]."~".$_POST['indxx']."~".$price['asp_price'];



}

//////////////////  Get available stock of product for selected location ///// develope by priya



if($_POST['userstk']){



    $stk_query="SELECT ".$_POST['stktype']." FROM user_inventory where  partcode='".$_POST['userstk']."' and locationuser_code='".$_POST['location']."'";



     $stk_res=mysqli_query($link1,$stk_query);



	 $stk_row = mysqli_fetch_array($stk_res);



	 echo $stk_row[0]."~".$_POST['indxx'];



}


//////////////////  Get brand on basis of product  dropdown///// develope by priya



if($_POST['productid']){



$indx  =$_POST['indxx'];



     echo "<select  name='brand[$indx]' id='brand[$indx]' class='form-control selectpicker'  onChange='getmodel($indx);'><option value='' >Please Select Brand</option>";



 $acc_query="SELECT distinct(brand_id) FROM model_master where product_id ='".$_POST['productid']."'  and status='1' ";



     $acc_res=mysqli_query($link1,$acc_query);



     while($row_acc = mysqli_fetch_array($acc_res)){



	$brand =mysqli_query($link1 ,"select * from brand_master where  	brand_id= '$row_acc[brand_id]' ");



	 while($b = mysqli_fetch_array($brand)){



           echo "<option value='".$b['brand_id']."'>";



           echo $b['brand'].'('.$b['brand_id'].')'."</option>";



		   }



	 }



     echo "</select>~".$_POST['indxx'];







}



//////////////////  Get model on basis of product  and brand dropdown///// develope by priya



if($_POST['brandinfo']){

$indx  =$_POST['indxx'];

if($indx!=""){

  echo "<select  name='model[$indx]' id='model[$indx]' class='form-control selectpicker'  data-live-search='true' onChange='getpartcode($indx);'><option value='' >Please Select Model</option>";

   $acc_query="SELECT distinct(modelcode),model FROM model_master where productid ='".$_POST['productinfo']."'  and brand_id = '".$_POST['brandinfo']."' and status='A' ";

     $acc_res=mysqli_query($link1,$acc_query);

     while($row_acc = mysqli_fetch_array($acc_res)){

           echo "<option value='".$row_acc['modelcode']."'>";

           echo $row_acc['model'].'('.$row_acc['modelcode'].')'."</option>";



	 }



      echo "</select>~".$_POST['indxx'];



	   }



	  else



	  {



	   echo "<select  name='model' id='model' class='form-control'><option value=''>Please Select Model</option>";



 $acc_query="SELECT distinct(modelcode),model FROM model_master where productid ='".$_POST['productinfo']."'  and brand_id = '".$_POST['brandinfo']."' and status='A' ";



     $acc_res=mysqli_query($link1,$acc_query);



     while($row_acc = mysqli_fetch_array($acc_res)){



           echo "<option value='".$row_acc['modelcode']."'>";



           echo $row_acc['model'].'('.$row_acc['modelcode'].')'."</option>";



	 }



      echo "</select>";	  



	  }











}





////// get stock with Price status on the basis of partcode DEVELOP BY JITENDER 



if($_POST['partcodestkPrice']){

	$res_stock = mysqli_query($link1,"select ".$_POST['stk_type']." from client_inventory where location_code='".$_POST['locationcode']."' and partcode='".$_POST['partcodestkPrice']."'");



	$row_stock = mysqli_fetch_array($res_stock);



	

	$price=mysqli_query($link1,"select  location_price , asp_price  from part_master where  partcode='".$_POST['partcodestkPrice']."'");

	$row_price = mysqli_fetch_array($price);



	if(mysqli_num_rows($res_stock)!=0 ){

		

		$stk=$row_stock[0];

		}

		else{ 

		$stk= 0;

		}

		
            echo  $stk."~".$_POST['indxx']."~".$row_price[0]."~".$row_price[1] ;



}





//////////////////  Get model on basis of product and brand dropdown///// develope by priya



if($_POST['modelinfo']){

$indx  =$_POST['indxx'];



     echo "<select  name='partcode[$indx]' id='partcode[$indx]' class='form-control selectpicker' data-live-search='true' onChange='getAvlStk($indx)'><option value='' >Please Select Partcode</option>";


echo "SELECT partcode, partname  FROM part_master where status='A' and modelid like '%".$_POST['modelinfo']."%'";
  $acc_query="SELECT partcode, partname  FROM part_master where status='A' and modelid like '%".$_POST['modelinfo']."%'";



     $acc_res=mysqli_query($link1,$acc_query);



     while($row_acc = mysqli_fetch_array($acc_res)){



           echo "<option value='".$row_acc['partcode']."'>";



           echo $row_acc['partname']."(".$row_acc['partcode'].")</option>";



	 }



      echo "</select>~".$_POST['indxx'];







}


//////////////////  Get model on basis of product and brand dropdown///// develope by priya



if($_POST['modelinfoWH']){



$indx  =$_POST['indxx'];



     echo "<select  name='partcode[$indx]' id='partcode[$indx]' class='form-control selectpicker'  onChange='getpricewh($indx)'><option value='' >Please Select Partcode</option>";



 echo $acc_query="SELECT partcode, part_name, part_category,vendor_partcode FROM partcode_master where status='1' and model_id like '%".$_POST['modelinfoWH']."%'";



     $acc_res=mysqli_query($link1,$acc_query);



     while($row_acc = mysqli_fetch_array($acc_res)){



           echo "<option value='".$row_acc['partcode']."'>";



           echo $row_acc['part_name']."(". $row_acc['vendor_partcode'].") (".$row_acc['part_category'].")</option>";



	 }



      echo "</select>~".$_POST['indxx'];







}

//////////////////  Check duplicate document code for selected location



if($_POST['doccode']){



     $doccode_query="SELECT id from document_counter where financial_year='".$_POST['fcyear']."' and doc_code='".strtoupper($_POST['doccode'])."'";



     $doccode_res=mysqli_query($link1,$doccode_query);



	 $doccode_row = mysqli_num_rows($doccode_res);



	 echo $doccode_row;



}



//////////////////  Check duplicate Product code



if($_POST['pcode']){



     $prodcode_query="SELECT id from product_master where productcode='".$_POST['pcode']."'";



     $prodcode_res=mysqli_query($link1,$prodcode_query);



	 $prodcode_row = mysqli_num_rows($prodcode_res);



	 echo $prodcode_row;



}



//////////////////  Get price of product 



if($_POST['product']){



     $stk_query="SELECT price,mrp from price_master where product_code='".$_POST['product']."' and state='".$_POST['locstate']."' and location_type='".$_POST['lctype']."'";



     $stk_res=mysqli_query($link1,$stk_query);



	 $stk_row = mysqli_fetch_array($stk_res);



	 if($stk_row['price']){ echo $stk_row['price']."~".$stk_row['mrp'];}else{ echo "0.00~0.00";}



	



}


/////////////////////////////////////////////////////Model on the basis of Product/brand///////////////

if($_POST['brandModel']){



     echo "<select  name='modelid' id='modelid' class='form-control required' required onchange='getAccessory();'><option value=''>--Please Select--</option>";



     $model_query="SELECT model_id, model,wp,dwp FROM model_master where brand_id='".$_POST['brandModel']."' and product_id='".$_POST['product_id']."' and status='1' and make_job='Y' order by model";



     $model_res=mysqli_query($link1,$model_query);



     while($row_model = mysqli_fetch_array($model_res)){



           echo "<option value='".$row_model['model_id']."~".$row_model['model']."~".$row_model['wp']."~".$row_model['dwp']."'>";



           echo $row_model['model']."</option>";



	 }



     echo "</select>";



}


if($_POST['brandModel_product']){



     echo "<select  name='modelid' id='modelid' class='form-control required' required onchange='getAccessory();'><option value=''>--Please Select--</option>";



      $model_query="SELECT modelid, model FROM model_master where brand_id='3' and modeltype='".$_POST['product_id']."' and status='A' order by model";



     $model_res=mysqli_query($link1,$model_query);



     while($row_model = mysqli_fetch_array($model_res)){



           echo "<option value='".$row_model['modelid']."~".$row_model['model']."'>";



           echo $row_model['model']."</option>";



	 }



     echo "</select>";



}
//////////////////  Get Model by selecting brand dropdown



if($_POST['brand']){



     echo "<select  name='modelid' id='modelid' class='form-control required' required onchange='getAccessory();'><option value=''>--Please Select--</option>";



     $model_query="SELECT model_id, model,wp FROM model_master where brand_id='".$_POST['brand']."' and status='1' order by model";



     $model_res=mysqli_query($link1,$model_query);



     while($row_model = mysqli_fetch_array($model_res)){



           echo "<option value='".$row_model['model_id']."~".$row_model['model']."~".$row_model['wp']."'>";



           echo $row_model['model']."</option>";



	 }



     echo "</select>";



}



if($_POST['jobcreatebrand']){



     echo "<select  name='modelid' id='modelid' class='form-control required' required onchange='chk_serimei(this.value);'><option value=''>--Please Select--</option>";



     $model_query="SELECT model_id, model,chk_serimei FROM model_master where brand_id='".$_POST['jobcreatebrand']."' and status='1' order by model";



     $model_res=mysqli_query($link1,$model_query);



     while($row_model = mysqli_fetch_array($model_res)){



           echo "<option value='".$row_model['model_id']."~".$row_model['model']."~".$row_model['chk_serimei']."'>";



           echo $row_model['model']."</option>";



	 }



     echo "</select>";



}



if($_POST['filterbrand']){



     echo "<select  name='modelid' id='modelid' class='form-control'><option value=''>All</option>";



     $model_query="SELECT model_id, model FROM model_master where brand_id='".$_POST['filterbrand']."' and status='1' order by model";



     $model_res=mysqli_query($link1,$model_query);



     while($row_model = mysqli_fetch_array($model_res)){



           echo "<option value='".$row_model['model_id']."'>";



           echo $row_model['model']."</option>";



	 }



     echo "</select>";



}



//////////////////  Get Model by selecting brand dropdown



if($_POST['model']){



     echo "<select  name='acc_present[]' id='example-multiple-selected2' class='form-control'";

	 if($_POST['call_typ']=="DOA"){

	 echo "required";

	 }

	 echo " multiple='multiple'>";



     //$acc_query="SELECT a.partcode,b.part_name FROM map_partcode_model a, partcode_master b where a.model_id='".$_POST['model']."' and a.status='Y' and a.partcode=b.partcode and b.status='1' order by b.part_name";



	 $acc_query="SELECT partcode,part_name,vendor_partcode FROM partcode_master where model_id like '%".$_POST['model']."%' and status='1' and part_category='ACCESSORY' order by part_name";



     $acc_res=mysqli_query($link1,$acc_query);



     while($row_acc = mysqli_fetch_array($acc_res)){



           echo "<option value='".$row_acc['partcode']."'>";



           echo $row_acc['part_name']."(".$row_acc['vendor_partcode'].")"."</option>";



	 }



     echo "</select>";



}



//// get repair code drop down on the basis of symptom selection



if($_POST['symptomcode']){



	echo "<select style='width:230px' class='required form-control' name='repair_code[".$_POST['indxno']."]' id='repair_code[".$_POST['indxno']."]' onchange='getPartDropDown(this.value,".$_POST['indxno'].");'><option value=''>Please Select Repair</option>";
//symp_code LIKE '%".$_POST['symptomcode']."%'

$sql = "SELECT rep_code,rep_desc FROM repaircode_master where  status='1' and rep_for <= ".$_POST['replevel']." ";



	$res = mysqli_query($link1,$sql);



	if(mysqli_num_rows($res)>0){



		while($row = mysqli_fetch_array($res)){



		echo "<option value='".$row[0]."'>";



		echo $row[1]."(".$row[0].")"."</option>";



		}



	}



	echo "</select>~".$_POST['indxno'];



}




###################   get new repair code drop down ################3333

if($_POST['repaircodenew']){

	echo "<select  style='width:300px'";

	if($_POST['repaircodenew'] == 'EVRR'){ 

	echo" class='required form-control selectpicker'";

	}else{

	echo"class='required form-control selectpicker'";

	 }
	
	
	if($_POST['partInv'])
	 {
	   $part_invdata = "and part_group = '".$_POST['partInv']."' ";
	   $part_invdata1 = "and pm.part_group = '".$_POST['partInv']."' ";
	 }else {
	    $part_invdata = "";
		$part_invdata1 = "";
	  }

	 echo " name='part[".$_POST['indxno']."]' id='part[".$_POST['indxno']."]' onChange='getstockable(this.value,".$_POST['indxno'].");'><option value='' >Please Select Part</option>";

	#######################  duplicate selection code #######################
	if($_POST['part_inf']!=''){

			 $prtstr = str_replace(",","','",$_POST['part_inf']);

			// $partinfo="and ci.partcode not in('".$prtstr."')";
		 $partinfo="";

		 }else{

			 $partinfo="";

		 }

       ######## if repair action is Repair then all parts will reflect and replacement is select then part available in inventory dropdwon will show ###############
	      if($_POST['repaircodenew'] == 'EVRR')
		     {
			   $okqty = "";
			   $sql = "select partcode,partname,saleprice,repair_charge from part_master where status = 'A' ".$part_invdata." and type = '1' ".$partinfo." order by partname ";
			   $res = mysqli_query($link1,$sql);
					while($row = mysqli_fetch_array($res)){
						echo "<option value='".$row[0]."^".$row[2]."^".$okqty."^".$row[repair_charge]."'>";
						echo $row[1].'('.$row[0].')'.'-'.$row[0]."</option>";
					}
			 
			 }
             else { 
				 
				 
				  if($_POST['locationcode'] == 'ML539') {
                  
                     $modelval = mysqli_fetch_array(mysqli_query($link1 , "select model_id from evr_jobsheet_data where job_no = '".$_POST[jobnoval]."'  "));
                  
                      if($_POST['engid'] == '8888888') ///// in case of default engineeer inventory deduct from locationcode  //////////////////////////////////
                           {
                              $sql = "SELECT ci.partcode, pm.partname, pm.saleprice, ci.okqty ,pm.repl_charge  FROM client_inventory ci, part_master pm where ci.partcode=pm.partcode  and  ci.okqty > 0  and ci.location_code='".$_POST['locationcode']."'  ".$partinfo." order by pm.partname";
                           }
                         else { 
                             $sql = "SELECT ci.partcode, pm.partname, pm.saleprice, ci.okqty ,pm.repl_charge  FROM evr_user_inventory ci, part_master pm where ci.partcode=pm.partcode  and  ci.okqty > 0  and ci.location_code='".$_POST['locationcode']."' and ci.locationuser_code='".$_POST['engid']."' ".$partinfo." order by pm.partname";
                         }
                     
                          $res = mysqli_query($link1,$sql);
                            while($row = mysqli_fetch_array($res)){
                            ################# bom condition ###################################
                               $check_bom = mysqli_fetch_array(mysqli_query($link1 , "select bom_partcode  from bom_master where bom_partcode = '".$row['partcode']."' and bom_modelcode = '".$modelval['model_id']."' and bom_qty > 1 and status = '1' "));
                               
                                 if($check_bom['bom_partcode']) {
                                echo "<option value='".$row[0]."^".$row[2]."^".$row[3]."^".$row[repl_charge]."'>";
                                echo $row[1].'('.$row[0].')'.'-'.$row[0]."</option>";
                               
                                 }
                            }
                  
                  }else {

				 if($_POST['engid'] == '8888888') ///// in case of default engineeer inventory deduct from locationcode  //////////////////////////////////
				   {
				      $sql = "SELECT ci.partcode, pm.partname, pm.saleprice, ci.okqty ,pm.repl_charge  FROM client_inventory ci, part_master pm where ci.partcode=pm.partcode  and  ci.okqty > 0  and ci.location_code='".$_POST['locationcode']."' ".$part_invdata1." ".$partinfo." order by pm.partname";
				   }
                 else { 
					 $sql = "SELECT ci.partcode, pm.partname, pm.saleprice, ci.okqty ,pm.repl_charge  FROM evr_user_inventory ci, part_master pm where ci.partcode=pm.partcode  and  ci.okqty > 0  and ci.location_code='".$_POST['locationcode']."' and ci.locationuser_code='".$_POST['engid']."' ".$part_invdata1." ".$partinfo." order by pm.partname";
				 }
			 
			      $res = mysqli_query($link1,$sql);
					while($row = mysqli_fetch_array($res)){
						echo "<option value='".$row[0]."^".$row[2]."^".$row[3]."^".$row[repl_charge]."'>";
						echo $row[1].'('.$row[0].')'.'-'.$row[0]."</option>";
					}
				 
				 
				  }
				 
               }
	

	

	echo "</select>~".$_POST['indxno']."~".$_POST['repaircodenew'];

}




//// get parts drop down on the basis of repair code selection



if($_POST['repaircode']){

	$rep_details = mysqli_fetch_array(mysqli_query($link1,"SELECT check_rep,part_replace,rep_level FROM repaircode_master where rep_code='".$_POST['repaircode']."'"));



	echo "<select  style='width:300px'";

	if($rep_details['check_rep']=='Y' || $rep_details['part_replace']=='Y'){ 

	echo" class='required form-control'";

	}else{

	echo"class='form-control'";

	 }

	 echo " name='part[".$_POST['indxno']."]' id='part[".$_POST['indxno']."]' onChange='getstockable(this.value,".$_POST['indxno'].");'><option value='' >Please Select Part</option>";

	//////check if part replace not require but location can view the part



	//if($rep_details['check_rep']=='Y' && $rep_details['part_replace']=='N'){



		//$sql = "SELECT partcode, part_name, customer_price from partcode_master where model_id like='%".$_POST['modelcode']."%' and repair_code LIKE '%".$_POST['repaircode']."%' and part_category not in ('BOX','UNIT') order by part_name";



	//}else{

	

	if($_POST['part_inf']!=''){

			 $prtstr = str_replace(",","','",$_POST['part_inf']);

			 $partinfo="and ci.partcode not in('".$prtstr."')";

		 }else{

			 $partinfo="";

		 }



		$sql = "SELECT ci.partcode, pm.part_name, pm.customer_price, ci.okqty, pm.vendor_partcode FROM user_inventory ci, partcode_master pm where ci.partcode=pm.partcode and pm.model_id like '%".$_POST['modelcode']."%'  and  ci.okqty > 0  and ci.location_code='".$_POST['locationcode']."' and ci.locationuser_code='".$_POST['engid']."' ".$partinfo." order by pm.part_name";



	//}



	$res = mysqli_query($link1,$sql);



	while($row = mysqli_fetch_array($res)){



		echo "<option value='".$row[0]."^".$row[2]."^".$row[3]."'>";



		echo $row[1].'('.$row[4].')'.'-'.$row[0]."</option>";



	}



	echo "</select>~".$_POST['indxno']."~".$rep_details['part_replace']."~".$rep_details['rep_level'];



}



/////// get GST Details for EP parts



if($_POST['eppart_code']){



	$sql_part = "SELECT hsn_code, customer_price, part_category FROM partcode_master where partcode='".$_POST['eppart_code']."' and status='1'";



	$res_part = mysqli_query($link1,$sql_part);



	$row_part = mysqli_fetch_array($res_part);



	if($_POST['wrs'] == "OUT" || $_POST['wrs'] == "IN"){



 		$chk_tax = mysqli_query($link1,"select sgst,igst,cgst from tax_hsn_master where hsn_code='".$row_part['hsn_code']."'");



		$chk_abl_tax = mysqli_fetch_array($chk_tax);



        //////////



		$taxper = $chk_abl_tax['igst'];



	}



	else{



		$taxper = "0.00";



	}



	$price = $row_part['customer_price'];



    ///calculate all gst tax amount



	$taxamt = ($price * $taxper)/100;



	//// calculate total amount with tax



	$totalamt = $price + $taxamt;



    ////return data



	echo $price."~".$row_part['hsn_code']."~".$taxper."~".$taxamt."~".$totalamt."~".$_POST['indxno'];



}



////// get replacement type like BOX or UNIT of selected replace model



if($_POST['replacemodel']){



	echo "<select name='rep_part' class='required form-control' id='rep_part' style='width:150px;' onChange='getstock(this.value);'><option value=''>Please Select Type</option>";



	//$sql_rplc = "SELECT partcode,part_name FROM partcode_master where model_id like '%".$_POST['replacemodel']."%' and status='1' and part_category in ('BOX','UNIT')";

	$sql_rplc = "SELECT ci.partcode, pm.part_name, pm.customer_price, ci.okqty, pm.vendor_partcode FROM client_inventory ci, partcode_master pm where ci.partcode=pm.partcode and pm.model_id like '%".$_POST['replacemodel']."%' and pm.part_category in ('BOX','UNIT') and  ci.okqty > 0  and ci.location_code='".$_POST['locationcode']."' order by pm.part_name";



	$res_rplc = mysqli_query($link1,$sql_rplc);



	while($row_rplc = mysqli_fetch_array($res_rplc)){



		echo "<option value='".$row_rplc[0]."'>";



		echo $row_rplc[1].'('.$row_rplc[4].')'." | ".$row_rplc[0]."</option>";



	}



	echo "</select>";



}

////// get second imei/////////////////////////

if($_POST['sec_imei']){



	$res_asc_stock = mysqli_query($link1,"SELECT imei1,imei2 from imei_details_asp where (imei1='".$_POST['sec_imei']."' or imei2='".$_POST['sec_imei']."') and location_code='".$_SESSION['asc_code']."' and status='1'");

	$count_asc_stk = mysqli_num_rows($res_asc_stock);

	if($count_asc_stk >0){

		$row_imei_stock = mysqli_fetch_assoc($res_asc_stock);

		if($row_imei_stock['imei1']==$_POST['sec_imei']){

			$sec_imei= $row_imei_stock['imei2']."~".$row_imei_stock['imei1'];

		}else if($row_imei_stock['imei2']==$_POST['sec_imei']){

			$sec_imei = $row_imei2['imei1']."~".$row_imei_stock['imei1'];

		}else{

		$sec_imei = ""."~".$_POST['sec_imei'];

		}

	}else{

		$sec_imei = ""."~"."";

	}



	echo $sec_imei;



}



////// get stock status on the basis of partcode



if($_POST['partcodestk']){



	$res_stock = mysqli_query($link1,"select ".$_POST['stk_type']." from client_inventory where location_code='".$_POST['locationcode']."' and partcode='".$_POST['partcodestk']."'");



	$row_stock = mysqli_fetch_array($res_stock);



	if($row_stock[0]){echo $row_stock[0];}else{ echo "0";}



}



////// get model features on the basis of model id



if($_POST['modelcode']){



	$explodee=explode(",",$_POST['fieldss']);



	$res_modeldet = mysqli_query($link1,"select ".$_POST['fieldss']." from model_master where model_id='".$_POST['modelcode']."' and status='1'");



	$row_modeldet = mysqli_fetch_array($res_modeldet);



	$rtn_str="";



   	for($k = 0; $k < count($explodee); $k++){



    	if($rtn_str==""){



          	$rtn_str .= $row_modeldet[$k];



	   	}



       	else{



          	$rtn_str .= "~".$row_modeldet[$k];



	   	}



   	}



	echo $rtn_str;



}

/////////////////////////////////////////////////////////////imei stock check at asp by priya//////////////////////////////////////////////

if($_POST['imeino']){

	//echo "select imei1,imei2 from imei_details_asp where (imei1='".$_POST['imeino']."' or imei2 = '".$_POST['imeino']."') and location_code = '".$_POST['location']."'  and partcode = '".$_POST['partcode']."'  and status = '1'";

	 $res_imei21= mysqli_query($link1,"select imei1,imei2 from imei_details_asp where (imei1='".$_POST['imeino']."' or imei2 = '".$_POST['imeino']."') and location_code = '".$_POST['location']."'  and partcode = '".$_POST['partcode']."'  and status = '1' ");

	//$count_imei2 = mysqli_num_rows($res_imei2);

	if(mysqli_num_rows($res_imei21) >0){

		$flag1 ="Y";

	}else{

		$flag1 ="N";

	}

	echo $flag1."~".$_POST['indxx']."~".$_POST['imeino'];

}



////// get second imei or serial no. after enter first



if($_POST['postimei1']){



	$res_imei2 = mysqli_query($link1,"select imei1,imei2 from imei_data_import where imei1='".$_POST['postimei1']."'");



	$count_imei2 = mysqli_num_rows($res_imei2);



	if($count_imei2 >0){



		$row_imei2 = mysqli_fetch_array($res_imei2);



		$sec_imei = $row_imei2['imei2'];



	}else{



		$sec_imei = "";



	}



	echo $sec_imei;



}



//////////////////   stock conversion function 

   if($_POST['stockval']){
   $stocktype = "";
    if($_POST['stockval'] == 'okqty'){

	 $stock_st = mysqli_query($link1,"select okqty  from client_inventory  where location_code ='".$_POST['asccode']."' and partcode = '".$_POST['part']."' and okqty >0 ");
	 $stock_val = mysqli_fetch_array($stock_st);
	 $stocktype = $stock_val['okqty'];
	}
	else {
	 $stock_st = mysqli_query($link1,"select faulty from client_inventory  where location_code ='".$_POST['asccode']."' and partcode = '".$_POST['part']."' and faulty >0 ");
	$stock_val = mysqli_fetch_array($stock_st);
	$stocktype = $stock_val['faulty'];
	}
	
	echo $stocktype."~".$_POST['indxx'];

}

/////////////////////////////////


////// get part price and tax and hsn code etc. on the basis of partcode update by Priya



if($_POST['partpricetax']){

	$res_partdet = mysqli_query($link1,"select hsn_code, purchaseprice, location_price,asp_price, saleprice,subsidy,type , part_image  from part_master where partcode='".$_POST['partpricetax']."' AND status='A'");

	$count_partdet = mysqli_num_rows($res_partdet);

	if($count_partdet >0){

		$row_partdet = mysqli_fetch_array($res_partdet);

		$hsncode = $row_partdet['hsn_code'];
		$pur_price = $row_partdet['purchaseprice'];
		$loc_price = $row_partdet['asp_price'];
        $saleprice = $row_partdet['saleprice'];
		$subsidy = $row_partdet['subsidy'];


                ############ statewise partcode subsidy #########################################333
		 $subsidy_data = mysqli_fetch_array(mysqli_query($link1 , "select state_subsidy from subsidy_master where partcode = '".$_POST['partpricetax']."'  and state_id = '".$_POST['dlstate']."' "));
		
		#####################################################################################33 
		///// get tax details



	  $row_tax = mysqli_fetch_assoc(mysqli_query($link1,"select sgst, igst, cgst  from tax_hsn_master where hsn_code='".$hsncode."' and status='1'"));



		$sgstper = $row_tax['sgst'];



	    $igstper = $row_tax['igst'];



		$cgstper = $row_tax['cgst'];



	}else{



		$hsncode = "";



		$custprice = 0.00;

		$saleprice = 0.00;
		$subsidy = 0.00;

	 	$sgstper = 0.00;



	 	$igstper = 0.00;



		$cgstper = 0.00;



	}
	echo $pur_price."~".$hsncode."~".$loc_price."~".$igstper."~".$sgstper."~".$cgstper."~".$saleprice."~".$subsidy."~".$subsidy_data['state_subsidy']."~".$row_partdet['type']."~".$row_partdet['part_image'];



}


if($_POST['partpricetaxPO']){

	
	$res_partdet = mysqli_query($link1,"select hsn_code, purchaseprice, location_price,asp_price, saleprice,subsidy,type , part_image ,security_amt ,eligible_po  from part_master where partcode='".$_POST['partpricetaxPO']."' AND status='A'");

	$count_partdet = mysqli_num_rows($res_partdet);

	if($count_partdet >0){

		$row_partdet = mysqli_fetch_array($res_partdet);

		$hsncode = $row_partdet['hsn_code'];
		$pur_price = $row_partdet['purchaseprice'];
		$loc_price = $row_partdet['location_price'];
		$asp_price = $row_partdet['asp_price'];
        $saleprice = $row_partdet['saleprice'];
		$subsidy = $row_partdet['subsidy'];


                ############ statewise partcode subsidy #########################################333
		 $subsidy_data = mysqli_fetch_array(mysqli_query($link1 , "select state_subsidy from subsidy_master where partcode = '".$_POST['partpricetax']."'  and state_id = '".$_POST['dlstate']."' "));
		
		#####################################################################################33 
		///// get tax details



	  $row_tax = mysqli_fetch_assoc(mysqli_query($link1,"select sgst, igst, cgst  from tax_hsn_master where hsn_code='".$hsncode."' and status='1'"));



		$sgstper = $row_tax['sgst'];



	    $igstper = $row_tax['igst'];



		$cgstper = $row_tax['cgst'];



	}else{



		$hsncode = "";



		$custprice = 0.00;

		$saleprice = 0.00;
		$subsidy = 0.00;

	 	$sgstper = 0.00;



	 	$igstper = 0.00;



		$cgstper = 0.00;



	}
	echo $pur_price."~".$hsncode."~".$loc_price."~".$igstper."~".$sgstper."~".$cgstper."~".$saleprice."~".$subsidy."~".$subsidy_data['state_subsidy']."~".$row_partdet['type']."~".$row_partdet['part_image']."~".$asp_price."~".$row_partdet['security_amt']."~".$row_partdet['eligible_po'];



}


////////////////////////////////////////////////////local purchase//////////////////////////////

if($_POST['partpricetaxlocal']){



	$res_partdet = mysqli_query($link1,"select hsn_code, purchaseprice,location_price, saleprice,partid ,asp_price  from part_master where partcode='".$_POST['partpricetaxlocal']."'");



	$count_partdet = mysqli_num_rows($res_partdet);



	if($count_partdet >0){



		$row_partdet = mysqli_fetch_array($res_partdet);

$resinventory = mysqli_fetch_array(mysqli_query($link1 , " select okqty from wh_inventory where w_code = '".$_SESSION['userid']."'  and partid = '".$row_partdet['partid']."' ")); 

		$hsncode = $row_partdet['hsn_code'];



		$custprice = $row_partdet['saleprice'];

		$locprice = $row_partdet['location_price'];
                 $aspprice = $row_partdet['asp_price'];


		///// get tax details



		$row_tax = mysqli_fetch_assoc(mysqli_query($link1,"select sgst, igst, cgst  from tax_hsn_master where hsn_code='".$hsncode."' and status='1'"));



		$sgstper = $row_tax['sgst'];



		$igstper = $row_tax['igst'];



		$cgstper = $row_tax['cgst'];



	}else{



		$hsncode = "";



		$custprice = 0.00;



		$sgstper = 0.00;



		$igstper = 0.00;



		$cgstper = 0.00;



	}


echo $locprice."~".$hsncode."~".$igstper."~".$sgstper."~".$cgstper."~".$custprice."~".$resinventory['okqty']."~".$aspprice;


}

if($_POST['getbrand']){ ////// develop by priya



	echo "<select name='voc1' class='form-control' id='voc1'><option value=''>Please VOC Type</option>";



	$sql_rplc = "select voc_code, voc_desc from voc_master where brand_id='".$_POST['getbrand']."' and product_id='".$_POST['getproduct']."' ";



	$res_rplc = mysqli_query($link1,$sql_rplc);



	while($row_rplc = mysqli_fetch_array($res_rplc)){



		echo "<option value='".$row_rplc[0]."'>";



		echo $row_rplc[1]." | ".$row_rplc[0]."</option>";



	}



	echo "</select>";



}

///////////////////////////////////////// Loction Master//////////////////////////////////////////////////////////

if($_POST['citynew']){

     echo "<select  name='location_code' id='location_code' class='form-control' ><option value=''>Please Select</option>";

  echo    $location_query="SELECT locationname, location_code FROM location_master where stateid='".$_POST['statenew']."'  and cityid='".$_POST['citynew']."' ";

     $loc_res=mysqli_query($link1,$location_query);

     while($loc_info = mysqli_fetch_array($loc_res)){

           echo "<option value='".$loc_info['location_code']."'>";

           echo $loc_info['locationname']."</option>";

	 }

     echo "</select>";

}



/////////////////////////////////////////Location Access Pin code///////////////////


if($_POST['Locpin']){

     echo "<select  name='rep_location' id='rep_location' class='form-control required' >";
	 
  $pin_query="SELECT location_code FROM  location_pincode_access where statusid='1' and pincode='".$_POST['Locpin']."' group by location_code ";

     $loc_pin=mysqli_query($link1,$pin_query);
	
	 
	

     while($loc_pin_acc = mysqli_fetch_array($loc_pin)){
	
	  $loc_code=mysqli_query($link1,"SELECT location_code,locationname FROM  location_master where location_code='".$loc_pin_acc['location_code']."'");
 $loc_info = mysqli_fetch_array($loc_code);
 
           echo "<option value='".$loc_info['location_code']."'>";

           echo $loc_info['locationname']."</option>";

	 }

     echo "</select>";

}


if($_POST['Locpinstate']!="" || $_POST['cmLocSt']=="1"){
    echo "<select  name='locationstate' id='locationstate' class='form-control required' onchange='get_citydiv();'>";
	if($_POST['Locpinstate']==""){
		echo "<option value=''>--Please Select--</option>";
		$loc_code=mysqli_query($link1,"select stateid, state from state_master where countryid='1' order by state");
		while($loc_info= mysqli_fetch_array($loc_code)){
			echo "<option value='".$loc_info['stateid']."'>";
			echo $loc_info['state']."</option>";
		}
	}else{
		$pin_query="SELECT stateid FROM  pincode_master where statusid='1' and pincode='".$_POST['Locpinstate']."' group by stateid ";
		$loc_pin=mysqli_query($link1,$pin_query);
		$loc_pin_acc= mysqli_fetch_array($loc_pin);
		///// get state details
		$loc_code = mysqli_query($link1,"SELECT stateid,state FROM  state_master where stateid='".$loc_pin_acc['stateid']."'");
		$loc_info = mysqli_fetch_array($loc_code);
		echo "<option value='".$loc_info['stateid']."'>";
		echo $loc_info['state']."</option>";
	}
     echo "</select>";
}


if($_POST['Locpincity']!="" || $_POST['cmLocSt']=="2"){

	echo "<select  name='locationcity' id='locationcity' class='form-control required'  onChange='get_cityArea()'>";
	if($_POST['Locpincity']==""){
		echo "<option value=''>--Please Select--</option>";
	}else{
		$pin_city="SELECT cityid FROM  pincode_master where statusid='1' and pincode='".$_POST['Locpincity']."'  ";
		$loc_pin_city=mysqli_query($link1,$pin_city);
		while($loc_city_pin = mysqli_fetch_array($loc_pin_city)){
			$loc_city=mysqli_query($link1,"SELECT cityid,city FROM  city_master where cityid='".$loc_city_pin['cityid']."'");
			$row_city= mysqli_fetch_array($loc_city);
			echo "<option value='".$row_city['cityid']."'>";
			echo $row_city['city']."</option>";
		}
	}
     echo "</select>";
}



if($_POST['Locpinarea']!="" || $_POST['cmLocSt']=="3"){
    echo "<select  name='locationarea' id='locationarea' class='form-control required'>";
	if($_POST['Locpinarea']==""){
		echo "<option value=''>--Please Select--</option>";
	}else{
		if($_POST['city_id']){ $conti= " and cityid='".$_POST['city_id']."'";}else{ $conti= "";}
		$pin_city="SELECT area FROM  pincode_master where statusid='1' and pincode='".$_POST['Locpinarea']."' ".$conti;
		$loc_pin_city=mysqli_query($link1,$pin_city);
		while($loc_area_pin = mysqli_fetch_array($loc_pin_city)){ 
			echo "<option value='".$loc_area_pin['area']."'>";
			echo $loc_area_pin['area']."</option>";
		}
	}
     echo "</select>";

}
/////////////////////////////////////after select city//////////////////////////////////////////////

if($_POST['Locpinareacity']){

     echo "<select  name='locationarea' id='locationarea' class='form-control required' onchange='findpicode();'> <option value=''>Please Select</option>";
	 if($_POST['enter_pin']){
		 $cond = " and pincode='".$_POST['enter_pin']."'";
	 }else{
		 $cond = "";
	 }
  $pin_city="SELECT area,pincode FROM  pincode_master where statusid='1' and cityid='".$_POST['Locpinareacity']."' ".$cond;

     $loc_pin_city=mysqli_query($link1,$pin_city);
	
	 
	

     while($loc_area_pin = mysqli_fetch_array($loc_pin_city)){
	

 
           echo "<option value='".$loc_area_pin['area']."~".$loc_area_pin['pincode']."'>";

           echo $loc_area_pin['area']."</option>";

	 }

     echo "</select>";

}
//////// State Permission develop by shekhar 

if($_POST['permission_state']){

 $report="SELECT * FROM city_master where stateid='".$_POST['permission_state']."' ORDER BY city";

 $rs_report=mysqli_query($link1,$report) or die(mysqli_error());

 $i=1;

 if(mysqli_num_rows($rs_report)>0){

 echo "<table id='myTable4' class='table table-hover'><tbody><tr><td><input name='CheckAll' type='button' class='btn btn-primary' onClick='checkAll(document.frm1.report1)' value='Check All'/>&nbsp;<input name='UnCheckAll' type='button' class='btn btn-primary' onClick='uncheckAll(document.frm1.report1)' value='Uncheck All' /></td></tr>";

    while($row_report=mysqli_fetch_array($rs_report)){

     if($i%4==1){

         echo "<tr>";

  }                    

  $state_acc=mysqli_query($link1,"select cityid from access_region where userid='".$_POST['usrid']."' and cityid='".$row_report['cityid']."' and status='Y'")or die(mysqli_error());

        $num1=mysqli_num_rows($state_acc);

  echo "<td><input style='width:20px'  type='checkbox' id='report1' name='report1[]' value='".$row_report['cityid']."'";

  if($num1 > 0) echo "checked";

  echo "/>".$row_report['city']."</td>";

        if($i/4==0){

        echo "</tr>";

  }

  $i++;

 }

 echo "</tbody></table>";

 }

}
/////////////////////////////////////////develop by shekhar on 12-12-2018 //////////////////////////////////////////////////////////
if($_POST['getlocationdrop']){
	echo "<select  name='location_code' id='location_code' class='form-control'><option value=''>All</option>";
	$location_query = "SELECT locationname, location_code FROM location_master where statusid='1' and stateid='".$_POST['getlocationdrop']."' order by locationname";
    $loc_res=mysqli_query($link1,$location_query);
    while($loc_info = mysqli_fetch_array($loc_res)){
    	echo "<option value='".$loc_info['location_code']."'>";
        echo $loc_info['locationname']." ".$loc_info['location_code']."</option>";
	}
    echo "</select>";
}
/////////////////////////////////////////develop by shekhar on 12-12-2018 //////////////////////////////////////////////////////////
if($_POST['getproductdrop']!="" || $_POST["prdcat"]!=""){
	if($_POST['getproductdrop']){ $brand_look = "brand_id='".$_POST['getproductdrop']."'";}else{ $brand_look = "1";}
	if($_POST['prdcat']){ $product_look = "product_id='".$_POST['prdcat']."'";}else{ $product_look = "1";}
	echo "<select  name='product' id='product' class='form-control'><option value=''>All</option>";
	$prod_query = "select model_id,model from model_master where status='1' and ".$brand_look." and ".$product_look." and status='1' order by model";
    $prod_res=mysqli_query($link1,$prod_query);
    while($prod_info = mysqli_fetch_array($prod_res)){
    	echo "<option value='".$prod_info['model_id']."'>";
        echo $prod_info['model']." ".$prod_info['model_id']."</option>";
	}
    echo "</select>";
}
/////////////////////////////////////////develop by shekhar on 12-12-2018 //////////////////////////////////////////////////////////
if($_POST['getproductdrop1']!="" || $_POST["prdcat1"]!=""){
	if($_POST['getproductdrop']){ $brand_look = "brand_id='".$_POST['getproductdrop']."'";}else{ $brand_look = "1";}
	if($_POST['prdcat']){ $product_look = "product_id='".$_POST['prdcat']."'";}else{ $product_look = "1";}
	echo "<select  name='product' id='product' class='form-control'><option value=''>All</option>";
	$prod_query = "select partcode,part_name from partcode_master where status='1' and ".$brand_look." and ".$product_look." and part_category='ACCESSORY' order by part_name";
    $prod_res=mysqli_query($link1,$prod_query);
    while($prod_info = mysqli_fetch_array($prod_res)){
    	echo "<option value='".$prod_info['partcode']."'>";
        echo $prod_info['part_name']." ".$prod_info['partcode']."</option>";
	}
    echo "</select>";
}
///// get city on selection of state in pincode permission tab
if($_POST['pinstate']){
     echo "<select  name='pincity' id='pincity' class='form-control required' required onchange='getPincode();' style='width:250px;'><option value=''>--Please Select--</option>";
     $city_query="SELECT cityid, city FROM city_master where stateid='".$_POST['pinstate']."' group by city order by city";
     $city_res=mysqli_query($link1,$city_query);
     while($row_city = mysqli_fetch_array($city_res)){
           echo "<option value='".$row_city['cityid']."'>";
           echo $row_city['city']."</option>";
	 }
           echo "<option value='Others'>Others</option>";
     echo "</select>";
}
if($_POST['pinstatepostoffice']){
     echo "<select  name='post_office' id='post_office' class='form-control required' required onchange='getPincode();' style='width:250px;'><option value=''>--Please Select--</option>";
     $city_query="SELECT  postoffice  FROM pincode_master where cityid='".$_POST['pinstatepostoffice']."' group by postoffice order by postoffice";
     $city_res=mysqli_query($link1,$city_query);
     while($row_city = mysqli_fetch_array($city_res)){
           echo "<option value='".$row_city['postoffice']."'>";
           echo $row_city['postoffice']."</option>";
	 }
          
     echo "</select>";
}



//////// Pincode Permission develop by shekhar 
if(isset($_POST['state_pincode'])){
	  $report="SELECT DISTINCT(pincode) as pinc,area,id FROM pincode_master where stateid='".$_POST['state_pincode']."' and cityid ='".$_POST['city_pincode']."' ORDER BY pincode";
 	$rs_report=mysqli_query($link1,$report) or die(mysqli_error());
 	$i=1;
	$j=0;
 	if(mysqli_num_rows($rs_report)>0){
 		echo "<table id='myTable4' class='table table-hover'><tbody><tr><td align='right' calspan=4><input name='CheckAll' type='button' class='btn btn-primary' onClick='checkAll(document.frm10.report10)' value='Check All'/>&nbsp;<input name='UnCheckAll' type='button' class='btn btn-primary' onClick='uncheckAll(document.frm10.report10)' value='Uncheck All' /></td></tr>";
    	while($row_report=mysqli_fetch_array($rs_report)){
     		if($i%2==1){
        		echo "<tr>";
			}          
			//echo "select id from location_pincode_access where location_code='".$_POST['pinloc']."' and pincode='".$row_report['pinc']."' and statusid='1'";
  			$state_acc=mysqli_query($link1,"select id,area_type from location_pincode_access where location_code='".$_POST['pinloc']."' and pincode='".$row_report['pinc']."' and statusid='1'")or die(mysqli_error($link1));
        	$num1=mysqli_num_rows($state_acc);
			$row_stk=mysqli_fetch_array($state_acc);
  			echo "<td><input style='width:20px'  type='checkbox' id='report10' name='pincod[]' value='".$row_report['pinc']."'";
  			if($num1 > 0) echo "checked";
			echo "/>".$row_report['pinc']." &nbsp;  &nbsp; &nbsp; &nbsp;</td><td>Travel Type<select  name='travel_type$row_report[pinc]' id='travel_type$row_report[pinc]' class='form-control required'  style='width:200px;'><option value=''";
			 if($row_stk['area_type']==''){ echo 'selected';}
			 echo ">Please select</option><option value='Upcountry'";
			  if($row_stk[area_type]=='Upcountry'){ echo 'selected';}
			  echo ">Upcountry</option><option value='local'";
			  if($row_stk[area_type]=='local'){ echo 'selected';}
			  echo ">local</option></select> <input style='width:100px'  type='hidden' id='area$row_report[pinc]' name='area$row_report[pinc]' value='".$row_report['area']."'/></td>";
			if($i/2==0){
				echo "</tr>";
			}
			$i++;
			$j++;
		}
		echo "</tbody></table>";
	}
	}
	//////////////////////////////////////////////////////////alernate partcode//////////////////////
	if(isset($_POST['alt_part_serch'])){
	echo "<table id='myTable4' class='table table-hover'><tbody><tr><td align='right' calspan=4><input name='CheckAll' type='button' class='btn btn-primary' onClick='checkAll(document.frm4.mappartatercode1)' value='Check All'/>&nbsp;<input name='UnCheckAll' type='button' class='btn btn-primary' onClick='uncheckAll(document.frm4.mappartatercode1)' value='Uncheck All' /></td></tr>";
	$report="select * from partcode_master where part_name='".$_POST['part_serch']."' or partcode='".$_POST['part_serch']."' ";
 	$rs_report=mysqli_query($link1,$report) or die(mysqli_error());
 	$i=1;
	$j=0;
 	if(mysqli_num_rows($rs_report)>0){
 		echo "<table id='myTable4' class='table table-hover'><tbody>";
    	while($row_report=mysqli_fetch_array($rs_report)){
			$part= explode(",",$row_report['model_id']); 
			           $partpresent   = count($part);
	
					   if($partpresent == '1'){
					   
					   				   $prod_query = "select model_id,model from model_master where status='1' and model_id='".$part[0]."'";
    $prod_res=mysqli_query($link1,$prod_query);
   $prod_info = mysqli_fetch_array($prod_res);
					   $name =  $prod_info['model'];
					   }
					   else if($partpresent >1){
					     $name ='';
					   for($i=0 ; $i<$partpresent; $i++){	
					   
					   				   $prod_query = "select model_id,model from model_master where status='1' and model_id='".$part[0]."'";
    $prod_res=mysqli_query($link1,$prod_query);
   $prod_info = mysqli_fetch_array($prod_res);
					  		 
			 			$name.= $prod_info['model'].",";
			 			}}
     		if($i%4==1){
        		echo "<tr>";
			}          
  			$state_acc=mysqli_query($link1,"select sno from alt_part_map where partcode='".$_POST['alt_part_serch']."' and alter_partcode ='".$row_report['partcode']."' and status='1'")or die(mysqli_error($link1));
        	$num1=mysqli_num_rows($state_acc);
  			echo "<td><input style='width:20px'  type='checkbox' id='mappartatercode1' name='mappartatercode[]' value='".$row_report['partcode']."'";
  			if($num1 > 0) echo "checked";
			echo "/>".$row_report['partcode']."-".$row_report['part_name']."(".$name.") &nbsp;  &nbsp; &nbsp; &nbsp;</td>";
			if($i/4==0){
				echo "</tr>";
			}
			$i++;
			$j++;
		}
		echo "</tbody></table>";
	}
	}
	//////////////////////////////////MAp PIN ASC PArtcode////////////////////////
 if(isset($_POST['pin_asc_serch'])){	
 $report="SELECT location_code FROM `location_pincode_access` WHERE `pincode` like '".$_POST['pin_asc_serch']."' and statusid='1' GROUP by location_code";
 	$rs_report=mysqli_query($link1,$report) or die(mysqli_error());
 	$i=1;
	$j=0;
 	if(mysqli_num_rows($rs_report)>0){
 		echo "<table id='myTable4' class='table table-hover table table-bordered'><tbody>";
		echo " <tr>";
                echo "<th width='29%'>Location Name</th>";
               echo " <th width='27%'>Location Code</th>";
				echo" <th width='29%'>City</th>";
				 echo  "<th width='15%'>Stock</th>";
             echo "</tr>";
    	while($row_report=mysqli_fetch_array($rs_report)){
  		echo "<tr>";
			      // echo "select * from client_inventory where partcode='".$_POST['partcode']."' and location_code ='".$row_report['location_code']."'";
  			$part_sec=mysqli_query($link1,"select * from client_inventory where partcode='".$_POST['partcode']."' and location_code ='".$row_report['location_code']."'")or die(mysqli_error($link1));
        
			$row_model = mysqli_fetch_assoc($part_sec);
			
			$row_acc=mysqli_query($link1,"select locationname,cityid from location_master where location_code='".$row_report['location_code']."' ")or die(mysqli_error($link1));
			$rowasc=mysqli_fetch_array($row_acc);
			$cityrow=mysqli_query($link1,"select * from city_master where cityid='".$rowasc['cityid']."' ")or die(mysqli_error($link1));
        
			$row_city = mysqli_fetch_assoc($cityrow);
			echo "<td> $rowasc[locationname]</td>";
  			echo "<td> $row_report[location_code]</td>";
			echo "<td> $row_city[city]</td>";
			echo "<td> $row_model[okqty]</td>";
			echo "</tr>";
		
			$i++;
			$j++;
		}
		echo "</tbody></table>";
	}
	}
///// developed by shekhar on 22 april 2019
if($_POST["scanimei"]){
	//echo "SELECT id,owner_code,prod_code,imei1 FROM billing_imei_data WHERE imei1 = '".$_POST["scanimei"]."' order by id desc".$_POST['reqmodel'];
	$res_imei = mysqli_query($link1,"SELECT id FROM billing_imei_data WHERE imei1 = '".$_POST["scanimei"]."'");
	if(mysqli_num_rows($res_imei)>0){
		echo "Serial nos. is already in stock~".$_POST["indx"]."~danger~fa-ban";
	}else{
		echo "Correct~".$_POST["indx"]."~success~fa-check-circle";
	}
}
//////////////////  Get product details by searching IMEI 
if ($_POST['prodimei']) {
	$stkflag="";
    //// check imei is in stock or not
   $imei_query = "SELECT owner_code,prod_code from billing_imei_data where imei1='".$_POST['prodimei']."' or imei2='".$_POST['prodimei']."' order by id desc";
    $imei_res = mysqli_query($link1, $imei_query);
	$imei_row = mysqli_fetch_array($imei_res);
  if( $_POST['loccode'] == rtrim($imei_row['owner_code'], " " )){
       $stkflag="Y";
       $prodname=mysqli_fetch_assoc(mysqli_query($link1, "select partname,hsn_code , saleprice from part_master where partcode='".$imei_row['prod_code']."'"));
       $prodDescrip=$prodname['partname'];
	   $price=$prodname['saleprice'];
    } else {
       $stkflag="N";
       $prodDescrip="Not in stock";
	   $price="";
    }
    $state = mysqli_fetch_assoc(mysqli_query($link1, "select stateid from location_master where locationcode='".$_POST['loccode']."'"));
    $gst = mysqli_fetch_assoc(mysqli_query($link1, "select sgst,cgst,igst from tax_hsn_master where hsn_code='".$prodname['hsn_code']."'"));
    echo $price."~".$imei_row['prod_code']."~".$prodDescrip."~".$gst['sgst']."~".$gst['cgst']."~".$gst['igst']."~".$state['stateid']."~".$stkflag;
	//echo "0~0~0~0~0~0~0~".$stkflag;
}
//////////////////  for dealer request selection
if($_POST['dealerstate']){
     echo "<select  name='locationcity' id='locationcity' class='form-control required' onChange='get_asc();' required><option value=''>--Please Select--</option>";
      $city_query="SELECT id, city FROM city_master where stateid='".$_POST['dealerstate']."'  order by city";
     $city_res=mysqli_query($link1,$city_query);
     while($row_city = mysqli_fetch_array($city_res)){
           echo "<option value='".$row_city['id']."'>";
           echo $row_city['city']."</option>";

	 }
           echo "<option value='Others'>Others</option>";
      echo "</select>";

}
if ($_POST['stateval']) {
    echo "<select  name='asc_name' id='asc_name' class='form-control'><option value=''>--Please Select--</option>";
      $city_query = "SELECT locationcode, locationname FROM location_master where stateid ='" . $_POST['stateval'] . "' and cityid = '".$_POST['cityval']."' and location_type = 'DL' order by locationname";
    $city_res = mysqli_query($link1, $city_query);
    while ($row_city = mysqli_fetch_array($city_res)) {
        echo "<option value='" . $row_city['locationcode'] . "'>";
        echo $row_city['locationname'] . "</option>";
    }
    echo "</select>";
}

//////////////////   stock conversion function 

   if($_POST['stockvalev']){
   $stocktype = "";
    if($_POST['stockvalev'] == 'okqty'){
	 $stock_st = mysqli_query($link1,"select okqty  from client_inventory  where location_code ='".$_POST['asccode']."' and partcode = '".$_POST['part']."' and okqty >0 ");
	 $stock_val = mysqli_fetch_array($stock_st);
	 $stocktype = $stock_val['okqty'];
	}
	   if($_POST['stockvalev'] == 'scrap'){

	 $stock_st = mysqli_query($link1,"select scrap  from client_inventory  where location_code ='".$_POST['asccode']."' and partcode = '".$_POST['part']."' and scrap >0 ");
	 $stock_val = mysqli_fetch_array($stock_st);
	 $stocktype = $stock_val['scrap'];
	}
	if($_POST['stockvalev'] == 'faulty'){
	 $stock_st = mysqli_query($link1,"select faulty from client_inventory  where location_code ='".$_POST['asccode']."' and partcode = '".$_POST['part']."' and faulty >0 ");
	$stock_val = mysqli_fetch_array($stock_st);
	$stocktype = $stock_val['faulty'];
	}
	   
	   if($_POST['stockvalev'] == 'broken'){
	 $stock_st = mysqli_query($link1,"select broken from client_inventory  where location_code ='".$_POST['asccode']."' and partcode = '".$_POST['part']."' and broken >0 ");
	$stock_val = mysqli_fetch_array($stock_st);
	$stocktype = $stock_val['broken'];
	}

         if($_POST['stockvalev'] == 'missing'){
	 $stock_st = mysqli_query($link1,"select missing  from client_inventory  where location_code ='".$_POST['asccode']."' and partcode = '".$_POST['part']."' and missing>0 ");
	$stock_val = mysqli_fetch_array($stock_st);
	$stocktype = $stock_val['missing'];
	}
	
	echo $stocktype."~".$_POST['indxx'];

}



if ($_POST['contactno']) {
    //// check imei is in stock or not
   $imei_query = "SELECT * from customer_master where mobile='" . $_POST['contactno'] . "' ";
    $imei_res = mysqli_query($link1, $imei_query);
	
  if(mysqli_num_rows($imei_res)>0){ 
  $imei_row = mysqli_fetch_array($imei_res);
       $stkflag = "Y";
      echo $stkflag."~".$imei_row['customer_name']."~".$imei_row['pincode']."~".$imei_row['cityid']."~".$imei_row['stateid']."~".$imei_row['email']."~".$imei_row['address1'];
    } else {
       $stkflag = "N";
       echo $stkflag;
    }   
}


if ($_POST['mobileno']) {
    //// check imei is in stock or not
   $imei_query = "SELECT * from ev_customer_master where mobile='" . $_POST['mobileno'] . "' ";
    $imei_res = mysqli_query($link1, $imei_query);
	
  if(mysqli_num_rows($imei_res)>0){ 
  $imei_row = mysqli_fetch_array($imei_res);
       $stkflag = "Y";
      echo $stkflag."~".$imei_row['customer_name']."~".$imei_row['pincode']."~".$imei_row['cityid']."~".$imei_row['stateid']."~".$imei_row['emailid']."~".$imei_row['address1'];
    } else {
       $stkflag = "N";
       echo $stkflag;
    }   
}

if ($_POST['serialvalidate']) {
    //// check imei is in stock or not
   //$imei_query = "SELECT * from commissioning_master where serial_no = '" . $_POST['serialvalidate'] . "' ";
   
   $imei_query = "SELECT * from warranty_data_battery where serial_no = '" . $_POST['serialvalidate'] . "' ";
   
    $imei_res = mysqli_query($link1, $imei_query);	
    if(mysqli_num_rows($imei_res)>0){ 
		 $model=  mysqli_fetch_array($imei_res);
     
	    $check_st = mysqli_query($link1 , "select status  from complaints_master where serial_no = '" . $_POST['serialvalidate'] . "' order by id desc"); 
		 
		   if(mysqli_num_rows($check_st) > 0) {
		     $check_job_close = mysqli_fetch_array($check_st);
			 
		   if($check_job_close['status'] == '6')
		      {
			   $stkflag = "Y"."~".$model['model'];
			  
			  }
		   else {
		      $stkflag = "A";
		   }
		  }else {
		   $stkflag = "Y"."~".$model['model'];
		  
		   }
 
    } else {
       $stkflag = "N";
       
    } 
	 
	 echo $stkflag;
	  
}

if($_POST['partInvolvePBO']){

$indx  =$_POST['indxx'];

if($indx!=""){

  echo "<select  name='replfault_code[$indx]' id='replfault_code[$indx]' style='width:130px;' class='required form-control' required ><option value='' >Please Select </option>";

    $acc_query="SELECT fault FROM partgroup_mapping where product ='".$_POST['partInvolvePBO']."'  and status='A' ";

     $acc_res=mysqli_query($link1,$acc_query);

     while($row_acc = mysqli_fetch_array($acc_res)){
	 
	 $rs_symp=mysqli_fetch_array(mysqli_query($link1,"select reasonid , reason from reason_master where status='A'  and  reasonid  = '".$row_acc['fault']."'  order by  reason"));
           if($rs_symp['reasonid']) {

           echo "<option value='".$rs_symp['reasonid']."'>";

           echo $rs_symp['reason'].'('.$rs_symp['reasonid'].')'."</option>";
		   }

	 }

      echo "</select>~".$indx;
	   }
}	   
	   
if($_POST['partInvolvePart']){

$indx1  =$_POST['partindex'];

if($indx1!=""){

  echo "<select  name='replpending_part[$indx1]' id='replpending_part[$indx1]' style='width:130px;' class='required form-control selectpicker' data-live-search='true' onChange='getserializedData(this.value,$indx1);duplicate_entryrepl($indx1,this.value)'' required style='width:150px;'><option value='' >Please Select </option>";

     $acc_query="select partcode, partname,serialized_type from part_master  where  status='A'  and part_group = '".$_POST['partInvolvePart']."'   order by partname ";

     $acc_res=mysqli_query($link1,$acc_query);

     while($row_acc = mysqli_fetch_array($acc_res)){
	 
	
           if($row_acc['partcode']) {

           echo "<option  data-tokens='".$row_acc['partcode']."|".$row_acc['partname']."' value='".$row_acc['partcode']."|".$row_acc['serialized_type']."'>";

           echo $row_acc['partname'].'('.$row_acc['partcode'].')'."</option>";
		   }

	 }

      echo "</select>~".$_POST['partindex'];
	   }
}	   
	   
if($_POST['serializedpart'])
{
  $expd_part = explode("|",$_POST['serializedpart']);

  $res_prod = mysqli_fetch_array(mysqli_query($link1,"SELECT serialized_type  FROM  part_master where partcode = '".$expd_part[0]."' "));
    if($res_prod['serialized_type'] == 'Y' || $res_prod['serialized_type'] == 'Yes')
	{
	   $data = "Yes";
	}
   else {

       $data = "No";
  }
  echo $data;

}	  

if($_POST['partInvolveFailure']) {

$indxf  =$_POST['failureindex'];

if($indxf!=""){

  echo "<select  name='replfailure_reason[$indxf]' id='replfailure_reason[$indxf]' style='width:140px;' class='required form-control selectpicker' data-live-search='true' required style='width:150px;'><option value='' >Please Select </option>";

       $acc_query="SELECT fault FROM failurepartgroup_mapping where product ='".$_POST['partInvolveFailure']."'  and status='A' ";

     $acc_res=mysqli_query($link1,$acc_query);

     while($row_acc = mysqli_fetch_array($acc_res)){
	 
	 $rs_symp=mysqli_fetch_array(mysqli_query($link1,"select failureid , failurename from failure_master where status='A'  and  failureid  = '".$row_acc['fault']."'  order by  failurename"));
	 
	 
           if($rs_symp['failureid']) {

           echo "<option value='".$rs_symp['failureid']."'>";

           echo $rs_symp['failurename'].'('.$rs_symp['failureid'].')'."</option>";
		   }

	 }


      echo "</select>~".$_POST['failureindex'];
	   }
 	} 
	
	
if($_POST['partchildata']) {

$indxf  =$_POST['sindex'];

if($indxf!=""){

//echo "SELECT serial_type  FROM  rotype_master where id = '".$_POST['partval']."' ";
  $res_prod = mysqli_fetch_array(mysqli_query($link1,"SELECT serial_type  FROM  rotype_master where id = '".$_POST['partval']."' "));
  
  $vindata = mysqli_fetch_array(mysqli_query($link1 , "select imei from evr_jobsheet_data where job_no = '".$_POST['jobdata']."' "));
  
   if($res_prod['serial_type'] == 'Battery')
   {
     $childata = mysqli_fetch_array(mysqli_query($link1 , "select battery_no from billing_imei_data where imei1 = '".$vindata['imei']."'  order by id desc "));
	 $chilvalue = $childata['battery_no'];
	 $identify = "Battery";
	 
	 
	 
   }else if($res_prod['serial_type'] == 'Charger')
   {
     $childata = mysqli_fetch_array(mysqli_query($link1 , "select charger_no from billing_imei_data where imei1 = '".$vindata['imei']."' order by id desc"));
	   $chilvalue = $childata['charger_no'];
	   $identify = "";
	   
   }else if($res_prod['serial_type'] == 'Controller')
   {
     $childata = mysqli_fetch_array(mysqli_query($link1 , "select controller_no from billing_imei_data where imei1 = '".$vindata['imei']."' order by id desc"));
	    $chilvalue = $childata['controller_no'];
		$identify = "";
		
   }else if($res_prod['serial_type'] == 'Motar'){
   
    $childata = mysqli_fetch_array(mysqli_query($link1 , "select motar_no from billing_imei_data where imei1 = '".$vindata['imei']."' order by id desc"));
	  $chilvalue = $childata['motar_no'];
	  $identify = "";
   }
 

      echo $chilvalue."~".$_POST['sindex']."~".$identify;
	   }
 	} 	

if($_POST['complainPBO']){

$indx  =$_POST['indxx'];

if($indx!=""){

  echo "<select  name='fault_code[$indx]' id='fault_code[$indx]' style='width:130px;' class='required form-control' required ><option value='' >Please Select </option>";

    $acc_query="SELECT fault FROM partgroup_mapping where product ='".$_POST['complainPBO']."'  and status='A' ";

     $acc_res=mysqli_query($link1,$acc_query);

     while($row_acc = mysqli_fetch_array($acc_res)){
	 
	 $rs_symp=mysqli_fetch_array(mysqli_query($link1,"select reasonid , reason from reason_master where status='A'  and  reasonid  = '".$row_acc['fault']."'  order by  reason"));
           if($rs_symp['reasonid']) {

           echo "<option value='".$rs_symp['reasonid']."'>";

           echo $rs_symp['reason'].'('.$rs_symp['reasonid'].')'."</option>";
		   }

	 }

      echo "</select>~".$indx;
	   }
}	   

if($_POST['complainFailure']) {

$indxf  =$_POST['failureindex'];

if($indxf!=""){

  echo "<select  name='failure_reason[$indxf]' id='failure_reason[$indxf]' style='width:140px;' class='required form-control selectpicker' data-live-search='true' required style='width:150px;'><option value='' >Please Select </option>";

       $acc_query="SELECT fault FROM failurepartgroup_mapping where product ='".$_POST['complainFailure']."'  and status='A' ";

     $acc_res=mysqli_query($link1,$acc_query);

     while($row_acc = mysqli_fetch_array($acc_res)){
	 
	 $rs_symp=mysqli_fetch_array(mysqli_query($link1,"select failureid , failurename from failure_master where status='A'  and  failureid  = '".$row_acc['fault']."'  order by  failurename"));
	 
	 
           if($rs_symp['failureid']) {

           echo "<option value='".$rs_symp['failureid']."'>";

           echo $rs_symp['failurename'].'('.$rs_symp['failureid'].')'."</option>";
		   }

	 }


      echo "</select>~".$_POST['failureindex'];
	   }
 	} 	

if($_POST['vinsale'])
{

	####### check vin is bill to customer or not #############################
	   $res_check = mysqli_query($link1,"select serial_no from evr_product_registered where serial_no = '".$_POST['vinsale']."' and customer_id = '".$_POST['customercode']."'  ");
	     if(mysqli_num_rows($res_check)>0)
		 {
			 
			 if(mysqli_num_rows(mysqli_query($link1,"select serial_no from carepack_product_registered where serial_no = '".$_POST['vinsale']."' and model_id = '".$_POST['carepackcode']."'  "))==0)
			 {
		       $data= "Y";
			 }else{
				 
				######### check if challan status is cancelled then vin number is billed again ######################## 
			    $check_cancel = mysqli_fetch_array(mysqli_query($link1,"select challan_no from carepack_product_registered where serial_no = '".$_POST['vinsale']."' and model_id = '".$_POST['carepackcode']."'  "));
				 $check_status =  mysqli_fetch_array(mysqli_query($link1,"select status from ev_billing_master where challan_no = '".$check_cancel['challan_no']."' "));
				     
				        if($check_status['status'] == 'Cancelled')
						{
						      $data= "Y";
						}else {
				 
							   $data = "N";
							   $errordata="Carepack is already billed to customer !!";
						}
			 }
		 }else {
		    $data= "N";
			$errordata="Vin number is not billed/sold to this customer !!"; 
		 }

	echo $data."~".$_POST['vinindex']."~".$errordata;
}


if($_POST['BompartInvolvePart']){
	
	
function cleanData($instr) {

	$str=trim(preg_replace('/ +/', ' ', preg_replace('/[^A-Za-z0-9 ]/', ' ', urldecode(html_entity_decode(strip_tags($instr))))));

	return $str;

}
	

$indx1  =$_POST['bomindex'];
if($indx1!=""){
  echo "<select  name='bom_part[$indx1]' id='bom_part[$indx1]' class='form-control required selectpicker show-tick' onChange='getbomunit(this.value,$indx1);' required style='width:150px;'><option value='' >Please Select </option>";
     $acc_query="select partcode, partname,serialized_type from part_master  where  status='A'  and part_group = '".$_POST['BompartInvolvePart']."'   order by partname ";
     $acc_res=mysqli_query($link1,$acc_query);
     while($row_acc = mysqli_fetch_array($acc_res)){
         if($row_acc['partcode']) {
               echo "<option data-tokens='".$row_acc['partcode']."|".$row_acc['partname']."' value='".$row_acc['partcode']."|"."PCS"."|"."PCS"."|".$row_acc['partname']."'>";
               echo cleanData($row_acc['partname']).'('.$row_acc['partcode'].')'."</option>";
           }
	 }
     echo "</select>~".$_POST['bomindex'];
}
}

if($_POST['partInvolvePartTest']){

$indx1  =$_POST['partindextest'];

if($indx1!=""){
	
	$modelval = mysqli_fetch_array(mysqli_query($link1 , "select model_id from evr_jobsheet_data where job_no = '".$_POST['jobnoval']."' "));

  echo "<select  name='replpending_part[$indx1]' id='replpending_part[$indx1]' style='width:130px;' class='required form-control selectpicker' data-live-search='true' onChange='getserializedData(this.value,$indx1);duplicate_entryrepl($indx1,this.value)'' required style='width:150px;'><option value='' >Please Select </option>";
	
	  

  echo  $acc_query="select a.partcode, a.partname,a.serialized_type from part_master a , bom_master b  where  a.status='A' and a.part_group = '".$_POST['partInvolvePartTest']."' and  (a.partcode=b.bom_partcode or a.partcode=b.bom_oldpartcode) and (b.bom_modelcode='".$modelval['model_id']."' or bom_oldmodelcode='".$modelval['model_id']."') and b.status='1' and b.bom_qty >0  order by a.partname ";

     $acc_res=mysqli_query($link1,$acc_query);

     while($row_acc = mysqli_fetch_array($acc_res)){
	 
	
           if($row_acc['partcode']) {

           echo "<option  data-tokens='".$row_acc['partcode']."|".$row_acc['partname']."' value='".$row_acc['partcode']."|".$row_acc['serialized_type']."'>";

           echo $row_acc['partname'].'('.$row_acc['partcode'].')'."</option>";
		   }

	 }

      echo "</select>~".$_POST['partindextest'];
	   }
}	   


if($_POST['validatePhyserial']) {

$phyindexs  =$_POST['phyindex'];

if($phyindexs!=""){

  $checkpartcode = explode("|",$_POST['phypartcode']);

  $res_prod = mysqli_fetch_array(mysqli_query($link1,"SELECT serial_type  FROM  rotype_master where id = '".$_POST['partinvval']."' "));
  
  $vindata = mysqli_fetch_array(mysqli_query($link1 , "select imei from evr_jobsheet_data where job_no = '".$_POST['jobdata']."' "));
  
  $job_serialtype = mysqli_fetch_array(mysqli_query($link1 , "select prod_code from billing_imei_data where imei1 = '".$vindata['imei']."' order by id desc  "));	
	
  $jobpartinvolve =  mysqli_fetch_array(mysqli_query($link1 , "select part_group from part_master where partcode = '".$job_serialtype['prod_code']."' "));		
 
  $physical_prod = mysqli_fetch_array(mysqli_query($link1 , "select prod_code,imei1 from billing_imei_data where imei1 = '".$_POST['validatePhyserial']."'  "));
	
  $jobres_prod = mysqli_fetch_array(mysqli_query($link1,"SELECT serial_type  FROM  rotype_master where id = '".$jobpartinvolve['part_group']."' "));	
	
	//echo $physical_prod['prod_code']."~".$checkpartcode[0];
	$checkusedinrepl = mysqli_fetch_array(mysqli_query($link1 , "select physical_serial_no,job_no from evr_replacement_request where physical_serial_no = '".$_POST['validatePhyserial']."' "));
	
	//$checkimeiexist = mysqli_fetch_array(mysqli_query($link1 ,"select imei1 from billing_imei_data where imei = '' "));
  
  if((($physical_prod['prod_code'] == $checkpartcode[0]) || ($jobres_prod['serial_type'] == $res_prod['serial_type'])) && ($checkusedinrepl['physical_serial_no'] == '') && ($physical_prod['imei1'] != '')) {
  
                   if($res_prod['serial_type'] == 'Battery')
                   {
                     $childata = mysqli_fetch_array(mysqli_query($link1 , "select imei1 from billing_imei_data where imei1  in ('".$_POST['validatePhyserial']."') and prod_code = '".$checkpartcode[0]."'  order by id desc "));
                     
                     if($childata['imei1']) {
                     
                         $chilvalue = $childata['imei1'];
                         $identify = "Battery";
                         $validate = "Match";
                         $error = "";
                     }else {
                       $chilvalue = $childata['imei1'];
                       $identify = "Battery";
                       $validate = "Not Match";
                       $error = "Please enter correct Battery No.";
                     
                      }
                     
                     
                   }else if($res_prod['serial_type'] == 'Charger')
                   {
                     $childata = mysqli_fetch_array(mysqli_query($link1 , "select imei1 from billing_imei_data where imei1 = '".$_POST['validatePhyserial']."' and prod_code = '".$checkpartcode[0]."' order by id desc"));
                        
                        if($childata['imei1']) {
                           $chilvalue = $childata['imei1'];
                           $identify = "Charger";
                            $validate = "Match";
                            $error = "";
                           }else {
                             $chilvalue = $childata['imei1'];
                             $identify = "Charger";
                              $validate = "Not Match";
                             $error = "Please enter correct Charger No.";
                           
                           }
                           
                       
                   }else if($res_prod['serial_type'] == 'Controller')
                   {
                     $childata = mysqli_fetch_array(mysqli_query($link1 , "select imei1 from billing_imei_data where imei1 = '".$_POST['validatePhyserial']."' and prod_code = '".$checkpartcode[0]."' order by id desc"));
                       
                         if($childata['imei1']) {
                     
                           $chilvalue = $childata['imei1'];
                           $identify = "Controller";
                           $validate = "Match";
                           $error = "";
                           }else {
                             $chilvalue = $childata['imei1'];
                             $identify = "Controller";
                              $validate = "Not Match";
                             $error = "Please enter correct Controller No.";
                           
                           }
                        
                   }else if($res_prod['serial_type'] == 'Motar'){
                   
                    $childata = mysqli_fetch_array(mysqli_query($link1 , "select imei1 from billing_imei_data where imei1 = '".$_POST['validatePhyserial']."' and prod_code = '".$checkpartcode[0]."' order by id desc"));
                    
                      if($childata['imei1']) {
                         $chilvalue = $childata['imei1'];
                         $identify = "Motor";
                         $validate = "Match";
                         $error = "";
                        }else {
                             $chilvalue = $childata['imei1'];
                             $identify = "Motor";
                              $validate = "Not Match";
                             $error = "Please enter correct Motor No.";
                           
                           }
                   }else if($jobres_prod['serial_type'] == $res_prod['serial_type'])
				   {
				      $validate = "Match";
				   
				   }
                   
                   echo $chilvalue."~".$_POST['sindex']."~".$identify."~".$validate."~".$error; 
                   
              }
              else {
              
				   if($checkusedinrepl['physical_serial_no'] != ''){
				      $validate = "Not Match";
					   $error = "Already used in Replacement Request Job";
					   echo $chilvalue."~".$_POST['sindex']."~".$identify."~".$validate."~".$error;  
				   }
				  else if($physical_prod['imei1'] == '')
				  {
				       $validate = "Not Match";
					   $error = "Physical Serial No. not exist !!";
					   echo $chilvalue."~".$_POST['sindex']."~".$identify."~".$validate."~".$error;  
				  
                  }
				  elseif($jobres_prod['serial_type'] != $res_prod['serial_type'])
				   {
					   $validate = "Not Match";
					   $error = "Part Involve of Job Partcode and Repl Request are not same !!";
					   echo $chilvalue."~".$_POST['sindex']."~".$identify."~".$validate."~".$error;  
					   
				   } 
				 
				    else {
					   $validate = "Not Match";
					   $error = "Enter Physical Serial No. of Selected Partcode";
					   echo $chilvalue."~".$_POST['sindex']."~".$identify."~".$validate."~".$error;  
				   } 
                }	
	   }
 	} 


  //// get parts drop down on the basis of Solution Given selection

if($_POST['repaircodetrc']){

	$rep_details = mysqli_fetch_array(mysqli_query($link1,"SELECT check_rep,part_replace,rep_level FROM repaircode_master where rep_code='".$_POST['repaircodetrc']."'"));

	echo "<select  style='width:300px'";

	if($rep_details['check_rep']=='Y' || $rep_details['part_replace']=='Y'){ 

	echo" class='required form-control'";

	}else{

	echo"class='form-control'";

	 }

	 echo " name='part[".$_POST['indxno']."]' id='part[".$_POST['indxno']."]' onChange='getstockable(this.value,".$_POST['indxno']."); checkDuplicate(".$_POST['indxno'].",this.value);'><option value='' >Please Select Part</option>";

	//////check if part replace not require but location can view the part



	//if($rep_details['check_rep']=='Y' && $rep_details['part_replace']=='N'){



		//$sql = "SELECT partcode, part_name, customer_price from partcode_master where model_id like='%".$_POST['modelcode']."%' and repair_code LIKE '%".$_POST['repaircode']."%' and part_category not in ('BOX','UNIT') order by part_name";



	//}else{

	

	if($_POST['part_inf']!=''){

			 $prtstr = str_replace(",","','",$_POST['part_inf']);

			// $partinfo="and ci.partcode not in('".$prtstr."')";
		 $partinfo="";

		 }else{

			 $partinfo="";

		 }


     ////////////////////Gernal part show all model /////////////////
		 $sql = "SELECT ci.partcode, pm.part_name, pm.customer_price, ci.okqty, pm.vendor_partcode FROM client_inventory ci, partcode_master pm where ci.partcode=pm.partcode and (pm.model_id in ('".$_POST['modelcode']."') OR part_category='GLOBAL')  and  ci.okqty > 0  and ci.location_code='".$_POST['locationcode']."' ".$partinfo." order by pm.part_name";



	//}



	$res = mysqli_query($link1,$sql);



	while($row = mysqli_fetch_array($res)){



		echo "<option value='".$row[0]."^".$row[2]."^".$row[3]."'>";



		echo $row[1].'('.$row[4].')'.'-'.$row[0]."</option>";



	}



	echo "</select>~".$_POST['indxno']."~".$rep_details['part_replace']."~".$rep_details['rep_level'];



}


if($_POST['locstkPO']){

     $stk_query="SELECT ".$_POST['stktypePO']." FROM client_inventory where  partcode='".$_POST['locstkPO']."' and location_code='".$_POST['loccodePO']."'";
     $stk_res=mysqli_query($link1,$stk_query);
	 $stk_row = mysqli_fetch_array($stk_res);
     
	////////   fetch price of partcode ///////////////////////////////
	//$price = mysqli_fetch_array(mysql_query($link1 ," select asp_price   from part_master where partcode = '".$_POST['locstk']."' "));


	 echo $stk_row[0]."~".$_POST['indxx']."~".$price['asp_price'];



}

////// get stock status on the basis of partcode

############## defective stock return ############################
  if($_POST['defectiveavlstock']){

    if($_POST[stocknature] == 'broken') {
    
    ######### case 1 receive stock as damage 
    //echo "SELECT sum(qty) as cnt  FROM `stock_ledger` WHERE `type_of_transfer` in ('Receive Stock','Stock Adjustment') and stock_type = 'Damage' and partcode = '".$_POST['defectiveavlstock']."' and owner_code = '".$_POST['location']."'  ORDER BY `id` DESC " ;

     $dmg_in =  mysqli_fetch_array(mysqli_query($link1 , "SELECT sum(qty) as cnt  FROM `stock_ledger` WHERE `type_of_transfer` in ('Receive Stock','Stock Adjustment') and stock_type = 'Damage' and partcode = '".$_POST['defectiveavlstock']."' and to_party = '".$_POST['location']."'  ORDER BY `id` DESC "));  
		
	  $dmg_in2 =  mysqli_fetch_array(mysqli_query($link1 , "SELECT sum(qty) as cnt  FROM `stock_ledger` WHERE `type_of_transfer` = 'Stock IN' and action_taken = 'Stock Uploader' and stock_type = 'Damage' and partcode = '".$_POST['defectiveavlstock']."' and owner_code = '".$_POST['location']."'  ORDER BY `id` DESC ")); 
		
		$totaldamage = $dmg_in2[cnt]+$dmg_in[cnt];
 
     $stk_query="SELECT broken  FROM client_inventory where  partcode='".$_POST['defectiveavlstock']."' and location_code='".$_POST['location']."' and broken <= '".$totaldamage."' ";

     $stk_res=mysqli_query($link1,$stk_query);

	 $stk_row = mysqli_fetch_array($stk_res);
	 
	 $sql = mysqli_fetch_array(mysqli_query($link1,"select partname,hsn_code,mileage from part_master where partcode = '".$_POST['defectiveavlstock']."' "));

	 echo $stk_row[0]."~".$sql[0]."~".$_POST['indxx']."~".$sql['partname']."~".$sql['hsn_code']."~".$sql['mileage'];
     
     }
     
     else if($_POST[stocknature] == 'faulty')
     {
     
		 $faulty_in =  mysqli_fetch_array(mysqli_query($link1 , "SELECT sum(qty) as cnt  FROM `stock_ledger` WHERE `type_of_transfer` = 'Stock Adjustment' and stock_type = 'Faulty' and partcode = '".$_POST['defectiveavlstock']."' and to_party = '".$_POST['location']."'  ORDER BY `id` DESC "));  
		 
		 $faulty_in2 =  mysqli_fetch_array(mysqli_query($link1 , "SELECT sum(qty) as cnt  FROM `stock_ledger` WHERE `type_of_transfer` = 'Stock IN' and action_taken = 'Stock Uploader' and stock_type = 'Faulty' and partcode = '".$_POST['defectiveavlstock']."' and owner_code = '".$_POST['location']."'  ORDER BY `id` DESC ")); 
		 
		 $totalfaulty = $faulty_in[cnt]+$faulty_in2[cnt];
 
     $stk_query="SELECT faulty  FROM client_inventory where  partcode='".$_POST['defectiveavlstock']."' and location_code='".$_POST['location']."' and faulty <= '".$totalfaulty."' ";

     $stk_res=mysqli_query($link1,$stk_query);

	 $stk_row = mysqli_fetch_array($stk_res);
	 
	 $sql = mysqli_fetch_array(mysqli_query($link1,"select partname,hsn_code,mileage from part_master where partcode = '".$_POST['defectiveavlstock']."' "));

	 echo $stk_row[0]."~".$sql[0]."~".$_POST['indxx']."~".$sql['partname']."~".$sql['hsn_code']."~".$sql['mileage'];
     
     }
     
     
}


	  
?>