// Invoice form: dynamic items, live totals, guided validation, progress and drafts.

const DRAFTS_KEY = 'factus:drafts';
const loadDrafts = () => { try { return JSON.parse(localStorage.getItem(DRAFTS_KEY)) || []; } catch (e) { return []; } };
const saveDrafts = (d) => { try { localStorage.setItem(DRAFTS_KEY, JSON.stringify(d)); } catch (e) {} };

const form = document.getElementById('invoice-form');
if (form) {
    const body = document.getElementById('items-body');
    const template = document.getElementById('item-template');
    const summary = document.getElementById('error-summary');
    const summaryList = summary.querySelector('[data-summary-list]');
    const summaryTitle = summary.querySelector('[data-summary-title]');
    const personSelect = document.getElementById('legal_organization_code');
    const docSelect = document.getElementById('identification_document_code');
    const money = (n) => '$ ' + n.toLocaleString('es-CO', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    let index = body.querySelectorAll('[data-row]').length;

    const input = (name) => form.querySelector(`[name="${name}"]`);
    const digits = (s) => /^[0-9]+$/.test(s);
    const keyOf = (name) => name.replace(/\[/g, '.').replace(/\]/g, '').replace(/^\./, '').replace(/\.\./g, '.');

    const validators = {
        'numbering_range_id': () => (input('numbering_range_id').value ? null : 'Selecciona un rango de numeración.'),
        'reference_code': () => (input('reference_code').value.trim() ? null : 'Escribe un código de referencia.'),
        'customer[identification]': () => {
            const v = input('customer[identification]').value.trim();
            const doc = docSelect.value;
            if (!v) return 'La identificación es obligatoria.';
            if (['11', '12', '13', '31', '91'].includes(doc) && !digits(v)) return 'Para este tipo de documento la identificación debe ser solo números.';
            if (doc === '13' && (v.length < 6 || v.length > 10)) return 'La cédula debe tener entre 6 y 10 dígitos.';
            if (doc === '31' && (v.length < 9 || v.length > 10)) return 'El NIT debe tener entre 9 y 10 dígitos.';
            return null;
        },
        'customer[dv]': () => {
            const v = input('customer[dv]').value.trim();
            if (docSelect.value === '31' && !v) return 'El NIT requiere dígito de verificación (DV).';
            if (v && !/^[0-9]$/.test(v)) return 'El DV debe ser un solo dígito.';
            return null;
        },
        'customer[names]': () => (personSelect.value !== '2' ? null : (input('customer[names]').value.trim() ? null : 'El nombre es obligatorio para persona natural.')),
        'customer[company]': () => (personSelect.value !== '1' ? null : (input('customer[company]').value.trim() ? null : 'La razón social es obligatoria para persona jurídica.')),
        'customer[email]': () => {
            const v = input('customer[email]').value.trim();
            if (!v) return null;
            return /^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v) ? null : 'El correo no tiene un formato válido (nombre@dominio.com).';
        },
        'customer[municipality_code]': () => (input('customer[municipality_code]').value ? null : 'Selecciona un municipio.'),
    };

    // Fields that count toward the required-progress bar.
    const requiredForProgress = ['numbering_range_id', 'reference_code', 'customer[identification]', 'customer[municipality_code]'];

    function setStatus(name, valid) {
        const status = form.querySelector(`[data-status-for="${keyOf(name)}"]`);
        const hint = form.querySelector(`[data-hint-for="${keyOf(name)}"]`);
        if (status) {
            status.querySelector('[data-ok]').hidden = !valid;
            status.querySelector('[data-pending]').hidden = valid;
        }
        if (hint) hint.classList.toggle('hidden', valid);
    }

    function showFieldError(name, message) {
        const field = input(name);
        const span = form.querySelector(`[data-err-for="${keyOf(name)}"]`);
        if (field) field.classList.toggle('border-error', Boolean(message));
        if (span) { span.textContent = message || ''; span.classList.toggle('hidden', !message); }
    }

    function validateField(name) {
        const message = validators[name] ? validators[name]() : null;
        showFieldError(name, message);
        const touched = input(name) && input(name).value.trim() !== '';
        setStatus(name, !message && touched);
        return message;
    }

    function activePersonName() {
        return personSelect.value === '1' ? 'customer[company]' : 'customer[names]';
    }

    function updateProgress() {
        const fields = [...requiredForProgress, activePersonName()];
        let done = fields.filter((n) => !validators[n]() && input(n).value.trim() !== '').length;
        let total = fields.length + 1; // + items
        if (itemsFilled()) done += 1;
        const pct = Math.round((done / total) * 100);
        document.querySelector('[data-progress-label]').textContent = `${done} de ${total} obligatorios`;
        document.querySelector('[data-progress-pct]').textContent = `${pct}%`;
        document.querySelector('[data-progress-bar]').style.width = `${pct}%`;
        const btn = document.getElementById('submit-btn');
        btn.querySelector('[data-label]').textContent = done === total ? 'Crear y validar factura' : `Completa ${total - done} campo(s)`;
    }

    function itemsFilled() {
        return [...body.querySelectorAll('[data-row]')].some((row) =>
            row.querySelector('[data-f="name"]').value.trim() && parseFloat(row.querySelector('[data-f="price"]').value) > 0);
    }

    function itemsValid() {
        let ok = true;
        body.querySelectorAll('[data-row]').forEach((row) => {
            ['code_reference', 'name', 'quantity', 'price'].forEach((f) => {
                const el = row.querySelector(`[data-f="${f}"]`);
                const invalid = !el || el.value.trim() === '' || ((f === 'quantity' || f === 'price') && !(parseFloat(el.value) >= (f === 'quantity' ? 0.01 : 0)));
                if (el) el.classList.toggle('border-error', invalid);
                if (invalid) ok = false;
            });
            const disc = row.querySelector('[data-f="discount_rate"]');
            const d = parseFloat(disc.value);
            const badDisc = disc.value !== '' && (isNaN(d) || d < 0 || d > 100);
            disc.classList.toggle('border-error', badDisc);
            if (badDisc) ok = false;
        });
        return ok;
    }

    function recalc() {
        let taxable = 0, tax = 0;
        body.querySelectorAll('[data-row]').forEach((row) => {
            const q = parseFloat(row.querySelector('[data-f="quantity"]').value) || 0;
            const p = parseFloat(row.querySelector('[data-f="price"]').value) || 0;
            const d = parseFloat(row.querySelector('[data-f="discount_rate"]').value) || 0;
            const t = parseFloat(row.querySelector('[data-f="tax_rate"]').value) || 0;
            const base = q * p * (1 - d / 100);
            taxable += base;
            tax += base * t / 100;
            row.querySelector('[data-line-total]').textContent = money(base + base * t / 100);
        });
        form.querySelector('[data-total="taxable"]').textContent = money(taxable);
        form.querySelector('[data-total="tax"]').textContent = money(tax);
        form.querySelector('[data-total="total"]').textContent = money(taxable + tax);
    }

    function refresh() { recalc(); updateProgress(); }

    Object.keys(validators).forEach((name) => {
        const el = input(name);
        if (el) ['blur', 'input', 'change'].forEach((ev) => el.addEventListener(ev, () => { validateField(name); updateProgress(); }));
    });
    docSelect.addEventListener('change', () => { validateField('customer[identification]'); validateField('customer[dv]'); updateProgress(); });

    document.getElementById('add-item').addEventListener('click', () => {
        body.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', index++));
        refresh();
    });
    body.addEventListener('input', refresh);
    body.addEventListener('click', (e) => {
        if (e.target.closest('[data-remove]') && body.querySelectorAll('[data-row]').length > 1) {
            e.target.closest('[data-row]').remove();
            refresh();
        }
    });

    function togglePerson() {
        document.querySelectorAll('[data-person]').forEach((el) => { el.hidden = el.getAttribute('data-person') !== personSelect.value; });
    }
    personSelect.addEventListener('change', () => { togglePerson(); validateField('customer[names]'); validateField('customer[company]'); updateProgress(); });

    form.addEventListener('submit', (e) => {
        const problems = [];
        Object.keys(validators).forEach((name) => {
            const message = validateField(name);
            if (message) problems.push({ anchor: input(name).id, text: message });
        });
        if (!itemsValid()) problems.push({ anchor: 'items-body', text: 'Completa el código, la descripción, la cantidad y el precio de cada ítem.' });

        if (problems.length) {
            e.preventDefault();
            summaryTitle.textContent = 'Corrige los siguientes campos:';
            summaryList.innerHTML = problems.map((p) => `<li><a class="underline underline-offset-2" href="#${p.anchor}">${p.text}</a></li>`).join('');
            summary.classList.remove('hidden');
            summary.scrollIntoView({ behavior: 'smooth', block: 'center' });
            summary.focus();
            return;
        }
        const btn = document.getElementById('submit-btn');
        btn.disabled = true;
        btn.querySelector('[data-spinner]').classList.remove('hidden');
        btn.querySelector('[data-label]').textContent = 'Enviando a la DIAN…';
    });

    summary.addEventListener('click', (e) => {
        const link = e.target.closest('a[href^="#"]');
        if (!link) return;
        const el = document.getElementById(link.getAttribute('href').slice(1));
        if (!el) return;
        e.preventDefault();
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
        const focusable = el.matches('input, select, textarea') ? el : el.querySelector('input, select, textarea');
        (focusable || el).focus({ preventScroll: true });
        el.classList.add('field-highlight');
        setTimeout(() => el.classList.remove('field-highlight'), 1800);
    });

    // Drafts (local only).
    function collect() {
        const data = {};
        new FormData(form).forEach((v, k) => { if (k !== '_token') data[k] = v; });
        return data;
    }
    function fill(data) {
        Object.entries(data).forEach(([k, v]) => {
            const el = form.querySelector(`[name="${k}"]`);
            if (el) el.value = v;
        });
        togglePerson();
        refresh();
    }
    document.getElementById('save-draft').addEventListener('click', () => {
        const drafts = loadDrafts();
        const edit = sessionStorage.getItem('factus:editDraft');
        const entry = { id: edit || String(Date.now()), savedAt: new Date().toISOString(), data: collect() };
        const i = drafts.findIndex((d) => d.id === entry.id);
        if (i >= 0) drafts[i] = entry; else drafts.push(entry);
        saveDrafts(drafts);
        sessionStorage.removeItem('factus:editDraft');
        window.location = form.dataset.indexUrl || '/';
    });
    const editId = sessionStorage.getItem('factus:editDraft');
    if (editId) {
        const d = loadDrafts().find((x) => x.id === editId);
        if (d) fill(d.data);
    }

    togglePerson();
    refresh();
    Object.keys(validators).forEach((name) => { if (input(name).value.trim() !== '') validateField(name); });
}
