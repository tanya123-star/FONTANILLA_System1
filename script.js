document.addEventListener('DOMContentLoaded', function () {
    loadPatientTable();

    const doctorSelect = document.getElementById('doctor-select');
    if (doctorSelect) {
        loadDoctors(doctorSelect);
    }

    document.addEventListener('click', function (e) {
        const deleteBtn = e.target.closest('.btn-delete');
        if (deleteBtn) {
            e.preventDefault();
            handleDelete(deleteBtn);
        }
    });
});

function loadPatientTable() {
    const tableContainer = document.getElementById('patient-table');
    if (!tableContainer) return;

    fetch('read.php')
        .then(function (res) { return res.text(); })
        .then(function (html) {
            tableContainer.innerHTML = html;
        })
        .catch(function () {
            tableContainer.innerHTML = '<p class="alert alert-error">Could not load patient records.</p>';
        });
}

function loadDoctors(selectEl) {
    const current = selectEl.getAttribute('data-current') || '';

    fetch('fetch_api.php')
        .then(function (res) { return res.json(); })
        .then(function (data) {
            if (!Array.isArray(data)) {
                throw new Error('Unexpected response from doctor API');
            }

            let options = '<option value="">-- Select Doctor --</option>';
            data.forEach(function (doc) {
                const selected = doc.full_name === current ? ' selected' : '';
                options += '<option value="' + escapeHtml(doc.full_name) + '"' + selected + '>'
                    + escapeHtml(doc.full_name) + ' &mdash; ' + escapeHtml(doc.specialty) + '</option>';
            });

            selectEl.innerHTML = options;
        })
        .catch(function () {
            selectEl.innerHTML = '<option value="">Doctors unavailable (microservice down)</option>';
        });
}

function handleDelete(btn) {
    const id = btn.getAttribute('data-id');
    const name = btn.getAttribute('data-name');

    if (confirm('Delete patient record "' + name + '"? This cannot be undone.')) {
        fetch('delete.php?id=' + encodeURIComponent(id))
            .then(function () { loadPatientTable(); })
            .catch(function () { alert('Could not delete the patient record.'); });
    }
}

function escapeHtml(str) {
    return String(str)
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}
