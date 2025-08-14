<?php
// Initialize the session
session_start();

// Check if the user is logged in and is a salesman, otherwise redirect to login page
if(!isset($_SESSION["loggedin"]) || $_SESSION["loggedin"] !== true || $_SESSION["role"] !== 'Salesman'){
    header("location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Salesman Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        body { display: block; } /* Override login page flex styles */
        .page-header { padding: 20px; text-align: center; }
        p { text-align: center; }
    </style>
</head>
<body>
    <div class="page-header">
        <h1>Hi, <b><?php echo htmlspecialchars($_SESSION["name"]); ?></b>. Welcome to the Salesman Dashboard.</h1>
    </div>
    <p>
        <a href="../logout.php" class="btn">Sign Out of Your Account</a>
    </p>
</body>
</html>
