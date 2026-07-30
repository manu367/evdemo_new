<!-- ============ ADD LOCATION MODAL — sectioned form ============ -->
<div id="editModalOverlay" class="modal-overlay hidden fixed inset-0 bg-black/50 items-start justify-center z-[100] py-[6vh] px-4 overflow-y-auto">
    <div class="bg-white dark:bg-neutral-900 rounded-[14px] shadow-xl border border-neutral-200 dark:border-neutral-800 max-w-[960px] w-[96vw] p-0 flex flex-col max-h-[88vh] overflow-hidden">

        <!-- Header -->
        <div class="shrink-0 flex items-center gap-3.5 px-[26px] py-5 text-white relative bg-gradient-to-r from-brand to-brand-dark">
            <div class="w-11 h-11 rounded-xl bg-white/[.16] shrink-0 flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h3 class="m-0 text-[17px] font-extrabold">Update Vendor Master</h3>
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
            <form id="updteVendor" action="coresystem/cs-vendor-master.php" method="post">
                <input type="hidden" name="vendorid" id="vendorid" >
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
                            <input type="text" name="vendor_name" id="uvendor_name" required
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- SAP Code -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                SAP Code
                            </label>
                            <input type="text" name="sap_code" id="usap_code"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Email
                            </label>
                            <input type="email" name="email" id="uemail"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Phone -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Phone
                            </label>
                            <input type="text" name="phone" id="uphone"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Mobile -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Mobile <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="mobile" required id="umobile"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Fax -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Fax
                            </label>
                            <input type="text" name="fax" id="ufax"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Address 1 -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Address Line 1 <span class="text-red-500">*</span>
                            </label>
                            <textarea rows="3" name="address1" required id="uaddress1"
                                      class="w-full rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 py-2 text-sm outline-none resize-none focus:border-brand"></textarea>
                        </div>

                        <!-- Address 2 -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Address Line 2 <span class="text-red-500">*</span>
                            </label>
                            <textarea rows="3" name="address2" required id="uaddress2"
                                      class="w-full rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 py-2 text-sm outline-none resize-none focus:border-brand"></textarea>
                        </div>

                        <!-- Landmark -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Landmark
                            </label>
                            <input type="text" name="landmark" id="ulandmark"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Country -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Country <span class="text-red-500">*</span>
                            </label>
                            <select name="country" required id="ucountry"
                                    onchange="getState(this.value)"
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
                            <select name="state" required id="ustate"
                                    onchange="getAllCities(this.value)"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                            </select>
                        </div>

                        <!-- City -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                City <span class="text-red-500">*</span>
                            </label>
                            <select name="city" required id="ucity"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                            </select>
                        </div>

                        <!-- Pincode -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Pincode <span class="text-red-500">*</span>
                            </label>
                            <input type="text" name="pincode" required id="upincode"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Company -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Company Name <span class="text-red-500">*</span>
                            </label>
                            <select name="company" required id="ucompany"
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
                            <input type="text" name="gst_no" id="ugst_no"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                Status <span class="text-red-500">*</span>
                            </label>
                            <select name="status" required id="ustatus"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <option value="A">Active</option>
                                <option value="D">Deactive</option>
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

            <button type="submit" name="update_vendor" form="updteVendor"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white whitespace-nowrap hover:bg-brand-dark [&_svg]:w-[15px] [&_svg]:h-[15px]">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Update
            </button>
        </div>

    </div>
</div>

<script>

    async function getState(countryid) {
        try {
            const response = await fetch(`../pagination/global-data-grid.php?country_by_state=1&country=${countryid}`);

            if (!response.ok) {
                throw new Error("Failed to fetch states");
            }

            const states = await response.json();

            const stateSelect = document.getElementById("ustate");

            // Reset state dropdown
            stateSelect.innerHTML = `<option value="">Please Select</option>`;

            // City bhi reset kar do
            document.getElementById("ucity").innerHTML = `<option value="">Please Select</option>`;

            // Add all states
            states.forEach(state => {
                const option = document.createElement("option");
                option.value = state.stateid;
                option.textContent = state.state;
                stateSelect.appendChild(option);
            });

        } catch (error) {
            console.error("Error loading states:", error);
        }
    }


    async function getAllCities(stateid, selectedCity = "") {
        try {
            const response = await fetch(`../pagination/global-data-grid.php?state_by_city=1&state=${stateid}`);

            if (!response.ok) {
                throw new Error("Failed to fetch cities");
            }

            const cities = await response.json();

            const citySelect = document.getElementById("ucity");

            // Reset city dropdown
            citySelect.innerHTML = `<option value="">Please Select</option>`;

            // Add cities
            cities.forEach(city => {
                const option = document.createElement("option");
                option.value = city.cityid;
                option.textContent = city.city;

                if (String(city.cityid) === String(selectedCity)) {
                    option.selected = true;
                }

                citySelect.appendChild(option);
            });

        } catch (error) {
            console.error("Error loading cities:", error);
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

    async function updatevendormaster(id) {
        try {
            const response = await fetch(`coresystem/cs-vendor-master.php?view_vendor=1&vendorid=${id}`);
            if (!response.ok) {throw new Error(response.statusText);}
            const result = await response.json();
            if (result.status !== 'success') {
                alert(result.message || 'Brand not found.', true);
                return;
            }

            const brand = result.data;



            document.getElementById('vendorid').value = brand.partyid;
            document.getElementById('uvendor_name').value = brand.name;
            document.getElementById('usap_code').value = brand.sapcode;
            document.getElementById('uemail').value = brand.email;
            document.getElementById('uphone').value = brand.phone;
            document.getElementById('umobile').value = brand.mobile;
            document.getElementById('ufax').value = brand.fax;
            document.getElementById('uaddress1').value = brand.address1;
            document.getElementById('uaddress2').value = brand.address2;
            document.getElementById('ulandmark').value = brand.landmark;
            document.getElementById('upincode').value = brand.pincode;
            document.getElementById('ugst_no').value = brand.gst_no;

            await getState(brand.countryid);

            selectboxDefaultvalue('ustatus', brand.status);
            selectboxDefaultvalue('ucountry', brand.countryid);
            selectboxDefaultvalue('ustate', brand.stateid);
            await getAllCities(brand.stateid);
            selectboxDefaultvalue('ucity', brand.cityid);
            selectboxDefaultvalue('ucompany', brand.companyid);

            refreshProgressBar('updteVendor');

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