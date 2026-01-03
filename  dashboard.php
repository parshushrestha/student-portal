<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
    <style>
        body { 
            background-color: <?php echo $theme == 'dark' ? '#333' : '#fff'; ?>;
            color: <?php echo $theme == 'dark' ? '#fff' : '#000'; ?>;
            font-family: Arial, sans-serif;
        }
    </style>
</head>
<body>
    <h2>Welcome, <?php echo $_SESSION['studentid']; ?>!</h2>
    
    <nav>
        <a href="preference.php">Change Theme</a> | 
        <a href="logout.php">Logout</a>
    </nav>
    
    <p>Student Grade Portal Dashboard</p>
</body>
</html>
