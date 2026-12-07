<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header("Location: data.php");
    exit;
}

$error = $SESSION['login_error'] ?? '';
unset($_SESSION['login_error']);

$status = $_GET['status'] ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>
    <form action="proses_login.php" method="POST">
        <label for="usn">Username</label><br>
        <input type="text" name="usn" id="usn">
        <br><br>
        <label for="password">Password</label><br>
        <input type="password" name="password" id="password">
        <br><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>

