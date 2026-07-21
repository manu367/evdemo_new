<!-- ============ ADD LOCATION MODAL — sectioned form ============ -->
<div id="addModalOverlay" class="modal-overlay hidden fixed inset-0 bg-black/50 items-start justify-center z-[100] py-[6vh] px-4 overflow-y-auto">
    <div class="bg-white dark:bg-neutral-900 rounded-[14px] shadow-xl border border-neutral-200 dark:border-neutral-800 max-w-[960px] w-[96vw] p-0 flex flex-col max-h-[88vh] overflow-hidden">

        <!-- Header -->
        <div class="shrink-0 flex items-center gap-3.5 px-[26px] py-5 text-white relative bg-gradient-to-r from-brand to-brand-dark">
            <div class="w-11 h-11 rounded-xl bg-white/[.16] shrink-0 flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h3 class="m-0 text-[17px] font-extrabold">Add Location Master</h3>
                <div class="text-[12px] opacity-85 mt-0.5 font-semibold">Fill details for a new location entry</div>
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

            <form id="addLocationForm" action="../coresystem/LocationMasterOperation.php" method="post" enctype="multipart/form-data">

                <!-- Basic Details -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">

                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M4 9h16" stroke="currentColor" stroke-width="1.8"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Basic Details</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">Identity and contact of the location</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">3 fields</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3.5">
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Name<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="text" name="locationname" placeholder="e.g. DEMO WH 2" oninput="updateAlProgress()"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Email<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="email" name="email" placeholder="name@example.com" oninput="updateAlProgress()"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Mobile<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="text" name="mobile" placeholder="e.g. 9312706767" oninput="updateAlProgress()"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Phone<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="text" name="phone" placeholder="e.g. 01145112345"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Fax<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="text" name="fax" placeholder="Fax number"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Alternate Mobile No.<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="text" name="alternate_mobile" placeholder="Alternate mobile number"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                    </div>
                </div>

                <!-- Principal Address -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-violet-50 dark:bg-violet-950/40 text-violet-600 dark:text-violet-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M12 22s7-6.5 7-12a7 7 0 10-14 0c0 5.5 7 12 7 12Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><circle cx="12" cy="10" r="2.4" stroke="currentColor" stroke-width="1.6"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Principal Address</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">Registered address and company details</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">4 fields</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3.5">
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Principal Address Line 1<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="text" name="address1" placeholder="Address line 1" oninput="updateAlProgress()"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Principal Address Line 2<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="text" name="address2" placeholder="Address line 2"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Landmark<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="text" name="landmark" placeholder="Nearby landmark"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Country<span class="text-red-500 ml-0.5">*</span></label>
                            <select name="country" onchange="updateAlProgress(); onchangeCountry(this.value);" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sqlC = "SELECT countryid, countryname , countrycode FROM country_master ORDER BY countryname";
                                $resC = mysqli_query($link1, $sqlC);
                                if ($resC) {
                                    while ($rc = mysqli_fetch_assoc($resC)) { ?>
                                    <option value="<?= $rc['countryid']; ?>"><?= htmlspecialchars($rc['countryname']); ?> (<?= htmlspecialchars($rc['countrycode']); ?>) </option>
                                <?php } } ?>
                            </select>
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">State<span class="text-red-500 ml-0.5">*</span></label>
                            <select name="state" onchange="updateAlProgress(); onchangeState(this.value);" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sqlS = "SELECT id, state_name FROM state_master WHERE status='A'";
                                $resS = mysqli_query($link1, $sqlS);
                                if ($resS) { while ($rs = mysqli_fetch_assoc($resS)) { ?>
                                    <option value="<?= $rs['id']; ?>"><?= htmlspecialchars($rs['state_name']); ?></option>
                                <?php } } ?>
                            </select>
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">City<span class="text-red-500 ml-0.5">*</span></label>
                            <select name="city" onchange="updateAlProgress()" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                            </select>
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Pincode<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="text" name="pincode" placeholder="e.g. 110041"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">CIN No.<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="text" name="cin_no" placeholder="CIN number"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Company Name<span class="text-red-500 ml-0.5">*</span></label>
                            <select name="company_name" onchange="updateAlProgress()" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sqlCo = "SELECT companyid, companyname , companycode FROM company_master WHERE status='A' ORDER BY `companyname` ASC";
                                $resCo = mysqli_query($link1, $sqlCo);
                                if ($resCo) { while ($rco = mysqli_fetch_assoc($resCo)) { ?>
                                    <option value="<?= $rco['companyid']; ?>"><?= htmlspecialchars($rco['companyname']); ?>( <?= htmlspecialchars($rco['companycode']); ?> ) </option>
                                <?php } } ?>
                            </select>
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">TIN No.<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="text" name="tin_no" placeholder="TIN number"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                    </div>
                </div>

                <!-- Godown Address -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-amber-50 dark:bg-amber-950/40 text-amber-600 dark:text-amber-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M3 10l9-6 9 6v9a1.5 1.5 0 01-1.5 1.5h-15A1.5 1.5 0 013 19v-9Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M9 20.5V13h6v7.5" stroke="currentColor" stroke-width="1.6"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Godown Address</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">Warehouse / stocking point details</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">6 fields</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3.5">
