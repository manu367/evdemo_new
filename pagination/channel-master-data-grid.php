<?php
include "../includes/config.php";
global $link1;

error_reporting(E_ALL);
ini_set('display_errors', '0');
header('Content-Type: application/json');

$request = $_REQUEST;

$pid = $_REQUEST['pid'] ?? '';
$hid = $_REQUEST['hid'] ?? '';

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
| Column mapping — matches cm.*, sm.state, con.countryname
----------------------------------------*/
$columns = [
    0 => "cm.cityid",
    1 => "cm.city",
    2 => "cm.response_tat",
    3 => "cm.resolution_tat",
    4 => "cm.transit_tat",
    5 => "cm.pincode",
    6 => "sm.state",
    7 => "con.countryname",
    8 => "cm.zone"
];

$countQuery = mysqli_query($link1, "
    SELECT COUNT(*) total
    FROM `city_master` cm
    LEFT JOIN state_master sm ON cm.stateid = sm.stateid
    LEFT JOIN country_master con ON cm.countryid = con.countryid
    where con.countryid=1
");
if (!$countQuery) {
    sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
}
$countRow  = mysqli_fetch_assoc($countQuery);
$totalData = $countRow['total'];

/*---------------------------------------
| Base Query
----------------------------------------*/
$sql = "SELECT cm.*, sm.state, con.countryname
        FROM `city_master` cm
        LEFT JOIN state_master sm ON cm.stateid = sm.stateid
        LEFT JOIN country_master con ON cm.countryid = con.countryid
        WHERE 1=1";

if (!empty($_REQUEST['stateid'])) {
    $stateid = mysqli_real_escape_string($link1, $_REQUEST['stateid']);
    $sql .= " AND cm.stateid='$stateid'";
}

if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    $sql .= " AND (
       cm.city LIKE '%$search%'
        OR cm.pincode LIKE '%$search%'
        OR sm.state LIKE '%$search%'
        OR con.countryname LIKE '%$search%'
    )";
}

/*---------------------------------------
| Filtered Count — subquery se, safe hai explicit column list ke saath
----------------------------------------*/
$countFilter = mysqli_query($link1, "SELECT COUNT(*) total FROM ($sql) AS filtered_rows");
if (!$countFilter) {
    sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
}
$totalFiltered = mysqli_fetch_assoc($countFilter)['total'];

/*---------------------------------------
| Order By
----------------------------------------*/
$orderColumnIndex = isset($request['order'][0]['column']) ? (int)$request['order'][0]['column'] : 1;
$orderColumn = $columns[$orderColumnIndex] ?? "cm.cityid";
$orderDir = (isset($request['order'][0]['dir']) && $request['order'][0]['dir'] == "desc") ? "DESC" : "ASC";

$sql .= " ORDER BY $orderColumn $orderDir";

$start  = isset($request['start'])  ? (int)$request['start']  : 0;
$length = isset($request['length']) ? (int)$request['length'] : 10;

$sql .= " LIMIT $start,$length";

$result = mysqli_query($link1, $sql);
if (!$result) {
    sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
}

$data = [];
$sr = $start + 1;

while ($row = mysqli_fetch_assoc($result)) {

    $updated = '—';
    if (!empty($row['updateby'])) {
        $updated = '<div class="text-[11px] text-neutral-400">by '.htmlspecialchars($row['updateby']).'</div>';
    }

    $cityId = $row['cityid'] ?? 0;

    $action = '
    <div class="flex items-center gap-1.5">
        <button class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 hover:border-transparent" title="Edit City" onclick="openCityEditModal('.$cityId.');">
            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M12 20h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
        </button>
        <button class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-red-50 dark:hover:bg-red-950/40 hover:text-red-600 dark:hover:text-red-400 hover:border-transparent" title="Delete City" onclick="deleteCity('.$cityId.');">
            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m3 0-1 14a2 2 0 01-2 2H7a2 2 0 01-2-2L4 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </div>';

    $nestedData = [];
    $nestedData[] = $sr++;
    $nestedData[] = $row['cityid'] ?? '';
    $nestedData[] = htmlspecialchars($row['city'] ?? '');
    $nestedData[] = htmlspecialchars($row['response_tat'] ?? '');
    $nestedData[] = htmlspecialchars($row['resolution_tat'] ?? '');
    $nestedData[] = htmlspecialchars($row['transit_tat'] ?? '');
    $nestedData[] = htmlspecialchars($row['pincode'] ?? '');
    $nestedData[] = htmlspecialchars($row['state'] ?? '');
    $nestedData[] = htmlspecialchars($row['countryname'] ?? '');
    $nestedData[] = htmlspecialchars($row['zone'] ?? '');
    $nestedData[] = $updated;
    $nestedData[] = $action;

    $data[] = $nestedData;
}

echo json_encode([
    "draw"            => intval($request['draw'] ?? '1'),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
]);