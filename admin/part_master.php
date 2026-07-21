<?php
include "../includes/config.php";
$total_parts="SELECT count(*) as total FROM `part_master`";
$active_parts=$total_parts." where status='A'";
$inative_parts=$total_parts." where status !='A'";
$spare_part=$total_parts."  WHERE type=1;";
$finished_goods=$total_parts."  WHERE type=7;";
$moq=$total_parts."  WHERE moq != null AND moq <> '';";


$total_parts=mysqli_fetch_assoc(mysqli_query($link1,$total_parts));
$active_parts=mysqli_fetch_assoc(mysqli_query($link1,$active_parts));
$inative_parts=mysqli_fetch_assoc(mysqli_query($link1,$inative_parts));
$spare_part=mysqli_fetch_assoc(mysqli_query($link1,$spare_part));
$finished_goods=mysqli_fetch_assoc(mysqli_query($link1,$finished_goods));
$moq=mysqli_fetch_assoc(mysqli_query($link1,$moq));

if(isset($_REQUEST['partid'])){
    var_dump($_REQUEST['partid']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Part Master · Lexcare by Lectrix</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: '#e2231a',
                        'brand-dark': '#b81810',
                    }
                }
            }
        }
    </script>
    <style>
        #toastContainer > div{
            animation: toastIn .35s ease;
        }

        @keyframes toastIn{
            from{
                opacity:0;
                transform:translateX(80px);
            }
            to{
                opacity:1;
                transform:translateX(0);
            }
        }
    </style>
</head>
<body class="bg-neutral-100 dark:bg-neutral-950 text-neutral-900 dark:text-neutral-100 font-sans text-[13.5px] antialiased transition-colors">
<div class="flex min-h-screen">

    <?php include "./component/leftnav.php" ?>
    <!-- ============ MAIN ============ -->
    <div class="flex-1 min-w-0 flex flex-col w-full">

        <?php include "./component/header.php" ?>

        <!-- Content -->
        <div class="px-4 sm:px-[26px] pt-[22px] pb-[60px] max-w-[1480px] w-full mx-auto">

            <!-- Page head -->
            <div class="flex items-end justify-between gap-4 mb-[18px] flex-wrap">
                <div class="flex items-center gap-[11px]">
                    <div class="w-[38px] h-[38px] rounded-[10px] bg-red-50 dark:bg-red-950/40 text-brand flex items-center justify-center shrink-0">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M5 17h14M6 17l1.2-6.5A2 2 0 019.2 9h5.6a2 2 0 011.97 1.5L18 17M8 9l1-3.5A2 2 0 0111 4h2a2 2 0 011.94 1.5L16 9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><circle cx="8" cy="17" r="1.6" stroke="currentColor" stroke-width="1.7"/><circle cx="16" cy="17" r="1.6" stroke="currentColor" stroke-width="1.7"/></svg>
                    </div>
                    <div>
                        <h1 class="text-[19px] sm:text-[21px] m-0 font-extrabold tracking-[-0.01em]">Part Master</h1>
                        <p class="mt-0.5 mb-0 text-[12.5px] text-neutral-400">Master catalogue of spare parts, finished goods and smart packs across all products</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <?php include "component_partmaster/bulkupload.php" ?>

                    <button onclick="openAddPartModal(this)" data-target="addModalOverlay"
                            class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold bg-brand text-white whitespace-nowrap hover:bg-brand-dark transition-colors [&_svg]:w-[15px] [&_svg]:h-[15px]">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
                        Add Part
                    </button>
                </div>
            </div>

            <!-- KPI cards -->
            <div class="grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-5 gap-3 mb-[18px]">

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-[10px] p-[14px] shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="text-[11.5px] text-neutral-500 dark:text-neutral-400 font-bold">Total Parts</div>
                        <div class="w-[26px] h-[26px] rounded-[7px] flex items-center justify-center shrink-0 bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 [&_svg]:w-[14px] [&_svg]:h-[14px]">
                            <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M4 9h16" stroke="currentColor" stroke-width="1.7"/></svg>
                        </div>
                    </div>
                    <div class="text-[23px] font-extrabold mt-[9px] tracking-[-0.01em]"><?=$total_parts['total']?></div>
                    <div style="display: none" class="text-[11px] text-neutral-400 mt-[5px]">5 products</div>
                </div>

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-[10px] p-[14px] shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="text-[11.5px] text-neutral-500 dark:text-neutral-400 font-bold">Active Parts</div>
                        <div class="w-[26px] h-[26px] rounded-[7px] flex items-center justify-center shrink-0 bg-green-50 dark:bg-green-950/40 text-green-600 dark:text-green-400 [&_svg]:w-[14px] [&_svg]:h-[14px]">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                    </div>
                    <div class="text-[23px] font-extrabold mt-[9px] tracking-[-0.01em]"><?=$active_parts['total']?></div>
                    <div class="text-[11px] text-neutral-400 mt-[5px]"><?=$inative_parts['total']?> inactive</div>
                </div>

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-[10px] p-[14px] shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="text-[11.5px] text-neutral-500 dark:text-neutral-400 font-bold">Spares</div>
                        <div class="w-[26px] h-[26px] rounded-[7px] flex items-center justify-center shrink-0 bg-violet-50 dark:bg-violet-950/40 text-violet-600 dark:text-violet-400 [&_svg]:w-[14px] [&_svg]:h-[14px]">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M14.7 6.3a4 4 0 00-5.4 5.4l-6 6 2 2 6-6a4 4 0 005.4-5.4l-2.2 2.2-2-2 2.2-2.2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                        </div>
                    </div>
                    <div class="text-[23px] font-extrabold mt-[9px] tracking-[-0.01em]"><?=$spare_part['total']?></div>
                    <div style="display:none" class="text-[11px] text-neutral-400 mt-[5px]">71% of catalogue</div>
                </div>

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-[10px] p-[14px] shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="text-[11.5px] text-neutral-500 dark:text-neutral-400 font-bold">Finished Goods &amp; Packs</div>
                        <div class="w-[26px] h-[26px] rounded-[7px] flex items-center justify-center shrink-0 bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 [&_svg]:w-[14px] [&_svg]:h-[14px]">
                            <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="7" width="16" height="13" rx="1.5" stroke="currentColor" stroke-width="1.6"/><path d="M9 7V5a3 3 0 016 0v2" stroke="currentColor" stroke-width="1.6"/></svg>
                        </div>
                    </div>
                    <div class="text-[23px] font-extrabold mt-[9px] tracking-[-0.01em]"><?=$finished_goods['total']?></div>
                    <div class="text-[11px] text-neutral-400 mt-[5px]">Finish Good + Smart Pack</div>
                </div>

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-[10px] p-[14px] shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="text-[11.5px] text-neutral-500 dark:text-neutral-400 font-bold">MOQ Not Set</div>
                        <div class="w-[26px] h-[26px] rounded-[7px] flex items-center justify-center shrink-0 bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 [&_svg]:w-[14px] [&_svg]:h-[14px]">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3l9 16H3L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M12 9v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><circle cx="12" cy="16" r=".9" fill="currentColor"/></svg>
                        </div>
                    </div>
                    <div class="text-[23px] font-extrabold mt-[9px] tracking-[-0.01em]"><?=$moq['total']?></div>
                    <div class="text-[11px] text-neutral-400 mt-[5px]">Needs reorder threshold</div>
                </div>

            </div>

            <?php include "component_partmaster/parttables.php" ?>
            <?php include "component_partmaster/addpart_model.php" ?>
            <?php include "component_partmaster/view_edit_part_model.php" ?>

        </div>
    </div>
