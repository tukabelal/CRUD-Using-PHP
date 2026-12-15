<?php
require_once __DIR__ . '/../conn.php';

$id = $_GET['id'];
$sql = "DELETE FROM department WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: list.php";
    exit;
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
