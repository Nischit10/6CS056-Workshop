@extends('layouts.app')
@section('title', 'Students')
@section('content')
<h1>Students</h1>
<a href="{{ route('students.create') }}">Create Student</a>
<div>
    <label for="student-search">Search Students</label>
    <input type="search" id="student-search" placeholder="Search students...">
</div>
<table border="1" cellpadding="8">
    <thead><tr><th>ID</th><th>Name</th><th>Email</th><th>Phone</th><th>Actions</th></tr></thead>
    <tbody id="student-table-body"></tbody>
</table>
<div id="student-pagination">
    <button type="button" id="student-previous" disabled>Previous</button>
    <span id="student-page">Page 1</span>
    <button type="button" id="student-next" disabled>Next</button>
</div>
<script>
let currentStudentPage = 1;
let lastStudentPage = 1;
let studentController = null;
let studentSearchTimeout;

async function loadStudents(page = 1) {
    const params = new URLSearchParams({
        search: document.querySelector('#student-search').value,
        page,
    });
    const url = `{{ route('students.data') }}?${params}`;

    if (studentController) {
        studentController.abort();
    }
    studentController = new AbortController();

    try {
        const response = await fetch(url, { signal: studentController.signal });
        if (!response.ok) {
            throw new Error(`Unable to load students (${response.status})`);
        }
        const data = await response.json();
        document.querySelector('#student-table-body').innerHTML = renderStudents(data);
        currentStudentPage = data.current_page;
        lastStudentPage = data.last_page;
        updateStudentPagination(currentStudentPage, lastStudentPage);
    } catch (error) {
        if (error.name === 'AbortError') {
            return;
        }
        document.querySelector('#student-table-body').innerHTML =
            '<tr><td colspan="5">Unable to load students.</td></tr>';
    }
}

function renderStudents(data) {
    if (data.students.length === 0) {
        return '<tr><td colspan="5">No students found.</td></tr>';
    }

    return data.students.map(student => `
        <tr>
            <td>${student.id}</td>
            <td>${student.name}</td>
            <td>${student.email}</td>
            <td>${student.phone}</td>
            <td>
                <a href="/students/${student.id}">View</a>
                <a href="/students/${student.id}/edit">Edit</a>
            </td>
        </tr>`).join('');
}

function updateStudentPagination(currentPage, lastPage) {
    document.querySelector('#student-previous').disabled = currentPage === 1;
    document.querySelector('#student-next').disabled = currentPage === lastPage;
    document.querySelector('#student-page').textContent = `Page ${currentPage}`;
}

document.addEventListener('DOMContentLoaded', () => loadStudents(1));

document.querySelector('#student-next').addEventListener('click', () => {
    if (currentStudentPage < lastStudentPage) {
        loadStudents(currentStudentPage + 1);
    }
});

document.querySelector('#student-previous').addEventListener('click', () => {
    if (currentStudentPage > 1) {
        loadStudents(currentStudentPage - 1);
    }
});

document.querySelector('#student-search').addEventListener('input', function () {
    clearTimeout(studentSearchTimeout);
    studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
});
</script>
@endsection
