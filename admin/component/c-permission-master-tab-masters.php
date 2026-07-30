<?php
global $link1;
$userid = "";
?>

<div class="space-y-8">

    <!-- ===================== MASTERS ===================== -->
    <div>
        <?php
        $rsm = mysqli_query($link1, "select header_id,header from masters_master where status='A' group by header_id ORDER by header_id");
        $mnum = mysqli_num_rows($rsm);
        if ($mnum > 0) {
            while ($row_m = mysqli_fetch_array($rsm)) {
                $report = "Select * from masters_master where status='A' and header_id='$row_m[header_id]' order by header";
                $rsm_report = mysqli_query($link1, $report) or die(mysqli_error($link1));
                ?>
                <div class="mb-6">
                    <div class="px-3 py-2 mb-3 rounded-lg bg-neutral-100 dark:bg-neutral-800 font-bold text-neutral-800 dark:text-neutral-100">
                        <?php echo htmlspecialchars($row_m['header']); ?>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                        <?php
                        while ($row_ma = mysqli_fetch_array($rsm_report)) {
                            $m_acc = mysqli_query($link1, "Select report_id from access_master_mgt where status='Y' and report_id='$row_ma[id]' and uid='$userid'") or die(mysqli_error($link1));
                            $ma_num = mysqli_num_rows($m_acc);
                            ?>
                            <label class="flex items-center gap-2 border border-neutral-200 dark:border-neutral-700 rounded-lg px-3 py-2 cursor-pointer hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                                <input type="checkbox"
                                       name="masters[]"
                                       value="<?php echo htmlspecialchars($row_ma['id']); ?>"
                                       class="accent-brand w-[15px] h-[15px] shrink-0"
                                        <?php echo $ma_num > 0 ? 'checked' : ''; ?>>
                                <span class="truncate"><?php echo htmlspecialchars($row_ma['sub_header']); ?></span>
                            </label>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>
    </div>

    <!-- ===================== TASK RIGHTS ===================== -->
    <div>
        <h3 class="text-[15px] font-bold text-center mb-4">TASK RIGHTS</h3>

        <?php
        $rs = mysqli_query($link1, "select header_id,header from rights_master where status='A' group by header_id ORDER by header_id");
        $num = mysqli_num_rows($rs);
        if ($num > 0) {
            while ($row = mysqli_fetch_array($rs)) {
                $report = "Select * from rights_master where status='A' and header_id='$row[header_id]' order by header";
                $rs_report = mysqli_query($link1, $report) or die(mysqli_error($link1));
                ?>
                <div class="mb-6">
                    <div class="px-3 py-2 mb-3 rounded-lg bg-neutral-100 dark:bg-neutral-800 font-bold text-neutral-800 dark:text-neutral-100">
                        <?php echo htmlspecialchars($row['header']); ?>
                    </div>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
                        <?php
                        while ($row_report = mysqli_fetch_array($rs_report)) {
                            $state_acc = mysqli_query($link1, "select task_id from access_rights_master where status='Y' and task_id='$row_report[id]' and uid='$userid'") or die(mysqli_error($link1));
                            $numAcc = mysqli_num_rows($state_acc);
                            ?>
                            <label class="flex items-center gap-2 border border-neutral-200 dark:border-neutral-700 rounded-lg px-3 py-2 cursor-pointer hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                                <input type="checkbox"
                                       name="report_rit[]"
                                       value="<?php echo htmlspecialchars($row_report['id']); ?>"
                                       class="accent-brand w-[15px] h-[15px] shrink-0"
                                        <?php echo $numAcc > 0 ? 'checked' : ''; ?>>
                                <span class="truncate"><?php echo htmlspecialchars($row_report['sub_header'] . " (" . $row_report['remark'] . ")"); ?></span>
                            </label>
                        <?php } ?>
                    </div>
                </div>
            <?php } ?>
        <?php } ?>
    </div>

</div>