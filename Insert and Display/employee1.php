<?php
// employee.php
ini_set('display_errors','1'); ini_set('display_startup_errors','1'); error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['USERNAME'])) {
    header('Location: login.php');
    exit();
}

// DB connection
$con = mysqli_connect("localhost","root","","employee");
if (!$con) die("DB Connection Failed: " . mysqli_connect_error());

// LOGOUT
if (isset($_POST['btnLogout'])) {
    session_unset();
    session_destroy();
    header('Location: login.php');
    exit();
}

// ADD employee (POST)
$errors = [];
if (isset($_POST['btnSubmit'])) {
    $name = trim($_POST['txtName'] ?? '');
    $salary = trim($_POST['txtSalary'] ?? '');

    if ($name === '') $errors[] = "Name is required.";
    if ($salary === '' || !is_numeric($salary)) $errors[] = "Salary must be a number.";

    if (empty($errors)) {
        $salary_val = floatval($salary);
        $stmt = mysqli_prepare($con, "INSERT INTO EMP (name, salary) VALUES (?, ?)");
        mysqli_stmt_bind_param($stmt, "sd", $name, $salary_val);
        if (!mysqli_stmt_execute($stmt)) {
            $errors[] = "Insert failed: " . mysqli_error($con);
        }
        mysqli_stmt_close($stmt);
        if (empty($errors)) {
            header('Location: ' . $_SERVER['PHP_SELF']);
            exit();
        }
    }
}

// DELETE (GET ?del=ID)
if (isset($_GET['del']) && is_numeric($_GET['del'])) {
    $del = intval($_GET['del']);
    $stmt = mysqli_prepare($con, "DELETE FROM EMP WHERE id = ?");
    mysqli_stmt_bind_param($stmt, "i", $del);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit();
}

// Fetch list
$result = mysqli_query($con, "SELECT * FROM EMP ORDER BY id");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Employee List</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h1>Employee List</h1>
    <form method="post" style="margin:0;">
      <span class="me-2">Logged in as: <strong><?php echo htmlspecialchars($_SESSION['USERNAME']); ?></strong></span>
      <button name="btnLogout" class="btn btn-sm btn-danger">Logout</button>
    </form>
  </div>

  <?php if (!empty($errors)): ?>
    <div class="alert alert-danger"><?php echo implode('<br>', array_map('htmlspecialchars',$errors)); ?></div>
  <?php endif; ?>

  <table class="table table-striped table-hover">
    <thead class="table-success">
      <tr>
        <th>ID</th><th>Name</th><th>Salary</th><th>Edit</th><th>Delete</th>
      </tr>
    </thead>
    <tbody>
      <?php while ($row = mysqli_fetch_assoc($result)): ?>
        <tr>
          <td><?php echo htmlspecialchars($row['id']); ?></td>
          <td><?php echo htmlspecialchars($row['name']); ?></td>
          <td><?php echo number_format($row['salary'],2); ?></td>
          <td>
            <a href="updateemp.php?id=<?php echo urlencode($row['id']); ?>" class="btn btn-outline-primary btn-sm">Edit</a>
          </td>
          <td>
            <a href="employee1.php?del=<?php echo urlencode($row['id']); ?>"
               class="btn btn-outline-danger btn-sm"
               onclick="return confirm('Delete this record?');">Delete</a>
          </td>
        </tr>
      <?php endwhile; mysqli_free_result($result); ?>
    </tbody>
  </table>

  <div class="card w-50 mt-4">
    <div class="card-header"><strong>Add New Employee</strong></div>
    <div class="card-body">
      <form method="post">
        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" name="txtName" class="form-control" required>
        </div> <div class="mb-3">
          <label class="form-label">Salary</label>
          <input type="number" step="0.01" name="txtSalary" class="form-control" required>
        </div>
        <button name="btnSubmit" class="btn btn-primary">Submit</button>
      </form></div></div></div></body></html>
<?php mysqli_close($con); ?>


