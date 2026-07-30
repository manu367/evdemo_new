<!-- ============ ADD LOCATION MODAL — sectioned form ============ -->
<div id="editModalOverlay" class="modal-overlay hidden fixed inset-0 bg-black/50 items-start justify-center z-[100] py-[6vh] px-4 overflow-y-auto">
    <div class="bg-white dark:bg-neutral-900 rounded-[14px] shadow-xl border border-neutral-200 dark:border-neutral-800 max-w-[960px] w-[96vw] p-0 flex flex-col max-h-[88vh] overflow-hidden">

        <!-- Header -->
        <div class="shrink-0 flex items-center gap-3.5 px-[26px] py-5 text-white relative bg-gradient-to-r from-brand to-brand-dark">
            <div class="w-11 h-11 rounded-xl bg-white/[.16] shrink-0 flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h3 class="m-0 text-[17px] font-extrabold">Update State Master</h3>
                <div class="text-[12px] opacity-85 mt-0.5 font-semibold">Fill details for a new State entry</div>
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

            <form id="updateStateForm" action="coresystem/cs-state-master.php" method="post">

                <input type="hidden" id="hstateid" name="hstateid">

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px]">

                    <!-- Heading -->
                    <div class="flex items-center gap-2.5 mb-4">

                        <div class="w-[30px] h-[30px] rounded-[8px] bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 flex items-center justify-center">
                            <i class="fa-solid fa-map text-[14px]"></i>
                        </div>

                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">
                                State Details
                            </div>
                            <div class="text-[11px] text-neutral-400">
                                Fill Details For New State
                            </div>
                        </div>

                        <span class="ml-auto text-[10px] font-bold bg-neutral-100 dark:bg-neutral-800 px-2 py-1 rounded-full">
                6 Fields
            </span>

                    </div>

                    <!-- Form Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                        <!-- Country -->
                        <div>
                            <label class="block text-[11px] font-bold text-neutral-700 dark:text-neutral-300 mb-1">
                                Country
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                    name="country"
                                    id="ucountryname"
                                    required
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">
                                <option value="">Please Select</option>
                                <?php
                                $wh=mysqli_query($link1,"select * from country_master  order by countryname")or  die(mysqli_error($link1));
                                while($rowwh=mysqli_fetch_array($wh)){
                                    ?>
                                    <option value="<?=$rowwh['countryid']?>">
                                        <?=$rowwh['countryname']?>
                                    </option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <!-- Zone -->
                        <div>
                            <label class="block text-[11px] font-bold text-neutral-700 dark:text-neutral-300 mb-1">
                                Zone
                                <span class="text-red-500">*</span>
                            </label>

                            <select
                                    name="zone"
                                    id="uzoneid"
                                    required
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">

                                <option value="">Please Select</option>
                                <?php
                                $wh=mysqli_query($link1,"select * from zone_master where status='A'  order by zone")or  die(mysqli_error($link1));
                                while($rowwh=mysqli_fetch_array($wh)){
                                    ?>
                                    <option value="<?=$rowwh['zone_id']?>">
                                        <?=$rowwh['zone']?>
                                    </option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <!-- State Name -->
                        <div>
                            <label class="block text-[11px] font-bold text-neutral-700 dark:text-neutral-300 mb-1">
                                State Name
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                    type="text"
                                    name="state_name"
                                    id="ustate_name"
                                    placeholder="Enter State Name"
                                    required
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">
                        </div>

                        <!-- State Code -->
                        <div>
                            <label class="block text-[11px] font-bold text-neutral-700 dark:text-neutral-300 mb-1">
                                State Code
                                <span class="text-red-500">*</span>
                            </label>

                            <input
                                    type="text"
                                    id="ustate_code"
                                    name="state_code"
                                    placeholder="Enter State Code"
                                    required
                                    class="w-full h-10 uppercase rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">
                        </div>

                        <!-- Response TAT -->
                        <div>
                            <label class="block text-[11px] font-bold text-neutral-700 dark:text-neutral-300 mb-1">
                                Response TAT
                            </label>

                            <input
                                    type="number"
                                    id="uresponsetat"
                                    name="response_tat"
                                    placeholder="Hours"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">
                        </div>

                        <!-- Resolution TAT -->
                        <div>
                            <label class="block text-[11px] font-bold text-neutral-700 dark:text-neutral-300 mb-1">
                                Resolution TAT
                            </label>

                            <input
                                    type="number"
                                    id="uresolutiontat"
                                    name="resolution_tat"
                                    placeholder="Hours"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand focus:ring-2 focus:ring-brand/20">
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

            <button type="submit" name="update_state" form="updateStateForm"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white whitespace-nowrap hover:bg-brand-dark [&_svg]:w-[15px] [&_svg]:h-[15px]">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Update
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

    async function updateStateMaster(id) {

        try {
            const response = await fetch(`coresystem/cs-state-master.php?view_state=1&stateid=${id}`);
            if (!response.ok) {throw new Error(response.statusText);}
            const result = await response.json();
            if (result.status !== 'success') {
                alert(result.message || 'Brand not found.', true);
                return;
            }

            const state = result.data;



            document.getElementById('hstateid').value = state.stateid;
            document.getElementById('ustate_name').value = state.state;
            document.getElementById('ustate_code').value = state.statecode;
            document.getElementById('uresponsetat').value = state.response_tat;
            document.getElementById('uresolutiontat').value = state.resolution_tat;

            selectboxDefaultvalue('ucountryname', state.countryid);
            selectboxDefaultvalue('uzoneid', state.zoneid);
            refreshProgressBar('updateStateForm');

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