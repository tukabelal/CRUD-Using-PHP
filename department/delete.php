<?php
include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/conn.php');

$id = $_GET['id'];
$sql = "DELETE FROM department WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: /NTI Internship/Session1/department/list.php");
    exit;
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
