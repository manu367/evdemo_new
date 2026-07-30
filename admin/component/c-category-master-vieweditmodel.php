<!-- ============ ADD LOCATION MODAL — sectioned form ============ -->
<div id="editModalOverlay" class="modal-overlay hidden fixed inset-0 bg-black/50 items-start justify-center z-[100] py-[6vh] px-4 overflow-y-auto">
    <div class="bg-white dark:bg-neutral-900 rounded-[14px] shadow-xl border border-neutral-200 dark:border-neutral-800 max-w-[960px] w-[96vw] p-0 flex flex-col max-h-[88vh] overflow-hidden">

        <!-- Header -->
        <div class="shrink-0 flex items-center gap-3.5 px-[26px] py-5 text-white relative bg-gradient-to-r from-brand to-brand-dark">
            <div class="w-11 h-11 rounded-xl bg-white/[.16] shrink-0 flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h3 class="m-0 text-[17px] font-extrabold">Update Category Master</h3>
                <div class="text-[12px] opacity-85 mt-0.5 font-semibold">Fill details for a new Category entry</div>
            </div>
            <div class="flex-1"></div>
            <div class="flex items-center gap-[9px] bg-white/[.14] rounded-full py-1.5 pl-1.5 pr-[13px] shrink-0" title="Required fields completed">
                <svg class="w-[26px] h-[26px] shrink-0" viewBox="0 0 36 36">
                    <circle cx="18" cy="18" r="15.5" fill="none" stroke="rgba(255,255,255,.28)" stroke-width="3.5"/>
                    <circle id="alProgressRingu" cx="18" cy="18" r="15.5" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="97.4" stroke-dashoffset="97.4" transform="rotate(-90 18 18)"/>
                </svg>
                <span class="text-[11.5px] font-extrabold whitespace-nowrap" id="alProgressTextU">0 / 15</span>
            </div>
            <button title="Close" onclick="closeAddPartModal(this)"
                    class="w-8 h-8 rounded-[9px] border-none bg-white/[.14] text-white cursor-pointer flex items-center justify-center shrink-0 hover:bg-white/[.26]">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
            </button>
        </div>

        <!-- Body -->
        <div class="flex-1 overflow-y-auto px-[26px] pt-5 pb-1.5 bg-neutral-50 dark:bg-neutral-950">

            <form id="upcategoryForm" action="coresystem/cs-category-master.php" method="post" enctype="multipart/form-data">

                <input type="hidden" name="uhcatdid" id="uhcatdid" value="0">
                <!-- ================= MG-1 Form ================= -->
                <!-- ================= MG-1 Details ================= -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px]">
                    <div class="flex items-center gap-2.5 mb-5">

                        <div class="w-[30px] h-[30px] rounded-lg flex items-center justify-center bg-orange-50 dark:bg-orange-500/10 text-orange-600 dark:text-orange-400">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <path d="M12 5v14M5 12h14"
                                      stroke="currentColor"
                                      stroke-width="2"
                                      stroke-linecap="round"/>
                            </svg>
                        </div>

                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">
                                Fill Details For New MG-1
                            </div>

                            <div class="text-[11px] text-neutral-500 dark:text-neutral-400">
                                Enter MG-1 Master Information
                            </div>
                        </div>

                    </div>
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">

                        <!-- MG-1 Name -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                MG-1 Name
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                    type="text"
                                    name="umg_1_name"
                                    id="umg_1_name"
                                    placeholder="Enter MG-1 Name"
                                    required
                                    class="w-full h-9 rounded-lg
                           border border-neutral-300 dark:border-neutral-700
                           bg-neutral-50 dark:bg-neutral-800
                           text-neutral-900 dark:text-white
                           placeholder:text-neutral-400 dark:placeholder:text-neutral-500
                           px-3 text-sm outline-none
                           focus:border-brand">
                        </div>

                        <!-- Category Code -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                Category Code
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                    name="umg_1_category_code"
                                    id="umg_1_category_code"
                                    type="text"
                                    required
                                    placeholder="Enter Category Code"
                                    class="w-full h-9 rounded-lg
                           border border-neutral-300 dark:border-neutral-700
                           bg-neutral-50 dark:bg-neutral-800
                           text-neutral-900 dark:text-white
                           placeholder:text-neutral-400 dark:placeholder:text-neutral-500
                           px-3 text-sm outline-none
                           focus:border-brand">
                        </div>

                        <!-- Parent Category -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                Parent Category
                            </label>

                            <select
                                    name="uparent_category"
                                    id="uparent_category"
                                    class="w-full h-9 rounded-lg
                           border border-neutral-300 dark:border-neutral-700
                           bg-neutral-50 dark:bg-neutral-800
                           text-neutral-900 dark:text-white
                           px-3 text-sm outline-none
                           focus:border-brand">

                                <option>Please Select</option>
                                <?php
                                $wh=mysqli_query($link1,"select * from category_master  where status='A' order by categoryname")or  die(mysqli_error($link1));
                                while($rowwh=mysqli_fetch_array($wh)){
                                    ?>
                                    <option value="<?=$rowwh['categoryid']?>">
                                        <?=$rowwh['categoryname']."[".$rowwh['categorycode']."]"?>
                                    </option>
                                <?php } ?>
                            </select>
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                Status
                            </label>
                            <select
                                    name="ustatus_"
                                    id="ustatus_"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700
                           bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white px-3 text-sm outline-none focus:border-brand">

                                <option>Please Select</option>
                                <option value="A">Active</option>
                                <option value="D">InActive</option>
                            </select>
                        </div>

                        <!-- Remark -->
                        <div class="lg:col-span-2">

                            <label class="block text-[11px] font-bold mb-1 text-neutral-700 dark:text-neutral-300">
                                Category Remark
                            </label>

                            <textarea
                                    rows="4"
                                    name="uremark"
                                    id="uremark"
                                    placeholder="Enter Category Remark..."
                                    class="w-full rounded-lg
                           border border-neutral-300 dark:border-neutral-700
                           bg-neutral-50 dark:bg-neutral-800
                           text-neutral-900 dark:text-white
                           placeholder:text-neutral-400 dark:placeholder:text-neutral-500
                           px-3 py-2 text-sm outline-none resize-none
                           focus:border-brand"></textarea>

                        </div>

                    </div>
                </div>
            </form>

        </div>

        <!-- Footer -->
        <div class="shrink-0 flex items-center gap-3 px-[26px] py-3.5 border-t border-neutral-200 dark:border-neutral-800 bg-white dark:bg-neutral-900">
            <div class="text-[11.5px] text-neutral-400 [&_b]:text-neutral-900 dark:[&_b]:text-white" id="alFootHint_u"><b>15</b> required fields remaining</div>
            <div class="flex-1"></div>
            <button type="button" onclick="closeAddPartModal(this)"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer border border-transparent bg-transparent text-neutral-600 dark:text-neutral-300 whitespace-nowrap hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white">Cancel</button>

            <button type="submit" name="update_category" form="upcategoryForm"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white whitespace-nowrap hover:bg-brand-dark [&_svg]:w-[15px] [&_svg]:h-[15px]">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                update
            </button>
        </div>

    </div>
