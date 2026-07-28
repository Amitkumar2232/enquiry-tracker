const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json',
    },
});

let currentFilter = 'All';
let searchTerm = '';

const searchInput = document.getElementById('searchInput');
const exportBtn = document.getElementById('exportBtn');
const tableBody = document.getElementById('enquiryTableBody');
const enquiryForm = document.getElementById('enquiryForm');
const modalEl = document.getElementById('newEnquiryModal');
const modal = new bootstrap.Modal(modalEl);

document.querySelectorAll('.filter-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        currentFilter = btn.dataset.status;
        loadEnquiries();
    });
});

let searchTimer;
searchInput.addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => {
        searchTerm = searchInput.value.trim();
        loadEnquiries();
    }, 300);
});

exportBtn.addEventListener('click', () => {
    const params = new URLSearchParams();
    if (currentFilter !== 'All') params.set('status', currentFilter);
    if (searchTerm) params.set('search', searchTerm);

    const link = document.createElement('a');
    link.href = '/api/enquiries/export?' + params.toString();
    link.style.display = 'none';
    document.body.appendChild(link);
    link.click();
    link.remove();
});

enquiryForm.addEventListener('submit', (e) => {
    e.preventDefault();

    if (!validateForm()) return;

    const saveBtn = document.getElementById('saveBtn');
    saveBtn.disabled = true;

    const payload = {
        name: document.getElementById('fieldName').value.trim(),
        email: document.getElementById('fieldEmail').value.trim(),
        phone: document.getElementById('fieldPhone').value.trim(),
        message: document.getElementById('fieldMessage').value.trim(),
    };

    $.ajax({
        url: '/api/enquiries',
        method: 'POST',
        contentType: 'application/json',
        dataType: 'json',
        data: JSON.stringify(payload),
        success: function (data) {
            resetForm();
            modal.hide();
            updateStats(data.stats);
            loadEnquiries();
            saveBtn.disabled = false;
        },
        error: function (xhr) {
            const data = xhr.responseJSON;
            if (data && data.errors) {
                showServerErrors(data.errors);
            } else {
                alert('Something went wrong, try again');
            }
            saveBtn.disabled = false;
        },
    });
});

modalEl.addEventListener('hidden.bs.modal', () => {
    resetForm();
});

function loadEnquiries() {
    const params = new URLSearchParams();
    if (currentFilter !== 'All') params.set('status', currentFilter);
    if (searchTerm) params.set('search', searchTerm);

    $.ajax({
        url: '/api/enquiries?' + params.toString(),
        method: 'GET',
        dataType: 'json',
        success: function (data) {
            updateStats(data.stats);
            renderTable(data.enquiries);
        },
        error: function () {
            tableBody.innerHTML = '<tr class="empty-row"><td colspan="5">Failed to load enquiries</td></tr>';
        },
    });
}

function renderTable(enquiries) {
    if (!enquiries.length) {
        tableBody.innerHTML = '<tr class="empty-row"><td colspan="5">No enquiries found</td></tr>';
        return;
    }

    tableBody.innerHTML = enquiries.map(e => {
        const date = e.created_at ? e.created_at.substring(0, 10) : '';
        const statusClass = e.status === 'New' ? 'status-new' : (e.status === 'Contacted' ? 'status-contacted' : 'status-closed');
        const dotClass = e.status === 'New' ? 'dot-new' : (e.status === 'Contacted' ? 'dot-contacted' : 'dot-closed');
        let actionHtml = '';

        if (e.status === 'New') {
            actionHtml = `
        <button class="btn-action" onclick="updateStatus(${e.id}, 'Contacted')">
            Mark Contacted
        </button>
        <button class="btn-delete" onclick="deleteEnquiry(${e.id})">
            Delete
        </button>
    `;
        } else if (e.status === 'Contacted') {
            actionHtml = `
        <button class="btn-action" onclick="updateStatus(${e.id}, 'Closed')">
            Mark Closed
        </button>
        <button class="btn-delete" onclick="deleteEnquiry(${e.id})">
            Delete
        </button>
    `;
        } else {
            actionHtml = `
        <button class="btn-delete" onclick="deleteEnquiry(${e.id})">
            Delete
        </button>
    `;
        }

        return `
            <tr>
                <td data-label="Contact">
                    <div class="contact-name">${escapeHtml(e.name)}</div>
                    <div class="contact-meta">${escapeHtml(e.email)} · ${escapeHtml(e.phone)}</div>
                </td>
                <td data-label="Message" class="msg-cell">${escapeHtml(e.message)}</td>
                <td data-label="Status">
                    <span class="status-badge ${statusClass}">
                        <span class="dot ${dotClass}"></span> ${e.status}
                    </span>
                </td>
                <td data-label="Received">${date}</td>
                <td data-label="Action">${actionHtml}</td>
            </tr>
        `;
    }).join('');
}

function updateStatus(id, status) {
    $.ajax({
        url: '/api/enquiries/' + id,
        method: 'PUT',
        contentType: 'application/json',
        dataType: 'json',
        data: JSON.stringify({ status }),
        success: function (data) {
            updateStats(data.stats);
            loadEnquiries();
        },
        error: function () {
            alert('Could not update status');
        },
    });
}

function deleteEnquiry(id) {

    if (!confirm('Are you sure you want to delete this enquiry?')) {
        return;
    }

    $.ajax({
        url: '/api/enquiries/' + id,
        method: 'DELETE',
        dataType: 'json',

        success: function (data) {
            updateStats(data.stats);
            loadEnquiries();
        },

        error: function () {
            alert('Could not delete enquiry');
        }
    });
}

function updateStats(stats) {
    document.getElementById('statNew').textContent = stats.new;
    document.getElementById('statContacted').textContent = stats.contacted;
    document.getElementById('statClosed').textContent = stats.closed;
}

function validateForm() {
    clearErrors();
    let ok = true;

    const name = document.getElementById('fieldName').value.trim();
    const email = document.getElementById('fieldEmail').value.trim();
    const phone = document.getElementById('fieldPhone').value.trim();
    const message = document.getElementById('fieldMessage').value.trim();

    if (!name) {
        setError('fieldName', 'errName', 'Name is required');
        ok = false;
    }

    if (!email) {
        setError('fieldEmail', 'errEmail', 'Email is required');
        ok = false;
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        setError('fieldEmail', 'errEmail', 'Enter a valid email');
        ok = false;
    }

    if (!phone) {
        setError('fieldPhone', 'errPhone', 'Phone is required');
        ok = false;
    }

    if (!message) {
        setError('fieldMessage', 'errMessage', 'Message is required');
        ok = false;
    }

    return ok;
}

function showServerErrors(errors) {
    clearErrors();
    if (errors.name) setError('fieldName', 'errName', errors.name[0]);
    if (errors.email) setError('fieldEmail', 'errEmail', errors.email[0]);
    if (errors.phone) setError('fieldPhone', 'errPhone', errors.phone[0]);
    if (errors.message) setError('fieldMessage', 'errMessage', errors.message[0]);
}

function setError(fieldId, errId, msg) {
    document.getElementById(fieldId).classList.add('is-invalid');
    document.getElementById(errId).textContent = msg;
}

function clearErrors() {
    ['fieldName', 'fieldEmail', 'fieldPhone', 'fieldMessage'].forEach(id => {
        document.getElementById(id).classList.remove('is-invalid');
    });
    ['errName', 'errEmail', 'errPhone', 'errMessage'].forEach(id => {
        document.getElementById(id).textContent = '';
    });
}

function resetForm() {
    enquiryForm.reset();
    clearErrors();
}

function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
}

loadEnquiries();
