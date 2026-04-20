<?php
session_start();

if (!isset($_SESSION['username'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Landing Page</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2>Welcome, <?php echo $_SESSION['username']; ?>!</h2>

    <p><strong>Session Started:</strong> 
        <?php echo date("Y-m-d H:i:s", $_SESSION['login_time']); ?>
    </p>

    <a href="logout.php">
        <button>Logout</button>
    </a>
</div>

</body>
</html>