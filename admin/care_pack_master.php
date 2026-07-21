<?php
include "../includes/config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Part Master · Lexcare by Lectrix</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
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
                    <button class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-neutral-900 dark:text-white whitespace-nowrap hover:bg-neutral-100 dark:hover:bg-neutral-700 transition-colors [&_svg]:w-[15px] [&_svg]:h-[15px]">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 16V4M7 9l5-5 5 5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 16v3a2 2 0 002 2h12a2 2 0 002-2v-3" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
                        Bulk Uploads
                        <svg viewBox="0 0 24 24" fill="none" width="12" height="12"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold bg-brand text-white whitespace-nowrap hover:bg-brand-dark transition-colors [&_svg]:w-[15px] [&_svg]:h-[15px]">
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
                    <div class="text-[23px] font-extrabold mt-[9px] tracking-[-0.01em]">42</div>
                    <div class="text-[11px] text-neutral-400 mt-[5px]">5 products</div>
                </div>

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-[10px] p-[14px] shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="text-[11.5px] text-neutral-500 dark:text-neutral-400 font-bold">Active Parts</div>
                        <div class="w-[26px] h-[26px] rounded-[7px] flex items-center justify-center shrink-0 bg-green-50 dark:bg-green-950/40 text-green-600 dark:text-green-400 [&_svg]:w-[14px] [&_svg]:h-[14px]">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                    </div>
                    <div class="text-[23px] font-extrabold mt-[9px] tracking-[-0.01em]">38</div>
                    <div class="text-[11px] text-neutral-400 mt-[5px]">4 inactive</div>
                </div>

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-[10px] p-[14px] shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="text-[11.5px] text-neutral-500 dark:text-neutral-400 font-bold">Spares</div>
                        <div class="w-[26px] h-[26px] rounded-[7px] flex items-center justify-center shrink-0 bg-violet-50 dark:bg-violet-950/40 text-violet-600 dark:text-violet-400 [&_svg]:w-[14px] [&_svg]:h-[14px]">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M14.7 6.3a4 4 0 00-5.4 5.4l-6 6 2 2 6-6a4 4 0 005.4-5.4l-2.2 2.2-2-2 2.2-2.2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/></svg>
                        </div>
                    </div>
                    <div class="text-[23px] font-extrabold mt-[9px] tracking-[-0.01em]">30</div>
                    <div class="text-[11px] text-neutral-400 mt-[5px]">71% of catalogue</div>
                </div>

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-[10px] p-[14px] shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="text-[11.5px] text-neutral-500 dark:text-neutral-400 font-bold">Finished Goods &amp; Packs</div>
                        <div class="w-[26px] h-[26px] rounded-[7px] flex items-center justify-center shrink-0 bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 [&_svg]:w-[14px] [&_svg]:h-[14px]">
                            <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="7" width="16" height="13" rx="1.5" stroke="currentColor" stroke-width="1.6"/><path d="M9 7V5a3 3 0 016 0v2" stroke="currentColor" stroke-width="1.6"/></svg>
                        </div>
                    </div>
                    <div class="text-[23px] font-extrabold mt-[9px] tracking-[-0.01em]">12</div>
                    <div class="text-[11px] text-neutral-400 mt-[5px]">Finish Good + Smart Pack</div>
                </div>

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-[10px] p-[14px] shadow-sm">
                    <div class="flex items-start justify-between">
                        <div class="text-[11.5px] text-neutral-500 dark:text-neutral-400 font-bold">MOQ Not Set</div>
                        <div class="w-[26px] h-[26px] rounded-[7px] flex items-center justify-center shrink-0 bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 [&_svg]:w-[14px] [&_svg]:h-[14px]">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3l9 16H3L12 3Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M12 9v4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/><circle cx="12" cy="16" r=".9" fill="currentColor"/></svg>
                        </div>
                    </div>
                    <div class="text-[23px] font-extrabold mt-[9px] tracking-[-0.01em]">25</div>
                    <div class="text-[11px] text-neutral-400 mt-[5px]">Needs reorder threshold</div>
                </div>

            </div>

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
</body>
</html>