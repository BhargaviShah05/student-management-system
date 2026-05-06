<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $dob = $_POST['dob'];

    $photo = $_FILES['photo']['name'];
    $target = "uploads/" . basename($photo);

    // Move uploaded file
    if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {

        $stmt = $conn->prepare("INSERT INTO students (name,email,phone,course,dob,photo) VALUES (?,?,?,?,?,?)");
        $stmt->bind_param("ssssss", $name, $email, $phone, $course, $dob, $target);

        if ($stmt->execute()) {
            $message = "Student added successfully!";
        } else {
            $message = "Error adding student!";
        }
    } else {
        $message = "Photo upload failed!";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Add Student</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h2>Add Student</h2>

    <form method="POST" enctype="multipart/form-data" onsubmit="return validateForm()">

        <input type="text" id="name" name="name" class="form-control mb-1" placeholder="Name">
        <small id="nameError" class="text-danger"></small>

        <input type="text" id="email" name="email" class="form-control mb-1 mt-3" placeholder="Email">
        <small id="emailError" class="text-danger"></small>

        <input type="text" id="phone" name="phone" class="form-control mb-1 mt-3" placeholder="Phone">
        <small id="phoneError" class="text-danger"></small>

        <input type="text" id="course" name="course" class="form-control mb-3 mt-3" placeholder="Course">

        <input type="date" id="dob" name="dob" class="form-control mb-1">
        <small id="dobError" class="text-danger"></small>

        <input type="file" id="photo" name="photo" class="form-control mb-1 mt-3">
        <small id="photoError" class="text-danger"></small>

        <button type="submit" class="btn btn-success mt-3">Add Student</button>
    </form>

    <p class="mt-3 text-success"><?php echo $message; ?></p>

    <script>
        function validateForm() {

            let valid = true;

            let name = document.getElementById("name").value;
            let nameRegex = /^[A-Za-z ]{3,}$/;

            if (!nameRegex.test(name)) {
                document.getElementById("nameError").innerText = "Enter valid name (min 3 letters)";
                valid = false;
            } else {
                document.getElementById("nameError").innerText = "✔";
            }

            let email = document.getElementById("email").value;
            let emailRegex = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;

            if (!emailRegex.test(email)) {
                document.getElementById("emailError").innerText = "Invalid email";
                valid = false;
            } else {
                document.getElementById("emailError").innerText = "✔";
            }

            let phone = document.getElementById("phone").value;
            let phoneRegex = /^[0-9]{10}$/;

            if (!phoneRegex.test(phone)) {
                document.getElementById("phoneError").innerText = "Enter 10 digit phone";
                valid = false;
            } else {
                document.getElementById("phoneError").innerText = "✔";
            }

            let dob = document.getElementById("dob").value;

            if (new Date(dob) > new Date()) {
                document.getElementById("dobError").innerText = "DOB cannot be future";
                valid = false;
            } else {
                document.getElementById("dobError").innerText = "✔";
            }

            let photo = document.getElementById("photo").value;

            if (!photo.match(/\.(jpg|png)$/)) {
                document.getElementById("photoError").innerText = "Only JPG/PNG allowed";
                valid = false;
            } else {
                document.getElementById("photoError").innerText = "✔";
            }

            return valid;
        }
    </script>

</body>

</html>