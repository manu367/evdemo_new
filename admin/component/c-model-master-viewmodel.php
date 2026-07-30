<?php
global $link1;
?>
<!-- ============ UPDATE MODEL MODAL — sectioned form ============ -->
<div id="editModalOverlay" class="modal-overlay hidden fixed inset-0 bg-black/50 items-start justify-center z-[100] py-[6vh] px-4 overflow-y-auto">
    <div class="bg-white dark:bg-neutral-900 rounded-[14px] shadow-xl border border-neutral-200 dark:border-neutral-800 max-w-[960px] w-[96vw] p-0 flex flex-col max-h-[88vh] overflow-hidden">

        <!-- Header -->
        <div class="shrink-0 flex items-center gap-3.5 px-[26px] py-5 text-white relative bg-gradient-to-r from-brand to-brand-dark">
            <div class="w-11 h-11 rounded-xl bg-white/[.16] shrink-0 flex items-center justify-center">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="#fff" stroke-width="2.3" stroke-linecap="round"/></svg>
            </div>
            <div>
                <h3 class="m-0 text-[17px] font-extrabold">Update Model Master</h3>
                <div class="text-[12px] opacity-85 mt-0.5 font-semibold">Update details of this Model entry</div>
            </div>
            <div class="flex-1"></div>
            <div class="flex items-center gap-[9px] bg-white/[.14] rounded-full py-1.5 pl-1.5 pr-[13px] shrink-0" title="Required fields completed">
                <svg class="w-[26px] h-[26px] shrink-0" viewBox="0 0 36 36">
                    <circle cx="18" cy="18" r="15.5" fill="none" stroke="rgba(255,255,255,.28)" stroke-width="3.5"/>
                    <circle id="alProgressRingEdit" cx="18" cy="18" r="15.5" fill="none" stroke="#fff" stroke-width="3.5" stroke-linecap="round" stroke-dasharray="97.4" stroke-dashoffset="97.4" transform="rotate(-90 18 18)"/>
                </svg>
                <span class="text-[11.5px] font-extrabold whitespace-nowrap" id="alProgressTextEdit">0 / 15</span>
            </div>
            <button title="Close" onclick="closeAddPartModal(this)"
                    class="w-8 h-8 rounded-[9px] border-none bg-white/[.14] text-white cursor-pointer flex items-center justify-center shrink-0 hover:bg-white/[.26]">
                <svg width="15" height="15" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
            </button>
        </div>

        <!-- Body -->
        <div class="flex-1 overflow-y-auto px-[26px] pt-5 pb-1.5 bg-neutral-50 dark:bg-neutral-950">
                <form id="editModelForm" novalidate  action="coresystem/cs-model-master.php" method="post" enctype="multipart/form-data">
                <input type="hidden" id="hmodelid" name="modelid" value="">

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
                            <label class="block text-[11px] font-bold mb-1"> Model Code / SAP <span class="text-red-500">*</span></label>
                            <input type="text" id="e_modelcode" name="modelcode" placeholder="Enter Model Code" required
                                   class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold mb-1"> SAP Hana Code <span class="text-red-500">*</span></label>
                            <input type="text" id="e_saphanacode" name="saphanacode" placeholder="Enter SAP Hana Code" required
                                   class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Model -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1"> Model <span class="text-red-500">*</span> </label>
                            <input type="text" id="e_modelname" name="modelname" placeholder="Enter Model Name" required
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
                            <select id="e_subcategoryid" name="subcategoryid" required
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
                            <select id="e_divisionid" name="divisionid" onchange="showbatterydivEdit(this.value);" required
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
                            <select id="e_brandid" name="brandid" required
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
                            <select id="e_product" name="product" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <?php
                                $wh = mysqli_query($link1, "select * from product_master where status='A' order by productname") or die(mysqli_error($link1));
                                while ($rowwh = mysqli_fetch_array($wh)) { ?>
                                    <option value="<?=$rowwh['productid']?>"><?=$rowwh['productname']?></option>
                                <?php } ?>
                            </select>
                        </div>

                        <!-- No. of Battery — sirf division '22' pe show/required -->
                        <div style="display:none" id="e_showbattry">
                            <label class="block text-[11px] font-bold mb-1"> No. of Battery <span class="text-red-500">*</span></label>
                            <input type="number" min="1" id="e_no_of_battery" name="no_of_battery" value="0"
                                   class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                        </div>

                        <div>
                            <label class="block text-[11px] font-bold mb-1"> MG-4 Battery Capacity </label>
                            <select id="e_batterycapacity" name="batterycapacity" onchange="refreshProgressBar('editModelForm')"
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
                            <select id="e_warrantyid" name="warrantyid" required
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
                            <select id="e_categoryid" name="categoryid" required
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
                            <select id="e_eligibletrc" name="eligibletrc" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 bg-neutral-50 px-3 text-sm outline-none focus:border-brand">
                                <option value="">Please Select</option>
                                <option value="Y">Yes</option>
                                <option value="N">No</option>
                            </select>
                        </div>

                        <!-- RO Type -->
                        <div>
                            <label class="block text-[11px] font-bold mb-1">RO Type<span class="text-red-500">*</span></label>
                            <select id="e_rotype" name="rotype" required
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
                            <select id="e_mkp" name="conditionalwarranty" onchange="ApplicableConditionalWarrantyEdit();" required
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
                                <input type="number" step="0.01" id="e_modelprice" name="modelprice" placeholder="0.00" required
                                       class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 pl-8 pr-3 text-sm outline-none focus:border-brand">
                            </div>
                        </div>

                        <div style="display:none" id="e_conditionwarrentymonth">
                            <label class="block text-[11px] font-bold mb-1">Conditional Warranty Months<span class="text-red-500">*</span></label>
                            <select id="e_conditionalwarrantymonth" name="conditionalwarrantymonth"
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

                        <div style="display:none" id="e_warrentyapplicablefromdate">
                            <label class="block text-[11px] font-bold mb-1">Warranty Applicable From Date<span class="text-red-500">*</span></label>
                            <input type="date" id="e_warrentyapplicationfromdate" name="warrentyapplicationfromdate"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 pl-8 pr-3 text-sm outline-none focus:border-brand">
                        </div>

                        <div style="display:none" id="e_warrentyapplicablefromto">
                            <label class="block text-[11px] font-bold mb-1">Warranty Applicable To Date<span class="text-red-500">*</span></label>
                            <input type="date" id="e_warrentyapplicationtodate" name="warrentyapplicationtodate"
                                   class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 pl-8 pr-3 text-sm outline-none focus:border-brand">
                        </div>

                        <!-- Remark -->
                        <div class="md:col-span-2">
                            <label class="block text-[11px] font-bold mb-1">Remark </label>
                            <textarea id="e_remark" name="remark" rows="3" placeholder="Enter Remark..."
                                      class="w-full rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 py-2 text-sm outline-none resize-none focus:border-brand"></textarea>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div class="shrink-0 flex items-center gap-3 px-[26px] py-3.5 border-t border-neutral-200 dark:border-neutral-800 bg-white dark:bg-neutral-900">
            <div class="text-[11.5px] text-neutral-400 [&_b]:text-neutral-900 dark:[&_b]:text-white" id="alFootHintEdit"><b>15</b> required fields remaining</div>
            <div class="flex-1"></div>
            <button type="button" onclick="closeAddPartModal(this)"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer border border-transparent bg-transparent text-neutral-600 dark:text-neutral-300 whitespace-nowrap hover:bg-neutral-100 dark:hover:bg-neutral-800 hover:text-neutral-900 dark:hover:text-white">Cancel</button>

            <button type="submit" name="update_model" form="editModelForm"
                    class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white whitespace-nowrap hover:bg-brand-dark [&_svg]:w-[15px] [&_svg]:h-[15px]">
                <svg viewBox="0 0 24 24" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                Update
            </button>
        </div>

    </div>
