<?php
require_once("../includes/config.php");
global $link1;

header('Content-Type: application/json');

/* ==========================================================
   Request params (DataTables server-side protocol)
   ========================================================== */
$draw   = intval($_POST['draw'] ?? 1);
$start  = intval($_POST['start'] ?? 0);
$length = intval($_POST['length'] ?? 10);
$searchValue = trim($_POST['search']['value'] ?? '');

$filterStatus = trim($_POST['status'] ?? '');
$filterModel  = trim($_POST['bom_model'] ?? '');

/* ==========================================================
   Base query — one row per BOM (grouped by bomid), since
   bom_master stores one row per part.
   ========================================================== */
$baseSql = "FROM bom_master
            WHERE type = 'EV'";

$params = [];
$types  = '';

if ($filterStatus !== '') {
    $baseSql .= " AND status = ?";
    $params[] = $filterStatus;
    $types   .= 's';
}

if ($filterModel !== '') {
    $baseSql .= " AND bom_modelcode = ?";
    $params[] = $filterModel;
    $types   .= 's';
}

if ($searchValue !== '') {
    $baseSql .= " AND (bom_modelname LIKE ? OR bom_modelcode LIKE ?)";
    $like = '%' . $searchValue . '%';
    $params[] = $like;
    $params[] = $like;
    $types   .= 'ss';
}

$groupedSql = "SELECT bomid, bom_modelname, bom_modelcode, MAX(status) AS status
                $baseSql
                GROUP BY bomid, bom_modelname, bom_modelcode";

/* ---------- total count (before filtering, all EV BOMs) ---------- */
$totalResult = mysqli_query($link1, "SELECT COUNT(DISTINCT bomid) AS cnt FROM bom_master WHERE type = 'EV'");
$totalRecords = $totalResult ? (mysqli_fetch_assoc($totalResult)['cnt'] ?? 0) : 0;

/* ---------- filtered count ---------- */
$countSql = "SELECT COUNT(*) AS cnt FROM ($groupedSql) AS t";
$stmt = mysqli_prepare($link1, $countSql);
if ($params) {
    mysqli_stmt_bind_param($stmt, $types, ...$params);
}
mysqli_stmt_execute($stmt);
$countRes = mysqli_stmt_get_result($stmt);
$filteredRecords = $countRes ? (mysqli_fetch_assoc($countRes)['cnt'] ?? 0) : 0;
mysqli_stmt_close($stmt);

/* ---------- data page ---------- */
$dataSql = "$groupedSql ORDER BY bomid DESC LIMIT ?, ?";
$dataTypes  = $types . 'ii';
$dataParams = array_merge($params, [$start, $length]);

$stmt = mysqli_prepare($link1, $dataSql);
mysqli_stmt_bind_param($stmt, $dataTypes, ...$dataParams);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);

$rows = [];
$sno = $start + 1;
while ($row = mysqli_fetch_assoc($result)) {
    $rows[] = [
        "sno"           => $sno++,
        "bomid"         => $row['bomid'],
        "bom_modelname" => $row['bom_modelname'],
        "bom_modelcode" => $row['bom_modelcode'],
        "status"        => $row['status'],
    ];
}
mysqli_stmt_close($stmt);

echo json_encode([
    "draw"            => $draw,
    "recordsTotal"    => intval($totalRecords),
    "recordsFiltered" => intval($filteredRecords),
    "data"            => $rows,
]);