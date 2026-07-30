<?php
global $link1;
$userid=decryptData($_REQUEST['userid']);
?>
<form id="locationAccessForm">
    <input type="hidden" name="userid" value="<?php echo htmlspecialchars($_REQUEST['userid']); ?>">

    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3">
        <?php
        $circlequery = "Select * from location_master where status='A' order by locationname";
        $circleresult = mysqli_query($link1, $circlequery) or die(mysqli_error($link1));
        $aa = "1";
        while ($circlearr = mysqli_fetch_array($circleresult)) {

            $state_acc = mysqli_query($link1, "select locationid from access_location where status='Y' and locationid='$circlearr[locationid]' and uid='$userid'") or die(mysqli_error($link1));
            $num = mysqli_num_rows($state_acc);
            ?>
            <label class="flex items-center gap-2 border border-neutral-200 dark:border-neutral-700 rounded-lg px-3 py-2 cursor-pointer hover:bg-neutral-50 dark:hover:bg-neutral-800 transition-colors">
                <input type="checkbox"
                       name="locationid[]"
                       value="<?php echo htmlspecialchars($circlearr['locationid']); ?>"
                       class="accent-brand w-[15px] h-[15px] shrink-0"
                        <?php echo $num > 0 ? 'checked' : ''; ?>>
                <span class="truncate"><?php echo htmlspecialchars($circlearr['locationname']); ?></span>
            </label>
            <?php
            $aa++;
        }
        ?>
    </div>

    <div class="flex justify-end mt-6 pt-4 border-t border-neutral-200 dark:border-neutral-800">
        <button type="button" id="btnSaveLocationAccess"
                class="px-6 py-2.5 rounded-lg bg-brand hover:bg-brand-dark text-white font-semibold transition">
            <i class="fa-solid fa-floppy-disk mr-2"></i>Save
        </button>
    </div>
</form>