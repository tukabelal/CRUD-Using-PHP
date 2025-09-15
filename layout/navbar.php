

<?php include_once($_SERVER['DOCUMENT_ROOT'] . '/NTI Internship/Session1/conn.php');?>

<body class="bg-secondary">
    <nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="/NTI%20Internship/Session1/index.php">Home</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">  
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Doctors
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/doctor/list.php">List</a></li>
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/doctor/add.php">Add</a></li>
          </ul>
        </li>
      </ul>
       <ul class="navbar-nav me-auto mb-2 mb-lg-0">  
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Students
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/students/list.php">List</a></li>
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/students/add.php">Add</a></li>
          </ul>
        </li>
      </ul>
       <ul class="navbar-nav me-auto mb-2 mb-lg-0">  
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Courses
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/courses/list.php">List</a></li>
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/courses/add.php">Add</a></li>
          </ul>
        </li>
      </ul>
       <ul class="navbar-nav me-auto mb-2 mb-lg-0">  
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Departments
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/department/list.php">List</a></li>
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/department/add.php">Add</a></li>
          </ul>
        </li>
      </ul>
       <ul class="navbar-nav me-auto mb-2 mb-lg-0">  
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Employees
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/employees/list.php">List</a></li>
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/employees/add.php">Add</a></li>
          </ul>
        </li>
      </ul>
       <ul class="navbar-nav me-auto mb-2 mb-lg-0">  
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Admins
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/admins/list.php">List</a></li>
            <li><a class="dropdown-item" href="/NTI%20Internship/Session1/admins/add.php">Add</a></li>
          </ul>
        </li>
      </ul>
      
    <form class="d-flex" method="GET" action="<?= $_SERVER['PHP_SELF'] ?>">
     <input class="form-control me-2" type="search" name="search" placeholder="Search ..." aria-label="Search">
     <button class="btn btn-outline-success" type="submit">Search</button>
    </form>
    </div>
  </div>
</nav>