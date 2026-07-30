<!-- ============ ADD LOCATION MODAL — sectioned form ============ -->
<div id="editModalOverlay" class="modal-overlay hidden fixed inset-0 bg-black/50 items-start justify-center z-[100] py-[6vh] px-4 overflow-y-auto">
    <div class="bg-white dark:bg-neutral-900 rounded-[14px] shadow-xl border border-neutral-200 dark:border-neutral-800 max-w-[960px] w-[96vw] p-0 flex flex-col max-h-[88vh] overflow-hidden">

        <!-- Header -->
        <div class="shrink-0 flex items-center gap-3.5 px-[26px] py-5 text-white relative bg-gradient-to-r from-brand to-brand-dark">
            <div class="w-11 h-11 rounded-xl bg-white/[.16] shrink-0 flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h3 class="m-0 text-[17px] font-extrabold">Update City Master</h3>
                <div class="text-[12px] opacity-85 mt-0.5 font-semibold">Fill details for a new City entry</div>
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

            <form id="updatecityaform" action="coresystem/cs-city-master.php" method="post">

                <input type="hidden" name="cityid" id="cityid">

                <!-- Location Details -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">

                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-[30px] h-[30px] rounded-[8px] flex items-center justify-center bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400">
                            <i class="fa-solid fa-location-dot text-[14px]"></i>
                        </div>

                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">
                                Location Details
                            </div>
                            <div class="text-[11px] text-neutral-400">
                                Fill Details For New City
                            </div>
                        </div>

                        <span class="ml-auto text-[10px] font-bold bg-neutral-100 dark:bg-neutral-800 px-2 py-1 rounded-full">
                11 Fields
            </span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">

                        <!-- Country -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Country <span class="text-red-500">*</span>
                            </label>

                            <select name="country"
                                    id="ucountry"
                                    onchange="getAllStateUpdate(this.value)"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] focus:border-brand outline-none"
                                    required>

                                <option>Please Select</option>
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

                        <!-- State -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                State <span class="text-red-500">*</span>
                            </label>

                            <select name="state"
                                    id="ustate"
                                    onchange="getAllDistrcitUpdate(this.value)"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] focus:border-brand outline-none"
                                    required>

                                <option value="">Please Select</option>

                            </select>
                        </div>

                        <!-- District -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                District <span class="text-red-500">*</span>
                            </label>

                            <select name="district" id="udistrict"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] focus:border-brand outline-none"
                                    required>

                                <option value="">Please Select</option>

                            </select>
                        </div>

                        <!-- City -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                City <span class="text-red-500">*</span>
                            </label>

                            <input
                                    type="text"
                                    name="city"
                                    id="ucity"
                                    required
                                    placeholder="Enter City"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand">
                        </div>

                        <!-- SAP City Code -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                SAP City Code <span class="text-red-500">*</span>
                            </label>

                            <input
                                    type="text"
                                    id="usapcitycode"
                                    name="sap_city_code"
                                    required
                                    placeholder="SAP City Code"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand">
                        </div>

                        <!-- Response TAT -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Response TAT
                            </label>

                            <input
                                    type="number"
                                    name="response_tat"
                                    id="response_tat"
                                    placeholder="Hours"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand">
                        </div>

                        <!-- Resolution TAT -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Resolution TAT
                            </label>

                            <input
                                    type="number"
                                    name="resolution_tat"
                                    id="resolution_tat"
                                    placeholder="Hours"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand">
                        </div>

                        <!-- Pincode -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Pincode
                            </label>

                            <input
                                    type="text"
                                    maxlength="6"
                                    name="pincode"
                                    id="upincode"
                                    placeholder="Enter Pincode"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand">
                        </div>

                        <!-- Deliver By -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Deliver By
                            </label>

                            <select
                                    name="deliver_by"
                                    id="deliver_by"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] focus:border-brand outline-none">

                                <option value="Distributor">Distibutor</option>
                                <option value="Van">Van</option>

                            </select>
                        </div>

                        <!-- CFA -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                CFA
                            </label>

                            <select
                                    name="cfa"
                                    id="ucfa"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] focus:border-brand outline-none">

                                <option value="">Please Select CFA</option>
                                <?php
                                $sql_cfa="select locationid,locationname from location_master where status='A' and location_type!='ASP' $state";
                                $rs_cfa=mysqli_query($link1,$sql_cfa) or die(mysqli_error($link1));?>
                                <?php while($row_cfa=mysqli_fetch_assoc($rs_cfa)){?>
                                    <option value="<?=$row_cfa['locationid']?>">
                                        <?=$row_cfa['locationname']?>
                                    </option>
                                <?php }?>
                            </select>
                        </div>

                        <!-- Transit TAT -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Transit TAT
                            </label>

                            <input
                                    type="number"
                                    name="transit_tat"
                                    placeholder="Days"
                                    class="w-full h-10 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-[13px] outline-none focus:border-brand">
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

            <button type="submit" name="update_city" form="updatecityaform"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white whitespace-nowrap hover:bg-brand-dark [&_svg]:w-[15px] [&_svg]:h-[15px]">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Update
            </button>
        </div>

    </div>
