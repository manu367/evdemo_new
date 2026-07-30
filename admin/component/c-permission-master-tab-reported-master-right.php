<?php
global $link1;
$userid = "";
?>

<div class="mb-6">
    <h3 class="text-[15px] font-bold text-center mb-4">Report Master Rights</h3>

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
        <?php
        $circlequery = "Select * from rights_master where status='A' and header_id='5' order by header";
        $circleresult = mysqli_query($link1, $circlequery) or die(mysqli_error($link1));
        $ar = "1";
        while ($circlearr = mysqli_fetch_array($circleresult)) {

            $state_acc = mysqli_query($link1, "Select right_master_id from excel_export_right where status='Y' and right_master_id='$circlearr[id]' and user_id='$userid'") or die(mysqli_error($link1));
            $num_r = mysqli_num_rows($state_acc);
            ?>
            <label class="flex items-center gap-2 border border-neutral-200 dark:border-neutral-700 rounded-lg px-3 py-2 cursor-pointer hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                <input type="checkbox"
                       name="report_rights[]"
                       value="<?php echo htmlspecialchars($circlearr['id']); ?>"
                       class="accent-brand w-[15px] h-[15px] shrink-0"
                        <?php echo $num_r > 0 ? 'checked' : ''; ?>>
                <span class="truncate"><?php echo htmlspecialchars($circlearr['sub_header']); ?></span>
            </label>
            <?php
            $ar++;
        }
        ?>
    </div>
    <div class="flex justify-end mt-6 pt-4 border-t border-neutral-200 dark:border-neutral-800">
        <button type="button" id="btnSaveStateAccess"
                class="px-6 py-2.5 rounded-lg bg-brand hover:bg-brand-dark text-white font-semibold transition">
            <i class="fa-solid fa-floppy-disk mr-2"></i>Save
        </button>
    </div>
</div>