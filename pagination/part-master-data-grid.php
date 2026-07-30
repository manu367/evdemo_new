<?php
include "../includes/config.php";
global $link1;


if(isset($_REQUEST['productchange'])){
    header("content-type:application/json");
    $productid=$_REQUEST['productid'];
    $sql="SELECT modelid,model FROM `model_master` WHERE productid=$productid";
    $result=mysqli_query($link1,$sql);
    $data=[];
    while($row=mysqli_fetch_assoc($result)){
        $data[]=$row;
    }
    echo json_encode($data);exit();
    exit();
}

if (isset($_REQUEST['partcodecheck'])) {
    $partcode = mysqli_real_escape_string($link1, $_REQUEST['partcode']);

    $sql = "SELECT 1 FROM part_master WHERE partcode Like '%$partcode%'";
    $result = mysqli_query($link1, $sql);

    if (mysqli_num_rows($result) > 0) {
        echo json_encode(["status"=>false,"msg"=>"Part code already exists"]);
    } else {
        echo json_encode(["status"=>true,"msg"=>"Unique part code is valid"]);
    }
    exit;
}


$request = $_REQUEST;

/*---------------------------------------
| DataTable Column Mapping
----------------------------------------*/
$columns = [
    0 => "pm.partid",   // S.No / row - not really sortable but kept for index safety
    1 => "pm.partid",   // Part ID
    2 => "prm.productname", // Product / Model
    3 => "pm.partcode",
    4 => "pm.partname",
    5 => "un.unitname",
    6 => "pt.parttype",
    7 => "pc.part_name",   // category
    8 => "pm.in_returnable",
    9 => "pm.status",
    10 => "pm.update_date"
];


$countQuery = mysqli_query($link1, "SELECT COUNT(*) total FROM part_master pm");
$countRow   = mysqli_fetch_assoc($countQuery);
$totalData  = $countRow['total'];

/*---------------------------------------
| Base Query
----------------------------------------*/
$sql = "
SELECT
    pm.partid,
    pm.partcode,
    pm.partname,
    pm.unitid,
    pm.productid,
    pm.modelid,
    pm.type,
    pm.part_category,
    pm.in_returnable,
    pm.out_returnable,
    pm.status,
    pm.update_date,
    pm.updateby,
    prm.productname,
    md.model,
    un.unitname,
    pt.parttype,
    pc.part_name AS category_name
FROM part_master pm
LEFT JOIN product_master prm ON prm.productid = pm.productid
LEFT JOIN model_master md ON md.modelid = pm.modelid
LEFT JOIN unit_master un ON un.unitid = pm.unitid
LEFT JOIN part_type_master pt ON pt.typeid = pm.type
LEFT JOIN part_category pc ON pc.part_id = pm.part_category
WHERE 1

";


if (!empty($_REQUEST['product'])) {
    $product = (int)$_REQUEST['product'];
    $sql .= " AND pm.productid='$product'";
}

if (!empty($_REQUEST['type'])) {
    $type = (int)$_REQUEST['type'];
    $sql .= " AND pm.type='$type'";
}

if (!empty($_REQUEST['category'])) {
    $category = (int)$_REQUEST['category'];
    $sql .= " AND pm.part_category='$category'";
}

if (!empty($_REQUEST['status'])) {
    $status = mysqli_real_escape_string($link1, $_REQUEST['status']);
    $sql .= " AND pm.status='$status'";
}


if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    $sql .= " AND (
        pm.partcode LIKE '%$search%'
        OR pm.partname LIKE '%$search%'
        OR md.model LIKE '%$search%'
        OR prm.productname LIKE '%$search%'
    )";
}

/*---------------------------------------
| Filtered Count
----------------------------------------*/
$countFilter   = mysqli_query($link1, $sql);
$totalFiltered = mysqli_num_rows($countFilter);

/*---------------------------------------
| Order By
----------------------------------------*/
$orderColumnIndex = isset($request['order'][0]['column']) ? (int)$request['order'][0]['column'] : 1;

$orderColumn = $columns[$orderColumnIndex] ?? "pm.partid";

$orderDir = (isset($request['order'][0]['dir']) && $request['order'][0]['dir'] == "desc") ? "DESC" : "ASC";

$sql .= " ORDER BY $orderColumn $orderDir";


$start  = isset($request['start'])  ? (int)$request['start']  : 0;
$length = isset($request['length']) ? (int)$request['length'] : 10;

$sql .= " LIMIT $start,$length";

$result = mysqli_query($link1, $sql) or die(mysqli_error($link1));
$data = [];
$sr = $start + 1;

