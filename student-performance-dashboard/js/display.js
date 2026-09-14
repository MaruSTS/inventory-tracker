import { calculateFinalGrade, getAcademicStatus, getPerformanceRemark, calculateClassAverage, countPassingStudents, getTopStudent } from './gradeUtils.js';

const studentList = document.getElementById('studentList');
const messageArea = document.getElementById('messageArea');
const displayedCountEl = document.getElementById('displayedCount');
const classAverageEl = document.getElementById('classAverage');
const passingCountEl = document.getElementById('passingCount');
const topStudentEl = document.getElementById('topStudent');

export function displayStudents(list) {
    studentList.innerHTML = '';
    messageArea.textContent = '';

    if (list.length === 0) {
        messageArea.textContent = "No students found";
        return;
    }

    for (const s of list) {
        const { name, block, quiz, lab, exam } = s;
        const final = calculateFinalGrade(s);
        const status = getAcademicStatus(final);
        const remark = getPerformanceRemark(final);

        const card = document.createElement('article');
        card.className = 'student-card';
        card.innerHTML = `
            <h3>${name}</h3>
            <p>Block: ${block}</p>
            <p>Quiz: ${quiz}</p>
            <p>Lab: ${lab}</p>
            <p>Exam: ${exam}</p>
            <p>Final Grade: ${final.toFixed(2)}</p>
            <p>Status: ${status}</p>
            <p>Remark: ${remark}</p>
        `;
        studentList.appendChild(card);
    }
}

export function displaySummary(list) {
    displayedCountEl.textContent = list.length;

    if (list.length === 0) {
        classAverageEl.textContent = "0.00";
        passingCountEl.textContent = "0";
        topStudentEl.textContent = "";
        return;
    }

    const avg = calculateClassAverage(list);
    classAverageEl.textContent = avg.toFixed(2);
    passingCountEl.textContent = countPassingStudents(list);

    const top = getTopStudent(list);
    if (top) {
        topStudentEl.textContent = `${top.name} (${calculateFinalGrade(top).toFixed(2)})`;
    }
}

export function displayMessage(text) {
    messageArea.textContent = text;
}