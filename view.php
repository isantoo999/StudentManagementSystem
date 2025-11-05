<?php
include("db.php");
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
  <title>View Students</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <div class="form-card">
    <h2>Student List</h2>
    <table border="1" cellpadding="10" cellspacing="0">
      <tr>
        <th>ID</th><th>Name</th><th>Email</th><th>Course</th><th>Date</th>
      </tr>
      <?php while ($row = mysqli_fetch_assoc($result)) { ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['name'] ?></td>
          <td><?= $row['email'] ?></td>
          <td><?= $row['course'] ?></td>
          <td><?= $row['created_at'] ?></td>
        </tr>
      <?php } ?>
    </table>
    <a href="index.php" class="glow-btn">Add Another</a>
  </div>
</body>
</html>
