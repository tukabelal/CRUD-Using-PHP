<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department's List</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<?php
$section = 'department';

include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/navbar.php');

$search = $_GET['search'] ?? '';
$sql = "SELECT * FROM department";

if ($search) {
    $sql .= " WHERE name LIKE '%$search%' OR admin LIKE '%$search%' ";
}    $result = $conn->query($sql);
?>
<body>
   <div class="container my-5">
  <div class="p-3 bg-white shadow rounded">
    <h4 class="mb-3"> Department's List
      <?php if ($search): ?>
          <span class="text-muted">— Results for "<?= htmlspecialchars($search) ?>"</span>
       <?php endif ?>
    </h4>
<div class="table-responsive">
  <table class="table table-bordered table-striped table-hover">
      <thead class="table-light">
        <tr>
          <th>ID</th>
          <th>Name </th>
          <th>Admin </th>
        </tr>
      </thead>
      <tbody>
        <?php if($result -> num_rows> 0 ){
            while($row = $result -> fetch_assoc()){
               echo "<tr>
                    <td>".$row['id']."</td>
                    <td>".$row['name']."</td>
                    <td>".$row['admin']."</td>
                    <td>
                      <div class='d-flex flex-wrap gap-2'>
                        <a href='../department/edit.php?id=".$row['id']."' class='btn btn-sm btn-success me-1'>Edit</a>
                        <a href='../department/delete.php?id=".$row['id']."' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this course?');\">Delete</a>
                    </div>
                    </td>
                    </tr>";
        }}?>
      </tbody>
    </table>
</div>

<?php include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/footer.php');?>

</body>
</html>


