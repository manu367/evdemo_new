<?php
include "../includes/config.php";
global $link1;



if(isset($_REQUEST['country_by_state'])){
    header('Content-Type: application/json');
    $country=$_REQUEST['country']??'';
    $state=getCountryByState($link1,$country,'stateid,state');
    echo json_encode($state);exit();
}

if(isset($_REQUEST['state_by_city'])){
    header('Content-Type: application/json');
    $state=$_REQUEST['state']??'';
    $city=getStatebyCities($link1,$state,"id,cityid,city");
    echo json_encode($city);exit();
}

if (isset($_REQUEST['state_by_district'])) {
    header('Content-Type: application/json');
    $country = mysqli_real_escape_string($link1, $_REQUEST['countryid'] ?? '');
    $state   = mysqli_real_escape_string($link1, $_REQUEST['stateid'] ?? '');
    $sql = "SELECT districtid , district ,districtcode 
            FROM district_master
            WHERE countryid='$country'
              AND stateid='$state'
            ORDER BY district ASC";
    $result = mysqli_query($link1, $sql);
    $data = [];
    if ($result) {
        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }
    }
    echo json_encode($data);
    exit;
}

echo "No Accesable Diractly";exit();