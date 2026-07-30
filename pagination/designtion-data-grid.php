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
    1 => "dname",
    2 => "details",
    3 => "status"
];

/*---------------------------------------
| Base Query
----------------------------------------*/
$sql = "SELECT id, dname, details, status
        FROM designation_master
        WHERE 1=1";

if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    $sql .= " AND (
        dname LIKE '%$search%'
        OR details LIKE '%$search%'
    )";
}

/*---------------------------------------
| recordsTotal — bina search filter ke total count
----------------------------------------*/
$totalQuery = mysqli_query($link1, "SELECT COUNT(*) total FROM designation_master WHERE 1=1");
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
| Status badge helper — Tailwind pill
----------------------------------------*/

/*---------------------------------------
| Icon button helper (link based)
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

/*---------------------------------------
| Icon button helper (JS popup based) — Default Permissions ke liye
----------------------------------------*/
function iconButtonPopup($jsCall, $iconClass, $title, $hoverColor = 'amber') {
    return '<div class="flex items-center justify-center">
        <button type="button" onclick="'.$jsCall.'"
           class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center text-neutral-500 hover:bg-'.$hoverColor.'-50 hover:text-'.$hoverColor.'-600 hover:border-transparent cursor-pointer"
           title="'.htmlspecialchars($title).'">
            <i class="'.$iconClass.'"></i>
        </button>
    </div>';
}

$data = [];
$sr = $start + 1;

while ($row = mysqli_fetch_assoc($result)) {

    $designationId = $row['id'];


    $id12 = $row['id'];
    $permissionCol='<div class="flex items-center justify-center">
        <a href="defaultPermission.php?id='.$id12.'" 
           class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 
           dark:border-neutral-700 bg-neutral-50 
           dark:bg-neutral-800 
           flex items-center justify-center text-neutral-500 hover:bg-amber-50 hover:text-amber-600 hover:border-transparent cursor-pointer"
           title="Default Permissions">
            <i class="fa fa-key fa-lg"></i>
        </a>
    </div>';

    $editCol = '<div class="flex items-center gap-1.5">
        <button onclick="openAddPartModal(this); updatedesignationMaster('.$row['id'].');" data-target="editModalOverlay" class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 hover:border-transparent" title="Edit City" onclick="openCityEditModal('.$cityId.');">
            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M12 20h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
        </button>
    </div>';

    $status="";
    if ($row['status']==='A') {
        $status= '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-green-50 dark:bg-green-950/40 text-green-600 dark:text-green-400"><span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Active</span>';
    }else{
        $status= '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-neutral-100 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400"><span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Inactive</span>';
    }

    $nestedData = [];
    $nestedData[] = $sr++;
    $nestedData[] = htmlspecialchars($row['id'] ?? '');
    $nestedData[] = htmlspecialchars($row['dname'] ?? '');
    $nestedData[] = htmlspecialchars($row['details'] ?? '');
    $nestedData[] = $status;
    $nestedData[] = $permissionCol;
    $nestedData[] = $editCol;

    $data[] = $nestedData;
}

echo json_encode([
    "draw"            => intval($request['draw'] ?? 1),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
]);