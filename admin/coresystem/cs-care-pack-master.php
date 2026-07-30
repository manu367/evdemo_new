<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$carepack_master = new CarePackMasterController($link1);

if (isset($_REQUEST['save_carepack'])) {
    $carepack_master->saveCarePack($_REQUEST);
}
if (isset($_REQUEST['update_carepack'])) {
    $carepack_master->updateCarePack($_REQUEST);
}
if (isset($_REQUEST['delete_carepack'])) {
    $carepack_master->deleteCarePack($_REQUEST);
}
if (isset($_REQUEST['view_carepack'])) {
    $amc_id = intval(htmlspecialchars($_REQUEST['amc_id'] ?? 0));
    $carepack_master->viewCarePack($amc_id);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class CarePackMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1   = $link1;
        $this->service = new CarePackMasterService($link1);
    }

    public function saveCarePack($request){
        $amc_code = 'EV' . str_pad((string)random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $amc_name = trim($request['carepackname'] ?? '');


        if ($amc_code === '') {
            header("location:../care_pack_master.php?error=Care Pack Partcode is required.");
            exit();
        }
        if ($amc_name === '') {
            header("location:../care_pack_master.php?error=Care Pack Name is required.");
            exit();
        }

        $data = [
            'amc_code'     => $amc_code,
            'amc_name'     => $amc_name,
        ];


        $result = $this->service->createCarePack($data);

        if ($result['success']) {
            $msg = "Successfully done !!";
            header("location:../care_pack_master.php?msg=$msg");exit();
        } else {
            $msg = $result['message'];
            header("location:../care_pack_master.php?error=$msg");exit();
        }
    }

    public function updateCarePack($request){
        $amc_id   = intval($request['hcareid']    ?? 0);
        $amc_code = trim($request['ucarepackcode'] ?? '');
        $amc_name = trim($request['ucarepackname']  ?? '');
        $status   = $request['ustatus'] ?? 'A';

        if ($amc_id <= 0) {
            header("location:../care_pack_master.php?error=Invalid Care Pack ID.");
            exit();
        }
        if ($amc_name === '') {
            header("location:../care_pack_master.php?error=Care Pack Name is required.");
            exit();
        }

        $data = [
            'amc_code'     => $amc_code,
            'amc_name'     => $amc_name,
            'status'       => $status,
        ];


        $result = $this->service->modifyCarePack($amc_id, $data);


        if ($result['success']) {
            header('location:../care_pack_master.php?msg=Care Pack updated successfully.');exit();
        } else {
            $error = $result['message'];
            header("location:../care_pack_master.php?error=$error");exit();
        }
    }

    public function deleteCarePack($request){
        $amc_id = intval($request['amc_id'] ?? 0);

        if ($amc_id <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Care Pack ID."]);
            return;
        }

        $result = $this->service->removeCarePack($amc_id);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Care Pack deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewCarePack($amc_id){
        if ($amc_id <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Care Pack ID."]);
            return;
        }

        $carepack = $this->service->getCarePack($amc_id);
        if ($carepack) {
            echo json_encode(["status" => "success", "data" => $carepack]);
        } else {
            echo json_encode(["status" => "error", "message" => "Care Pack not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules sit here
   ========================================================== */
class CarePackMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo  = new CarePackMasterRepository($link1);
    }

    public function createCarePack($data){


        if ($this->repo->amcCodeExists($data['amc_code'])) {
            return ["success" => false, "message" => "Care Pack (amc_code) already exists."];
        }


        $amc_id = $this->repo->insertCarePack($data);

        if (!$amc_id) {
            return ["success" => false, "message" => "Database insert failed."];
        }

        return ["success" => true, "amc_id" => $amc_id];
    }

    public function modifyCarePack($amc_id, $data){


        $ok = $this->repo->updateCarePack($amc_id, $data);

        if (!$ok) {
            return ["success" => false, "message" => "Database update failed."];
        }
        return ["success" => true];
    }

    private function syncRights($amc_code, $ro_type, $report_rit){
        if ($ro_type === '') {
            return;
        }

        // is amc_code + ro_type ke saare purane rights reset karo (status = 0)
        $this->repo->resetRights($amc_code, $ro_type);

        foreach ($report_rit as $partcode) {
            $partcode = trim($partcode);
            if ($partcode === '') {
                continue;
            }

            if ($this->repo->rightExists($amc_code, $partcode, $ro_type)) {
                $this->repo->updateRight($amc_code, $partcode, $ro_type, '1');
            } else {
                $this->repo->insertRight($amc_code, $partcode, $ro_type, '1');
            }

            $this->repo->markPartCarepackApply($partcode);
        }
    }

    public function removeCarePack($amc_id){
        $carepack = $this->repo->findById($amc_id);
        if ($carepack) {
            // pehle mapping rights hatao, phir master row
            $this->repo->deleteRightsByAmcCode($carepack['amc_code']);
        }
        $ok = $this->repo->deleteCarePack($amc_id);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or Care Pack not found."];
    }

    public function getCarePack($amc_id){
        return $this->repo->findById($amc_id);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared statements only
   ========================================================== */
class CarePackMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function amcCodeExists($amc_code, $excludeId = null){
        $sql = "SELECT amc_id FROM carepack_master WHERE amc_code = ?";
        $types  = "s";
        $params = [$amc_code];

        if ($excludeId != null) {
            $sql .= " AND amc_id != ?";
            $types .= "i";
            $params[] = (int)$excludeId;
        }
        $sql .= " LIMIT 1";

        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) throw new Exception(mysqli_error($this->link1));
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        return mysqli_num_rows($result) > 0;
    }

    public function insertCarePack($d)
    {
        $amc_name     = mysqli_real_escape_string($this->link1, $d['amc_name']);
        $amc_code     = mysqli_real_escape_string($this->link1, $d['amc_code']);
        $amcdurations = 0.0;
        $ro_type      = '';
        $amc_amount   = 0.0;
        $serialized   = 'N';

        $status      = 'A';
        $updateby    = mysqli_real_escape_string($this->link1, $_SESSION['userid'] ?? 'admin');
        $update_date = date('Y-m-d H:i:s');

        $sql = "INSERT INTO carepack_master
            SET amc_name = '$amc_name',
                amc_code = '$amc_code',
                amcdurations = $amcdurations,
                ro_type = '$ro_type',
                amc_amount = $amc_amount,
                serialized = '$serialized',
                status = '$status',
                updateby = '$updateby',
                update_date = '$update_date'";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateCarePack($amc_id, $d)
    {
        $amc_id = (int)$amc_id;

        $amc_name      = mysqli_real_escape_string($this->link1, $d['amc_name']);
        $amc_code      = mysqli_real_escape_string($this->link1, $d['amc_code']);

        $status        = mysqli_real_escape_string($this->link1, $d['status'] ?? 'A');
        $updateby      = mysqli_real_escape_string($this->link1, $_SESSION['userid'] ?? 'admin');
        $update_date   = date('Y-m-d H:i:s');

        $sql = "UPDATE carepack_master
            SET amc_name = '$amc_name',
                amc_code = '$amc_code',
                status = '$status',
                updateby = '$updateby',
                update_date = '$update_date'
            WHERE amc_id = $amc_id";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteCarePack($amc_id){
        $amc_id = (int)$amc_id;
        $sql = "DELETE FROM carepack_master WHERE amc_id = ?";

        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) throw new Exception(mysqli_error($this->link1));
        mysqli_stmt_bind_param($stmt, "i", $amc_id);

        if (mysqli_stmt_execute($stmt)) {
            return mysqli_stmt_affected_rows($stmt) > 0;
        } else {
            throw new Exception(mysqli_stmt_error($stmt));
        }
    }

    public function findById($amc_id)
    {
        $amc_id = (int)$amc_id;

        $sql = "SELECT amc_id, amc_name, amc_code, amcdurations, ro_type,
                amc_amount, serialized, status, update_date,updateby FROM carepack_master WHERE amc_id = $amc_id LIMIT 1";
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        if (mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }

    /* -------- access_carepack (parts mapping / rights) -------- */

    public function resetRights($amc_code, $ro_type){
        $sql = "UPDATE access_carepack SET status = '0' WHERE carepack_partcode = ? AND ro_type = ?";
        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) throw new Exception(mysqli_error($this->link1));
        mysqli_stmt_bind_param($stmt, "ss", $amc_code, $ro_type);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(mysqli_stmt_error($stmt));
        }
        return true;
    }

    public function rightExists($amc_code, $partcode, $ro_type){
        $sql = "SELECT id FROM access_carepack WHERE carepack_partcode = ? AND partcode = ? AND ro_type = ? LIMIT 1";
        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) throw new Exception(mysqli_error($this->link1));
        mysqli_stmt_bind_param($stmt, "sss", $amc_code, $partcode, $ro_type);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        return mysqli_num_rows($result) > 0;
    }

    public function updateRight($amc_code, $partcode, $ro_type, $status){
        $sql = "UPDATE access_carepack SET status = ?
                WHERE carepack_partcode = ? AND partcode = ? AND ro_type = ?";
        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) throw new Exception(mysqli_error($this->link1));
        mysqli_stmt_bind_param($stmt, "ssss", $status, $amc_code, $partcode, $ro_type);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(mysqli_stmt_error($stmt));
        }
        return true;
    }

    public function insertRight($amc_code, $partcode, $ro_type, $status){
        $sql = "INSERT INTO access_carepack SET carepack_partcode = ?, partcode = ?, status = ?, ro_type = ?";
        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) throw new Exception(mysqli_error($this->link1));
        mysqli_stmt_bind_param($stmt, "ssss", $amc_code, $partcode, $status, $ro_type);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(mysqli_stmt_error($stmt));
        }
        return true;
    }

    public function deleteRightsByAmcCode($amc_code){
        $sql = "DELETE FROM access_carepack WHERE carepack_partcode = ?";
        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) throw new Exception(mysqli_error($this->link1));
        mysqli_stmt_bind_param($stmt, "s", $amc_code);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(mysqli_stmt_error($stmt));
        }
        return true;
    }

    /* -------- part_master lookup -------- */

    public function markPartCarepackApply($partcode){
        $sql = "UPDATE part_master SET carepack_apply = 'Y' WHERE partcode = ?";
        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) throw new Exception(mysqli_error($this->link1));
        mysqli_stmt_bind_param($stmt, "s", $partcode);

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(mysqli_stmt_error($stmt));
        }
        return true;
    }
}