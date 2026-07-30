<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$model_master = new PartTypeMasterController($link1);

if (isset($_REQUEST['save_parttype'])) {
    $model_master->saveModel($_REQUEST);
}
if (isset($_REQUEST['update_parttype'])) {
    $model_master->updateModel($_REQUEST);
}
if (isset($_REQUEST['delete_parttype'])) {
    $model_master->deleteModel($_REQUEST);
}
if (isset($_REQUEST['view_parttype'])) {
    $modelid = intval(htmlspecialchars($_REQUEST['partid']));
    $model_master->viewModel($modelid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class PartTypeMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1   = $link1;
        $this->service = new PartTypeMasterService($link1);
    }

    public function saveModel($request){
        $parttype = trim($request['parttypename'] ?? '');

        if ($parttype === '') {
            header("location:../part_type_master.php?error=Part Type is required.");
            exit();
        }

        $result = $this->service->createPartType($parttype);

        if ($result['success']) {
            $msg = "Part Type added successfully.";
            header("location:../part_type_master.php?msg=$msg");exit();
        } else {
            $msg = $result['message'];
            header("location:../part_type_master.php?error=$msg");exit();
        }
    }

    public function updateModel($request){
        $modelid  = intval($request['part_type_id'] ?? 0);
        $parttype = trim($request['uparttypename'] ?? '');
        $status   = $request['ustatus'] ?? 'A';

        if ($modelid <= 0) {
            header("location:../part_type_master.php?error=Invalid Part Type ID.");
            exit();
        }
        if ($parttype === '') {
            header("location:../part_type_master.php?error=Part Type is required.");
            exit();
        }

        $result = $this->service->modifyPartType($modelid, $parttype, $status);

        if ($result['success']) {
            header('location:../part_type_master.php?msg=Part Type updated successfully.');exit();
        } else {
            $error = $result['message'];
            header("location:../part_type_master.php?error=$error");exit();
        }
    }

    public function deleteModel($request){
        $modelid = intval($request['modelid'] ?? 0);

        if ($modelid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Part Type ID."]);
            return;
        }

        $result = $this->service->removePartType($modelid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Part Type deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewModel($modelid){
        if ($modelid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Part Type ID."]);
            return;
        }

        $parttype = $this->service->getPartType($modelid);
        if ($parttype) {
            echo json_encode(["status" => "success", "data" => $parttype]);
        } else {
            echo json_encode(["status" => "error", "message" => "Part Type not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules sit here
   ========================================================== */
class PartTypeMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo  = new PartTypeMasterRepository($link1);
    }

    public function createPartType($parttype){
        if ($this->repo->partTypeExists($parttype)) {
            return ["success" => false, "message" => "Part Type already exists."];
        }

        $modelid = $this->repo->insertPartType($parttype);

        if ($modelid) {
            return ["success" => true, "modelid" => $modelid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyPartType($modelid, $parttype, $status){

        // if ($this->repo->partTypeExists($parttype, $modelid)) {
        //     return ["success" => false, "message" => "Part Type already exists."];
        // }

        $ok = $this->repo->updatePartType($modelid, $parttype, $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removePartType($modelid){
        // agar part_master ya kahi aur parttypeid foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deletePartType($modelid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or part type not found."];
    }

    public function getPartType($modelid){
        return $this->repo->findById($modelid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared statements only
   ========================================================== */
class PartTypeMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function partTypeExists($parttype, $excludeId = null)
    {
        $parttype = mysqli_real_escape_string($this->link1, $parttype);

        $sql = "SELECT typeid
            FROM part_type_master
            WHERE parttype = '$parttype'";

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql .= " AND typeid != $excludeId";
        }

        $sql .= " LIMIT 1";

        $result = mysqli_query($this->link1, $sql);

        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }

        return mysqli_num_rows($result) > 0;
    }

    public function insertPartType($parttype)
    {
        $parttype = mysqli_real_escape_string($this->link1, $parttype);

        $status     = 'A';
        $updateby   = mysqli_real_escape_string($this->link1, $_SESSION['userid'] ?? 'admin');
        $updatedate = date('Y-m-d H:i:s');

        $sql = "INSERT INTO part_type_master
            SET parttype   = '$parttype',
                status      = '$status'";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updatePartType($parttypeid, $parttype, $status)
    {
        $parttypeid = (int)$parttypeid;

        $parttype = mysqli_real_escape_string($this->link1, $parttype);
        $status   = mysqli_real_escape_string($this->link1, $status);

        $sql = "UPDATE part_type_master
            SET parttype = '$parttype',
                status = '$status'
            WHERE typeid = $parttypeid";


        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deletePartType($modelid){
        $modelid = (int)$modelid;
        $sql = "DELETE FROM part_type_master WHERE parttypeid = ?";

        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) {
            throw new Exception(mysqli_error($this->link1));
        }
        mysqli_stmt_bind_param($stmt, "i", $modelid);

        if (mysqli_stmt_execute($stmt)) {
            return mysqli_stmt_affected_rows($stmt) > 0;
        } else {
            throw new Exception(mysqli_stmt_error($stmt));
        }
    }

    public function findById($modelid){
        $modelid = (int)$modelid;

        $sql = "SELECT typeid, parttype, status FROM part_type_master WHERE typeid = ? LIMIT 1";

        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) {
            throw new Exception(mysqli_error($this->link1));
        }
        mysqli_stmt_bind_param($stmt, "i", $modelid);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }
}