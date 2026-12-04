// Invoice list: client search/filter/sort, local archive and drafts.

const DRAFTS_KEY = 'factus:drafts';
const ARCHIVED_KEY = 'factus:archived';
const read = (k) => { try { return JSON.parse(localStorage.getItem(k)) || []; } catch (e) { return []; } };
const write = (k, v) => { try { localStorage.setItem(k, JSON.stringify(v)); } catch (e) {} };

const rowsBody = document.querySelector('[data-invoice-rows]');
const createUrl = (document.querySelector('a[href*="facturas/crear"]') || {}).href || '/facturas/crear';

function renderDrafts() {
    const drafts = read(DRAFTS_KEY);
    const section = document.querySelector('[data-drafts-section]');
    const list = document.querySelector('[data-drafts-list]');
    const count = document.querySelector('[data-drafts-count]');
    if (count) count.textContent = String(drafts.length);
    if (!section || !list) return;
    section.classList.toggle('hidden', drafts.length === 0);
    list.innerHTML = drafts
        .sort((a, b) => (b.savedAt || '').localeCompare(a.savedAt || ''))
        .map((d) => {
            const name = (d.data['customer[names]'] || d.data['customer[company]'] || d.data.reference_code || 'Borrador').trim();
            const when = new Date(d.savedAt).toLocaleString('es-CO');
            return `<li class="flex flex-wrap items-center gap-3 px-4 py-3">
                <span class="font-medium">${name}</span>
                <span class="text-xs text-muted">${when}</span>
                <span class="ml-auto flex gap-3 text-sm">
                    <button class="font-medium text-accent hover:opacity-80" data-draft-edit="${d.id}">Editar</button>
                    <button class="font-medium text-muted hover:text-fg" data-draft-dup="${d.id}">Duplicar</button>
                    <button class="font-medium text-muted hover:text-error" data-draft-del="${d.id}">Eliminar</button>
                </span></li>`;
        })
        .join('');
}

document.addEventListener('click', (e) => {
    const edit = e.target.closest('[data-draft-edit]');
    const dup = e.target.closest('[data-draft-dup]');
    const del = e.target.closest('[data-draft-del]');
    if (edit) {
        sessionStorage.setItem('factus:editDraft', edit.dataset.draftEdit);
        window.location = createUrl;
    } else if (dup) {
        const drafts = read(DRAFTS_KEY);
        const src = drafts.find((d) => d.id === dup.dataset.draftDup);
        if (src) { drafts.push({ id: String(Date.now()), savedAt: new Date().toISOString(), data: { ...src.data } }); write(DRAFTS_KEY, drafts); renderDrafts(); }
    } else if (del) {
        write(DRAFTS_KEY, read(DRAFTS_KEY).filter((d) => d.id !== del.dataset.draftDel));
        renderDrafts();
    }
});
renderDrafts();

if (rowsBody) {
    const search = document.querySelector('[data-search]');
    const status = document.querySelector('[data-filter-status]');
    const sort = document.querySelector('[data-sort]');
    const showArchived = document.querySelector('[data-show-archived]');
    const noResults = document.querySelector('[data-no-results]');

    function apply() {
        const archived = read(ARCHIVED_KEY);
        const q = (search.value || '').trim().toLowerCase();
        const st = status.value;
        let rows = [...rowsBody.querySelectorAll('[data-row]')];

        const [key, dir] = sort.value.split('-');
        rows.sort((a, b) => {
            const va = key === 'total' ? parseFloat(a.dataset.total) : parseFloat(a.dataset.date);
            const vb = key === 'total' ? parseFloat(b.dataset.total) : parseFloat(b.dataset.date);
            return dir === 'asc' ? va - vb : vb - va;
        });
        rows.forEach((r) => rowsBody.appendChild(r));

        let visible = 0;
        rows.forEach((r) => {
            const isArchived = archived.includes(Number(r.dataset.id)) || archived.includes(r.dataset.id);
            const match = (!q || r.dataset.text.includes(q)) && (!st || r.dataset.status === st) && (showArchived.checked ? isArchived : !isArchived);
            r.classList.toggle('hidden', !match);
            r.classList.toggle('opacity-60', isArchived && showArchived.checked);
            if (match) visible += 1;
        });
        if (noResults) noResults.classList.toggle('hidden', visible > 0);
    }

    [search, status, sort, showArchived].forEach((el) => el.addEventListener('input', apply));
    document.addEventListener('click', (e) => {
        const btn = e.target.closest('[data-archive]');
        if (!btn) return;
        const archived = read(ARCHIVED_KEY);
        const id = btn.dataset.archive;
        if (!archived.includes(id)) archived.push(id);
        write(ARCHIVED_KEY, archived);
        apply();
    });
    apply();
}
