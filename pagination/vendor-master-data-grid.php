<?php
include "../includes/config.php";
require_once "../includes/datatable-helpers.php";
global $link1;

error_reporting(E_ALL);
ini_set('display_errors', '0');
header('Content-Type: application/json');

$request = $_REQUEST;

$columns = [
    0 => "partyid",
    1 => "name",
    2 => "stateid",
    3 => "phone"
];

$sql = "SELECT partyid, name, stateid, phone FROM vender_master WHERE 1=1";

if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    // note: purane code me 'mobile' column search ho raha tha jabki grid me 'phone' dikhta tha —
    // yahan dono column try kar liye, agar 'mobile' column exist nahi karta to hata dena
    $sql .= " AND (name LIKE '%$search%' OR phone LIKE '%$search%')";
}

$totalQuery = mysqli_query($link1, "SELECT COUNT(*) total FROM vender_master WHERE 1=1");
if (!$totalQuery) sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
$totalData = mysqli_fetch_assoc($totalQuery)['total'];

$countFilter = mysqli_query($link1, "SELECT COUNT(*) total FROM ($sql) AS filtered_rows");
if (!$countFilter) sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
$totalFiltered = mysqli_fetch_assoc($countFilter)['total'];

$sql .= " " . getSafeOrderBy($columns, $request, "partyid");

$pagination = getSafePagination($request);
$sql .= $pagination['limitSql'];

$result = mysqli_query($link1, $sql);
if (!$result) sendJsonError($request['draw'] ?? 1, mysqli_error($link1));

$data = [];
$sr = $pagination['start'] + 1;

while ($row = mysqli_fetch_assoc($result)) {
    $stateName = getStateId($link1, $row['stateid'], 'state');

    $editCol = iconButton(
        'editvender.php?id=' . urlencode($row['partyid']),
        'fa fa-pencil fa-lg',
        'Edit',
        'blue'
    );

    $data[] = [
        $sr++,
        htmlspecialchars($row['partyid'] ?? ''),
        htmlspecialchars($row['name'] ?? ''),
        htmlspecialchars($stateName ?? ''),
        htmlspecialchars($row['phone'] ?? ''),
        $editCol
    ];
}

echo json_encode([
    "draw"            => intval($request['draw'] ?? 1),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
]);