<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$state_master = new StateMasterController($link1);

if (isset($_REQUEST['save_state'])) {
    $state_master->saveState($_REQUEST);
}
if (isset($_REQUEST['update_state'])) {
    $state_master->updateState($_REQUEST);
}
if (isset($_REQUEST['delete_state'])) {
    $state_master->deleteState($_REQUEST);
}
if (isset($_REQUEST['view_state'])) {
    $stateid = intval(htmlspecialchars($_REQUEST['stateid']));
    $state_master->viewState($stateid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class StateMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new StateMasterService($link1);
    }

    public function saveState($request){
        $state       = trim($request['state_name'] ?? '');
        $statecode   = trim($request['state_code'] ?? '');
        $countryid   = intval($request['country'] ?? 0);
        $zoneid      = intval($request['zone'] ?? 0);
        $responseTat = trim($request['response_tat'] ?? '');
        $resolutionTat = trim($request['resolution_tat'] ?? '');

        if ($state === '') {
            header("location:../state_master.php?error=State Name is required.");
            exit();
        }
        if ($countryid <= 0) {
            header("location:../state_master.php?error=Country is required.");
            exit();
        }
        if ($zoneid <= 0) {
            header("location:../state_master.php?error=Zone is required.");
            exit();
        }

        $result = $this->service->createState($state, $statecode, $countryid, $zoneid, $responseTat, $resolutionTat);

        if ($result['success']) {
            $msg = "State added successfully.";
            header("location:../state_master.php?msg=$msg"); exit();
        } else {
            $msg = $result['message'];
            header("location:../state_master.php?error=$msg"); exit();
        }
    }

    public function updateState($request){
        $stateid       = intval($request['hstateid'] ?? 0);
        $state         = trim($request['state_name'] ?? '');
        $statecode     = trim($request['state_code'] ?? '');
        $countryid     = intval($request['country'] ?? 0);
        $zoneid        = intval($request['zone'] ?? 0);
        $responseTat   = trim($request['response_tat'] ?? '');
        $resolutionTat = trim($request['resolution_tat'] ?? '');
        $status        = $request['ustatus'] ?? 'A';

        if ($stateid <= 0) {
            header("location:../state_master.php?error=Invalid State ID.");
            exit();
        }
        if ($state === '') {
            header("location:../state_master.php?error=State Name is required");
            exit();
        }
        if ($countryid <= 0) {
            header("location:../state_master.php?error=Country is required.");
            exit();
        }
        if ($zoneid <= 0) {
            header("location:../state_master.php?error=Zone is required.");
            exit();
        }

        $result = $this->service->modifyState($stateid, $state, $statecode, $countryid, $zoneid, $responseTat, $resolutionTat, $status);

        if ($result['success']) {
            header('location:../state_master.php?msg=State updated successfully.'); exit();
        } else {
            $error = $result['message'];
            header("location:../state_master.php?error=$error"); exit();
        }
    }

    public function deleteState($request){
        $stateid = intval($request['stateid'] ?? 0);

        if ($stateid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid State ID."]);
            return;
        }

        $result = $this->service->removeState($stateid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "State deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewState($stateid){
        if ($stateid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid State ID."]);
            return;
        }

        $state = $this->service->getState($stateid);
        if ($state) {
            echo json_encode(["status" => "success", "data" => $state]);
        } else {
            echo json_encode(["status" => "error", "message" => "State not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, etc.)
   ========================================================== */
class StateMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new StateMasterRepository($link1);
    }

    public function createState($state, $statecode, $countryid, $zoneid, $responseTat, $resolutionTat){
        if ($this->repo->stateNameExists($state, $countryid)) {
            return ["success" => false, "message" => "State Name already exists for this Country."];
        }

        $stateid = $this->repo->insertState($state, $statecode, $countryid, $zoneid, $responseTat, $resolutionTat);

        if ($stateid) {
            return ["success" => true, "stateid" => $stateid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyState($stateid, $state, $statecode, $countryid, $zoneid, $responseTat, $resolutionTat, $status){

//        if ($this->repo->stateNameExists($state, $countryid, $stateid)) {
//            return ["success" => false, "message" => "State Name already exists for this Country."];
//        }

        $ok = $this->repo->updateState($stateid, $state, $statecode, $countryid, $zoneid, $responseTat, $resolutionTat, $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeState($stateid){
        // agar district_master ya kahi aur state_id foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteState($stateid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or state not found."];
    }

    public function getState($stateid){
        return $this->repo->findById($stateid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */
class StateMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function stateNameExists($state, $countryid, $excludeId = null)
    {
        $state     = mysqli_real_escape_string($this->link1, $state);
        $countryid = (int)$countryid;

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT stateid FROM state_master WHERE state = '$state' AND countryid = $countryid AND stateid != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT stateid FROM state_master WHERE state = '$state' AND countryid = $countryid LIMIT 1";
        }

        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertState($state, $statecode, $countryid, $zoneid, $responseTat, $resolutionTat)
    {
        $state         = mysqli_real_escape_string($this->link1, $state);
        $statecode     = mysqli_real_escape_string($this->link1, $statecode);
        $countryid     = (int)$countryid;
        $zoneid        = (int)$zoneid;
        $responseTat   = mysqli_real_escape_string($this->link1, $responseTat);
        $resolutionTat = mysqli_real_escape_string($this->link1, $resolutionTat);

        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');

        $sql = "INSERT INTO state_master
            (state, statecode, countryid, zoneid, response_tat, resolution_tat, updateby, update_date)
            VALUES ('$state', '$statecode', $countryid, $zoneid, '$responseTat', '$resolutionTat', '$updateby', '$updatedate')";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateState($stateid, $state, $statecode, $countryid, $zoneid, $responseTat, $resolutionTat, $status)
    {
        $stateid       = (int)$stateid;
        $state         = mysqli_real_escape_string($this->link1, $state);
        $statecode     = mysqli_real_escape_string($this->link1, $statecode);
        $countryid     = (int)$countryid;
        $zoneid        = (int)$zoneid;
        $responseTat   = mysqli_real_escape_string($this->link1, $responseTat);
        $resolutionTat = mysqli_real_escape_string($this->link1, $resolutionTat);
        $status        = mysqli_real_escape_string($this->link1, $status);

        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updateby   = mysqli_real_escape_string($this->link1, $updateby);
        $updatedate = date('Y-m-d H:i:s');

        $sql = "UPDATE state_master
            SET state = '$state',
                statecode = '$statecode',
                countryid = $countryid,
                zoneid = $zoneid,
                response_tat = '$responseTat',
                resolution_tat = '$resolutionTat',
                updateby = '$updateby',
                update_date = '$updatedate'
            WHERE stateid = $stateid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteState($stateid){
        $stateid = (int)$stateid;
        $sql = "DELETE FROM state_master WHERE stateid = $stateid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($stateid)
    {
        $stateid = (int)$stateid;

        $sql = "SELECT stateid, state, statecode, countryid, zoneid, response_tat, resolution_tat, updateby, update_date
                FROM state_master WHERE stateid = $stateid LIMIT 1";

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