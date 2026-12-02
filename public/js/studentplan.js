const modal = document.getElementById('activityModal');
const form = document.getElementById('activityForm');
const dateFields = ['starts_at', 'due_at'];

function openCreate() {
    if (form.dataset.mode === 'edit') form.reset();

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
    }

    modal.classList.add('open');
}

if (form.dataset.hasErrors === 'true') {
    modal.classList.add('open');
}

document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
        closeModal();
    }
});
