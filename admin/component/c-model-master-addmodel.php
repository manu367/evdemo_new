<?php
global $link1;
?>
<!-- ============ ADD MODEL MODAL — sectioned form ============ -->
<div id="addModalOverlay" class="modal-overlay hidden fixed inset-0 bg-black/50 items-start justify-center z-[100] py-[6vh] px-4 overflow-y-auto">
    <div class="bg-white dark:bg-neutral-900 rounded-[14px] shadow-xl border border-neutral-200 dark:border-neutral-800 max-w-[960px] w-[96vw] p-0 flex flex-col max-h-[88vh] overflow-hidden">

        <!-- Header -->
        <div class="shrink-0 flex items-center gap-3.5 px-[26px] py-5 text-white relative bg-gradient-to-r from-brand to-brand-dark">
            <div class="w-11 h-11 rounded-xl bg-white/[.16] shrink-0 flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h3 class="m-0 text-[17px] font-extrabold">Add Model Master</h3>
                <div class="text-[12px] opacity-85 mt-0.5 font-semibold">Fill details for a new Model entry</div>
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
            <form id="addModelForm" novalidate  action="coresystem/cs-model-master.php" method="post" enctype="multipart/form-data">

                <!-- ================= Basic Details ================= -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-4">

                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-[30px] h-[30px] rounded-lg flex items-center justify-center bg-blue-50 text-blue-600">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold"> Basic Details </div>
                            <div class="text-[11px] text-neutral-400"> Fill model basic information </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Model Code -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1"> Model Code / SAP  <span class="text-red-500">*</span></label>
                            <input type="text" name="modelcode" placeholder="Enter Model Code" required
                                   class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold mb-1"> SAP Hana Code  <span class="text-red-500">*</span></label>
                            <input type="text" name="saphanacode" placeholder="Enter SAP Hana Code" required
                                   class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Model -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1"> Model <span class="text-red-500">*</span> </label>
                            <input type="text" name="modelname" placeholder="Enter Model Name" required
                                   class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                        </div>
                    </div>
                </div>

                <!-- ================= Master Selection ================= -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-4">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-[30px] h-[30px] rounded-lg flex items-center justify-center bg-violet-50 text-violet-600">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <path d="M5 5h14v14H5z" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold">Master Selection</div>
                            <div class="text-[11px] text-neutral-400">Select related master records</div>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Sub Category -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">
                                MG-1 / Sub Category <span class="text-red-500">*</span>
                            </label>
                            <select name="subcategoryid" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $wh = mysqli_query($link1, "select * from sub_category_master where status='A' order by categoryname") or die(mysqli_error($link1));
                                while ($rowwh = mysqli_fetch_array($wh)) { ?>
                                    <option value="<?=$rowwh['categoryid'];?>"><?=$rowwh['categoryname']?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Division -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1"> Division <span class="text-red-500">*</span> </label>
                            <select name="division" id="division" onchange="showbatterydiv(this.value);" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql_division = mysqli_query($link1, " select division,division_name,categoryid from item_division_master where status = 'Active' order by division ");
                                while ($data_division = mysqli_fetch_array($sql_division)) { ?>
                                    <option value="<?=$data_division['division']?>"><?=$data_division['division_name']." | ".$data_division['division']?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Brand -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1"> MG-2 / Brand <span class="text-red-500">*</span></label>
                            <select name="brand" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $brand = mysqli_query($link1, " select * from brand_master where status = 'A'");
                                while ($data = mysqli_fetch_array($brand)) { ?>
                                    <option value="<?=$data['brandid']?>"><?=$data['brandname']?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- MG-3 Product -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1"> MG-3 / Product <span class="text-red-500">*</span></label>
                            <select name="product" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $wh = mysqli_query($link1, "select * from product_master where status='A' order by productid") or die(mysqli_error($link1));
                                while ($rowwh = mysqli_fetch_array($wh)) { ?>
                                    <option value="<?=$rowwh['productid']?>"><?=$rowwh['productname']?> (<?=$rowwh['productid']?>)</option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- No. of Battery — sirf division code '22' pe show/required hoga -->
                        <div style="display:none" id="showbattry">
                            <label class="block text-[11px] font-bold mb-1"> No. of Battery <span class="text-red-500">*</span></label>
                            <input type="number" min="1" id="no_of_battery" name="no_of_battery"
                                   class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold mb-1"> MG-4 Battery Capacity </label>
                            <select name="batterycapacity" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql_mat = "select mat_group from mat_group_master where status='A'";
                                $rs_mat = mysqli_query($link1, $sql_mat) or die(mysqli_error($link1));
                                while ($row_mat = mysqli_fetch_assoc($rs_mat)) { ?>
                                    <option value="<?=$row_mat['mat_group']?>"><?=$row_mat['mat_group']?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- MG-5 Warranty -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1"> MG-5 Warranty <span class="text-red-500">*</span> </label>
                            <select name="warrantyid" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql_war = "select warranty_month from warranty_month_master where status='A' order by warranty_month";
                                $rs_war = mysqli_query($link1, $sql_war) or die(mysqli_error($link1));
                                while ($row_war = mysqli_fetch_assoc($rs_war)) { ?>
                                    <option value="<?=$row_war['warranty_month']?>"><?=$row_war['warranty_month']?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- Category -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1"> Category <span class="text-red-500">*</span> </label>
                            <select name="category" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <option value="FAAST">FAAST</option>
                                <option value="FREEDUM LI">FREEDUM LI</option>
                                <option value="LSS1">LSS1</option>
                                <option value="LSS2">LSS2</option>
                                <option value="LSS3">LSS3</option>
                                <option value="F2B">F2B</option>
                                <option value="F2T">F2T</option>
                                <option value="F2F">F2F</option>
                                <option value="F3">F3</option>
                            </select>
                        </div>

                        <!-- Eligible TRC -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1"> Eligible For TRC <span class="text-red-500">*</span></label>
                            <select name="eligibletrc" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <option value="Y">Yes</option>
                                <option value="N">No</option>
                            </select>
                        </div>

                        <!-- RO Type -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">RO Type<span class="text-red-500">*</span></label>
                            <select name="rotype" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql_ro = "select * from rotype_master where status='A'";
                                $rs_ro = mysqli_query($link1, $sql_ro) or die(mysqli_error($link1));
                                while ($row_rotype = mysqli_fetch_assoc($rs_ro)) { ?>
                                    <option value="<?=$row_rotype['id']?>"><?=$row_rotype['roname']?></option>
                                <?php } ?>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- ================= Additional Details ================= -->
                <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-4">
                    <div class="flex items-center gap-2.5 mb-4">
                        <div class="w-[30px] h-[30px] rounded-lg flex items-center justify-center bg-green-50 text-green-600">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24">
                                <path d="M5 12h14M12 5v14" stroke="currentColor" stroke-width="2"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-[13px] font-extrabold">Additional Details</div>
                            <div class="text-[11px] text-neutral-400">Warranty & Price</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-4">
                        <!-- Applicable Conditional Warranty -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">Applicable Conditional Warranty<span class="text-red-500">*</span></label>
                            <select id="mkp" name="conditionalwarranty" onchange="ApplicableConditionalWarranty();" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <option value="Yes">Yes</option>
                                <option value="No">No</option>
                            </select>
                        </div>

                        <!-- Model Price -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">Model Price<span class="text-red-500">*</span></label>
                            <div class="relative">
                                <span class="absolute left-3 top-1/2 -translate-y-1/2 text-neutral-400 font-bold">₹</span>
                                <input type="number" step="0.01" name="modelprice" placeholder="0.00" required
                                       class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 pl-8 pr-3 text-sm outline-none focus:border-brand">
                            </div>
                        </div>

                        <div style="display:none" id="conditionwarrentymonth">
                            <label class="block text-[11px] font-bold mb-1">Conditional Warranty Months<span class="text-red-500">*</span></label>
                            <select name="conditionalwarrantymonth"
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $sql_war = "select warranty_month from warranty_month_master where status='A'";
                                $rs_war = mysqli_query($link1, $sql_war) or die(mysqli_error($link1));
                                while ($row_war = mysqli_fetch_assoc($rs_war)) { ?>
                                    <option value="<?=$row_war['warranty_month']?>"><?=$row_war['warranty_month']?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <div style="display:none" id="warrentyapplicablefromdate">
                            <label class="block text-[11px] font-bold mb-1">Warranty Applicable From Date</label>
                            <input type="date" name="warrentyapplicationfromdate"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 pl-8 pr-3 text-sm outline-none focus:border-brand">
                        </div>

                        <div style="display:none" id="warrentyapplicablefromto">
                            <label class="block text-[11px] font-bold mb-1">Warranty Applicable To Date</label>
                            <input type="date" name="warrentyapplicationtodate"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 pl-8 pr-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Remark -->
                        <div class="md:col-span-2">
                            <label class="block text-[11px] font-bold mb-1">Remark </label>
                            <textarea name="remark" rows="3" placeholder="Enter Remark..."
                                      class="w-full rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 py-2 text-sm outline-none resize-none focus:border-brand"></textarea>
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

            <button type="submit" name="save_model" form="addModelForm"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white whitespace-nowrap hover:bg-brand-dark [&_svg]:w-[15px] [&_svg]:h-[15px]">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Add
            </button>
        </div>

    </div>
</div>

<script>


    /* ==========================================================
       Division -> No. of Battery show/hide + required toggle
       (same behaviour as legacy showbatterydiv(), division code '22')
       ========================================================== */
    function showbatterydiv(val) {
        const code = String(val).split("^")[0];
        const battryDiv = document.getElementById("showbattry");
        const battryInput = document.getElementById("no_of_battery");
        if (code === '22') {
            battryDiv.style.display = "block";
        } else {
            battryDiv.style.display = "none";
            battryInput.value = "";
        }
    }

    function ApplicableConditionalWarranty() {
        const mkp = document.getElementById("mkp");
        const conditionwarrentymonth = document.getElementById("conditionwarrentymonth");
        const warrentyapplicablefromdate = document.getElementById("warrentyapplicablefromdate");
        const warrentyapplicablefromto = document.getElementById("warrentyapplicablefromto");

        const monthSelect = conditionwarrentymonth.querySelector('select');
        const fromInput = warrentyapplicablefromdate.querySelector('input');
        const toInput = warrentyapplicablefromto.querySelector('input');

        if (mkp.value === 'Yes') {
            conditionwarrentymonth.style.display = 'block';
            warrentyapplicablefromdate.style.display = 'block';
            warrentyapplicablefromto.style.display = 'block';
        } else {
            conditionwarrentymonth.style.display = 'none';
            warrentyapplicablefromdate.style.display = 'none';
            warrentyapplicablefromto.style.display = 'none';
        }

    }

</script>