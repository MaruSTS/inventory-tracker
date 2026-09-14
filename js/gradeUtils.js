export function calculateFinalGrade(student) {
    return student.quiz * 0.25 + student.lab * 0.35 + student.exam * 0.40;
}

export function getAcademicStatus(grade) {
    if (grade >= 90) return "Excellent";
    else if (grade >= 75) return "Passed";
    else if (grade >= 70) return "Needs Improvement";
    else return "Failed";
}

export function getPerformanceRemark(grade) {
    switch (true) {
        case grade >= 90: return "Outstanding";
        case grade >= 85: return "Very Good";
        case grade >= 80: return "Good";
        case grade >= 75: return "Satisfactory";
        default: return "Unsatisfactory";
    }
}

export function searchStudents(students, query) {
    if (!query) return students;
    const q = query.toLowerCase();
    return students.filter(s => s.name.toLowerCase().includes(q));
}

export function filterStudentsByBlock(students, block) {
    if (block === "All") return students;
    return students.filter(s => s.block === block);
}

export function filterStudentsByStatus(students, status) {
    if (status === "All") return students;
    return students.filter(s => getAcademicStatus(calculateFinalGrade(s)) === status);
}

export function calculateClassAverage(students) {
    if (students.length === 0) return 0;
    let total = 0;
    for (let s of students) {
        total += calculateFinalGrade(s);
    }
    return total / students.length;
}

export function countPassingStudents(students) {
    let count = 0;
    for (let s of students) {
        if (calculateFinalGrade(s) >= 75) count++;
    }
    return count;
}

export function getTopStudent(students) {
    if (students.length === 0) return null;
    let top = students[0];
    let topGrade = calculateFinalGrade(top);
    for (let i = 1; i < students.length; i++) {
        const g = calculateFinalGrade(students[i]);
        if (g > topGrade) {
            top = students[i];
            topGrade = g;
        }
    }
    return top;
}