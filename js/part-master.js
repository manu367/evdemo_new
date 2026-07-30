const AP_REQUIRED_FIELDS = [
    'partname', 'partcode', 'productid', 'apBrandId','apunitId',
    'apType', 'apModelType', 'apSerializedType', 'apPartCategory', 'apProductCategory',
    'apPurchasePrice', 'apLocationPrice', 'apSdPrice', 'apMrp',
    'apHsnCode', 'apWarrantyDays'
];
const AP_PROGRESS_RING_LEN = 97.4;
let apShowValidation = false;
let partcodeDebounceTimer = null;

// API response key -> form field ka "name" attribute
const AP_FIELD_MAP = {
    partname:        'partname',
    partcode:        'partcode',
    productid:       'productid',
    brandid:         'apBrandId',
    type :       'apType',
    model_type:      'apModelType',
    serialized_type: 'apSerializedType',
    part_category:   'apPartCategory',
    prd_category:    'apProductCategory',
    division:        'apDivision',
    purchaseprice:   'apPurchasePrice',
    location_price:  'apLocationPrice',
    asp_price:       'apSdPrice',
    saleprice:       'apMrp',
    b2b_price:       'apB2bPrice',
    hsn_code:        'apHsnCode',
    msl_require:     'apMslRequire',
    warranty_days:   'apWarrantyDays',
    mileage:         'apKmWarranty',
    moq:             'apMoq'
};

// Fallback image jab part_image khaali ho
const AP_FALLBACK_IMAGE = '../assets/images/no-image.png'; // <-- apna actual fallback path yahan daalo
const AP_IMAGE_BASE_PATH = '../uploads/parts/'; // <-- apna actual upload folder path yahan daalo

const AP_MAX_IMAGE_SIZE = 5 * 1024 * 1024; // 5MB
const AP_ALLOWED_TYPES = ['image/png', 'image/jpeg', 'image/jpg'];

// ---- Core helper: jo bhi modal is waqt open hai, uska overlay do ----
function getActiveOverlay() {
    return document.querySelector('.modal-overlay:not(.hidden)');
}

function getApForm() {
    const overlay = getActiveOverlay();
    return overlay ? overlay.querySelector('form') : null;
}

// ---- Model dropdown ko productid ke hisaab se load karna ----
async function loadApModels(productId, form) {
    const modelSelect = form.querySelector('[name="modelid"]');
    if (!modelSelect) return;

    modelSelect.innerHTML = '<option value="">Please Select</option>';
    if (!productId) return;

    const url = `../pagination/part-master-data-grid.php?productchange=1&productid=${productId}`;
    try {
        const response = await fetch(url);
        const data = await response.json();
        data.forEach(item => {
            const option = document.createElement("option");
            option.value = item.modelid;
            option.textContent = item.model;
            modelSelect.appendChild(option);
        });
    } catch (error) {
        console.error("Error fetching models:", error);
    }
}

async function onProductChange() {
    const form = getApForm();
    if (!form) return;
    const productSelect = form.querySelector('select[name="productid"]');
    await loadApModels(productSelect.value, form);
}

// ---- Image preview set karna (edit-load aur fallback dono ke liye reusable) ----
function setApImagePreview(form, imageFileName) {
    const dropzone = form.querySelector('[name="apDropzone"]');
    const emptyState = form.querySelector('[name="apDropzoneEmpty"]');
    const previewState = dropzone.querySelector('#apDropzonePreview');
    const previewImg = dropzone.querySelector('[data-id="apPreviewImg"]');
    const fileNameEl = dropzone.querySelector('#apFileName');

    if (imageFileName) {
        previewImg.src = AP_IMAGE_BASE_PATH + imageFileName;
        previewImg.onerror = () => { previewImg.onerror = null; previewImg.src = AP_FALLBACK_IMAGE; };
        fileNameEl.textContent = imageFileName;
    } else {
        previewImg.src = AP_FALLBACK_IMAGE;
        fileNameEl.textContent = 'No image uploaded';
    }

    emptyState.classList.add('hidden');
    previewState.classList.remove('hidden');
    previewState.classList.add('flex');
}

