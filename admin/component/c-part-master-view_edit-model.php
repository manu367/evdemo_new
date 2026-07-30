<!-- ============ ADD PART MODAL — sectioned form ============ -->
<div id="editModalOverlay" class="modal-overlay hidden fixed inset-0 bg-black/50 items-start justify-center z-[100] py-[6vh] px-4 overflow-y-auto">
    <div class="bg-white dark:bg-neutral-900 rounded-[14px] shadow-xl border border-neutral-200 dark:border-neutral-800 max-w-[960px] w-[96vw] p-0 flex flex-col max-h-[88vh] overflow-hidden">

        <!-- Header -->
        <div class="shrink-0 flex items-center gap-3.5 px-[26px] py-5 text-white relative bg-gradient-to-r from-brand to-brand-dark">
            <div class="w-11 h-11 rounded-xl bg-white/[.16] shrink-0 flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h3 class="m-0 text-[17px] font-extrabold">Update Part</h3>
                <div class="text-[12px] opacity-85 mt-0.5 font-semibold">Update part master entry for the catalogue</div>
            </div>
            <div class="flex-1"></div>
            <div class="flex items-center gap-[9px] bg-white/[.14] rounded-full py-1.5 pl-1.5 pr-[13px] shrink-0" title="Required fields completed">
                <svg class="w-[26px] h-[26px] shrink-0" viewBox="0 0 36 36">
                    <circle cx="18" cy="18" r="15.5" fill="none" stroke="rgba(255,255,255,.28)" stroke-width="3.5"/>
                    <circle id="apProgressRing" cx="18" cy="18" r="15.5" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="97.4" stroke-dashoffset="97.4" transform="rotate(-90 18 18)"/>
                </svg>
                <span class="text-[11.5px] font-extrabold whitespace-nowrap" id="apProgressText">0 / 15</span>
            </div>
            <button title="Close" onclick="closeAddPartModal(this)"
                    class="w-8 h-8 rounded-[9px] border-none bg-white/[.14] text-white cursor-pointer flex items-center justify-center shrink-0 hover:bg-white/[.26]">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
            </button>
        </div>

        <!-- Body -->
        <div class="flex-1 overflow-y-auto px-[26px] pt-5 pb-1.5 bg-neutral-50 dark:bg-neutral-950">

            <form id="updateform" action="../coresystem/cs-part-master.php" method="post" enctype="multipart/form-data">
                <input type="hidden" id="partid" name="partid" value="">
                <input type="hidden" name="formaction" value="update">

                <!-- Basic Details -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-blue-50 dark:bg-blue-950/40 text-blue-600 dark:text-blue-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="1.8"/><path d="M4 9h16" stroke="currentColor" stroke-width="1.8"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Basic Details</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">Identity of the part in the catalogue</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">5 fields</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3.5">
                        <!--                        Part Name-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Part Name<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="text" id="upartname" name="partname" placeholder="e.g. RR Winker RH" oninput="updateApProgress()"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <!--                        Part code-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Part Code<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="text" id="upartcode" name="partcode" placeholder="e.g. 11124167"
                                   oninput="updateApProgress(); partcodecheck(event);"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                            <div class="text-[10.5px] font-semibold mt-1 hidden" data-role="partcodeMsg"></div>
                        </div>
                        <!--                        product id-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Product <span class="text-red-500 ml-0.5">*</span></label>
                            <select name="productid" id="uproductid"
                                    onchange="onProductChange();updateApProgress();"
                                    class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql = "SELECT productid, productname FROM product_master";
                                $result = mysqli_query($link1, $sql);

                                if ($result && mysqli_num_rows($result) > 0) {
                                    while ($row = mysqli_fetch_assoc($result)) {
                                        ?>
                                        <option value="<?= htmlspecialchars($row['productid']) ?>">
                                            <?= htmlspecialchars($row['productname']) ?>
                                        </option>
                                        <?php
                                    }
                                }
                                ?>

                            </select>
                        </div>
                        <!--                        model id-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Model<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <select id="umodelid" name="modelid" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                            </select>
                        </div>
                        <!--                        Brand id-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Brand<span class="text-red-500 ml-0.5">*</span></label>
                            <select name="apBrandId"  id="ubrandid" onchange="updateApProgress()" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql = "SELECT brandid, brandname FROM brand_master where status='A'";
                                $result = mysqli_query($link1, $sql);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <option value="<?= $row['brandid']; ?>"><?= htmlspecialchars($row['brandname']); ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- unit id-->
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Unit<span class="text-red-500 ml-0.5">*</span></label>
                            <select name="apunitId" id="uunitid" onchange="updateApProgress()" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql = "SELECT unitid, unitname FROM unit_master where status='A'";
                                $result = mysqli_query($link1, $sql);
                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <option value="<?= $row['unitid']; ?>"><?= htmlspecialchars($row['unitname']); ?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Status<span class="text-red-500 ml-0.5">*</span></label>
                            <select id="ustatus" name="ustatus"  onchange="updateAlProgress()" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="A">Active</option>
                                <option value="D">Inactive</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Classification -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-violet-50 dark:bg-violet-950/40 text-violet-600 dark:text-violet-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M21 8l-9-5-9 5 9 5 9-5Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/><path d="M3 8v8l9 5 9-5V8M12 13v8" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Classification</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">How this part is grouped and tracked</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">6 fields</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3.5">
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Type<span class="text-red-500 ml-0.5">*</span></label>
                            <select id="uapType" name="apType" onchange="updateApProgress()"
                                    class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql = "SELECT typeid,parttype  FROM `part_type_master` WHERE STATUS='A'";
                                $result = mysqli_query($link1, $sql);

                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <option value="<?= $row['typeid']; ?>">
                                        <?= htmlspecialchars($row['parttype']); ?>
                                    </option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Model Type<span class="text-red-500 ml-0.5">*</span></label>
                            <select id="uapModelType" name="apModelType" onchange="updateApProgress()" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <option value="2_wheeler">2 Wheeler</option>
                                <option value="3_wheeler">3 Wheeler</option>
                            </select>
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Serialied Type<span class="text-red-500 ml-0.5">*</span></label>
                            <select id="uapSerializedType" name="apSerializedType" onchange="updateApProgress()"
                                    class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <option value="serialized">Serialized</option>
                                <option value="non-serialized">Non-Serialized</option>
                            </select>
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Part Category<span class="text-red-500 ml-0.5">*</span></label>
                            <select id="uapPartCategory" name="apPartCategory" onchange="updateApProgress()"
                                    class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql = "SELECT part_id,part_name FROM `part_category` WHERE STATUS='A'";
                                $result = mysqli_query($link1, $sql);

                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <option value="<?= $row['part_id']; ?>">
                                        <?= htmlspecialchars($row['part_name']); ?>
                                    </option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Product Category<span class="text-red-500 ml-0.5">*</span></label>
                            <select id="uapProductCategory" name="apProductCategory" onchange="updateApProgress()"
                                    class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql = "SELECT categoryid,categoryname FROM `sub_category_master` WHERE STATUS='A'";
                                $result = mysqli_query($link1, $sql);

                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <option value="<?= $row['categoryid']; ?>">
                                        <?= htmlspecialchars($row['categoryname']); ?>
                                    </option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Division<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <select id="uapDivision" name="apDivision"
                                    class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql = "SELECT id,division_name,division FROM `item_division_master` WHERE STATUS='Active'";
                                $result = mysqli_query($link1, $sql);

                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <option value="<?= $row['id']; ?>">
                                        <?= htmlspecialchars($row['division_name']); ?> (<?= htmlspecialchars($row['division']); ?>)
                                    </option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Pricing -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-green-50 dark:bg-green-950/40 text-green-600 dark:text-green-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.8"/><path d="M12 7v10M9 9.5c0-1.4 1.3-2.5 3-2.5s3 .9 3 2.2c0 3-6 1.6-6 4.6 0 1.3 1.3 2.2 3 2.2s3-1.1 3-2.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Pricing</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">All amounts in ₹ (INR)</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">5 fields</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3.5">
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Purchase Price<span class="text-red-500 ml-0.5">*</span></label>
                            <div class="relative">
                                <span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[12px] font-extrabold text-neutral-400 pointer-events-none">₹</span>
                                <input type="number" id="uapPurchasePrice" name="apPurchasePrice" placeholder="0.00" oninput="updateApProgress()" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] pl-6 pr-2.5 outline-none focus:border-brand"></div>
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Location Price<span class="text-red-500 ml-0.5">*</span></label>
                            <div class="relative"><span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[12px] font-extrabold text-neutral-400 pointer-events-none">₹</span>
                                <input type="number" id="uapLocationPrice" name="apLocationPrice" placeholder="0.00" oninput="updateApProgress()"
                                       class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] pl-6 pr-2.5 outline-none focus:border-brand"></div>
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">SD/SDD Price<span class="text-red-500 ml-0.5">*</span></label>
                            <div class="relative"><span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[12px] font-extrabold text-neutral-400 pointer-events-none">₹</span>
                                <input type="number" id="uapSdPrice" name="apSdPrice" placeholder="0.00" oninput="updateApProgress()"
                                       class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] pl-6 pr-2.5 outline-none focus:border-brand"></div>
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">MRP<span class="text-red-500 ml-0.5">*</span></label>
                            <div class="relative"><span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[12px] font-extrabold text-neutral-400 pointer-events-none">₹</span>
                                <input type="number" id="uapMRP" name="apMrp" placeholder="0.00" oninput="updateApProgress()"
                                       class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] pl-6 pr-2.5 outline-none focus:border-brand"></div>
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">B2B Price<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <div class="relative"><span class="absolute left-2.5 top-1/2 -translate-y-1/2 text-[12px] font-extrabold text-neutral-400 pointer-events-none">₹</span>
                                <input type="number" id="uapB2bPrice" name="apB2bPrice" placeholder="0.00"
                                       class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] pl-6 pr-2.5 outline-none focus:border-brand"></div>
                        </div>
                    </div>
                </div>

                <!-- Compliance, Warranty & Stock -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-orange-50 dark:bg-orange-950/40 text-orange-600 dark:text-orange-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Compliance, Warranty &amp; Stock</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">Tax code, coverage and reorder settings</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">6 fields</span>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-3.5">
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">HSN Code<span class="text-red-500 ml-0.5">*</span></label>
                            <select id="uapHsnCode" name="apHsnCode" onchange="updateApProgress()" class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql = "select hsn_code from tax_hsn_master where status='1' order by id";
                                $result = mysqli_query($link1, $sql);

                                while ($row = mysqli_fetch_assoc($result)) {
                                    ?>
                                    <option value="<?= $row['hsn_code']; ?>">
                                        <?= htmlspecialchars($row['hsn_code']); ?>
                                    </option>
                                    <?php
                                }
                                ?>
                            </select>
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">MSL Require<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <select id="uapMslRequire" name="apMslRequire"
                                    class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand"><option value="">Please Select</option><option>Yes</option><option>No</option></select>
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">Warranty Days<span class="text-red-500 ml-0.5">*</span></label>
                            <input type="number" id="uapWarrantyDays" name="apWarrantyDays" placeholder="e.g. 365" oninput="updateApProgress()"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>

                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">KM warranty<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="number" id="uapKmWarranty" name="apKmWarranty" placeholder="e.g. 5000"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                        <div class="apform-field">
                            <label class="block text-[11px] font-bold text-neutral-600 dark:text-neutral-300 mb-[5px]">MOQ<span class="text-neutral-400 font-semibold text-[10px] ml-1 uppercase tracking-[.03em]">optional</span></label>
                            <input type="number" id="uapMOQ" name="apMoq" placeholder="0" value="0"
                                   class="w-full h-9 rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                        </div>
                    </div>
                </div>

                <!-- Part Image -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-3.5">
                    <div class="flex items-center gap-2.5 mb-3.5">
                        <div class="w-[30px] h-[30px] rounded-[8px] shrink-0 flex items-center justify-center bg-pink-50 dark:bg-pink-950/40 text-pink-600 dark:text-pink-400 [&_svg]:w-[15px] [&_svg]:h-[15px]">
                            <svg viewBox="0 0 24 24" fill="none"><rect x="3" y="4" width="18" height="15" rx="2" stroke="currentColor" stroke-width="1.8"/><circle cx="8.5" cy="10" r="1.7" stroke="currentColor" stroke-width="1.6"/><path d="M21 15l-5.5-5-9 8" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/></svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold text-neutral-900 dark:text-white">Part Image</div>
                            <div class="text-[10.8px] text-neutral-400 mt-px font-semibold">A clear product photo helps warehouse and service teams</div>
                        </div>
                        <span class="ml-auto text-[10.5px] font-extrabold text-neutral-400 bg-neutral-50 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 rounded-full px-[9px] py-[3px] shrink-0">optional</span>
                    </div>

                    <input type="file" id="uapImageFile" name="apImageFile" accept="image/png,image/jpeg,image/jpg" class="hidden" onchange="onApFileChange(event)">

                    <div name="apDropzone"
                         onclick="triggerApFileSelect(this)"
                         ondragover="handleApDragOver(event)"
                         ondragleave="handleApDragLeave(event)"
                         ondrop="handleApDrop(event)"
                         class="border-[1.6px] border-dashed border-neutral-300 dark:border-neutral-700 rounded-xl p-5 text-center cursor-pointer transition-colors bg-neutral-50 dark:bg-neutral-800/60 hover:border-brand hover:bg-red-50 dark:hover:bg-red-950/20">
                        <div name="apDropzoneEmpty">
                            <svg class="w-6 h-6 text-neutral-400 mb-1.5 mx-auto" viewBox="0 0 24 24" fill="none"><path d="M12 16V4M7 9l5-5 5 5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/><path d="M4 16v3a2 2 0 002 2h12a2 2 0 002-2v-3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/></svg>
                            <div class="text-[12px] font-bold text-neutral-900 dark:text-white">Click to upload, or drag and drop</div>
                            <div class="text-[10.5px] text-neutral-400 mt-[3px]">PNG or JPG, up to 5MB</div>
                        </div>
                        <div class="hidden items-center gap-3 py-1.5 px-1" id="apDropzonePreview">
                            <img id="uapPreviewimg" data-id="apPreviewImg" src="" alt="Preview" class="w-14 h-14 rounded-[10px] object-cover border border-neutral-200 dark:border-neutral-700 shrink-0">
                            <div>
                                <div class="text-[12px] font-bold text-neutral-900 dark:text-white break-all" id="apFileName">—</div>
                                <div class="text-[10.5px] text-neutral-400 mt-[3px]">Click to replace</div>
                            </div>
                            <button type="button" onclick="removeApImage(event)" title="Remove image"
                                    class="ml-auto w-7 h-7 rounded-[7px] border border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-neutral-500 dark:text-neutral-300 cursor-pointer flex items-center justify-center shrink-0 hover:bg-red-50 dark:hover:bg-red-950/40 hover:text-red-600 dark:hover:text-red-400 hover:border-transparent">
                                <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                            </button>
                        </div>
                        <div class="text-[10.5px] font-semibold mt-2 hidden text-red-600 dark:text-red-400" data-role="apImageError"></div>
                    </div>
                </div>

            </form>

        </div>

        <!-- Footer -->
        <div class="shrink-0 flex items-center gap-3 px-[26px] py-3.5 border-t border-neutral-200 dark:border-neutral-800 bg-white dark:bg-neutral-900">
            <div class="text-[11.5px] text-neutral-400 [&_b]:text-neutral-900 dark:[&_b]:text-white" id="apFootHint"><b>15</b> required fields remaining</div>
            <div class="flex-1"></div>
            <button type="button" onclick="closeAddPartModal(this)" data-targetclose="closemodel"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer border border-transparent bg-transparent text-neutral-600 dark:text-neutral-300 whitespace-nowrap hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white">Cancel</button>

            <button type="submit" name="update" form="updateform"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white whitespace-nowrap hover:bg-brand-dark [&_svg]:w-[15px] [&_svg]:h-[15px]">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Update Part
            </button>
        </div>

    </div>
