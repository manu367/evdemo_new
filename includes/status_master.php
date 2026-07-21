<?php
function getMyStatus($statusid){
if($statusid=="0"){ $mystatus="Open";}
else if($statusid=="1"){ $mystatus="Pending";}
else if($statusid=="2"){ $mystatus="Assigned";}
else if($statusid=="3"){ $mystatus="Repaired";}
else if($statusid=="4"){ $mystatus="QC Done";}
else if($statusid=="5"){ $mystatus="BER";}
else if($statusid=="6"){ $mystatus="Closed";}
else if($statusid=="7"){ $mystatus="Handover";}
else if($statusid=="8"){ $mystatus="Approval Pending";}
else if($statusid=="9"){ $mystatus="Approved";}
else if($statusid=="10"){ $mystatus="Rejected";}
else if($statusid=="11"){ $mystatus="Non Contactable";}
else {$mystatus="NA";}
return $mystatus;
}
function getStatus($statusid){
	if($statusid=="0"){ $mystatus="Open";}
else if($statusid=="1"){ $mystatus="Pending";}
else if($statusid=="2"){ $mystatus="Pending";}
else if($statusid=="3"){ $mystatus="Repaired";}
else if($statusid=="4"){ $mystatus="QC Done";}
else if($statusid=="5"){ $mystatus="BER";}
else if($statusid=="6"){ $mystatus="Closed";}
else if($statusid=="7"){ $mystatus="Handover";}
else if($statusid=="8"){ $mystatus="Approval Pending";}
else if($statusid=="9"){ $mystatus="Approved";}
else if($statusid=="10"){ $mystatus="Rejected";}
else if($statusid=="11"){ $mystatus="Non Contactable";}
else {$mystatus="NA";}
return $mystatus;
}
function getQueryType($statusid){
if($statusid=="0"){ $mystatus="Query";}
else if($statusid=="1"){ $mystatus="Complaint";}
else if($statusid=="2"){ $mystatus="Information Request";}
else if($statusid=="3"){ $mystatus="Others";}
else {$mystatus="NA";}
return $mystatus;
}
function inhouse_status($statusid){
if($statusid=="2"){ $mystatus="Pending";}
else if($statusid=="3"){ $mystatus="Pending For Battery";}
else if($statusid=="4"){ $mystatus="Pending For CR/DR Note";}
else if($statusid=="5"){ $mystatus="Party Repl";}	
	else if($statusid=="7"){ $mystatus="CFA Repl";}	
	else if($statusid=="9"){ $mystatus="serial update";}	
else if($statusid=="6"){ $mystatus="closed";}
	else if($statusid=="13"){ $mystatus="Qc Pass";}
	else if($statusid=="14"){ $mystatus="Qc Fail";}
	else if($statusid=="15"){ $mystatus="Cancel";}
else {$mystatus="NA";}


return $mystatus;
}?>
