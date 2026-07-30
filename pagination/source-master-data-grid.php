<?php
include "../includes/config.php";

/**
 * datatable-helpers.php
 * Common reusable functions for DataTables server-side grid-data files.
 * Include this once at the top of every grid-data.php file:
 *   require_once("../includes/datatable-helpers.php");
 */

function sendJsonError($draw, $message) {
    header('Content-Type: application/json');
    echo json_encode([
        "draw"            => intval($draw ?? 1),
        "recordsTotal"    => 0,
        "recordsFiltered" => 0,
        "data"            => [],
        "error"           => $message
    ]);
    exit;
}

/**
 * Validates the requested order column against an allowed column map and
 * returns a safe "ORDER BY col dir" fragment. Prevents SQL injection via
 * the order[0][column]/order[0][dir] DataTables parameters.
 */
function getSafeOrderBy($columns, $request, $default) {
    $orderColumnIndex = isset($request['order'][0]['column']) ? (int)$request['order'][0]['column'] : 0;
    $orderColumn = $columns[$orderColumnIndex] ?? $default;
    $orderDir = (isset($request['order'][0]['dir']) && $request['order'][0]['dir'] == "desc") ? "DESC" : "ASC";
    return "ORDER BY $orderColumn $orderDir";
}

/**
 * Returns safe, validated [start, length, limitSql] from the request.
 * Handles length = -1 ("Show All" in DataTables) by omitting the LIMIT clause.
 */
function getSafePagination($request) {
    $start  = isset($request['start'])  ? (int)$request['start']  : 0;
    $length = isset($request['length']) ? (int)$request['length'] : 10;

    if ($length == -1) {
        return ["start" => $start < 0 ? 0 : $start, "limitSql" => ""];
    }

    if ($start < 0) $start = 0;
    if ($length <= 0) $length = 10;

    return ["start" => $start, "limitSql" => " LIMIT $start, $length"];
}

/**
 * Renders a status value as a Tailwind pill badge.
 * Treats '1' or the string 'active' (case-insensitive) as Active.
 */


/**
 * Renders a clickable status pill that triggers a JS confirm+redirect
 * (matches the old confirmDel() toggle pattern used e.g. in channel_master).
 */
function getStatusToggle($id, $statusVal, $toggleUrl) {
    $isActive = ($statusVal == '1' || strtolower((string)$statusVal) == 'active');
    $label = $isActive ? 'Active' : 'Inactive';
    $color = $isActive ? 'green' : 'neutral';
    $safeStatus = htmlspecialchars((string)$statusVal, ENT_QUOTES);
    $url = htmlspecialchars($toggleUrl . intval($id) . '&status=' . $safeStatus, ENT_QUOTES);

    return '<a href="javascript:void(0);" onclick="confirmDel(\''.$url.'\')"
        class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-'.$color.'-50 dark:bg-'.$color.'-950/40 text-'.$color.'-600 dark:text-'.$color.'-400 cursor-pointer hover:opacity-80">'
        . '<span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>'
        . $label
        . '</a>';
}

/**
 * Renders a styled icon-button link (Edit, View, Print, Grace, etc.)
 */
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

/**
 * Renders a styled icon-button that runs a JS onclick (e.g. window.open popup)
 * instead of navigating via href.
 */
function iconButtonPopup($jsCall, $iconClass, $title, $hoverColor = 'amber') {
    return '<div class="flex items-center justify-center">
        <button type="button" onclick="'.$jsCall.'"
           class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center text-neutral-500 hover:bg-'.$hoverColor.'-50 hover:text-'.$hoverColor.'-600 hover:border-transparent cursor-pointer"
           title="'.htmlspecialchars($title).'">
            <i class="'.$iconClass.'"></i>
        </button>
    </div>';
}

error_reporting(E_ALL);
ini_set('display_errors', '0');
header('Content-Type: application/json');

$request = $_REQUEST;

$columns = [
    0 => "id",
    1 => "sname",
    2 => "status"
];

$sql = "SELECT id, sname, status FROM source_master WHERE 1=1";

if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    $sql .= " AND sname LIKE '%$search%'";
}

$totalQuery = mysqli_query($link1, "SELECT COUNT(*) total FROM source_master WHERE 1=1");
if (!$totalQuery) sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
$totalData = mysqli_fetch_assoc($totalQuery)['total'];

$countFilter = mysqli_query($link1, "SELECT COUNT(*) total FROM ($sql) AS filtered_rows");
if (!$countFilter) sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
$totalFiltered = mysqli_fetch_assoc($countFilter)['total'];

$sql .= " " . getSafeOrderBy($columns, $request, "id");

$pagination = getSafePagination($request);
$sql .= $pagination['limitSql'];

$result = mysqli_query($link1, $sql);
if (!$result) sendJsonError($request['draw'] ?? 1, mysqli_error($link1));

$data = [];
$sr = $pagination['start'] + 1;

while ($row = mysqli_fetch_assoc($result)) {
    $editCol ='<div class="flex items-center gap-1.5">
        <button onclick="openAddPartModal(this); updatesourceMaster('.$row['id'].');" data-target="editModalOverlay" class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 hover:border-transparent" title="Edit City" onclick="openCityEditModal('.$cityId.');">
            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M12 20h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
        </button>
    </div>';

    $status="";
    if ($row['status']==='A') {
        $status= '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-green-50 dark:bg-green-950/40 text-green-600 dark:text-green-400"><span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Active</span>';
    }else{
        $status= '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-neutral-100 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400"><span class="w-1.5 h-1.5 rounded-full bg-current shrink-0"></span>Inactive</span>';
    }

    $data[] = [
        $sr++,
        htmlspecialchars($row['id'] ?? ''),
        htmlspecialchars($row['sname'] ?? ''),
        $status,
        $editCol
    ];
}

echo json_encode([
    "draw"            => intval($request['draw'] ?? 1),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
]);