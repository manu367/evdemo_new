<?php
if(isset($_REQUEST['msg'])){
    ?>
    <div class="fixed top-5 right-5 z-50 max-w-sm w-full">
        <div class="flex items-start gap-3 rounded-xl border border-green-200 bg-green-50 p-4 shadow-lg">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100 text-green-600">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M5 13l4 4L19 7"/>
                </svg>
            </div>

            <div class="flex-1">
                <h4 class="font-semibold text-green-800">Success!</h4>
                <p class="text-sm text-green-700 mt-1">
                    <?=htmlspecialchars($_REQUEST['msg'])?>
                </p>
            </div>

            <button onclick="this.parentElement.parentElement.remove()"
                    class="text-green-600 hover:text-green-800">
                ✕
            </button>
        </div>
    </div>
    <script>
        setTimeout(() => {
            document.querySelectorAll('.toast-message').forEach(el => {
                el.remove();
            });
        }, 5000);
    </script>
<?php
}
if(isset($_REQUEST['error'])){
    ?>
    <div class="fixed top-5 right-5 z-50 max-w-sm w-full">
        <div class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 shadow-lg">
            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-red-100 text-red-600">
                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 8v4m0 4h.01M12 2a10 10 0 100 20 10 10 0 000-20z"/>
                </svg>
            </div>

            <div class="flex-1">
                <h4 class="font-semibold text-red-800">Error!</h4>
                <p class="text-sm text-red-700 mt-1">
                    <?=htmlspecialchars($_REQUEST['error'])?>
                </p>
            </div>

            <button onclick="this.parentElement.parentElement.remove()"
                    class="text-red-600 hover:text-red-800">
                ✕
            </button>
        </div>
    </div>
    <script>
        setTimeout(() => {
            document.querySelectorAll('.toast-message').forEach(el => {
                el.remove();
            });
        }, 5000);
    </script>
<?php
}
?>