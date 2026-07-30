<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$designation_master = new DesignationMasterController($link1);

if (isset($_REQUEST['save_designation'])) {
    $designation_master->saveDesignation($_REQUEST);
}
if (isset($_REQUEST['update_designation'])) {
    $designation_master->updateDesignation($_REQUEST);
}
if (isset($_REQUEST['delete_designation'])) {
    $designation_master->deleteDesignation($_REQUEST);
}
if (isset($_REQUEST['view_designation'])) {
    $designationid = intval(htmlspecialchars($_REQUEST['designationid']));
    $designation_master->viewDesignation($designationid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class DesignationMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new DesignationMasterService($link1);
    }

    public function saveDesignation($request){
        $name    = trim($request['name'] ?? '');
        $details = trim($request['details'] ?? '');

        if ($name === '') {
            header("location:../designation_master.php?error=Designation Name is required.");
            exit();
        }

        $result = $this->service->createDesignation($name, $details);

        if ($result['success']) {
            $msg = "Designation added successfully.";
            header("location:../designation_master.php?msg=$msg"); exit();
        } else {
            $msg = $result['message'];
            header("location:../designation_master.php?error=$msg"); exit();
        }
    }

    public function updateDesignation($request){
        $designationid = intval($request['designationid'] ?? 0);
        $name           = trim($request['uname'] ?? '');
        $details        = trim($request['udetails'] ?? '');
        $status         = $request['ustatus'] ?? 'A';

        if ($designationid <= 0) {
            header("location:../designation_master.php?error=Invalid Designation ID.");
            exit();
        }
        if ($name === '') {
            header("location:../designation_master.php?error=Designation Name is required");
            exit();
        }

        $result = $this->service->modifyDesignation($designationid, $name, $details, $status);

        if ($result['success']) {
            header('location:../designation_master.php?msg=Designation updated successfully.'); exit();
        } else {
            $error = $result['message'];
            header("location:../designation_master.php?error=$error"); exit();
        }
    }

    public function deleteDesignation($request){
        $designationid = intval($request['designationid'] ?? 0);

        if ($designationid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Designation ID."]);
            return;
        }

        $result = $this->service->removeDesignation($designationid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Designation deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewDesignation($designationid){
        if ($designationid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Designation ID."]);
            return;
        }

        $designation = $this->service->getDesignation($designationid);
        if ($designation) {
            echo json_encode(["status" => "success", "data" => $designation]);
        } else {
            echo json_encode(["status" => "error", "message" => "Designation not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, etc.)
   ========================================================== */
class DesignationMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new DesignationMasterRepository($link1);
    }

    public function createDesignation($name, $details){
        if ($this->repo->designationNameExists($name)) {
            return ["success" => false, "message" => "Designation Name already exists."];
        }

        $designationid = $this->repo->insertDesignation($name, $details);

        if ($designationid) {
            return ["success" => true, "designationid" => $designationid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyDesignation($designationid, $name, $details, $status){

//        if ($this->repo->designationNameExists($name, $designationid)) {
//            return ["success" => false, "message" => "Designation Name already exists."];
//        }

        $ok = $this->repo->updateDesignation($designationid, $name, $details, $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeDesignation($designationid){
        // agar employee_master ya kahi aur designation_id foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteDesignation($designationid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or designation not found."];
    }

    public function getDesignation($designationid){
        return $this->repo->findById($designationid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */
class DesignationMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function designationNameExists($name, $excludeId = null)
    {
        $name = mysqli_real_escape_string($this->link1, $name);

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT id FROM designation_master WHERE dname = '$name' AND id != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT id FROM designation_master WHERE dname = '$name' LIMIT 1";
        }

        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertDesignation($name, $details)
    {
        $name    = mysqli_real_escape_string($this->link1, $name);
        $details = mysqli_real_escape_string($this->link1, $details);
        $status = 'A';

        $sql = "INSERT INTO designation_master
            (dname, details, status)
            VALUES ('$name', '$details', '$status')";


        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateDesignation($designationid, $name, $details, $status)
    {
        $designationid = (int)$designationid;
        $name          = mysqli_real_escape_string($this->link1, $name);
        $details       = mysqli_real_escape_string($this->link1, $details);
        $status        = mysqli_real_escape_string($this->link1, $status);

        $sql = "UPDATE designation_master
            SET dname = '$name',
                details = '$details',
                status = '$status'
            WHERE id = $designationid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteDesignation($designationid){
        $designationid = (int)$designationid;
        $sql = "DELETE FROM designation_master WHERE designationid = $designationid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($designationid)
    {
        $designationid = (int)$designationid;

        $sql = "SELECT id, dname, details, status FROM designation_master WHERE id = $designationid LIMIT 1";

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