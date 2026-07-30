<?php
include "../../includes/config.php";
global $link1;
$fun_id = array("u"=>array(), "a"=>array(11));
if(!access_check_v3($link1, $fun_id, $_SESSION["userid"], $_SESSION["utype"])){
    exit;
}

header('Content-Type: application/json');

$bom_master = new BomMasterController($link1);

if (isset($_REQUEST['save_bom'])) {
    $bom_master->saveBom($_REQUEST);
}
if (isset($_REQUEST['check_duplicate'])) {
    $bom_master->checkDuplicate($_REQUEST['modelcode'] ?? '');
}
if (isset($_REQUEST['get_parts'])) {
    $bom_master->getPartsByRotype($_REQUEST['rotypeid'] ?? '');
}

/* ==========================================================
   CONTROLLER — validates & parses input, talks to Service, sends JSON
   ========================================================== */
class BomMasterController {
    private $link1;
    private $service;

    function __construct($link1){
        $this->link1   = $link1;
        $this->service = new BomMasterService($link1);
    }

    public function saveBom($request){
        $modelcode = trim($request['bom_model'] ?? '');
        $modelname = trim($request['bom_modelname'] ?? '');

        $part_involve       = $request['part_involve'] ?? [];
        $bom_part            = $request['bom_part'] ?? [];
        $bom_descp            = $request['bom_descp'] ?? [];
        $bom_qty              = $request['bom_qty'] ?? [];
        $conversion_factor   = $request['conversion_factor'] ?? [];

        if ($modelcode === '') {
            echo json_encode(["status" => "error", "message" => "Please select a BOM Model."]);
            return;
        }

        // build clean row list — skip rows where part wasn't selected
        $rows = [];
        foreach ($bom_part as $index => $partcode) {
            $partcode = trim($partcode);
            if ($partcode === '') continue;

            $rows[] = [
                'part_involve'      => $part_involve[$index] ?? '',
                'partcode'          => $partcode,
                'qty'               => $bom_qty[$index] ?? 0,
                'conversion_factor' => ($conversion_factor[$index] ?? '') !== '' ? $conversion_factor[$index] : 1,
            ];
        }

        if (empty($rows)) {
            echo json_encode(["status" => "error", "message" => "Please add at least one BOM part."]);
            return;
        }


        $result = $this->service->createBom($modelcode, $modelname, $rows, $_SESSION['userid'] ?? 'admin');
        if($result['status']==='success'){
            $msg=$result['message'];
            header("location:../addbom.php?msg=$msg");
            exit();
        }else{
            header('location:../addbom.php?error=Not Saved , Please Try again later');
            exit();
        }
    }

    public function checkDuplicate($modelcode){
        $modelcode = trim($modelcode);
        if ($modelcode === '') {
            echo json_encode(["exists" => false]);
            return;
        }
        $exists = $this->service->isBomActiveForModel($modelcode);
        echo json_encode(["exists" => $exists]);
    }

    public function getPartsByRotype($rotypeid){
        $rotypeid = intval($rotypeid);

        if ($rotypeid <= 0) {
            echo json_encode(["status" => "error", "message" => "Invalid Part Involve.", "data" => []]);
            return;
        }
        $parts = $this->service->getPartsForRotype($rotypeid);
        echo json_encode(["status" => "success", "data" => $parts]);
    }
}

/* ==========================================================
   SERVICE — business rules
   ========================================================== */
class BomMasterService {
    private $link1;
    private $repo;

    function __construct($link1){
        $this->link1 = $link1;
        $this->repo  = new BomMasterRepository($link1);
    }

    public function isBomActiveForModel($modelcode){
        return $this->repo->activeBomExists($modelcode);
    }

    public function createBom($modelcode, $modelname, $rows, $userid){
        if ($this->repo->activeBomExists($modelcode)) {
            return ["status" => "error", "message" => "BOM is already active for this Model."];
        }

        $bomid = $this->repo->getNextBomId();

        $today = date('Y-m-d');

        foreach ($rows as $row) {
            $this->repo->insertBomRow([
                'bomid'              => $bomid,
                'bom_modelcode'      => $modelcode,
                'bom_modelname'      => $modelname,
                'bom_partcode'       => $row['partcode'],
                'bom_qty'            => $row['qty'],
                'bom_unit'           => $row['unit'] ?? '',
                'purchase_unit'      => $row['unit'] ?? '',
                'conversion_factor'  => $row['conversion_factor'],
                'part_involve'       => $row['part_involve'],
                'createdate'         => $today,
                'createby'           => $userid,
            ]);
        }

        return ["status" => "success", "message" => "You have successfully created EV BOM for $modelname."];
    }

    public function getPartsForRotype($rotypeid){
        return $this->repo->findPartsByRotype($rotypeid);
    }
}

/* ==========================================================
   REPOSITORY — raw DB access
   ========================================================== */
class BomMasterRepository {
    private $link1;

    function __construct($link1){
        $this->link1 = $link1;
    }

    public function activeBomExists($modelcode){
        $modelcode = mysqli_real_escape_string($this->link1, $modelcode);
        $sql = "SELECT id FROM bom_master WHERE bom_modelcode = '$modelcode' AND status = '1' AND type = 'EV' LIMIT 1";
        $result = mysqli_query($this->link1, $sql);
        if (!$result) { throw new Exception(mysqli_error($this->link1)); }
        return mysqli_num_rows($result) > 0;
    }

    public function getNextBomId(){
        $result = mysqli_query($this->link1, "SELECT MAX(bomid) AS maxid FROM bom_master");
        if (!$result) { throw new Exception(mysqli_error($this->link1)); }
        $row = mysqli_fetch_assoc($result);
        return intval($row['maxid']) + 1;
    }

    public function insertBomRow($d){
        foreach ($d as $key => $value) {
            $d[$key] = mysqli_real_escape_string($this->link1, $value);
        }

        $sql = "INSERT INTO bom_master SET
                    bomid              = '{$d['bomid']}',
                    bom_modelcode      = '{$d['bom_modelcode']}',
                    bom_modelname      = '{$d['bom_modelname']}',
                    bom_partcode       = '{$d['bom_partcode']}',
                    bom_qty            = '{$d['bom_qty']}',
                    bom_unit           = '{$d['bom_unit']}',
                    purchase_unit      = '{$d['purchase_unit']}',
                    conversion_factor  = '{$d['conversion_factor']}',
                    packing_level      = '0',
                    status             = '3',
                    createdate         = '{$d['createdate']}',
                    createby           = '{$d['createby']}',
                    type               = 'EV',
                    part_involve       = '{$d['part_involve']}'";


        if (!mysqli_query($this->link1, $sql)) {
            throw new Exception(mysqli_error($this->link1));
        }
        return true;
    }

    /**
     * Parts filtered by "part involve" (ro_type on part_master),
     * mirrors legacy getpartdata()/getAzaxFields.php lookup.
     */
    public function findPartsByRotype($rotypeid){
        $rotypeid = (int)$rotypeid;
        $sql = "SELECT partcode, partname,serialized_type, sap_hanacode 
                FROM part_master
                WHERE status = 'A' AND part_group = $rotypeid
                ORDER BY partname";

        $result = mysqli_query($this->link1, $sql);
        if (!$result) { throw new Exception(mysqli_error($this->link1)); }

        $parts = [];
        while ($row = mysqli_fetch_assoc($result)) {
            $parts[] = [
                'partcode' => $row['partcode'],
                'partname' => $row['partname'],
                'unit'     => 'PCS', // legacy hardcoded PCS for both bom_unit & purchase_unit
            ];
        }
        return $parts;
    }
}