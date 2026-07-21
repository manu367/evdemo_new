<?php
include "../includes/config.php";
global $link1;

$accesscity=getAccessCity($_SESSION['userid'], $link1);
$request = $_REQUEST;

/*---------------------------------------
| DataTable Column Mapping
----------------------------------------*/
$columns = [
    0 => "um.userid",
    1 => "um.usercode",
    2 => "um.username",
    3 => "dm.dname",
    4 => "um.mobile",
    5 => "lm.locationname"
];

/*---------------------------------------
| Total Records
----------------------------------------*/
$countQuery = mysqli_query($link1,"
SELECT COUNT(*) total
FROM user_master um
");

$countRow = mysqli_fetch_assoc($countQuery);

$totalData = $countRow['total'];
$totalFiltered = $totalData;


/*---------------------------------------
| Base Query
----------------------------------------*/

$sql = "
SELECT
    um.userid,
    um.usercode,
    um.username,
    um.email,
    um.mobile,
    um.status,
    dm.dname,
    um.cityid,
    lm.locationname
FROM user_master um
LEFT JOIN designation_master dm
ON dm.id=um.designationid
LEFT JOIN location_master lm
ON lm.locationid=um.locationid
WHERE 1
";


if(!empty($_REQUEST['username'])){
    $username=mysqli_real_escape_string($link1,$_REQUEST['username']);
    $sql.=" AND (
        um.username LIKE '%$username%'
        OR um.usercode LIKE '%$username%'
        OR um.email LIKE '%$username%'
        OR um.mobile LIKE '%$username%'
    )";
}


if(!empty($_REQUEST['location'])){
    $location=(int)$_REQUEST['location'];
    $sql.=" AND um.locationid='$location'";
}


/*---------------------------------------
| Designation Filter
----------------------------------------*/

if(!empty($_REQUEST['designation'])){

    $designation=(int)$_REQUEST['designation'];

    $sql.=" AND um.designationid='$designation'";

}


/*---------------------------------------
| DataTable Search
----------------------------------------*/

if(!empty($request['search']['value'])){

    $search=mysqli_real_escape_string($link1,$request['search']['value']);

    $sql.=" AND (

        um.usercode LIKE '%$search%'
        OR um.username LIKE '%$search%'
        OR um.email LIKE '%$search%'
        OR um.mobile LIKE '%$search%'
        OR dm.dname LIKE '%$search%'
        OR lm.locationname LIKE '%$search%'

    )";

}


/*---------------------------------------
| Filter Count
----------------------------------------*/

$countFilter=mysqli_query($link1,$sql);

$totalFiltered=mysqli_num_rows($countFilter);


/*---------------------------------------
| Order By
----------------------------------------*/

$orderColumnIndex=isset($request['order'][0]['column'])
    ? (int)$request['order'][0]['column']
    :0;

$orderColumn=$columns[$orderColumnIndex] ?? "um.userid";

$orderDir=(isset($request['order'][0]['dir']) && $request['order'][0]['dir']=="desc")
    ? "DESC"
    : "ASC";

$sql.=" ORDER BY $orderColumn $orderDir";


/*---------------------------------------
| Pagination
----------------------------------------*/

$start=(int)(isset($request['start']))?$request['start']:0;
$length=(int)(isset($request['length']))?$request['length']:10;

$sql.=" LIMIT $start,$length";


/*---------------------------------------
| Execute
----------------------------------------*/

$result=mysqli_query($link1,$sql);

$data=[];

$sr=$start+1;

while($row=mysqli_fetch_assoc($result)){

    if($row['status']=="A"){
        $status='<span class="px-3 py-1 rounded-full bg-green-100 text-green-700 text-xs font-semibold">Active</span>';
    }else{
        $status='<span class="px-3 py-1 rounded-full bg-red-100 text-red-700 text-xs font-semibold">Inactive</span>';
    }

    $action = '
<div class="relative inline-block action-dropdown">

    <button
        type="button"
        class="actionBtn w-9 h-9 rounded-lg hover:bg-neutral-100 dark:hover:bg-neutral-700 text-neutral-600 dark:text-neutral-300 transition"
        data-id="'.$row['userid'].'"
        data-usercode="'.$row['usercode'].'">

        <i class="fa-solid fa-ellipsis"></i>

    </button>

    <div class="actionMenu hidden absolute right-0 mt-2 w-48 bg-white dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-xl shadow-lg z-50 overflow-hidden">

        <a href="javascript:void(0)" class="viewUser flex items-center gap-3 px-4 py-3 hover:bg-neutral-100 dark:hover:bg-neutral-700"
            data-id="'.$row['userid'].'">
            <i class="fa fa-eye text-sky-600 w-4"></i>
            <span>View</span>
        </a>

        <a href="javascript:void(0)" class="editUser flex items-center gap-3 px-4 py-3 hover:bg-neutral-100 dark:hover:bg-neutral-700"
            data-id="'.$row['userid'].'">
            <i class="fa fa-edit text-blue-600 w-4"></i>
            <span>Edit</span>
        </a>

        <a href="javascript:void(0)" class="permissionUser flex items-center gap-3 px-4 py-3 hover:bg-neutral-100 dark:hover:bg-neutral-700"
            data-id="'.$row['userid'].'">
            <i class="fa fa-user-shield text-amber-600 w-4"></i>
            <span>Permission</span>
        </a>

        <a href="javascript:void(0)" class="trackUser flex items-center gap-3 px-4 py-3 hover:bg-neutral-100 dark:hover:bg-neutral-700"
            data-id="'.$row['userid'].'">
            <i class="fa fa-location-dot text-green-600 w-4"></i>
            <span>Track User</span>
        </a>

    </div>

</div>
';

    $nestedData=[];

    $nestedData[]=$sr++;
    $nestedData[]=$row['usercode'];
    $nestedData[]=$row['username'];
    $nestedData[]=$row['dname'];
    $nestedData[]=$row['mobile'];
    $nestedData[]=getCityName($link1,$row['cityid']??'')??"~";
    $nestedData[]=$row['locationname']??'--';
    $nestedData[]=$status;
    $nestedData[]=$action;

    $data[]=$nestedData;

}


/*---------------------------------------
| JSON Response
----------------------------------------*/

echo json_encode([
    "draw"=>intval($request['draw']??'1'),
    "recordsTotal"=>intval($totalData),
    "recordsFiltered"=>intval($totalFiltered),
    "data"=>$data
]);

?>