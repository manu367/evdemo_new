<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$channel_master = new ChannelMasterController($link1);

if (isset($_REQUEST['save_channel'])) {
    $channel_master->saveChannel($_REQUEST);
}
if (isset($_REQUEST['update_channel'])) {
    $channel_master->updateChannel($_REQUEST);
}
if (isset($_REQUEST['delete_channel'])) {
    $channel_master->deleteChannel($_REQUEST);
}
if (isset($_REQUEST['view_channel'])) {
    $channelid = intval(htmlspecialchars($_REQUEST['channelid']));
    $channel_master->viewChannel($channelid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class ChannelMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new ChannelMasterService($link1);
    }

    public function saveChannel($request){
        $channelCode = trim($request['channel_code'] ?? '');
        $channelName = trim($request['channel_name'] ?? '');

        if ($channelCode === '') {
            header("location:../channel_master.php?error=Channel Code is required.");
            exit();
        }
        if ($channelName === '') {
            header("location:../channel_master.php?error=Channel Name is required.");
            exit();
        }


        $result = $this->service->createChannel($channelCode, $channelName);

        if ($result['success']) {
            $msg = "Channel added successfully.";
            header("location:../channel_master.php?msg=$msg"); exit();
        } else {
            $msg = $result['message'];
            header("location:../channel_master.php?error=$msg"); exit();
        }
    }

    public function updateChannel($request){
        $channelid   = intval($request['channelid'] ?? 0);
        $channelCode = trim($request['ucode'] ?? '');
        $channelName = trim($request['uname'] ?? '');
        $status      = $request['ustatus'] ?? 'Active';

        if ($channelid <= 0) {
            header("location:../channel_master.php?error=Invalid Channel ID.");
            exit();
        }
        if ($channelCode === '') {
            header("location:../channel_master.php?error=Channel Code is required.");
            exit();
        }
        if ($channelName === '') {
            header("location:../channel_master.php?error=Channel Name is required");
            exit();
        }

        $result = $this->service->modifyChannel($channelid, $channelCode, $channelName, $status);

        if ($result['success']) {
            header('location:../channel_master.php?msg=Channel updated successfully.'); exit();
        } else {
            $error = $result['message'];
            header("location:../channel_master.php?error=$error"); exit();
        }
    }

    public function deleteChannel($request){
        $channelid = intval($request['channelid'] ?? 0);

        if ($channelid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Channel ID."]);
            return;
        }

        $result = $this->service->removeChannel($channelid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Channel deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewChannel($channelid){
        if ($channelid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Channel ID."]);
            return;
        }

        $channel = $this->service->getChannel($channelid);
        if ($channel) {
            echo json_encode(["status" => "success", "data" => $channel]);
        } else {
            echo json_encode(["status" => "error", "message" => "Channel not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, etc.)
   ========================================================== */
class ChannelMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new ChannelMasterRepository($link1);
    }

    public function createChannel($channelCode, $channelName){
        if ($this->repo->channelCodeExists($channelCode)) {
            return ["success" => false, "message" => "Channel Code already exists."];
        }

        $channelid = $this->repo->insertChannel($channelCode, $channelName);

        if ($channelid) {
            return ["success" => true, "channelid" => $channelid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyChannel($channelid, $channelCode, $channelName, $status){

        if ($this->repo->channelCodeExists($channelCode, $channelid)) {
            return ["success" => false, "message" => "Channel Code already exists."];
        }

        $ok = $this->repo->updateChannel($channelid, $channelCode, $channelName, $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeChannel($channelid){
        // agar distributor_master ya kahi aur channel_id foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteChannel($channelid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or channel not found."];
    }

    public function getChannel($channelid){
        return $this->repo->findById($channelid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */
class ChannelMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function channelCodeExists($channelCode, $excludeId = null)
    {
        $channelCode = mysqli_real_escape_string($this->link1, $channelCode);

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT id FROM channel_master WHERE channel_code = '$channelCode' AND id != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT id FROM channel_master WHERE channel_code = '$channelCode' LIMIT 1";
        }

        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertChannel($channelCode, $channelName)
    {
        $channelCode = mysqli_real_escape_string($this->link1, $channelCode);
        $channelName = mysqli_real_escape_string($this->link1, $channelName);

        $createBy = $_SESSION['userid'] ?? 'admin';
        $createBy = mysqli_real_escape_string($this->link1, $createBy);
        $status = 'Active';

        $sql = "INSERT INTO channel_master
            (channel_code, channel_name, status, create_by)
            VALUES ('$channelCode', '$channelName', '$status', '$createBy')";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateChannel($channelid, $channelCode, $channelName, $status)
    {
        $channelid   = (int)$channelid;
        $channelCode = mysqli_real_escape_string($this->link1, $channelCode);
        $channelName = mysqli_real_escape_string($this->link1, $channelName);
        $status      = mysqli_real_escape_string($this->link1, $status);

        $sql = "UPDATE channel_master
            SET channel_code = '$channelCode',
                channel_name = '$channelName',
                status = '$status'
            WHERE channelid = $channelid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteChannel($channelid){
        $channelid = (int)$channelid;
        $sql = "DELETE FROM channel_master WHERE channelid = $channelid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($channelid)
    {
        $channelid = (int)$channelid;

        $sql = "SELECT channelid, channel_code, channel_name, status, create_by FROM channel_master WHERE channelid = $channelid LIMIT 1";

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