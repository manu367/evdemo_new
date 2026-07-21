<!-- ============ TABLE PANEL (filters + table + pagination) ============ -->
<div class="bg-white dark:bg-neutral-900 border border-neutral-200 dark:border-neutral-800 rounded-[14px] shadow-sm overflow-hidden">
    <div class="p-4">

        <!-- Toolbar -->
        <div class="flex items-center gap-2.5 flex-wrap mb-[13px]">
            <span class="text-[11.5px] text-neutral-400 font-bold whitespace-nowrap">Show</span>
            <select id="pageSizeSelect" onchange="onPageSizeChange()"
                    class="w-[70px] h-[34px] rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                <option value="10">10</option>
                <option value="25">25</option>
                <option value="50">50</option>
                <option value="100">100</option>
            </select>
            <span class="text-[11.5px] text-neutral-400 font-bold whitespace-nowrap">entries</span>

            <select id="productFilter" onchange="onFilterChange()"
                    class="w-[160px] h-[34px] rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                <option value="">All Products</option>
                <?php
                $sqlP = "SELECT productid, productname FROM product_master ORDER BY productname";
                $resP = mysqli_query($link1, $sqlP);
                if ($resP) { while ($rp = mysqli_fetch_assoc($resP)) { ?>
                    <option value="<?= $rp['productid']; ?>"><?= htmlspecialchars($rp['productname']); ?></option>
                <?php } }
                ?>
            </select>

            <select id="typeFilter" onchange="onFilterChange()"
                    class="w-[140px] h-[34px] rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                <option value="">All Types</option>
                <?php
                $sqlT = "SELECT typeid, parttype FROM part_type_master ORDER BY parttype";
                $resT = mysqli_query($link1, $sqlT);
                if ($resT) { while ($rt = mysqli_fetch_assoc($resT)) { ?>
                    <option value="<?= $rt['id']; ?>"><?= htmlspecialchars($rt['parttype']); ?></option>
                <?php } }
                ?>
            </select>

            <select id="categoryFilter" onchange="onFilterChange()"
                    class="w-[160px] h-[34px] rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                <option value="">All Categories</option>
                <?php
                $sqlC = "SELECT part_id, part_name FROM part_category ORDER BY part_name";
                $resC = mysqli_query($link1, $sqlC);
                if ($resC) { while ($rc = mysqli_fetch_assoc($resC)) { ?>
                    <option value="<?= $rc['part_id']; ?>"><?= htmlspecialchars($rc['part_name']); ?></option>
                <?php } }
                ?>
            </select>

            <select id="statusFilter" onchange="onFilterChange()"
                    class="w-[130px] h-[34px] rounded-[8px] border border-neutral-200 dark:border-neutral-700 bg-neutral-50 dark:bg-neutral-800 text-neutral-900 dark:text-white text-[12.5px] px-2.5 outline-none focus:border-brand">
                <option value="">All Status</option>
                <option value="A">Active</option>
                <option value="I">Inactive</option>
            </select>

            <div class="flex-1"></div>

            <div class="flex items-center gap-[7px] border border-neutral-200 dark:border-neutral-700 rounded-[8px] bg-neutral-50 dark:bg-neutral-800 px-2.5 h-[34px] w-full sm:w-[250px] focus-within:border-brand [&_svg]:w-[14px] [&_svg]:h-[14px] [&_svg]:text-neutral-400 [&_svg]:shrink-0">
                <svg viewBox="0 0 24 24" fill="none"><circle cx="11" cy="11" r="7" stroke="currentColor" stroke-width="2"/><path d="M21 21l-4-4" stroke="currentColor" stroke-width="2" stroke-linecap="round"/></svg>
                <input type="text" id="searchInput" placeholder="Search part, code, model..." oninput="onSearchInput()"
                       class="border-none bg-transparent p-0 w-full h-auto text-neutral-900 dark:text-white text-[12.5px] outline-none placeholder:text-neutral-400">
            </div>
            <span id="resultCount"
                  class="inline-flex items-center gap-1.5 px-[11px] py-[5px] rounded-full bg-neutral-100 dark:bg-neutral-800 border border-neutral-200 dark:border-neutral-700 text-[11.5px] font-bold text-neutral-600 dark:text-neutral-300 whitespace-nowrap">0 parts</span>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto border border-neutral-200 dark:border-neutral-800 rounded-[10px]">
            <table id="partTable" class="w-full border-collapse text-[12.5px] min-w-[1280px]">
                <thead>
                <tr>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap">S.No</th>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap">Part ID</th>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap">Product / Model</th>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap">Part Code</th>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap">Part Name</th>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap">Unit</th>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap">Type</th>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap">Part Category</th>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap">Warranty (In / Out)</th>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap">Status</th>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap">Updated</th>
                    <th class="sticky top-0 z-[5] bg-neutral-50 dark:bg-neutral-800 text-neutral-500 dark:text-neutral-400 text-[10.8px] font-extrabold tracking-[.04em] uppercase text-left px-3 py-2.5 border-b border-neutral-200 dark:border-neutral-800 whitespace-nowrap" style="width:96px;">Actions</th>
                </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>

        <div class="flex items-center justify-between gap-3 flex-wrap mt-3.5">
            <div id="footInfo" class="text-[11.5px] text-neutral-400 font-semibold">Showing 0 entries</div>
            <div id="paginationControls" class="flex items-center gap-1.5"></div>
        </div>
    </div>
