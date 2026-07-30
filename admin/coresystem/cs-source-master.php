<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$source_master = new SourceMasterController($link1);

if (isset($_REQUEST['save_source'])) {
    $source_master->saveSource($_REQUEST);
}
if (isset($_REQUEST['update_source'])) {
    $source_master->updateSource($_REQUEST);
}
if (isset($_REQUEST['delete_source'])) {
    $source_master->deleteSource($_REQUEST);
}
if (isset($_REQUEST['view_source'])) {
    $sourceid = intval(htmlspecialchars($_REQUEST['sourceid']));
    $source_master->viewSource($sourceid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class SourceMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new SourceMasterService($link1);
    }

    public function saveSource($request){
        $source = trim($request['sourcename'] ?? '');
        $status = trim($request['source_status_u'] ?? 'A');

        if ($source === '') {
            header("location:../source_master.php?error=Source Name is required.");
            exit();
        }

        $result = $this->service->createSource($source, $status);

        if ($result['success']) {
            $msg = "Source added successfully.";
            header("location:../source_master.php?msg=$msg"); exit();
        } else {
            $msg = $result['message'];
            header("location:../source_master.php?error=$msg"); exit();
        }
    }

    public function updateSource($request){
        $sourceid = intval($request['sourceid'] ?? 0);
        $source   = trim($request['sourcename'] ?? '');
        $status   = $request['source_status_u'] ?? 'A';

        if ($sourceid <= 0) {
            header("location:../source_master.php?error=Invalid Source ID.");
            exit();
        }
        if ($source === '') {
            header("location:../source_master.php?error=Source Name is required");
            exit();
        }

        $result = $this->service->modifySource($sourceid, $source, $status);

        if ($result['success']) {
            header('location:../source_master.php?msg=Source updated successfully.'); exit();
        } else {
            $error = $result['message'];
            header("location:../source_master.php?error=$error"); exit();
        }
    }

    public function deleteSource($request){
        $sourceid = intval($request['sourceid'] ?? 0);

        if ($sourceid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Source ID."]);
            return;
        }

        $result = $this->service->removeSource($sourceid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Source deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewSource($sourceid){
        if ($sourceid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Source ID."]);
            return;
        }

        $source = $this->service->getSource($sourceid);
        if ($source) {
            echo json_encode(["status" => "success", "data" => $source]);
        } else {
            echo json_encode(["status" => "error", "message" => "Source not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, etc.)
   ========================================================== */
class SourceMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new SourceMasterRepository($link1);
    }

    public function createSource($source, $status){
        if ($this->repo->sourceNameExists($source)) {
            return ["success" => false, "message" => "Source Name already exists."];
        }

        $sourceid = $this->repo->insertSource($source, $status);

        if ($sourceid) {
            return ["success" => true, "sourceid" => $sourceid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifySource($sourceid, $source, $status){

//        if ($this->repo->sourceNameExists($source, $sourceid)) {
//            return ["success" => false, "message" => "Source Name already exists."];
//        }

        $ok = $this->repo->updateSource($sourceid, $source, $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeSource($sourceid){
        // agar kahi aur source_id foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteSource($sourceid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or source not found."];
    }

    public function getSource($sourceid){
        return $this->repo->findById($sourceid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */
class SourceMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function sourceNameExists($source, $excludeId = null)
    {
        $source = mysqli_real_escape_string($this->link1, $source);

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT id FROM source_master WHERE sname = '$source' AND id != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT id FROM source_master WHERE sname = '$source' LIMIT 1";
        }

        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertSource($source, $status)
    {
        $source = mysqli_real_escape_string($this->link1, $source);
        $status = mysqli_real_escape_string($this->link1, $status);

        $sql = "INSERT INTO source_master
            (sname, status)
            VALUES ('$source', '$status')";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateSource($sourceid, $source, $status)
    {
        $sourceid = (int)$sourceid;
        $source   = mysqli_real_escape_string($this->link1, $source);
        $status   = mysqli_real_escape_string($this->link1, $status);

        $sql = "UPDATE source_master
            SET sname = '$source',
                status = '$status'
            WHERE id = $sourceid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteSource($sourceid){
        $sourceid = (int)$sourceid;
        $sql = "DELETE FROM source_master WHERE sourceid = $sourceid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($sourceid)
    {
        $sourceid = (int)$sourceid;

        $sql = "SELECT id , sname, status FROM source_master WHERE id = $sourceid LIMIT 1";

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