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
        const form = overlay.querySelector("form");
        if (form) {
            form.reset();
        }
        overlay.classList.add("hidden");
        overlay.classList.remove("flex");
        document.body.classList.remove("overflow-hidden");
    }

    /**
     * updateProgressBar('addbrandForm', 'alProgress', 'alFootHint')
     *
     * targetForm   -> form ka id
     * progressId   -> wrapper ka id jiske andar ring (svg circle.progress-ring) aur text (span.progress-text) ho
     * requiredId   -> "x required fields remaining" wala hint element ka id
     *
     * Form ke andar jis bhi input/select/textarea par "required" attribute hoga,
     * usi ko count karega. Naya field add karna ho to bas required lagao — JS me kuch nahi badalna.
     */
    function updateProgressBar(targetForm, ringId, textId, requiredId) {
        const form = document.getElementById(targetForm);
        if (!form) return;

        const ringEl = document.getElementById(ringId);
        const textEl = document.getElementById(textId);
        const requiredEl = document.getElementById(requiredId);

        const submitBtn = form.querySelector('button[type="submit"]')
            || document.querySelector(`button[type="submit"][form="${targetForm}"]`);

        const getFields = () => Array.from(form.querySelectorAll('[required]'));

        const isFilled = (el) => {
            if (el.type === 'checkbox' || el.type === 'radio') return el.checked;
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

        form.addEventListener('submit', (e) => {
            if (!refresh()) {
                e.preventDefault();
            }
        });

        refresh();
    }


    /**
     * UpdateViewProgressBar — Edit/Update/View mode ke liye
     * Add mode wale se farak: values JS se (.value=) set hoti hain,
     * jisse 'input'/'change' event fire nahi hota — isliye manual
     * refresh() expose + registry milta hai taaki fetch ke baad
     * ya kahin se bhi call kar sake.
     */
    function UpdateViewProgressBar(targetForm, ringId, textId, requiredId) {
        const form = document.getElementById(targetForm);
        if (!form) {
            console.warn(`UpdateViewProgressBar: form #${targetForm} not found`);
            return () => {};
        }

        const ringEl = document.getElementById(ringId);
        const textEl = document.getElementById(textId);
        const requiredEl = document.getElementById(requiredId);

        const submitBtn = form.querySelector('button[type="submit"]')
            || document.querySelector(`button[type="submit"][form="${targetForm}"]`);

        const getFields = () => Array.from(form.querySelectorAll('[required]'));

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

        // listeners — user manually type kare tab bhi live update ho
        getFields().forEach(el => {
            el.addEventListener('input', refresh);
            el.addEventListener('change', refresh);
        });

        form.addEventListener('submit', (e) => {
            if (!refresh()) e.preventDefault();
        });

        // Registry — form-id se kahin se bhi refresh call kar sako
        window.__progressBars = window.__progressBars || {};
        window.__progressBars[targetForm] = refresh;

        refresh(); // initial state
        return refresh;
    }

    /**
     * Helper — sirf form-id se refresh trigger karo, bina variable store kiye.
     * Fetch/AJAX se values fill karne ke turant baad ye call karo.
     */
    function refreshProgressBar(targetForm) {
        const fn = window.__progressBars && window.__progressBars[targetForm];
        if (typeof fn === 'function') fn();
        else console.warn(`refreshProgressBar: no progress bar registered for #${targetForm}`);
    }

</script>