</div>
<script>

    async function getAllStateUpdate(countryid, selectedStateId = null) {
        const stateSelect = document.getElementById("ustate");
        stateSelect.innerHTML = `<option value="">Loading...</option>`;
        if (!countryid) {
            stateSelect.innerHTML = `<option value="">Please Select</option>`;
            return;
        }

        try {
            const response = await fetch(
                `../pagination/global-data-grid.php?country_by_state=1&country=${countryid}`
            );
            if (!response.ok) { throw new Error(response.statusText); }
            const states = await response.json();
            stateSelect.innerHTML = `<option value="">Please Select</option>`;
            states.forEach(state => {
                stateSelect.innerHTML += `<option value="${state.stateid}">${state.state}</option>`;
            });
            if (selectedStateId !== null && selectedStateId !== undefined) {
                selectboxDefaultvalue('ustate', selectedStateId);
            }
        } catch (err) {
            console.error(err);
            stateSelect.innerHTML = `<option value="">Unable to load states</option>`;
        }
    }

    async function getAllDistrcitUpdate(stateid, selectedDistrictId = null) {
        const distrcitS = document.getElementById("udistrict");
        const country = document.getElementById("ucountry");
        distrcitS.innerHTML = `<option value="">Loading...</option>`;
        if (!stateid) {
            distrcitS.innerHTML = `<option value="">Please Select</option>`;
            return;
        }
        try {
            const co = country.value;
            const response = await fetch(`../pagination/global-data-grid.php?state_by_district=1&countryid=${co}&stateid=${stateid}`);
            if (!response.ok) { throw new Error(response.statusText); }
            const distrcitSelect = await response.json();
            distrcitS.innerHTML = `<option value="">Please Select</option>`;
            distrcitSelect.forEach(distrcit => {
                distrcitS.innerHTML += `<option value="${distrcit.districtid}">${distrcit.district} ( ${distrcit.districtcode} )</option>`;
            });
            if (selectedDistrictId !== null && selectedDistrictId !== undefined) {
                selectboxDefaultvalue('udistrict', selectedDistrictId);
            }
        } catch (err) {
            console.error(err);
            distrcitS.innerHTML = `<option value="">Unable to load District</option>`;
        }
    }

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

    async function updatecitymaster(id) {

        try {
            const response = await fetch(`coresystem/cs-city-master.php?view_city=1&cityid=${id}`);
            if (!response.ok) { throw new Error(response.statusText); }
            const result = await response.json();
            if (result.status !== 'success') {
                if (typeof showToast === 'function') {
                    showToast(result.message || 'City not found.', true);
                } else {
                    alert(result.message || 'City not found.');
                }
                return;
            }

            const city = result.data;

            // simple fields — pehle hi fill kar do
            document.getElementById('cityid').value        = city.id;
            document.getElementById('ucity').value          = city.city;
            document.getElementById('usapcitycode').value   = city.cityid;   // cityid nahi, sap_city_code
            document.getElementById('response_tat').value   = city.response_tat;
            document.getElementById('resolution_tat').value = city.resolution_tat;
            document.getElementById('upincode').value       = city.pincode;
            document.getElementById('utransit_tat').value   = city.transit_tat;

            // dropdowns — SAHI CRAM MEIN: country select -> state list load+select -> district list load+select
            selectboxDefaultvalue('ucountry', city.countryid);
            await getAllStateUpdate(city.countryid, city.stateid);
            await getAllDistrcitUpdate(city.stateid, city.districtid);

            selectboxDefaultvalue('ucfa', city.cfa);
            selectboxDefaultvalue('deliver_by', city.deliver_by);

            if (typeof refreshProgressBar === 'function') {
                refreshProgressBar('updatecityaform');
            }

            // modal open
            const overlay = document.getElementById('editModalOverlay');
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            document.body.classList.add('overflow-hidden');

        } catch (err) {
            console.error(err);
            if (typeof showToast === 'function') {
                showToast('Server error while loading city.', true);
            }
        }
    }

</script>
