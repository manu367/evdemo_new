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
| Column mapping — matches sm.*, zm.zone, zm.status as zonestatus, cm.countryname
----------------------------------------*/
$columns = [
    0 => "sm.stateid",
    1 => "sm.state",
    2 => "sm.statecode",
    3 => "zm.zone",
    4 => "cm.countryname",
    5 => "sm.response_tat",
    6 => "sm.resolution_tat",
    7 => "zm.status",
    8 => "sm.update_date"
];

$countQuery = mysqli_query($link1, "
    SELECT COUNT(*) total
    FROM `state_master` sm
    LEFT JOIN zone_master zm ON sm.sales_zoneid = zm.zone_id
    LEFT JOIN country_master cm ON sm.countryid = cm.countryid
    WHERE zm.status='A'
");
if (!$countQuery) {
    sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
}
$countRow  = mysqli_fetch_assoc($countQuery);
$totalData = $countRow['total'];

/*---------------------------------------
| Base Query (single FROM, no duplicate)
----------------------------------------*/
$sql = "SELECT sm.*, zm.zone, zm.status AS zonestatus, cm.countryname
        FROM `state_master` sm
        LEFT JOIN zone_master zm ON sm.sales_zoneid = zm.zone_id
        LEFT JOIN country_master cm ON sm.countryid = cm.countryid
        WHERE zm.status='A'";

if (!empty($_REQUEST['zonestatus'])) {
    $zonestatus = mysqli_real_escape_string($link1, $_REQUEST['zonestatus']);
    if ($zonestatus === 'A') {
        $sql .= " AND zm.status='$zonestatus'";
    } else {
        $sql .= " AND zm.status != '$zonestatus'";
    }
}

if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    $sql .= " AND (
       sm.state LIKE '%$search%'
        OR sm.statecode LIKE '%$search%'
        OR zm.zone LIKE '%$search%'
        OR cm.countryname LIKE '%$search%'
    )";
}

/*---------------------------------------
| Filtered Count — subquery se karo, string-replace risky hai jab column list complex ho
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
$orderColumn = $columns[$orderColumnIndex] ?? "sm.stateid";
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

    if (($row['zonestatus'] ?? '') == 'A') {
        $status = '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-green-50 dark:bg-green-950/40 text-green-600 dark:text-green-400"><span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Active</span>';
    } else {
        $status = '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-neutral-100 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400"><span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Inactive</span>';
    }

    $updated = '—';
    if (!empty($row['update_date'])) {
        $d = date('d M Y', strtotime($row['update_date']));
        $t = date('H:i:s', strtotime($row['update_date']));
        $updated = '<div>'.$d.'</div><div class="text-[11px] text-neutral-400 mt-px">'.$t.'</div>';
        if (!empty($row['updateby'])) {
            $updated .= '<div class="text-[11px] text-neutral-400 mt-px">by '.htmlspecialchars($row['updateby']).'</div>';
        }
    }

    $stateId = $row['stateid'] ?? 0;

    $action = '
    <div class="flex items-center gap-1.5">
        <button class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 hover:border-transparent" title="Edit State" onclick="openStateEditModal('.$stateId.');">
            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M12 20h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
        </button>
        <button class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-red-50 dark:hover:bg-red-950/40 hover:text-red-600 dark:hover:text-red-400 hover:border-transparent" title="Delete State" onclick="deleteState('.$stateId.');">
            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m3 0-1 14a2 2 0 01-2 2H7a2 2 0 01-2-2L4 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </button>
    </div>';

    $nestedData = [];
    $nestedData[] = $sr++;
    $nestedData[] = $row['stateid'] ?? '';
    $nestedData[] = htmlspecialchars($row['state'] ?? '');
    $nestedData[] = htmlspecialchars($row['statecode'] ?? '');
    $nestedData[] = htmlspecialchars($row['zone'] ?? '');
    $nestedData[] = htmlspecialchars($row['countryname'] ?? '');
    $nestedData[] = htmlspecialchars($row['response_tat'] ?? '');
    $nestedData[] = htmlspecialchars($row['resolution_tat'] ?? '');
    $nestedData[] = $status;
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