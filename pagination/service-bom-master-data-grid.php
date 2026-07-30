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
| Status master (label lookup)
----------------------------------------*/
$arrstatus = getFullStatusbom("", $link1);

/*---------------------------------------
| Column mapping — index => actual db column (safe ORDER BY ke liye)
----------------------------------------*/
$columns = [
    0 => "bm.bomid",
    1 => "bm.bom_modelname",
    2 => "bm.bom_modelcode",
    3 => "bm.status"
];

/*---------------------------------------
| Filters — escaped, direct concatenation nahi
----------------------------------------*/
$whereParts = [];

if (!empty($_REQUEST['status'])) {
    $statusVal = mysqli_real_escape_string($link1, $_REQUEST['status']);
    $whereParts[] = "bm.status = '$statusVal'";
} else {
    $whereParts[] = "1=1";
}

if (!empty($_REQUEST['bom_model'])) {
    $bomModelVal = mysqli_real_escape_string($link1, $_REQUEST['bom_model']);
    $whereParts[] = "bm.bom_modelcode = '$bomModelVal'";
} else {
    $whereParts[] = "1=1";
}

// type = 'EV' fixed filter (purane code se retain)
$whereParts[] = "bm.type = 'EV'";

$whereSql = implode(" AND ", $whereParts);

/*---------------------------------------
| Base Query
----------------------------------------*/
$sql = "SELECT bm.bomid, bm.bom_modelname, bm.bom_modelcode, bm.status
        FROM bom_master bm
        WHERE $whereSql";

if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    $sql .= " AND (
        bm.bom_modelname LIKE '%$search%'
        OR bm.bom_modelcode LIKE '%$search%'
        OR bm.bom_partcode LIKE '%$search%'
        OR bm.status LIKE '%$search%'
    )";
}

$sql .= " GROUP BY bm.bomid";

/*---------------------------------------
| recordsTotal — bina search filter ke total count
----------------------------------------*/
$totalQuery = mysqli_query($link1, "
    SELECT COUNT(DISTINCT bm.bomid) total
    FROM bom_master bm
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
$orderColumn = $columns[$orderColumnIndex] ?? "bm.bomid";
$orderDir = (isset($request['order'][0]['dir']) && $request['order'][0]['dir'] == "desc") ? "DESC" : "ASC";

$sql .= " ORDER BY $orderColumn $orderDir";

/*---------------------------------------
| Pagination — start/length ko safely int cast karke
| length = -1 (DataTables "Show All") ka bhi handle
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
----------------------------------------*/
function getStatusBadge($statusCode, $arrstatus) {
    $label = $arrstatus[$statusCode] ?? 'Unknown';

    // apne actual status codes ke hisaab se color adjust kar lena
    $colorMap = [
        1 => 'green',   // Active / Approved
        2 => 'amber',   // Pending
        3 => 'blue',    // In Approval
        4 => 'red',     // Rejected
    ];
    $color = $colorMap[$statusCode] ?? 'neutral';

    return '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-'.$color.'-50 dark:bg-'.$color.'-950/40 text-'.$color.'-600 dark:text-'.$color.'-400">'
        . '<span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>'
        . htmlspecialchars($label)
        . '</span>';
}

/*---------------------------------------
| Icon button helper — Edit/Delete jaisa consistent box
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

    $bomId = $row['bomid'];
    $statusVal = $_REQUEST['status'] ?? '';
    $bomModelVal = $_REQUEST['bom_model'] ?? '';

    /*---------------------------------------
    | View icon
    ----------------------------------------*/
    $viewCol = iconButton(
        'evview_bom.php?id='.base64_encode($bomId).'&status='.urlencode($statusVal).'&bom_model='.urlencode($bomModelVal),
        'fa fa-eye fa-lg',
        'View BOM details',
        'amber'
    );

    /*---------------------------------------
    | Action taken (approval status badge)
    ----------------------------------------*/
    $actionTaken = getAnyDetails($bomId, "action_taken", "ref_no", "approval_activity", $link1);
    $actionCol = getStatusBadge($actionTaken, $arrstatus);

    /*---------------------------------------
    | Print button
    ----------------------------------------*/
    $printCol = iconButton(
        'bom_print.php?id='.base64_encode($bomId).'&status='.urlencode($statusVal).'&bom_model='.urlencode($bomModelVal),
        'fa fa-print fa-lg',
        'Print',
        'blue',
        '_blank'
    );

    $nestedData = [];
    $nestedData[] = $sr++;
    $nestedData[] = htmlspecialchars($row['bom_modelname'] ?? '');
    $nestedData[] = htmlspecialchars($row['bom_modelcode'] ?? '');
    $nestedData[] = getStatusBadge($row['status'], $arrstatus);
    $nestedData[] = $viewCol;
    $nestedData[] = $actionCol;
    $nestedData[] = $printCol;

    $data[] = $nestedData;
}

echo json_encode([
    "draw"            => intval($request['draw'] ?? 1),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
]);