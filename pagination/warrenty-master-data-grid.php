<?php
include "../includes/config.php";
global $link1;

$request = $_REQUEST;

$columns = [
    0 => "id",
    1 => "warranty_month",
    2 => "mg5_sapcode",
    3 => "status",
    4 => "updatedtime"
];


$countQuery = mysqli_query($link1,"SELECT COUNT(*) total FROM warranty_month_master");
$countRow   = mysqli_fetch_assoc($countQuery);
$totalData  = $countRow['total'];

/*---------------------------------------
| Base Query
----------------------------------------*/
$sql = "SELECT *
        FROM warranty_month_master
        WHERE 1";

if(!empty($_REQUEST['status'])){
    $status = mysqli_real_escape_string($link1,$_REQUEST['status']);

    if($status=='A'){
        $sql .= " AND status='A'";
    }else{
        $sql .= " AND status!='A'";
    }
}

/*---------------------------------------
| Search
----------------------------------------*/
if(!empty($request['search']['value'])){

    $search=mysqli_real_escape_string($link1,$request['search']['value']);

    $sql.=" AND (
            warranty_month LIKE '%$search%'
            OR mg5_sapcode LIKE '%$search%'
        )";
}

/*---------------------------------------
| Filter Count
----------------------------------------*/
$countSql      = str_replace("SELECT *","SELECT COUNT(*) total",$sql);
$countFilter   = mysqli_query($link1,$countSql);
$totalFiltered = mysqli_fetch_assoc($countFilter)['total'];

/*---------------------------------------
| Order
----------------------------------------*/
$orderColumnIndex = isset($request['order'][0]['column']) ? (int)$request['order'][0]['column'] : 0;
$orderColumn = $columns[$orderColumnIndex] ?? "id";
$orderDir = (isset($request['order'][0]['dir']) && $request['order'][0]['dir']=="desc") ? "DESC" : "ASC";

$sql .= " ORDER BY $orderColumn $orderDir";

/*---------------------------------------
| Pagination
----------------------------------------*/
$start  = isset($request['start']) ? (int)$request['start'] : 0;
$length = isset($request['length']) ? (int)$request['length'] : 10;

$sql .= " LIMIT $start,$length";

$result = mysqli_query($link1,$sql);

$data = [];
$sr = $start + 1;

while($row=mysqli_fetch_assoc($result)){

    /* Status */

    if($row['status']=='A'){
        $status='<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-green-50 dark:bg-green-950/40 text-green-600 dark:text-green-400">
        <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Active</span>';
    }else{
        $status='<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-neutral-100 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400">
        <span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Inactive</span>';
    }

    /* Updated */

    $updated='—';

    if(!empty($row['updatedtime'])){

        $updated='<div>'.date("d M Y",strtotime($row['updatedtime'])).'</div>
                  <div class="text-[11px] text-neutral-400 mt-px">'
            .date("H:i:s",strtotime($row['updatedtime'])).
            '</div>';
    }

    /* Action */

    $action='
    <div class="flex items-center gap-1.5">

        <button  onclick="openAddPartModal(this); updatewarrenty_master('.$row['id'].');" data-target="editModalOverlay"
            class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 hover:border-transparent"
            title="Edit Warranty"
            onclick="openAddPartModal(this)" data-target="editModalOverlay">

            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]">
                <path d="M12 20h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                <path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
            </svg>

        </button>

    </div>';

    $nestedData=[];

    $nestedData[]=$sr++;
    $nestedData[]=$row['warranty_month'];   // MG-5 Description
    $nestedData[]=$row['mg5_sapcode'];      // MG-5 Code
    $nestedData[]=$status;
    $nestedData[]=$updated;
    $nestedData[]=$action;

    $data[]=$nestedData;
}

echo json_encode([
    "draw"=>intval($request['draw'] ?? 1),
    "recordsTotal"=>intval($totalData),
    "recordsFiltered"=>intval($totalFiltered),
    "data"=>$data
]);