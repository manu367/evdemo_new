<script>
    function openAddPartModal(element) {
        const targetId = element.dataset.target;
        const overlay = document.getElementById(targetId);
        if (!overlay) return;

        document.querySelectorAll('.modal-overlay:not(.hidden)').forEach(el => {
            if (el.id !== targetId) {
                el.classList.add("hidden");
                el.classList.remove("flex");
            }
        });

        overlay.classList.remove("hidden");
        overlay.classList.add("flex");
        document.body.classList.add("overflow-hidden");
    }

    function closeAddPartModal(element) {
        const overlay = element.closest ? element.closest('.modal-overlay') : element;
        if (!overlay) return;
        overlay.classList.add("hidden");
        overlay.classList.remove("flex");
        document.body.classList.remove("overflow-hidden");
    }
</script>