</div>

<script>

    function selectboxDefaultvalue(selectboxid, defaultvalue) {
        const select = document.getElementById(selectboxid);
        if (!select) return;
        const options = select.options;
        let matched = false;

        for (let i = 0; i < options.length; i++) {
            if (String(options[i].value) === String(defaultvalue)) {
                options[i].selected = true;
                matched = true;
                break;
            }
        }
        if (!matched) {
            select.selectedIndex = 0;
        }
    }

    async function updatecategorymaster(id) {
        try {
            const response = await fetch(`coresystem/cs-category-master.php?view_category=1&categoryid=${id}`);
            if (!response.ok) {throw new Error(response.statusText);}
            const result = await response.json();
            if (result.status !== 'success') {
                showToast(result.message || 'Brand not found.', true);
                return;
            }

            const category = result.data;



            document.getElementById('uhcatdid').value = category.categoryid;
            document.getElementById('umg_1_name').value = category.categoryname;
            document.getElementById('umg_1_category_code').value = category.categorycode;
            document.getElementById('uremark').value = category.remark;

            selectboxDefaultvalue('uparent_category', category.parent_categoryid);
            selectboxDefaultvalue('ustatus_', category.status);
            refreshProgressBar('upcategoryForm');

            // modal open
            const overlay = document.getElementById('editModalOverlay');
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            document.body.classList.add('overflow-hidden');

        } catch (err) {
            console.error(err);
            showToast('Server error while loading brand.', true);
        }
    }

</script>