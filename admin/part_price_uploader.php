<?php
include "../includes/config.php";
global $link1;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Master · Lexcare by Lectrix</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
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
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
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
                        <h1 class="text-[19px] sm:text-[21px] m-0 font-extrabold tracking-[-0.01em]">Part Price Uploader</h1>
                        <p class="mt-0.5 mb-0 text-[12.5px] text-neutral-400"> Create users, assign roles, and manage module permissions across the system.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 flex-wrap">
                </div>
            </div>

            <form action="../coresystem/PartMasterOperations.php" method="POST" enctype="multipart/form-data">

                <input type="hidden" name="pid" value="<?=htmlspecialchars($_REQUEST['pid'])?>">
                <input type="hidden" name="hid" value="<?=htmlspecialchars($_REQUEST['hid'])?>">

                <div class=" mx-auto">

                    <div class="rounded-2xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 shadow-sm overflow-hidden">

                        <!-- Header -->
                        <div class="px-6 py-5 border-b border-neutral-200 dark:border-neutral-700">

                            <div class="flex items-center justify-between flex-wrap gap-4">

                                <!-- Left -->
                                <div class="flex items-center gap-4">

                                    <div class="w-14 h-14 rounded-xl bg-red-50 dark:bg-red-950/40 text-brand flex items-center justify-center text-2xl">
                                        <i class="fa-solid fa-file-arrow-up"></i>
                                    </div>

                                    <div>
                                        <h2 class="text-lg font-bold">
                                            Upload Part Price File
                                        </h2>

                                        <p class="text-sm text-neutral-500 dark:text-neutral-400 mt-1">
                                            Upload a CSV or Excel file to update part prices in bulk.
                                        </p>
                                    </div>

                                </div>

                                <!-- Right -->
                                <a href="../template/partmaster/part_master_uploader.xlsx"
                                   download
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg
                  border border-neutral-300 dark:border-neutral-700
                  bg-white dark:bg-neutral-800
                  text-neutral-700 dark:text-neutral-200
                  hover:bg-neutral-100 dark:hover:bg-neutral-700
                  transition">

                                    <i class="fa-solid fa-file-excel text-green-600"></i>

                                    Download Template

                                </a>

                            </div>

                        </div>

                        <!-- Body -->
                        <div class="p-8">

                            <label
                                class="flex flex-col items-center justify-center w-full h-72 border-2 border-dashed border-neutral-300 dark:border-neutral-600 rounded-2xl cursor-pointer hover:border-brand hover:bg-red-50/40 dark:hover:bg-red-950/20 transition">

                                <div class="flex flex-col items-center">

                                    <div class="w-20 h-20 rounded-full bg-red-100 dark:bg-red-950/40 text-brand flex items-center justify-center text-4xl mb-5">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                    </div>

                                    <h3 class="text-lg font-semibold">
                                        Click to Upload
                                    </h3>

                                    <p class="mt-2 text-sm text-neutral-500 dark:text-neutral-400">
                                        CSV (.csv), Excel (.xls, .xlsx)
                                    </p>

                                    <p class="mt-1 text-xs text-neutral-400">
                                        Maximum file size: 20 MB
                                    </p>

                                </div>

                                <input
                                    id="uploadFile"
                                    name="price_file"
                                    type="file"
                                    accept=".csv,.xls,.xlsx"
                                    class="hidden">

                            </label>

                            <!-- Selected File -->
                            <div id="selectedFile"
                                 class="hidden mt-5 rounded-lg border border-green-200 dark:border-green-800 bg-green-50 dark:bg-green-900/20 px-4 py-3">

                                <div class="flex items-center gap-3">

                                    <i class="fa-solid fa-file-excel text-green-600 text-xl"></i>

                                    <div class="flex-1">

                                        <div id="fileName" class="font-semibold"></div>

                                        <div id="fileSize" class="text-xs text-neutral-500 dark:text-neutral-400"></div>

                                    </div>

                                </div>

                            </div>

                        </div>

                        <!-- Footer -->
                        <div class="px-6 py-5 border-t border-neutral-200 dark:border-neutral-700 flex justify-between flex-wrap gap-3">

                            <a href="javascript:history.back()"
                               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-900 hover:bg-neutral-100 dark:hover:bg-neutral-800 transition">

                                <i class="fa-solid fa-arrow-left"></i>
                                Back

                            </a>

                            <button
                                type="submit"
                                name="productform"
                                class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg bg-brand hover:bg-brand-dark text-white font-semibold shadow-lg shadow-red-500/20 transition">

                                <i class="fa-solid fa-upload"></i>
                                Upload File

                            </button>

                        </div>

                    </div>

                </div>

            </form>

        </div>
    </div>
</div>

<script>
    // Dark mode toggle
    const toggle = document.getElementById('themeToggle');
    const sun = document.getElementById('iconSun');
    const moon = document.getElementById('iconMoon');
    toggle.addEventListener('click', () => {
        document.documentElement.classList.toggle('dark');
        const isDark = document.documentElement.classList.contains('dark');
        sun.classList.toggle('hidden', isDark);
        moon.classList.toggle('hidden', !isDark);
    });

    // Mobile sidebar slide toggle
    const sidebar = document.getElementById('sidebar');
    const overlay = document.getElementById('sidebarOverlay');
    const menuBtn = document.getElementById('menuBtn');
    const closeSidebarBtn = document.getElementById('closeSidebarBtn');

    function openSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    }
    function closeSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }
    menuBtn.addEventListener('click', openSidebar);
    overlay.addEventListener('click', closeSidebar);
    closeSidebarBtn.addEventListener('click', closeSidebar);
</script>
<script>
    const uploadFile = document.getElementById("uploadFile");
    const selectedFile = document.getElementById("selectedFile");
    const fileName = document.getElementById("fileName");
    const fileSize = document.getElementById("fileSize");

    uploadFile.addEventListener("change", function () {

        if (this.files.length === 0) {
            selectedFile.classList.add("hidden");
            return;
        }

        const file = this.files[0];

        fileName.innerText = file.name;

        fileSize.innerText =
            (file.size / 1024 / 1024).toFixed(2) + " MB";

        selectedFile.classList.remove("hidden");

    });
</script>
</body>
</html>
