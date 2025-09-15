<?php

include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/conn.php');

$id = $_GET['id'];
$sql = "DELETE FROM doctors WHERE id = $id";
if (mysqli_query($conn, $sql)) {
    header("location: /NTI Internship/Session1/doctor/list.php");
} else {
    echo "Error deleting record: " . mysqli_error($conn);
}