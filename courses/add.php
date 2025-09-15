
<?php  
include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/conn.php');

if (isset($_POST['btn'])) {
    $name = $_POST['name'];
    $cost = $_POST['cost'];
    $hours = $_POST['hours'];
    
    $errors = [];

    if (empty($name)) {
        $errors['name'] = "Name is required";
    }
    if (empty($cost)) {
        $errors['cost'] = "Cost is required";
    }
    if (empty($hours)) {
        $errors['hours'] = "Hours is required";
    } elseif (!is_numeric($hours) || $hours <= 0) {
        $errors['hours'] = "Hours must be a positive number";
    }
   
    if (empty($errors)) {
        $sql = "INSERT INTO courses (name, cost, hours)
                VALUES ('$name', $cost, $hours )";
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
    <title>Add Course</title>
</head>
<body>
<?php  include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/navbar.php');?>
 <div class="container my-5">
  <div class="p-3 bg-white shadow rounded">
    <h4 class="mb-3"> Add Courses</h4>
   
   <form action="" method="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Name </label>
    <input type="text" name="name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <?php if (isset($errors['name'])): ?>
    <div class="text-danger mt-1"><?= $errors['name'] ?></div>
    <?php endif?>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Cost</label>
    <input type="text" name="cost" class="form-control" id="exampleInputPassword1">
    <?php if (isset($errors['cost'])): ?>
    <div class="text-danger mt-1"><?= $errors['cost'] ?></div>    
    <?php endif?>

  </div>
   <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Hours</label>
    <input type="number" name="hours" class="form-control" id="exampleInputPassword1">
    <?php if (isset($errors['hours'])): ?>
    <div class="text-danger mt-1"><?= $errors['hours'] ?></div>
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