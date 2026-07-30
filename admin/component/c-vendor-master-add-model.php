<!-- ============ ADD LOCATION MODAL — sectioned form ============ -->
<div id="addModalOverlay" class="modal-overlay hidden fixed inset-0 bg-black/50 items-start justify-center z-[100] py-[6vh] px-4 overflow-y-auto">
    <div class="bg-white dark:bg-neutral-900 rounded-[14px] shadow-xl border border-neutral-200 dark:border-neutral-800 max-w-[960px] w-[96vw] p-0 flex flex-col max-h-[88vh] overflow-hidden">

        <!-- Header -->
        <div class="shrink-0 flex items-center gap-3.5 px-[26px] py-5 text-white relative bg-gradient-to-r from-brand to-brand-dark">
            <div class="w-11 h-11 rounded-xl bg-white/[.16] shrink-0 flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h3 class="m-0 text-[17px] font-extrabold">Add Vendor Master</h3>
                <div class="text-[12px] opacity-85 mt-0.5 font-semibold">Fill details for a new Vendor entry</div>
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
            <form id="addVendor" action="coresystem/cs-vendor-master.php" method="post">
                <!-- Basic Details -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">

                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M4 9h16" stroke="currentColor" stroke-width="1.8"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Basic Details</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">Fill Basic Details of Brand</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">3 fields</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">

                        <!-- Name -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Name <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="vendor_name" required
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- SAP Code -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                SAP Code
                            </label>
                            <input type="text" name="sap_code"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Email
                            </label>
                            <input type="email" name="email"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Phone
                            </label>
                            <input type="text" name="phone"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Mobile -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Mobile <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="mobile" required
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Fax -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Fax
                            </label>
                            <input type="text" name="fax"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Address 1 -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Address Line 1 <span class="text-red-500">*</span>
                            </label>
                            <textarea rows="3" name="address1" required
                                      class="w-full rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 py-2 text-sm outline-none resize-none focus:border-brand"></textarea>
                        </div>

                        <!-- Address 2 -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Address Line 2 <span class="text-red-500">*</span>
                            </label>
                            <textarea rows="3" name="address2" required
                                      class="w-full rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 py-2 text-sm outline-none resize-none focus:border-brand"></textarea>
                        </div>

                        <!-- Landmark -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Landmark
                            </label>
                            <input type="text" name="landmark"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Country -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Country <span class="text-red-500">*</span>
                            </label>
                            <select name="country" required
                                    onchange="onCountryChange_(this.value)"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $wh=mysqli_query($link1,"select * from country_master  order by countryname")or  die(mysqli_error($link1));
                                while($rowwh=mysqli_fetch_array($wh)){
                                ?>
                                <option value="<?=$rowwh['countryid']?>"> <?=$rowwh['countryname']?> </option>
                                <?php
                                }
                                ?>
                            </select>
                        </div>

                        <!-- State -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                State <span class="text-red-500">*</span>
                            </label>
                            <select name="state" required
                                    onchange="onStateChange__(this.value)"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                            </select>
                        </div>

                        <!-- City -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                City <span class="text-red-500">*</span>
                            </label>
                            <select name="city" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                            </select>
                        </div>

                        <!-- Pincode -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Pincode <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="pincode" required
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Company -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Company Name <span class="text-red-500">*</span>
                            </label>
                            <select name="company" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $wh=mysqli_query($link1,"select * from company_master  where status='A' order by companyname")or  die(mysqli_error($link1));
                                while($rowwh=mysqli_fetch_array($wh)){
                                    ?>
                                    <option value="<?=$rowwh['companyid']?>">
                                        <?=$rowwh['companyname']."[".$rowwh['companycode']."]"?>
                                    </option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <!-- GST -->
                        <div class="md:col-span-2">
                            <label class="block text-[11px] font-bold mb-1">
                                GST No.
                            </label>
                            <input type="text" name="gst_no"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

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

            <button type="submit" name="save_vendor" form="addVendor"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white whitespace-nowrap hover:bg-brand-dark [&_svg]:w-[15px] [&_svg]:h-[15px]">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Add
            </button>
        </div>

    </div>
</div>


<script>
    const ROOT_URL_   = '../pagination/global-data-grid.php';

    const stateSelect_ = document.querySelector('select[name="state"]');
    const citySelect_  = document.querySelector('select[name="city"]');
    function onCountryChange_(countryid){
        resetSelect_(stateSelect_, 'Please Select');
        resetSelect_(citySelect_, 'Please Select');

        if (!countryid) {
            if (typeof updateProgress === 'function') updateProgressBar('addVendor', 'alProgressRing', 'alProgressText', 'alFootHint');
            return;
        }

        stateSelect_.disabled = true;
        stateSelect_.innerHTML = '<option value="">Loading...</option>';

        const formData = new FormData();
        formData.append('country_by_state', 1);
        formData.append('country', countryid);

        fetch(ROOT_URL_, { method: 'POST', body: formData })
            .then(r => r.json())
            .then(list => {
                resetSelect_(stateSelect_, 'Please Select');
                (list || []).forEach(row => {
                    const id   = row.stateid ??  '';
                    const name = row.state ??  '';
                    const statecode=row.statecode??'';

                    const opt = document.createElement('option');
                    opt.value = id;
                    opt.textContent = `${name} (${statecode})`;
                    stateSelect_.appendChild(opt);
                });
                stateSelect_.disabled = false;
                if (typeof updateProgress === 'function') updateProgressBar('addVendor', 'alProgressRing', 'alProgressText', 'alFootHint');
            })
            .catch(() => {
                resetSelect_(stateSelect_, 'Please Select');
                stateSelect_.disabled = false;
                alert('Failed to load states.');
            });
    }

    /* ---------- State change -> load Cities ---------- */
    function onStateChange__(stateid){
        resetSelect_(citySelect_, 'Please Select');

        if (!stateid) {
            if (typeof updateProgress === 'function') updateProgressBar('addVendor', 'alProgressRing', 'alProgressText', 'alFootHint');
            return;
        }

        citySelect_.disabled = true;
        citySelect_.innerHTML = '<option value="">Loading...</option>';

        const formData = new FormData();
        formData.append('state_by_city', 1);
        formData.append('state', stateid);

        fetch(ROOT_URL_, { method: 'POST', body: formData })
            .then(r => r.json())
            .then(list => {
                resetSelect_(citySelect_, 'Please Select');
                (list || []).forEach(row => {
                    const id   = row.id ?? '';
                    const name = row.city ?? '';
                    const cityid = row.cityid ?? row.cityid ?? row.cityid ?? '';
                    const opt = document.createElement('option');
                    opt.value = id;
                    opt.textContent = `${name} (${cityid})`;
                    citySelect_.appendChild(opt);
                });
                citySelect_.disabled = false;
                if (typeof updateProgress === 'function') updateProgress();
            })
            .catch(() => {
                resetSelect_(citySelect_, 'Please Select');
                citySelect_.disabled = false;
                alert('Failed to load cities.');
            });
    }

    function resetSelect_(select, placeholder){
        select.innerHTML = `<option value="">${placeholder}</option>`;
    }

    /* ---------- wire onchange for City too (updateProgress etc.) ---------- */
    citySelect_.addEventListener('change', () => {
        if (typeof updateProgress === 'function') updateProgress();
    });

    function waitForOptionsThenSet(selectEl, value, afterSet){
        const check = setInterval(() => {
            if (selectEl.options.length > 1 && !selectEl.disabled) {
                clearInterval(check);
                selectEl.value = value;
                if (afterSet) afterSet();
            }
        }, 100);
        // safety timeout so it doesn't loop forever
        setTimeout(() => clearInterval(check), 5000);
    }
</script>