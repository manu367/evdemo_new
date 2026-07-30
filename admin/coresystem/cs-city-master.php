<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$city_master = new CityMasterController($link1);

if (isset($_REQUEST['save_city'])) {
    $city_master->saveCity($_REQUEST);
}
if (isset($_REQUEST['update_city'])) {
    $city_master->updateCity($_REQUEST);
}
if (isset($_REQUEST['delete_city'])) {
    $city_master->deleteCity($_REQUEST);
}
if (isset($_REQUEST['view_city'])) {
    $cityid = intval(htmlspecialchars($_REQUEST['cityid']));
    $city_master->viewCity($cityid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class CityMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new CityMasterService($link1);
    }

    public function saveCity($request){
        $countryid     = intval($request['country'] ?? 0);
        $stateid       = intval($request['state'] ?? 0);
        $districtid    = intval($request['district'] ?? 0);

        $city          = trim($request['city'] ?? '');
        $sap_city_code       = trim($request['sap_city_code'] ?? '');
        $response_tat   = trim($request['response_tat'] ?? '');
        $resolution_tat = trim($request['resolution_tat'] ?? '');
        $pincode    = trim($request['pincode'] ?? '');
        $deliver_by          = trim($request['deliver_by'] ?? '');
        $cfa     = trim($request['cfa'] ?? '');
        $transit_tat    = trim($request['transit_tat'] ?? '');

        if ($city === '') {
            header("location:../city_master.php?error=City Name is required.");
            exit();
        }
        if ($districtid <= 0) {
            header("location:../city_master.php?error=District is required.");
            exit();
        }
        if ($stateid <= 0) {
            header("location:../city_master.php?error=State is required.");
            exit();
        }
        if ($countryid <= 0) {
            header("location:../city_master.php?error=Country is required.");
            exit();
        }

        $result = $this->service->createCity(
            $countryid,$stateid ,$districtid,$city,$sap_city_code,
            $response_tat,$resolution_tat,$pincode,$deliver_by,$cfa,$transit_tat
        );

        if ($result['success']) {
            $msg = "City added successfully.";
            header("location:../city_master.php?msg=$msg"); exit();
        } else {
            $msg = $result['message'];
            header("location:../city_master.php?error=$msg"); exit();
        }
    }

    public function updateCity($request){
        $cityid        = intval($request['cityid'] ?? 0);
        $city          = trim($request['city'] ?? '');
        $sap_city_code          = trim($request['sap_city_code'] ?? '');
        $districtid    = intval($request['district'] ?? 0);
        $stateid       = intval($request['state'] ?? 0);
        $countryid     = intval($request['country'] ?? 0);
        $pincode       = trim($request['pincode'] ?? '');
        $responseTat   = trim($request['response_tat'] ?? '');
        $resolutionTat = trim($request['resolution_tat'] ?? '');
        $transitTat    = trim($request['transit_tat'] ?? '');
        $cfa           = trim($request['cfa'] ?? '');
        $deliverBy     = trim($request['deliver_by'] ?? '');
        $status        = $request['ustatus'] ?? 'A';

        if ($cityid <= 0) {
            header("location:../city_master.php?error=Invalid City ID.");
            exit();
        }
        if ($city === '') {
            header("location:../city_master.php?error=City Name is required");
            exit();
        }
        if ($districtid <= 0) {
            header("location:../city_master.php?error=District is required.");
            exit();
        }
        if ($stateid <= 0) {
            header("location:../city_master.php?error=State is required.");
            exit();
        }
        if ($countryid <= 0) {
            header("location:../city_master.php?error=Country is required.");
            exit();
        }

        $result = $this->service->modifyCity($cityid, $city, $districtid, $stateid, $countryid, $pincode, $responseTat, $resolutionTat, $transitTat, $cfa, $deliverBy, $status,$sap_city_code);

        if ($result['success']) {
            header('location:../city_master.php?msg=City updated successfully.'); exit();
        } else {
            $error = $result['message'];
            header("location:../city_master.php?error=$error"); exit();
        }
    }

    public function deleteCity($request){
        $cityid = intval($request['cityid'] ?? 0);

        if ($cityid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid City ID."]);
            return;
        }

        $result = $this->service->removeCity($cityid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "City deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewCity($cityid){
        if ($cityid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid City ID."]);
            return;
        }

        $city = $this->service->getCity($cityid);
        if ($city) {
            echo json_encode(["status" => "success", "data" => $city]);
        } else {
            echo json_encode(["status" => "error", "message" => "City not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, etc.)
   ========================================================== */
class CityMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new CityMasterRepository($link1);
    }

    public function createCity( $countryid,$stateid ,$districtid,$city,$sap_city_code,
                                $response_tat,$resolution_tat,$pincode,$deliver_by,$cfa,$transit_tat){
        if ($this->repo->cityNameExists($city, $districtid)) {
            return ["success" => false, "message" => "City Name already exists for this District."];
        }

        $cityid = $this->repo->insertCity($countryid,$stateid ,$districtid,$city,$sap_city_code,
            $response_tat,$resolution_tat,$pincode,$deliver_by,$cfa,$transit_tat);

        if ($cityid) {
            return ["success" => true, "cityid" => $cityid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyCity($cityid, $city, $districtid, $stateid, $countryid, $pincode, $responseTat, $resolutionTat, $transitTat, $cfa, $deliverBy, $status,$sap_city_code){

//        if ($this->repo->cityNameExists($city, $districtid, $cityid)) {
//            return ["success" => false, "message" => "City Name already exists for this District."];
//        }

        $ok = $this->repo->updateCity($cityid, $city, $districtid, $stateid, $countryid, $pincode, $responseTat, $resolutionTat, $transitTat, $cfa, $deliverBy, $status,$sap_city_code);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeCity($cityid){
        // agar location_master ya kahi aur city_id foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteCity($cityid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or city not found."];
    }

    public function getCity($cityid){
        return $this->repo->findById($cityid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */
class CityMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function cityNameExists($city, $districtid, $excludeId = null)
    {
        $city       = mysqli_real_escape_string($this->link1, $city);
        $districtid = (int)$districtid;

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT cityid FROM city_master WHERE city = '$city' AND districtid = $districtid AND cityid != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT cityid FROM city_master WHERE city = '$city' AND districtid = $districtid LIMIT 1";
        }

        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertCity($countryid,$stateid ,$districtid,$city,$sap_city_code,
                               $response_tat,$resolution_tat,$pincode,$deliver_by,$cfa,$transit_tat)
    {
        $city          = mysqli_real_escape_string($this->link1, $city);
        $districtid    = (int)$districtid;
        $stateid       = (int)$stateid;
        $countryid     = (int)$countryid;
        $$sap_city_code=mysqli_real_escape_string($this->link1,$sap_city_code);
        $pincode       = mysqli_real_escape_string($this->link1, $pincode);
        $responseTat   = mysqli_real_escape_string($this->link1, $response_tat);
        $resolutionTat = mysqli_real_escape_string($this->link1, $resolution_tat);
        $transitTat    = mysqli_real_escape_string($this->link1, $transit_tat);
        $cfa           = mysqli_real_escape_string($this->link1, $cfa);
        $deliverBy     = mysqli_real_escape_string($this->link1, $deliver_by);

        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');
        $status = 'A';



        $sql = "INSERT INTO city_master
            (city, districtid, stateid, countryid, pincode, response_tat, resolution_tat, transit_tat, cfa, deliver_by, updateby, cityid)
            VALUES ('$city', $districtid, $stateid, $countryid, '$pincode', '$responseTat', '$resolutionTat', '$transitTat', '$cfa', '$deliverBy', '$updateby',  '$sap_city_code')";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateCity($cityid, $city, $districtid, $stateid, $countryid, $pincode, $responseTat, $resolutionTat, $transitTat, $cfa, $deliverBy, $status,$sap_city_code)
    {
        $cityid        = (int)$cityid;
        $city          = mysqli_real_escape_string($this->link1, $city);
        $districtid    = (int)$districtid;
        $stateid       = (int)$stateid;
        $countryid     = (int)$countryid;
        $pincode       = mysqli_real_escape_string($this->link1, $pincode);
        $responseTat   = mysqli_real_escape_string($this->link1, $responseTat);
        $resolutionTat = mysqli_real_escape_string($this->link1, $resolutionTat);
        $transitTat    = mysqli_real_escape_string($this->link1, $transitTat);
        $cfa           = mysqli_real_escape_string($this->link1, $cfa);
        $deliverBy     = mysqli_real_escape_string($this->link1, $deliverBy);
        $status        = mysqli_real_escape_string($this->link1, $status);

        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');

        $sql = "UPDATE city_master
            SET city = '$city',
                districtid = $districtid,
                stateid = $stateid,
                countryid = $countryid,
                pincode = '$pincode',
                response_tat = '$responseTat',
                resolution_tat = '$resolutionTat',
                transit_tat = '$transitTat',
                cfa = '$cfa',
                deliver_by = '$deliverBy',
                cityid = '$sap_city_code',
                updateby = '$updateby'
            WHERE id = $cityid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteCity($cityid){
        $cityid = (int)$cityid;
        $sql = "DELETE FROM city_master WHERE cityid = $cityid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($cityid)
    {
        $cityid = (int)$cityid;
        $sql = "SELECT * FROM city_master WHERE cityid = $cityid LIMIT 1";
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        if (mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }
}