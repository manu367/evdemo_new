<?php
include "../../includes/config.php";
global $link1;
header('Content-Type: application/json');

$brand_master = new UnitMasterController($link1);

if (isset($_REQUEST['save_unit'])) {
    $brand_master->saveUnit($_REQUEST);
}
if (isset($_REQUEST['update_unit'])) {
    $brand_master->updateUnit($_REQUEST);
}
if (isset($_REQUEST['delete_unit'])) {
    //$brand_master->deleteunit($_REQUEST);
}
if (isset($_REQUEST['view_unit'])) {
    $unitid = intval(htmlspecialchars($_REQUEST['unitid']));
    $brand_master->viewUnit($unitid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class UnitMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new UnitMasterService($link1);
    }

    public function saveUnit($request){
        $unitname = trim($request['unitname'] ?? '');
        $unitcode = trim($request['unitcode'] ?? '');

        if ($unitname === '') {
            header("location:../unit_master.php?error=Unit Name is required.");exit();
        }
        if ($unitcode === '') {
            header("location:../unit_master.php?error=Unit Code is required.");exit();
        }

        $result = $this->service->createUnit($unitname, $unitcode);

        if ($result['success']) {
            header("location:../unit_master.php?msg=Unit added successfully.");exit();
        } else {
            $msg=$result['message'];
            header("location:../unit_master.php?error=$msg");exit();
        }
    }

    public function updateUnit($request){
        $unitid    = intval($request['unitid'] ?? 0);
        $unitname  = trim($request['unitnme_u'] ?? '');
        $unitcode  = trim($request['unit_code_u'] ?? '');
        $status    = $request['unit_status_u'] ?? 'A';

        if ($unitid <= 0) {
            header("location:../unit_master.php?error=Invalid Unit ID.");exit();
        }
        if ($unitname === '') {
            header("location:../unit_master.php?error=Unit Name is required.");exit();
        }
        if ($unitcode === '') {
            header("location:../unit_master.php?error=Unit Code is required.");exit();
        }

        $result = $this->service->modifyUnit($unitid, $unitname, $unitcode, $status);

        if ($result['success']) {
            header("location:../unit_master.php?msg=Unit updated successfully..");exit();
        } else {
            $msg=$result['message'];
            header("location:../unit_master.php?error=$msg");exit();
        }
    }

    public function deleteunit($request){
        $unitid = intval($request['unitid'] ?? 0);

        if ($unitid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Unit ID."]);
            return;
        }

        $result = $this->service->removeUnit($unitid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Unit deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewUnit($unitid){
        if ($unitid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Unit ID."]);
            return;
        }

        $unit = $this->service->getUnit($unitid);

        if ($unit) {
            echo json_encode(["status" => "success", "data" => $unit]);
        } else {
            echo json_encode(["status" => "error", "message" => "Unit not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check etc), calls Repository
   ========================================================== */
class UnitMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new UnitMasterRepository($link1);
    }

    public function createUnit($unitname, $unitcode){

//        if ($this->repo->unitCodeExists($unitcode)) {
//            return ["success" => false, "message" => "Unit Code already exists."];
//        }

        $unitid = $this->repo->insertUnit($unitname, $unitcode);

        if ($unitid) {
            return ["success" => true, "unitid" => $unitid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyUnit($unitid, $unitname, $unitcode, $status){

//        if ($this->repo->unitCodeExists($unitcode, $unitid)) {
//            return ["success" => false, "message" => "Unit Code already exists."];
//        }
        $ok = $this->repo->updateUnit($unitid, $unitname, $unitcode,  $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeUnit($unitid){
        // agar part_master me unitid foreign key ki tarah use ho raha hai, to yaha usage-check laga sakte hain
        $ok = $this->repo->deleteUnit($unitid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or unit not found."];
    }

    public function getUnit($unitid){
        return $this->repo->findById($unitid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared statements only
   ========================================================== */
class UnitMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function unitCodeExists($unitcode, $excludeId = null){
        if ($excludeId) {
            $stmt = mysqli_prepare($this->link1, "SELECT unitid FROM unit_master WHERE unitcode = ? AND unitid != ? LIMIT 1");
            mysqli_stmt_bind_param($stmt, "si", $unitcode, $excludeId);
        } else {
            $stmt = mysqli_prepare($this->link1, "SELECT unitid FROM unit_master WHERE unitcode = ? LIMIT 1");
            mysqli_stmt_bind_param($stmt, "s", $unitcode);
        }
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $exists = mysqli_num_rows($res) > 0;
        mysqli_stmt_close($stmt);
        return $exists;
    }

    public function insertUnit($unitname, $unitcode)
    {
        $unitname  = mysqli_real_escape_string($this->link1, $unitname);
        $unitcode  = mysqli_real_escape_string($this->link1, $unitcode);


        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');
        $status     = 'A';

        $sql = "INSERT INTO unit_master ( unitname, unitcode, companyid, remark, status, updateby, update_date )
            VALUES ( '$unitname','$unitcode','', '', '$status', '$updateby', '$updatedate' )";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateUnit($unitid, $unitname, $unitcode, $status)
    {
        $unitid    = (int)$unitid;


        $unitname  = mysqli_real_escape_string($this->link1, $unitname);
        $unitcode  = mysqli_real_escape_string($this->link1, $unitcode);
        $status    = mysqli_real_escape_string($this->link1, $status);

        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');

        $sql = "UPDATE unit_master
            SET unitname   = '$unitname',
                unitcode   = '$unitcode',
                status     = '$status',
                updateby   = '$updateby',
                update_date = '$updatedate'
            WHERE unitid = $unitid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteUnit($unitid){
        $stmt = mysqli_prepare($this->link1, "DELETE FROM unit_master WHERE unitid = ?");
        mysqli_stmt_bind_param($stmt, "i", $unitid);
        $ok = mysqli_stmt_execute($stmt);
        $affected = mysqli_stmt_affected_rows($stmt);
        mysqli_stmt_close($stmt);
        return $ok && $affected > 0;
    }

    public function findById($unitid)
    {
        $unitid = (int)$unitid;

        $sql = "SELECT
                unitid,
                unitname,
                unitcode,
                companyid,
                remark,
                status,
                updateby,
                update_date
            FROM unit_master
            WHERE unitid = $unitid
            LIMIT 1";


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