</div>

<!-- Toast Container -->
<div id="toastContainer" class="fixed top-5 right-5 z-[9999] space-y-3">

    <!-- Success Toast -->
    <div id="successToast"
         class="hidden flex items-center gap-3 w-[360px] rounded-xl border border-green-200 bg-white shadow-xl p-4">

        <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-circle-check text-green-600 text-lg"></i>
        </div>

        <div class="flex-1">
            <h4 class="font-semibold text-green-700">Success</h4>
            <p class="text-sm text-gray-600 mt-1" id="successMessage">
                Part has been saved successfully.
            </p>
        </div>

        <button onclick="closeToast('successToast')" class="text-gray-400 hover:text-gray-700">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

    <!-- Error Toast -->
    <div id="errorToast"
         class="hidden flex items-center gap-3 w-[360px] rounded-xl border border-red-200 bg-white shadow-xl p-4">

        <div class="w-10 h-10 rounded-full bg-red-100 flex items-center justify-center flex-shrink-0">
            <i class="fa-solid fa-circle-xmark text-red-600 text-lg"></i>
        </div>

        <div class="flex-1">
            <h4 class="font-semibold text-red-700">Error</h4>
            <p class="text-sm text-gray-600 mt-1" id="errorMessage">
                Something went wrong.
            </p>
        </div>

        <button onclick="closeToast('errorToast')" class="text-gray-400 hover:text-gray-700">
            <i class="fa-solid fa-xmark"></i>
        </button>
    </div>

</div>
<script src="../js/global.js"></script>
<script src="../js/part-master.js"></script>
<script>
    function showSuccess(message) {

        $("#errorToast").addClass("hidden");

        $("#successMessage").text(message);

        $("#successToast")
            .removeClass("hidden")
            .hide()
            .fadeIn(250);

        setTimeout(function () {
            $("#successToast").fadeOut(300, function () {
                $(this).addClass("hidden");
            });
        }, 4000);
    }

    function showError(message) {

        $("#successToast").addClass("hidden");

        $("#errorMessage").text(message);

        $("#errorToast")
            .removeClass("hidden")
            .hide()
            .fadeIn(250);

        setTimeout(function () {
            $("#errorToast").fadeOut(300, function () {
                $(this).addClass("hidden");
            });
        }, 4000);
    }

    function closeToast(id){
        $("#" + id).fadeOut(200,function(){
            $(this).addClass("hidden");
        });
    }

    <?php if(isset($_GET['msg'])){ ?>
    showSuccess("<?= htmlspecialchars($_GET['msg']) ?>");
    <?php } ?>

    <?php if(isset($_GET['error'])){ ?>
    showError("<?= htmlspecialchars($_GET['error']) ?>");
    <?php } ?>

</script>
</body>
</html>