<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Sweet Delight - Online Cake Shop</title>

   <link rel="stylesheet" href="../style.css">

    <link rel="preconnect"
          href="https://fonts.googleapis.com">

    <link rel="preconnect"
          href="https://fonts.gstatic.com"
          crossorigin>

    <link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display&family=Poppins:wght@400;500;600;700&display=swap"
          rel="stylesheet">

</head>

<body>

<header>

    <div class="nav">

        <a href="index.php" class="logo">

            🍰

            <span>
                Sweet Delight

                <small>
                    ONLINE CAKE SHOP
                </small>

            </span>

        </a>


        <nav>

            <a href="index.php">
                Home
            </a>

            <a href="cakes.php">
                Cakes
            </a>

            <a href="order.php">
                Order
            </a>

            <a href="about.php">
                About
            </a>

            <a href="contact.php">
                Contact
            </a>

            <a href="login.php"
               class="login">
            
                Login

            </a>

        </nav>

    </div>

</header>