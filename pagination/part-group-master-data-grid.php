<?php
include "../includes/config.php";
global $link1;

$request = $_REQUEST;

$columns = [
    0 => "roid",
    1 => "roid",
    2 => "rocode",
    3 => "roname",
    4 => "vor",
    5 => "trc",
    6 => "serialized",
    7 => "status"
];

/* Total Records */
$countQuery = mysqli_query($link1, "SELECT COUNT(*) total FROM rotype_master");
$countRow   = mysqli_fetch_assoc($countQuery);
$totalData  = $countRow['total'];

/* Base Query */
$sql = "SELECT
            roid,
            rocode,
            roname,
            vor,
            trc,
            serialized,
            status
        FROM rotype_master
        WHERE 1";

/* Search */
if (!empty($request['search']['value'])) {

    $search = mysqli_real_escape_string($link1, $request['search']['value']);

    $sql .= " AND (
                rocode LIKE '%$search%'
                OR roname LIKE '%$search%'
            )";
}

/* Filter Count */
$countFilter = mysqli_query($link1, $sql);
$totalFiltered = mysqli_num_rows($countFilter);

/* Order */
$orderColumnIndex = isset($request['order'][0]['column']) ? (int)$request['order'][0]['column'] : 1;
$orderColumn = $columns[$orderColumnIndex] ?? "roid";
$orderDir = (isset($request['order'][0]['dir']) && $request['order'][0]['dir'] == "desc") ? "DESC" : "ASC";

$sql .= " ORDER BY $orderColumn $orderDir";

/* Pagination */
$start  = isset($request['start']) ? (int)$request['start'] : 0;
$length = isset($request['length']) ? (int)$request['length'] : 10;

$sql .= " LIMIT $start,$length";

$result = mysqli_query($link1, $sql);

$data = [];
$sr = $start + 1;

while($row = mysqli_fetch_assoc($result)){

    // Status Badge
    if($row['status'] == 'Active'){
        $status = '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-green-50 dark:bg-green-950/40 text-green-600 dark:text-green-400">
        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>Active</span>';
    }else{
        $status = '<span class="inline-flex items-center gap-[5px] px-[9px] py-[3px] rounded-full text-[11px] font-bold whitespace-nowrap bg-red-50 dark:bg-red-950/40 text-red-600 dark:text-red-400">
        <span class="w-1.5 h-1.5 rounded-full bg-current"></span>Inactive</span>';
    }

    // Yes / No Badge
    $vor = ($row['vor'] == 'Yes')
        ? '<span class="text-green-600 font-semibold">Yes</span>'
        : '<span class="text-red-600 font-semibold">No</span>';

    $trc = ($row['trc'] == 'Yes')
        ? '<span class="text-green-600 font-semibold">Yes</span>'
        : '<span class="text-red-600 font-semibold">No</span>';

    $serialized = ($row['serialized'] == 'Yes')
        ? '<span class="text-green-600 font-semibold">Yes</span>'
        : '<span class="text-red-600 font-semibold">No</span>';

    // Action
    $action = '
    <div class="flex items-center gap-1.5">

        <button
            class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 hover:border-transparent"
            title="Edit RO Type"
            onclick="editROType('.$row['roid'].')">

            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]">
                <path d="M12 20h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                <path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
            </svg>

        </button>

        <button
            class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-red-50 dark:hover:bg-red-950/40 hover:text-red-600 dark:hover:text-red-400 hover:border-transparent"
            title="Delete RO Type"
            onclick="deleteROType('.$row['roid'].')">

            <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]">
                <path d="M3 6h18M8 6V4a2 2 0 012-2h4a2 2 0 012 2v2m3 0-1 14a2 2 0 01-2 2H7a2 2 0 01-2-2L4 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>

        </button>

    </div>';

    $nestedData = [];

    $nestedData[] = $sr++;
    $nestedData[] = $row['roid'];
    $nestedData[] = htmlspecialchars($row['rocode']);
    $nestedData[] = htmlspecialchars($row['roname']);
    $nestedData[] = $vor;
    $nestedData[] = $trc;
    $nestedData[] = $serialized;
    $nestedData[] = $status;
    $nestedData[] = $action;

    $data[] = $nestedData;
}

echo json_encode([
    "draw" => intval($request['draw'] ?? 1),
    "recordsTotal" => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data" => $data
]);