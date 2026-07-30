<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$country_master = new CountryMasterController($link1);

if (isset($_REQUEST['save_country'])) {
    $country_master->saveCountry($_REQUEST);
}
if (isset($_REQUEST['update_country'])) {
    $country_master->updateCountry($_REQUEST);
}
if (isset($_REQUEST['delete_country'])) {
    $country_master->deleteCountry($_REQUEST);
}
if (isset($_REQUEST['view_country'])) {
    $countryid = intval(htmlspecialchars($_REQUEST['countryid']));
    $country_master->viewCountry($countryid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class CountryMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new CountryMasterService($link1);
    }

    public function saveCountry($request){
        $countryname = trim($request['country_name'] ?? '');
        $countrycode = trim($request['country_code'] ?? '');

        if ($countryname === '') {
            header("location:../country_master.php?error=Country Name is required.");
            exit();
        }
        if ($countrycode === '') {
            header("location:../country_master.php?error=Country Code is required.");
            exit();
        }

        $result = $this->service->createCountry($countryname, $countrycode);

        if ($result['success']) {
            $msg = "Country added successfully.";
            header("location:../country_master.php?msg=$msg"); exit();
        } else {
            $msg = $result['message'];
            header("location:../country_master.php?error=$msg"); exit();
        }
    }

    public function updateCountry($request){
        $countryid   = intval($request['hcountryid'] ?? 0);
        $countryname = trim($request['country_name'] ?? '');
        $countrycode = trim($request['country_code'] ?? '');
        $status      = $request['ustatus'] ?? 'A';

        if ($countryid <= 0) {
            header("location:../country_master.php?error=Invalid Country ID.");
            exit();
        }
        if ($countryname === '') {
            header("location:../country_master.php?error=Country Name is required");
            exit();
        }
        if ($countrycode === '') {
            header("location:../country_master.php?error=Country Code is required.");
            exit();
        }

        $result = $this->service->modifyCountry($countryid, $countryname, $countrycode, $status);

        if ($result['success']) {
            header('location:../country_master.php?msg=Country updated successfully.'); exit();
        } else {
            $error = $result['message'];
            header("location:../country_master.php?error=$error"); exit();
        }
    }

    public function deleteCountry($request){
        $countryid = intval($request['countryid'] ?? 0);

        if ($countryid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Country ID."]);
            return;
        }

        $result = $this->service->removeCountry($countryid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Country deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewCountry($countryid){
        if ($countryid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Country ID."]);
            return;
        }

        $country = $this->service->getCountry($countryid);
        if ($country) {
            echo json_encode(["status" => "success", "data" => $country]);
        } else {
            echo json_encode(["status" => "error", "message" => "Country not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, etc.)
   ========================================================== */
class CountryMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new CountryMasterRepository($link1);
    }

    public function createCountry($countryname, $countrycode){
        if ($this->repo->countryNameExists($countryname)) {
            return ["success" => false, "message" => "Country Name already exists."];
        }

        $countryid = $this->repo->insertCountry($countryname, $countrycode);

        if ($countryid) {
            return ["success" => true, "countryid" => $countryid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyCountry($countryid, $countryname, $countrycode, $status){

//        if ($this->repo->countryNameExists($countryname, $countryid)) {
//            return ["success" => false, "message" => "Country Name already exists."];
//        }

        $ok = $this->repo->updateCountry($countryid, $countryname, $countrycode, $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeCountry($countryid){
        // agar state_master ya kahi aur country_id foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteCountry($countryid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or country not found."];
    }

    public function getCountry($countryid){
        return $this->repo->findById($countryid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */
class CountryMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function countryNameExists($countryname, $excludeId = null)
    {
        $countryname = mysqli_real_escape_string($this->link1, $countryname);

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT countryid FROM country_master WHERE countryname = '$countryname' AND countryid != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT countryid FROM country_master WHERE countryname = '$countryname' LIMIT 1";
        }
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertCountry($countryname, $countrycode)
    {
        $countryname = mysqli_real_escape_string($this->link1, $countryname);
        $countrycode = mysqli_real_escape_string($this->link1, $countrycode);

        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');
        $status = 'A';

        $sql = "INSERT INTO country_master
            (countryname, countrycode, updateby, update_date)
            VALUES ('$countryname', '$countrycode', '$updateby', '$updatedate')";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateCountry($countryid, $countryname, $countrycode, $status)
    {
        $countryid   = (int)$countryid;
        $countryname = mysqli_real_escape_string($this->link1, $countryname);
        $countrycode = mysqli_real_escape_string($this->link1, $countrycode);
        $status      = mysqli_real_escape_string($this->link1, $status);

        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');

        $sql = "UPDATE country_master
            SET countryname = '$countryname',
                countrycode = '$countrycode',
                updateby = '$updateby',
                update_date = '$updatedate'
            WHERE countryid = $countryid";
        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteCountry($countryid){
        $countryid = (int)$countryid;
        $sql = "DELETE FROM country_master WHERE countryid = $countryid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($countryid)
    {
        $countryid = (int)$countryid;

        $sql = "SELECT * FROM country_master WHERE countryid = $countryid LIMIT 1";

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