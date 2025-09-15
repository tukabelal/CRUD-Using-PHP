
<?php  
include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/conn.php');

if (isset($_POST['btn'])) {
    $name = $_POST['name'];
    $admin = $_POST['admin'];
    
    $errors = [];

    if (empty($name)) {
        $errors['name'] = "Name is required";
    }
    if (empty($admin)) {
        $errors['admin'] = "Admin is required";
    }
   
    if (empty($errors)) {
        $sql = "INSERT INTO department (name, admin)
                VALUES ('$name', '$admin' )";
        $result = $conn->query($sql);

        if ($result) {
            header("Location: list.php");
            exit();
        } else {
            echo "<div class='alert alert-danger'>Something went wrong: " . $conn->error . "</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">
    <title>Add Department</title>
</head>
<body>
<?php  include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/navbar.php');?>
 <div class="container my-5">
  <div class="p-3 bg-white shadow rounded">
    <h4 class="mb-3"> Add Department</h4>
   
   <form action="" method="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Name </label>
    <input type="text" name="name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <?php if (isset($errors['name'])): ?>
    <div class="text-danger mt-1"><?= $errors['name'] ?></div>
    <?php endif?>
  </div>

  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Admin</label>
    <input type="text" name="admin" class="form-control" id="exampleInputPassword1">
    <?php if (isset($errors['admin'])): ?>
    <div class="text-danger mt-1"><?= $errors['admin'] ?></div>    
    <?php endif?>
  </div>

  
  <button type="submit" name="btn" class="btn btn-primary">Submit</button>
</form>
</div>
</div>

<?php  include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/footer.php');
?>

    
</body>
</html>