<div class="relative">
    <button id="notificationBtn"
            class="w-[34px] h-[34px] shrink-0 rounded-[9px] border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 flex items-center justify-center text-neutral-500 dark:text-neutral-300 relative hover:text-neutral-900 dark:hover:text-white hover:bg-neutral-100 dark:hover:bg-neutral-700 transition-colors"
            title="Notifications">

        <svg width="16" height="16" viewBox="0 0 24 24" fill="none">
            <path d="M18 8a6 6 0 10-12 0c0 7-3 9-3 9h18s-3-2-3-9Z"
                  stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
            <path d="M13.7 21a2 2 0 01-3.4 0"
                  stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
        </svg>

        <span class="absolute top-1.5 right-1.5 w-[7px] h-[7px] rounded-full bg-red-500 border-[1.5px] border-white dark:border-neutral-800"></span>
    </button>

    <!-- Notification Panel -->
    <div id="notificationPanel"
         class="hidden absolute right-0 mt-3 w-80 rounded-xl border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 shadow-2xl overflow-hidden z-50">

        <!-- Header -->
        <div class="px-4 py-3 border-b border-neutral-200 dark:border-neutral-700 flex justify-between items-center">
            <h3 class="font-semibold text-neutral-900 dark:text-white">
                Notifications
            </h3>
            <span class="text-xs px-2 py-1 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-700 dark:text-blue-300">
                3 New
            </span>
        </div>

        <!-- Notification List -->
        <div class="max-h-80 overflow-y-auto">

            <div class="px-4 py-3 hover:bg-neutral-100 dark:hover:bg-neutral-800 cursor-pointer border-b border-neutral-100 dark:border-neutral-800">
                <div class="font-medium text-sm text-neutral-900 dark:text-white">
                    Product Updated
                </div>
                <div class="text-xs text-neutral-500 dark:text-neutral-400 mt-1">
                    Battery details have been updated successfully.
                </div>
                <div class="text-[11px] text-neutral-400 mt-2">
                    2 minutes ago
                </div>
            </div>

            <div class="px-4 py-3 hover:bg-neutral-100 dark:hover:bg-neutral-800 cursor-pointer border-b border-neutral-100 dark:border-neutral-800">
                <div class="font-medium text-sm text-neutral-900 dark:text-white">
                    New User Added
                </div>
                <div class="text-xs text-neutral-500 dark:text-neutral-400 mt-1">
                    Rahul has joined the Product Master module.
                </div>
                <div class="text-[11px] text-neutral-400 mt-2">
                    30 minutes ago
                </div>
            </div>

            <div class="px-4 py-3 hover:bg-neutral-100 dark:hover:bg-neutral-800 cursor-pointer">
                <div class="font-medium text-sm text-neutral-900 dark:text-white">
                    Server Backup
                </div>
                <div class="text-xs text-neutral-500 dark:text-neutral-400 mt-1">
                    Daily backup completed successfully.
                </div>
                <div class="text-[11px] text-neutral-400 mt-2">
                    Today, 09:15 AM
                </div>
            </div>

        </div>

        <!-- Footer -->
        <div class="border-t border-neutral-200 dark:border-neutral-700">
            <a href="#"
               class="block text-center py-3 text-sm font-medium text-blue-600 dark:text-blue-400 hover:bg-neutral-100 dark:hover:bg-neutral-800">
                View All Notifications
            </a>
        </div>

    </div>
</div>
<script>
    const btn = document.getElementById("notificationBtn");
    const panel = document.getElementById("notificationPanel");

    btn.addEventListener("click", function(e){
        e.stopPropagation();
        panel.classList.toggle("hidden");
    });

    document.addEventListener("click", function(e){
        if (!panel.contains(e.target) && !btn.contains(e.target)) {
            panel.classList.add("hidden");
        }
    });
</script>