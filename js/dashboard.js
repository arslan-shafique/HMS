const user = JSON.parse(localStorage.getItem('user'));
if (!user) {
    window.location.href = 'index.html';
}

document.getElementById('user-name').textContent = `User: ${user.username}`;
document.getElementById('logoutBtn').addEventListener('click', () => {
    localStorage.removeItem('user');
    window.location.href = 'index.html';
});

// State
let currentView = 'patients';
const contentArea = document.getElementById('data-table');
const modal = document.getElementById('modal');
const modalForm = document.getElementById('modal-form');
const modalFields = document.getElementById('modal-fields');
const modalTitle = document.getElementById('modal-title');

// Navigation
document.querySelectorAll('.nav-links a').forEach(link => {
    link.addEventListener('click', (e) => {
        e.preventDefault();
        document.querySelectorAll('.nav-links a').forEach(l => l.classList.remove('active'));
        e.target.classList.add('active');
        currentView = e.target.dataset.view;
        document.getElementById('page-title').textContent = e.target.textContent;
        loadData();
    });
});

document.getElementById('addBtn').addEventListener('click', () => openModal());
document.getElementById('cancelBtn').addEventListener('click', (e) => {
    e.preventDefault();
    console.log('Closing modal');
    document.getElementById('modal').classList.add('hidden');
});

// Search Logic
document.getElementById('searchInput').addEventListener('keyup', function () {
    const filter = this.value.toLowerCase();
    const rows = document.querySelectorAll('#data-table tbody tr');

    rows.forEach(row => {
        const text = row.textContent.toLowerCase();
        if (text.includes(filter)) {
            row.style.display = '';
        } else {
            row.style.display = 'none';
        }
    });
});

// Load Data Router
function loadData() {
    const thead = document.querySelector('#data-table thead');
    const tbody = document.querySelector('#data-table tbody');
    tbody.innerHTML = '<tr><td colspan="5">Loading...</td></tr>';
    thead.innerHTML = '';

    switch (currentView) {
        case 'patients':
            fetchPatients();
            break;
        case 'doctors':
            fetchDoctors();
            break;
        case 'appointments':
            fetchAppointments();
            break;
        case 'visits':
            fetchVisits();
            break;
        case 'billing':
            fetchBilling();
            break;
    }
}

async function fetchVisits() {
    try {
        const res = await fetch('api/visits.php');
        const text = await res.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            throw new Error("Server Error: " + text.substring(0, 100));
        }

        renderTable(['ID', 'Patient', 'Diagnosis', 'Prescription', 'Date'], data.map(v => [
            v.visit_id,
            `${v.first_name} ${v.last_name}`,
            v.diagnosis,
            v.prescription,
            v.visit_datetime
        ]));
    } catch (err) {
        console.error(err);
        alert("Failed to load visits: " + err.message);
        document.querySelector('#data-table tbody').innerHTML = `<tr><td colspan="5" style="color:red">Error: ${err.message}</td></tr>`;
    }
}

async function fetchPatients() {
    const res = await fetch('api/patients.php');
    const data = await res.json();
    renderTable(['ID', 'Name', 'Phone', 'DOB', 'Actions'], data.map(p => [
        p.patient_id,
        `${p.first_name} ${p.last_name}`,
        p.phone,
        p.date_of_birth,
        `<div style="display:flex; gap:10px;">
            <button onclick='openEditModal("patients", ${JSON.stringify(p)})' class="btn-sm" style="background:#3b82f6;">Edit</button>
            <button onclick="deleteItem('patients', ${p.patient_id})" class="btn-sm btn-danger">Delete</button>
         </div>`
    ]));
}

async function fetchDoctors() {
    const res = await fetch('api/doctors.php');
    const data = await res.json();
    renderTable(['ID', 'Name', 'Spec', 'Phone', 'Actions'], data.map(d => [
        d.doctor_id,
        `${d.first_name} ${d.last_name}`,
        d.specialization,
        d.phone,
        `<div style="display:flex; gap:10px;">
            <button onclick='openEditModal("doctors", ${JSON.stringify(d)})' class="btn-sm" style="background:#3b82f6;">Edit</button>
            <button onclick="deleteItem('doctors', ${d.doctor_id})" class="btn-sm btn-danger">Delete</button>
         </div>`
    ]));
}

