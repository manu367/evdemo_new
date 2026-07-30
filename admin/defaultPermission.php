<?php
include "../includes/config.php";
global $link1;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Default Permission · Lexcare by Lectrix</title>
    <?php include "./component/head.php";?>
</head>
<body class="bg-neutral-100 dark:bg-neutral-950 text-neutral-900 dark:text-neutral-100 font-sans text-[13.5px] antialiased transition-colors">
<?php include "./component/toastmessge.php" ?>
<div class="flex min-h-screen">

    <?php include "./component/leftnav.php" ?>

    <!-- ============ MAIN ============ -->
    <div class="flex-1 min-w-0 flex flex-col w-full">

        <?php include "./component/header.php" ?>

        <main class="flex-1 p-4 md:p-6 space-y-4">

            <!-- Page heading -->
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-lg font-semibold text-neutral-900 dark:text-neutral-100">Default Permission</h1>
                    <p class="text-xs text-neutral-500 dark:text-neutral-400">Provide the access to this user (designation-wise)</p>
                </div>
            </div>

            <?php

            ?>
            <!-- Designation selector -->
            <form id="form2" name="form2" method="post" action="" class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl p-4 flex flex-wrap items-center gap-3">
                <label for="designationid" class="text-sm font-medium text-neutral-700 dark:text-neutral-300 whitespace-nowrap">Designation :</label>
                <select name="designationid" id="designationid" required
                        onchange="document.form2.submit();"
                        class="w-full sm:w-72 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-neutral-900 dark:text-neutral-100 text-sm px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500">
                    <option value="">Please Select</option>
                    <?php
                    $wh=mysqli_query($link1,"select * from designation_master where status='A' order by dname")or die(mysqli_error($link1));
                    while($rowwh=mysqli_fetch_array($wh)){
                        ?>
                        <option value="<?=$rowwh['id']?>" <?php if($rowwh['id']==$_REQUEST['id']) echo "selected"; ?>>
                            <?=$rowwh['dname']?>
                        </option>
                    <?php } ?>
                </select>
                <button type="submit" name="Search" id="Search"
                        class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium transition-colors">
                    Go
                </button>
            </form>

            <?php if( isset($_REQUEST['id']) &&$_REQUEST['id']) { ?>
                <form id="form1" name="form1" method="post" action="" class="space-y-4">
                    <input type="hidden" readonly name="designationid" value="<?=$_REQUEST['id']?>">

                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

                        <!-- MASTERS -->
                        <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl overflow-hidden">
                            <div class="px-4 py-2.5 bg-gradient-to-r from-orange-500 to-orange-600 text-white text-xs font-semibold uppercase tracking-wide">
                                Masters
                            </div>
                            <div class="p-4">
                                <div class="flex gap-2 mb-3">
                                    <input type="button" onclick="checkAll(document.form1.masters)" value="Check All"
                                           class="px-3 py-1.5 rounded-md border border-neutral-300 dark:border-neutral-700 text-xs font-medium text-neutral-700 dark:text-neutral-200 hover:bg-neutral-100 dark:hover:bg-neutral-800 cursor-pointer">
                                    <input type="button" onclick="uncheckAll(document.form1.masters)" value="Uncheck All"
                                           class="px-3 py-1.5 rounded-md border border-neutral-300 dark:border-neutral-700 text-xs font-medium text-neutral-700 dark:text-neutral-200 hover:bg-neutral-100 dark:hover:bg-neutral-800 cursor-pointer">
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-1">
                                    <?php

                                    $masters="Select * from masters_master where 1 order by name";
                                    $master_result=mysqli_query($link1,$masters) or die(mysqli_error($link1));

                                    while($row_master=mysqli_fetch_array($master_result)){
                                        $id=$_REQUEST['id'];

                                        $sqlII="Select report_id from access_defaults where type='master' and status='Y' and report_id='$row_master[id]' and uid='$id'";

                                        $master_acc=mysqli_query($link1,$sqlII)or die(mysqli_error($link1));
                                        $num=mysqli_num_rows($master_acc);

                                        ?>
                                        <label class="flex items-center gap-2 px-2 py-1.5 rounded-md hover:bg-neutral-50 dark:hover:bg-neutral-800 cursor-pointer">

                                            <input type="checkbox" name="masters[]" value="<?=$row_master['id']?>" <?php if($num > 0) echo "checked"; ?>
                                                   class="w-4 h-4 rounded border-neutral-300 dark:border-neutral-700 text-orange-500 focus:ring-orange-500 dark:bg-neutral-800">
                                            <span class="text-[13px] text-neutral-700 dark:text-neutral-300"><?=$row_master['name']?></span>
                                        </label>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>

                        <!-- TASK RIGHTS -->
                        <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl overflow-hidden">
                            <div class="px-4 py-2.5 bg-gradient-to-r from-orange-500 to-orange-600 text-white text-xs font-semibold uppercase tracking-wide">
                                Task Rights
                            </div>
                            <div class="p-4">
                                <div class="flex gap-2 mb-3">
                                    <input type="button" onclick="checkAll(document.form1.report_rit)" value="Check All"
                                           class="px-3 py-1.5 rounded-md border border-neutral-300 dark:border-neutral-700 text-xs font-medium text-neutral-700 dark:text-neutral-200 hover:bg-neutral-100 dark:hover:bg-neutral-800 cursor-pointer">
                                    <input type="button" onclick="uncheckAll(document.form1.report_rit)" value="Uncheck All"
                                           class="px-3 py-1.5 rounded-md border border-neutral-300 dark:border-neutral-700 text-xs font-medium text-neutral-700 dark:text-neutral-200 hover:bg-neutral-100 dark:hover:bg-neutral-800 cursor-pointer">
                                </div>

                                <?php
                                $sql="select header_id,header from rights_master where status='A' group by header_id ORDER by header_id";
                                $rs=mysqli_query($link1,$sql);
                                $num=mysqli_num_rows($rs);

                                if ($num > 0) {
                                    while($row=mysqli_fetch_array($rs)){
                                        $report_id=$row['header_id'];
                                        $report="Select * from rights_master where status='A' and header_id='$report_id' order by header";
                                        $rs_report=mysqli_query($link1,$report) or die(mysqli_error($link1));
                                        ?>
                                        <div class="mb-3">
                                            <div class="bg-sky-100 dark:bg-sky-900/30 text-sky-800 dark:text-sky-300 text-xs font-semibold uppercase px-3 py-1.5 rounded-md mb-1">
                                                <?=$row['header']?>
                                            </div>
                                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-1">
                                                <?php
                                                while($row_report=mysqli_fetch_array($rs_report)){
                                                    $id=$_REQUEST['id'];
                                                    $state_acc=mysqli_query($link1,"select report_id from access_defaults where type='task' and status='Y' and report_id='$row_report[id]' and uid='$id'")or die(mysqli_error($link1));
                                                    $num2=mysqli_num_rows($state_acc);
                                                    ?>
                                                    <label class="flex items-center gap-2 px-2 py-1.5 rounded-md hover:bg-neutral-50 dark:hover:bg-neutral-800 cursor-pointer">
                                                        <input type="checkbox" name="report_rit[]" value="<?=$row_report['id']?>" <?php if($num2 > 0) echo "checked"; ?>
                                                               class="w-4 h-4 rounded border-neutral-300 dark:border-neutral-700 text-orange-500 focus:ring-orange-500 dark:bg-neutral-800">
                                                        <span class="text-[13px] text-neutral-700 dark:text-neutral-300"><?=$row_report['sub_header']?></span>
                                                    </label>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    <?php } } ?>
                            </div>
                        </div>

                        <!-- LOCATION -->
                        <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl overflow-hidden">
                            <div class="px-4 py-2.5 bg-gradient-to-r from-orange-500 to-orange-600 text-white text-xs font-semibold uppercase tracking-wide">
                                Location
                            </div>
                            <div class="p-4">
                                <div class="flex gap-2 mb-3">
                                    <input type="button" onclick="checkAll(document.form1.location)" value="Check All"
                                           class="px-3 py-1.5 rounded-md border border-neutral-300 dark:border-neutral-700 text-xs font-medium text-neutral-700 dark:text-neutral-200 hover:bg-neutral-100 dark:hover:bg-neutral-800 cursor-pointer">
                                    <input type="button" onclick="uncheckAll(document.form1.location)" value="Uncheck All"
                                           class="px-3 py-1.5 rounded-md border border-neutral-300 dark:border-neutral-700 text-xs font-medium text-neutral-700 dark:text-neutral-200 hover:bg-neutral-100 dark:hover:bg-neutral-800 cursor-pointer">
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-1">
                                    <?php
                                    $loc="Select * from location_master where status='A' order by locationid";
                                    $rs_loc=mysqli_query($link1,$loc) or die(mysqli_error($link1));
                                    while($row_loc=mysqli_fetch_array($rs_loc)){
                                        $state_acc=mysqli_query($link1,"select report_id from access_defaults where type='location' and status='Y' and report_id='$row_loc[locationid]' and uid='$_REQUEST[id]'")or die(mysqli_error($link1));
                                        $num=mysqli_num_rows($state_acc);
                                        ?>
                                        <label class="flex items-center gap-2 px-2 py-1.5 rounded-md hover:bg-neutral-50 dark:hover:bg-neutral-800 cursor-pointer">
                                            <input type="checkbox" name="location[]" value="<?=$row_loc['locationid']?>" <?php if($num > 0) echo "checked"; ?>
                                                   class="w-4 h-4 rounded border-neutral-300 dark:border-neutral-700 text-orange-500 focus:ring-orange-500 dark:bg-neutral-800">
                                            <span class="text-[13px] text-neutral-700 dark:text-neutral-300"><?=$row_loc["locationname"]?></span>
                                        </label>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>

                        <!-- STATES -->
                        <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl overflow-hidden">
                            <div class="px-4 py-2.5 bg-gradient-to-r from-orange-500 to-orange-600 text-white text-xs font-semibold uppercase tracking-wide">
                                States
                            </div>
                            <div class="p-4">
                                <div class="flex gap-2 mb-3">
                                    <input type="button" onclick="checkAll(document.form1.state)" value="Check All"
                                           class="px-3 py-1.5 rounded-md border border-neutral-300 dark:border-neutral-700 text-xs font-medium text-neutral-700 dark:text-neutral-200 hover:bg-neutral-100 dark:hover:bg-neutral-800 cursor-pointer">
                                    <input type="button" onclick="uncheckAll(document.form1.state)" value="Uncheck All"
                                           class="px-3 py-1.5 rounded-md border border-neutral-300 dark:border-neutral-700 text-xs font-medium text-neutral-700 dark:text-neutral-200 hover:bg-neutral-100 dark:hover:bg-neutral-800 cursor-pointer">
                                </div>
                                <div class="grid grid-cols-2 sm:grid-cols-3 gap-1">
                                    <?php
                                    $circlequery="Select distinct(state) from state_master where 1 order by state";
                                    $circleresult=mysqli_query($link1,$circlequery) or die(mysqli_error($link1));
                                    while($circlearr=mysqli_fetch_array($circleresult)){
                                        $state_acc=mysqli_query($link1,"Select report_id from access_defaults where type='state' and status='Y' and report_id='$circlearr[state]' and uid='$_REQUEST[id]'")or die(mysqli_error($link1));
                                        $num=mysqli_num_rows($state_acc);
                                        ?>
                                        <label class="flex items-center gap-2 px-2 py-1.5 rounded-md hover:bg-neutral-50 dark:hover:bg-neutral-800 cursor-pointer">
                                            <input type="checkbox" name="state[]" value="<?=$circlearr['state']?>" <?php if($num > 0) echo "checked"; ?>
                                                   class="w-4 h-4 rounded border-neutral-300 dark:border-neutral-700 text-orange-500 focus:ring-orange-500 dark:bg-neutral-800">
                                            <span class="text-[13px] text-neutral-700 dark:text-neutral-300"><?=$circlearr['state']?></span>
                                        </label>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>

                    </div>

                    <!-- ACTIONS -->
                    <div class="flex justify-center gap-3 pt-2">
                        <button type="submit" name="Submit" value="Update"
                                class="px-6 py-2 rounded-lg bg-orange-500 hover:bg-orange-600 text-white text-sm font-medium transition-colors">
                            Update
                        </button>
                        <button type="button" name="Submit2" onclick="window.close();"
                                class="px-6 py-2 rounded-lg border border-neutral-300 dark:border-neutral-700 text-neutral-700 dark:text-neutral-200 text-sm font-medium hover:bg-neutral-100 dark:hover:bg-neutral-800 transition-colors">
                            Cancel
                        </button>
                    </div>
                </form>
            <?php } else { ?>
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl p-10 text-center text-neutral-500 dark:text-neutral-400 text-sm">
                    Please select a designation first.
                </div>
            <?php } ?>

        </main>
    </div>
</div>

</body>
<script>
    function checkAll(field){
        for (let i = 0; i < field.length; i++) field[i].checked = true;
    }
    function uncheckAll(field){
        for (let i = 0; i < field.length; i++) field[i].checked = false;
    }

    // Dark mode toggle
    const toggle = document.getElementById('themeToggle');
    const sun = document.getElementById('iconSun');
    const moon = document.getElementById('iconMoon');
    if (toggle) {
        toggle.addEventListener('click', () => {
            document.documentElement.classList.toggle('dark');
            const isDark = document.documentElement.classList.contains('dark');
            sun && sun.classList.toggle('hidden', isDark);
            moon && moon.classList.toggle('hidden', !isDark);
        });
    }

    // Mobile sidebar slide toggle
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const menuBtn = document.getElementById('menuBtn');
    const closeSidebarBtn = document.getElementById('closeSidebarBtn');
    function openSidebar(){ sidebar.classList.remove('-translate-x-full'); overlay.classList.remove('hidden'); }
    function closeSidebar(){ sidebar.classList.add('-translate-x-full'); overlay.classList.add('hidden'); }
    if (menuBtn) menuBtn.addEventListener('click', openSidebar);
    if (overlay) overlay.addEventListener('click', closeSidebar);
    if (closeSidebarBtn) closeSidebarBtn.addEventListener('click', closeSidebar);
</script>
</html>