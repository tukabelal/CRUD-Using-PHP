<?php
$section = 'students';
include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/conn.php');
include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/navbar.php');

$search = $_GET['search'] ?? '';

$sql = "SELECT students.*, doctors.name AS doctors_name 
        FROM students 
        JOIN doctors ON students.doc_id = doctors.id";

if ($search) {
    $sql .= " WHERE students.name LIKE '%$search%' 
              OR students.address LIKE '%$search%' 
              OR students.gender LIKE '%$search%' 
              OR doctors.name LIKE '%$search%'";
}

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Student's List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
  <div class="container my-5">
    <div class="p-3 bg-white shadow rounded">
      <h4 class="mb-3">
        Student's List
        <?php if ($search): ?>
          <span class="text-muted">— Results for "<?= htmlspecialchars($search) ?>"</span>
        <?php endif ?>
      </h4>

<div class="table-responsive">
  <table class="table table-bordered table-striped table-hover">
        <thead class="table-light">
          <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Address</th>
            <th>Age</th>
            <th>Doctor's Name</th>
            <th>Gender</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['address'] ?></td>
                <td><?= $row['age'] ?></td>
                <td><?= $row['doctors_name'] ?></td>
                <td><?= $row['gender'] ?></td>
                <td>
                  <div class='d-flex flex-wrap gap-2'>
                  <a href="../students/edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success me-1">Edit</a>
                  <a href="../students/delete.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure you want to delete this student?');">Delete</a>
                 </div>
                </td>
              </tr>
            <?php endwhile ?>
          <?php else: ?>
            <tr><td colspan="7" class="text-center">No students found.</td></tr>
          <?php endif ?>
        </tbody>
      </table>
    </div>
  </div>

  <?php include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/footer.php'); ?>
  </div>
</body>
</html>