<?php
include 'koneksi.php';
header('Content-Type: application/json');

$nim = $_GET['nim'] ?? '';
if(empty($nim)) {
    echo json_encode(['exists' => false]);
    exit;
}

$result = mysqli_query($conn, "SELECT id FROM users WHERE nim = '" . mysqli_real_escape_string($conn, $nim) . "'");
if($result && mysqli_num_rows($result) > 0) {
    echo json_encode(['exists' => true]);
} else {
    echo json_encode(['exists' => false]);
}
?>