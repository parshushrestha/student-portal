<?php
include 'db.php';
session_start();

if ($_POST) {
    $studentid = $_POST['studentid'];
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT password FROM students WHERE studentid = ?");
    $stmt->bind_param("s", $studentid);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($user = $result->fetch_assoc()) {
        if (password_verify($password, $user['password'])) {
            $_SESSION['loggedin'] = true;
            $_SESSION['studentid'] = $studentid;
            header("Location: dashboard.php");
            exit();
        }
    }
    $error = "Invalid credentials!";
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title></head>
<body>
    <h2>Student Login</h2>
    <?php if (isset($error)) echo "<p style='color:red'>$error</p>"; ?>
    
    <form method="POST">
        Student ID: <input type="text" name="studentid" required><br><br>
        Password: <input type="password" name="password" required><br><br>
        <input type="submit" value="Login">
    </form>
    <p><a href="register.php">Need to register?</a></p>
</body>
</html>
