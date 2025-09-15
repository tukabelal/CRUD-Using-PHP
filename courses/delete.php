<?php
include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/conn.php');

$id = $_GET['id'];
$sql = "DELETE FROM courses WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: /NTI Internship/Session1/courses/list.php");
    exit;
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}
