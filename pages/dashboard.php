<?php 
session_start();
require_once('../db/DB_connection.php');
include '../layout/navbar.php';

if (!isset($_SESSION['loggedin']) || $_SESSION[ 'loggedin'] !== true) {
    header('Location: ../index.php');
    exit;
}

$realName = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Robux_kawai | Welcome Cashier!</title>
    <link href='asset/images/logo1.png' rel='shortcut icon'>
</head>
<body>    
    <div class="container">
    <div class="inner-container">
    <section class="hero">
        <h2>Hello, <?php echo htmlspecialchars($realName); ?>!</h2>
        <p>Selamat datang di Robux_kawai cashier dashboard</p>
        <!-- <form action="../db/DB_logout.php" method="post">
        <button type="submit" class="btn-logout">Log Out</button>
    </form> -->
    </section>
</div>
    </div>
</div>



</body>
</html>
<style>
    body {
    margin: 0;
    padding: 0;
    background-image: url('../asset/images/bg-dashboard.jpeg');
    background-color: #FFC0CB;
}

h1 {
    text-align: center;
    margin-top: 50px;
    color: #fff;
}

.dashboard-content {
    max-width: 800px;
    margin: 20px auto;
    margin-top: 150px;
    padding: 20px;
    background-color: #fff;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h2 {
    margin-top: 20px;
}

.btn-logout {
    background-color: #dc3545;
    color: #fff;
    padding: 10px 20px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    margin-top: 20px;
}

.btn-logout:hover {
    background-color: #c82333;
}

.text-blue-500 {
    color: #3b82f6;
}

.text-blue-500:hover {
    text-decoration: underline;
}

.container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .inner-container {
            background-color: rgba(255, 255, 255, 0.5);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }
</style>