</div>

<script>
    /* ==========================================================
       UNIVERSAL PROGRESS BAR (same function used by addModelForm —
       only define once across the whole page; if already defined
       by the add-modal include, this redeclare is harmless).
       ========================================================== */
    if (typeof UpdateViewProgressBar !== 'function') {
        function UpdateViewProgressBar(targetForm, ringId, textId, requiredId) {
            const form = document.getElementById(targetForm);
            if (!form) { console.warn(`UpdateViewProgressBar: form #${targetForm} not found`); return () => {}; }

            const ringEl = document.getElementById(ringId);
            const textEl = document.getElementById(textId);
            const requiredEl = document.getElementById(requiredId);
            const submitBtn = form.querySelector('button[type="submit"]')
                || document.querySelector(`button[type="submit"][form="${targetForm}"]`);

            const getFields = () => Array.from(form.querySelectorAll('[required]'))
                .filter(el => el.offsetParent !== null);
            const isFilled = (el) => {
                if (el.type === 'checkbox' || el.type === 'radio') return el.checked;
                if (el.tagName === 'SELECT') return el.value !== '' && el.value != null;
                return el.value !== undefined && el.value.trim() !== '';
            };

            function refresh() {
                const fields = getFields();
                const total = fields.length;
                const filled = fields.filter(isFilled).length;
                const remaining = total - filled;
                const pct = total ? filled / total : 1;

                if (textEl) textEl.textContent = `${filled} / ${total}`;
                if (ringEl) {
                    const r = ringEl.r.baseVal.value;
                    const circ = 2 * Math.PI * r;
                    ringEl.style.strokeDasharray = circ;
                    ringEl.style.strokeDashoffset = circ * (1 - pct);
                }
                if (requiredEl) {
                    requiredEl.innerHTML = remaining > 0
                        ? `<b>${remaining}</b> required fields remaining`
                        : `<b>All set</b> — ready to submit`;
                }
                if (submitBtn) {
                    submitBtn.disabled = remaining > 0;
                    submitBtn.classList.toggle('opacity-50', remaining > 0);
                    submitBtn.classList.toggle('cursor-not-allowed', remaining > 0);
                }
                return remaining === 0;
            }

            getFields().forEach(el => {
                el.addEventListener('input', refresh);
                el.addEventListener('change', refresh);
            });
            form.addEventListener('submit', (e) => { if (!refresh()) e.preventDefault(); });

            window.__progressBars = window.__progressBars || {};
            window.__progressBars[targetForm] = refresh;
            refresh();
            return refresh;
        }

        function refreshProgressBar(targetForm) {
            const fn = window.__progressBars && window.__progressBars[targetForm];
            if (typeof fn === 'function') fn();
            else console.warn(`refreshProgressBar: no progress bar registered for #${targetForm}`);
        }
    }

    UpdateViewProgressBar('editModelForm', 'alProgressRingEdit', 'alProgressTextEdit', 'alFootHintEdit');

    /* ==========================================================
       Division -> No. of Battery show/hide (edit form version)
       ========================================================== */
    function showbatterydivEdit(val) {
        const code = String(val).split("^")[0];
        const battryDiv = document.getElementById("e_showbattry");
        const battryInput = document.getElementById("e_no_of_battery");

        if (code === '22') {
            battryDiv.style.display = "block";
        } else {
            battryDiv.style.display = "none";
        }
        refreshProgressBar('editModelForm');
    }

    /* ==========================================================
       Conditional Warranty -> show/hide month + date fields (edit)
       ========================================================== */
    function ApplicableConditionalWarrantyEdit() {
        const mkp = document.getElementById("e_mkp");
        const monthDiv = document.getElementById("e_conditionwarrentymonth");
        const fromDiv = document.getElementById("e_warrentyapplicablefromdate");
        const toDiv = document.getElementById("e_warrentyapplicablefromto");

        const monthSelect = document.getElementById("e_conditionalwarrantymonth");
        const fromInput = document.getElementById("e_warrentyapplicationfromdate");
        const toInput = document.getElementById("e_warrentyapplicationtodate");

        if (mkp.value === 'Yes') {
            monthDiv.style.display = 'block';
            fromDiv.style.display = 'block';
            toDiv.style.display = 'block';
        } else {
            monthDiv.style.display = 'none';
            fromDiv.style.display = 'none';
            toDiv.style.display = 'none';
        }
        refreshProgressBar('editModelForm');
    }

    /* ==========================================================
       selectbox helper — sets a <select>'s value safely, falls back
       to first option if no match found
       ========================================================== */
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
        if (!matched) select.selectedIndex = 0;
    }


    async function updatemodemaster(id) {
        try {
            const response = await fetch(`coresystem/cs-model-master.php?view_model=1&modelid=${id}`);
            if (!response.ok) { throw new Error(response.statusText); }
            const result = await response.json();
            if (result.status !== 'success') {
                showToast(result.message || 'Model not found.', true);
                return;
            }

            const m = result.data;

            // hidden id
            document.getElementById('hmodelid').value = m.modelid;

            // basic details
            document.getElementById('e_modelcode').value    = m.modelcode || '';
            document.getElementById('e_saphanacode').value  = m.sap_hanacode || '';
            document.getElementById('e_modelname').value    = m.model || '';

            // master selection
            selectboxDefaultvalue('e_subcategoryid', m.sub_categoryid);
            selectboxDefaultvalue('e_divisionid', m.division);
            selectboxDefaultvalue('e_brandid', m.brand_id);
            selectboxDefaultvalue('e_product', m.modeltype);
            selectboxDefaultvalue('e_batterycapacity', m.mat_group5);
            selectboxDefaultvalue('e_warrantyid', m.warrantymonth);
            selectboxDefaultvalue('e_categoryid', m.ev_category);
            selectboxDefaultvalue('e_eligibletrc', m.trc_eligible);
            selectboxDefaultvalue('e_rotype', m.ro_type);

            // battery field — show/hide based on loaded division, then set value
            showbatterydivEdit(m.division);
            document.getElementById('e_no_of_battery').value = m.no_of_battery || '';

            // additional details
            selectboxDefaultvalue('e_mkp', m.warranty_condition);
            document.getElementById('e_modelprice').value = m.price || '';

            // conditional warranty block — show/hide based on loaded value, then fill
            ApplicableConditionalWarrantyEdit();
            if (m.warranty_condition === 'Yes') {
                selectboxDefaultvalue('e_conditionalwarrantymonth', m.conditional_warmonth);
                document.getElementById('e_warrentyapplicationfromdate').value = m.warr_startdate || '';
                document.getElementById('e_warrentyapplicationtodate').value   = m.warr_enddate || '';
            }

            document.getElementById('e_remark').value = m.remark || '';

            // recalc progress AFTER everything is filled
            refreshProgressBar('editModelForm');

            // open modal
            const overlay = document.getElementById('editModalOverlay');
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
            document.body.classList.add('overflow-hidden');

        } catch (err) {
            console.error(err);
            showToast('Server error while loading model.', true);
        }
    }
</script>