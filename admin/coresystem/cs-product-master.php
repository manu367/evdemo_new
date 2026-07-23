<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$product_master = new ProductMasterController($link1);

if (isset($_REQUEST['save_product'])) {
    $product_master->saveProduct($_REQUEST);
}
if (isset($_REQUEST['update_product'])) {
    $product_master->updateProduct($_REQUEST);
}
if (isset($_REQUEST['delete_product'])) {
    $product_master->deleteProduct($_REQUEST);
}
if (isset($_REQUEST['view_product'])) {
    $productid = intval(htmlspecialchars($_REQUEST['productid']));
    $product_master->viewProduct($productid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class ProductMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1   = $link1;
        $this->service = new ProductMasterService($link1);
    }

    public function saveProduct($request){
        $productname   = trim($request['productname'] ?? '');
        $productcode   = trim($request['productcode'] ?? '');
        $sub_categoryid = intval($request['subcategoryid'] ?? 0); // form field "categoryid" is actually the sub-category
        $unitid        = intval($request['unitid'] ?? 0);
        $remark        = trim($request['remark'] ?? '');
        $trc           = trim($request['eligibletrc'] ?? '');
        $cr_amt        = $request['creditamount'] ?? 0;
        $dr_amt        = $request['debitamount'] ?? 0;
        $job_code      = strtoupper(trim($request['complaintproductcode'] ?? ''));

        if ($productname === '') {
            header("location:../product_master.php?error=Product Name is required.");
            exit();
        }
        if ($sub_categoryid <= 0) {
            header("location:../product_master.php?error=Category is required.");
            exit();
        }

        $result = $this->service->createProduct(
            $productname, $productcode, $sub_categoryid, $unitid,
            $remark, $trc, $cr_amt, $dr_amt, $job_code
        );

        if ($result['success']) {
            $msg = "Product added successfully.";
            header("location:../product_master.php?msg=$msg");exit();
        } else {
            $msg = $result['message'];
            header("location:../product_master.php?error=$msg");exit();
        }
    }

    public function updateProduct($request){
        $productid     = intval($request['productid'] ?? 0);
        $productname   = trim($request['uproductname'] ?? '');
        $productcode   = trim($request['uproductcode'] ?? '');
        $sub_categoryid = intval($request['ucategoryid'] ?? 0);
        $unitid        = intval($request['uunitid'] ?? 0);
        $remark        = trim($request['uremark'] ?? '');
        $trc           = trim($request['utrc'] ?? '');
        $cr_amt        = $request['ucr_amt'] ?? 0;
        $dr_amt        = $request['udr_amt'] ?? 0;
        $job_code      = strtoupper(trim($request['ujob_prdCode'] ?? ''));
        $status        = $request['ustatus'] ?? 'A';

        if ($productid <= 0) {
            header("location:../product_master.php?error=Invalid Product ID.");
            exit();
        }
        if ($productname === '') {
            header("location:../product_master.php?error=Product Name is required.");
            exit();
        }

        $result = $this->service->modifyProduct(
            $productid, $productname, $productcode, $sub_categoryid, $unitid,
            $remark, $trc, $cr_amt, $dr_amt, $job_code, $status
        );

        if ($result['success']) {
            header('location:../product_master.php?msg=Product updated successfully.');exit();
        } else {
            $error = $result['message'];
            header("location:../product_master.php?error=$error");exit();
        }
    }

    public function deleteProduct($request){
        $productid = intval($request['productid'] ?? 0);

        if ($productid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Product ID."]);
            return;
        }

        $result = $this->service->removeProduct($productid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Product deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewProduct($productid){
        if ($productid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Product ID."]);
            return;
        }

        $product = $this->service->getProduct($productid);
        if ($product) {
            echo json_encode(["status" => "success", "data" => $product]);
        } else {
            echo json_encode(["status" => "error", "message" => "Product not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules sit here
   ========================================================== */
class ProductMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo  = new ProductMasterRepository($link1);
    }

    public function createProduct($productname, $productcode, $sub_categoryid, $unitid, $remark, $trc, $cr_amt, $dr_amt, $job_code){

        if ($this->repo->productNameExists($productname)) {
            return ["success" => false, "message" => "Product Name already exists."];
        }

        $parent_categoryid = $this->repo->getParentCategoryId($sub_categoryid);

        if (!$parent_categoryid) {
            return ["success" => false, "message" => "Invalid Category selected."];
        }

        $productid = $this->repo->insertProduct(
            $productname, $productcode, $parent_categoryid, $sub_categoryid,
            $unitid, $remark, $trc, $cr_amt, $dr_amt, $job_code
        );

        if ($productid) {
            return ["success" => true, "productid" => $productid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyProduct($productid, $productname, $productcode, $sub_categoryid, $unitid, $remark, $trc, $cr_amt, $dr_amt, $job_code, $status){

        // if ($this->repo->productNameExists($productname, $productid)) {
        //     return ["success" => false, "message" => "Product Name already exists."];
        // }

        $parent_categoryid = $this->repo->getParentCategoryId($sub_categoryid);
        if (!$parent_categoryid) {
            return ["success" => false, "message" => "Invalid Category selected."];
        }

        $ok = $this->repo->updateProduct(
            $productid, $productname, $productcode, $parent_categoryid, $sub_categoryid,
            $unitid, $remark, $trc, $cr_amt, $dr_amt, $job_code, $status
        );

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeProduct($productid){
        // agar kisi aur table me productid foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteProduct($productid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or product not found."];
    }

    public function getProduct($productid){
        return $this->repo->findById($productid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access, prepared statements only
   ========================================================== */
class ProductMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function productNameExists($productname, $excludeId = null){
        $sql = "SELECT productid FROM product_master WHERE productname = ? ";
        $types = "s";
        $params = [$productname];

        if ($excludeId != null) {
            $sql .= " AND productid != ? ";
            $types .= "i";
            $params[] = (int)$excludeId;
        }
        $sql .= " LIMIT 1";

        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) {
            throw new Exception(mysqli_error($this->link1));
        }
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        return mysqli_num_rows($result) > 0;
    }

    public function getParentCategoryId($sub_categoryid){
        $sub_categoryid = (int)$sub_categoryid;

        $sql = "SELECT parent_categoryid FROM sub_category_master WHERE categoryid = ? LIMIT 1";

        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) {
            throw new Exception(mysqli_error($this->link1));
        }
        mysqli_stmt_bind_param($stmt, "i", $sub_categoryid);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if ($row = mysqli_fetch_assoc($result)) {
            return $row['parent_categoryid'];
        }
        return null;
    }

    public function insertProduct($productname, $productcode, $categoryid, $sub_categoryid, $unitid, $remark, $trc, $cr_amt, $dr_amt, $job_code)
    {
        $productname   = mysqli_real_escape_string($this->link1, $productname);
        $productcode   = mysqli_real_escape_string($this->link1, $productcode);
        $categoryid    = (int)$categoryid;
        $sub_categoryid = (int)$sub_categoryid;
        $unitid        = (int)$unitid;
        $remark        = mysqli_real_escape_string($this->link1, $remark);
        $trc           = mysqli_real_escape_string($this->link1, $trc);
        $cr_amt        = (float)$cr_amt;
        $dr_amt        = (float)$dr_amt;
        $job_code      = mysqli_real_escape_string($this->link1, $job_code);

        $updateby   = mysqli_real_escape_string($this->link1, $_SESSION['userid'] ?? 'admin');
        $updatedate = date('Y-m-d H:i:s');
        $status     = 'A';

        $sql = "INSERT INTO product_master
            (
                productname, productcode, categoryid, sub_categoryid,
                unitid, updatedby, update_date, remark, status, trc, cr_amt, dr_amt, job_code
            )
            VALUES ( '$productname', '$productcode', $categoryid, $sub_categoryid, 
                    $unitid, '$updateby', '$updatedate', '$remark', '$status', '$trc', $cr_amt,$dr_amt, '$job_code')";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateProduct($productid, $productname, $productcode, $categoryid, $sub_categoryid, $unitid, $remark, $trc, $cr_amt, $dr_amt, $job_code, $status){
        $productid  = (int)$productid;
        $updateby   = $_SESSION['userid'] ?? 'admin';
        $updatedate = date('Y-m-d H:i:s');

        $sql = "UPDATE product_master
            SET productname = ?,
                productcode = ?,
                categoryid = ?,
                sub_categoryid = ?,
                unitid = ?,
                remark = ?,
                trc = ?,
                cr_amt = ?,
                dr_amt = ?,
                job_code = ?,
                status = ?,
                updateby = ?,
                update_date = ?
            WHERE productid = ?";

        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) {
            throw new Exception(mysqli_error($this->link1));
        }
        mysqli_stmt_bind_param(
            $stmt, "ssiisssddsssi",
            $productname, $productcode, $categoryid, $sub_categoryid, $unitid,
            $remark, $trc, $cr_amt, $dr_amt, $job_code, $status, $updateby, $updatedate, $productid
        );

        if (mysqli_stmt_execute($stmt)) {
            return true;
        } else {
            throw new Exception(mysqli_stmt_error($stmt));
        }
    }

    public function deleteProduct($productid){
        $productid = (int)$productid;
        $sql = "DELETE FROM product_master WHERE productid = ?";

        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) {
            throw new Exception(mysqli_error($this->link1));
        }
        mysqli_stmt_bind_param($stmt, "i", $productid);

        if (mysqli_stmt_execute($stmt)) {
            return mysqli_stmt_affected_rows($stmt) > 0;
        } else {
            throw new Exception(mysqli_stmt_error($stmt));
        }
    }

    public function findById($productid){
        $productid = (int)$productid;
        $sql = "SELECT * FROM product_master WHERE productid = ? LIMIT 1";

        $stmt = mysqli_prepare($this->link1, $sql);
        if (!$stmt) {
            throw new Exception(mysqli_error($this->link1));
        }
        mysqli_stmt_bind_param($stmt, "i", $productid);
        mysqli_stmt_execute($stmt);
        $result = mysqli_stmt_get_result($stmt);

        if (mysqli_num_rows($result) > 0) {
            return mysqli_fetch_assoc($result);
        }
        return null;
    }
}