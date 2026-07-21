<?php
include "../includes/config.php";
global $link1;

$request = $_REQUEST;

$pid = $_REQUEST['pid'] ?? '';
$hid = $_REQUEST['hid'] ?? '';

$columns = [
    0 => "locationid",
    1 => "locationid",
    2 => "locationcode",
    3 => "locationname",
    4 => "location_type",
    5 => "phone",
    6 => "status",
    7 => "update_date"
];

$countQuery = mysqli_query($link1, "SELECT COUNT(*) total FROM location_master");
$countRow   = mysqli_fetch_assoc($countQuery);
$totalData  = $countRow['total'];


$sql = "SELECT * FROM `location_master` WHERE 1=1";

if (!empty($_REQUEST['type'])) {
    $type = mysqli_real_escape_string($link1, $_REQUEST['type']);
    $sql .= " AND location_type='$type'";
}

if (!empty($_REQUEST['status'])) {
    $status = mysqli_real_escape_string($link1, $_REQUEST['status']);
    if ($status === 'A') {
        $sql .= " AND status='$status'";
    } else {
        $sql .= " AND status != '$status'";
    }
}

if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    $sql .= " AND (
       locationid LIKE '%$search%'
        OR locationname LIKE '%$search%'
        OR locationcode LIKE '%$search%'
        OR email LIKE '%$search%'
        OR mobile LIKE '%$search%'
        OR phone LIKE '%$search%'
    )";
}


$countSql      = str_replace("SELECT *", "SELECT COUNT(*) total", $sql);
$countFilter   = mysqli_query($link1, $countSql) or die(mysqli_error($link1));
$totalFiltered = mysqli_fetch_assoc($countFilter)['total'];

/*---------------------------------------
| Order By
----------------------------------------*/
$orderColumnIndex = isset($request['order'][0]['column']) ? (int)$request['order'][0]['column'] : 1;

$orderColumn = $columns[$orderColumnIndex] ?? "locationid";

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
    <button class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-blue-50 dark:hover:bg-blue-950/40 hover:text-blue-600 dark:hover:text-blue-400 hover:border-transparent" title="Edit Location" onclick="openLocationEditModal('.$row['locationid'].');">
        <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M12 20h9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><path d="M16.5 3.5a2.1 2.1 0 013 3L7 19l-4 1 1-4 12.5-12.5Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
    </button>
    <button class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-violet-50 dark:hover:bg-violet-950/40 hover:text-violet-600 dark:hover:text-violet-400 hover:border-transparent" title="Manage Permission" onclick="openLocationPermissionModal('.$row['locationid'].');">
        <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><rect x="5" y="11" width="14" height="9" rx="1.5" stroke="currentColor" stroke-width="1.7"/><path d="M8 11V7a4 4 0 118 0v4" stroke="currentColor" stroke-width="1.7"/></svg>
    </button>
    <button class="w-[29px] h-[29px] rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 flex items-center justify-center cursor-pointer text-neutral-500 dark:text-neutral-400 hover:bg-amber-50 dark:hover:bg-amber-950/40 hover:text-amber-600 dark:hover:text-amber-400 hover:border-transparent" title="Manage Brand" onclick="openLocationBrandModal('.$row['locationid'].');">
        <svg viewBox="0 0 24 24" fill="none" class="w-[14px] h-[14px]"><path d="M20.6 12.6l-8-8H4v8.6l8 8a2 2 0 002.8 0l5.8-5.8a2 2 0 000-2.8Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><circle cx="8.5" cy="8.5" r="1.3" fill="currentColor"/></svg>
    </button>
</div>';

    $nestedData = [];
    $nestedData[] = $sr++;
    $nestedData[] = $row['locationid'];
    $nestedData[] = $row['locationcode'] ?? '';
    $nestedData[] = $row['locationname'] ?? '';
    $nestedData[] = $row['location_type'] ?? '';
    $nestedData[] = $row['phone'] ?? '+919123XXXXXX';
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