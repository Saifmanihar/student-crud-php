<?php
include 'db.php';

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name   = mysqli_real_escape_string($conn, $_POST['name']);
    $email  = mysqli_real_escape_string($conn, $_POST['email']);
    $phone  = mysqli_real_escape_string($conn, $_POST['phone']);
    $course = mysqli_real_escape_string($conn, $_POST['course']);

    if (empty($name) || empty($email)) {
        $error = "Name and Email are required fields!";
    } else {
        $sql = "INSERT INTO students (name, email, phone, course) VALUES ('$name', '$email', '$phone', '$course')";

        if (mysqli_query($conn, $sql)) {
            header("Location: index.php?msg=Student added successfully!");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Student</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background-color: #f0f0f0; }
        h2 { color: #333; }
        form { background-color: white; padding: 20px; width: 400px; border: 1px solid #ccc; }
        label { display: block; margin-top: 10px; font-weight: bold; }
        input[type="text"], input[type="email"] {
            width: 100%; padding: 6px; margin-top: 4px; box-sizing: border-box;
        }
        input[type="submit"] { margin-top: 15px; padding: 8px 20px; background-color: green; color: white; border: none; cursor: pointer; }
        input[type="submit"]:hover { background-color: darkgreen; }
        .error { color: red; font-weight: bold; }
        a { color: blue; }
    </style>
</head>
<body>

<h2>Add New Student</h2>
<hr>

<p><a href="index.php">&lt;&lt; Back to List</a></p>

<?php if ($error != "") { ?>
    <p class="error"><?php echo $error; ?></p>
<?php } ?>

<form method="POST" action="add.php">
    <label>Name: *</label>
    <input type="text" name="name" placeholder="Enter student name" value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>">

    <label>Email: *</label>
    <input type="email" name="email" placeholder="Enter email address" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>">

    <label>Phone:</label>
    <input type="text" name="phone" placeholder="Enter phone number" value="<?php echo isset($_POST['phone']) ? $_POST['phone'] : ''; ?>">

    <label>Course:</label>
    <input type="text" name="course" placeholder="e.g. B.Tech, BCA, MCA" value="<?php echo isset($_POST['course']) ? $_POST['course'] : ''; ?>">

    <br>
    <input type="submit" value="Add Student">
</form>

</body>
</html>

<?php mysqli_close($conn); ?>