<!--                        country-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Country 1<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <select name="godown_country" onchange="onchangeCountrygodown(this.value);" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                if ($resC) { mysqli_data_seek($resC, 0); while ($rc = mysqli_fetch_assoc($resC)) { ?>
                                    <option value="<?= $rc['countryid']; ?>"><?= htmlspecialchars($rc['countryname']); ?></option>
                                <?php } } ?>
                            </select>
                        </div>
                        <!--                        state -->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">State 1<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <select name="godown_state" onchange="onchangeStategodown(this.value);" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                if ($resS) { mysqli_data_seek($resS, 0); while ($rs = mysqli_fetch_assoc($resS)) { ?>
                                    <option value="<?= $rs['id']; ?>"><?= htmlspecialchars($rs['state_name']); ?></option>
                                <?php } } ?>
                            </select>
                        </div>
<!--                        city-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">City 1<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <select name="godown_city" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                            </select>
                        </div>

                        <!--                        pincode-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Pincode 1<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="text" name="godown_pincode" placeholder="Godown pincode"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>

<!--                        gst no-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">GST No.<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="text" name="gst_no" placeholder="GST number" oninput="updateAlProgress()"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>

<!--                        location type-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Location Type<span class="text-red-500 ml-0.5">*</span></label>
                            <select name="location_type" onchange="updateAlProgress()" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please select</option>
                                <?php
                                $sqlLT = "SELECT DISTINCT location_type FROM location_master WHERE location_type IS NOT NULL AND location_type <> ''";
                                $resLT = mysqli_query($link1, $sqlLT);
                                if ($resLT) { while ($rlt = mysqli_fetch_assoc($resLT)) { ?>
                                    <option value="<?= htmlspecialchars($rlt['location_type']); ?>"><?= htmlspecialchars($rlt['location_type']); ?></option>
                                <?php } } ?>
                            </select>
                        </div>

<!--                        latitude-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Latitude<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="text" name="latitude" placeholder="e.g. 28.6139" oninput="updateAlProgress()"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>

<!--                        longitude-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Longitude<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="text" name="longitude" placeholder="e.g. 77.2090" oninput="updateAlProgress()"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>

