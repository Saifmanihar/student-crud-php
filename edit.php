<?php
include 'db.php';

$error = "";

// Check if ID is passed
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];

// Fetch existing record
$sql = "SELECT * FROM students WHERE id = $id";
$result = mysqli_query($conn, $sql);

if (mysqli_num_rows($result) == 0) {
    header("Location: index.php?msg=Record not found!");
    exit();
}

$student = mysqli_fetch_assoc($result);

// Handle form submit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $phone  = mysqli_real_escape_string($conn, $_POST['phone']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);

    if (empty($name) || empty($email)) {
        $error = "Name and Email are required fields!";
    } else {
        $update_sql = "UPDATE students SET name='$name', email='$email', phone='$phone', course='$course' WHERE id=$id";

        if (mysqli_query($conn, $update_sql)) {
            header("Location: index.php?msg=Student updated successfully!");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }

    // Update student array so form shows new values
    $student['name']   = $_POST['name'];
    $student['email']  = $_POST['email'];
    $student['phone']  = $_POST['phone'];
    $student['course'] = $_POST['course'];
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Student</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f0f0f0; }
        h2 { color: #333; }
        form { background-color: white; padding: 20px; width: 400px; border: 1px solid #ccc; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], input[type="email"] {
            width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box;
        }
        input[type="submit"] { margin-top: 15px; padding: 8px 20px; background-color: orange; color: white; border: none; cursor: pointer; }
        input[type="submit"]:hover { background-color: darkorange; }
        .error { color: red; font-weight: bold; }
        a { color: blue; }
    </style>
</head>
<body>

<h2>Edit Student Details</h2>
<hr>

<p><a href="index.php">&lt;&lt; Back to List</a></p>

<?php if ($error != "") { ?>
    <p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST" action="edit.php?id=<?php echo $id; ?>">
    <label>Name: *</label>
    <input type="text" name="name" value="<?php echo $student['name']; ?>">

    <label>Email: *</label>
    <input type="email" name="email" value="<?php echo $student['email']; ?>">

    <label>Phone:</label>
    <input type="text" name="phone" value="<?php echo $student['phone']; ?>">

    <label>Course:</label>
    <input type="text" name="course" value="<?php echo $student['course']; ?>">

    <br>
    <input type="submit" value="Update Student">
</form>

</body>
</html>

<?php mysqli_close($conn); ?>
