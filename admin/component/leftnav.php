<?php
global $link1;
if ($_SESSION['userid'] == "admin") {
    $arr_nav = array();

    $tab_array = getTabRights($_SESSION['userid'], $link1);

    // ---- home directory depends on user type (same as original) ----
    $hmdir = ($_SESSION['utype'] == "ASP") ? "asp" : "admin";

    // ---- profile display info ----
    $display_name = (isset($_SESSION['uname']) && $_SESSION['uname'] != '') ? $_SESSION['uname'] : $_SESSION['userid'];
    $initials     = strtoupper(substr($display_name, 0, 2));
    ?>
    <aside id="sidebar" class="w-[246px] shrink-0 bg-white dark:bg-neutral-900 border-r border-neutral-200 dark:border-neutral-800 flex flex-col fixed inset-y-0 left-0 z-40 h-screen -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:z-auto lg:sticky lg:top-0">

        <!-- Brand + mobile close button -->
        <div class="flex items-center gap-2.5 px-[18px] pt-[18px] pb-[14px] border-b border-neutral-200 dark:border-neutral-800">
            <div class="w-[38px] h-[38px] rounded-[10px] shrink-0 flex items-center justify-center shadow-[0_4px_10px_-4px_rgba(226,35,26,.55)] bg-gradient-to-br from-brand to-brand-dark">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M13 2 4 14h6l-1 8 9-12h-6l1-8Z" fill="#fff"/></svg>
            </div>
            <div>
                <div class="text-[16px] font-extrabold tracking-[-0.01em]">Lexcare</div>
                <div class="text-[10.5px] text-neutral-400 font-bold uppercase tracking-[.08em] mt-px">by Lectrix</div>
            </div>
            <!-- Mobile-only hamburger to OPEN the sidebar (hidden here; toggle it from your topbar by targeting #sidebarMenuBtn's job — see script below) -->
            <button id="sidebarMenuBtn" class="hidden fixed top-3 left-3 z-50 w-9 h-9 rounded-[9px] border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 flex items-center justify-center text-neutral-600 dark:text-neutral-300 shadow-sm">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
            </button>
            <!-- Mobile-only close button (inside the sidebar itself) -->
            <button id="closeSidebarBtn" class="ml-auto lg:hidden w-8 h-8 rounded-[8px] flex items-center justify-center text-neutral-500 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-neutral-800">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
            </button>
        </div>

        <!-- Dynamic menu -->
        <nav class="flex-1 overflow-y-auto p-3" id="menu-content">

            <?php
            // ---- welcome line (kept from original logic, shown above the menu) ----

            // ---- HOME link ----
            $home_active = isset($_REQUEST['pid'])?($_REQUEST['pid'] == "home" && $_REQUEST['hid'] == "home"):false;
            $arr_nav[] = "homeadmin";
            ?>
            <a href="../<?= $hmdir ?>/welcome.php?pid=homeadmin&hid=home"
               class="flex items-center gap-2.5 px-[10px] py-[9px] rounded-[8px] mb-0.5 text-[13px] font-semibold transition-colors
                      <?= $home_active
                   ? 'text-brand bg-red-50 dark:bg-red-950/40'
                   : 'text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white'; ?>">
                <span class="w-[17px] h-[17px] shrink-0 flex items-center justify-center">
                    <i class="fa fa-home fa-lg"></i>
                </span>
                Dashboard
            </a>

            <?php
            $res_maintab = mysqli_query($link1, "select maintabname , maintabicon from tab_master where status = '1' and active=1 and tabfor='admin' group by maintabname order by maintabseq") or die("error1" . mysqli_error($link1));
            $num_maintab = mysqli_num_rows($res_maintab);
            $operations = ['Summery Report', 'Approvals', 'Uploads', 'Reports'];
            $printedOperations = false;

            if ($num_maintab > 0) {
                $i = 1;
                while ($row_maintab = mysqli_fetch_array($res_maintab)) {

                    if (!$printedOperations && in_array($row_maintab['maintabname'], $operations, true)) {
                        echo '<div class="mx-[10px] mt-[14px] mb-[6px] text-[10px] font-extrabold uppercase tracking-[0.09em] text-neutral-500 dark:text-neutral-400">Operations</div>';
                        $printedOperations = true;
                    }

                    $group_has_active = isset($_REQUEST['hid'])?($_REQUEST['hid'] == $row_maintab['maintabname']):false;
                    $icon=$row_maintab['maintabicon'];
                    ?>
                    <div class="menu-group" data-group="g<?= $i ?>">
                        <!-- Main tab button -->
                        <button type="button"
                                class="menu-toggle w-full flex items-center gap-2.5 px-[10px] py-[9px] rounded-[8px] mb-0.5 text-[13px] font-semibold transition-colors
                                       <?= $group_has_active
                                    ? 'text-brand bg-red-50 dark:bg-red-950/40'
                                    : 'text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white'; ?>">
                            <span class="w-[17px] h-[17px] shrink-0 flex items-center justify-center">
                                <i class="fa <?= $icon ?> fa-lg"></i>
                            </span>
                            <span class="truncate"><?= $row_maintab['maintabname'] ?></span>
                            <span class="menu-arrow ml-auto w-[13px] h-[13px] shrink-0 transition-transform duration-200 <?= $group_has_active ? 'rotate-90' : ''; ?>">
                                <svg viewBox="0 0 24 24" fill="none"><path d="M9 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </span>
                        </button>

                        <!-- Sub tab list -->
                        <div class="menu-submenu pl-[29px] my-0.5 mb-2 flex-col gap-px <?= $group_has_active ? 'flex' : 'hidden'; ?>">
                            <?php

                            $res_subtab = mysqli_query($link1, "select tabid , subtabname , subtabicon , filename from tab_master where status = '1' and tabfor='admin' and maintabname = '" . $row_maintab['maintabname'] . "' order by subtabseq");
                            $num_subtab = mysqli_num_rows($res_subtab);


                            if ($num_subtab > 0) {
                                while ($row_subtab = mysqli_fetch_array($res_subtab)) {
                                    // only show sub-tab if user has explicit rights to it
                                    if ( isset($tab_array[$row_subtab['tabid']]) && $tab_array[$row_subtab['tabid']] == 1) {
                                        $arr_nav[] = $row_subtab['tabid'];
                                        $sub_active = isset($_REQUEST['pid'])?($_REQUEST['pid'] == $row_subtab['tabid'] && $_REQUEST['hid'] == $row_maintab['maintabname']):false;
                                        ?>
                                        <a href="<?= $row_subtab['filename']; ?>.php?pid=<?= $row_subtab['tabid'] ?>&hid=<?= $row_maintab['maintabname'] ?>"
                                           class="flex items-center gap-1.5 px-[10px] py-[7px] rounded-[7px] text-[12.5px] font-semibold border-l-2
                                                  <?= $sub_active
                                               ? 'bg-red-50 dark:bg-red-950/40 text-brand border-brand'
                                               : 'border-transparent text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white'; ?>">
                                            <span><?= $row_subtab['subtabname'] ?></span>
                                        </a>
                                        <?php
                                    }
                                }
                            }
                            ?>
                        </div>
                    </div>
                    <?php
                    $i++;
                }
            }
            ?>
        </nav>

        <!-- Profile + logout -->
        <div class="p-3 border-t border-neutral-200 dark:border-neutral-800">
            <div class="flex items-center gap-[9px] px-[9px] py-2 rounded-[9px]">
                <div class="w-8 h-8 rounded-full shrink-0 text-white flex items-center justify-center font-extrabold text-[12px] bg-gradient-to-br from-brand to-brand-dark"><?= $initials; ?></div>
                <div class="min-w-0">
                    <div class="text-[12.5px] font-bold truncate"><?= htmlspecialchars($display_name); ?></div>
                    <div class="text-[10.5px] text-neutral-400"><?= htmlspecialchars($_SESSION['userid']); ?></div>
                </div>
            </div>
            <a href="../logout.php" class="mt-2 w-full flex items-center justify-center gap-[7px] p-2 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-transparent text-neutral-600 dark:text-neutral-300 text-[12px] font-bold hover:bg-red-50 dark:hover:bg-red-950/40 hover:text-brand hover:border-transparent transition-colors">
                <i class="fa fa-power-off fa-lg"></i>
                Logout
            </a>
        </div>
    </aside>

    <!-- Dark overlay behind the sidebar on mobile -->
    <div id="sidebarOverlay" class="fixed inset-0 bg-black/50 z-30 hidden lg:hidden"></div>

    <script>
        (function () {

            /* ---------- 1. Mobile slide sidebar ---------- */
            var sidebar  = document.getElementById('sidebar');
            var overlay  = document.getElementById('sidebarOverlay');
            var openBtn  = document.getElementById('sidebarMenuBtn');
            var closeBtn = document.getElementById('closeSidebarBtn');

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            }
            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }

            if (openBtn)  openBtn.addEventListener('click', openSidebar);
            if (closeBtn) closeBtn.addEventListener('click', closeSidebar);
            if (overlay)  overlay.addEventListener('click', closeSidebar);

            /* ---------- 2. Accordion menu + active state ---------- */
            var ACTIVE_TOGGLE   = ['text-brand', 'bg-red-50', 'dark:bg-red-950/40'];
            var INACTIVE_TOGGLE = ['text-neutral-600', 'dark:text-neutral-300', 'hover:bg-neutral-100', 'dark:hover:bg-neutral-800', 'hover:text-neutral-900', 'dark:hover:text-white'];

            var groups = document.querySelectorAll('.menu-group');

            function setGroupState(group, isOpen) {
                var toggle  = group.querySelector('.menu-toggle');
                var submenu = group.querySelector('.menu-submenu');
                var arrow   = group.querySelector('.menu-arrow');

                if (isOpen) {
                    submenu.classList.remove('hidden');
                    submenu.classList.add('flex');
                    arrow.classList.add('rotate-90');
                    toggle.classList.remove.apply(toggle.classList, INACTIVE_TOGGLE);
                    toggle.classList.add.apply(toggle.classList, ACTIVE_TOGGLE);
                } else {
                    submenu.classList.add('hidden');
                    submenu.classList.remove('flex');
                    arrow.classList.remove('rotate-90');
                    toggle.classList.remove.apply(toggle.classList, ACTIVE_TOGGLE);
                    toggle.classList.add.apply(toggle.classList, INACTIVE_TOGGLE);
                }
            }

            groups.forEach(function (group) {
                var toggle = group.querySelector('.menu-toggle');
                toggle.addEventListener('click', function () {
                    var submenu = group.querySelector('.menu-submenu');
                    var isCurrentlyOpen = !submenu.classList.contains('hidden');

                    groups.forEach(function (g) { setGroupState(g, false); });

                    if (!isCurrentlyOpen) {
                        setGroupState(group, true);
                    }
                });
            });

        })();
    </script>
    <?php
    // ---------------- PERMISSION GUARD (same as original tab_master logic) ----------------
    if ( isset($_REQUEST['pid']) && $_REQUEST["pid"] != "") {
        if (in_array($_REQUEST["pid"], $arr_nav)) {
            // user has rights to this tab, continue normally
        } else {
            session_destroy();
            $msg = '3';
            header("Location:../index.php?msg=" . $msg);
            exit;
        }
    }

}
else {
    session_destroy();
    $msg = '3';
    header("Location:../index.php?msg=" . $msg);
    exit;
}
?>