<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$distributor_master = new DistributorMasterController($link1);

if (isset($_REQUEST['save_distributor'])) {
    $distributor_master->saveDistributor($_REQUEST);
}
if (isset($_REQUEST['update_distributor'])) {
    $distributor_master->updateDistributor($_REQUEST);
}
if (isset($_REQUEST['delete_distributor'])) {
    $distributor_master->deleteDistributor($_REQUEST);
}
if (isset($_REQUEST['view_distributor'])) {
    $distributorid = intval(htmlspecialchars($_REQUEST['distributorid']));
    $distributor_master->viewDistributor($distributorid);
}

class DistributorMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new DistributorMasterService($link1);
    }

    private function collectData($request, $prefix = ''){
        $get = function($key) use ($request, $prefix) {
            return trim($request[$prefix . $key] ?? '');
        };
        return [
            'sale_segment'     => $get('sale_segment'),
            'distributorname'  => $get('name'),
            'distributorcode'  => $get('sap_code'),
            'email'            => $get('email'),
            'address1'         => $get('address1'),
            'address2'         => $get('address2'),
            'landmark'         => $get('landmark'),
            'cityid'           => intval($request[$prefix . 'city'] ?? 0),
            'stateid'          => intval($request[$prefix . 'state'] ?? 0),
            'countryid'        => intval($request[$prefix . 'country'] ?? 0),
            'pincode'          => $get('pincode'),
            'companyid'        => $get('company'),
            'phone'            => $get('phone'),
            'mobile'           => $get('mobile'),
            'fax'              => $get('fax'),
            'lst_no'           => $get('lst_no'),
            'tin_no'           => $get('tin_no'),
            'gst_no'           => $get('gst_no'),
        ];
    }

    public function saveDistributor($request){

        $data = $this->collectData($request);

        if ($data['distributorname'] === '') {
            header("location:../distributor_master.php?error=Distributor Name is required.");
            exit();
        }
        if ($data['distributorcode'] === '') {
            header("location:../distributor_master.php?error=Distributor Code is required.");
            exit();
        }
        if ($data['mobile'] === '') {
            header("location:../distributor_master.php?error=Mobile is required.");
            exit();
        }
        if ($data['stateid'] <= 0) {
            header("location:../distributor_master.php?error=State is required.");
            exit();
        }

        $result = $this->service->createDistributor($data);

        if ($result['success']) {
            $msg = "Distributor added successfully.";
            header("location:../distributor_master.php?msg=$msg"); exit();
        } else {
            $msg = $result['message'];
            header("location:../distributor_master.php?error=$msg"); exit();
        }
    }

    public function updateDistributor($request){
        $distributorid = intval($request['distributorid'] ?? 0);

        $data = $this->collectData($request, '');


        $status = $request['ustatus'] ?? 'A';

        if ($distributorid <= 0) {
            header("location:../distributor_master.php?error=Invalid Distributor ID.");
            exit();
        }
        if ($data['distributorname'] === '') {
            header("location:../distributor_master.php?error=Distributor Name is required");
            exit();
        }
        if ($data['distributorcode'] === '') {
            header("location:../distributor_master.php?error=Distributor Code is required.");
            exit();
        }
        if ($data['mobile'] === '') {
            header("location:../distributor_master.php?error=Mobile is required.");
            exit();
        }

        $data['status'] = $status;
        $result = $this->service->modifyDistributor($distributorid, $data);

        if ($result['success']) {
            header('location:../distributor_master.php?msg=Distributor updated successfully.'); exit();
        } else {
            $error = $result['message'];
            header("location:../distributor_master.php?error=$error"); exit();
        }
    }

    public function deleteDistributor($request){
        $distributorid = intval($request['distributorid'] ?? 0);

        if ($distributorid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Distributor ID."]);
            return;
        }

        $result = $this->service->removeDistributor($distributorid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Distributor deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewDistributor($distributorid){
        if ($distributorid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Distributor ID."]);
            return;
        }

        $distributor = $this->service->getDistributor($distributorid);
        if ($distributor) {
            echo json_encode(["status" => "success", "data" => $distributor]);
        } else {
            echo json_encode(["status" => "error", "message" => "Distributor not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules (duplicate check, userCode generation, etc.)
   ========================================================== */
class DistributorMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new DistributorMasterRepository($link1);
    }

    public function createDistributor($data){
        // Original logic: mobile OR distributorcode duplicate check
        if ($this->repo->mobileOrCodeExists($data['mobile'], $data['distributorcode'])) {
            return ["success" => false, "message" => "Distributor with this Mobile or Distributor Code already exists."];
        }


        $stateCode = $this->repo->getStateCode($data['stateid']);
        $nextId    = $this->repo->getNextDistributorId();
        $pad       = str_pad($nextId, 3, "0", STR_PAD_LEFT);
        $userCode  = "DS" . $stateCode . $pad;

        $distributorid = $this->repo->insertDistributor($data, $userCode);

        if ($distributorid) {
            return ["success" => true, "distributorid" => $distributorid, "userCode" => $userCode];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyDistributor($distributorid, $data){

//        if ($this->repo->mobileOrCodeExists($data['mobile'], $data['distributorcode'], $distributorid)) {
//            return ["success" => false, "message" => "Distributor with this Mobile or Distributor Code already exists."];
//        }

        $ok = $this->repo->updateDistributor($distributorid, $data);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeDistributor($distributorid){
        $ok = $this->repo->deleteDistributor($distributorid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or distributor not found."];
    }

    public function getDistributor($distributorid){
        return $this->repo->findById($distributorid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared/escaped queries only
   ========================================================== */
class DistributorMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function mobileOrCodeExists($mobile, $distributorcode, $excludeId = null)
    {
        $mobile          = mysqli_real_escape_string($this->link1, $mobile);
        $distributorcode = mysqli_real_escape_string($this->link1, $distributorcode);

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql = "SELECT distributorid FROM distributor_master WHERE (mobile = '$mobile' OR distributorcode = '$distributorcode') AND distributorid != $excludeId LIMIT 1";
        } else {
            $sql = "SELECT distributorid FROM distributor_master WHERE mobile = '$mobile' OR distributorcode = '$distributorcode' LIMIT 1";
        }

        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function getNextDistributorId()
    {
        $sql = "SELECT MAX(distributorid) AS maxid FROM distributor_master";
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        $row = mysqli_fetch_assoc($result);
        $maxid = (int)($row['maxid'] ?? 0);
        return $maxid + 1;
    }

    public function getStateCode($stateid)
    {
        // original code mein $stCode kahin defined nahi tha — state_master se statecode nikal rahe hain
        $stateid = (int)$stateid;
        $sql = "SELECT statecode FROM state_master WHERE stateid = $stateid LIMIT 1";

        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        $row = mysqli_fetch_assoc($result);
        return $row ? $row['statecode'] : '';
    }

    public function insertDistributor($data, $userCode)
    {
        $link = $this->link1;
        $saleSegment      = mysqli_real_escape_string($link, $data['sale_segment']);
        $distributorname  = mysqli_real_escape_string($link, $data['distributorname']);
        $distributorcode  = mysqli_real_escape_string($link, $data['distributorcode']);
        $userCode         = mysqli_real_escape_string($link, $userCode);
        $email            = mysqli_real_escape_string($link, $data['email']);
        $address1         = mysqli_real_escape_string($link, $data['address1']);
        $address2         = mysqli_real_escape_string($link, $data['address2']);
        $landmark         = mysqli_real_escape_string($link, $data['landmark']);
        $cityid           = (int)$data['cityid'];
        $stateid          = (int)$data['stateid'];
        $countryid        = (int)$data['countryid'];
        $pincode          = mysqli_real_escape_string($link, $data['pincode']);
        $companyid        = mysqli_real_escape_string($link, $data['companyid']);
        $phone            = mysqli_real_escape_string($link, $data['phone']);
        $mobile           = mysqli_real_escape_string($link, $data['mobile']);
        $fax              = mysqli_real_escape_string($link, $data['fax']);
        $lstNo            = mysqli_real_escape_string($link, $data['lst_no']);
        $tinNo            = mysqli_real_escape_string($link, $data['tin_no']);
        $gstNo            = mysqli_real_escape_string($link, $data['gst_no']);

        $updateby = $_SESSION['userid'] ?? 'admin';
        $updateby = mysqli_real_escape_string($link, $updateby);
        $status = 'A';

        $sql = "INSERT INTO distributor_master
            (sale_segment, distributorname, distributorcode, userid, email, address1, address2, landmark, cityid, stateid, countryid, pincode, companyid, phone, mobile, fax, lst_no, tin_no, updateby, gst_no, status)
            VALUES ('$saleSegment', '$distributorname', '$distributorcode', '$userCode', '$email', '$address1', '$address2', '$landmark', $cityid, $stateid, $countryid, '$pincode', '$companyid', '$phone', '$mobile', '$fax', '$lstNo', '$tinNo', '$updateby', '$gstNo', '$status')";

        if (mysqli_query($link, $sql)) {
            return mysqli_insert_id($link);
        } else {
            throw new Exception(mysqli_error($link));
        }
    }

    public function updateDistributor($distributorid, $data)
    {
        $link = $this->link1;
        $distributorid    = (int)$distributorid;
        $saleSegment      = mysqli_real_escape_string($link, $data['sale_segment']);
        $distributorname  = mysqli_real_escape_string($link, $data['distributorname']);
        $distributorcode  = mysqli_real_escape_string($link, $data['distributorcode']);
        $email            = mysqli_real_escape_string($link, $data['email']);
        $address1         = mysqli_real_escape_string($link, $data['address1']);
        $address2         = mysqli_real_escape_string($link, $data['address2']);
        $landmark         = mysqli_real_escape_string($link, $data['landmark']);
        $cityid           = (int)$data['cityid'];
        $stateid          = (int)$data['stateid'];
        $countryid        = (int)$data['countryid'];
        $pincode          = mysqli_real_escape_string($link, $data['pincode']);
        $companyid        = mysqli_real_escape_string($link, $data['companyid']);
        $phone            = mysqli_real_escape_string($link, $data['phone']);
        $mobile           = mysqli_real_escape_string($link, $data['mobile']);
        $fax              = mysqli_real_escape_string($link, $data['fax']);
        $lstNo            = mysqli_real_escape_string($link, $data['lst_no']);
        $tinNo            = mysqli_real_escape_string($link, $data['tin_no']);
        $gstNo            = mysqli_real_escape_string($link, $data['gst_no']);
        $status           = mysqli_real_escape_string($link, $data['status']);

        $updateby = $_SESSION['userid'] ?? 'admin';
        $updateby = mysqli_real_escape_string($link, $updateby);

        $sql = "UPDATE distributor_master
            SET sale_segment = '$saleSegment',
                distributorname = '$distributorname',
                distributorcode = '$distributorcode',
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
                gst_no = '$gstNo',
                status = '$status',
                updateby = '$updateby',
                update_date=NOW()
            WHERE distributorid = $distributorid";

        if (mysqli_query($link, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($link));
        }
    }

    public function deleteDistributor($distributorid){
        $distributorid = (int)$distributorid;
        $sql = "DELETE FROM distributor_master WHERE distributorid = $distributorid";
        if (mysqli_query($this->link1, $sql)) {
            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }
            return false;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($distributorid)
    {
        $distributorid = (int)$distributorid;

        $sql = "SELECT distributorid, sale_segment, distributorname, distributorcode, userid, email, address1, address2, landmark, cityid, stateid, countryid, pincode, companyid, phone, mobile, fax, lst_no, tin_no, gst_no, status, updateby
                FROM distributor_master WHERE distributorid = $distributorid LIMIT 1";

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