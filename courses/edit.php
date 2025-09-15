
<?php  
include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/conn.php');

$errors = [];
$name = $cost = $hours = '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $cost = $_POST['cost'];
        $hours = $_POST['hours'];
        
        if (empty($name)) $errors['name'] = "Name is required";
        if (empty($cost)) $errors['cost'] = "Cost is required";
        if (empty($hours) || !is_numeric($hours) ) $errors['hours'] = "Hours must be number";

        if (empty($errors)) {
            $sql = "UPDATE courses SET name='$name', cost= $cost, hours= $hours WHERE id=$id";
            $result = $conn->query($sql);

            if ($result) {
                header("Location: /NTI Internship/Session1/courses/list.php");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Something went wrong: " . $conn->error . "</div>";
            }
        }
    } else {
        $sql = "SELECT * FROM courses WHERE id = $id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $name = $row['name'];
            $cost = $row['cost'];
            $hours = $row['hours'];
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
    <title>Update Courses</title>
</head>
<body>
<?php  include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/navbar.php');?>
 <div class="container my-5">
  <div class="p-3 bg-white shadow rounded">
    <h4 class="mb-3"> Update Courses</h4>
   <form action="" method="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Name </label>
    <input type="text" name="name" value="<?php echo $name?>" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <?php if (isset($errors['name'])): ?>
    <div class="text-danger mt-1"><?= $errors['name'] ?></div>
    <?php endif?>
  </div>

  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Cost</label>
    <input type="text" name="cost" value="<?php echo $cost?>" class="form-control" id="exampleInputPassword1">
    <?php if (isset($errors['cost'])): ?>
    <div class="text-danger mt-1"><?= $errors['cost'] ?></div>    
    <?php endif?>
  </div>

   <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Hours</label>
     <input type="number" name="hours" value="<?php echo $hours?>" class="form-control" id="exampleInputPassword1">
      <?php if (isset($errors['hours'])): ?>
        <div class="text-danger mt-1"><?= $errors['hours'] ?></div>
      <?php endif?>
   </div>  
  
  <button type="submit" name="btn" class="btn btn-primary">Submit</button>
</form>
</div>
</div>

<?php  include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/footer.php');?>

    
</body>
</html>