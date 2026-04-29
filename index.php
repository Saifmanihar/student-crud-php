<?php
include 'db.php';

$result = mysqli_query($conn, "SELECT * FROM students ORDER BY id DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Student Management System</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f0f0f0; }
        h2 { color: #333; }
        table { width: 100%; border-collapse: collapse; background-color: white; }
        table, th, td { border: 1px solid #999; }
        th { background-color: #4CAF50; color: white; padding: 8px; }
        td { padding: 8px; text-align: left; }
        tr:hover { background-color: #f5f5f5; }
        a { color: blue; }
        .btn { padding: 5px 10px; text-decoration: none; border-radius: 3px; }
        .btn-edit { background-color: orange; color: white; }
        .btn-delete { background-color: red; color: white; }
        .btn-add { background-color: green; color: white; padding: 8px 15px; }
        .msg { color: green; font-weight: bold; }
    </style>
</head>
<body>

<h2>Student Management System</h2>
<hr>

<?php if (isset($_GET['msg'])) { ?>
    <p class="msg"><?php echo $_GET['msg']; ?></p>
<?php } ?>

<p><a href="add.php" class="btn btn-add">+ Add New Student</a></p>

<table>
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Email</th>
        <th>Phone</th>
        <th>Course</th>
        <th>Added On</th>
        <th>Action</th>
    </tr>

    <?php
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
    ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['email']; ?></td>
        <td><?php echo $row['phone']; ?></td>
        <td><?php echo $row['course']; ?></td>
        <td><?php echo $row['created_at']; ?></td>
        <td>
            <a href="edit.php?id=<?php echo $row['id']; ?>" class="btn btn-edit">Edit</a>
            &nbsp;
            <a href="delete.php?id=<?php echo $row['id']; ?>" class="btn btn-delete"
               onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
        </td>
    </tr>
    <?php
        }
    } else {
        echo "<tr><td colspan='7' style='text-align:center;'>No records found.</td></tr>";
    }
    ?>
</table>

<br>
<p>Total Records: <?php echo mysqli_num_rows($result); ?></p>

</body>
</html>

<?php mysqli_close($conn); ?>
