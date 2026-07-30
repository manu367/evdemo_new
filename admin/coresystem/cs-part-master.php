<?php
include "../../includes/config.php";
require_once("../../phpexcel/Classes/PHPExcel.php");
require_once("../../phpexcel/Classes/PHPExcel/IOFactory.php");
global $link1;
header('Content-Type: application/json');

$part_master = new PartMasterController($link1);

if (isset($_REQUEST['formsubmit'])) {

    $part_master->savePartMaster($_REQUEST, $_FILES);
}

if (isset($_REQUEST['update'])) {
    var_dump($_REQUEST);
    $part_master->updatePartMaster($_REQUEST, $_FILES);
}

if(isset($_FILES['price_file']) && isset($_REQUEST['productform'])) {

    $part_master->uploadPriceFile($_FILES);
}

if (isset($_REQUEST['product_mapping']) && isset($_REQUEST['partid'])) {
    $partid = (int) $_REQUEST['partid'];
    $mappedproduct = $_REQUEST['product'] ?? [];   // array of productids
    $part_master->mappedProductwithparts($partid, $mappedproduct);
}


if (isset($_REQUEST['view'])) {
    header('Content-Type: application/json');
    $id =htmlspecialchars( $_REQUEST['partid']);

    $sql = "SELECT
                pm.partid,
                pm.partname,
                pm.partcode,

                prm.productid,
                prm.productname,

                pm.modelid,
                pm.unitid,
                
                bm.brandid,
                bm.brandname,

                -- Classification
                pm.type,
                pm.model_type,
                pm.serialized_type,
                pm.part_category,
                pm.prd_category,
                pm.division,

                -- Pricing
                pm.purchaseprice,
                pm.location_price,
                pm.asp_price,
                pm.saleprice,
                pm.b2b_price,

                -- Compliance & Warranty
                pm.hsn_code,
                pm.msl_require,
                pm.warranty_days,
                pm.mileage,
                pm.moq,

                -- Image
                pm.part_image,
                pm.status

            FROM part_master pm

            LEFT JOIN product_master prm
                ON prm.productid = pm.productid

            LEFT JOIN model_master md
                ON md.modelcode = pm.modelid

            LEFT JOIN brand_master bm
                ON bm.brandid = pm.brand_id

            WHERE pm.status='A'
            AND pm.partid = ?";

    $stmt = mysqli_prepare($link1, $sql);

    mysqli_stmt_bind_param($stmt, "i", $id);

    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);

    if ($row = mysqli_fetch_assoc($result)) {

        echo json_encode([
            "status" => true,
            "message" => "Record Found",
            "data" => $row
        ]);

    } else {

        echo json_encode([
            "status" => false,
            "message" => "Record Not Found"
        ]);

    }

    exit;
}