while ($row = mysqli_fetch_assoc($result)) {

    if ($row['status'] == 'A') {
        $status = '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-green-50 dark:bg-green-950/40 text-green-600 dark:text-green-400"><span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Active</span>';
    } else {
        $status = '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-neutral-100 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400"><span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Inactive</span>';
    }

    $typeIcons = [
        'SPARES'      => '<svg viewBox="0 0 24 24" fill="none" class="w-[13px] h-[13px]"><path d="M14.7 6.3a4 4 0 00-5.4 5.4l-6 6 2 2 6-6a4 4 0 005.4-5.4l-2.2 2.2-2-2 2.2-2.2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>',
        'Finish Good' => '<svg viewBox="0 0 24 24" fill="none" class="w-[13px] h-[13px]"><rect x="4" y="7" width="16" height="13" rx="1.5" stroke="currentColor" stroke-width="1.6"/><path d="M9 7V5a3 3 0 016 0v2" stroke="currentColor" stroke-width="1.6"/></svg>',
        'Smart Pack'  => '<svg viewBox="0 0 24 24" fill="none" class="w-[13px] h-[13px]"><rect x="7" y="2" width="10" height="18" rx="2" stroke="currentColor" stroke-width="1.6"/><path d="M10 6h4" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>',
    ];
    $typeName = $row['parttype'] ?? '—';
    $typeIcon = $typeIcons[$typeName] ?? '';
    $typeTag = '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-[7px] text-[11px] font-bold border border-neutral-200 dark:border-neutral-700 text-neutral-600 dark:text-neutral-300 whitespace-nowrap">'.$typeIcon.htmlspecialchars($typeName).'</span>';

    $categoryHue = ['ABS'=>'blue','Plastic Part'=>'green','Electrical Part'=>'pink','Metal Part'=>'amber','Rubber Part'=>'teal','Accessories'=>'orange'];
    $catName = $row['category_name'];
    if (!$catName) {
        $categoryBadge = '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-[7px] text-[11px] font-bold border border-neutral-200 dark:border-neutral-700 text-neutral-400 whitespace-nowrap">— Unassigned</span>';
    } else {
        $hue = $categoryHue[$catName] ?? 'blue';
        $categoryBadge = '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-'.$hue.'-50 dark:bg-'.$hue.'-950/40 text-'.$hue.'-600 dark:text-'.$hue.'-400"><span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>'.htmlspecialchars($catName).'</span>';
    }

    $inW  = ($row['in_returnable'] == 'Y') ? 'Returnable' : 'Non-Returnable';
    $outW = ($row['out_returnable'] == 'Y') ? 'Returnable' : 'Non-Returnable';
    $warranty = '<div class="flex flex-col gap-0.5 text-[11px] [&>span]:text-neutral-500 dark:[&>span]:text-neutral-400 [&_b]:text-neutral-900 dark:[&_b]:text-white [&_b]:font-bold"><span>IN &nbsp;<b>'.$inW.'</b></span><span>OUT <b>'.$outW.'</b></span></div>';

    $updated = '—';
    if (!empty($row['update_date'])) {
        $d = date('d M Y', strtotime($row['update_date']));
        $t = date('H:i:s', strtotime($row['update_date']));
        $updated = '<div>'.$d.'</div><div class="text-[11px] text-neutral-400 mt-px">'.$t.'</div>';
        if (!empty($row['updateby'])) {
            $updated .= '<div class="text-[11px] text-neutral-400 mt-px">by '.htmlspecialchars($row['updateby']).'</div>';
        }
    }

    $action = '
    <div class="flex items-center gap-1.5">
        <button onclick="openAddPartModal(this); updatepartmaster('.$row['partid'].');" data-target="editModalOverlay" class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 hover:border-transparent" title="View / Edit Part" data-target="editModalOverlay" onclick="openDetailModal(this,'.$row['partid'].', \'edit\');openAddPartModal(this);">
            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="12" cy="12" r="3" stroke="currentColor" stroke-width="1.7"/></svg>
        </button>
        <a href="product_mapping.php?partid='.$row['partid'].'" class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-violet-50 dark:hover:bg-violet-950/40 hover:text-violet-600 dark:hover:text-violet-400 hover:border-transparent" title="Product Mapping">
            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M9 3H5a2 2 0 00-2 2v4M15 3h4a2 2 0 012 2v4M9 21H5a2 2 0 01-2-2v-4M15 21h4a2 2 0 002-2v-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </a>
    </div>';

    $nestedData = [];
    $nestedData[] = $sr++;
    $nestedData[] = $row['partid'];
    $nestedData[] = '<div class="font-bold">'.htmlspecialchars($row['productname'] ?? '—').'</div><div class="text-[11px] text-neutral-400 mt-px">'.htmlspecialchars($row['model'] ?? '').'</div>';
    $nestedData[] = htmlspecialchars($row['partcode']);
    $nestedData[] = htmlspecialchars($row['partname']);
    $nestedData[] = htmlspecialchars($row['unitname'] ?? '—');
    $nestedData[] = $typeTag;
    $nestedData[] = $categoryBadge;
    $nestedData[] = $warranty;
    $nestedData[] = $status;
    $nestedData[] = $updated;
    $nestedData[] = $action;

    $data[] = $nestedData;
}

/*---------------------------------------
| JSON Response
----------------------------------------*/
echo json_encode([
    "draw"            => intval($request['draw'] ?? '1'),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
]);