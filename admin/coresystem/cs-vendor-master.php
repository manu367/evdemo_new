<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$vendor_master = new VendorMasterController($link1);

if (isset($_REQUEST['save_vendor'])) {

    $vendor_master->saveVendor($_REQUEST);
}

if (isset($_REQUEST['update_vendor'])) {
    $vendor_master->updateVendor($_REQUEST);
}

if (isset($_REQUEST['delete_vendor'])) {
    $vendor_master->deleteVendor($_REQUEST);
}

if (isset($_REQUEST['view_vendor'])) {
    $vendorid = intval(htmlspecialchars($_REQUEST['vendorid']));
    $vendor_master->viewVendor($vendorid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class VendorMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new VendorMasterService($link1);
    }

    private function collectFields($request, $prefixMap){
        // $prefixMap: ['name' => 'name', ...] ya update ke liye ['name'=>'uname', ...]
        $data = [];
        foreach ($prefixMap as $key => $field) {
            $data[$key] = trim($request[$field] ?? '');
        }
        return $data;
    }

    public function saveVendor($request){
        $name      = trim($request['vendor_name'] ?? '');
        $email     = trim($request['email'] ?? '');
        $address1  = trim($request['address1'] ?? '');
        $address2  = trim($request['address2'] ?? '');
        $landmark  = trim($request['landmark'] ?? '');
        $cityid    = intval($request['city'] ?? 0);
        $stateid   = intval($request['state'] ?? 0);
        $countryid = intval($request['country'] ?? 0);
        $pincode   = trim($request['pincode'] ?? '');
        $companyid = trim($request['company'] ?? '');
        $phone     = trim($request['phone'] ?? '');
        $mobile    = trim($request['mobile'] ?? '');
        $fax       = trim($request['fax'] ?? '');
        $lstNo     = trim($request['lst_no'] ?? '');
        $tinNo     = trim($request['tin_no'] ?? '');
        $sapcode   = trim($request['sap_code'] ?? '');
        $gstNo     = trim($request['gst_no'] ?? '');

        if ($name === '') {
            header("location:../vender_master.php?error=Vendor Name is required.");
            exit();
        }
        if ($cityid <= 0) {
            header("location:../vender_master.php?error=City is required.");
            exit();
        }
        if ($stateid <= 0) {
            header("location:../vender_master.php?error=State is required.");
            exit();
        }
        if ($countryid <= 0) {
            header("location:../vender_master.php?error=Country is required.");
            exit();
        }

        $result = $this->service->createVendor([
            'name' => $name, 'email' => $email, 'address1' => $address1, 'address2' => $address2,
            'landmark' => $landmark, 'cityid' => $cityid, 'stateid' => $stateid, 'countryid' => $countryid,
            'pincode' => $pincode, 'companyid' => $companyid, 'phone' => $phone, 'mobile' => $mobile,
            'fax' => $fax, 'lst_no' => $lstNo, 'tin_no' => $tinNo, 'sapcode' => $sapcode, 'gst_no' => $gstNo
        ]);

        if ($result['success']) {
            $msg = "Vendor added successfully.";
            header("location:../vender_master.php?msg=$msg"); exit();
        } else {
            $msg = $result['message'];
            header("location:../vender_master.php?error=$msg"); exit();
        }
    }

    public function updateVendor($request){
        $vendorid  = intval($request['vendorid'] ?? 0);
        $name      = trim($request['vendor_name'] ?? '');
        $email     = trim($request['email'] ?? '');
        $address1  = trim($request['address1'] ?? '');
        $address2  = trim($request['address2'] ?? '');
        $landmark  = trim($request['landmark'] ?? '');
        $cityid    = intval($request['city'] ?? 0);
        $stateid   = intval($request['state'] ?? 0);
        $countryid = intval($request['country'] ?? 0);
        $pincode   = trim($request['pincode'] ?? '');
        $companyid = trim($request['company'] ?? '');
        $phone     = trim($request['phone'] ?? '');
        $mobile    = trim($request['mobile'] ?? '');
        $fax       = trim($request['fax'] ?? '');
        $lstNo     = trim($request['ulst_no'] ?? '');
        $tinNo     = trim($request['utin_no'] ?? '');
        $sapcode   = trim($request['sap_code'] ?? '');
        $gstNo     = trim($request['gst_no'] ?? '');
        $status    = $request['status'] ?? 'A';

        if ($vendorid <= 0) {
            header("location:../vender_master.php?error=Invalid Vendor ID.");
            exit();
        }
        if ($name === '') {
            header("location:../vender_master.php?error=Vendor Name is required");
            exit();
        }
        if ($cityid <= 0) {
            header("location:../vender_master.php?error=City is required.");
            exit();
        }
        if ($stateid <= 0) {
            header("location:../vender_master.php?error=State is required.");
            exit();
        }
        if ($countryid <= 0) {
            header("location:../vender_master.php?error=Country is required.");
            exit();
        }

        $result = $this->service->modifyVendor($vendorid, [
            'name' => $name, 'email' => $email, 'address1' => $address1, 'address2' => $address2,
            'landmark' => $landmark, 'cityid' => $cityid, 'stateid' => $stateid, 'countryid' => $countryid,
            'pincode' => $pincode, 'companyid' => $companyid, 'phone' => $phone, 'mobile' => $mobile,
            'fax' => $fax, 'lst_no' => $lstNo, 'tin_no' => $tinNo, 'sapcode' => $sapcode, 'gst_no' => $gstNo,
            'status' => $status
        ]);

        if ($result['success']) {
            header('location:../vender_master.php?msg=Vendor updated successfully.'); exit();
        } else {
            $error = $result['message'];
            header("location:../vender_master.php?error=$error"); exit();
        }
    }

    public function deleteVendor($request){
        $vendorid = intval($request['vendorid'] ?? 0);

        if ($vendorid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Vendor ID."]);
            return;
        }

        $result = $this->service->removeVendor($vendorid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Vendor deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewVendor($vendorid){
        if ($vendorid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Vendor ID."]);
            return;
        }

        $vendor = $this->service->getVendor($vendorid);
        if ($vendor) {
            echo json_encode(["status" => "success", "data" => $vendor]);
        } else {
            echo json_encode(["status" => "error", "message" => "Vendor not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, etc.)
   ========================================================== */
class VendorMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new VendorMasterRepository($link1);
    }

    public function createVendor($data){
        if ($this->repo->vendorNameExists($data['name'])) {
            return ["success" => false, "message" => "Vendor Name already exists."];
        }

        $vendorid = $this->repo->insertVendor($data);

        if ($vendorid) {
            return ["success" => true, "vendorid" => $vendorid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyVendor($vendorid, $data){

//        if ($this->repo->vendorNameExists($data['name'], $vendorid)) {
//            return ["success" => false, "message" => "Vendor Name already exists."];
//        }

        $ok = $this->repo->updateVendor($vendorid, $data);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeVendor($vendorid){
        // agar purchase_order ya kahi aur vendor_id foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteVendor($vendorid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or vendor not found."];
    }

    public function getVendor($vendorid){
        return $this->repo->findById($vendorid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */
class VendorMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function vendorNameExists($name, $excludeId = null)
    {
        $name = mysqli_real_escape_string($this->link1, $name);

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT partyid FROM vender_master WHERE name = '$name' AND partyid != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT partyid FROM vender_master WHERE name = '$name' LIMIT 1";
        }

        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertVendor($data)
    {
        $link = $this->link1;
        $name      = mysqli_real_escape_string($link, $data['name']);
        $email     = mysqli_real_escape_string($link, $data['email']);
        $address1  = mysqli_real_escape_string($link, $data['address1']);
        $address2  = mysqli_real_escape_string($link, $data['address2']);
        $landmark  = mysqli_real_escape_string($link, $data['landmark']);
        $cityid    = (int)$data['cityid'];
        $stateid   = (int)$data['stateid'];
        $countryid = (int)$data['countryid'];
        $pincode   = mysqli_real_escape_string($link, $data['pincode']);
        $companyid = mysqli_real_escape_string($link, $data['companyid']);
        $phone     = mysqli_real_escape_string($link, $data['phone']);
        $mobile    = mysqli_real_escape_string($link, $data['mobile']);
        $fax       = mysqli_real_escape_string($link, $data['fax']);
        $lstNo     = mysqli_real_escape_string($link, $data['lst_no']);
        $tinNo     = mysqli_real_escape_string($link, $data['tin_no']);
        $sapcode   = mysqli_real_escape_string($link, $data['sapcode']);
        $gstNo     = mysqli_real_escape_string($link, $data['gst_no']);

        $updateby = $_SESSION['userid'] ?? 'admin';
        $updateby = mysqli_real_escape_string($link, $updateby);
        $status = 'A';

        $sql = "INSERT INTO vender_master
            (name, email, address1, address2, landmark, cityid, stateid, countryid, pincode, companyid, phone, mobile, fax, lst_no, tin_no, sapcode, gst_no, updateby, status)
            VALUES ('$name', '$email', '$address1', '$address2', '$landmark', $cityid, $stateid, $countryid, '$pincode', '$companyid', '$phone', '$mobile', '$fax', '$lstNo', '$tinNo', '$sapcode', '$gstNo', '$updateby', '$status')";

        if (mysqli_query($link, $sql)) {
            return mysqli_insert_id($link);
        } else {
            throw new Exception(mysqli_error($link));
        }
    }

    public function updateVendor($vendorid, $data)
    {
        $link = $this->link1;
        $vendorid  = (int)$vendorid;
        $name      = mysqli_real_escape_string($link, $data['name']);
        $email     = mysqli_real_escape_string($link, $data['email']);
        $address1  = mysqli_real_escape_string($link, $data['address1']);
        $address2  = mysqli_real_escape_string($link, $data['address2']);
        $landmark  = mysqli_real_escape_string($link, $data['landmark']);
        $cityid    = (int)$data['cityid'];
        $stateid   = (int)$data['stateid'];
        $countryid = (int)$data['countryid'];
        $pincode   = mysqli_real_escape_string($link, $data['pincode']);
        $companyid = mysqli_real_escape_string($link, $data['companyid']);
        $phone     = mysqli_real_escape_string($link, $data['phone']);
        $mobile    = mysqli_real_escape_string($link, $data['mobile']);
        $fax       = mysqli_real_escape_string($link, $data['fax']);
        $lstNo     = mysqli_real_escape_string($link, $data['lst_no']);
        $tinNo     = mysqli_real_escape_string($link, $data['tin_no']);
        $sapcode   = mysqli_real_escape_string($link, $data['sapcode']);
        $gstNo     = mysqli_real_escape_string($link, $data['gst_no']);
        $status    = mysqli_real_escape_string($link, $data['status']);

        $updateby = $_SESSION['userid'] ?? 'admin';
        $updateby = mysqli_real_escape_string($link, $updateby);

        $sql = "UPDATE vender_master
            SET name = '$name',
                email = '$email',
                address1 = '$address1',
                address2 = '$address2',
                landmark = '$landmark',
                cityid = $cityid,
                stateid = $stateid,
                countryid = $countryid,
                pincode = '$pincode',
                companyid = '$companyid',
                phone = '$phone',
                mobile = '$mobile',
                fax = '$fax',
                lst_no = '$lstNo',
                tin_no = '$tinNo',
                sapcode = '$sapcode',
                gst_no = '$gstNo',
                status = '$status',
                updateby = '$updateby',
                update_date = NOW()
            WHERE partyid = $vendorid";


        if (mysqli_query($link, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($link));
        }
    }

    public function deleteVendor($vendorid){
        $vendorid = (int)$vendorid;
        $sql = "DELETE FROM vender_master WHERE vendorid = $vendorid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($vendorid)
    {
        $vendorid = (int)$vendorid;

        $sql = "SELECT partyid, name, email, address1, address2, landmark, cityid, stateid, countryid, pincode, companyid, phone, mobile, fax, lst_no, tin_no, sapcode, gst_no, status, updateby
                FROM vender_master WHERE partyid = $vendorid LIMIT 1";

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