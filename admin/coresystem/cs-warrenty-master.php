<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$warranty_master = new WarrantyMasterController($link1);

if (isset($_REQUEST['save_warranty'])) {
    $warranty_master->saveWarranty($_REQUEST);
}
if (isset($_REQUEST['update_warranty'])) {
    $warranty_master->updateWarranty($_REQUEST);
}
if (isset($_REQUEST['delete_warranty'])) {
    $warranty_master->deleteWarranty($_REQUEST);
}
if (isset($_REQUEST['view_warranty'])) {
    $warrantymonthid = intval(htmlspecialchars($_REQUEST['warrantymonthid']));
    $warranty_master->viewWarranty($warrantymonthid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class WarrantyMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1   = $link1;
        $this->service = new WarrantyMasterService($link1);
    }

    public function saveWarranty($request){
        $warranty_month = trim($request['mg5_description'] ?? '');
        $mg5_sapcode     = trim($request['mg5_code'] ?? '');

        if ($warranty_month === '') {
            header("location:../warrenty_master.php?error=Warranty Month is required.");
            exit();
        }

        $result = $this->service->createWarranty($warranty_month, $mg5_sapcode);

        if ($result['success']) {
            $msg = "Warranty Month added successfully.";
            header("location:../warrenty_master.php?msg=$msg");exit();
        } else {
            $msg = $result['message'];
            header("location:../warrenty_master.php?error=$msg");exit();
        }
    }

    public function updateWarranty($request){
        $warrantymonthid = intval($request['wid'] ?? 0);
        $warranty_month  = trim($request['mg5_description'] ?? '');
        $mg5_sapcode      = trim($request['mg5_code'] ?? '');
        $status           = $request['ustatus'] ?? 'A';

        if ($warrantymonthid <= 0) {
            header("location:../warrenty_master.php?error=Invalid Warranty Month ID.");
            exit();
        }
        if ($warranty_month === '') {
            header("location:../warrenty_master.php?error=Warranty Month is required.");
            exit();
        }

        $result = $this->service->modifyWarranty($warrantymonthid, $warranty_month, $mg5_sapcode, $status);

        if ($result['success']) {
            header('location:../warrenty_master.php?msg=Warranty Month updated successfully.');exit();
        } else {
            $error = $result['message'];
            header("location:../warrenty_master.php?error=$error");exit();
        }
    }

    public function deleteWarranty($request){
        $warrantymonthid = intval($request['warrantymonthid'] ?? 0);

        if ($warrantymonthid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Warranty Month ID."]);
            return;
        }

        $result = $this->service->removeWarranty($warrantymonthid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Warranty Month deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewWarranty($warrantymonthid){
        if ($warrantymonthid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Warranty Month ID."]);
            return;
        }


        $warranty = $this->service->getWarranty($warrantymonthid);
        if ($warranty) {
            echo json_encode(["status" => "success", "data" => $warranty]);
        } else {
            echo json_encode(["status" => "error", "message" => "Warranty Month not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules sit here
   ========================================================== */
class WarrantyMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo  = new WarrantyMasterRepository($link1);
    }

    public function createWarranty($warranty_month, $mg5_sapcode){

        if ($this->repo->warrantyExists($warranty_month, $mg5_sapcode)) {
            return ["success" => false, "message" => "Warranty Month already exists for this MG5 code."];
        }


        $warrantymonthid = $this->repo->insertWarranty($warranty_month, $mg5_sapcode);

        if ($warrantymonthid) {
            return ["success" => true, "warrantymonthid" => $warrantymonthid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyWarranty($warrantymonthid, $warranty_month, $mg5_sapcode, $status){

        // if ($this->repo->warrantyExists($warranty_month, $mg5_sapcode, $warrantymonthid)) {
        //     return ["success" => false, "message" => "Warranty Month already exists for this MG5 code."];
        // }

        $ok = $this->repo->updateWarranty($warrantymonthid, $warranty_month, $mg5_sapcode, $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeWarranty($warrantymonthid){
        // agar kisi aur table me warrantymonthid foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteWarranty($warrantymonthid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or warranty month not found."];
    }

    public function getWarranty($warrantymonthid){
        return $this->repo->findById($warrantymonthid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared statements only
   ========================================================== */
class WarrantyMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function warrantyExists($warranty_month, $mg5_sapcode, $excludeId = null)
    {
        $warranty_month = mysqli_real_escape_string($this->link1, $warranty_month);
        $mg5_sapcode    = mysqli_real_escape_string($this->link1, $mg5_sapcode);

        $sql = "SELECT id
            FROM warranty_month_master
            WHERE warranty_month = '$warranty_month'
            AND mg5_sapcode = '$mg5_sapcode'";

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql .= " AND id != $excludeId";
        }

        $sql .= " LIMIT 1";

        $result = mysqli_query($this->link1, $sql);

        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }

        return mysqli_num_rows($result) > 0;
    }

    public function insertWarranty($warranty_month, $mg5_sapcode)
    {
        $warranty_month = mysqli_real_escape_string($this->link1, $warranty_month);
        $mg5_sapcode    = mysqli_real_escape_string($this->link1, $mg5_sapcode);

        $status = 'A';

        $sql = "INSERT INTO warranty_month_master
            (
                warranty_month,
                mg5_sapcode,
                status,updatedtime
            )
            VALUES
            (
                '$warranty_month',
                '$mg5_sapcode',
                '$status',Now()
            )";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateWarranty($warrantymonthid, $warranty_month, $mg5_sapcode, $status)
    {
        $warrantymonthid = (int)$warrantymonthid;

        $warranty_month = mysqli_real_escape_string($this->link1, $warranty_month);
        $mg5_sapcode    = mysqli_real_escape_string($this->link1, $mg5_sapcode);
        $status          = mysqli_real_escape_string($this->link1, $status);

        $sql = "UPDATE warranty_month_master
            SET warranty_month = '$warranty_month',
                mg5_sapcode = '$mg5_sapcode',
                status = '$status',
                updatedtime=Now()
            WHERE id = $warrantymonthid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteWarranty($warrantymonthid)
    {
        $warrantymonthid = (int)$warrantymonthid;

        $sql = "DELETE FROM warranty_month_master
            WHERE warrantymonthid = $warrantymonthid";

        if (mysqli_query($this->link1, $sql)) {

            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }

            return false;

        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($warrantymonthid)
    {
        $warrantymonthid = (int)$warrantymonthid;


        $sql = "SELECT
                id,
                warranty_month,
                mg5_sapcode,
                status
            FROM warranty_month_master
            WHERE id = $warrantymonthid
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