<?php
include "../includes/config.php";
global $link1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>location Master · Lexcare by Lectrix</title>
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
                        <h1 class="text-[19px] sm:text-[21px] m-0 font-extrabold tracking-[-0.01em]">location Master</h1>
                        <p class="mt-0.5 mb-0 text-[12.5px] text-neutral-400">Master catalogue of spare parts, finished goods and smart packs across all products</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <?php include "component_locationmaster/bulkupload.php" ?>

                    <button onclick="openAddPartModal(this)" data-target="addModalOverlay"
                            class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold bg-brand text-white whitespace-nowrap hover:bg-brand-dark transition-colors [&_svg]:w-[15px] [&_svg]:h-[15px]">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
                        Add Locations
                    </button>
                </div>
            </div>

            <?php include "component_locationmaster/parttables.php" ?>
            <?php include "component_locationmaster/addlocation_model.php" ?>
            <?php include "component_locationmaster/view_edit_location_model.php" ?>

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
<script>
    function openAddPartModal(element) {
        const targetId = element.dataset.target;
        const overlay = document.getElementById(targetId);
        if (!overlay) return;

        document.querySelectorAll('.modal-overlay:not(.hidden)').forEach(el => {
            if (el.id !== targetId) {
                el.classList.add("hidden");
                el.classList.remove("flex");
            }
        });

        overlay.classList.remove("hidden");
        overlay.classList.add("flex");
        document.body.classList.add("overflow-hidden");
    }

    function closeAddPartModal(element) {
        const overlay = element.closest ? element.closest('.modal-overlay') : element;
        if (!overlay) return;
        overlay.classList.add("hidden");
        overlay.classList.remove("flex");
        document.body.classList.remove("overflow-hidden");
    }
</script>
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