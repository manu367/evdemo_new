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

            <form id="addProductform"
                  action="coresystem/cs-product-master.php"
                  method="post" >

                <!-- ================= Basic Details ================= -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-4">

                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-[30px] h-[30px] rounded-lg flex items-center justify-center bg-blue-50 text-blue-600">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </div>

                        <div>
                            <div class="text-[13px] font-bold">Basic Details</div>
                            <div class="text-[11px] text-neutral-400">Product information</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <!-- Product Name -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">Product Name <span class="text-red-500">*</span></label>

                            <input  type="text"  name="productname"  placeholder="Enter Product Name"  oninput="updateApProgress()"
                                class="w-full h-10 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm focus:border-brand outline-none">
                        </div>

                        <!-- Product Code -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Product Code <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="text"
                                name="productcode"
                                placeholder="Enter Product Code"
                                oninput="updateApProgress()"
                                class="w-full h-10 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm focus:border-brand outline-none">
                        </div>

                        <!-- Sub Category -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                MG-1 / Sub Category
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="subcategoryid"
                                onchange="updateApProgress()"
                                class="w-full h-10 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm focus:border-brand outline-none">

                                <option value="">Please Select</option>

                                <?php
                                $sql="SELECT categoryid,categoryname FROM sub_category_master WHERE status='A' ORDER BY categoryname";

                                $result=mysqli_query($link1,$sql);

                                while($row=mysqli_fetch_assoc($result)){
                                    ?>

                                    <option value="<?= $row['categoryid']; ?>">
                                        <?= htmlspecialchars($row['categoryname']); ?>
                                    </option>

                                <?php } ?>

                            </select>
                        </div>

                        <!-- Unit -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Unit
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="unitid"
                                onchange="updateApProgress()"
                                class="w-full h-10 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm focus:border-brand outline-none">

                                <option value="">Please Select</option>

                                <?php
                                $sql="SELECT unitid,unitname FROM unit_master WHERE status='A' ORDER BY unitname";

                                $result=mysqli_query($link1,$sql);

                                while($row=mysqli_fetch_assoc($result)){
                                    ?>
                                    <option value="<?= $row['unitid']; ?>"> <?= htmlspecialchars($row['unitname']); ?> </option>
                                <?php } ?>

                            </select>
                        </div>

                    </div>

                </div>



                <!-- ================= Credit & Debit ================= -->

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-4">

                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-[30px] h-[30px] rounded-lg flex items-center justify-center bg-green-50 text-green-600">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <path d="M4 12h16" stroke="currentColor" stroke-width="2"/>
                                <path d="M12 4v16" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </div>

                        <div>
                            <div class="text-[13px] font-bold">
                                Credit / Debit Settings
                            </div>

                            <div class="text-[11px] text-neutral-400">
                                Configure product amounts
                            </div>
                        </div>
                    </div>


                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <!-- Credit -->

                        <div>

                            <label class="block text-[11px] font-bold mb-1">
                                IN House Credit Amount
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                name="creditamount"
                                placeholder="0.00"
                                oninput="updateApProgress()"
                                class="w-full h-10 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">

                        </div>


                        <!-- Debit -->

                        <div>

                            <label class="block text-[11px] font-bold mb-1">
                                IN House Debit Amount
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                name="debitamount"
                                placeholder="0.00"
                                oninput="updateApProgress()"
                                class="w-full h-10 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">

                        </div>


                        <!-- Eligible -->

                        <div>

                            <label class="block text-[11px] font-bold mb-1">
                                Eligible For TRC
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                name="eligibletrc"
                                onchange="updateApProgress()"
                                class="w-full h-10 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">

                                <option value="">Please Select</option>
                                <option value="Y">Yes</option>
                                <option value="N">No</option>

                            </select>

                        </div>


                        <!-- Complaint -->

                        <div>

                            <label class="block text-[11px] font-bold mb-1">
                                Complaint Product Code
                            </label>

                            <input
                                type="text"
                                name="complaintproductcode"
                                placeholder="Enter Complaint Product Code"
                                class="w-full h-10 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">

                        </div>

                    </div>

                </div>



                <!-- ================= Additional ================= -->

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px]">

                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-[30px] h-[30px] rounded-lg flex items-center justify-center bg-orange-50 text-orange-600">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <path d="M5 12h14" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </div>

                        <div>
                            <div class="text-[13px] font-bold">
                                Additional Details
                            </div>

                            <div class="text-[11px] text-neutral-400">
                                Product remarks
                            </div>
                        </div>
                    </div>

                    <div>

                        <label class="block text-[11px] font-bold mb-1">
                            Remark
                        </label>

                        <textarea
                            name="remark"
                            rows="4"
                            placeholder="Enter Remark..."
                            class="w-full rounded-lg border border-neutral-300 bg-neutral-50 px-3 py-2 text-sm outline-none resize-none focus:border-brand"></textarea>

                    </div>

                </div>

            </form>

        </div>

        <!-- Footer -->
        <div class="shrink-0 flex items-center gap-3 px-[26px] py-3.5 border-t border-neutral-200 dark:border-neutral-800 bg-white dark:bg-neutral-900">
            <div class="text-[11.5px] text-neutral-400 [&_b]:text-neutral-900 dark:[&_b]:text-white" id="alFootHint"><b>15</b> required fields remaining</div>
            <div class="flex-1"></div>
            <button type="button" onclick="closeAddPartModal(this)"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer border border-transparent bg-transparent text-neutral-600 dark:text-neutral-300 whitespace-nowrap hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white">Cancel</button>

            <button type="submit" name="save_product" form="addProductform"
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