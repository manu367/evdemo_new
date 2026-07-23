<?php
include "../includes/config.php";
global $link1;

$location=new LocationController($link1);

if(isset($_REQUEST['countryid'])){
    header('Content-type:application/json');
    $country=$_REQUEST['countryid'];
    $sql="SELECT stateid , state FROM `state_master` WHERE countryid='$country' order by state";
    $result=mysqli_query($link1,$sql);
    $data=[];
    while($row=mysqli_fetch_array($result)){
        $data[]=[$row['stateid'],$row['state']];
    }
    echo json_encode($data);exit();
}

if(isset($_REQUEST['stateid'])){
    header('Content-type:application/json');
    $stateid=$_REQUEST['stateid'];
    $sql="SELECT id , cityid , city FROM `city_master` WHERE stateid='$stateid' order by city";
    $result=mysqli_query($link1,$sql);
    $data=[];
    while($row=mysqli_fetch_array($result)){
        $data[]=[$row['id'],$row['city']];
    }
    echo json_encode($data);exit();
}


if(isset($_REQUEST['view_location'])){
    echo $location->getAllLocations();
}

if(isset($_REQUEST['location_save'])){
    var_dump($_REQUEST);exit();
}

if(isset($_REQUEST['location_update'])){

}

if(isset($_REQUEST['location_permission_mapped'])){

}

if(isset($_REQUEST['location_mapped_brand'])){

}


class LocationController{
    private $db;
    public function __construct($link){
        $this->db=$link;
    }
    public function getAllLocations(){}
    public function saveLocation($data){}
    public function updateLocation($data){}
    public function mappedPermission($a,$b,$c,$d){}
    public function mappedBrand($locationid,$brandid){}
}
class LocationService{
    private $db;
    public function __construct($link){
        $this->db=$link;
    }
}
class LocationRepository{
    private $db;
    public function __construct($link){
        $this->db=$link;
    }
}