<!--                        Pan No-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">PAN No.<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="text" name="pan_no" placeholder="PAN number"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
<!--                        Sap Code-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">SAP Code<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="text" name="sapcode" placeholder="SAP code"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Credit Limit<span class="text-red-500 ml-0.5">*</span></label>
                            <div class="relative">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[12px] font-extrabold text-neutral-400 pointer-events-none">₹</span>
                                <input type="number" name="credit_limit" placeholder="0.00" oninput="updateAlProgress()"
                                       class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] pl-6 pr-2.5 outline-none focus:border-brand">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Contact Person & Family -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-pink-50 dark:bg-pink-950/40 text-pink-600 dark:text-pink-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="8" r="3.4" stroke="currentColor" stroke-width="1.8"/><path d="M4.5 20c1-4 4-6 7.5-6s6.5 2 7.5 6" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Contact Person &amp; Family</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">Primary contact and personal details</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">1 field</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3.5">
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Contact Person<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="text" name="contact_person" placeholder="Full name" oninput="updateAlProgress()"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Contact Person Date of Birth<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="date" name="contact_person_dob"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Contact Person ANV Date<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="date" name="contact_person_anv_date"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">DOB<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="date" name="dob"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">ANV Date<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="date" name="anv_date"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Spouse DOB<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="date" name="spouse_dob"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                    </div>
                </div>

                <!-- Children Details -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-teal-50 dark:bg-teal-950/40 text-teal-600 dark:text-teal-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="8" cy="7" r="2.4" stroke="currentColor" stroke-width="1.7"/><circle cx="16" cy="7" r="2.4" stroke="currentColor" stroke-width="1.7"/><path d="M3 20c.6-3.2 2.5-5 5-5s4.4 1.8 5 5M11 20c.6-3.2 2.5-5 5-5s4.4 1.8 5 5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Children Details</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">Optional family information</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">optional</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3.5">
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Child Name 1</label>
                            <input type="text" name="child_name1" placeholder="Child 1 name"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Child DOB 1</label>
                            <input type="date" name="child_dob1"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Child Name 2</label>
                            <input type="text" name="child_name2" placeholder="Child 2 name"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Child DOB 2</label>
                            <input type="date" name="child_dob2"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                    </div>
                </div>

                <!-- Employee Details -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-indigo-50 dark:bg-indigo-950/40 text-indigo-600 dark:text-indigo-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="7" width="18" height="13" rx="2" stroke="currentColor" stroke-width="1.7"/><path d="M8 7V5a2 2 0 012-2h4a2 2 0 012 2v2" stroke="currentColor" stroke-width="1.7"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Employee Details</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">Staff assigned at this location</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">1 field</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3.5">
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Total Employee</label>
                            <input type="number" name="total_employee" placeholder="0"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Employee Name 1</label>
                            <input type="text" name="employee_name1" placeholder="Employee 1 name"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Employee 1 Contact</label>
                            <input type="text" name="employee_contact1" placeholder="Contact number"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Employee 2 Name<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="text" name="employee_name2" placeholder="Employee 2 name" oninput="updateAlProgress()"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Employee 2 Date of Birth</label>
                            <input type="date" name="employee_dob2"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Employee 2 Contact</label>
                            <input type="text" name="employee_contact2" placeholder="Contact number"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Employee Name 3</label>
                            <input type="text" name="employee_name3" placeholder="Employee 3 name"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Employee 3 Date of Birth</label>
                            <input type="date" name="employee_dob3"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Employee 3 Contact</label>
                            <input type="text" name="employee_contact3" placeholder="Contact number"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Employee Name 4</label>
                            <input type="text" name="employee_name4" placeholder="Employee 4 name"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Employee 4 Date of Birth</label>
                            <input type="date" name="employee_dob4"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Employee 4 Contact</label>
                            <input type="text" name="employee_contact4" placeholder="Contact number"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                    </div>
                </div>

                <!-- Partner & Business -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-orange-50 dark:bg-orange-950/40 text-orange-600 dark:text-orange-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M3 21h18M5 21V9l7-5 7 5v12" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/><path d="M9 21v-6h6v6" stroke="currentColor" stroke-width="1.6"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Partner &amp; Business</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">Partnership and other business details</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">1 field</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3.5">
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Any Partner</label>
                            <select name="any_partner" onchange="toggleAlPartnerFields(this)" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Partner Name</label>
                            <input type="text" name="partner_name" placeholder="Partner name"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Partner No</label>
                            <input type="text" name="partner_no" placeholder="Partner contact number"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Other Business</label>
                            <select name="other_business" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Other Business Detail</label>
                            <input type="text" name="other_business_detail" placeholder="Business detail"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Score</label>
                            <input type="number" name="score" placeholder="0"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Service Expert<span class="text-red-500 ml-0.5">*</span></label>
                            <select name="service_expert" onchange="updateAlProgress()" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sqlSE = "SELECT usercode , username FROM  user_master where  designationid = '64' and status = 'A' order by userid";
                                $resSE = mysqli_query($link1, $sqlSE);
                                if ($resSE) { while ($rse = mysqli_fetch_assoc($resSE)) { ?>
                                    <option value="<?= $rse['usercode']; ?>"><?= htmlspecialchars($rse['username']); ?></option>
                                <?php } } ?>
                            </select>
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

            <button type="submit" name="location_save" form="addLocationForm"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white whitespace-nowrap hover:bg-brand-dark [&_svg]:w-[15px] [&_svg]:h-[15px]">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Add
            </button>
        </div>

    </div>
</div>

