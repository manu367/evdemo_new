<?php
include "../includes/config.php";
global $link1;
$row="";
$partid = 0;
$mappedProductIds = [];
if(isset($_REQUEST['partid']) && !empty($_REQUEST['partid'])){
    $partid = $_REQUEST['partid'];
    $sql="select partid,partname,partcode from part_master where partid='$partid'";
    $rs=mysqli_query($link1,$sql)or throw new Exception(mysqli_error($link1));
    $row=mysqli_fetch_array($rs);

    // Already mapped products for this part
    $sql_part = "SELECT productid FROM part_aaccess_product WHERE status = 'A' AND partid = ?";
    $stmt2 = mysqli_prepare($link1, $sql_part);
    mysqli_stmt_bind_param($stmt2, "i", $partid);
    mysqli_stmt_execute($stmt2);
    $rs_part = mysqli_stmt_get_result($stmt2);

    while ($p = mysqli_fetch_assoc($rs_part)) {
        $mappedProductIds[] = $p['productid'];
    }
    mysqli_stmt_close($stmt2);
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
                        <h1 class="text-[19px] sm:text-[21px] m-0 font-extrabold tracking-[-0.01em]">Product Mapping (<?=$row['partname']??''?>)</h1>
                        <p class="mt-0.5 mb-0 text-[12.5px] text-neutral-400">Master catalogue of spare parts, finished goods and smart packs across all products</p>
                    </div>
                </div>
                <div class="flex items-center gap-2.5 flex-wrap">
                    <button class="hidden inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-neutral-900 dark:text-white whitespace-nowrap hover:bg-neutral-100 dark:hover:bg-neutral-700 transition-colors [&_svg]:w-[15px] [&_svg]:h-[15px]">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 16V4M7 9l5-5 5 5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 16v3a2 2 0 002 2h12a2 2 0 002-2v-3" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
                        Bulk Uploads
                        <svg viewBox="0 0 24 24" fill="none" width="12" height="12"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    </button>
                    <button class="hidden inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold bg-brand text-white whitespace-nowrap hover:bg-brand-dark transition-colors [&_svg]:w-[15px] [&_svg]:h-[15px]">
                        <svg viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
                        Add Part
                    </button>
                </div>
            </div>
            <form id="productform" action="../coresystem/PartMasterOperations.php" method="post">
                <input type="hidden" name="product_mapping" value="1">
                <input type="hidden" name="partid" value="<?=$row['partid']?>">
                <input type="hidden" name="partname" value="<?=$row['partname']?>">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5">

                <?php
                $qry_usr = "SELECT productid, productname FROM product_master WHERE status='A' order by productid";
                $result = mysqli_query($link1, $qry_usr);

                while ($row = mysqli_fetch_array($result)) {
                    $isChecked = in_array((int)$row['productid'], $mappedProductIds, true);
                    ?>
                    <label
                            class="group cursor-pointer rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 shadow-sm hover:shadow-md hover:border-brand transition-all duration-200">

                        <div class="flex items-center gap-4 p-5">

                            <input
                                    type="checkbox"
                                    name="product[]"
                                    value="<?=$row['productid']?>"
                                    <?= $isChecked ? 'checked' : '' ?>
                                    class="w-5 h-5 accent-red-600 rounded">

                            <div class="flex-1">
                                <h3 class="font-semibold text-[15px] text-neutral-800 dark:text-neutral-100 group-hover:text-brand transition-colors">
                                    <?=htmlspecialchars($row['productname'])?>
                                </h3>

                                <p class="text-xs text-neutral-500 dark:text-neutral-400 mt-1">
                                    Product ID :
                                    <span class="font-medium"><?=$row['productid']?></span>
                                </p>
                            </div>

                            <div
                                    class="w-10 h-10 rounded-lg bg-red-50 dark:bg-red-900/30 flex items-center justify-center text-brand">

                                <i class="fa-solid fa-box"></i>

                            </div>

                        </div>

                    </label>

                    <?php
                }
                ?>


            </div>
            </form>
        </div>

        <div class="mt-8 m-4 mb-8 flex items-center justify-between flex-wrap gap-3">

            <!-- Back Button -->
            <a href="javascript:history.back()"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg
              border border-neutral-300 dark:border-neutral-700
              bg-white dark:bg-neutral-900
              text-neutral-700 dark:text-neutral-200
              hover:bg-neutral-100 dark:hover:bg-neutral-800
              transition-all duration-200">

                <i class="fa-solid fa-arrow-left"></i>
                Back
            </a>

            <!-- Right Buttons -->
            <div class="flex items-center gap-3">

                <button type="reset" form="productform"
                        class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg
                       border border-neutral-300 dark:border-neutral-700
                       bg-white dark:bg-neutral-900
                       text-neutral-700 dark:text-neutral-200
                       hover:bg-neutral-100 dark:hover:bg-neutral-800
                       transition-all duration-200">

                    <i class="fa-solid fa-rotate-left"></i>
                    Reset
                </button>

                <button type="submit" form="productform"
                        class="inline-flex items-center gap-2 px-6 py-2.5 rounded-lg
                       bg-brand hover:bg-brand-dark
                       text-white font-semibold
                       shadow-lg shadow-red-500/20
                       transition-all duration-200">

                    <i class="fa-solid fa-floppy-disk"></i>
                    Save Mapping
                </button>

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