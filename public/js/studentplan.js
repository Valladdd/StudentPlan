const modal = document.getElementById('activityModal');
const form = document.getElementById('activityForm');
const dateFields = ['starts_at', 'due_at'];

function setDateConfirmation(id, confirmed) {
    const field = document.getElementById(id);
    const button = document.querySelector(`[data-confirm-for="${id}"]`);

    button.classList.toggle('visible', Boolean(field.value));
    button.classList.toggle('confirmed', confirmed);
    button.textContent = 'Oke';
    field.dataset.confirmed = confirmed ? 'true' : 'false';
}

function openCreate() {
    if (form.dataset.mode === 'edit') {
        form.reset();
        dateFields.forEach((id) => setDateConfirmation(id, false));
    }

    form.dataset.mode = 'create';
    form.action = form.dataset.storeUrl;
    document.getElementById('formMethod').value = 'POST';
    document.getElementById('activityId').value = '';
    document.getElementById('formTitle').textContent = 'Tambah aktivitas';
    modal.classList.add('open');
}

function closeModal() {
    modal.classList.remove('open');
}

function editActivity(activity) {
    form.dataset.mode = 'edit';
    form.action = `/activities/${activity.id}`;
    document.getElementById('formMethod').value = 'PUT';
    document.getElementById('formTitle').textContent = 'Edit aktivitas';

    for (const field of ['title', 'category', 'priority', 'description']) {
        document.getElementById(field).value = activity[field] || '';
    }

    document.getElementById('activityId').value = activity.id;

    for (const field of dateFields) {
        const value = activity[field] ? activity[field].slice(0, 16) : '';
        document.getElementById(field).value = value;
        setDateConfirmation(field, true);
    }

    modal.classList.add('open');
}

dateFields.forEach((id) => {
    document.getElementById(id).addEventListener('input', () => {
        setDateConfirmation(id, false);
    });

    document.querySelector(`[data-confirm-for="${id}"]`).addEventListener('click', () => {
        setDateConfirmation(id, true);
    });
});

form.addEventListener('submit', (event) => {
    const pendingDate = dateFields.find((id) => {
        const field = document.getElementById(id);
        return field.value && field.dataset.confirmed !== 'true';
    });

    if (pendingDate) {
        event.preventDefault();
        document.querySelector(`[data-confirm-for="${pendingDate}"]`).focus();
    }
});

if (form.dataset.hasErrors === 'true') {
    dateFields.forEach((id) => {
        setDateConfirmation(id, Boolean(document.getElementById(id).value));
    });
    modal.classList.add('open');
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeModal();
    }
});