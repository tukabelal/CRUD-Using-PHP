
<?php  
include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/conn.php');

$errors = [];
$name = $address = $age = $gender =  $doc_id= '';

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $name = $_POST['name'];
        $address = $_POST['address'];
        $age = $_POST['age'];
        $gender = $_POST['gender']; 
        $doc_id = $_POST['doc_id'];


        if (empty($name)) $errors['name'] = "Name is required";
        if (empty($address)) $errors['address'] = "Address is required";
        if (empty($age) || !is_numeric($age) ) $errors['age'] = "Age must be number";
        if (empty($gender) || $gender == "Select Gender") $errors['gender'] = "Gender is required";
        if (!is_numeric($doc_id) || $doc_id <= 0) $errors['doc_id'] = "Please select a valid doctor";

        if (empty($errors)) {
            $sql = "UPDATE students SET name='$name', address='$address', age=$age,  gender='$gender' , doc_id=$doc_id WHERE id=$id";
            $result = $conn->query($sql);

            if ($result) {
                header("Location: /NTI Internship/Session1/students/list.php");
                exit();
            } else {
                echo "<div class='alert alert-danger'>Something went wrong: " . $conn->error . "</div>";
            }
        }
    } else {
        $sql = "SELECT * FROM students WHERE id = $id";
        $result = $conn->query($sql);
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            $name = $row['name'];
            $address = $row['address'];
            $age = $row['age'];
            $gender = $row['gender'];
            $doc_id = $row['doc_id'];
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
    <title>Update Studetns</title>
</head>
<body>
<?php  include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/navbar.php');?>
 <div class="container my-5">
  <div class="p-3 bg-white shadow rounded">
    <h4 class="mb-3"> Update Students</h4>
      <?php $doctors = [];
    $doctorQuery = "SELECT id, name FROM doctors";
    $doctorResult = $conn->query($doctorQuery);
    if ($doctorResult && $doctorResult->num_rows > 0) {
        while ($doc = $doctorResult->fetch_assoc()) {
            $doctors[] = $doc;
        }

    }?>
   <form action="" method="post">

  <div class="mb-3">
    <label for="exampleInputEmail1" class="form-label">Name </label>
    <input type="text" name="name" value="<?php echo $name?>" class="form-control" id="exampleInputEmail1" aria-describedby="emailHelp">
    <?php if (isset($errors['name'])): ?>
    <div class="text-danger mt-1"><?= $errors['name'] ?></div>
    <?php endif?>
  </div>

  <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Address</label>
    <input type="text" name="address" value="<?php echo $address?>" class="form-control" id="exampleInputPassword1">
    <?php if (isset($errors['address'])): ?>
    <div class="text-danger mt-1"><?= $errors['address'] ?></div>    
    <?php endif?>
  </div>

   <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Age</label>
     <input type="number" name="age" value="<?php echo $age?>" class="form-control" id="exampleInputPassword1">
      <?php if (isset($errors['age'])): ?>
        <div class="text-danger mt-1"><?= $errors['age'] ?></div>
      <?php endif?>
  </div>  
  
  <div class="mb-3">
     <label for="exampleInputPassword1" class="form-label">Gender</label>
      <select class="form-select" name="gender"  aria-label="Default select example">
        <option selected>Select Gender</option>
       <option value="male" <?= ($gender == 'male') ? 'selected' : '' ?>>Male</option>
       <option value="female" <?= ($gender == 'female') ? 'selected' : '' ?>>Female</option> 
      </select>
      <?php if (isset($errors['gender'])): ?>
       <div class="text-danger mt-1"><?= $errors['gender'] ?></div>    
      <?php endif?>
 </div>

   <div class="mb-3">
    <label for="exampleInputPassword1" class="form-label">Doctor's Name</label>
    <select name="doc_id" class="form-select">
  <option value="">Select Doctor</option>
  <?php foreach ($doctors as $doctor): ?>
    <option value="<?= $doctor['id'] ?>" <?= ($doc_id == $doctor['id']) ? 'selected' : '' ?>>
      <?= $doctor['name'] ?>
    </option>
  <?php endforeach; ?>
</select>
  </div>  
  
  <button type="submit" name="btn" class="btn btn-primary">Submit</button>
</form>
</div>
</div>

<?php  include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/layout/footer.php');?>

    
</body>
</html>