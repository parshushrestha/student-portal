<?php
include 'db.php';

if ($_POST) {
    $studentid = $_POST['studentid'];
    $name = $_POST['name'];
    $password = password_hash($_POST['password'], PASSWORD_BCRYPT);
    
    $stmt = $conn->prepare("INSERT INTO students (studentid, name, password) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $studentid, $name, $password);
    
    if ($stmt->execute()) {
        header("Location: login.php");
        exit();
    } else {
        $error = "Registration failed!";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title></head>
<body>
    <h2>Student Registration</h2>
    <?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    
    <form method="POST">
        Student ID: <input type="text" name="studentid" required><br><br>
        Name: <input type="text" name="name" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Register">
    </form>
    <p><a href="login.php">Already registered? Login</a></p>
</body>
</html>
