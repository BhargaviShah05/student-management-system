<?php
include 'config.php';

$result = mysqli_query($conn, "SELECT * FROM students");
$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