// ---- Detail/Edit modal me part data load karna ----
async function openDetailModal(element, partid, operation) {
    if (operation !== 'edit') return; // 'map' operation alag se handle karo

    try {
        const response = await fetch(`../coresystem/PartMasterOperations.php?view=1&partid=${partid}`);
        const result = await response.json();

        if (!result.status) {
            console.error(result.message);
            return;
        }

        const data = result.data;

        const overlay = document.getElementById('editModalOverlay');
        const form = overlay.querySelector('form');

        form.reset();
        apShowValidation = false;
        form.querySelectorAll('[name]').forEach(el => el.classList.remove('!border-red-500', '!border-green-500'));

        // hidden partid set karo — update submit ke liye zaroori hai
        const hiddenPartId = form.querySelector('[name="partid"]');
        if (hiddenPartId) hiddenPartId.value = data.partid;

        // saade text/number/select fields mapping table se bhar do
        Object.entries(AP_FIELD_MAP).forEach(([apiKey, fieldName]) => {
            const field = form.querySelector(`[name="${fieldName}"]`);
            if (!field) return;
            const value = data[apiKey];
            if (value === null || value === undefined) return;
            field.value = value;
        });

        // Model dropdown — pehle product ke hisaab se options load karo, phir sahi model select karo
        const modelSelect = form.querySelector('[name="modelid"]');
        if (data.productid) {
            await loadApModels(data.productid, form);
        } else {
            modelSelect.innerHTML = '<option value="">Please Select</option>';
        }
        if (data.modelid) {
            const alreadyThere = [...modelSelect.options].some(o => o.value === String(data.modelid));
            if (!alreadyThere) {
                const opt = document.createElement('option');
                opt.value = data.modelid;
                opt.textContent = data.modelname || data.modelid;
                modelSelect.appendChild(opt);
            }
            modelSelect.value = data.modelid;
        }

        // Image preview — khaali ho to fallback image dikhega
        setApImagePreview(form, data.part_image);

        // part code check state clear karo — edit me apna hi code duplicate flag na ho
        const partcodeInput = form.querySelector('[name="partcode"]');
        if (partcodeInput) {
            delete partcodeInput.dataset.valid;
            partcodeInput.classList.remove('!border-red-500', '!border-green-500');
            const msgEl = partcodeInput.closest('.apform-field').querySelector('[data-role="partcodeMsg"]');
            if (msgEl) msgEl.classList.add('hidden');
        }

        updateApProgress();
    } catch (err) {
        console.error('Error loading part:', err);
    }
}
async function openDetailModal_1(element, partid, operation) {
    const pid = new URLSearchParams(window.location.search).get('pid') || '';
    const hid = new URLSearchParams(window.location.search).get('hid') || '';

    const url = `${window.location.pathname}?pid=${encodeURIComponent(pid)}&hid=${encodeURIComponent(hid)}&partid=${encodeURIComponent(partid)}`;

    window.location.href = url;
}
// ---- Part Code uniqueness check (debounced, sets dataset.valid) ----
function partcodecheck(event) {
    const input = event.target;
    const partcode = input.value.trim();
    const msgEl = input.closest('.apform-field').querySelector('[data-role="partcodeMsg"]');
    const form = input.closest('form');
    const hiddenPartId = form ? form.querySelector('[name="partid"]') : null;
    const currentPartId = hiddenPartId ? hiddenPartId.value : '';

    if (!partcode) {
        msgEl.classList.add('hidden');
        input.classList.remove('!border-red-500', '!border-green-500');
        delete input.dataset.valid;
        return;
    }

    input.dataset.valid = 'pending';

    clearTimeout(partcodeDebounceTimer);
    partcodeDebounceTimer = setTimeout(async () => {
        try {
            let url = `../pagination/part-master-data-grid.php?partcodecheck=1&partcode=${encodeURIComponent(partcode)}`;
            if (currentPartId) url += `&excludepartid=${encodeURIComponent(currentPartId)}`;

            const response = await fetch(url);
            const data = await response.json();
            msgEl.classList.remove('hidden');

            if (data.status) {
                msgEl.textContent = data.msg;
                msgEl.className = 'text-[10.5px] font-semibold mt-1 text-green-600 dark:text-green-400';
                input.classList.remove('!border-red-500');
                input.classList.add('!border-green-500');
                input.dataset.valid = 'true';
            } else {
                msgEl.textContent = data.msg;
                msgEl.className = 'text-[10.5px] font-semibold mt-1 text-red-600 dark:text-red-400';
                input.classList.remove('!border-green-500');
                input.classList.add('!border-red-500');
                input.dataset.valid = 'false';
            }
        } catch (error) {
            console.error("Error checking part code:", error);
            input.dataset.valid = 'true';
        }
    }, 400);
}

function updateApProgress() {
    const overlay = getActiveOverlay();
    const form = getApForm();
    if (!form || !overlay) return;

    let filled = 0;
    AP_REQUIRED_FIELDS.forEach(fieldName => {
        const el = form.querySelector(`[name="${fieldName}"]`);
        if (!el) return;
        const ok = !!el.value.trim();
        if (ok) filled++;
        if (apShowValidation) el.classList.toggle('!border-red-500', !ok);
    });

    const total = AP_REQUIRED_FIELDS.length;
    const ring = overlay.querySelector('#apProgressRing');
    const text = overlay.querySelector('#apProgressText');
    const hint = overlay.querySelector('#apFootHint');

    if (text) text.textContent = `${filled} / ${total}`;
    if (ring) ring.setAttribute('stroke-dashoffset', String(AP_PROGRESS_RING_LEN * (1 - filled / total)));

    const remaining = total - filled;
    if (hint) {
        hint.innerHTML = remaining === 0
            ? '<b class="text-green-600 dark:text-green-400">All set</b> — required fields complete'
            : `<b>${remaining}</b> required field${remaining > 1 ? 's' : ''} remaining`;
    }
}

// ---- Open modal: pehle sab band karo, phir target wala kholo ----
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

