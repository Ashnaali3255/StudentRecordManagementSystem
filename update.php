<?php
include 'db_connect.php';

$message = "";
$type = "";

$id = $_GET['id'];

$result = mysqli_query($conn, "SELECT * FROM students WHERE id=$id");
$row = mysqli_fetch_assoc($result);

if(isset($_POST['update'])) {
    $age = $_POST['age'];
    $email = $_POST['email'];

    $sql = "UPDATE students SET age='$age', email='$email' WHERE id=$id";

    if(mysqli_query($conn, $sql)) {
        $message = "Record Updated Successfully!";
        $type = "success";
    } else {
        $message = "Error: " . mysqli_error($conn);
        $type = "error";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Update Student</title>
    <link rel="stylesheet" href="update_style.css">
</head>
<body>

<h2>Update Student</h2>

<form method="POST">
    Name: <input type="text" value="<?php echo $row['name']; ?>" disabled><br><br>
    
    Age: <input type="number" name="age" value="<?php echo $row['age']; ?>"><br><br>
    
    Email: <input type="email" name="email" value="<?php echo $row['email']; ?>"><br><br>

    <input type="submit" name="update" value="Update">
</form>

<!-- Message Display -->
<?php if($message != "") { ?>
    <div class="message <?php echo $type; ?>">
        <?php echo $message; ?>
    </div>
<?php } ?>

<br>
<a href="display.php">Back</a>

</body>
</html>