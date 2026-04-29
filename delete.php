<?php
include 'db.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: index.php");
    exit();
}

$id = (int) $_GET['id'];

$sql = "DELETE FROM students WHERE id = $id";

if (mysqli_query($conn, $sql)) {
    header("Location: index.php?msg=Student deleted successfully!");
} else {
    header("Location: index.php?msg=Error deleting record: " . mysqli_error($conn));
}

mysqli_close($conn);
exit();
?>
