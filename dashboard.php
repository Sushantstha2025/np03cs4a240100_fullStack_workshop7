<?php
session_start();
if (!isset($_SESSION['logged_in'])) {
    header("Location: register.php");
    exit();
}

$theme = isset($_COOKIE['theme']) ? $_COOKIE['theme'] : 'light';
?>

<html>
<head>
    <link rel="stylesheet" href="style.css">
    <style>
        body { 
            background-color: <?php echo ($theme == 'dark') ? '#333' : '#fff'; ?>; 
            color: <?php echo ($theme == 'dark') ? '#fff' : '#333'; ?>; 
            font-family: sans-serif;
        }
    </style>
</head>
<body>
    <div class="container">
    <h2>Welcome Back!</h2>
    <p>Logged in as: <strong><?php echo $_SESSION['student_id']; ?></strong></p>
    <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
    <nav>
        <a href="preference.php" class="link-effect">Settings</a>
        <br><br>
        <a href="logout.php" class="link-effect" style="color: #d32f2f;">Logout</a>
    </nav>
</div>
</body>
</html>