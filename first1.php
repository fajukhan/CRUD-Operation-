<?php
include 'firstconection.php';

// ✅ Step 1: Initialize $edit early (to avoid undefined warning)
$edit = null;

// ✅ Step 2: EDIT FETCH — agar edit button click hua ho
if (isset($_GET['edit'])) {
    $iduplat = $_GET['edit'];
    $res = mysqli_query($Pik, "SELECT * FROM empltab WHERE id=$iduplat");
    $edit = mysqli_fetch_assoc($res);
}

// ✅ Step 3: INSERT
if (isset($_POST['add'])) {
    $name = $_POST['name'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];
    $join_date = $_POST['join_date'];

    $insertquery = "INSERT INTO empltab (name, position, salary, join_date)
                    VALUES ('$name', '$position', '$salary', '$join_date')";
    $result = mysqli_query($Pik, $insertquery);

    if ($result) {
        echo "<script>alert('✅ Data Inserted Successfully');</script>";
    } else {
        echo "<script>alert('❌ Data Not Inserted');</script>";
    }

}

// ✅ Step 4: UPDATE
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $position = $_POST['position'];
    $salary = $_POST['salary'];
    $join_date = $_POST['join_date'];

    $updateQuery = "UPDATE empltab SET 
                    name='$name',
                    position='$position',
                    salary='$salary',
                    join_date='$join_date'
                    WHERE id=$id";
    mysqli_query($Pik, $updateQuery);

    header("Location: first1.php");
    exit();
}

// ✅ Step 5: DELETE (optional)
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($Pik, "DELETE FROM empltab WHERE id=$id");
    header("Location: first1.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'firstlink.php'; ?>
    <link rel="stylesheet" href="firststyle.css" />
    <title>Employee CRUD</title>
</head>
<body>

<div class="container mt-5">
  <h3 class="text-center mb-4">Employee Management (CRUD)</h3>

  <!-- FORM -->
  <form method="POST" class="card p-4 shadow-sm">
    <input type="hidden" name="id" value="<?= $edit['id'] ?? '' ?>">

    <div class="mb-3">
      <input type="text" name="name" class="form-control" placeholder="Name"
             required value="<?= $edit['name'] ?? '' ?>">
    </div>
    <div class="mb-3">
      <input type="text" name="position" class="form-control" placeholder="Position"
             required value="<?= $edit['position'] ?? '' ?>">
    </div>
    <div class="mb-3">
      <input type="number" name="salary" class="form-control" placeholder="Salary"
             required value="<?= $edit['salary'] ?? '' ?>">
    </div>
    <div class="mb-3">
      <input type="date" name="join_date" class="form-control"
             required value="<?= $edit['join_date'] ?? '' ?>">
    </div>

    <?php if ($edit): ?>
      <button type="submit" name="update" class="btn btn-success">Update</button>
      <a href="first1.php" class="btn btn-secondary">Cancel</a>
    <?php else: ?>
      <button type="submit" name="add" class="btn btn-primary">Add</button>
    <?php endif; ?>
  </form>

  <!-- TABLE -->
  <table class="table table-bordered table-striped mt-4">
    <thead class="table-dark">
      <tr>
        <th>ID</th><th>Name</th><th>Position</th><th>Salary</th><th>Join Date</th><th>Action</th>
      </tr>
    </thead>
    <tbody>
        <?php
        $selectquery = "SELECT * FROM empltab";
        $query = mysqli_query($Pik, $selectquery);
        while ($row = mysqli_fetch_assoc($query)):
        ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= $row['name'] ?></td>
          <td><?= $row['position'] ?></td>
          <td><?= $row['salary'] ?></td>
          <td><?= $row['join_date'] ?></td>
          <td>
            <a href="?edit=<?= $row['id'] ?>" class="btn btn-sm btn-warning">Edit</a>
            <a href="?delete=<?= $row['id'] ?>" class="btn btn-sm btn-danger"
               onclick="return confirm('Are you sure?')">Delete</a>
          </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
  </table>
</div>

</body>
</html>
