<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>View Students</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        th {
            cursor: pointer;
        }
    </style>
</head>

<body class="container mt-5">

    <h2>Student List</h2>

    <!-- 🔍 Search -->
    <input type="text" id="search" class="form-control mt-3" placeholder="Search students...">

    <table class="table table-bordered mt-3">
        <thead>
            <tr>
                <th>S.No</th>
                <th>Photo</th>
                <th onclick="sortByName()">Name ⬍</th>
                <th>Email</th>
                <th>Phone</th>
                <th onclick="sortByCourse()">Course ⬍</th>
                <th>DOB</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody id="studentTable"></tbody>
    </table>

    <!-- 🧩 Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">

                <div class="modal-header">
                    <h5 class="modal-title">Confirm Delete</h5>
                </div>

                <div class="modal-body">
                    Are you sure you want to delete this student?
                </div>

                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-danger" onclick="deleteStudent()">Delete</button>
                </div>

            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        let studentData = [];
        let deleteId = null;

        $(document).ready(function() {
            loadStudents();
        });

        // 🔄 Load Students
        function loadStudents() {
            $.ajax({
                url: "fetch_students.php",
                method: "GET",
                success: function(data) {
                    let students = JSON.parse(data);
                    renderTable(students);
                }
            });
        }

        // 📊 Render Table
        function renderTable(students) {
            studentData = students;

            let rows = "";

            students.forEach((s, index) => {
                rows += `
        <tr id="row${s.id}">
            <td>${index + 1}</td>
            <td><img src="${s.photo}" width="50"></td>
            <td>${s.name}</td>
            <td>${s.email}</td>
            <td>${s.phone}</td>
            <td>${s.course}</td>
            <td>${s.dob}</td>
            <td>
                <a href="edit_student.php?id=${s.id}" class="btn btn-warning btn-sm">Edit</a>
                <button class="btn btn-danger btn-sm" onclick="confirmDelete(${s.id})">Delete</button>
            </td>
        </tr>`;
            });

            $("#studentTable").hide().html(rows).fadeIn();
        }

        // 🧩 Show Modal
        function confirmDelete(id) {
            deleteId = id;
            let modal = new bootstrap.Modal(document.getElementById('deleteModal'));
            modal.show();
        }

        // ❌ Delete Student
        function deleteStudent() {
            $.post("delete_student.php", {
                id: deleteId
            }, function() {
                $("#row" + deleteId).fadeOut();

                let modal = bootstrap.Modal.getInstance(document.getElementById('deleteModal'));
                modal.hide();
            });
        }

        // 🔍 Live Search
        $("#search").keyup(function() {
            let value = $(this).val();

            $.post("search_students.php", {
                search: value
            }, function(data) {
                let students = JSON.parse(data);
                renderTable(students);
            });
        });

        // 🔃 Sort by Name
        function sortByName() {
            studentData.sort((a, b) => a.name.localeCompare(b.name));
            renderTable(studentData);
        }

        // 🔃 Sort by Course
        function sortByCourse() {
            studentData.sort((a, b) => a.course.localeCompare(b.course));
            renderTable(studentData);
        }
    </script>

</body>

</html>