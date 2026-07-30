<?php
include "../../includes/config.php";
global $link1;
$fun_id = array("u"=>array(), "a"=>array(11));
if(!access_check_v3($link1, $fun_id, $_SESSION["userid"], $_SESSION["utype"])){
    exit;
}

header('Content-Type: application/json');

$model_master = new ModelMasterController($link1);

if (isset($_REQUEST['save_model'])) {
    $model_master->saveModel($_REQUEST);
}
if (isset($_REQUEST['update_model'])) {
    $model_master->updateModel($_REQUEST);
}
if (isset($_REQUEST['delete_model'])) {
    $model_master->deleteModel($_REQUEST);
}
if (isset($_REQUEST['view_model'])) {
    $modelid = intval(htmlspecialchars($_REQUEST['modelid']));
    $model_master->viewModel($modelid);
}

/* ==========================================================
   CONTROLLER — validates & parses input, talks to Service, sends JSON
   ========================================================== */
class ModelMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1   = $link1;
        $this->service = new ModelMasterService($link1);
    }

    private function parseComboFields($request){
        $modeltype_parts = explode("^", $request['modeltype'] ?? '');
        $brand_parts     = explode("^", $request['brand_nm'] ?? '');
        $division_parts  = explode("^", $request['division'] ?? '');

        return [
            'modeltype'      => $modeltype_parts[0] ?? '',
            'productcode'    => $modeltype_parts[1] ?? '',
            'brand_id'       => $brand_parts[0] ?? '',
            'brand_name'     => $brand_parts[1] ?? '',
            'division_code'  => $division_parts[0] ?? '',
            'division_name'  => $division_parts[1] ?? '',
            'categoryid'     => $division_parts[2] ?? '',
        ];
    }

    public function saveModel($request){

        $modelcode   = trim($request['modelcode'] ?? '');
        $sap_hanacode = trim($request['saphanacode'] ?? '');
        $modelname   = trim($request['modelname'] ?? '');

        $sub_categoryid = intval($request['subcategoryid'] ?? 0); 
        $divisionid = intval($request['division'] ?? 0);
        $brandid = intval($request['brand'] ?? 0);
        $productid = intval($request['product'] ?? 0);
        $batterycapacity = intval($request['batterycapacity'] ?? 0);
        $warrantyid= intval($request['warrantyid'] ?? 0);
        $categoryid = intval($request['category'] ?? 0);
        $eligibletrc = intval($request['eligibletrc'] ?? 'N');
        $rotype = intval($request['rotype'] ?? 0);
        $conditionalwarranty = intval($request['conditionalwarranty'] ?? 'N');
        $conditionalwarrantymonth = intval($request['conditionalwarrantymonth'] ?? '0');
        $warrentyapplicationfromdate = intval($request['warrentyapplicationfromdate'] ?? date('Y-m-d'));
        $warrentyapplicationtodate = intval($request['warrentyapplicationtodate'] ?? date('Y-m-d'));
        $modelprice = intval($request['modelprice'] ?? 0.0);
        $remark= intval($request['remark'] ?? '');

        if ($modelname === '') {
            header("location:../model_master.php?error=Model Name is required.");
            exit();
        }
        if ($modelcode === '') {
            header("location:../model_master.php?error=Model Code is required.");
            exit();
        }

        $data = [
            'modelcode'            => $modelcode,
            'saphanacode'          => $sap_hanacode,
            'modelname'            => $modelname,

            'subcategoryid'        => $sub_categoryid,
            'divisionid'           => $divisionid,
            'brandid'              => $brandid,
            'product'              => $productid,
            'batterycapacity'      => $batterycapacity,
            'warrantyid'           => $warrantyid,
            'categoryid'           => $categoryid,
            'eligibletrc'          => $eligibletrc,
            'rotype'               => $rotype,
            'conditionalwarranty'  => $conditionalwarranty,
            'conditionalwarrantymonth'=>$conditionalwarrantymonth,
            'warrentyapplicationfromdate'=>$warrentyapplicationfromdate,
            'warrentyapplicationtodate'=>$warrentyapplicationtodate,
            'modelprice'           => floatval($modelprice),
            'remark'               => trim($remark ,'')
        ];

        $result = $this->service->createModel($data);

        if ($result['success']) {
            $msg = "You have successfully inserted Model with model name - " . $modelname;
            header("location:../model_master.php?msg=$msg&chkflag=success&chkmsg=Success");exit();
        } else {
            $msg = $result['message'];
            header("location:../model_master.php?msg=$msg&chkflag=danger&chkmsg=danger");exit();
        }
    }

    public function updateModel($request){
        $modelid = intval($request['modelid'] ?? 0);
        $combo   = $this->parseComboFields($request);

        $modelname    = trim($request['model'] ?? '');
        $modelcode    = trim($request['modelcode'] ?? '');
        $sap_hanacode = trim($request['sap_hanacode'] ?? '');
        $sub_categoryid = intval($request['productid'] ?? 0);
        $status       = $request['status'] ?? 'A';

        var_dump($data);exit();
        if ($modelid <= 0) {
            header("location:../model_master.php?error=Invalid Model ID.");
            exit();
        }
        if ($modelname === '') {
            header("location:../model_master.php?error=Model Name is required.");
            exit();
        }

        $data = [
            'trc_eligible'         => $request['trc_eligible'] ?? '',
            'make'                 => $combo['brand_name'],
            'model'                => $modelname,
            'modelcode'            => $modelcode,
            'modeltype'            => $combo['modeltype'],
            'productcode'          => $combo['productcode'],
            'productid'            => $combo['categoryid'],
            'sub_categoryid'       => $sub_categoryid,
            'warrantymonth'        => $request['warrantymonth'] ?? '',
            'start_month'          => $request['start_month'] ?? '',
            'start_year'           => $request['start_year'] ?? '',
            'end_month'            => $request['end_month'] ?? '',
            'end_year'             => $request['end_year'] ?? '',
            'brand_id'             => $combo['brand_id'],
            'mat_group5'           => $request['mat_group5'] ?? '',
            'ro_type'              => $request['ro_type'] ?? '',
            'sap_hanacode'         => $sap_hanacode,
            'warranty_condition'   => $request['warranty_condition'] ?? '',
            'warr_startdate'       => $request['fdate'] ?? null,
            'warr_enddate'         => $request['tdate'] ?? null,
            'conditional_warmonth' => $request['conditional_warmonth'] ?? '',
            'price'                => $request['price'] ?? 0,
            'division'             => $combo['division_code'],
            'division_name'        => $combo['division_name'],
            'no_of_battery'        => $request['no_of_battery'] ?? 0,
            'status'               => $status,
        ];

        $result = $this->service->modifyModel($modelid, $data);

        if ($result['success']) {
            header('location:../model_master.php?msg=Model updated successfully.&chkflag=success&chkmsg=Success');exit();
        } else {
            $error = $result['message'];
            header("location:../model_master.php?msg=$error&chkflag=danger&chkmsg=danger");exit();
        }
    }

    public function deleteModel($request){
        $modelid = intval($request['modelid'] ?? 0);

        if ($modelid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Model ID."]);
            return;
        }

        $result = $this->service->removeModel($modelid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Model deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewModel($modelid){
        if ($modelid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Model ID."]);
            return;
        }

        $model = $this->service->getModel($modelid);
        if ($model) {
            echo json_encode(["status" => "success", "data" => $model]);
        } else {
            echo json_encode(["status" => "error", "message" => "Model not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules sit here
   ========================================================== */
class ModelMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo  = new ModelMasterRepository($link1);
    }

    public function createModel($data){

        if ($this->repo->modelCodeOrSapExists($data['modelcode'], $data['saphanacode'])) {
            return ["success" => false, "message" => "Model code or SAP Hana Code already exist in database."];
        }


        $modelid = $this->repo->insertModel($data);
        if (!$modelid) {
            return ["success" => false, "message" => "Database insert failed."];
        }

        // ===== CONDITION: sirf Electric Scooter product ke liye part_master me entry =====
        $productInfo = $this->repo->getProductInfo($data['product']);
        $isScooter   = $productInfo && stripos($productInfo['productname'], 'SCOOTER') !== false;

        if ($isScooter) {
            $partOk = $this->repo->insertRelatedPart($data, $productInfo);
            if (!$partOk) {
                return ["success" => true, "modelid" => $modelid, "message" => "Model saved but part_master entry failed."];
            }
        }

        return ["success" => true, "modelid" => $modelid];
    }

    public function modifyModel($modelid, $data){
        if ($this->repo->modelCodeOrSapExists($data['modelcode'], $data['sap_hanacode'], $modelid)) {
            return ["success" => false, "message" => "Model code or SAP Hana Code already exist in database."];
        }

        $ok = $this->repo->updateModel($modelid, $data);
        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeModel($modelid){
        $ok = $this->repo->deleteModel($modelid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or model not found."];
    }

    public function getModel($modelid){
        return $this->repo->findById($modelid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared statements only
   ========================================================== */
class ModelMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function modelCodeOrSapExists($modelcode, $sap_hanacode, $excludeId = null){
        $modelcode   = mysqli_real_escape_string($this->link1, $modelcode);
        $sap_hanacode = mysqli_real_escape_string($this->link1, $sap_hanacode);

        $sql = "SELECT modelid FROM model_master WHERE (modelcode = '$modelcode' OR sap_hanacode = '$sap_hanacode')";


        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql .= " AND modelid != $excludeId";
        }
        $sql .= " LIMIT 1";
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_num_rows($result) > 0;
    }

    public function insertModel($data)
    {
        $updateby   = mysqli_real_escape_string($this->link1, $_SESSION['userid'] ?? 'admin');
        $updatedate = date('Y-m-d H:i:s');

        foreach ($data as $key => $value) {
            $data[$key] = mysqli_real_escape_string($this->link1, $value);
        }


        $brand_name = $this->getBrandName($data['brandid']);

        if (!$brand_name) {
            throw new Exception('Brand not found.');
        }

        $productInfo   = $this->getProductInfo($data['product']);
        $productcode   = $productInfo['productcode'] ?? '';
        $division_name = $this->getDivisionName($data['divisionid']);

        $sql = "INSERT INTO model_master SET
                trc_eligible          = '{$data['eligibletrc']}',
                make                  = '$brand_name',
                model                 = '{$data['modelname']}',
                modelcode             = '{$data['modelcode']}',
                modeltype             = '{$data['product']}',
                productcode           = '$productcode',
                productid             = '{$data['subcategoryid']}',
                sub_categoryid        = '{$data['subcategoryid']}',
                warrantymonth         = '{$data['warrantyid']}',
                updateby              = '$updateby',
                update_date           = '$updatedate',
                status                = 'A',
                brand_id              = '{$data['brandid']}',
                mat_group5            = '{$data['batterycapacity']}',
                ro_type               = '{$data['rotype']}',
                sap_hanacode          = '{$data['saphanacode']}',
                warranty_condition    = '{$data['conditionalwarranty']}',
                warr_startdate        = '{$data['warrentyapplicationfromdate']}',
                warr_enddate          = '{$data['warrentyapplicationtodate']}',
                conditional_warmonth  = '{$data['conditionalwarrantymonth']}',
                price                 = '{$data['modelprice']}',
                division              = '{$data['divisionid']}',
                division_name         = '$division_name'";


        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateModel($modelid, $d){
        $modelid = (int)$modelid;
        $updateby   = mysqli_real_escape_string($this->link1, $_SESSION['userid'] ?? 'admin');
        $updatedate = date('Y-m-d H:i:s');

        foreach ($d as $key => $value) {
            $d[$key] = mysqli_real_escape_string($this->link1, $value);
        }

        $d['productid']       = (int)$d['productid'];
        $d['sub_categoryid']  = (int)$d['sub_categoryid'];
        $d['brand_id']        = (int)$d['brand_id'];
        $d['price']           = (float)$d['price'];
        $d['no_of_battery']   = (int)$d['no_of_battery'];

        $sql = "UPDATE model_master SET
                trc_eligible          = '{$d['trc_eligible']}',
                make                  = '{$d['make']}',
                model                 = '{$d['model']}',
                modelcode             = '{$d['modelcode']}',
                modeltype             = '{$d['modeltype']}',
                productcode           = '{$d['productcode']}',
                productid             = {$d['productid']},
                sub_categoryid        = {$d['sub_categoryid']},
                warrantymonth         = '{$d['warrantymonth']}',
                start_month           = '{$d['start_month']}',
                start_year            = '{$d['start_year']}',
                end_month             = '{$d['end_month']}',
                end_year              = '{$d['end_year']}',
                updateby              = '$updateby',
                update_date           = '$updatedate',
                status                = '{$d['status']}',
                brand_id              = {$d['brand_id']},
                mat_group5            = '{$d['mat_group5']}',
                ro_type               = '{$d['ro_type']}',
                sap_hanacode          = '{$d['sap_hanacode']}',
                warranty_condition    = '{$d['warranty_condition']}',
                warr_startdate        = '{$d['warr_startdate']}',
                warr_enddate          = '{$d['warr_enddate']}',
                conditional_warmonth  = '{$d['conditional_warmonth']}',
                price                 = {$d['price']},
                division              = '{$d['division']}',
                division_name         = '{$d['division_name']}',
                no_of_battery         = {$d['no_of_battery']}
            WHERE modelid = $modelid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteModel($modelid){
        $modelid = (int)$modelid;
        $sql = "DELETE FROM model_master WHERE modelid = ?";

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

    public function findById($modelid)
    {
        $modelid = (int)$modelid;
        $sql = "SELECT * FROM model_master WHERE modelid = $modelid LIMIT 1";
        $result = mysqli_query($this->link1, $sql);
        if (!$result) { throw new Exception(mysqli_error($this->link1)); }
        if (mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }

    /**
     * Purane code me model save hote hi part_master me bhi ek entry
     * banti thi (comment: "agar category Electric Scooter hai to").
     * Same behaviour yaha replicate kiya hai.
     */
    public function insertRelatedPart($data, $productInfo)
    {
        $create_by   = mysqli_real_escape_string($this->link1, $_SESSION['userid'] ?? 'admin');
        $create_date = date('Y-m-d');

        foreach ($data as $key => $value) {
            $data[$key] = mysqli_real_escape_string($this->link1, $value);
        }

        $brand_id      = (int)$data['brandid'];
        $division_name = $this->getDivisionName($data['divisionid']);

        $sql = "INSERT INTO part_master (
                partname, partcode, sap_hanacode, productid, brand_id, type, status,
                create_by, create_date, serialized_type, trc_eligible,
                in_returnable, out_returnable, espow_returnable,
                division, division_name, ev_category
            ) VALUES (
                '{$data['modelname']}', '{$productInfo['productcode']}', '{$data['saphanacode']}',
                '{$data['product']}', $brand_id, '7', 'A', '$create_by', '$create_date',
                'Y', '{$data['eligibletrc']}', 'N', 'N', 'N',
                '{$data['divisionid']}', '$division_name', '{$data['categoryid']}'
            )";

        return mysqli_query($this->link1, $sql) ? true : false;
    }

    public function getBrandName($brandid){
        $sql="SELECT brandname FROM `brand_master` where brandid='$brandid' Limit 1 ";
        $result=mysqli_query($this->link1,$sql);
        if(!$result){
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_fetch_assoc($result)['brandname'];
    }

    public function getProductInfo($productid){
        $productid = (int)$productid;
        $sql = "SELECT productid, productname, productcode FROM product_master WHERE productid = $productid LIMIT 1";
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        return mysqli_fetch_assoc($result); // false if not found
    }

    public function getDivisionName($divisioncode){
        $divisioncode = mysqli_real_escape_string($this->link1, $divisioncode);
        $sql = "SELECT division_name FROM item_division_master WHERE division = '$divisioncode' LIMIT 1";
        $result = mysqli_query($this->link1, $sql);
        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }
        $row = mysqli_fetch_assoc($result);
        return $row ? $row['division_name'] : '';
    }
}