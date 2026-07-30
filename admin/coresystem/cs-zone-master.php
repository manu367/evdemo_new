<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$zone_master = new ZoneMasterController($link1);

if (isset($_REQUEST['save_zone'])) {
    $zone_master->saveZone($_REQUEST);
}
if (isset($_REQUEST['update_zone'])) {
    $zone_master->updateZone($_REQUEST);
}
if (isset($_REQUEST['delete_zone'])) {
    $zone_master->deleteZone($_REQUEST);
}
if (isset($_REQUEST['view_zone'])) {
    $zoneid = intval(htmlspecialchars($_REQUEST['zoneid']));
    $zone_master->viewZone($zoneid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class ZoneMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new ZoneMasterService($link1);
    }

    public function saveZone($request){
        $zone = trim($request['zone_name'] ?? '');

        if ($zone === '') {
            header("location:../zone_master.php?error=Zone Name is required.");
            exit();
        }

        $result = $this->service->createZone($zone);

        if ($result['success']) {
            $msg = "Zone added successfully.";
            header("location:../zone_master.php?msg=$msg"); exit();
        } else {
            $msg = $result['message'];
            header("location:../zone_master.php?error=$msg"); exit();
        }
    }

    public function updateZone($request){
        $zoneid = intval($request['zoneid'] ?? 0);
        $zone   = trim($request['zone'] ?? '');
        $zi_service   = trim($request['zi_service'] ?? '');
        $email   = trim($request['email'] ?? '');
        $mobile   = trim($request['mobile'] ?? '');
        $status = $request['status'] ?? 'A';

        if ($zoneid <= 0) {
            header("location:../zone_master.php?error=Invalid Zone ID.");
            exit();
        }
        if ($zone === '') {
            header("location:../zone_master.php?error=Zone Name is required");
            exit();
        }

        $result = $this->service->modifyZone($zoneid, $zone, $status,$zi_service,$email,$mobile);

        if ($result['success']) {
            header('location:../zone_master.php?msg=Zone updated successfully.'); exit();
        } else {
            $error = $result['message'];
            header("location:../zone_master.php?error=$error"); exit();
        }
    }

    public function deleteZone($request){
        $zoneid = intval($request['zoneid'] ?? 0);

        if ($zoneid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Zone ID."]);
            return;
        }

        $result = $this->service->removeZone($zoneid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Zone deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewZone($zoneid){
        if ($zoneid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Zone ID."]);
            return;
        }

        $zone = $this->service->getZone($zoneid);
        if ($zone) {
            echo json_encode(["status" => "success", "data" => $zone]);
        } else {
            echo json_encode(["status" => "error", "message" => "Zone not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, etc.)
   ========================================================== */
class ZoneMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new ZoneMasterRepository($link1);
    }

    public function createZone($zone){
        if ($this->repo->zoneNameExists($zone)) {
            return ["success" => false, "message" => "Zone Name already exists."];
        }

        $zoneid = $this->repo->insertZone($zone);

        if ($zoneid) {
            return ["success" => true, "zoneid" => $zoneid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyZone($zoneid, $zone, $status,$zi_service,$email,$mobile){

//        if ($this->repo->zoneNameExists($zone, $zoneid)) {
//            return ["success" => false, "message" => "Zone Name already exists."];
//        }

        $ok = $this->repo->updateZone($zoneid, $zone, $status,$zi_service,$email,$mobile);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeZone($zoneid){
        // agar part_master ya kahi aur zone_id foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteZone($zoneid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or zone not found."];
    }

    public function getZone($zoneid){
        return $this->repo->findById($zoneid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */
class ZoneMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function zoneNameExists($zone, $excludeId = null)
    {
        $zone = mysqli_real_escape_string($this->link1, $zone);

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT zone_id FROM zone_master WHERE zone = '$zone' AND zone_id != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT zone_id FROM zone_master WHERE zone = '$zone' LIMIT 1";
        }
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertZone($zone)
    {
        $zone = mysqli_real_escape_string($this->link1, $zone);
        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');
        $status = 'A';

        $sql = "INSERT INTO zone_master (zone, status) VALUES ('$zone','$status')";


        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateZone($zoneid, $zone, $status,$zi_service,$email,$mobile)
    {
        $zoneid = (int)$zoneid;
        $zone   = mysqli_real_escape_string($this->link1, $zone);
        $status = mysqli_real_escape_string($this->link1, $status);
        $zi_service = mysqli_real_escape_string($this->link1, $zi_service);
        $email = mysqli_real_escape_string($this->link1, $email);
        $mobile = mysqli_real_escape_string($this->link1, $mobile);

        $sql = "UPDATE zone_master
            SET zone = '$zone',
                status = '$status',
                rm = '$zi_service',
                email_id = '$email',
                mobile = '$mobile'
            WHERE zone_id = $zoneid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteZone($zoneid){
        $zoneid = (int)$zoneid;
        $sql = "DELETE FROM zone_master WHERE zoneid = $zoneid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($zoneid)
    {
        $zoneid = (int)$zoneid;

        $sql = "SELECT * FROM zone_master WHERE zone_id = $zoneid LIMIT 1";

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