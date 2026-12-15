<?php

require_once __DIR__ . '/../conn.php';

$id = $_GET['id'];
$sql = "DELETE FROM employees WHERE id = $id";
if (mysqli_query($conn, $sql)) {
    header("Location: list.php";
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
