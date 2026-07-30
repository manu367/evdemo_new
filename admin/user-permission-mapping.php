<?php
include "../includes/config.php";
global $link1;

if(!isset($_REQUEST['userid']) || isset($_REQUEST['userid']) && empty($_REQUEST['userid'])){
    echo '<div class="flex items-center justify-center py-16">
    <div class="max-w-xl w-full bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-2xl shadow-sm p-8 text-center">

        <!-- Icon -->
        <div class="mx-auto w-20 h-20 rounded-full bg-red-100 dark:bg-red-900/20 flex items-center justify-center">
            <i class="fa-solid fa-lock text-4xl text-red-600"></i>
        </div>

        <!-- Heading -->
        <h2 class="mt-6 text-2xl font-bold text-neutral-900 dark:text-white">
            Access Restricted
        </h2>

        <!-- Description -->
        <p class="mt-3 text-[14px] leading-6 text-neutral-600 dark:text-neutral-400">
            You are not authorised to access this page directly.
            Please navigate using the application menu or contact your administrator
            if you believe this is an error.
        </p>

        <!-- Divider -->
        <div class="my-6 border-t border-neutral-200 dark:border-neutral-800"></div>

        <!-- Info -->
        <div class="bg-neutral-50 dark:bg-neutral-800 rounded-lg p-4 text-left">
            <div class="flex items-start gap-3">
                <i class="fa-solid fa-circle-info text-red-600 mt-1"></i>
                <div>
                    <p class="font-semibold text-neutral-800 dark:text-neutral-100">
                        Why am I seeing this?
                    </p>
                    <p class="text-sm text-neutral-600 dark:text-neutral-400 mt-1">
                        This page cannot be opened directly. It must be accessed
                        through the authorised navigation flow after successful
                        authentication.
                    </p>
                </div>
            </div>
        </div>

        <!-- Buttons -->
        <div class="mt-8 flex flex-col sm:flex-row justify-center gap-3">
            <button onclick="history.back()"
                class="px-5 py-2.5 rounded-lg border border-neutral-300 dark:border-neutral-700 hover:bg-neutral-100 dark:hover:bg-neutral-800 transition">
                <i class="fa-solid fa-arrow-left mr-2"></i>
                Go Back
            </button>

            <a href="dashboard.php"
                class="px-5 py-2.5 rounded-lg bg-red-600 hover:bg-red-700 text-white transition">
                <i class="fa-solid fa-house mr-2"></i>
                Dashboard
            </a>
        </div>

    </div>
</div>';
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Master · Lexcare by Lectrix</title>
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

            <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl p-5">

                <!-- Tabs -->
                <div class="flex flex-wrap items-center gap-6 border-b border-neutral-200 dark:border-neutral-800 pb-3 mb-5">
                    <button type="button" class="tab-btn active-tab flex items-center gap-2 pb-2 text-[13.5px] font-semibold" data-tab="master">
                        <i class="fa-solid fa-database"></i> Master
                    </button>
                    <button type="button" class="tab-btn flex items-center gap-2 pb-2 text-[13.5px] font-semibold" data-tab="region">
                        <i class="fa-solid fa-gear"></i> Locations
                    </button>
                    <button type="button" class="tab-btn flex items-center gap-2 pb-2 text-[13.5px] font-semibold" data-tab="location">
                        <i class="fa-solid fa-landmark"></i> States
                    </button>
                    <button type="button"  class="tab-btn flex items-center gap-2 pb-2 text-[13.5px] font-semibold" data-tab="product">
                        <i class="fa-solid fa-briefcase"></i> Report Master Rights
                    </button>
                </div>

                <!-- Tab contents -->
                <div class="tab-content" id="tab-master">
                    <?php include "./component/c-permission-master-tab-masters.php" ?>
                </div>

                <div class="tab-content hidden" id="tab-region">
                    <?php include "./component/c-permission-master-tab-locations.php" ?>
                </div>

                <div class="tab-content hidden" id="tab-location">
                    <?php include "./component/c-permission-master-tab-states.php" ?>
                </div>

                <div class="tab-content hidden" id="tab-product">
                    <?php include "./component/c-permission-master-tab-reported-master-right.php" ?>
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

    // Simple tab switching
    const tabBtns = document.querySelectorAll('.tab-btn');
    tabBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            tabBtns.forEach(b => b.classList.remove('active-tab'));
            btn.classList.add('active-tab');

            document.querySelectorAll('.tab-content').forEach(c => c.classList.add('hidden'));
            document.getElementById('tab-' + btn.dataset.tab).classList.remove('hidden');
        });
    });
</script>

<style>
    .tab-btn { color: #6b7280; border-bottom: 2px solid transparent; }
    .tab-btn.active-tab { color: #e2231a; border-bottom-color: #e2231a; }
</style>

</body>
</html>