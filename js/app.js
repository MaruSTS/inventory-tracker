const profileCard = document.getElementById('profileCard');
const profileName = document.getElementById('profileName');
const profileProgram = document.getElementById('profileProgram');
const profileYear = document.getElementById('profileYear');
const profileStatus = document.getElementById('profileStatus');
const detailsPanel = document.getElementById('detailsPanel');
const studentIdDisplay = document.getElementById('studentIdDisplay');

const nameInput = document.getElementById('nameInput');
const programSelect = document.getElementById('programSelect');
const yearSelect = document.getElementById('yearSelect');
const statusSelect = document.getElementById('statusSelect');
const updateBtn = document.getElementById('updateBtn');
const toggleDetailsBtn = document.getElementById('toggleDetailsBtn');
const toggleThemeBtn = document.getElementById('toggleThemeBtn');
const resetBtn = document.getElementById('resetBtn');
const formMessage = document.getElementById('formMessage');

const initialState = {
    name: 'Maria Santos',
    program: 'BS Information Technology',
    year: '3rd Year',
    status: 'active',
    studentId: '2026-001',
    detailsHidden: false,
    darkTheme: false
};

function isValidStudentName(name) {
    const trimmed = name.trim();
    return trimmed.length >= 2;
}

function formatStudentStatus(status) {
    return status === 'active' ? 'Active' : 'Inactive';
}

function setStatus(status) {
    profileStatus.textContent = formatStudentStatus(status);
    profileCard.dataset.status = status;
    profileCard.classList.remove('active', 'inactive');
    profileCard.classList.add(status);
}

function toggleDetails() {
    detailsPanel.classList.toggle('hidden');
}

function toggleTheme() {
    document.body.classList.toggle('dark-theme');
}

function updateProfile() {
    formMessage.textContent = '';

    const name = nameInput.value;
    const program = programSelect.value;
    const year = yearSelect.value;
    const status = statusSelect.value;

    if (!isValidStudentName(name)) {
        formMessage.textContent = 'Student name is required';
        return;
    }

    profileName.textContent = name.trim();
    profileProgram.textContent = program;
    profileYear.textContent = year;
    setStatus(status);
}

function resetProfile() {
    profileName.textContent = initialState.name;
    profileProgram.textContent = initialState.program;
    profileYear.textContent = initialState.year;
    setStatus(initialState.status);

    nameInput.value = '';
    programSelect.value = initialState.program;
    yearSelect.value = initialState.year;
    statusSelect.value = initialState.status;

    formMessage.textContent = '';
    if (detailsPanel.classList.contains('hidden')) detailsPanel.classList.remove('hidden');
    if (document.body.classList.contains('dark-theme')) document.body.classList.remove('dark-theme');
}

updateBtn.addEventListener('click', updateProfile);
toggleDetailsBtn.addEventListener('click', toggleDetails);
toggleThemeBtn.addEventListener('click', toggleTheme);
resetBtn.addEventListener('click', resetProfile);
