<?php
include "../../includes/config.php";
global $link1;
header('Content-Type: application/json');

//$initial_toolkit = new InitialToolkitController($link1);

if (isset($_REQUEST['part_group'])) {
    $part_group = mysqli_real_escape_string($link1, $_REQUEST['part_group_id']);


    if(!empty($part_group)){
        $sql = "SELECT partid , partname ,partcode
            FROM part_master
            WHERE status = 'A'
            AND part_group = '$part_group'
            ORDER BY partname";

        $result = mysqli_query($link1, $sql);

        if (!$result) {
            echo json_encode([
                'status'  => false,
                'message' => mysqli_error($link1),
                'data'    => []
            ]);
            exit;
        }

        $data = [];

        while ($row = mysqli_fetch_assoc($result)) {
            $data[] = $row;
        }

        echo json_encode([
            'status'  => true,
            'message' => count($data) > 0 ? 'Data Found' : 'No Data Found',
            'data'    => $data
        ]);
        exit;
    }
    else{
        echo json_encode([
            'status'  => false,
            'message' => "Part Group Not Found",
            'data'    => []
        ]);
        exit;
    }

}