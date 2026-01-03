<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

if ($_POST) {
    $theme = $_POST['theme'];
    setcookie('theme', $theme, time() + (86400 * 30), "/");
    header("Location: dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head><title>Preferences</title></head>
<body>
    <h2>Choose Theme</h2>
    <form method="POST">
        <input type="radio" name="theme" value="light" checked> Light<br>
        <input type="radio" name="theme" value="dark"> Dark<br><br>
        <input type="submit" value="Apply">
    </form>
    <p><a href="dashboard.php">Back to Dashboard</a></p>
</body>
</html>
