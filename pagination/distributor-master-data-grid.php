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
    0 => "distributorid",
    1 => "distributorcode",
    2 => "distributorname",
    3 => "sap_hanacode",
    4 => "sale_segment",
    5 => "stateid",
    6 => "mobile"
];

/*---------------------------------------
| Base Query
----------------------------------------*/
$sql = "SELECT distributorid, distributorcode, distributorname, sap_hanacode,
               sale_segment, stateid, mobile
        FROM distributor_master
        WHERE 1=1";

if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    $sql .= " AND (
        distributorname LIKE '%$search%'
        OR distributorcode LIKE '%$search%'
        OR sap_hanacode LIKE '%$search%'
    )";
}

/*---------------------------------------
| recordsTotal — bina search filter ke total count
----------------------------------------*/
$totalQuery = mysqli_query($link1, "SELECT COUNT(*) total FROM distributor_master WHERE 1=1");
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
$orderColumn = $columns[$orderColumnIndex] ?? "distributorid";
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
| Icon button helper
----------------------------------------*/
function iconButton($href, $iconClass, $title, $hoverColor = 'blue') {
    return '<div class="flex items-center justify-center">
        <a href="'.$href.'"
           class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center text-neutral-500 hover:bg-'.$hoverColor.'-50 hover:text-'.$hoverColor.'-600 hover:border-transparent"
           title="'.htmlspecialchars($title).'">
            <i class="'.$iconClass.'"></i>
        </a>
    </div>';
}

$data = [];
$sr = $start + 1;

while ($row = mysqli_fetch_assoc($result)) {

    $distributorId = $row['distributorid'];

    // purane code me "state" bina quotes ke pass ho raha tha — fix kiya
    $stateName = getStateId($link1, $row['stateid'], 'state');

    $editCol = '<div class="flex items-center gap-1.5">
        <button onclick="openAddPartModal(this); updateDistributorMaster('.$row['distributorid'].');" data-target="editModalOverlay" class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 hover:border-transparent" title="Edit City" onclick="openCityEditModal('.$cityId.');">
            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M12 20h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
        </button>
    </div>';

    $graceCol = iconButton(
        'gracedistributor.php?id='.urlencode($distributorId),
        'fa fa-clock-o fa-lg',
        'Grace',
        'amber'
    );

    $nestedData = [];
    $nestedData[] = $sr++;
    $nestedData[] = htmlspecialchars($row['distributorcode'] ?? '');
    $nestedData[] = htmlspecialchars($row['distributorname'] ?? '');
    $nestedData[] = htmlspecialchars($row['sap_hanacode'] ?? '');
    $nestedData[] = htmlspecialchars($row['sale_segment'] ?? '');
    $nestedData[] = htmlspecialchars($stateName ?? '');
    $nestedData[] = htmlspecialchars($row['mobile'] ?? '');
    $nestedData[] = $editCol;
    $nestedData[] = $graceCol;

    $data[] = $nestedData;
}

echo json_encode([
    "draw"            => intval($request['draw'] ?? 1),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
]);