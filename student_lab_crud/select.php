<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>View Students</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
</head>
<body class="container mt-5">

<h2>Student List</h2>
<table class="table table-bordered">
  <tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Course</th>
    <th>Actions</th>
  </tr>
  <?php
  $result = $conn->query("SELECT * FROM students");
  while ($row = $result->fetch_assoc()) {
    echo "<tr>
      <td>".$row['id']."</td>
      <td>".$row['name']."</td>
      <td>".$row['email']."</td>
      <td>".$row['course']."</td>
      <td>
        <a href='update.php?id=".$row['id']."' class='btn btn-warning btn-sm'>Edit</a>
        <a href='delete.php?id=".$row['id']."' class='btn btn-danger btn-sm'>Delete</a>
      </td>
    </tr>";
  }
  ?>
</table>

</body>
</html>
