<?php

include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$division_master = new DivisionMasterController($link1);

if (isset($_REQUEST['save_division'])) {
    $division_master->saveDivision($_REQUEST);
}
if (isset($_REQUEST['update_division'])) {
    $division_master->updateDivision($_REQUEST);
}
if (isset($_REQUEST['delete_division'])) {
    $division_master->deleteDivision($_REQUEST);
}
if (isset($_REQUEST['view_division'])) {
    $divisionid = intval(htmlspecialchars($_REQUEST['divisionid']));
    $division_master->viewDivision($divisionid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */

class DivisionMasterController
{
    private $link1;
    private $service;

    function __construct($link1)
    {
        $this->link1 = $link1;
        $this->service = new DivisionMasterService($link1);
    }

    public function saveDivision($request)
    {
        $division = trim($request['division'] ?? '');
        $status = trim($request['status'] ?? 'A');

        if ($division === '') {
            header("location:../division_master.php?error=Division Name is required.");
            exit();
        }

        $result = $this->service->createDivision($division, $status);

        if ($result['success']) {
            $msg = "Division added successfully.";
            header("location:../division_master.php?msg=$msg");
            exit();
        } else {
            $msg = $result['message'];
            header("location:../division_master.php?error=$msg");
            exit();
        }
    }

    public function updateDivision($request)
    {

        $divisionid = intval($request['divisionid'] ?? 0);
        $division = trim($request['division'] ?? '');
        $status = $request['ustatus'] ?? 'A';

        if ($divisionid <= 0) {
            header("location:../division_master.php?error=Invalid Division ID.");
            exit();
        }
        if ($division === '') {
            header("location:../division_master.php?error=Division Name is required");
            exit();
        }

        $result = $this->service->modifyDivision($divisionid, $division, $status);

        if ($result['success']) {
            header('location:../division_master.php?msg=Division updated successfully.');
            exit();
        } else {
            $error = $result['message'];
            header("location:../division_master.php?error=$error");
            exit();
        }
    }

    public function deleteDivision($request)
    {
        $divisionid = intval($request['divisionid'] ?? 0);

        if ($divisionid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Division ID."]);
            return;
        }

        $result = $this->service->removeDivision($divisionid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Division deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewDivision($divisionid)
    {
        if ($divisionid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Division ID."]);
            return;
        }

        $division = $this->service->getDivision($divisionid);
        if ($division) {
            echo json_encode(["status" => "success", "data" => $division]);
        } else {
            echo json_encode(["status" => "error", "message" => "Division not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, etc.)
   ========================================================== */

class DivisionMasterService
{
    private $link1;
    private $repo;

    function __construct($link1)
    {
        $this->link1 = $link1;
        $this->repo = new DivisionMasterRepository($link1);
    }

    public function createDivision($division, $status)
    {
        if ($this->repo->divisionNameExists($division)) {
            return ["success" => false, "message" => "Division Name already exists."];
        }

        $divisionid = $this->repo->insertDivision($division, $status);

        if ($divisionid) {
            return ["success" => true, "divisionid" => $divisionid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyDivision($divisionid, $division, $status)
    {

//        if ($this->repo->divisionNameExists($division, $divisionid)) {
//            return ["success" => false, "message" => "Division Name already exists."];
//        }

        $ok = $this->repo->updateDivision($divisionid, $division, $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeDivision($divisionid)
    {
        // agar kahi aur division_id foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteDivision($divisionid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or division not found."];
    }

    public function getDivision($divisionid)
    {
        return $this->repo->findById($divisionid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */

class DivisionMasterRepository
{
    private $link1;

    function __construct($link1)
    {
        $this->link1 = $link1;
    }

    public function divisionNameExists($division, $excludeId = null)
    {
        $division = mysqli_real_escape_string($this->link1, $division);

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT id FROM division_master WHERE dname = '$division' AND id != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT id FROM division_master WHERE dname = '$division' LIMIT 1";
        }
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertDivision($division, $status)
    {
        $division = mysqli_real_escape_string($this->link1, $division);
        $status = mysqli_real_escape_string($this->link1, $status);

        $sql = "INSERT INTO division_master
            (dname, status)
            VALUES ('$division', '$status')";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateDivision($divisionid, $division, $status)
    {
        $divisionid = (int)$divisionid;
        $division = mysqli_real_escape_string($this->link1, $division);
        $status = mysqli_real_escape_string($this->link1, $status);

        $sql = "UPDATE division_master
            SET dname = '$division',
                status = '$status'
            WHERE id = $divisionid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteDivision($divisionid)
    {
        $divisionid = (int)$divisionid;
        $sql = "DELETE FROM division_master WHERE divisionid = $divisionid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($divisionid)
    {
        $divisionid = (int)$divisionid;

        $sql = "SELECT id, dname, status FROM division_master WHERE id = $divisionid LIMIT 1";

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