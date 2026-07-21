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
                        <h1 class="text-[19px] sm:text-[21px] m-0 font-extrabold tracking-[-0.01em]">User Master</h1>
                        <p class="mt-0.5 mb-0 text-[12.5px] text-neutral-400"> Create users, assign roles, and manage module permissions across the system.</p>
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
                        Add User
                    </button>
                </div>
            </div>


<!--            filter -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow border border-neutral-200 dark:border-neutral-800 p-5 mb-6">

                <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">

                    <!-- Search -->
                    <div class="xl:col-span-2">
                        <label class="text-xs font-semibold text-neutral-500 mb-2 block">
                            Search Username
                        </label>

                        <div class="relative">

                            <i class="fa fa-search absolute left-4 top-3.5 text-neutral-400"></i>

                            <input id="username"
                                    type="search"
                                    placeholder="Search username..."
                                    class="w-full rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-800 pl-11 pr-4 py-3 focus:ring-2 focus:ring-red-500 outline-none">

                        </div>

                    </div>

                    <!-- Location -->
                    <div>

                        <label class="text-xs font-semibold text-neutral-500 mb-2 block">
                            Location
                        </label>

                        <select id="location" class="w-full rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-800 px-4 py-3">
                            <option value="">-- Select User Type --</option>
                            <?php
                            $sql = "SELECT locationid,locationname FROM location_master WHERE status='A' ORDER BY locationname";
                            $result = mysqli_query($link1, $sql);

                            if ($result && mysqli_num_rows($result) > 0) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <option value="<?= $row['locationid']; ?>">
                                        <?= htmlspecialchars($row['locationname']); ?>
                                    </option>
                                    <?php
                                }
                            }
                            ?>
                        </select>

                    </div>

                    <!-- User Type -->
                    <div>
                        <label class="text-xs font-semibold text-neutral-500 mb-2 block">User Type</label>
                        <select id="designation" class="w-full rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-800 px-4 py-3">
                            <option value="">-- Select User Type --</option>
                            <?php
                            $sql = "SELECT * FROM designation_master WHERE status='A' ORDER BY dname";

                            $result = mysqli_query($link1, $sql);
                            if ($result) {
                                while ($row = mysqli_fetch_assoc($result)) {
                                    echo '<option value="' . $row['id'] . '">' . htmlspecialchars($row['dname']) . '</option>';
                                }
                            }
                            ?>
                        </select>

                    </div>

                    <!-- Button -->

                    <div class="flex items-end">

                        <button id="btnFilter" class="w-full bg-brand hover:bg-brand-dark text-white rounded-xl py-3 font-semibold transition">
                            <i class="fa fa-filter mr-2"></i>Apply Filter
                        </button>

                    </div>

                </div>

            </div>




            <!-- Table Card -->
            <div class="bg-white dark:bg-neutral-900 rounded-2xl shadow border border-neutral-200 dark:border-neutral-800 overflow-hidden">

                <!-- Top -->

                <div class="flex justify-between items-center p-5 border-b border-neutral-200 dark:border-neutral-800 flex-wrap gap-4">

                    <div class="flex items-center gap-3">

                <span class="text-sm text-neutral-500">Show</span>
                        <select class="rounded-lg border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-800 px-3 py-2">
                            <option>10</option>
                            <option>25</option>
                            <option>50</option>
                        </select>
                        <span class="text-sm text-neutral-500">
                    Entries
                </span>
                    </div>
                    <input
                            type="search"
                            placeholder="Search..."
                            class="rounded-xl border border-neutral-300 dark:border-neutral-700 bg-white dark:bg-neutral-800 px-4 py-2 w-64">
                </div>
                <!-- Table -->
                <div class="overflow-x-auto">
                    <table id="userTable" class="min-w-full">

                        <thead class="bg-neutral-100 dark:bg-neutral-800">

                        <tr class="text-left text-sm">

                            <th class="px-5 py-4">#</th>
                            <th class="px-5 py-4">Login ID</th>
                            <th class="px-5 py-4">User Name</th>
                            <th class="px-5 py-4">User Type</th>
                            <th class="px-5 py-4">Mobile</th>
                            <th class="px-5 py-4">City</th>
                            <th class="px-5 py-4">Location</th>
                            <th class="px-5 py-4">Status</th>
                            <th class="px-5 py-4 text-center">Action</th>

                        </tr>

                        </thead>

                        <tbody>
                        </tbody>

                    </table>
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

<script>
    $(function () {

        var table = $("#userTable").DataTable({
            processing: true,
            serverSide: true,
            searching: false,
            lengthChange: false,
            ordering: true,
            pageLength: 10,
            ajax: {
                url: "../pagination/admin-user-data-grid.php",
                type: "POST",
                data: function (d) {
                    d.username = $("#username").val();
                    d.location = $("#location").val();
                    d.designation = $("#designation").val();
                }
            },
            columnDefs: [
                {
                    targets: [7],
                    orderable: false
                }
            ]
        });
        $("#btnFilter").click(function () {
            table.ajax.reload();
        });
    });
</script>

<script>
    $(document).on("click", ".actionBtn", function(e){
        e.stopPropagation();
        $(".actionMenu").not($(this).next()).addClass("hidden");
        $(this).next(".actionMenu").toggleClass("hidden");
    });

    $(document).on("click", function(){
        $(".actionMenu").addClass("hidden");
    });
</script>
</body>
</html>
