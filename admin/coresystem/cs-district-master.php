<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$district_master = new DistrictMasterController($link1);

if (isset($_REQUEST['save_district'])) {
    $district_master->saveDistrict($_REQUEST);
}
if (isset($_REQUEST['update_district'])) {
    $district_master->updateDistrict($_REQUEST);
}
if (isset($_REQUEST['delete_district'])) {
    $district_master->deleteDistrict($_REQUEST);
}
if (isset($_REQUEST['view_district'])) {
    $districtid = intval(htmlspecialchars($_REQUEST['districtid']));
    $district_master->viewDistrict($districtid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class DistrictMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new DistrictMasterService($link1);
    }

    public function saveDistrict($request){
        $district     = trim($request['district_name'] ?? '');
        $districtcode = trim($request['district_code'] ?? '');
        $countryid    = intval($request['country'] ?? 0);
        $stateid      = intval($request['state'] ?? 0);

        if ($district === '') {
            header("location:../district_master.php?error=District Name is required.");
            exit();
        }
        if ($districtcode === '') {
            header("location:../district_master.php?error=District Code is required.");
            exit();
        }
        if ($countryid <= 0) {
            header("location:../district_master.php?error=Country is required.");
            exit();
        }
        if ($stateid <= 0) {
            header("location:../district_master.php?error=State is required.");
            exit();
        }

        $result = $this->service->createDistrict($district, $districtcode, $countryid, $stateid);

        if ($result['success']) {
            $msg = "District added successfully.";
            header("location:../district_master.php?msg=$msg"); exit();
        } else {
            $msg = $result['message'];
            header("location:../district_master.php?error=$msg"); exit();
        }
    }

    public function updateDistrict($request){

        $districtid   = intval($request['hdisid'] ?? 0);
        $district     = trim($request['district_name'] ?? '');
        $districtcode = trim($request['district_code'] ?? '');
        $countryid    = intval($request['country'] ?? 0);
        $stateid      = intval($request['state'] ?? 0);
        $status       = $request['ustatus'] ?? 'A';

        if ($districtid <= 0) {
            header("location:../district_master.php?error=Invalid District ID.");
            exit();
        }
        if ($district === '') {
            header("location:../district_master.php?error=District Name is required");
            exit();
        }
        if ($districtcode === '') {
            header("location:../district_master.php?error=District Code is required.");
            exit();
        }
        if ($countryid <= 0) {
            header("location:../district_master.php?error=Country is required.");
            exit();
        }
        if ($stateid <= 0) {
            header("location:../district_master.php?error=State is required.");
            exit();
        }

        $result = $this->service->modifyDistrict($districtid, $district, $districtcode, $countryid, $stateid, $status);

        if ($result['success']) {
            header('location:../district_master.php?msg=District updated successfully.'); exit();
        } else {
            $error = $result['message'];
            header("location:../district_master.php?error=$error"); exit();
        }
    }

    public function deleteDistrict($request){
        $districtid = intval($request['districtid'] ?? 0);

        if ($districtid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid District ID."]);
            return;
        }

        $result = $this->service->removeDistrict($districtid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "District deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewDistrict($districtid){
        if ($districtid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid District ID."]);
            return;
        }

        $district = $this->service->getDistrict($districtid);
        if ($district) {
            echo json_encode(["status" => "success", "data" => $district]);
        } else {
            echo json_encode(["status" => "error", "message" => "District not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, etc.)
   ========================================================== */
class DistrictMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new DistrictMasterRepository($link1);
    }

    public function createDistrict($district, $districtcode, $countryid, $stateid){
        if ($this->repo->districtNameExists($district, $stateid)) {
            return ["success" => false, "message" => "District Name already exists for this State."];
        }

        $districtid = $this->repo->insertDistrict($district, $districtcode, $countryid, $stateid);

        if ($districtid) {
            return ["success" => true, "districtid" => $districtid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyDistrict($districtid, $district, $districtcode, $countryid, $stateid, $status){

//        if ($this->repo->districtNameExists($district, $stateid, $districtid)) {
//            return ["success" => false, "message" => "District Name already exists for this State."];
//        }

        $ok = $this->repo->updateDistrict($districtid, $district, $districtcode, $countryid, $stateid, $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeDistrict($districtid){
        // agar city_master ya kahi aur district_id foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteDistrict($districtid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or district not found."];
    }

    public function getDistrict($districtid){
        return $this->repo->findById($districtid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */
class DistrictMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function districtNameExists($district, $stateid, $excludeId = null)
    {
        $district = mysqli_real_escape_string($this->link1, $district);
        $stateid  = (int)$stateid;

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT districtid FROM district_master WHERE district = '$district' AND stateid = $stateid AND districtid != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT districtid FROM district_master WHERE district = '$district' AND stateid = $stateid LIMIT 1";
        }
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertDistrict($district, $districtcode, $countryid, $stateid)
    {
        $district     = mysqli_real_escape_string($this->link1, $district);
        $districtcode = mysqli_real_escape_string($this->link1, $districtcode);
        $countryid    = (int)$countryid;
        $stateid      = (int)$stateid;

        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');
        $status = 'A';

        $sql = "INSERT INTO district_master
            (district, districtcode, countryid, stateid, updateby, update_date)
            VALUES ('$district', '$districtcode', $countryid, $stateid, '$updateby', '$updatedate')";


        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateDistrict($districtid, $district, $districtcode, $countryid, $stateid, $status)
    {
        $districtid   = (int)$districtid;
        $district     = mysqli_real_escape_string($this->link1, $district);
        $districtcode = mysqli_real_escape_string($this->link1, $districtcode);
        $countryid    = (int)$countryid;
        $stateid      = (int)$stateid;
        $status       = mysqli_real_escape_string($this->link1, $status);

        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');

        $sql = "UPDATE district_master
            SET district = '$district',
                districtcode = '$districtcode',
                countryid = $countryid,
                stateid = $stateid,
                updateby = '$updateby',
                update_date = '$updatedate'
            WHERE districtid = $districtid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteDistrict($districtid){
        $districtid = (int)$districtid;
        $sql = "DELETE FROM district_master WHERE districtid = $districtid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($districtid)
    {
        $districtid = (int)$districtid;

        $sql = "SELECT * FROM district_master WHERE districtid = $districtid LIMIT 1";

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