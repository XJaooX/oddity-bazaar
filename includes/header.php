<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Oddity Bazaar</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>

    <nav>
        <a href="index.php">Home</a> |
        <a href="cart.php">Cart</a> |

        <?php
        if (isset($_SESSION["role"]) && $_SESSION["role"] == "admin") {
            echo '<a href="admin.php">Admin</a> |';
        }
        ?>

        <a href="logout.php">Logout</a>
    </nav>

    <hr>