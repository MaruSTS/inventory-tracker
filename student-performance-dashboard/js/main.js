import { students } from './students.js';
import { searchStudents, filterStudentsByBlock, filterStudentsByStatus } from './gradeUtils.js';
import { displayStudents, displaySummary } from './display.js';

const searchInput = document.getElementById('searchInput');
const blockFilter = document.getElementById('blockFilter');
const statusFilter = document.getElementById('statusFilter');
const applyBtn = document.getElementById('applyBtn');
const resetBtn = document.getElementById('resetBtn');

function runFilters() {
    let results = searchStudents(students, searchInput.value);
    results = filterStudentsByBlock(results, blockFilter.value);
    results = filterStudentsByStatus(results, statusFilter.value);
    displayStudents(results);
    displaySummary(results);
}

applyBtn.addEventListener('click', runFilters);
searchInput.addEventListener('input', runFilters);
blockFilter.addEventListener('change', runFilters);
statusFilter.addEventListener('change', runFilters);

resetBtn.addEventListener('click', function () {
    searchInput.value = '';
    blockFilter.value = 'All';
    statusFilter.value = 'All';
    displayStudents(students);
    displaySummary(students);
});

displayStudents(students);
displaySummary(students);