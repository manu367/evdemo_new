<?php
include "../includes/config.php";
global $link1;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service BOM Master · Lexcare by Lectrix</title>
    <?php include "./component/head.php"; ?>
</head>
<body class="bg-neutral-100 dark:bg-neutral-950 text-neutral-900 dark:text-neutral-100 font-sans text-[13.5px] antialiased transition-colors">
<?php include "./component/toastmessge.php" ?>
<div class="flex min-h-screen">
    <?php include "./component/leftnav.php" ?>
    <div class="flex-1 min-w-0 flex flex-col w-full">

        <!-- Content -->
        <div class="px-4 sm:px-[26px] pt-[22px] pb-[60px] max-w-[1480px] w-full mx-auto">

            <!-- Page header -->
            <div class="flex items-center gap-3 mb-5">
                <div class="w-11 h-11 rounded-xl shrink-0 flex items-center justify-center bg-gradient-to-br from-brand to-brand-dark shadow-[0_4px_10px_-4px_rgba(226,35,26,.55)]">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><rect x="4" y="4" width="16" height="16" rx="2" stroke="#fff" stroke-width="2"/><path d="M4 10h16M10 4v16" stroke="#fff" stroke-width="2"/></svg>
                </div>
                <div>
                    <h1 class="text-[18px] font-extrabold m-0">Service BOM Master</h1>
                </div>
            </div>

            <!-- Card -->
            <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px]">

                <form id="bomForm" action="coresystem/cs-bom-master.php" method="post">

                    <!-- Model select -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-[11px] font-bold mb-1">BOM Model <span class="text-red-500">*</span></label>
                            <select name="bom_model" id="bom_model" required
                                    class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                                <option value="">--Please Select--</option>
                                <?php
                                $res = mysqli_query($link1, "select sap_hanacode,modelcode,model from model_master where status='A' and modeltype = '42' order by model");
                                while ($row = mysqli_fetch_assoc($res)) { ?>
                                    <option value="<?=$row['modelcode']?>" data-modelname="<?=htmlspecialchars($row['model'])?>">
                                        <?=$row['model']?> (<?=$row['modelcode']?>) | <?=$row['sap_hanacode']?>
                                    </option>
                                <?php } ?>
                            </select>
                            <span id="bomModelError" class="text-[11px] text-red-500 font-semibold mt-1 block"></span>
                        </div>
                    </div>

                    <!-- Dynamic BOM parts table -->
                    <div class="overflow-x-auto border border-neutral-200 dark:border-neutral-800 rounded-lg">
                        <table class="w-full text-[12.5px]" id="itemsTable1">
                            <thead class="bg-neutral-50 dark:bg-neutral-800">
                            <tr class="text-left">
                                <th class="px-3 py-2 font-bold w-[15%]">Part Involve <span class="text-red-500">*</span></th>
                                <th class="px-3 py-2 font-bold w-[30%]">BOM Partcode <span class="text-red-500">*</span></th>
                                <th class="px-3 py-2 font-bold w-[25%]">Description</th>
                                <th class="px-3 py-2 font-bold w-[12%]">Qty <span class="text-red-500">*</span></th>
                                <th class="px-3 py-2 font-bold w-[10%]">Unit</th>
                                <th class="px-3 py-2 font-bold w-[8%]"></th>
                            </tr>
                            </thead>
                            <tbody id="bomRowsBody">
                            <!-- rows injected by JS, row 0 added on load -->
                            </tbody>
                        </table>
                    </div>

                    <button type="button" id="add_row"
                            class="mt-3 inline-flex items-center gap-[7px] px-[13px] py-[8px] rounded-[8px] text-[12.5px] font-bold cursor-pointer border border-neutral-300 dark:border-neutral-700 bg-transparent text-neutral-700 dark:text-neutral-200 hover:bg-neutral-100 dark:hover:bg-neutral-800">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M12 5v14M5 12h14" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"/></svg>
                        Add More BOM Part
                    </button>

                    <!-- Footer actions -->
                    <div class="flex items-center gap-3 mt-6 pt-4 border-t border-neutral-200 dark:border-neutral-800">
                        <div class="flex-1"></div>
                        <button type="button" onclick="window.location.href='ev_bom_master.php'"
                                class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer border border-neutral-300 dark:border-neutral-700 bg-transparent text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-neutral-800">
                            Back
                        </button>
                        <button type="submit" id="saveBomBtn" name="save_bom"
                                class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white hover:bg-brand-dark disabled:opacity-50 disabled:cursor-not-allowed">
                            <svg viewBox="0 0 24 24" width="15" height="15" fill="none"><path d="M5 13l4 4L19 7" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    /* ==========================================================
       PART-INVOLVE dropdown options (rotype_master) — rendered once,
       reused as a template string for every new row.
       ========================================================== */
    const partInvolveOptions = `
    <option value="">Please Select</option>
    <?php
    $respart = mysqli_query($link1, "select * from rotype_master where status = 'Active' order by roname desc");
    while ($res2 = mysqli_fetch_array($respart)) { ?>
        <option value="<?=$res2['id']?>"><?=$res2['roname']?> ( <?=$res2['id']?> )</option>
    <?php } ?>
`;

    let rowIndex = 0;

    function buildRow(index){
        return `
        <tr id="bomRow_${index}" class="border-t border-neutral-200 dark:border-neutral-800">
            <td class="px-3 py-2 align-top">
                <select name="part_involve[${index}]" id="part_involve_${index}" required
                        onchange="loadPartsForRow(${index}, this.value)"
                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-2 text-[12px] outline-none focus:border-brand">
                    ${partInvolveOptions}
                </select>
            </td>
            <td class="px-3 py-2 align-top" id="bom_partid_${index}">
                <select name="bom_part[${index}]" id="bom_part_${index}" required
                        onchange="onPartSelected(${index}, this)"
                        class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-2 text-[12px] outline-none focus:border-brand">
                    <option value="">Select Part Involve first</option>
                </select>
            </td>
            <td class="px-3 py-2 align-top">
                <input type="text" name="bom_descp[${index}]" id="bom_descp_${index}" readonly
                       class="w-full h-9 rounded-lg border border-neutral-200 dark:border-neutral-700 bg-neutral-100 dark:bg-neutral-950 px-2 text-[12px] outline-none">
            </td>
            <td class="px-3 py-2 align-top">
                <input type="text" name="bom_qty[${index}]" id="bom_qty_${index}" required
                       oninput="this.value=this.value.replace(/[^\\d.]/g,'')"
                       class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-2 text-[12px] outline-none focus:border-brand">
                <input type="hidden" name="conversion_factor[${index}]" id="conversion_factor_${index}" value="1">
            </td>
            <td class="px-3 py-2 align-top">
                <span id="bomunit_${index}" class="text-[12px] font-semibold text-neutral-500"></span>
            </td>
            <td class="px-3 py-2 align-top text-center">
                ${index > 0 ? `<button type="button" onclick="removeRow(${index})" class="text-red-500 hover:text-red-600" title="Remove row"><svg width="16" height="16" viewBox="0 0 24 24" fill="none"><path d="M6 6l12 12M18 6L6 18" stroke="currentColor" stroke-width="2"/></svg></button>` : ''}
            </td>
        </tr>
    `;
    }

    function addRow(){
        const body = document.getElementById('bomRowsBody');
        body.insertAdjacentHTML('beforeend', buildRow(rowIndex));
        rowIndex++;
    }

    function removeRow(index){
        const row = document.getElementById('bomRow_' + index);
        if (row) row.remove();
    }

    document.getElementById('add_row').addEventListener('click', addRow);
    addRow(); // first row on page load

    /* ==========================================================
       Part Involve -> load matching parts for that row (AJAX)
       ========================================================== */
    async function loadPartsForRow(index, rotypeId){
        const partSelect = document.getElementById(`bom_part_${index}`);
        partSelect.innerHTML = `<option value="">Loading...</option>`;

        if (!rotypeId) {
            partSelect.innerHTML = `<option value="">Select Part Involve first</option>`;
            return;
        }

        try {
            const res = await fetch(`coresystem/cs-bom-master.php?get_parts=1&rotypeid=${encodeURIComponent(rotypeId)}`);
            const result = await res.json();

            if (result.status === 'success' && result.data.length > 0) {
                partSelect.innerHTML = `<option value="">--Select Part--</option>` +
                    result.data.map(p =>
                        `<option value="${p.partcode}" data-unit="${p.unit}" data-desc="${p.partname}">${p.partname} | ${p.partcode}</option>`
                    ).join('');
            } else {
                partSelect.innerHTML = `<option value="">No parts found</option>`;
            }
        } catch (err) {
            console.error(err);
            partSelect.innerHTML = `<option value="">Error loading parts</option>`;
        }
    }

    function onPartSelected(index, selectEl){
        const opt = selectEl.selectedOptions[0];
        document.getElementById(`bomunit_${index}`).textContent = opt.dataset.unit || '';
        document.getElementById(`bom_descp_${index}`).value = opt.dataset.desc || '';
    }

    document.getElementById('bom_model').addEventListener('change', async function(){
        const modelcode = this.value;
        const errorEl = document.getElementById('bomModelError');
        const saveBtn = document.getElementById('saveBomBtn');

        if (!modelcode) { errorEl.textContent = ''; saveBtn.disabled = false; return; }

        try {
            const res = await fetch(`coresystem/cs-bom-master.php?check_duplicate=1&modelcode=${encodeURIComponent(modelcode)}`);
            const result = await res.json();

            if (result.exists) {
                errorEl.textContent = 'BOM is already active for this model.';
                saveBtn.disabled = true;
            } else {
                errorEl.textContent = '';
                saveBtn.disabled = false;
            }
        } catch (err) {
            console.error(err);
        }
    });


</script>

</body>
</html>