<?php
include "../includes/config.php";
require_once "../includes/datatable-helpers.php";
global $link1;

error_reporting(E_ALL);
ini_set('display_errors', '0');
header('Content-Type: application/json');

$request = $_REQUEST;

$columns = [
    0 => "amc_id",
    1 => "amc_name",
    2 => "amc_amount",
    3 => "ro_type"
];

$sql = "SELECT amc_id, amc_name, amc_amount, ro_type FROM carepack_master WHERE 1=1";

if (!empty($request['search']['value'])) {
    $search = mysqli_real_escape_string($link1, $request['search']['value']);
    // note: purane code me 'amc_code' se bhi search hoti thi jabki grid me wo column
    // display nahi hota — agar table me amc_code exist karta hai to yahan wapas add kar dena
    $sql .= " AND amc_name LIKE '%$search%'";
}

$totalQuery = mysqli_query($link1, "SELECT COUNT(*) total FROM carepack_master WHERE 1=1");
if (!$totalQuery) sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
$totalData = mysqli_fetch_assoc($totalQuery)['total'];

$countFilter = mysqli_query($link1, "SELECT COUNT(*) total FROM ($sql) AS filtered_rows");
if (!$countFilter) sendJsonError($request['draw'] ?? 1, mysqli_error($link1));
$totalFiltered = mysqli_fetch_assoc($countFilter)['total'];

$sql .= " " . getSafeOrderBy($columns, $request, "amc_id");

$pagination = getSafePagination($request);
$sql .= $pagination['limitSql'];

$result = mysqli_query($link1, $sql);
if (!$result) sendJsonError($request['draw'] ?? 1, mysqli_error($link1));

$data = [];
$sr = $pagination['start'] + 1;

while ($row = mysqli_fetch_assoc($result)) {
    $roName = getAnyDetails($row['ro_type'], "roname", "id", "rotype_master", $link1);

    // purane code me ye edit link comment-out tha, activate kar diya
    $editCol = iconButton(
        'edit_carepack.php?id=' . urlencode($row['amc_id']),
        'fa fa-pencil fa-lg',
        'Edit',
        'blue'
    );

    $data[] = [
        $sr++,
        htmlspecialchars($row['amc_name'] ?? ''),
        htmlspecialchars($row['amc_amount'] ?? ''),
        htmlspecialchars($roName ?? ''),
        $editCol
    ];
}

echo json_encode([
    "draw"            => intval($request['draw'] ?? 1),
    "recordsTotal"    => intval($totalData),
    "recordsFiltered" => intval($totalFiltered),
    "data"            => $data
]);