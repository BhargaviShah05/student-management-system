<?php
session_start();
include 'config.php';

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}

$id = $_GET['id'];
$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$data = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $course = $_POST['course'];
    $dob = $_POST['dob'];

    $stmt = $conn->prepare("UPDATE students SET name=?, email=?, phone=?, course=?, dob=? WHERE id=?");
    $stmt->bind_param("sssssi", $name, $email, $phone, $course, $dob, $id);

    if ($stmt->execute()) {
        header("Location: view_students.php");
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Edit Student</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

    <h2>Edit Student</h2>

    <form method="POST">

        <input type="text" name="name" class="form-control mt-3" value="<?php echo $data['name']; ?>">
        <input type="text" name="email" class="form-control mt-3" value="<?php echo $data['email']; ?>">
        <input type="text" name="phone" class="form-control mt-3" value="<?php echo $data['phone']; ?>">
        <input type="text" name="course" class="form-control mt-3" value="<?php echo $data['course']; ?>">
        <input type="date" name="dob" class="form-control mt-3" value="<?php echo $data['dob']; ?>">

        <button class="btn btn-primary mt-3">Update</button>

    </form>

</body>

</html>