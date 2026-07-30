<?php
include "../includes/config.php";
global $link1;

error_reporting(E_ALL);
ini_set('display_errors', '0');
header('Content-Type: application/json');

$request = $_REQUEST;

function sendJsonError($draw, $message) {
    echo json_encode([
        "draw"            => intval($draw ?? 1),
        "recordsTotal"    => 0,
        "recordsFiltered" => 0,
        "data"            => [],
        "error"           => $message
    ]);
    exit;
}

/*---------------------------------------
| Column mapping — index => actual db column (safe ORDER BY ke liye)
----------------------------------------*/
$columns = [
    0 => "modelid",
    1 => "model",
    2 => "modelcode",
    3 => "modeltype",
    4 => "sap_hanacode",
    5 => "productid",
    6 => "productcode",
    7 => "warrantymonth",
    8 => "ro_type",
    9 => "status"
];

/*---------------------------------------
| Filters — escaped, direct concatenation nahi
| (purane code me $_REQUEST[make] bina quotes ke tha — PHP8 me fatal error deta)
----------------------------------------*/
$whereParts = [];

if (!empty($request['make'])) {
    $makeVal = mysqli_real_escape_string($link1, $request['make']);
    $whereParts[] = "make = '$makeVal'";
} else {
    $whereParts[] = "1=1";
}

$whereSql = implode(" AND ", $whereParts);

/*---------------------------------------
| Base Query
----------------------------------------*/
$sql = "SELECT modelid, model, modelcode, sap_hanacode, modeltype, productid,
               productcode, warrantymonth, ro_type, status, update_date
        FROM model_master
        WHERE $whereSql";

// note: purane code me ek $srch variable bana ke bhi kabhi use nahi hua tha,
// search sirf niche 'search value' se ho raha tha — wahi retain kiya hai
if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    $sql .= " AND (
        model LIKE '%$search%'
        OR modelcode LIKE '%$search%'
        OR sap_hanacode LIKE '%$search%'
    )";
}

/*---------------------------------------
| recordsTotal — bina search filter ke total count
----------------------------------------*/
$totalQuery = mysqli_query($link1, "
    SELECT COUNT(*) total
    FROM model_master
    WHERE $whereSql
");
if (!$totalQuery) {
    sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
}
$totalData = mysqli_fetch_assoc($totalQuery)['total'];

/*---------------------------------------
| recordsFiltered — subquery se, safe tareeka
----------------------------------------*/
$countFilter = mysqli_query($link1, "SELECT COUNT(*) total FROM ($sql) AS filtered_rows");
if (!$countFilter) {
    sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
}
$totalFiltered = mysqli_fetch_assoc($countFilter)['total'];

/*---------------------------------------
| Order By — safe, index validate karke
----------------------------------------*/
$orderColumnIndex = isset($request['order'][0]['column']) ? (int)$request['order'][0]['column'] : 0;
$orderColumn = $columns[$orderColumnIndex] ?? "modelid";
$orderDir = (isset($request['order'][0]['dir']) && $request['order'][0]['dir'] == "desc") ? "DESC" : "ASC";

$sql .= " ORDER BY $orderColumn $orderDir";

/*---------------------------------------
| Pagination — safe int cast + "Show All" (-1) handle
----------------------------------------*/
$start  = isset($request['start'])  ? (int)$request['start']  : 0;
$length = isset($request['length']) ? (int)$request['length'] : 10;

if ($length == -1) {
    // "Show all" — LIMIT skip karo
} else {
    if ($start < 0) $start = 0;
    if ($length <= 0) $length = 10;
    $sql .= " LIMIT $start, $length";
}

$result = mysqli_query($link1, $sql);
if (!$result) {
    sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
}

/*---------------------------------------
| Status badge helper — Tailwind pill
| (purana code raw 'status' value seedha bhej raha tha, ab styled badge)
----------------------------------------*/
function getStatusBadge($statusVal) {
    $isActive = ($statusVal == '1' || strtolower((string)$statusVal) == 'active');

    if ($isActive) {
        return '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-green-50 dark:bg-green-950/40 text-green-600 dark:text-green-400"><span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Active</span>';
    }
    return '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-neutral-100 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400"><span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Inactive</span>';
}

/*---------------------------------------
| Icon button helper
----------------------------------------*/
function iconButton($href, $iconClass, $title, $hoverColor = 'blue', $target = '') {
    $targetAttr = $target ? ' target="'.$target.'"' : '';
    return '<div class="flex items-center justify-center">
        <a href="'.$href.'"'.$targetAttr.'
           class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center text-neutral-500 hover:bg-'.$hoverColor.'-50 hover:text-'.$hoverColor.'-600 hover:border-transparent"
           title="'.htmlspecialchars($title).'">
            <i class="'.$iconClass.'"></i>
        </a>
    </div>';
}

$data = [];
$sr = $start + 1;

while ($row = mysqli_fetch_assoc($result)) {

    $modelId = $row['modelid'];

    // purane code me 'productname' bina quotes ke pass ho raha tha (undefined constant error PHP8 me)
    $productType = getProductId($link1, $row['modeltype'], 'productname');
    $productCategory = getCategory($link1, $row['productid'], 'productname');
    $roName = getAnything($link1, "roname", "rotype_master", "id", $row['ro_type']);

    $updated = '—';
    if (!empty($row['update_date'])) {
        $d = date('d M Y', strtotime($row['update_date']));
        $t = date('H:i:s', strtotime($row['update_date']));
        $updated = '<div>'.$d.'</div><div class="text-[11px] text-neutral-400 mt-px">'.$t.'</div>';
    }

    $viewCol = '<div class="flex items-center gap-1.5">
        <button onclick="openAddPartModal(this); updatemodemaster('.$row['modelid'].');" data-target="editModalOverlay" class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 hover:border-transparent" title="Edit City" onclick="openCityEditModal('.$cityId.');">
            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M12 20h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
        </button>
    </div>';

    $nestedData = [];
    $nestedData[] = $sr++;
    $nestedData[] = htmlspecialchars($row['model'] ?? '');
    $nestedData[] = htmlspecialchars($row['modelcode'] ?? '');
    $nestedData[] = htmlspecialchars($productType ?? '');
    $nestedData[] = htmlspecialchars($row['sap_hanacode'] ?? '');
    $nestedData[] = htmlspecialchars($productCategory ?? '');
    $nestedData[] = htmlspecialchars($row['productcode'] ?? '');
    $nestedData[] = htmlspecialchars($row['warrantymonth'] ?? '');
    $nestedData[] = htmlspecialchars($roName ?? '');
    $nestedData[] = $updated;
    $nestedData[] = getStatusBadge($row['status']==='A'?1:2);
    $nestedData[] = $viewCol;

    $data[] = $nestedData;
}

echo json_encode([
    "draw"            => intval($request['draw'] ?? 1),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
]);