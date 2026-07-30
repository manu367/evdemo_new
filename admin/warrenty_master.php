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
    <?php include "./component/head.php";?>
</head>
<body class="bg-neutral-100 dark:bg-neutral-950 text-neutral-900 dark:text-neutral-100 font-sans text-[13.5px] antialiased transition-colors">
<?php include "./component/toastmessge.php" ?>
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
                        <h1 class="text-[19px] sm:text-[21px] m-0 font-extrabold tracking-[-0.01em]">Warrenty Master</h1>
                        <p class="mt-0.5 mb-0 text-[12.5px] text-neutral-400"> Create users, assign roles, and manage module permissions across the system.</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <button class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-neutral-900 dark:text-white whitespace-nowrap hover:bg-neutral-100 dark:hover:bg-neutral-700 transition-colors [&_svg]:w-[15px] [&_svg]:h-[15px]">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 16V4M7 9l5-5 5 5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 16v3a2 2 0 002 2h12a2 2 0 002-2v-3" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
                        Bulk Uploads
                        <svg viewBox="0 0 24 24" fill="none" width="12" height="12"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button onclick="openAddPartModal(this)" data-target="addModalOverlay" class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold bg-brand text-white whitespace-nowrap hover:bg-brand-dark transition-colors [&_svg]:w-[15px] [&_svg]:h-[15px]">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
                        Add Warrenty
                    </button>
                </div>
            </div>
            <?php include "./component/c-warrenty-master-parttables.php" ?>
            <?php include "./component/c-warrenty-master-addmodel.php" ?>
            <?php include "./component/c-warrenty-master-viewmodel.php" ?>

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
<?php include "./component/footer.php";?>
<script>
    updateProgressBar('addwarrentyForm', 'alProgressRing', 'alProgressText', 'alFootHint');
    UpdateViewProgressBar('updatewarrentyform', 'alProgressRingu', 'alProgressTextU', 'alFootHint_u');
</script>
</body>
</html>
