<!-- ============ ADD LOCATION MODAL — sectioned form ============ -->
<div id="addModalOverlay" class="modal-overlay hidden fixed inset-0 bg-black/50 items-start justify-center z-[100] py-[6vh] px-4 overflow-y-auto">
    <div class="bg-white dark:bg-neutral-900 rounded-[14px] shadow-xl border border-neutral-200 dark:border-neutral-800 max-w-[960px] w-[96vw] p-0 flex flex-col max-h-[88vh] overflow-hidden">

        <!-- Header -->
        <div class="shrink-0 flex items-center gap-3.5 px-[26px] py-5 text-white relative bg-gradient-to-r from-brand to-brand-dark">
            <div class="w-11 h-11 rounded-xl bg-white/[.16] shrink-0 flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h3 class="m-0 text-[17px] font-extrabold">Add Brand Master</h3>
                <div class="text-[12px] opacity-85 mt-0.5 font-semibold">Fill details for a new Brand entry</div>
            </div>
            <div class="flex-1"></div>
            <div class="flex items-center gap-[9px] bg-white/[.14] rounded-full py-1.5 pl-1.5 pr-[13px] shrink-0" title="Required fields completed">
                <svg class="w-[26px] h-[26px] shrink-0" viewBox="0 0 36 36">
                    <circle cx="18" cy="18" r="15.5" fill="none" stroke="rgba(255,255,255,.28)" stroke-width="3.5"/>
                    <circle id="alProgressRing" cx="18" cy="18" r="15.5" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="97.4" stroke-dashoffset="97.4" transform="rotate(-90 18 18)"/>
                </svg>
                <span class="text-[11.5px] font-extrabold whitespace-nowrap" id="alProgressText">0 / 15</span>
            </div>
            <button title="Close" onclick="closeAddPartModal(this)"
                    class="w-8 h-8 rounded-[9px] border-none bg-white/[.14] text-white cursor-pointer flex items-center justify-center shrink-0 hover:bg-white/[.26]">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
            </button>
        </div>

        <!-- Body -->
        <div class="flex-1 overflow-y-auto px-[26px] pt-5 pb-1.5 bg-neutral-50 dark:bg-neutral-950">

            <form id="addbrandForm" action="coresystem/cs-brand-master.php" method="post" enctype="multipart/form-data">

                <!-- ================= Part Category Details ================= -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px]">

                    <!-- Section Header -->
                    <div class="flex items-center gap-2.5 mb-5">

                        <div class="w-[30px] h-[30px] rounded-lg flex items-center justify-center bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <path d="M12 5v14M5 12h14"
                                      stroke="currentColor"
                                      stroke-width="2"
                                      stroke-linecap="round"/>
                            </svg>
                        </div>

                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">
                                Fill Details For Part Category
                            </div>

                            <div class="text-[11px] text-neutral-500 dark:text-neutral-400">
                                Enter Part Category Information
                            </div>
                        </div>

                    </div>

                    <form>

                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-x-8 gap-y-4">

                            <!-- Part Category Code -->
                            <div>
                                <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                    Part Category Code
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="part_category_code"
                                    placeholder="Enter Part Category Code"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white placeholder:text-neutral-400 dark:placeholder:text-neutral-500 px-3 text-sm outline-none focus:border-brand">
                            </div>

                            <!-- Part Category Name -->
                            <div>
                                <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                    Part Category Name
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="part_category_name"
                                    placeholder="Enter Part Category Name"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white placeholder:text-neutral-400 dark:placeholder:text-neutral-500 px-3 text-sm outline-none focus:border-brand">
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                    Status
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="status"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white px-3 text-sm outline-none focus:border-brand">

                                    <option value="">Please Select</option>
                                    <option value="Active">Active</option>
                                    <option value="Inactive">Inactive</option>

                                </select>
                            </div>

                            <!-- VOR -->
                            <div>
                                <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                    VOR
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="vor"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white px-3 text-sm outline-none focus:border-brand">

                                    <option value="">Please Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>

                                </select>
                            </div>

                            <!-- Serialized -->
                            <div>
                                <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                    Serialized
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="serialized"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white px-3 text-sm outline-none focus:border-brand">

                                    <option value="">Please Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>

                                </select>
                            </div>

                            <!-- TRC -->
                            <div>
                                <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                    TRC
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="trc"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white px-3 text-sm outline-none focus:border-brand">

                                    <option value="">Please Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>

                                </select>
                            </div>

                            <!-- Auto Advance -->
                            <div>
                                <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                    Auto Advance
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                    name="auto_advance"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white px-3 text-sm outline-none focus:border-brand">

                                    <option value="">Please Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>

                                </select>
                            </div>

                            <!-- Defective Request -->
                            <div>
                                <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                    Defective Request
                                </label>

                                <select
                                    name="defective_request"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white px-3 text-sm outline-none focus:border-brand">

                                    <option value="">Please Select</option>
                                    <option value="Yes">Yes</option>
                                    <option value="No">No</option>

                                </select>
                            </div>

                        </div>

                    </form>

                </div>
            </form>

        </div>

        <!-- Footer -->
        <div class="shrink-0 flex items-center gap-3 px-[26px] py-3.5 border-t border-neutral-200 dark:border-neutral-800 bg-white dark:bg-neutral-900">
            <div class="text-[11.5px] text-neutral-400 [&_b]:text-neutral-900 dark:[&_b]:text-white" id="alFootHint"><b>15</b> required fields remaining</div>
            <div class="flex-1"></div>
            <button type="button" onclick="closeAddPartModal(this)"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer border border-transparent bg-transparent text-neutral-600 dark:text-neutral-300 whitespace-nowrap hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white">Cancel</button>

            <button type="submit" name="save_brand" form="addbrandForm"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white whitespace-nowrap hover:bg-brand-dark [&_svg]:w-[15px] [&_svg]:h-[15px]">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Add
            </button>
        </div>

    </div>
</div>

<script>
    const AL_TOTAL_REQUIRED = 15;
    const AL_RING_CIRC = 97.4;
    function updateAlProgress() {
        const form = document.getElementById('addbrandForm');
        if (!form) return;
        const requiredFields = form.querySelectorAll('[oninput*="updateAlProgress"], [onchange*="updateAlProgress"]');
        let filled = 0;
        requiredFields.forEach(el => { if (el.value && el.value.trim() !== '') filled++; });

        const remaining = Math.max(AL_TOTAL_REQUIRED - filled, 0);
        const pct = filled / AL_TOTAL_REQUIRED;

        document.getElementById('alProgressText').textContent = filled + ' / ' + AL_TOTAL_REQUIRED;
        document.getElementById('alProgressRing').setAttribute('stroke-dashoffset', AL_RING_CIRC * (1 - pct));
        document.getElementById('alFootHint').innerHTML = '<b>' + remaining + '</b> required fields remaining';
    }
</script>