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
    0 => "id",
    1 => "channel_code",
    2 => "channel_name",
    3 => "status"
];

/*---------------------------------------
| Base Query
----------------------------------------*/
$sql = "SELECT id, channel_code, channel_name, status,update_time
        FROM channel_master
        WHERE 1=1";

if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    $sql .= " AND channel_code LIKE '%$search%'";
}

/*---------------------------------------
| recordsTotal — bina search filter ke total count
----------------------------------------*/
$totalQuery = mysqli_query($link1, "SELECT COUNT(*) total FROM channel_master WHERE 1=1");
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
$orderColumn = $columns[$orderColumnIndex] ?? "id";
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
| Status badge as clickable toggle
| purane code me status hi click karke activeChannel.php se toggle hota tha —
| wahi behavior retain, but ab confirm() JS-side widget me lagega (grid isse
| ek data-attribute + onclick de raha hai)
----------------------------------------*/
function getStatusToggle($id, $statusVal) {
    $isActive = ($statusVal == '1' || strtolower((string)$statusVal) == 'active');
    $label = $isActive ? 'Active' : 'Inactive';
    $color = $isActive ? 'green' : 'neutral';

    $safeStatus = htmlspecialchars((string)$statusVal, ENT_QUOTES);

    return '<a href="javascript:void(0);" onclick="confirmDel(\'activeChannel.php?a='.intval($id).'&status='.$safeStatus.'\')"
        class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-'.$color.'-50 dark:bg-'.$color.'-950/40 text-'.$color.'-600 dark:text-'.$color.'-400 cursor-pointer hover:opacity-80">'
        . '<span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>'
        . $label
        . '</a>';
}

$data = [];
$sr = $start + 1;

while ($row = mysqli_fetch_assoc($result)) {

    $nestedData = [];
    $nestedData[] = $sr++;
    $nestedData[] = htmlspecialchars($row['channel_code'] ?? '');
    $nestedData[] = htmlspecialchars($row['channel_name'] ?? '');
    $nestedData[] = getStatusToggle($row['id'], $row['status']);
    $nestedData[] = $row['update_time']??'-';

    $data[] = $nestedData;
}

echo json_encode([
    "draw"            => intval($request['draw'] ?? 1),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
]);