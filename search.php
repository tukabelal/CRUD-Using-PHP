<?php
$section = $_GET['section'] ?? '';
$q = $_GET['q'] ?? '';

switch ($section) {
  case 'doctors':
    header("Location: /NTI Internship/Session1/doctor/list.php?search=$q");
    break;
  case 'students':
    header("Location: /NTI Internship/Session1/students/list.php?search=$q");
    break;
  case 'courses':
    header("Location: /NTI Internship/Session1/courses/list.php?search=$q");
    break;
  case 'departments':
    header("Location: /NTI Internship/Session1/department/list.php?search=$q");
    break;
  case 'employees':
    header("Location: /NTI Internship/Session1/employees/list.php?search=$q");
    break;
  case 'admins':
    header("Location: /NTI Internship/Session1/admins/list.php?search=$q");
    break;
  default:
    echo "Unkown Section!";
}
exit;