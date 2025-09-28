<?php include 'db_connect.php'; ?>

<?php
$id = $_GET['id'];
$result = $conn->query("SELECT * FROM students WHERE id=$id");
$row = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];

    $sql = "UPDATE students SET name='$name', email='$email', course='$course' WHERE id=$id";
    if ($conn->query($sql) === TRUE) {
        header("Location: select.php");
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Update Student</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h2>Edit Student</h2>
<form method="post">
  <div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" value="<?php echo $row['name']; ?>" required>
  </div>
  <div class="mb-3">
    <label>Email</label>
    <input type="email" name="email" class="form-control" value="<?php echo $row['email']; ?>" required>
  </div>
  <div class="mb-3">
    <label>Course</label>
    <input type="text" name="course" class="form-control" value="<?php echo $row['course']; ?>" required>
  </div>
  <button type="submit" name="update" class="btn btn-primary">Update</button>
</form>

</body>
</html>