async function fetchAppointments() {
    const res = await fetch('api/appointments.php');
    const data = await res.json();
    renderTable(['ID', 'Patient', 'Doctor', 'Date', 'Status', 'Actions'], data.map(a => [
        a.appointment_id,
        `${a.p_first} ${a.p_last}`,
        `${a.d_first} ${a.d_last}`,
        a.appointment_datetime,
        a.status,
        `<div style="display:flex; gap:10px; align-items:center;">
            <button onclick='openEditModal("appointments", ${JSON.stringify(a).replace(/'/g, "&#39;")})' class="btn-sm" style="background:#3b82f6;">Edit</button>
            <button onclick="deleteItem('appointments', ${a.appointment_id})" class="btn-sm btn-danger">Delete</button>
            ${a.status !== 'Completed' ? `<button onclick="openVisitModal(${a.appointment_id})" class="btn-sm btn-success">Complete</button>` : ''}
         </div>`
    ]));
}

async function fetchBilling() {
    const res = await fetch('api/billing.php');
    const data = await res.json();
    renderTable(['ID', 'Patient', 'Amount', 'Date', 'Status'], data.map(b => [
        b.bill_id,
        `${b.first_name} ${b.last_name}`,
        `$${b.amount}`,
        b.created_at,
        b.paid_status
    ]));
}

function renderTable(headers, rows) {
    const thead = document.querySelector('#data-table thead');
    const tbody = document.querySelector('#data-table tbody');

    thead.innerHTML = `<tr>${headers.map(h => `<th>${h}</th>`).join('')}</tr>`;
    tbody.innerHTML = rows.map(row => `<tr>${row.map(cell => `<td>${cell}</td>`).join('')}</tr>`).join('');
}

async function deleteItem(type, id) {
    if (!confirm('Are you sure?')) return;
    await fetch(`api/${type}.php?id=${id}`, { method: 'DELETE' });
    loadData();
}

// Modal Logic
function openModal() {
    modal.classList.remove('hidden');
    modalFields.innerHTML = '';

    if (currentView === 'patients') {
        modalTitle.textContent = 'Add Patient';
        modalFields.innerHTML = `
            <div class="input-group"><label>First Name</label><input name="first_name" required></div>
            <div class="input-group"><label>Last Name</label><input name="last_name" required></div>
            <div class="input-group"><label>Phone</label><input name="phone" required></div>
            <div class="input-group"><label>DOB</label><input name="date_of_birth" type="date"></div>
            <div class="input-group"><label>Address</label><input name="address"></div>
        `;
    } else if (currentView === 'doctors') {
        modalTitle.textContent = 'Add Doctor';
        modalFields.innerHTML = `
            <div class="input-group"><label>First Name</label><input name="first_name" required></div>
            <div class="input-group"><label>Last Name</label><input name="last_name" required></div>
            <div class="input-group"><label>Specialization</label><input name="specialization"></div>
            <div class="input-group"><label>Phone</label><input name="phone"></div>
            <div class="input-group"><label>Email</label><input name="email" type="email"></div>
        `;
    } else if (currentView === 'appointments') {
        modalTitle.textContent = 'Schedule Appointment';
        // Need to fetch patients and doctors for select dropdowns
        Promise.all([fetch('api/patients.php').then(r => r.json()), fetch('api/doctors.php').then(r => r.json())])
            .then(([patients, doctors]) => {
                modalFields.innerHTML = `
                <div class="input-group"><label>Patient</label>
                    <select name="patient_id" style="width:100%; padding:0.5rem; margin-bottom:1rem">
                        ${patients.map(p => `<option value="${p.patient_id}">${p.first_name} ${p.last_name}</option>`).join('')}
                    </select>
                </div>
                <div class="input-group"><label>Doctor</label>
                    <select name="doctor_id" style="width:100%; padding:0.5rem; margin-bottom:1rem">
                        ${doctors.map(d => `<option value="${d.doctor_id}">${d.first_name} ${d.last_name}</option>`).join('')}
                    </select>
                </div>
                <div class="input-group"><label>Date Time</label><input name="appointment_datetime" type="datetime-local" required></div>
                <div class="input-group"><label>Reason</label><input name="reason"></div>
            `;
            });
    } else if (currentView === 'billing') {
        alert('Bills are generated automatically from visits.');
        modal.classList.add('hidden');
    }
}