<script>
    // Progress ring logic — 15 required fields
    const AL_TOTAL_REQUIRED = 15;
    const AL_RING_CIRC = 97.4;

    function updateAlProgress() {
        const form = document.getElementById('addLocationForm');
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

    function toggleAlPartnerFields(el) {
        // Any Partner = Yes/No -> yahan future mein partner fields ko conditionally show/hide kar sakte ho
    }

    function closeAddLocationModal(el) {
        document.getElementById('addLocationModalOverlay').classList.add('hidden');
    }

    function openAddLocationModal() {
        document.getElementById('addLocationModalOverlay').classList.remove('hidden');
        document.getElementById('addLocationModalOverlay').classList.add('flex');
        updateAlProgress();
    }
</script>

<script>
    function onchangeCountry(countryid) {

        const $stateSelect = $('select[name="state"]');
        const $citySelect = $('select[name="city"]');



        $stateSelect.html('<option value="">Loading...</option>');
        $citySelect.html('<option value="">Please Select</option>');

        if (!countryid) {
            $stateSelect.html('<option value="">Please Select</option>');
            updateAlProgress();
            return;
        }

        $.ajax({
            url: '../coresystem/LocationMasterOperation.php',
            type: 'GET',
            data: {
                countryid: countryid,
                action: 'get_states'
            },
            dataType: 'json',

            success: function (res) {

                let options = '<option value="">Please Select</option>';

                if (Array.isArray(res) && res.length) {

                    $.each(res, function (_, row) {
                        options += `<option value="${row[0]}">${row[1]}</option>`;
                    });

                } else {
                    options += '<option value="">No State Found</option>';
                }

                $stateSelect.html(options);
                updateAlProgress();
            },

            error: function () {
                $stateSelect.html('<option value="">Failed to load states</option>');
            }
        });
    }

    function onchangeCountrygodown(countryid) {

        const $stateSelect = $('select[name="godown_state"]');
        const $citySelect = $('select[name="godown_city"]');



        $stateSelect.html('<option value="">Loading...</option>');
        $citySelect.html('<option value="">Please Select</option>');

        if (!countryid) {
            $stateSelect.html('<option value="">Please Select</option>');
            return;
        }

        $.ajax({
            url: '../coresystem/LocationMasterOperation.php',
            type: 'GET',
            data: {
                countryid: countryid,
                action: 'get_states'
            },
            dataType: 'json',

            success: function (res) {

                let options = '<option value="">Please Select</option>';

                if (Array.isArray(res) && res.length) {

                    $.each(res, function (_, row) {
                        options += `<option value="${row[0]}">${row[1]}</option>`;
                    });

                } else {
                    options += '<option value="">No State Found</option>';
                }

                $stateSelect.html(options);
            },

            error: function () {
                $stateSelect.html('<option value="">Failed to load states</option>');
            }
        });
    }

    function onchangeState(stateid) {

        const $citySelect = $('select[name="city"]');

        $citySelect.html('<option value="">Loading...</option>');

        if (!stateid) {
            $citySelect.html('<option value="">Please Select</option>');
            updateAlProgress();
            return;
        }

        $.ajax({
            url: '../coresystem/LocationMasterOperation.php',
            type: 'GET',
            data: {
                stateid: stateid,
                action: 'get_cities'
            },
            dataType: 'json',

            success: function (res) {

                let options = '<option value="">Please Select</option>';

                if (Array.isArray(res) && res.length) {

                    $.each(res, function (_, row) {
                        options += `<option value="${row[0]}">${row[1]}</option>`;
                    });

                } else {
                    options += '<option value="">No City Found</option>';
                }

                $citySelect.html(options);
                updateAlProgress();
            },

            error: function () {
                $citySelect.html('<option value="">Failed to load cities</option>');
            }
        });
    }

    function onchangeStategodown(stateid) {

        const $citySelect = $('select[name="godown_city"]');

        $citySelect.html('<option value="">Loading...</option>');

        if (!stateid) {
            $citySelect.html('<option value="">Please Select</option>');
            updateAlProgress();
            return;
        }

        $.ajax({
            url: '../coresystem/LocationMasterOperation.php',
            type: 'GET',
            data: {
                stateid: stateid,
                action: 'get_cities'
            },
            dataType: 'json',

            success: function (res) {

                let options = '<option value="">Please Select</option>';

                if (Array.isArray(res) && res.length) {

                    $.each(res, function (_, row) {
                        options += `<option value="${row[0]}">${row[1]}</option>`;
                    });

                } else {
                    options += '<option value="">No City Found</option>';
                }

                $citySelect.html(options);
                updateAlProgress();
            },

            error: function () {
                $citySelect.html('<option value="">Failed to load cities</option>');
            }
        });
    }
</script>