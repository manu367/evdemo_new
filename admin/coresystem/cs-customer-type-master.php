<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$customer_type_master = new CustomerTypeMasterController($link1);

if (isset($_REQUEST['save_customer_type'])) {
    $customer_type_master->saveCustomerType($_REQUEST);
}
if (isset($_REQUEST['update_customer_type'])) {
    $customer_type_master->updateCustomerType($_REQUEST);
}
if (isset($_REQUEST['delete_customer_type'])) {
    $customer_type_master->deleteCustomerType($_REQUEST);
}
if (isset($_REQUEST['view_customer_type'])) {
    $customertypeid = intval(htmlspecialchars($_REQUEST['customertypeid']));
    $customer_type_master->viewCustomerType($customertypeid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class CustomerTypeMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new CustomerTypeMasterService($link1);
    }

    public function saveCustomerType($request){

        $customertype = trim($request['customertype'] ?? '');
        $priority     = trim($request['prioeity'] ?? '');
        $meetingType  = trim($request['meetingtype'] ?? '');

        if ($customertype === '') {
            header("location:../customertype_master.php?error=Customer Type is required.");
            exit();
        }

        $result = $this->service->createCustomerType($customertype, $priority, $meetingType);

        if ($result['success']) {
            $msg = "Customer Type added successfully.";
            header("location:../customertype_master.php?msg=$msg"); exit();
        } else {
            $msg = $result['message'];
            header("location:../customertype_master.php?error=$msg"); exit();
        }
    }

    public function updateCustomerType($request){
        $customertypeid = intval($request['hcustpeid'] ?? 0);
        $customertype    = trim($request['customertype'] ?? '');
        $priority        = trim($request['conditionalwarranty'] ?? '');
        $meetingType     = trim($request['meetingtype'] ?? '');
        $status          = $request['ustatus'] ?? 'A';

        if ($customertypeid <= 0) {
            header("location:../customertype_master.php?error=Invalid Customer Type ID.");
            exit();
        }
        if ($customertype === '') {
            header("location:../customertype_master.php?error=Customer Type is required");
            exit();
        }

        $result = $this->service->modifyCustomerType($customertypeid, $customertype, $priority, $meetingType, $status);

        if ($result['success']) {
            header('location:../customertype_master.php?msg=Customer Type updated successfully.'); exit();
        } else {
            $error = $result['message'];
            header("location:../customertype_master.php?error=$error"); exit();
        }
    }

    public function deleteCustomerType($request){
        $customertypeid = intval($request['customertypeid'] ?? 0);

        if ($customertypeid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Customer Type ID."]);
            return;
        }

        $result = $this->service->removeCustomerType($customertypeid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Customer Type deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewCustomerType($customertypeid){
        if ($customertypeid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Customer Type ID."]);
            return;
        }

        $customertype = $this->service->getCustomerType($customertypeid);
        if ($customertype) {
            echo json_encode(["status" => "success", "data" => $customertype]);
        } else {
            echo json_encode(["status" => "error", "message" => "Customer Type not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, etc.)
   ========================================================== */
class CustomerTypeMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new CustomerTypeMasterRepository($link1);
    }

    public function createCustomerType($customertype, $priority, $meetingType){
        if ($this->repo->customerTypeExists($customertype)) {
            return ["success" => false, "message" => "Customer Type already exists."];
        }

        $customertypeid = $this->repo->insertCustomerType($customertype, $priority, $meetingType);

        if ($customertypeid) {
            return ["success" => true, "customertypeid" => $customertypeid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyCustomerType($customertypeid, $customertype, $priority, $meetingType, $status){

//        if ($this->repo->customerTypeExists($customertype, $customertypeid)) {
//            return ["success" => false, "message" => "Customer Type already exists."];
//        }

        $ok = $this->repo->updateCustomerType($customertypeid, $customertype, $priority, $meetingType, $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeCustomerType($customertypeid){
        $ok = $this->repo->deleteCustomerType($customertypeid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or customer type not found."];
    }

    public function getCustomerType($customertypeid){
        return $this->repo->findById($customertypeid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */
class CustomerTypeMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function customerTypeExists($customertype, $excludeId = null)
    {
        $customertype = mysqli_real_escape_string($this->link1, $customertype);

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT id FROM customer_type_master WHERE customertype = '$customertype' AND id != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT id FROM customer_type_master WHERE customertype = '$customertype' LIMIT 1";
        }
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertCustomerType($customertype, $priority, $meetingType)
    {
        $customertype = mysqli_real_escape_string($this->link1, $customertype);
        $priority     = mysqli_real_escape_string($this->link1, $priority);
        $meetingType  = mysqli_real_escape_string($this->link1, $meetingType);
        $status = 'A';

        $sql = "INSERT INTO customer_type_master
            (customertype, priority, status, meeting_type)
            VALUES ('$customertype', '$priority', '$status', '$meetingType')";


        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateCustomerType($customertypeid, $customertype, $priority, $meetingType, $status)
    {
        $customertypeid = (int)$customertypeid;
        $customertype   = mysqli_real_escape_string($this->link1, $customertype);
        $priority       = mysqli_real_escape_string($this->link1, $priority);
        $meetingType    = mysqli_real_escape_string($this->link1, $meetingType);
        $status         = mysqli_real_escape_string($this->link1, $status);

        $sql = "UPDATE customer_type_master
            SET customertype = '$customertype',
                priority = '$priority',
                meeting_type = '$meetingType',
                status = '$status'
            WHERE id = $customertypeid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteCustomerType($customertypeid){
        $customertypeid = (int)$customertypeid;
        $sql = "DELETE FROM customer_type_master WHERE customertypeid = $customertypeid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($customertypeid)
    {
        $customertypeid = (int)$customertypeid;

        $sql = "SELECT id, customertype, priority, meeting_type, status FROM customer_type_master WHERE id = $customertypeid LIMIT 1";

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