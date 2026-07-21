<?php
global $link1;
$display_name = $_SESSION['uname'];
$userid = $_SESSION['userid'];

$group="";
$tab="";


function loadGroup($link, $hid){
    $hid = mysqli_real_escape_string($link, $hid);
    $sql = "SELECT maintabname FROM tab_master WHERE maintabname LIKE '%$hid%' LIMIT 1";
    $result = mysqli_query($link, $sql);
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['maintabname'];
    }
    return "";
}
function loadSubtab($link, $pid){
    $pid = mysqli_real_escape_string($link, $pid);
    $sql = "SELECT subtabname FROM tab_master WHERE tabid = '$pid' LIMIT 1";
    $result = mysqli_query($link, $sql);
    if(!$result){
        return "";
    }
    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        return $row['subtabname'];
    }
    return "";
}


if(isset($_REQUEST['pid']) &&  !empty($_REQUEST['pid']) && isset($_REQUEST['hid']) && !empty($_REQUEST['hid'])){
    $pid = $_REQUEST['pid'];
    $hid = $_REQUEST['hid'];
    if($pid==='homeadmin' && $hid==='home'){
        $group='Dashboard';
        $tab='';
    }else{
        $pid=mysqli_real_escape_string($link1,$pid);
        $hid=mysqli_real_escape_string($link1,$hid);
        $groupname=loadGroup($link1, $hid);
        $tab=loadSubtab($link1, $pid);
        if($group===''){
            $group=$_REQUEST['hid'];
        }
    }
}

?>

<div class="flex items-center gap-3.5 px-4 sm:px-6 h-[60px] shrink-0 bg-white dark:bg-neutral-900 border-b border-neutral-200 dark:border-neutral-800 sticky top-0 z-20">
    <button id="menuBtn" class="lg:hidden w-[34px] h-[34px] shrink-0 rounded-[9px] border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 flex items-center justify-center text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-neutral-700 transition-colors">
        <svg width="17" height="17" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
    </button>
    <div class="text-[13px] text-neutral-400 font-semibold truncate hidden sm:block">
        <b class="text-neutral-900 dark:text-white font-bold"><?=$group?></b> <?php if($tab!==''){
            echo '&nbsp;/&nbsp;'.$tab;
        }?>
    </div>
    <div class="flex-1"></div>
    <div class="text-[12px] text-neutral-500 dark:text-neutral-400 hidden md:block">
        Welcome to <b class="text-neutral-900 dark:text-white">Lectrix E-Vehicles Pvt. Ltd</b> &nbsp;·&nbsp; Modules: <b class="text-neutral-900 dark:text-white"><?=$display_name?> (<?=$userid?>)</b>
    </div>
    <?php date_default_timezone_set('Asia/Kolkata');  ?>
    <div class="text-[12px] text-neutral-500 dark:text-neutral-400 text-right leading-[1.3] hidden sm:block">
        <div class="font-bold text-neutral-900 dark:text-white">
            <?php echo date("F d, Y"); ?>
        </div>
        <div>
            <?php echo date("H:i:s"); ?>
        </div>
    </div>
    <button id="themeToggle" class="w-[34px] h-[34px] shrink-0 rounded-[9px] border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 flex items-center justify-center text-neutral-500 dark:text-neutral-300 hover:text-neutral-900 dark:hover:text-white hover:bg-neutral-100 dark:hover:bg-neutral-700 transition-colors" title="Toggle theme">
        <svg id="iconSun" width="16" height="16" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="4.5" stroke="currentColor" stroke-width="1.8"/><path d="M12 2v2.5M12 19.5V22M4.2 4.2l1.8 1.8M18 18l1.8 1.8M2 12h2.5M19.5 12H22M4.2 19.8L6 18M18 6l1.8-1.8" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/></svg>
        <svg id="iconMoon" width="16" height="16" viewBox="0 0 24 24" fill="none" class="hidden"><path d="M21 12.8A9 9 0 1111.2 3 7 7 0 0021 12.8Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
    </button>
   <?php include "notificationpanel.php" ?>
</div>