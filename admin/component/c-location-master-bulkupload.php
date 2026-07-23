<!-- ============ BULK UPLOAD DROPDOWN ============ -->
<div class="relative inline-block" id="uploadDropdown">
    <button type="button"
            class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-800 text-neutral-900 dark:text-white whitespace-nowrap hover:bg-neutral-100 dark:hover:bg-neutral-700 transition-colors [&_svg]:w-[15px] [&_svg]:h-[15px]"
            onclick="toggleBulkUploadDropdown(event)">
        <svg viewBox="0 0 24 24" fill="none"><path d="M12 16V4M7 9l5-5 5 5" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 16v3a2 2 0 002 2h12a2 2 0 002-2v-3" stroke="currentColor" stroke-width="1.9" stroke-linecap="round"/></svg>
        Bulk Uploads
        <svg viewBox="0 0 24 24" fill="none" width="12" height="12"><path d="M6 9l6 6 6-6" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
    </button>

    <div id="uploadDropdownMenu"
         class="hidden absolute top-[calc(100%+6px)] right-0 min-w-[240px] bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-[10px] shadow-lg p-1.5 z-40">
        <a href="#" onclick="return uploaderToast('Spare MOQ Uploader')"
           class="flex items-center gap-[9px] px-[9px] py-2 rounded-[7px] text-[12.5px] font-semibold text-neutral-600 dark:text-neutral-300 no-underline hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white [&_svg]:w-[15px] [&_svg]:h-[15px] [&_svg]:text-neutral-400 [&_svg]:shrink-0">
            <svg viewBox="0 0 24 24" fill="none"><path d="M7 3h10l3 4v13a1 1 0 01-1 1H5a1 1 0 01-1-1V4a1 1 0 011-1Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M8 10h8M8 13h8M8 16h5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            Spare MOQ Uploader
        </a>
        <a href="#" onclick="return uploaderToast('Part Product Mapping Uploader')"
           class="flex items-center gap-[9px] px-[9px] py-2 rounded-[7px] text-[12.5px] font-semibold text-neutral-600 dark:text-neutral-300 no-underline hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white [&_svg]:w-[15px] [&_svg]:h-[15px] [&_svg]:text-neutral-400 [&_svg]:shrink-0">
            <svg viewBox="0 0 24 24" fill="none"><path d="M9 3H5a2 2 0 00-2 2v4M15 3h4a2 2 0 012 2v4M9 21H5a2 2 0 01-2-2v-4M15 21h4a2 2 0 002-2v-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
            Part Product Mapping Uploader
        </a>
        <a href="part_price_uploader.php?pid=<?=$_REQUEST['pid']?>&hid=<?=$_REQUEST['hid']?>" onclick="return uploaderToast('Part Price Uploader')"
           class="flex items-center gap-[9px] px-[9px] py-2 rounded-[7px] text-[12.5px] font-semibold text-neutral-600 dark:text-neutral-300 no-underline hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white [&_svg]:w-[15px] [&_svg]:h-[15px] [&_svg]:text-neutral-400 [&_svg]:shrink-0">
            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/><path d="M12 7v10M9 9.5c0-1.4 1.3-2.5 3-2.5s3 .9 3 2.2c0 3-6 1.6-6 4.6 0 1.3 1.3 2.2 3 2.2s3-1.1 3-2.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
            Part Price Uploader
        </a>
        <a href="#" onclick="return uploaderToast('Part Details Uploader')"
           class="flex items-center gap-[9px] px-[9px] py-2 rounded-[7px] text-[12.5px] font-semibold text-neutral-600 dark:text-neutral-300 no-underline hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white [&_svg]:w-[15px] [&_svg]:h-[15px] [&_svg]:text-neutral-400 [&_svg]:shrink-0">
            <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M4 9h16" stroke="currentColor" stroke-width="1.7"/></svg>
            Part Details Uploader
        </a>

        <div class="h-px bg-neutral-200 dark:bg-neutral-800 my-[5px] mx-0.5"></div>

        <a href="#" onclick="return uploaderToast('Export Part List')"
           class="flex items-center gap-[9px] px-[9px] py-2 rounded-[7px] text-[12.5px] font-semibold text-neutral-600 dark:text-neutral-300 no-underline hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white [&_svg]:w-[15px] [&_svg]:h-[15px] [&_svg]:text-neutral-400 [&_svg]:shrink-0">
            <svg viewBox="0 0 24 24" fill="none"><path d="M12 3v12M7 10l5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 21h16" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
            Export Part List (.csv)
        </a>
    </div>
</div>

<script>
    // Bulk upload dropdown open/close
    function toggleBulkUploadDropdown(e) {
        e.stopPropagation();
        document.getElementById('uploadDropdownMenu').classList.toggle('hidden');
    }
    document.addEventListener('click', function () {
        document.getElementById('uploadDropdownMenu').classList.add('hidden');
    });
    function uploaderToast(name) {
        showToast(name + ' opened (upload dialog would appear here).');
        return false;
    }
</script>