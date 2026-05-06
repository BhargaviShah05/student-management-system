<?php
include 'config.php';

$search = $_POST['search'];

$query = "SELECT * FROM students 
          WHERE name LIKE '%$search%' 
          OR email LIKE '%$search%' 
          OR course LIKE '%$search%'";

$result = mysqli_query($conn, $query);

$data = [];

while ($row = mysqli_fetch_assoc($result)) {
    $data[] = $row;
}

echo json_encode($data);