</div>

<script>
    $(function () {
        var table = $("#partTable").DataTable({
            processing: true,
            serverSide: true,
            searching: true,
            lengthChange: false,
            ordering: true,
            pageLength: 10,
            dom: 'rt', // apna custom toolbar/pagination hai, DataTables ka default UI hide
            ajax: {
                url: "../pagination/part-master-data-grid.php",
                type: "POST",
                data: function (d) {
                    d.product  = $("#productFilter").val();
                    d.type     = $("#typeFilter").val();
                    d.category = $("#categoryFilter").val();
                    d.status   = $("#statusFilter").val();
                }
            },
            columnDefs: [
                { targets: [0, 11], orderable: false }
            ],
            language: { emptyTable: "No parts match your filters. Try clearing search or filters." },
            drawCallback: function () {
                var info = table.page.info();

                $("#resultCount").text(info.recordsDisplay + (info.recordsDisplay === 1 ? ' part' : ' parts'));

                $("#footInfo").text(
                    info.recordsDisplay === 0
                        ? 'Showing 0 entries'
                        : `Showing ${info.start + 1} to ${info.end} of ${info.recordsDisplay} entries`
                );

                renderApPagination(info);
            }
        });

        // ---- Custom pagination buttons ----
        function renderApPagination(info) {
            const container = $("#paginationControls");
            container.empty();

            const totalPages = info.pages;
            const currentPage = info.page; // 0-indexed

            if (totalPages <= 1) return; // ek hi page hai to pagination dikhane ki zaroorat nahi

            const btnBase = "min-w-[30px] h-[30px] px-2 rounded-[7px] border text-[12px] font-bold flex items-center justify-center cursor-pointer transition-colors";
            const btnIdle = "border-neutral-200 dark:border-neutral-700 bg-white dark:bg-neutral-900 text-neutral-600 dark:text-neutral-300 hover:bg-neutral-100 dark:hover:bg-neutral-800";
            const btnActive = "border-brand bg-brand text-white";
            const btnDisabled = "border-neutral-200 dark:border-neutral-800 bg-neutral-50 dark:bg-neutral-900 text-neutral-300 dark:text-neutral-600 cursor-not-allowed";

            // Prev button
            const prevDisabled = currentPage === 0;
            container.append(
                $(`<button class="${btnBase} ${prevDisabled ? btnDisabled : btnIdle}" ${prevDisabled ? 'disabled' : ''}>
                    <i class="fa-solid fa-chevron-left text-[10px]"></i>
                </button>`).on('click', function () {
                    if (!prevDisabled) table.page('previous').draw('page');
                })
            );

            // Page number buttons (max 5 dikhega, current ke aas-paas)
            let startPage = Math.max(0, currentPage - 2);
            let endPage = Math.min(totalPages - 1, startPage + 4);
            startPage = Math.max(0, endPage - 4);

            if (startPage > 0) {
                container.append(makePageBtn(0, currentPage, btnBase, btnIdle, btnActive, table));
                if (startPage > 1) container.append(`<span class="px-1 text-neutral-400 text-[12px]">…</span>`);
            }

            for (let i = startPage; i <= endPage; i++) {
                container.append(makePageBtn(i, currentPage, btnBase, btnIdle, btnActive, table));
            }

            if (endPage < totalPages - 1) {
                if (endPage < totalPages - 2) container.append(`<span class="px-1 text-neutral-400 text-[12px]">…</span>`);
                container.append(makePageBtn(totalPages - 1, currentPage, btnBase, btnIdle, btnActive, table));
            }

            // Next button
            const nextDisabled = currentPage >= totalPages - 1;
            container.append(
                $(`<button class="${btnBase} ${nextDisabled ? btnDisabled : btnIdle}" ${nextDisabled ? 'disabled' : ''}>
                    <i class="fa-solid fa-chevron-right text-[10px]"></i>
                </button>`).on('click', function () {
                    if (!nextDisabled) table.page('next').draw('page');
                })
            );
        }

        function makePageBtn(pageIndex, currentPage, btnBase, btnIdle, btnActive, table) {
            const isActive = pageIndex === currentPage;
            return $(`<button class="${btnBase} ${isActive ? btnActive : btnIdle}">${pageIndex + 1}</button>`)
                .on('click', function () {
                    table.page(pageIndex).draw('page');
                });
        }

        /* custom search box -> DataTables search */
        $("#searchInput").on("keyup", function () { table.search(this.value).draw(); });

        /* custom page-size select -> DataTables page length */
        $("#pageSizeSelect").on("change", function () { table.page.len(parseInt(this.value, 10)).draw(); });

        /* custom dropdown filters -> reload ajax */
        $("#productFilter, #typeFilter, #categoryFilter, #statusFilter").on("change", function () { table.ajax.reload(); });
    });

    $(document).on("click", ".actionBtn", function (e) {
        e.stopPropagation();
        $(".actionMenu").not($(this).next()).addClass("hidden");
        $(this).next(".actionMenu").toggleClass("hidden");
    });
    $(document).on("click", function () { $(".actionMenu").addClass("hidden"); });
</script>