
<?php  
include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/conn.php');

if (isset($_POST['btn'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $age = $_POST['age'];
    $salary = $_POST['salary'];
    $gender = $_POST['gender'];
    $errors = [];

    if (empty($name)) {
        $errors['name'] = "Name is required";
    }

    if (empty($address)) {
        $errors['address'] = "Address is required";
    }

    if (empty($age)) {
        $errors['age'] = "Age is required";
    } elseif (!is_numeric($age) || $age <= 24) {
        $errors['age'] = "Age must be a number greater than 24";
    }

    if (empty($salary)) {
        $errors['salary'] = "Salary is required";
    } elseif (!is_numeric($salary) || $salary < 0) {
        $errors['salary'] = "Salary must be a positive number";
    }

    if (empty($gender) || $gender == "Select Gender") {
        $errors['gender'] = "Gender is required";
    }

    if (empty($errors)) {
        $sql = "INSERT INTO employees (name, address, age, salary, gender)
                VALUES ('$name', '$address', $age, $salary, '$gender')";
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
    <title>Add Employees</title>
</head>
<body>
<?php  include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/navbar.php');
;?>
 <div class="container my-5">
  <div class="p-3 bg-white shadow rounded">
    <h4 class="mb-3"> Add Employees</h4>
   <form action="" method="post">
  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Name </label>
    <input type="text" name="name" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <?php if (isset($errors['name'])): ?>
    <div class="text-danger mt-1"><?= $errors['name'] ?></div>
    <?php endif?>
  </div>
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Address</label>
    <input type="text" name="address" class="form-control" id="exampleInputPassword1">
    <?php if (isset($errors['address'])): ?>
    <div class="text-danger mt-1"><?= $errors['address'] ?></div>    
    <?php endif?>

  </div>
   <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Age</label>
    <input type="number" name="age" class="form-control" id="exampleInputPassword1">
    <?php if (isset($errors['age'])): ?>
    <div class="text-danger mt-1"><?= $errors['age'] ?></div>
        <?php endif?>


  </div>
   <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Salary</label>
    <input type="text" name="salary" class="form-control" id="exampleInputPassword1">
    <?php if (isset($errors['salary'])): ?>
    <div class="text-danger mt-1"><?= $errors['salary'] ?></div>
        <?php endif?>


  </div> 
  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Gender</label>
    <select class="form-select" name="gender"  aria-label="Default select example">
        <option selected>Select Gender</option>
        <option value="male">Male</option>
        <option value="female">Female</option>
    </select>
    <?php if (isset($errors['gender'])): ?>
    <div class="text-danger mt-1"><?= $errors['gender'] ?></div>
        <?php endif?>


  </div>
  
  <button type="submit" name="btn" class="btn btn-primary">Submit</button>
</form>
</div>
</div>

<?php include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/footer.php');?>

    
</body>
</html>