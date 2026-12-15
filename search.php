<?php
$section = $_GET['section'] ?? '';
$q = $_GET['q'] ?? '';

switch ($section) {
  case 'doctors':
    header("Location: " . "doctor/list.php?search=" . urlencode($q);
    break;
  case 'students':
    header("Location: " . "students/list.php?search=" . urlencode($q);
    break;
  case 'courses':
    header("Location: " . "courses/list.php?search=" . urlencode($q);
    break;
  case 'departments':
    header("Location: " . "department/list.php?search=" . urlencode($q);
    break;
  case 'employees':
    header("Location: " . "employees/list.php?search=" . urlencode($q);
    break;
  case 'admins':
    header("Location: " . "admins/list.php?search=" . urlencode($q);
    break;
  default:
    echo "Unkown Section!";
}
exit;
