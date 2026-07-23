<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$brand_master = new BrandMasterController($link1);

if (isset($_REQUEST['save_brand'])) {
    $brand_master->saveBrand($_REQUEST);
}
if (isset($_REQUEST['update_brand'])) {
    $brand_master->updateBrand($_REQUEST);
}
if (isset($_REQUEST['delete_brand'])) {
    $brand_master->deleteBrand($_REQUEST);
}
if (isset($_REQUEST['view_brand'])) {
    $brandid = intval(htmlspecialchars($_REQUEST['brandid']));
    $brand_master->viewBrand($brandid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class BrandMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new BrandMasterService($link1);
    }

    public function saveBrand($request){
        $brandname = trim($request['abrandname'] ?? '');

        if ($brandname === '') {
            header("location:../brand_master.php?error=Brand Name is required.");
            exit();
        }

        $result = $this->service->createBrand($brandname,$request['abrandcode']);

        if ($result['success']) {
            $msg="Brand added successfully.";
            header("location:../brand_master.php?msg=$msg");exit();
        } else {
            $msg=$result['message'];
            header("location:../brand_master.php?error=$msg");exit();
        }
    }

    public function updateBrand($request){
        $brandid   = intval($request['brandid'] ?? 0);
        $brandname = trim($request['uname'] ?? '');
        $brandcode= trim($request['ucode'] ?? '');
        $status    = $request['ustatus'] ?? 'A';

        if ($brandid <= 0) {
            header("location:../brand_master.php?error=Invalid Brand ID.");
            exit();
        }
        if ($brandname === '') {
            header("location:../brand_master.php?error=Brand Name is required");
            exit();
        }

        $result = $this->service->modifyBrand($brandid, $brandname, $brandcode,$status);

        if ($result['success']) {
            header('location:../brand_master.php?msg=Brand updated successfully.');exit();
        } else {
            $error=$result['message'];
            header("location:../brand_master.php?error=$error");exit();
        }
    }

    public function deleteBrand($request){
        $brandid = intval($request['brandid'] ?? 0);

        if ($brandid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Brand ID."]);
            return;
        }

        $result = $this->service->removeBrand($brandid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Brand deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewBrand($brandid){
        if ($brandid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Brand ID."]);
            return;
        }

        $brand = $this->service->getBrand($brandid);
        if ($brand) {
            echo json_encode(["status" => "success", "data" => $brand]);
        } else {
            echo json_encode(["status" => "error", "message" => "Brand not found."]);
        }
    }
}

class BrandMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new BrandMasterRepository($link1);
    }

    public function createBrand($brandname,$brandcode){
        if ($this->repo->brandNameExists($brandname)) {
            return ["success" => false, "message" => "Brand Name already exists."];
        }

        $brandid = $this->repo->insertBrand($brandname,$brandcode);

        if ($brandid) {
            return ["success" => true, "brandid" => $brandid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyBrand($brandid, $brandname,$brandcode,$status){

//        if ($this->repo->brandNameExists($brandname, $brandid)) {
//            return ["success" => false, "message" => "Brand Name already exists."];
//        }

        $ok = $this->repo->updateBrand($brandid,$brandname,$brandcode,$status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeBrand($brandid){
        // agar part_master ya kahi aur brand_id foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteBrand($brandid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or brand not found."];
    }

    public function getBrand($brandid){
        return $this->repo->findById($brandid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared statements only
   ========================================================== */
class BrandMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function brandNameExists($brandname, $excludeId = null)
    {
        $brandname = mysqli_real_escape_string($this->link1, $brandname);

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT brandid FROM brand_master WHERE brandname = '$brandname' AND brandid != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT brandid FROM brand_master WHERE brandname = '$brandname' LIMIT 1";
        }
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertBrand($brandname, $brandCode)
    {
        $brandname = mysqli_real_escape_string($this->link1, $brandname);
        $brandCode  = mysqli_real_escape_string($this->link1, $brandCode);
        $updateby=$_SESSION['userid']??'admin';
        $updatedate=date('Yd-m-Y-H-i-s');
        $status='A';

        $sql = "INSERT INTO brand_master
            (brandname, brandcode,updateby, update_date, status)
            VALUES ('$brandname', '$brandCode', '$updateby', '$updatedate', '$status')";


        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        }else{
            throw new Exception(mysqli_error($this->link1));
        }

        return false;
    }

    public function updateBrand($brandid, $brandname, $brandCode, $status)
    {
        $brandid   = (int)$brandid;
        $brandname = mysqli_real_escape_string($this->link1, $brandname);
        $brandCode = mysqli_real_escape_string($this->link1, $brandCode);
        $status    = mysqli_real_escape_string($this->link1, $status);

        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');

        $sql = "UPDATE brand_master
            SET brandname = '$brandname',
                brandcode = '$brandCode',
                status = '$status',
                updateby = '$updateby',
                update_date = '$updatedate'
            WHERE brandid = $brandid";


        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteBrand($brandid){
        $brandid = (int)$brandid;
        $sql = "DELETE FROM brand_master WHERE brandid = $brandid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($brandid)
    {
        $brandid = (int)$brandid;

        $sql = "SELECT brandid, brandname, brandcode, status, updateby, update_date FROM brand_master WHERE brandid = $brandid LIMIT 1";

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