/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class PartMasterController {
    private $link1;
    private $service;
    function __construct($link1){
        $this->link1 = $link1;
        $this->service = new PartMasterServices($link1);
    }

    public function savePartMaster($request, $files){
        $errors = $this->checkRequiredParams($request);
        if (!empty($errors)) {
            echo json_encode(["status" => "error", "message" => "Missing: " . implode(', ', $errors)]);
            return;
        }

        $imageName = $this->handleImageUpload($files);

        $result = $this->service->createPart($request, $imageName);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Part added successfully.", "partid" => $result['partid']]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function updatePartMaster($request, $files){

        $pid=$_REQUEST['pid']??'';
        $hid=$_REQUEST['hid']??'';
        if (empty($request['partid'])) {
            header("Location: ../admin/part_master.php?pid=$pid&hid=$hid&error=Part ID missing for update.");
            exit();
        }
        $errors = $this->checkRequiredParams($request);

        if (!empty($errors)) {
            $msg="Missing: " . implode(', ', $errors);
            header("Location: ../admin/part_master.php?pid=$pid&hid=$hid&error=$msg");
            exit();
        }


        $imageName = $this->handleImageUpload($files);

        $result = $this->service->updatePart($request, $imageName);

        if ($result['success']) {
            header("Location: ../admin/part_master.php?pid=$pid&hid=$hid&msg=Part updated successfully");
            exit();
        } else {
            $msg=$result['message'];
            header("Location: ../admin/part_master.php?pid=$pid&hid=$hid&error=$msg");
            exit();
        }
    }

    /* ---- required-field check (server-side mirror of the JS validation) ---- */
    private function checkRequiredParams($request){
        $required = [
            'partname'        => 'Part Name',
            'partcode'        => 'Part Code',
            'productid'       => 'Product ID',
            'apBrandId'        => 'Brand ID',
            'apPurchasePrice'   => 'Purchase Price',
            'apLocationPrice'  => 'Location Price',
            'apSdPrice'       => 'SD/SDD Price',
            'apMrp'       => 'MRP',
            'apHsnCode'        => 'HSN Code',
            'apType'            => 'Type',
            'apSerializedType' => 'Serialized Type',
            'apModelType'      => 'Model Type',
            'apPartCategory'   => 'Part Category',
            'apWarrantyDays'   => 'Warranty Days',
            'apProductCategory'     => 'Product Category',
        ];
        $missing = [];
        foreach ($required as $key => $label) {
            if (!isset($request[$key]) || trim((string)$request[$key]) === '') {
                $missing[] = $label;
            }
        }
        return $missing;
    }

    /* ---- image upload handling ---- */
    private function handleImageUpload($files){

        if (empty($files['apImageFile']) || $files['apImageFile']['error'] !== UPLOAD_ERR_OK) {
            return '';
        }

        $tmpName  = $files['apImageFile']['tmp_name'];
        $origName = basename($files['apImageFile']['name']);
        $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

        $allowed = ['jpg', 'jpeg', 'png', 'webp'];
        if (!in_array($ext, $allowed)) {
            return '';
        }

        // Year & Month Folder
        $year  = date('Y');   // 2026
        $month = date('F');   // July

        $uploadDir = "../uploads/part_images/$year/$month/";

        // Create Folder if not exists
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }


        // Generate Unique File Name
        $newName = "part_" . time() . "_" . mt_rand(1000, 9999) . "." . $ext;

        if (move_uploaded_file($tmpName, $uploadDir . $newName)) {

            // Store relative path in DB
            return '/uploads/part_images/'."$year/$month/$newName";
        }

        return '';
    }

    public function mappedProductwithparts($partid, $product){

        if (empty($partid)) {
            $partid=$_REQUEST['partid'];
            header("Location: ../admin/product_mapping.php?partid=$partid&error=Part ID missing");
            exit();
        }
        if (!is_array($product)) {
            $product = [];
        }

        $result = $this->service->mappedProductwithparts($partid, $product);
        if($result['status']){
            header("Location: ../admin/product_mapping.php?partid=$partid&msg=Product Mapped Successfully");
            exit;
        }
    }

    public function uploadPriceFile($files){
        $pid = $_REQUEST['pid'] ?? '';
        $hid = $_REQUEST['hid'] ?? '';

        $result = $this->service->processPriceUpload($files);

        if ($result['success']) {
            header("Location: ../admin/part_master.php?pid=$pid&hid=$hid&msg=" . urlencode($result['message']));
        } else {
            header("Location: ../admin/part_master.php?pid=$pid&hid=$hid&error=" . urlencode($result['message']));
        }
        exit();
    }


}

/* ==========================================================
   SERVICE — business rules, formats data, calls Repository
   ========================================================== */
class PartMasterServices {
    private $link1;
    private $repo;

    private $requiredColumns = ['PartCode','Purchase Price','Location Price','SD/SDD Price','MRP','B2B Price'];

