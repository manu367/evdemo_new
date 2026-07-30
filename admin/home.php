<?php
include "../includes/config.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Part Master · Lexcare by Lectrix</title>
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

<!--             yha dashboard ui aayega -->
            <!-- Dashboard -->

            <div class="space-y-6">

                <!-- Heading -->
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">

                    <div>
                        <h1 class="text-2xl font-bold">Dashboard</h1>
                        <p class="text-neutral-500 dark:text-neutral-400">
                            Welcome to Part Master Analytics
                        </p>
                    </div>

                    <div class="flex gap-3">

                        <select class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-lg px-4 py-2 outline-none">
                            <option>Today</option>
                            <option>Last 7 Days</option>
                            <option>Last 30 Days</option>
                            <option>This Year</option>
                        </select>

                        <button class="bg-brand hover:bg-brand-dark text-white px-5 rounded-lg transition">
                            <i class="fa-solid fa-download mr-2"></i>
                            Export
                        </button>

                    </div>

                </div>


                <!-- Stat Cards -->

                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">

                    <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-800 p-5">

                        <div class="flex justify-between items-start">

                            <div>
                                <p class="text-neutral-500">Total Parts</p>
                                <h2 class="text-3xl font-bold mt-2">12,450</h2>
                            </div>

                            <div class="h-12 w-12 rounded-xl bg-brand/10 flex items-center justify-center text-brand">
                                <i class="fa-solid fa-box"></i>
                            </div>

                        </div>

                        <div class="mt-5 text-green-600 text-sm">
                            <i class="fa-solid fa-arrow-trend-up"></i>
                            +12.5%
                        </div>

                    </div>



                    <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-800 p-5">

                        <div class="flex justify-between">

                            <div>
                                <p class="text-neutral-500">Categories</p>
                                <h2 class="text-3xl font-bold mt-2">186</h2>
                            </div>

                            <div class="h-12 w-12 rounded-xl bg-blue-500/10 text-blue-500 flex items-center justify-center">
                                <i class="fa-solid fa-layer-group"></i>
                            </div>

                        </div>

                        <div class="mt-5 text-green-600 text-sm">
                            +5.1%
                        </div>

                    </div>



                    <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-800 p-5">

                        <div class="flex justify-between">

                            <div>
                                <p class="text-neutral-500">Suppliers</p>
                                <h2 class="text-3xl font-bold mt-2">82</h2>
                            </div>

                            <div class="h-12 w-12 rounded-xl bg-orange-500/10 text-orange-500 flex items-center justify-center">
                                <i class="fa-solid fa-truck"></i>
                            </div>

                        </div>

                        <div class="mt-5 text-red-500 text-sm">
                            -2%
                        </div>

                    </div>



                    <div class="bg-white dark:bg-neutral-900 rounded-xl border border-neutral-200 dark:border-neutral-800 p-5">

                        <div class="flex justify-between">

                            <div>
                                <p class="text-neutral-500">Stock Value</p>
                                <h2 class="text-3xl font-bold mt-2">₹1.82Cr</h2>
                            </div>

                            <div class="h-12 w-12 rounded-xl bg-green-500/10 text-green-500 flex items-center justify-center">
                                <i class="fa-solid fa-indian-rupee-sign"></i>
                            </div>

                        </div>

                        <div class="mt-5 text-green-600 text-sm">
                            +18%
                        </div>

                    </div>

                </div>


                <!-- Charts -->

                <div class="grid xl:grid-cols-3 gap-6">

                    <div class="xl:col-span-2 bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl p-5">

                        <div class="flex justify-between mb-5">
                            <h3 class="font-semibold text-lg">
                                Monthly Parts Added
                            </h3>
                        </div>

                        <div id="partsChart" style="height:360px;"></div>

                    </div>



                    <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl p-5">

                        <h3 class="font-semibold text-lg mb-5">
                            Stock Distribution
                        </h3>

                        <div id="pieChart" style="height:360px;"></div>

                    </div>

                </div>


                <!-- Bottom -->

                <div class="grid xl:grid-cols-3 gap-6">

                    <div class="xl:col-span-2 bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl">

                        <div class="p-5 border-b border-neutral-200 dark:border-neutral-800">
                            <h3 class="font-semibold">
                                Recent Parts
                            </h3>
                        </div>

                        <div class="overflow-auto">

                            <table class="w-full">

                                <thead class="bg-neutral-50 dark:bg-neutral-950">

                                <tr>

                                    <th class="text-left px-5 py-3">Part Code</th>
                                    <th class="text-left px-5 py-3">Part Name</th>
                                    <th class="text-left px-5 py-3">Category</th>
                                    <th class="text-left px-5 py-3">Stock</th>

                                </tr>

                                </thead>

                                <tbody>

                                <tr class="border-t border-neutral-200 dark:border-neutral-800">

                                    <td class="px-5 py-4">LEX1001</td>
                                    <td class="px-5 py-4">Brake Pad</td>
                                    <td class="px-5 py-4">Braking</td>
                                    <td class="px-5 py-4 font-semibold text-green-600">523</td>

                                </tr>

                                <tr class="border-t border-neutral-200 dark:border-neutral-800">

                                    <td class="px-5 py-4">LEX1002</td>
                                    <td class="px-5 py-4">Wheel Bearing</td>
                                    <td class="px-5 py-4">Wheel</td>
                                    <td class="px-5 py-4 font-semibold text-yellow-500">118</td>

                                </tr>

                                <tr class="border-t border-neutral-200 dark:border-neutral-800">

                                    <td class="px-5 py-4">LEX1003</td>
                                    <td class="px-5 py-4">Shock Absorber</td>
                                    <td class="px-5 py-4">Suspension</td>
                                    <td class="px-5 py-4 font-semibold text-red-500">14</td>

                                </tr>

                                </tbody>

                            </table>

                        </div>

                    </div>



                    <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl p-5">

                        <h3 class="font-semibold text-lg mb-5">
                            Low Stock Parts
                        </h3>

                        <div class="space-y-4">

                            <div class="flex justify-between">
                                <span>Motor Controller</span>
                                <span class="text-red-500 font-semibold">8</span>
                            </div>

                            <div class="flex justify-between">
                                <span>Brake Cable</span>
                                <span class="text-red-500 font-semibold">11</span>
                            </div>

                            <div class="flex justify-between">
                                <span>Disc Plate</span>
                                <span class="text-red-500 font-semibold">16</span>
                            </div>

                            <div class="flex justify-between">
                                <span>Battery Wire</span>
                                <span class="text-red-500 font-semibold">18</span>
                            </div>

                        </div>

                    </div>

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

    Highcharts.chart('partsChart', {

        chart:{
            backgroundColor:'transparent'
        },

        title:{
            text:''
        },

        xAxis:{
            categories:['Jan','Feb','Mar','Apr','May','Jun','Jul']
        },

        yAxis:{
            title:{text:''}
        },

        legend:{
            enabled:false
        },

        credits:{
            enabled:false
        },

        series:[{
            type:'column',
            name:'Parts',
            color:'#e2231a',
            data:[120,220,180,290,350,420,510]
        }]

    });


    Highcharts.chart('pieChart',{

        chart:{
            backgroundColor:'transparent'
        },

        title:{
            text:''
        },

        credits:{
            enabled:false
        },

        series:[{

            type:'pie',

            data:[
                ['Electrical',40],
                ['Mechanical',30],
                ['Accessories',20],
                ['Others',10]
            ]

        }]

    });

</script>
</body>
</html>