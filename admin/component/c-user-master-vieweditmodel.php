<!-- ============ ADD LOCATION MODAL — sectioned form ============ -->
<div id="editModalOverlay" class="modal-overlay hidden fixed inset-0 bg-black/50 items-start justify-center z-[100] py-[6vh] px-4 overflow-y-auto">
    <div class="bg-white dark:bg-neutral-900 rounded-[14px] shadow-xl border border-neutral-200 dark:border-neutral-800 max-w-[960px] w-[96vw] p-0 flex flex-col max-h-[88vh] overflow-hidden">

        <!-- Header -->
        <div class="shrink-0 flex items-center gap-3.5 px-[26px] py-5 text-white relative bg-gradient-to-r from-brand to-brand-dark">
            <div class="w-11 h-11 rounded-xl bg-white/[.16] shrink-0 flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h3 class="m-0 text-[17px] font-extrabold">Update User Master</h3>
                <div class="text-[12px] opacity-85 mt-0.5 font-semibold">Fill details for a new User entry</div>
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
        <div class="flex-1 overflow-y-auto px-6 pt-5 pb-2 bg-neutral-50 dark:bg-neutral-950">

            <form id="addUserForm"
                  action="coresystem/cs-user-master.php"
                  method="post"
                  enctype="multipart/form-data">

                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl p-5">

                    <!-- Section Heading -->
                    <div class="flex items-center gap-3 mb-5">
                        <div class="w-10 h-10 rounded-lg bg-blue-100 dark:bg-blue-900 flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" viewBox="0 0 24 24">
                                <path d="M12 12a4 4 0 100-8 4 4 0 000 8zm-7 8a7 7 0 0114 0"
                                      stroke="currentColor"
                                      stroke-width="2"
                                      stroke-linecap="round"/>
                            </svg>
                        </div>

                        <div>
                            <h4 class="text-sm font-bold text-neutral-900 dark:text-white">
                                Fill Details For New User
                            </h4>

                            <p class="text-xs text-neutral-500">
                                User Basic Information
                            </p>
                        </div>
                    </div>

                    <!-- Two Column -->
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                        <!-- ================= LEFT COLUMN ================= -->

                        <div class="space-y-3">

                            <!-- User Login -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    User / Login ID
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                        type="text"
                                        name="login_id"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm focus:border-brand outline-none">
                            </div>

                            <!-- Name -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Name
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                        type="text"
                                        name="name"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                            </div>

                            <!-- Email -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Email
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                        type="email"
                                        name="email"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                            </div>

                            <!-- Mobile -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Mobile
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                        type="text"
                                        name="mobile"
                                        maxlength="10"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                            </div>

                            <!-- Country -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Country
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                        name="country"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>
                                </select>
                            </div>

                            <!-- Pincode -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Pincode
                                </label>

                                <input
                                        type="text"
                                        name="pincode"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">
                            </div>

                            <!-- Zone -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Zone
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                        name="zone"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>

                                </select>
                            </div>

                            <!-- Division -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Division
                                </label>

                                <select
                                        name="division"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>

                                </select>
                            </div>

                            <!-- BSI -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    BSI
                                </label>

                                <select
                                        name="bsi"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>

                                </select>
                            </div>

                            <!-- Phone -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Phone
                                </label>

                                <input
                                        type="text"
                                        name="phone"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">
                            </div>

                            <!-- Department -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Department
                                </label>

                                <select
                                        name="department"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>

                                </select>
                            </div>

                            <!-- DOB -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Date Of Birth
                                </label>

                                <input
                                        type="date"
                                        name="dob"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">
                            </div>

                            <!-- Additional Details -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Additional Details
                                </label>

                                <textarea
                                        name="additional_details"
                                        rows="3"
                                        class="w-full rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 py-2 text-sm resize-none"></textarea>
                            </div>

                            <!-- Father -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Father Name
                                </label>

                                <input
                                        type="text"
                                        name="father_name"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">
                            </div>

                            <!-- Present Address -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Present Address
                                    <span class="text-red-500">*</span>
                                </label>

                                <textarea
                                        name="present_address"
                                        rows="3"
                                        required
                                        class="w-full rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 py-2 text-sm resize-none"></textarea>
                            </div>

                        </div>

                        <!-- RIGHT COLUMN STARTS IN PART-2 -->
                        <div class="space-y-3">
                            <!-- Aadhaar Number -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Aadhaar Number
                                </label>

                                <input
                                        type="text"
                                        name="aadhaar_no"
                                        maxlength="12"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                            </div>

                            <!-- SAP Code -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    SAP Code
                                    <span class="text-red-500">*</span>
                                </label>

                                <input
                                        type="text"
                                        name="sap_code"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                            </div>

                            <!-- User Type -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    User Type
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                        name="user_type"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>
                                    <option>Admin</option>
                                    <option>User</option>
                                    <option>Manager</option>
                                </select>
                            </div>

                            <!-- Designation -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Designation
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                        name="designation"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>
                                </select>
                            </div>

                            <!-- State -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    State
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                        name="state"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>
                                </select>
                            </div>

                            <!-- City -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    City
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                        name="city"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>
                                </select>
                            </div>

                            <!-- Regional Manager -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Regional Manager
                                </label>

                                <select
                                        name="regional_manager"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>
                                </select>
                            </div>

                            <!-- Reporting Manager -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Reporting Manager
                                </label>

                                <select
                                        name="reporting_manager"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>
                                </select>
                            </div>

                            <!-- Location -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Location
                                    <span class="text-red-500">*</span>
                                </label>

                                <select
                                        name="location"
                                        required
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>
                                </select>
                            </div>

                            <!-- Role -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Role
                                </label>

                                <select
                                        name="role"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>
                                </select>
                            </div>

                            <!-- Date of Joining -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Date Of Joining
                                </label>

                                <input
                                        type="date"
                                        name="joining_date"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none">
                            </div>

                            <!-- Monthly Salary -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Monthly Salary
                                </label>

                                <input
                                        type="number"
                                        name="salary"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none">
                            </div>

                            <!-- Permanent Address -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Permanent Address
                                </label>

                                <textarea
                                        name="permanent_address"
                                        rows="3"
                                        class="w-full rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 py-2 text-sm resize-none"></textarea>
                            </div>

                            <!-- Vehicle No -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Vehicle No.
                                </label>

                                <input
                                        type="text"
                                        name="vehicle_no"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">
                            </div>
                            <!-- Vehicle Type -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Vehicle Type
                                </label>

                                <select
                                        name="vehicle_type"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none">

                                    <option value="">Please Select</option>
                                    <option>Bike</option>
                                    <option>Car</option>
                                    <option>Scooter</option>
                                    <option>None</option>

                                </select>
                            </div>

                            <!-- Distance From Home -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Distance From Home To HO
                                </label>

                                <input
                                        type="number"
                                        name="distance_home_ho"
                                        value="10"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none">
                            </div>

                            <!-- Communication Charges -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Communication Charges
                                </label>

                                <input
                                        type="number"
                                        name="communication_charge"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none">
                            </div>

                            <!-- User For -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    User For
                                </label>

                                <select
                                        name="user_for"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>

                                </select>
                            </div>

                            <!-- TT Access -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    TT Access
                                </label>

                                <select
                                        name="tt_access"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option>No</option>
                                    <option>Yes</option>

                                </select>
                            </div>

                            <!-- Service Expert -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Service Expert
                                </label>

                                <select
                                        name="service_expert"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option value="">Please Select</option>

                                </select>
                            </div>

                            <!-- Hotel Limit -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Limit Allowed Per Day of Hotel
                                </label>

                                <input
                                        type="number"
                                        name="hotel_limit"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">
                            </div>

                            <!-- DA Allowed -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    DA Allowed
                                </label>

                                <input
                                        type="number"
                                        name="da_allowed"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">
                            </div>

                            <!-- Stock Price Limit -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Stock Price Limit
                                </label>

                                <input
                                        type="number"
                                        name="stock_price_limit"
                                        value="30000"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">
                            </div>

                            <!-- Eligible For TRC -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Eligible For TRC
                                </label>

                                <select
                                        name="eligible_trc"
                                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm">

                                    <option>No</option>
                                    <option>Yes</option>

                                </select>
                            </div>

                            <!-- Photo Upload -->
                            <div>
                                <label class="block text-xs font-bold mb-1">
                                    Photo Upload
                                </label>

                                <input
                                        type="file"
                                        name="photo"
                                        accept=".jpg,.jpeg,.png,.gif"
                                        class="block w-full text-sm
                           file:mr-4
                           file:px-4
                           file:py-2
                           file:rounded-lg
                           file:border-0
                           file:bg-brand
                           file:text-white
                           hover:file:bg-brand-dark">

                                <p class="text-[11px] text-neutral-500 mt-1">
                                    (jpeg / jpg / png / gif) Maximum Size : 2 MB
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            </form>

        </div>

        <!-- Footer -->
        <div class="shrink-0 flex items-center justify-end gap-3 px-6 py-4 border-t border-neutral-200 dark:border-neutral-800 bg-white dark:bg-neutral-900">
            <button
                    type="button"
                    onclick="closeAddPartModal(this)"
                    class="px-6 py-2.5 rounded-lg bg-neutral-200 hover:bg-neutral-300 dark:bg-neutral-700 dark:hover:bg-neutral-600 font-semibold">
                Cancel
            </button>
            <button
                    type="submit"
                    form="addUserForm"
                    name="save_user"
                    class="px-6 py-2.5 rounded-lg bg-brand hover:bg-brand-dark text-white font-semibold">
                Add
            </button>
        </div>
    </div>
</div>
<script>
    function updateusermaster(id){
        alert(id);
    }
</script>