<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
include 'config.php';

// Get total students
$result = mysqli_query($conn, "SELECT COUNT(*) as total FROM students");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- 🔝 Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">Student Record System</a>

            <div class="d-flex">
                <span class="text-white me-3">
                    Welcome, <?php echo $_SESSION['admin']; ?>
                </span>
                <a href="logout.php" class="btn btn-danger">Logout</a>
            </div>
        </div>
    </nav>

    <!-- 📊 Main Content -->
    <main class="container mt-5">

        <div class="row">
            <div class="col-md-4">
                <div class="card shadow text-center p-4">
                    <h5>Total Students</h5>
                    <h2><?php echo $data['total']; ?></h2>
                </div>
            </div>
        </div>

    </main>

    <!-- Footer -->
    <footer class="text-center mt-5 mb-3">
        <p>© Student System</p>
    </footer>

</body>

</html>