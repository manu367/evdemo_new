<?php
include "../includes/config.php";
global $link1;

$selstatus = $_REQUEST['status'] ?? '';
$selbmodel = $_REQUEST['bom_model'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BOM Approval · Lexcare by Lectrix</title>
    <?php include "./component/head.php"; ?>
</head>
<body class="bg-neutral-100 dark:bg-neutral-950 text-neutral-900 dark:text-neutral-100 font-sans text-[13.5px] antialiased transition-colors">
<?php include "./component/toastmessge.php" ?>
<div class="flex min-h-screen">
    <?php include "./component/leftnav.php" ?>
    <div class="flex-1 min-w-0 flex flex-col w-full">

        <div class="px-4 sm:px-[26px] pt-[22px] pb-[60px] max-w-[1480px] w-full mx-auto">

            <!-- Page header -->
            <div class="flex items-center gap-3 mb-5">
                <div class="w-11 h-11 rounded-xl shrink-0 flex items-center justify-center bg-gradient-to-br from-brand to-brand-dark shadow-[0_4px_10px_-4px_rgba(226,35,26,.55)]">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none"><path d="M9 12l2 2 4-4" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/><rect x="3.5" y="3.5" width="17" height="17" rx="3" stroke="#fff" stroke-width="1.8"/></svg>
                </div>
                <div>
                    <h1 class="text-[18px] font-extrabold m-0">BOM Approval</h1>
                    <div class="text-[12px] text-neutral-400 font-semibold">Review and approve pending BOMs</div>
                </div>
            </div>

            <!-- Filters -->
            <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px] mb-4">
                <form id="filterForm" method="get" class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
                    <div>
                        <label class="block text-[11px] font-bold mb-1">BOM Model</label>
                        <select name="bom_model" id="bom_model"
                                class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                            <option value="">All</option>
                            <?php
                            $res = mysqli_query($link1, "select modelcode,model from model_master where status='A' order by model");
                            while ($row = mysqli_fetch_assoc($res)) { ?>
                                <option value="<?=$row['modelcode']?>" <?= $selbmodel == $row['modelcode'] ? 'selected' : '' ?>>
                                    <?=$row['model']?> (<?=$row['modelcode']?>)
                                </option>
                            <?php } ?>
                        </select>
                    </div>

                    <div>
                        <label class="block text-[11px] font-bold mb-1">Status</label>
                        <select name="status" id="status"
                                class="w-full h-9 rounded-lg border border-neutral-300 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 px-3 text-sm outline-none focus:border-brand">
                            <option value="" <?= $selstatus === '' ? 'selected' : '' ?>>All</option>
                            <option value="1" <?= $selstatus == '1' ? 'selected' : '' ?>>Active</option>
                            <option value="2" <?= $selstatus == '2' ? 'selected' : '' ?>>Deactive</option>
                            <option value="3" <?= $selstatus == '3' ? 'selected' : '' ?>>Pending For Approval</option>
                        </select>
                    </div>

                    <div>
                        <button type="submit"
                                class="inline-flex items-center gap-[7px] px-[15px] py-[9px] rounded-[8px] text-[12.8px] font-bold cursor-pointer bg-brand text-white hover:bg-brand-dark">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M21 21l-4.3-4.3M18 10a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                            Go
                        </button>
                    </div>

                    <div class="flex justify-end">
                        <a href="../excelReports/bommaster.php?status=<?=base64_encode($selstatus)?>&bom_model=<?=base64_encode($selbmodel)?>"
                           title="Export BOM details in excel"
                           class="inline-flex items-center gap-[7px] px-[13px] py-[8px] rounded-[8px] text-[12.5px] font-bold border border-neutral-300 dark:border-neutral-700 bg-transparent text-neutral-700 dark:text-neutral-200 hover:bg-neutral-100 dark:hover:bg-neutral-800">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none"><path d="M14 3v5h5M6 3h9l5 5v13a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V4a1 1 0 0 1 1-1Z" stroke="currentColor" stroke-width="1.7"/></svg>
                            Export Excel
                        </a>
                    </div>
                </form>
            </div>

            <!-- DataTable -->
            <div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-xl px-[18px] pt-4 pb-[18px]">
                <table id="bom-grid" class="display w-full text-[12.5px]">
                    <thead>
                    <tr class="text-left bg-neutral-50 dark:bg-neutral-800">
                        <th>S.No</th>
                        <th>BOM Model Name</th>
                        <th>BOM Model Code</th>
                        <th>Status</th>
                        <th>Approval</th>
                        <th>Print</th>
                    </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const STATUS_BADGES = {
        '1': '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-green-50 text-green-700 dark:bg-green-950/40 dark:text-green-400">Active</span>',
        '2': '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-neutral-100 text-neutral-500 dark:bg-neutral-800 dark:text-neutral-400">Deactive</span>',
        '3': '<span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-50 text-amber-700 dark:bg-amber-950/40 dark:text-amber-400">Pending Approval</span>',
    };

    $(document).ready(function () {
        var dataTable = $('#bom-grid').DataTable({
            processing: true,
            serverSide: true,
            order: [[0, "desc"]],
            ajax: {
                url: "../pagination/service-bom-approval-master-data-grid.php",
                type: "post",
                data: {
                    status: $('#status').val(),
                    bom_model: $('#bom_model').val()
                },
                error: function () {
                    $(".bom-grid-error").remove();
                    $("#bom-grid").append('<tbody class="bom-grid-error"><tr><td colspan="6" class="text-center py-4 text-neutral-400">No data found</td></tr></tbody>');
                    $("#bom-grid_processing").css("display", "none");
                }
            },
            columns: [
                { data: "sno", orderable: false },
                { data: "bom_modelname" },
                { data: "bom_modelcode" },
                {
                    data: "status",
                    render: function (data) {
                        return STATUS_BADGES[data] || data;
                    }
                },
                {
                    data: "status",
                    orderable: false,
                    render: function (data, type, row) {
                        if (data == '3') {
                            return `
                            <div class="flex gap-1.5">
                                <button onclick="approveBom(${row.bomid})" class="px-2 py-1 rounded-md text-[11px] font-bold bg-green-600 text-white hover:bg-green-700">Approve</button>
                                <button onclick="rejectBom(${row.bomid})" class="px-2 py-1 rounded-md text-[11px] font-bold bg-red-500 text-white hover:bg-red-600">Reject</button>
                            </div>`;
                        }
                        return '<span class="text-neutral-400 text-[11px]">—</span>';
                    }
                },
                {
                    data: "bomid",
                    orderable: false,
                    render: function (data) {
                        return `<a href="../reports/bom-print.php?bomid=${data}" target="_blank" title="Print BOM">
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" class="text-neutral-500 hover:text-brand">
                                    <path d="M6 9V3h12v6M6 18h12v3H6v-3ZM4 9h16v7H4V9Z" stroke="currentColor" stroke-width="1.7"/>
                                </svg>
                            </a>`;
                    }
                }
            ]
        });

        // re-run ajax with fresh filter values whenever filters change (no full page reload needed)
        $('#filterForm').on('submit', function (e) {
            e.preventDefault();
            dataTable.ajax.reload();
        });

        window.reloadBomGrid = function () { dataTable.ajax.reload(null, false); };
    });

    async function approveBom(bomid) {
        if (!confirm('Approve this BOM?')) return;
        await postBomAction(bomid, 'approve_bom');
    }

    async function rejectBom(bomid) {
        if (!confirm('Reject this BOM? This cannot be undone.')) return;
        await postBomAction(bomid, 'reject_bom');
    }

    async function postBomAction(bomid, action) {
        try {
            const formData = new FormData();
            formData.append('bomid', bomid);
            formData.append(action, '1');

            const res = await fetch('./coresystem/cs-bom-approval.php', { method: 'POST', body: formData });
            const result = await res.json();

            if (result.status === 'success') {
                showToast(result.message, false);
                reloadBomGrid();
            } else {
                showToast(result.message || 'Action failed.', true);
            }
        } catch (err) {
            console.error(err);
            showToast('Server error while processing action.', true);
        }
    }
</script>

</body>
</html>