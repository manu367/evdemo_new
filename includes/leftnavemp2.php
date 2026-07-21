<?php //
//if($_SESSION['id_type']=="ASP" || $_SESSION['id_type']=="WH" || $_SESSION['id_type']=="DL" || $_SESSION['id_type']=="DWH" || $_SESSION['id_type']=="DWHU"){
//$arr_nav = array();
//?>
<!--<!DOCTYPE html>-->
<!--<html>-->
<!--<head>-->
<!-- <meta charset="utf-8">-->
<!---->
<!--    <style> -->
<!--        a:link { -->
<!--            text-decoration: none; -->
<!--        } -->
<!--        a:hover { -->
<!--            text-decoration: none; -->
<!--        } -->
<!--    </style>-->
<!-- -->
<!---->
<!--</head>-->
<?php
/////// get tab rights array
//$tab_array = getTabRights($_SESSION['userid'],$link1);
///*function job_details($asc,$status,$type,$loc_type,$link1){
////echo "select count(job_id) as job_count from jobsheet_data where status='".$status."'  and eng_id='".$eng_name."' ";
//if($loc_type=='CC'){
//$asp_loc="and userid='".$asc."'";
//
//}else {
//
//$asp_loc="and userid='".$asc."'";
//}
//if($type=="UNREC"){
//$st="status='1' and doa_rej_rmk=''";
//} else if($type=="APP"){
//$st="status='56' ";
//}else{
//$st="status in ('3','50','51','52','7','5','2') ";
//}
////echo "select count(job_id) as job_count from jobsheet_data where ".$st."  '".$asp_loc."'";
//$res_eng_p = mysqli_query($link1,"select count(id) as job_count from complaints_master where ".$st."  ".$asp_loc."");
//
//$row_count = mysqli_fetch_array($res_eng_p);
//if($row_count['job_count']!=''){
//$count_job=$row_count['job_count'];
//
//}else{
//$count_job=0;
//}
//
//return $count_job;
//}
//*/
//////  we check if location user is logging
//if($_SESSION['locusertype']=="LOCATION"){
//	$tabstr = " and tabid  in ('".implode("','",array_keys($tab_array))."')";
//	  $tabstr;
//}else{//// if location is logging
//	$tabstr = "";
//}
///////// default tab rights
//if($_SESSION['id_type']=="ASP"){
//	$tab_for=" tabfor in ('ASP')";
//} elseif($_SESSION['id_type']=="L3" || $_SESSION['id_type']=="L4"){
//	$tab_for=" tabfor in ('ASP','L3')";
//} elseif($_SESSION['id_type']=="WH"){
//	$tab_for=" tabfor in ('WH')";
//}
//elseif($_SESSION['id_type']=="DL" ||  $_SESSION['id_type']=="DWHU"){
//	$tab_for=" tabfor in ('DL')";
//}
//else if($_SESSION['id_type']=="DWH")
//{
//  $tab_for=" tabfor in ('DL','DWH')";
//}
//	else{
//	$tab_for=" tabfor in ('')";
//}
//
//
//
//if($menutab=="H"){
//?>
<!--<body onLoad=""></body>-->
<!--	<!--<div class="container-fluid">-->
<!--    	-->
<!--		-->
<!--  	</div> -->-->
<!--  	<div style="margin-right:10px;">-->
<!--  		<nav class="navbar navbar-inverse">-->
<!--			<div style="float:left; margin-left:5px;"><img src="../images/blogo.png"  width="130px;"  height="50px;" style="background-color:white"/></div> -->
<!--    		<ul class="nav navbar-nav ">-->
<!--				     <li class="dropdown"><a href="home_dashboarddl.php"><i class="fa --><?php //=$icon?><!-- fa-lg"></i>&nbsp;Home<span class="caret"></span></a>-->
<!--				-->
<!--               </li>  -->
<!--      			<!--<li --><?php //if($_REQUEST['pid']=="home" && $_REQUEST['hid']=="home"){ echo "class='active'";}?><!--><a href="home2.php?pid=home&hid=home"><i class="fa fa-home fa-lg"></i> Home</a></li> -->-->
<!--      			--><?php
//				$arr_nav[] = "home";
//				///////////////////// select main tab /////////
//				$res_maintab=mysqli_query($link1,"select maintabname , maintabicon from tab_master where status = '1' and ".$tab_for." ".$tabstr." group by maintabname order by maintabseq")or die("error1".mysqli_error($link1));
//				$num_maintab=mysqli_num_rows($res_maintab);
//        		if ($num_maintab > 0) { ///// start main tab if
//					//echo "ash";
//					$i=1;
//					while($row_maintab=mysqli_fetch_array($res_maintab)){ ////// start main tab while
//						$icon = $row_maintab['maintabicon'];
//						if($tabstr != ''){
//				?>
<!--      			<li class="dropdown --><?php //if($_REQUEST['hid'] == $row_maintab['maintabname']){ echo "active";} ?><!--"><a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa --><?php //=$icon?><!-- fa-lg"></i> --><?php //=$row_maintab['maintabname']?><!-- <span class="caret"></span></a>-->
<!--					<ul class="dropdown-menu">-->
<!--        			--><?php //
//			   		//////////////////// select sub tab of main tab ///////////////
//	           		$res_subtab=mysqli_query($link1,"select tabid , subtabname , subtabicon , filename from tab_master where status = '1' and  maintabname = '".$row_maintab['maintabname']."' and ".$tab_for." order by subtabseq");
//               		$num_subtab=mysqli_num_rows($res_subtab);
//               		if($num_subtab > 0) { /////start sub tab if
//                    	while($row_subtab=mysqli_fetch_array($res_subtab)){ /////// start sub tab while
//					 	///// check permission of this tab is given or not /////
//                        if($_SESSION['tabuserid']==''){
//							$state_acc=mysqli_query($link1,"select tabid from access_tab where status='1' and tabid='".$row_subtab['tabid']."' and userid='".$_SESSION['userid']."'")or die(mysqli_error($link1));
//						}
//                        else{
//							$state_acc=mysqli_query($link1,"select tabid from access_tab where status='1' and tabid='".$row_subtab['tabid']."' and userid='".$_SESSION['tabuserid']."'")or die(mysqli_error($link1));
//						}
//				  		$num=mysqli_num_rows($state_acc);
//						if($num > 0) {
//					?><!-- -->
<!--		 			<li --><?php //if($tab_array[$row_subtab['tabid']] == 1 || $_SESSION['locusertype']=="LOCATION"){  $arr_nav[] = $row_subtab['tabid'];}?><!-- --><?php //if($_REQUEST['hid'] == $row_maintab['maintabname'] && $_REQUEST['pid'] == $row_subtab['tabid']){ echo 'class="active"';}?><!--><a href="--><?php //=$row_subtab['filename'];?><!--.php?pid=--><?php //=$row_subtab['tabid']?><!--&hid=--><?php //=$row_maintab['maintabname']?><!--&icn=--><?php //=$row_subtab['subtabicon']?><!--"><i class="fa --><?php //=$row_subtab['subtabicon']?><!-- fa-lg"></i>&nbsp;&nbsp;--><?php //=$row_subtab['subtabname']?><!--</a></li>-->
<!--          			--><?php //
//					  }
//					}///// end sub tab while
//			   	}//// end sub tab if
//		  		?>
<!--        	</ul>-->
<!--        </li>-->
<!--        --><?php
//		$i++;
//		}
//		}////// end main tab while
//		}//// end main tab if
//		?>
<!--        -->
<!--         <li class="dropdown"><a class="dropdown-toggle" data-toggle="dropdown" href="#"><i class="fa --><?php //=$icon?><!-- fa-lg"></i>&nbsp;Account<span class="caret"></span></a>-->
<!--				<ul class="dropdown-menu">-->
<!--                <li> --><?php //echo $_SESSION['uname']."(".$_SESSION['userid'].")";?><!--</li>-->
<!--        	-->
<!--				 <li --><?php //if($_REQUEST['pid']=="chngpwdwh" && $_REQUEST['hid']=="chngpwd"){ echo "class='active'";} ?><!-- style="font-size:14pX">      -->
<!--                   <a href="../changepwdloc.php?pid=chngpwdwh&hid=chngpwd"><i class="fa fa-user-secret fa-lg"></i> Change Password-->
<!--                 	</a> -->
<!--                 </li>-->
<!--                <li>-->
<!--                  <a href="../logout.php">-->
<!--                  <i class="fa fa-power-off fa-lg"></i> Logout-->
<!--                  </a>-->
<!--                  </li>    -->
<!--                </ul>-->
<!--               </li>  -->
<!--    </ul>-->
<!--	</div>-->
<!--</nav>-->
<!---->
<!--     -->
<?php //
//}else{
//
//?>
<!--	<script>-->
<!-- function menubar(){-->
<!-- 	var mainclass = $('#home').attr('class');-->
<!--	var navclass = $('#navdiv').attr('class');-->
<!--/*	if(navclass=="col-sm-3 nav-side-menu"){-->
<!--		$('#navdiv').css("display","none");-->
<!--		$("#navdiv").attr('class', 'nav-side-menu');-->
<!--	}else{-->
<!--		$('#navdiv').css("display","");-->
<!--		$("#navdiv").attr('class', 'col-sm-3 nav-side-menu');-->
<!--	}*/-->
<!--	//alert(mainclass);-->
<!--	if(navclass=="col-sm-3 nav-side-menu"){-->
<!--		$('#navdiv').css("display","none");-->
<!--		$("#navdiv").attr('class', 'nav-side-menu');-->
<!--		$("#home").attr('class', 'col-sm-12');-->
<!--	}else{-->
<!--		$('#navdiv').css("display","");-->
<!--		$("#navdiv").attr('class', 'col-sm-3 nav-side-menu');-->
<!--		$("#home").attr('class', 'col-sm-9');-->
<!--	}-->
<!-- }-->
<!-- </script>-->
<!---->
<!---->
<!--<!--<div class="col-sm-3" align="right"><i class="fa fa-align-justify fa-lg" aria-hidden="true" onClick="menubar()"></i></div><br/>-->-->
<!--<div class="col-sm-3 nav-side-menu" style="padding-left:0px;padding-right:0px;" id="navdiv">-->
<!--   <div style="background-color:#FFFFFF"><img src="../images/blogo.png"  width="230px;"  height="70px;" style="background-color:white"/></div>-->
<!--    <i class="fa fa-bars fa-2x toggle-btn" data-toggle="collapse" data-target="#menu-content"></i>-->
<!--        <div class="menu-list">-->
<!--            <br>-->
<!--            --><?php //
//                         if (isset($_SESSION['uname'])) {
//						?>
<!--              Welcome --><?php //echo $_SESSION['uname']." (".$_SESSION['userid'].")";?><!--<br/>-->
<!--               --><?php //echo date("l, F dS Y");?>
<!--             --><?php // } ?><!--<br/><br/>-->
<!--            <ul id="menu-content" class="menu-content collapse out">-->
<!--              --><?php //if($_SESSION['id_type']=="DWH") {?>
<!--                <a href="../home_dashboard.php?pid=home&hid=home" style="color:white">   <li --><?php //if($_REQUEST['pid']=="home" && $_REQUEST['hid']=="home"){ echo "class='active'";}?><!-->-->
<!--                  --><?php //} else {?>
<!--                          <a href="../home_dashboarddl.php?pid=home&hid=home" style="color:white">   <li --><?php //if($_REQUEST['pid']=="home" && $_REQUEST['hid']=="home"){ echo "class='active'";}?><!-->-->
<!--                --><?php //}?>
<!--               -->
<!--                  <i class="fa fa-home fa-lg" style="color:#e0a800"></i> Home-->
<!--                  -->
<!--                </li></a>-->
<!--              --><?php
//			  $arr_nav[] = "home";
//
//
//			  ///////////////////// select main tab /////////
//	          $res_maintab=mysqli_query($link1,"select maintabname , maintabicon from tab_master where status = '1' and ".$tab_for." ".$tabstr." group by maintabname order by maintabseq")or die("error1".mysqli_error($link1));
//              $num_maintab=mysqli_num_rows($res_maintab);
//              if ($num_maintab > 0) { ///// start main tab if
//			  	$i=1;
//                while($row_maintab=mysqli_fetch_array($res_maintab)){ ////// start main tab while
//				$icon = $row_maintab['maintabicon'];
//			  ?>
<!--                <li data-toggle="collapse" data-target="#products--><?php //=$i?><!--" class="collapsed --><?php //if($_REQUEST['hid'] == $row_maintab['maintabname']){ echo "active";} ?><!--">-->
<!--                  <a href="#"><i class="fa --><?php //=$icon?><!-- fa-lg" style="color:#36b9cc"></i> --><?php //=$row_maintab['maintabname']?><!-- <span class="arrow"></span></a>-->
<!--                </li>-->
<!--                <ul --><?php //if($_REQUEST['hid'] == $row_maintab['maintabname']){ echo "class='collapsed'";}else{ echo "class='collapse'";} ?><!-- id="products--><?php //=$i?><!--">-->
<!--               --><?php //
//			   //////////////////// select sub tab of main tab ///////////////
//	           $res_subtab=mysqli_query($link1,"select tabid , subtabname , subtabicon , filename from tab_master where status = '1' and  maintabname = '".$row_maintab['maintabname']."' and ".$tab_for." order by subtabseq");
//               $num_subtab=mysqli_num_rows($res_subtab);
//               if ($num_subtab > 0) {
//			    /////start sub tab if
//                    while($row_subtab=mysqli_fetch_array($res_subtab)){ /////// start sub tab while
//					 ///// check permission of this tab is given or not
//					  if($tab_array[$row_subtab['tabid']] == 1 && $_SESSION['locusertype']=="LOCATION"){
//
//						  $arr_nav[] = $row_subtab['tabid'];
//			   ?>
<!--               <a href="--><?php //=$row_subtab['filename'];?><!--.php?pid=--><?php //=$row_subtab['tabid']?><!--&hid=--><?php //=$row_maintab['maintabname']?><!--" style="color:white">     <li --><?php //if($_REQUEST['pid']==$row_subtab['tabid'] && $_REQUEST['hid'] == $row_maintab['maintabname']){ echo "class='active'";} ?><!-->&nbsp;&nbsp;&nbsp;&nbsp;<i class="fa --><?php //=$row_subtab['subtabicon']?><!-- fa-lg" style="color:#1cc88a"></i>&nbsp;--><?php //=$row_subtab['subtabname']?><!--</li></a>-->
<!--               --><?php //
//					  }
//					}///// end sub tab while
//			   }//// end sub tab if
//			   ?>
<!--                </ul>-->
<!--                --><?php
//			    $i++;
//				}////// end main tab while
//			  }//// end main tab if
//			  ?>
<!--			   --><?php //if($_SESSION['id_type']  == 'ASP')  { $arr_nav[] = "chngpwdasp";?>
<!--			<a  href="../asp/changepassword.php?pid=chngpwdasp&hid=chngpwd" style="color:white">  <li --><?php //if($_REQUEST['pid']=="chngpwdasp" && $_REQUEST['hid']=="chngpwd"){ echo "class='active'";} ?><!-- style="font-size:14px">               -->
<!--                   <i class="fa fa-user-secret fa-lg" style="color:white"></i> Change Password-->
<!--                 -->
<!--                 </li>	</a> --><?php //}  else if ($_SESSION['id_type']  == 'WH') { $arr_nav[] = "chngpwdwh";?>
<!--				   <a href="../wh/changepassword.php?pid=chngpwdwh&hid=chngpwd" style="color:white"> <li --><?php //if($_REQUEST['pid']=="chngpwdwh" && $_REQUEST['hid']=="chngpwd"){ echo "class='active'";} ?><!-- style="font-size:14pX">      -->
<!--                <i class="fa fa-user-secret fa-lg"></i> Change Password-->
<!--                 	-->
<!--                 </li></a> --><?php //}?>
<!--              <a href="../logout.php" style="color:white">   <li>-->
<!--                 -->
<!--                  <i class="fa fa-power-off fa-lg" style="color:#c82333"></i> Logout-->
<!--                 -->
<!--                </li> </a>-->
<!--				<li>-->
<!--                  <i></i>-->
<!--                </li>-->
<!--				--><?php //if($_SESSION['id_type']  == 'ASP')  {?>
<!--				<li style="margin-left:10px;">-->
<!--                  <!--<a href="">-->-->
<!--                  <i class="fa fa-circle fa-lg" style="color:#FF0000"></i> Total Unrecognized Call<span style="display: inline-block;padding-left: 10px;padding-right: 10px;vertical-align: middle;float: right;">--><?php //=job_details($_SESSION['userid'],'1',"UNREC",$_SESSION['id_type'],$link1);?><!--</span>-->
<!--                  <!--</a>-->-->
<!--                </li>-->
<!--				<li style="margin-left:10px;">-->
<!--                  <!--<a href="">-->-->
<!--                  <i class="fa fa-circle fa-lg" style="color:#FFFF00"></i> Not Assinged Call <span style="display: inline-block;padding-left: 10px;padding-right: 10px;vertical-align: middle;float: right;">--><?php //=job_details($_SESSION['userid'],'56',"APP",$_SESSION['id_type'],$link1);?><!--</span>-->
<!--                  <!--</a>-->-->
<!--                </li>-->
<!--				<li style="margin-left:10px;">-->
<!--                  <!--<a href="">-->-->
<!--                  <i class="fa fa-circle fa-lg" style="color:#00FF00"></i> Work In Progress <span style="display: inline-block;padding-left: 10px;padding-right: 10px;vertical-align: middle;float: right;">--><?php //=job_details($_SESSION['userid'],'56',"PEN",$_SESSION['id_type'],$link1);?><!--</span>-->
<!--                  <!--</a>-->-->
<!--                </li>-->
<!--				--><?php //}?>
<!--               -->
<!--            </ul>-->
<!--     </div>-->
<!--</div>-->
<!---->
<?php
//}
//if($_REQUEST["pid"]!=""){
//	if(in_array($_REQUEST["pid"], $arr_nav)){
//		/*	echo $_REQUEST["pid"];
//		print_r($arr_nav);*/
//	}else{
//		session_destroy();
//		$msg='3';
//		header("Location:index.php?msg=".$msg);
//		exit;
//	}
//}
//}else{
//session_destroy();
//$msg='3';
//header("Location:index.php?msg=".$msg);
//exit;
//}
//?>