<?php
include 'db_connect.php';

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])) {
    $age = $_POST['age'];
    $email = $_POST['email'];

    $sql = "UPDATE students SET age='$age', email='$email' WHERE id=$id";

    if(mysqli_query($conn, $sql)) {
        echo "Record Updated!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
</head>
<body>

<h2>Update Student</h2>

<form method="POST">
    Name: <input type="text" value="<?php echo $row['name']; ?>" disabled><br><br>
    Age: <input type="number" name="age" value="<?php echo $row['age']; ?>"><br><br>
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

    <input type="submit" name="update" value="Update">
</form>

<br>
<a href="display.php">Back</a>

</body>
</html>