<?php
include "../../includes/config.php";
global $link1;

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

    /**
     * Purane code me ye combined ("^" separated) fields aate the:
     *   modeltype -> "modeltype^productcode"
     *   brand_nm  -> "brandid^brandname"
     *   division  -> "divisioncode^divisionname^categoryid"
     * Yaha unko ek jagah parse kar rahe hain taaki Controller ke
     * dono methods (save/update) me dobara code na likhna pade.
     */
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
        $combo = $this->parseComboFields($request);

        $modelname   = trim($request['model'] ?? '');
        $modelcode   = trim($request['modelcode'] ?? '');
        $sap_hanacode = trim($request['sap_hanacode'] ?? '');
        $sub_categoryid = intval($request['productid'] ?? 0); // form field "productid" is actually sub-category

        if ($modelname === '') {
            header("location:../model_master.php?error=Model Name is required.");
            exit();
        }
        if ($modelcode === '') {
            header("location:../model_master.php?error=Model Code is required.");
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
            'category'             => $request['category'] ?? '', // used for part_master ev_category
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
        if ($this->repo->modelCodeOrSapExists($data['modelcode'], $data['sap_hanacode'])) {
            return ["success" => false, "message" => "Model code or SAP Hana Code already exist in database."];
        }

        $modelid = $this->repo->insertModel($data);
        if (!$modelid) {
            return ["success" => false, "message" => "Database insert failed."];
        }

        // Note: purane code me bhi ye "part_master" insert bina category-type
        // condition check ke chalta tha (comment kehta tha "sirf Electric
        // Scooter ke liye" but code hamesha chalta tha) — same behaviour rakha hai.
        // Agar sirf kisi specific productid/modeltype (e.g. Electric Scooter) ke
        // liye chahiye to yaha condition laga sakte hain:
        // if ($data['modeltype'] == 'EV_SCOOTER_TYPE') { ... }
        $partOk = $this->repo->insertRelatedPart($data);
        if (!$partOk) {
            return ["success" => true, "modelid" => $modelid, "message" => "Model saved but part_master entry failed."];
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

    public function insertModel($d)
    {
        $updateby   = mysqli_real_escape_string($this->link1, $_SESSION['userid'] ?? 'admin');
        $updatedate = date('Y-m-d H:i:s');
        $status     = 'A';

        foreach ($d as $key => $value) {
            $d[$key] = mysqli_real_escape_string($this->link1, $value);
        }

        $sql = "INSERT INTO model_master (
        trc_eligible, make, model, modelcode, modeltype, productcode, productid, sub_categoryid, warrantymonth,
        start_month, start_year, end_month, end_year,  updateby, update_date, status, brand_id,
        mat_group5, ro_type, sap_hanacode, warranty_condition, warr_startdate, warr_enddate, conditional_warmonth,
        price, division, division_name, no_of_battery ) 
       VALUES ( '{$d['trc_eligible']}', '{$d['make']}', '{$d['model']}', '{$d['modelcode']}',
        '{$d['modeltype']}', '{$d['productcode']}', '{$d['productid']}', '{$d['sub_categoryid']}',
        '{$d['warrantymonth']}', '{$d['start_month']}', '{$d['start_year']}', '{$d['end_month']}',
        '{$d['end_year']}', '$updateby', '$updatedate', '$status',
        '{$d['brand_id']}', '{$d['mat_group5']}', '{$d['ro_type']}',
        '{$d['sap_hanacode']}', '{$d['warranty_condition']}', '{$d['warr_startdate']}',
        '{$d['warr_enddate']}', '{$d['conditional_warmonth']}', '{$d['price']}',
        '{$d['division']}', '{$d['division_name']}', '{$d['no_of_battery']}'
    )";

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
    public function insertRelatedPart($d)
    {
        $create_by  = mysqli_real_escape_string($this->link1, $_SESSION['userid'] ?? 'admin');
        $create_date = date('Y-m-d');

        foreach ($d as $key => $value) {
            $d[$key] = mysqli_real_escape_string($this->link1, $value);
        }

        $brand_id      = (int)$d['brand_id'];
        $no_of_battery = (int)$d['no_of_battery'];

        $sql = "INSERT INTO part_master (
                partname, partcode, sap_hanacode,
                productid, brand_id, type, status, create_by, create_date,
                serialized_type, trc_eligible, in_returnable, out_returnable,
                espow_returnable, division, division_name, no_of_battery, ev_category 
                )
            VALUES
            ( '{$d['model']}', '{$d['productcode']}', '{$d['sap_hanacode']}', '{$d['modeltype']}',
                $brand_id, '7', 'A', '$create_by', '$create_date', 'Y', '{$d['trc_eligible']}',
                'N', 'N', 'N', '{$d['division']}', '{$d['division_name']}', $no_of_battery, '{$d['category']}' 
                )";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        }

        return false;
    }
}