function openVisitModal(apptId) {
    currentView = 'visits'; // temp switch context for form handling or just handle explicitly
    modal.classList.remove('hidden');
    modalTitle.textContent = 'Complete Visit';
    modalFields.innerHTML = `
        <input type="hidden" name="appointment_id" value="${apptId}">
        <div class="input-group"><label>Diagnosis</label><textarea name="diagnosis" style="width:100%" required></textarea></div>
        <div class="input-group"><label>Prescription</label><textarea name="prescription" style="width:100%"></textarea></div>
        <div class="input-group"><label>Notes</label><textarea name="notes" style="width:100%"></textarea></div>
        <div class="input-group"><label>Bill Amount ($)</label><input name="amount" type="number" step="0.01" required></div>
    `;
}

modalForm.addEventListener('submit', async (e) => {
    e.preventDefault();
    const formData = new FormData(modalForm);
    const data = Object.fromEntries(formData.entries());

    let url = `api/${currentView}.php`;
    let method = 'POST';

    // Special handling for visit/billing
    if (data.appointment_id && data.amount) {
        console.log("Using Atomic Transaction API...");
        try {
            const res = await fetch('api/complete_appointment.php', {
                method: 'POST',
                body: JSON.stringify(data),
                headers: { 'Content-Type': 'application/json' }
            });
            const text = await res.text();
            console.log("Response:", text);

            let json;
            try {
                json = JSON.parse(text);
            } catch (e) {
                throw new Error("Server Error: " + text);
            }

            if (json.status === 'error') throw new Error(json.message);

            alert(json.message);
            currentView = 'appointments';
            modal.classList.add('hidden');
            loadData();

        } catch (err) {
            console.error(err);
            alert("Transaction Failed: " + err.message);
        }
        return; // Stop execution here
    } else {
        // Standard CRUD (Create or Update)

        // Check if editing (ID exists) based on view
        if (currentView === 'patients' && data.patient_id) { method = 'PUT'; }
        if (currentView === 'doctors' && data.doctor_id) { method = 'PUT'; }

        // For appointments, looking for the specific edit ID, not just patient_id from dropdown
        if (currentView === 'appointments' && data.appointment_id_edit) {
            method = 'PUT';
            data.appointment_id = data.appointment_id_edit; // Remap back
        }

        await fetch(url, {
            method: method,
            body: JSON.stringify(data),
            headers: { 'Content-Type': 'application/json' }
        });
    }

    modal.classList.add('hidden');
    loadData();
});

function openEditModal(type, data) {
    openModal(); // Setup basics
    modalTitle.textContent = 'Edit ' + type.charAt(0).toUpperCase() + type.slice(1, -1);

    // Auto-fill fields
    setTimeout(() => {
        const inputs = modalFields.querySelectorAll('input, select');
        inputs.forEach(input => {
            const name = input.name;
            if (data[name]) input.value = data[name];
        });

        // Add hidden ID field
        let idName = type.slice(0, -1) + '_id';
        if (type === 'appointments') {
            idName = 'appointment_id_edit';
            if (data.patient_id) document.querySelector('[name="patient_id"]').value = data.patient_id;
            if (data.doctor_id) document.querySelector('[name="doctor_id"]').value = data.doctor_id;
        }

        if (data[idName.replace('_edit', '')]) {
            let hidden = document.createElement('input');
            hidden.type = 'hidden';
            hidden.name = idName;
            hidden.value = data[idName.replace('_edit', '')];
            modalForm.appendChild(hidden);
        }
    }, 100);
}

// Initial Load
loadData();
