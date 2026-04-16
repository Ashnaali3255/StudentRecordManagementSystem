<?php
include 'db_connect.php';

if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $age = $_POST['age'];
    $email = $_POST['email'];

    $sql = "INSERT INTO students (name, age, email) 
            VALUES ('$name', '$age', '$email')";

    if(mysqli_query($conn, $sql)) {
        echo "Record Inserted Successfully!";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="style.css">
    <title>Insert Student</title>
</head>
<body>

<h2>Add Student</h2>

<form method="POST">
    Name: <input type="text" name="name" required><br><br>
    Age: <input type="number" name="age" required><br><br>
    Email: <input type="email" name="email" required><br><br>
    
    <input type="submit" name="submit" value="Add Student">
</form>

<br>
<a href="display.php" class="add-btn">View Students</a>

</body>
</html>