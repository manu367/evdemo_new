<?php
include "../../includes/config.php";
global $link1;

header('Content-Type: application/json');

$category_master = new CategoryMasterController($link1);

if (isset($_REQUEST['save_category'])) {
    $category_master->saveCategory($_REQUEST);
}
if (isset($_REQUEST['update_category'])) {
    $category_master->updateCategory($_REQUEST);
}
if (isset($_REQUEST['delete_category'])) {
    $category_master->deleteCategory($_REQUEST);
}
if (isset($_REQUEST['view_category'])) {
    $categoryid = intval(htmlspecialchars($_REQUEST['categoryid']));
    $category_master->viewCategory($categoryid);
}

/* ==========================================================
   CONTROLLER — validates input, talks to Service, sends JSON
   ========================================================== */
class CategoryMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1   = $link1;
        $this->service = new CategoryMasterService($link1);
    }

    public function saveCategory($request){
        $categoryname     = trim($request['mg_1_name'] ?? '');
        $categorycode     = trim($request['mg_1_category_code'] ?? '');
        $parent_categoryid = intval($request['parent_category'] ?? 0);
        $remark           = trim($request['remark'] ?? '');


        if ($categoryname === '') {
            header("location:../category_master.php?error=Category Name is required.");
            exit();
        }

        if ($parent_categoryid <= 0) {
            header("location:../category_master.php?error=Parent Category is required.");
            exit();
        }


        $result = $this->service->createCategory($categoryname, $categorycode, $parent_categoryid, $remark);

        if ($result['success']) {
            $msg = "Category added successfully.";
            header("location:../category_master.php?msg=$msg");exit();
        } else {
            $msg = $result['message'];
            header("location:../category_master.php?error=$msg");exit();
        }
    }

    public function updateCategory($request){
        $categoryid       = intval($request['uhcatdid'] ?? 0);
        $categoryname     = trim($request['umg_1_name'] ?? '');
        $categorycode     = trim($request['umg_1_category_code'] ?? '');
        $parent_categoryid = intval($request['uparent_category'] ?? 0);
        $remark           = trim($request['uremark'] ?? '');
        $status           = $request['ustatus_'] ?? 'A';

        if ($categoryid <= 0) {
            header("location:../category_master.php?error=Invalid Category ID.");
            exit();
        }
        if ($categoryname === '') {
            header("location:../category_master.php?error=Category Name is required.");
            exit();
        }
        if ($parent_categoryid <= 0) {
            header("location:../category_master.php?error=Parent Category is required.");
            exit();
        }

        $result = $this->service->modifyCategory($categoryid, $categoryname, $categorycode, $parent_categoryid, $remark, $status);

        if ($result['success']) {
            header('location:../category_master.php?msg=Category updated successfully.');exit();
        } else {
            $error = $result['message'];
            header("location:../category_master.php?error=$error");exit();
        }
    }

    public function deleteCategory($request){
        $categoryid = intval($request['categoryid'] ?? 0);

        if ($categoryid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Category ID."]);
            return;
        }

        $result = $this->service->removeCategory($categoryid);

        if ($result['success']) {
            echo json_encode(["status" => "success", "message" => "Category deleted successfully."]);
        } else {
            echo json_encode(["status" => "error", "message" => $result['message']]);
        }
    }

    public function viewCategory($categoryid){
        if ($categoryid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Category ID."]);
            return;
        }

        $category = $this->service->getCategory($categoryid);
        if ($category) {
            echo json_encode(["status" => "success", "data" => $category]);
        } else {
            echo json_encode(["status" => "error", "message" => "Category not found."]);
        }
    }
}

/* ==========================================================
   SERVICE — business rules sit here
   ========================================================== */
class CategoryMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo  = new CategoryMasterRepository($link1);
    }

    public function createCategory($categoryname, $categorycode, $parent_categoryid, $remark){
        var_dump("Sc");exit();
        if ($this->repo->categoryNameExists($categoryname, $parent_categoryid)) {
            return ["success" => false, "message" => "Category Name already exists under this Parent Category."];
        }


        $categoryid = $this->repo->insertCategory($categoryname, $categorycode, $parent_categoryid, $remark);

        if ($categoryid) {
            return ["success" => true, "categoryid" => $categoryid];
        }
        return ["success" => false, "message" => "Database insert failed."];
    }

    public function modifyCategory($categoryid, $categoryname, $categorycode, $parent_categoryid, $remark, $status){

        // if ($this->repo->categoryNameExists($categoryname, $parent_categoryid, $categoryid)) {
        //     return ["success" => false, "message" => "Category Name already exists under this Parent Category."];
        // }

        $ok = $this->repo->updateCategory($categoryid, $categoryname, $categorycode, $parent_categoryid, $remark, $status);

        return ["success" => $ok, "message" => $ok ? "" : "Database update failed."];
    }

    public function removeCategory($categoryid){
        // agar product_master ya kahi aur categoryid foreign key ki tarah use ho raha hai to yaha check laga sakte hain
        $ok = $this->repo->deleteCategory($categoryid);
        return ["success" => $ok, "message" => $ok ? "" : "Database delete failed, or category not found."];
    }

    public function getCategory($categoryid){
        return $this->repo->findById($categoryid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access
   ========================================================== */
class CategoryMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function categoryNameExists($categoryname, $parent_categoryid, $excludeId = null)
    {
        $categoryname      = mysqli_real_escape_string($this->link1, $categoryname);
        $parent_categoryid = (int)$parent_categoryid;

        $sql = "SELECT categoryid
            FROM sub_category_master
            WHERE categoryname = '$categoryname'
            AND parent_categoryid = $parent_categoryid";

        if ($excludeId != null) {
            $excludeId = (int)$excludeId;
            $sql .= " AND categoryid != $excludeId";
        }

        $sql .= " LIMIT 1";

        $result = mysqli_query($this->link1, $sql);

        if (!$result) {
            throw new Exception(mysqli_error($this->link1));
        }

        return mysqli_num_rows($result) > 0;
    }

    public function insertCategory($categoryname, $categorycode, $parent_categoryid, $remark)
    {
        $categoryname      = mysqli_real_escape_string($this->link1, $categoryname);
        $categorycode      = mysqli_real_escape_string($this->link1, $categorycode);
        $parent_categoryid = (int)$parent_categoryid;
        $remark            = mysqli_real_escape_string($this->link1, $remark);

        $updateby   = mysqli_real_escape_string($this->link1, $_SESSION['userid'] ?? 'admin');
        $updatedate = date('Y-m-d H:i:s');
        $status     = 'A';

        $sql = "INSERT INTO sub_category_master
            (
                categoryname,
                categorycode,
                parent_categoryid,
                remark,
                updateby,
                update_date,
                status
            )
            VALUES
            (
                '$categoryname',
                '$categorycode',
                $parent_categoryid,
                '$remark',
                '$updateby',
                '$updatedate',
                'A'
            )";

        if (mysqli_query($this->link1, $sql)) {
            return mysqli_insert_id($this->link1);
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function updateCategory($categoryid, $categoryname, $categorycode, $parent_categoryid, $remark, $status)
    {
        $categoryid         = (int)$categoryid;
        $parent_categoryid  = (int)$parent_categoryid;

        $categoryname = mysqli_real_escape_string($this->link1, $categoryname);
        $categorycode = mysqli_real_escape_string($this->link1, $categorycode);
        $remark       = mysqli_real_escape_string($this->link1, $remark);
        $status       = mysqli_real_escape_string($this->link1, $status);

        $updateby = mysqli_real_escape_string($this->link1, $_SESSION['userid'] ?? 'admin');
        $updatedate = date('Y-m-d H:i:s');

        $sql = "UPDATE sub_category_master
            SET categoryname = '$categoryname',
                categorycode = '$categorycode',
                parent_categoryid = $parent_categoryid,
                remark = '$remark',
                updateby = '$updateby',
                update_date = '$updatedate',
                status = '$status'
            WHERE categoryid = $categoryid";

        if (mysqli_query($this->link1, $sql)) {
            return true;
        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function deleteCategory($categoryid)
    {
        $categoryid = (int)$categoryid;

        $sql = "DELETE FROM sub_category_master
            WHERE categoryid = $categoryid";

        if (mysqli_query($this->link1, $sql)) {

            if (mysqli_affected_rows($this->link1) > 0) {
                return true;
            }

            return false;

        } else {
            throw new Exception(mysqli_error($this->link1));
        }
    }

    public function findById($categoryid)
    {
        $categoryid = (int)$categoryid;

        $sql = "SELECT
                categoryid,
                categoryname,
                categorycode,
                parent_categoryid,
                remark,
                updateby,
                status
            FROM sub_category_master
            WHERE categoryid = $categoryid
            LIMIT 1";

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