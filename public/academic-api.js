const form = document.querySelector('#api-form');
const rows = document.querySelector('#api-rows');
const feedback = document.querySelector('#feedback');
const detail = document.querySelector('#detail');
const search = document.querySelector('#catalog-search');
const cancelEdit = document.querySelector('#cancel-edit');
const submit = form.querySelector('button[type=submit]');
const status = document.querySelector('#indikatorApi');
const { endpoint } = form.dataset;
const book = form.dataset.book === 'true';
const fields = [...form.querySelectorAll('input')];
const columns = fields.length + (book ? 2 : 1);
let editId = null;
let busy = false;
let catalog = [];

function setStatus(text, variant) {
    status.textContent = 'API STATUS: ' + text;
    status.className = 'badge-status ' + variant;
}

async function request(path = '', method = 'GET', data, quiet = false) {
    let response;
    try {
        response = await fetch(endpoint + path, {
            method,
            headers: { Accept: 'application/json', 'Content-Type': 'application/json' },
            body: data === undefined ? undefined : JSON.stringify(data),
        });
    } catch {
        setStatus('Gagal terhubung', 'status-error');
        throw new Error('Tidak dapat terhubung ke API.');
    }

    const reason = response.statusText || ({ 200: 'OK', 201: 'Created', 404: 'Not Found', 422: 'Unprocessable Entity' })[response.status];
    const httpStatus = [response.status, reason].filter(Boolean).join(' ');
    let result;
    try {
        result = await response.json();
    } catch {
        setStatus(httpStatus, 'status-error');
        throw new Error('API tidak mengembalikan JSON yang valid.');
    }

    if (!quiet || !response.ok) {
        setStatus(httpStatus, response.ok ? 'status-ok' : 'status-error');
    }
    if (!response.ok) {
        const errors = Object.values(result.errors ?? {}).flat().join(' ');
        throw new Error([result.pesan, errors].filter(Boolean).join(' ') || 'Permintaan gagal.');
    }
    return result;
}

function message(text, success) {
    feedback.textContent = text;
    feedback.className = success ? 'alert alert-sukses' : 'alert alert-error';
    feedback.hidden = false;
}

function tableMessage(text) {
    rows.replaceChildren();
    const cell = rows.insertRow().insertCell();
    cell.colSpan = columns;
    cell.textContent = text;
}

function addAction(container, text, action, danger = false) {
    const button = document.createElement('button');
    button.type = 'button';
    button.textContent = text;
    button.className = danger ? 'btn-hapus' : 'btn-action';
    button.addEventListener('click', action);
    container.append(button);
}

function render(items) {
    const counts = [items.length];
    if (book) {
        const available = items.filter(item => item.stok > 0).length;
        const stock = items.reduce((sum, item) => sum + item.stok, 0);
        counts.push(stock, available, items.length - available);
    }
    document.querySelectorAll('[data-stat]').forEach(stat => {
        stat.textContent = counts[Number(stat.dataset.stat)];
    });
    rows.replaceChildren();
    if (!items.length) {
        tableMessage('Belum ada data.');
        return;
    }
    const query = search.value.trim().toLocaleLowerCase('id');
    const matches = items.filter(item => fields.slice(0, 3).some(field =>
        item[field.name].toLocaleLowerCase('id').includes(query)
    ));
    if (!matches.length) {
        tableMessage('Tidak ada buku yang cocok.');
        return;
    }
    for (const item of matches) {
        const row = rows.insertRow();
        for (const field of fields) row.insertCell().textContent = item[field.name];
        if (book) {
            const badge = document.createElement('span');
            badge.className = item.stok > 0 ? 'badge good' : 'badge bad';
            badge.textContent = item.stok > 0 ? 'Tersedia' : 'Stok habis';
            row.insertCell().append(badge);
        }
        const actions = document.createElement('div');
        actions.className = 'actions';
        addAction(actions, 'Detail', () => perform(async () => {
            const { data } = await request('/' + item.id);
            const list = detail.querySelector('dl');
            list.replaceChildren();
            for (const field of fields) {
                const term = document.createElement('dt');
                const description = document.createElement('dd');
                term.textContent = field.getAttribute('aria-label');
                description.textContent = data[field.name];
                list.append(term, description);
            }
            detail.querySelector('#detail-page').href = '/perpus/buku/' + item.id;
            detail.showModal();
        }));
        addAction(actions, 'Edit', () => {
            if (busy) return;
            editId = item.id;
            for (const field of fields) field.value = item[field.name];
            submit.textContent = 'Simpan Perubahan';
            cancelEdit.hidden = false;
            fields[0].focus();
        });
        addAction(actions, 'Hapus (DELETE)', () => {
            if (busy || !window.confirm('Hapus data ini?')) return;
            perform(async () => {
                const result = await request('/' + item.id, 'DELETE');
                if (editId === item.id) resetForm();
                message(result.pesan, true);
                await load(true);
            });
        }, true);
        row.insertCell().append(actions);
    }
}

async function load(quiet = false) {
    tableMessage('Memuat data…');
    try {
        catalog = (await request('', 'GET', undefined, quiet)).data;
        render(catalog);
    } catch (error) {
        tableMessage('Data gagal dimuat.');
        throw error;
    }
}

function resetForm() {
    form.reset();
    editId = null;
    submit.textContent = '+ Simpan ke API';
    cancelEdit.hidden = true;
}

async function perform(action) {
    if (busy) return;
    busy = true;
    submit.disabled = true;
    try {
        await action();
    } catch (error) {
        message(error.message || 'Permintaan gagal.', false);
    } finally {
        busy = false;
        submit.disabled = false;
    }
}

search.addEventListener('input', () => {
    if (!busy) render(catalog);
});
cancelEdit.addEventListener('click', resetForm);
form.addEventListener('submit', event => {
    event.preventDefault();
    perform(async () => {
        const data = Object.fromEntries(new FormData(form));
        const result = editId === null
            ? await request('', 'POST', data)
            : await request('/' + editId, 'PUT', data);
        resetForm();
        message(result.pesan, true);
        await load(true);
    });
});
perform(load);