    private $columnDbMap = [
        'Purchase Price'  => 'purchaseprice',
        'Location Price'  => 'location_price',
        'SD/SDD Price'    => 'asp_price',
        'MRP'             => 'saleprice',
        'B2B Price'       => 'b2b_price',
    ];

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo = new PartMasterRepository($link1);
    }

    public function createPart($request, $imageName){

        $pid=$_REQUEST['pid']??'';
        $hid=$_REQUEST['hid']??'';
        if ($this->repo->partCodeExists($request['partcode'])) {
            header("Location: ../admin/part_master.php?pid=$pid&hid=$hid&error=Part Code Already Exists");
            exit;
        }

        $userCode = $_SESSION['userid'] ?? 'admin';

        $data = [
            'partname'          => trim($request['partname']),
            'old_part_name'     => '',
            'partcode'          => trim($request['partcode']),
            'sap_hanacode'      => '',
            'unitid'            => 0,

            'productid'         => (int)$request['productid'],
            'brand_id'          => (int)$request['apBrandId'],
            'modelid'           => (int)$request['modelid'],
            'companyid'         => 0,

            // Pricing
            'purchaseprice'     => (float)$request['apPurchasePrice'],
            'location_price'    => (float)$request['apLocationPrice'],
            'asp_price'         => (float)$request['apSdPrice'],
            'saleprice'         => (float)$request['apMrp'],
            'b2b_price'         => (float)$request['apB2bPrice'],
            'security_amt'      => 0,

            // Basic
            'type'              => (int)$request['apType'],
            'status'            => 'A',
            'create_by'         => $userCode,
            'updateby'          => $userCode,

            // Classification
            'producttype'       => $request['apProductCategory'],
            'part_type'         => '',
            'model_type'        => $request['apModelType'],
            'serialized_type'   => $request['apSerializedType'],
            'part_category'     => (int)$request['apPartCategory'],
            'division'          => $request['apDivision'],

            // Compliance
            'hsn_code'          => $request['apHsnCode'],
            'msl_require'       => $request['apMslRequire'],
            'warranty_days'     => (int)$request['apWarrantyDays'],
            'mileage'           => (int)$request['apKmWarranty'],
            'moq'               => (int)$request['apMoq'],

            // Image
            'part_image'        => $imageName,

            // Default Values
            'trc_eligible'      => 'N',
            'in_returnable'     => 'N',
            'out_returnable'    => 'N',
            'espinw_returnable' => 'N',
            'espow_returnable'  => 'N',
            'material_type'     => '',
            'plant_code'        => '',
            'sales_code'        => '',
            'division_name'     => '',
            'no_of_battery'     => 0,
            'grace_days'        => 0,
            'subsidy'           => 0,
            'service_charge'    => 0,
            'repl_charge'       => 0,
            'repair_charge'     => 0,
            'eligible_po'       => 'N',
            'approval_type'     => '',
            'part_group'        => '',
            'stand_by_product'  => 'N',
            'stand_by_issue'    => 'N',
            'vehicle_phase'     => 0,
            'carepack_apply'    => 'N',
            'toolkit_apply'     => 'N',
            'bom_apply'         => 'N',
        ];

        $partid = $this->repo->insertPart($data);

        if ($partid) {
            header("Location: ../admin/part_master.php?pid=$pid&hid=$hid&msg=Part Code Added Successfully");
            exit();
        }else{
            header("Location: ../admin/part_master.php?pid=$pid&hid=$hid&error=Database insert failed.");
            exit();
        }
    }

    public function updatePart($request, $imageName){
        $userCode = $_SESSION['userid'] ?? 'admin';

        $data = [
            'partid'            => (int)$request['partid'],

            'partname'          => trim($request['partname']),
            'partcode'          => trim($request['partcode']),

            'productid'         => (int)$request['productid'],
            'brand_id'          => (int)$request['apBrandId'],
            'modelid'           => (int)$request['modelid'],

            // Pricing
            'purchaseprice'     => (float)$request['apPurchasePrice'],
            'location_price'    => (float)$request['apLocationPrice'],
            'asp_price'         => (float)$request['apSdPrice'],
            'saleprice'         => (float)$request['apMrp'],
            'b2b_price'         => (float)$request['apB2bPrice'],

            // Classification
            'type'              => (int)$request['apType'],
            'producttype'       => $request['apProductCategory'],
            'model_type'        => $request['apModelType'],
            'serialized_type'   => $request['apSerializedType'],
            'part_category'     => $request['apPartCategory'],
            'division'          => $request['apDivision'],

            // Compliance
            'hsn_code'          => $request['apHsnCode'],
            'msl_require'       => $request['apMslRequire'],
            'warranty_days'     => (int)$request['apWarrantyDays'],
            'mileage'           => (int)$request['apKmWarranty'],
            'moq'               => (int)$request['apMoq'],

            // Image (agar new image upload hui ho)
            'part_image'        => $imageName,

            // Update Info
            'updateby'          => $userCode,
        ];

        if ($imageName !== '') {
            $data['part_image'] = $imageName;
        }

        $success = $this->repo->updatePart((int)$request['partid'], $data);
        return ["success" => $success, "message" => $success ? "" : "Database update failed."];
    }
    public function mappedProductwithparts($partid, $product){
        // yha mene valid integer and duplication integer ko block kar diya hai .
        $product = array_values(array_unique(array_filter(array_map('intval', $product))));

        $success = $this->repo->syncMappedProducts((int)$partid, $product);

        return $success
            ? ["status" => true, "message" => "Product mapping updated successfully"]
            : ["status" => false, "message" => "Failed to update product mapping"];
    }


    // excel export code
    public function processPriceUpload($files){

        if (empty($files['price_file']) || $files['price_file']['error'] !== UPLOAD_ERR_OK) {
            return ['success' => false, 'message' => 'No file uploaded or upload error.'];
        }

        $tmpName  = $files['price_file']['tmp_name'];
        $origName = basename($files['price_file']['name']);
        $ext      = strtolower(pathinfo($origName, PATHINFO_EXTENSION));

        $allowed = ['csv', 'xls', 'xlsx'];

        if (!in_array($ext, $allowed)) {
            return ['success' => false, 'message' => 'Invalid file type. Only CSV, XLS, XLSX allowed.'];
        }

        // ---- Save file: /uploads/excel_uploader/<year>/<month>/ ----
        $year  = date('Y');
        $month = date('F');
        $uploadDir = "../uploads/excel_uploader/$year/$month/";


        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $newName  = "price_" . time() . "_" . mt_rand(1000, 9999) . "." . $ext;
        $destPath = $uploadDir . $newName;

        if (!move_uploaded_file($tmpName, $destPath)) {
            return ['success' => false, 'message' => 'Failed to save uploaded file.'];
        }


        // ---- Load sheet using PHPExcel (reference pattern) ----
        try {
            $sheet = $this->loadSheets($destPath);

        } catch (Exception $e) {
            return ['success' => false, 'message' => 'Failed to read file: ' . $e->getMessage()];
        }

        $highestRow = $sheet->getHighestDataRow();
        $highestCol = $sheet->getHighestDataColumn();
        $highestColIndex = PHPExcel_Cell::columnIndexFromString($highestCol); // 1-based count


        if ($highestRow < 2) {
            return ['success' => false, 'message' => 'Uploaded file has no data rows.'];
        }

        // ---- Step 2: Read header row (row 1) ----
        $header = [];

        for ($col = 1; $col <= $highestColIndex; $col++) {
            $colLetter = PHPExcel_Cell::stringFromColumnIndex($col - 1);
            $header[] = trim((string) $sheet->getCell($colLetter . '1')->getValue());
        }

        $missingCols = array_diff($this->requiredColumns, $header);

        if (!empty($missingCols)) {
            return ['success' => false, 'message' => 'Missing/incorrect columns: ' . implode(', ', $missingCols)];
        }

        $colIndex = []; // column-name => column-letter map
        foreach ($this->requiredColumns as $reqCol) {
            $pos = array_search($reqCol, $header);
            $colIndex[$reqCol] = PHPExcel_Cell::stringFromColumnIndex($pos);
        }

        $updated  = 0;
        $notFound = [];
        $skipped  = 0;

        for ($row = 2; $row <= $highestRow; $row++) {

            $partcode = trim((string) $sheet->getCell($colIndex['PartCode'] . $row)->getValue());

            if ($partcode === '') {
                $skipped++;
                continue;
            }

            $priceData = [
                'purchaseprice'  => $this->toFloat($sheet->getCell($colIndex['Purchase Price'] . $row)->getValue()),
                'location_price' => $this->toFloat($sheet->getCell($colIndex['Location Price'] . $row)->getValue()),
                'asp_price'      => $this->toFloat($sheet->getCell($colIndex['SD/SDD Price'] . $row)->getValue()),
                'saleprice'      => $this->toFloat($sheet->getCell($colIndex['MRP'] . $row)->getValue()),
                'b2b_price'      => $this->toFloat($sheet->getCell($colIndex['B2B Price'] . $row)->getValue()),
            ];


            $exists = $this->repo->updatePriceByPartCode($partcode, $priceData);
            if ($exists) {
                $updated++;
            } else {
                $notFound[] = $partcode;
            }
        }


        // ---- Result message ----
        $message = "Price updated for $updated part(s).";
        if (!empty($notFound)) {
            $shown = array_slice($notFound, 0, 10);
            $message .= " Not found: " . implode(', ', $shown) . (count($notFound) > 10 ? '...' : '');
        }
        if ($skipped > 0) {
            $message .= " Skipped $skipped row(s) with blank PartCode.";
        }

        return ['success' => true, 'message' => $message];
    }

    private function toFloat($value){
        $value = trim((string)$value);
        $value = str_replace(',', '', $value);
        return is_numeric($value) ? (float)$value : 0.0;
    }

    /* Reference pattern se liya gaya — tumhare form_upload.php jaisa hi */
    private function loadSheets($filename){
        $identityType = PHPExcel_IOFactory::identify($filename);
        $object = PHPExcel_IOFactory::createReader($identityType);
        $object->setReadDataOnly(true);
        $objPHPExcel = $object->load($filename);
        $sheet = $objPHPExcel->getSheet(0);
        return $sheet;
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared statements only
   ========================================================== */
class PartMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function partCodeExists($partcode){

        $stmt = mysqli_prepare($this->link1, "SELECT partid FROM part_master WHERE partcode = ? LIMIT 1");
        mysqli_stmt_bind_param($stmt, "s", $partcode);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        $exists = mysqli_num_rows($res) > 0;
        mysqli_stmt_close($stmt);
        return $exists;
    }

    public function insertPart($data)
    {
        foreach ($data as $key => $value) {
            $data[$key] = mysqli_real_escape_string($this->link1, $value);
        }

        $sql = "INSERT INTO part_master (
        partname, old_part_name, partcode, sap_hanacode, unitid, productid, brand_id, modelid,
        companyid, purchaseprice, saleprice, location_price, asp_price, security_amt, type, status,
        create_by, create_date, updateby, update_date, producttype, hsn_code, serialized_type,
        part_category, trc_eligible, in_returnable, out_returnable, espinw_returnable, espow_returnable,
        part_type, material_type, plant_code, sales_code, division, division_name, no_of_battery,
        warranty_days, grace_days, subsidy, part_image, service_charge, repl_charge, repair_charge,
        mileage, eligible_po, model_type, approval_type, part_group, stand_by_product, stand_by_issue,
        vehicle_phase, carepack_apply, toolkit_apply, bom_apply, b2b_price, msl_require, moq
    ) VALUES (
        '{$data['partname']}',
        '',
        '{$data['partcode']}',
        '',
        '{$data['unitid']}',
        '{$data['productid']}',
        '{$data['brand_id']}',
        '{$data['modelid']}',
        '',
        '{$data['purchaseprice']}',
        '{$data['saleprice']}',
        '{$data['location_price']}',
        '{$data['asp_price']}',
        '{$data['security_amt']}',
              
        '{$data['type']}',
        '{$data['status']}',
        '{$data['create_by']}',
        CURDATE(),
        '{$data['updateby']}',
        NOW(),
        '{$data['producttype']}',
        '{$data['hsn_code']}',
        '{$data['serialized_type']}',
        '{$data['part_category']}',
        '{$data['trc_eligible']}',
        '{$data['in_returnable']}',
        '{$data['out_returnable']}',
        '{$data['espinw_returnable']}',
        '{$data['espow_returnable']}',
        '{$data['part_type']}',
        '{$data['material_type']}',
        '{$data['plant_code']}',
        '{$data['sales_code']}',
        '{$data['division']}',
        '{$data['division_name']}',
        '{$data['no_of_battery']}',
        '{$data['warranty_days']}',
        '{$data['grace_days']}',
        '{$data['subsidy']}',
        '{$data['part_image']}',
        '{$data['service_charge']}',
        '{$data['repl_charge']}',
        '{$data['repair_charge']}',
        '{$data['mileage']}',
        '{$data['eligible_po']}',
        '{$data['model_type']}',
        '{$data['approval_type']}',
        '{$data['part_group']}',
        '{$data['stand_by_product']}',
        '{$data['stand_by_issue']}',
        '{$data['vehicle_phase']}',
        '{$data['carepack_apply']}',
        '{$data['toolkit_apply']}',
        '{$data['bom_apply']}',
        '{$data['b2b_price']}',
        '{$data['msl_require']}',
        '{$data['moq']}'
    )";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        }else{
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updatePart($partid, $data)
    {
        foreach ($data as $key => $value) {
            $data[$key] = mysqli_real_escape_string($this->link1, $value);
        }

        $sql = "UPDATE part_master SET
        partname          = '{$data['partname']}',
        partcode          = '{$data['partcode']}',
        productid         = '{$data['productid']}',
        brand_id          = '{$data['brand_id']}',
        modelid           = '{$data['modelid']}',

        purchaseprice     = '{$data['purchaseprice']}',
        location_price    = '{$data['location_price']}',
        asp_price         = '{$data['asp_price']}',
        saleprice         = '{$data['saleprice']}',
        b2b_price         = '{$data['b2b_price']}',

        type              = '{$data['type']}',
        producttype       = '{$data['producttype']}',
        part_category     = '{$data['part_category']}',
        model_type        = '{$data['model_type']}',
        serialized_type   = '{$data['serialized_type']}',
        division          = '{$data['division']}',

        hsn_code          = '{$data['hsn_code']}',
        msl_require       = '{$data['msl_require']}',
        warranty_days     = '{$data['warranty_days']}',
        mileage           = '{$data['mileage']}',
        moq               = '{$data['moq']}',

        updateby          = '{$data['updateby']}',
        update_date       = NOW()";

        if (!empty($data['part_image'])) {
            $sql .= ", part_image = '{$data['part_image']}'";
        }

        $sql .= " WHERE partid = '".(int)$partid."'";


        if (mysqli_query($this->link1, $sql)) {
            return true;
        }else{
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function getMappedProductIds($partid){
        $sql = "SELECT productid FROM part_aaccess_product WHERE partid = ?";
        $stmt = mysqli_prepare($this->link1, $sql);
        mysqli_stmt_bind_param($stmt, "i", $partid);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        $ids = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $ids[] = (int) $row['productid'];
        }
        mysqli_stmt_close($stmt);
        return $ids;
    }

    public function syncMappedProducts($partid, $newProductIds){
        $existingIds = $this->getMappedProductIds($partid);

        $toInsert = array_diff($newProductIds, $existingIds);
        $toDelete = array_diff($existingIds, $newProductIds);


        mysqli_begin_transaction($this->link1);

        try {
            foreach ($toInsert as $productid) {
                $this->insertMappedProduct($partid, $productid);
            }
            foreach ($toDelete as $productid) {
                $this->deleteMappedProduct($partid, $productid);
            }

            mysqli_commit($this->link1);
            return true;

        } catch (Exception $e) {
            mysqli_rollback($this->link1);
            return false;
        }
    }

    private function insertMappedProduct($partid, $productid)
    {
        $status = "A";
        $enterDateTime = date("Y-m-d H:i:s");
        $entryDate = date("Y-m-d");
        $updateBy = $_SESSION['userid']; // ya login user id
        $ip = $_SERVER['REMOTE_ADDR'];

        $sql = "INSERT INTO part_aaccess_product ( partid, productid, status, enter_date_time, entry_date, update_by, ip )
            VALUES( ?, ?, ?, ?, ?, ?, ? )";


        $stmt = mysqli_prepare($this->link1, $sql);

        if (!$stmt) {
            throw new Exception(mysqli_error($this->link1));
        }

        mysqli_stmt_bind_param(
            $stmt,
            "iisssss",
            $partid,
            $productid,
            $status,
            $enterDateTime,
            $entryDate,
            $updateBy,
            $ip
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(mysqli_stmt_error($stmt));
        }

        mysqli_stmt_close($stmt);
    }

    private function deleteMappedProduct($partid, $productid){
        $sql = "DELETE FROM part_aaccess_product WHERE partid = ? AND productid = ?";
        $stmt = mysqli_prepare($this->link1, $sql);
        mysqli_stmt_bind_param($stmt, "ii", $partid, $productid);
        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(mysqli_error($this->link1));
        }
        mysqli_stmt_close($stmt);
    }

    /* PartCode ke basis par sirf UPDATE — insert nahi, agar partcode exist nahi karta to skip */
    public function updatePriceByPartCode($partcode, $priceData){


        // pehle check karo ye partcode exist karta hai ya nahi
        $checkSql = "SELECT partid FROM part_master WHERE partcode = ? AND status = 'A' LIMIT 1";
        $checkStmt = mysqli_prepare($this->link1, $checkSql);
        mysqli_stmt_bind_param($checkStmt, "s", $partcode);
        mysqli_stmt_execute($checkStmt);
        $res = mysqli_stmt_get_result($checkStmt);
        $exists = mysqli_num_rows($res) > 0;
        mysqli_stmt_close($checkStmt);

        if (!$exists) {
            return false;
        }

        $sql = "UPDATE part_master SET
        purchaseprice   = ?,
        location_price  = ?,
        asp_price       = ?,
        saleprice       = ?,
        b2b_price       = ?,
        update_date     = NOW()
        WHERE partcode = ? AND status = 'A'";

        $stmt = mysqli_prepare($this->link1, $sql);
        mysqli_stmt_bind_param(
            $stmt,
            "ddddds",
            $priceData['purchaseprice'],
            $priceData['location_price'],
            $priceData['asp_price'],
            $priceData['saleprice'],
            $priceData['b2b_price'],
            $partcode
        );

        if (!mysqli_stmt_execute($stmt)) {
            throw new Exception(mysqli_error($this->link1));
        }

        mysqli_stmt_close($stmt);
        return true; // partcode exist karta tha, update ho gaya
    }

}