</div>

<script>
    const AL_TOTAL_REQUIRED__ = 15;
    const AL_RING_CIRC_ = 97.4;
    function updateAlProgress() {
        const form = document.getElementById('addLocationForm');
        if (!form) return;
        const requiredFields = form.querySelectorAll('[oninput*="updateAlProgress"], [onchange*="updateAlProgress"]');
        let filled = 0;
        requiredFields.forEach(el => { if (el.value && el.value.trim() !== '') filled++; });

        const remaining = Math.max(AL_TOTAL_REQUIRED_ - filled, 0);
        const pct = filled / AL_TOTAL_REQUIRED_;

        document.getElementById('alProgressText').textContent = filled + ' / ' + AL_TOTAL_REQUIRED_;
        document.getElementById('alProgressRing').setAttribute('stroke-dashoffset', AL_RING_CIRC_ * (1 - pct));
        document.getElementById('alFootHint').innerHTML = '<b>' + remaining + '</b> required fields remaining';
    }
</script>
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

    async function updatepartmaster(id) {
        try {
            const response = await fetch(`coresystem/cs-part-master.php?view=1&partid=${id}`);
            if (!response.ok) {throw new Error(response.statusText);}
            const result = await response.json();
            if (result.status !== true) {
                alert(result.message || 'Part not found.', true);
                return;
            }

            const part = result.data;




            document.getElementById('partid').value = part.partid;
            document.getElementById('upartname').value = part.partname;
            document.getElementById('upartcode').value = part.partcode;
            document.getElementById('uapPreviewimg').value = `${window.location.host}/${part.part_image}`;
            document.getElementById('uapPurchasePrice').value = part.purchaseprice;
            document.getElementById('uapLocationPrice').value = part.location_price;
            document.getElementById('uapSdPrice').value = part.asp_price;
            document.getElementById('uapWarrantyDays').value = part.warranty_days;
            document.getElementById('uapKmWarranty').value = part.mileage;
            document.getElementById('uapMOQ').value = part.moq;
            document.getElementById('uapMRP').value = part.saleprice;
            document.getElementById('uapB2bPrice').value = part.b2b_price;

            selectboxDefaultvalue('ustatus', part.status);
            selectboxDefaultvalue('uproductid', part.productid);
            selectboxDefaultvalue('umodelid', part.modelid);
            selectboxDefaultvalue('ubrandid', part.brandid);
            selectboxDefaultvalue('uunitid ', part.unitid);
            selectboxDefaultvalue('uapType ', part.type);
            selectboxDefaultvalue('uapModelType ', part.model_type);
            selectboxDefaultvalue('uapSerializedType ', part.serialized_type);
            selectboxDefaultvalue('uapPartCategory', part.part_category);
            selectboxDefaultvalue('uapProductCategory ', part.prd_category);
            selectboxDefaultvalue('uapDivision', part.division);
            selectboxDefaultvalue('uapHsnCode', part.hsn_code);
            selectboxDefaultvalue('uapMslRequire', part.msl_require);
            updateAlProgress();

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