// ---- Dropzone click -> hidden file input khol do ----
function triggerApFileSelect(dropzoneEl) {
    const form = dropzoneEl.closest('form');
    const fileInput = form.querySelector('[name="apImageFile"]');
    fileInput.click();
}

// ---- Drag & drop visuals ----
function handleApDragOver(event) {
    event.preventDefault();
    event.stopPropagation();
    event.currentTarget.classList.add('border-brand', 'bg-red-50', 'dark:bg-red-950/20');
}

function handleApDragLeave(event) {
    event.preventDefault();
    event.stopPropagation();
    event.currentTarget.classList.remove('border-brand', 'bg-red-50', 'dark:bg-red-950/20');
}

function handleApDrop(event) {
    event.preventDefault();
    event.stopPropagation();
    event.currentTarget.classList.remove('border-brand', 'bg-red-50', 'dark:bg-red-950/20');

    const files = event.dataTransfer.files;
    if (!files || !files.length) return;

    const form = event.currentTarget.closest('form');
    const fileInput = form.querySelector('[name="apImageFile"]');

    const dt = new DataTransfer();
    dt.items.add(files[0]);
    fileInput.files = dt.files;

    fileInput.dispatchEvent(new Event('change', { bubbles: true }));
}

// ---- File select/drop hone par preview dikhana ----
function onApFileChange(event) {
    const fileInput = event.target;
    const form = fileInput.closest('form');
    const dropzone = form.querySelector('[name="apDropzone"]');
    const errorEl = dropzone.querySelector('[data-role="apImageError"]');
    const file = fileInput.files[0];

    if (!file) return;

    errorEl.classList.add('hidden');

    if (!AP_ALLOWED_TYPES.includes(file.type)) {
        errorEl.textContent = 'Sirf PNG ya JPG image allowed hai';
        errorEl.classList.remove('hidden');
        fileInput.value = '';
        return;
    }

    if (file.size > AP_MAX_IMAGE_SIZE) {
        errorEl.textContent = 'Image ka size 5MB se zyada nahi hona chahiye';
        errorEl.classList.remove('hidden');
        fileInput.value = '';
        return;
    }

    const emptyState = form.querySelector('[name="apDropzoneEmpty"]');
    const previewState = dropzone.querySelector('#apDropzonePreview');
    const previewImg = dropzone.querySelector('[data-id="apPreviewImg"]');
    const fileNameEl = dropzone.querySelector('#apFileName');

    const reader = new FileReader();
    reader.onload = e => {
        previewImg.onerror = null; // naye upload pe fallback listener hata do
        previewImg.src = e.target.result;
        fileNameEl.textContent = `${file.name} (${(file.size / 1024).toFixed(0)} KB)`;
        emptyState.classList.add('hidden');
        previewState.classList.remove('hidden');
        previewState.classList.add('flex');
    };
    reader.readAsDataURL(file);
}

// ---- Remove/reset image -> fallback dikhao, empty state pe mat jao ----
function removeApImage(event) {
    event.stopPropagation();
    const form = event.target.closest('form');
    const dropzone = form.querySelector('[name="apDropzone"]');
    const fileInput = form.querySelector('[name="apImageFile"]');
    const errorEl = dropzone.querySelector('[data-role="apImageError"]');

    fileInput.value = '';
    errorEl.classList.add('hidden');
    setApImagePreview(form, null); // fallback image dikhao
}

// ---- Validation: submit se pehle sab kuch check karta hai ----
function validateApForm(form) {
    apShowValidation = true;
    let firstInvalid = null;
    let isValid = true;

    AP_REQUIRED_FIELDS.forEach(fieldName => {
        const el = form.querySelector(`[name="${fieldName}"]`);
        if (!el) return;
        const ok = !!el.value.trim();
        el.classList.toggle('!border-red-500', !ok);
        if (!ok) {
            isValid = false;
            if (!firstInvalid) firstInvalid = el;
        }
    });

    const partcodeInput = form.querySelector('[name="partcode"]');
    if (partcodeInput) {
        if (partcodeInput.dataset.valid === 'false') {
            isValid = false;
            partcodeInput.classList.add('!border-red-500');
            if (!firstInvalid) firstInvalid = partcodeInput;
        } else if (partcodeInput.dataset.valid === 'pending') {
            isValid = false;
            if (!firstInvalid) firstInvalid = partcodeInput;
            const msgEl = partcodeInput.closest('.apform-field').querySelector('[data-role="partcodeMsg"]');
            if (msgEl) {
                msgEl.textContent = 'Part code check ho raha hai, thoda ruk kar dobara try karein';
                msgEl.className = 'text-[10.5px] font-semibold mt-1 text-orange-500 dark:text-orange-400';
                msgEl.classList.remove('hidden');
            }
        }
    }

    updateApProgress();

    if (!isValid && firstInvalid) {
        firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
        firstInvalid.focus();
    }

    return isValid;
}

document.addEventListener('submit', function (e) {
    const form = e.target.closest('.modal-overlay form');
    if (!form) return;

    if (!validateApForm(form)) {
        e.preventDefault();
        e.stopPropagation();
    }
});
