<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

require_once "includes/db.php";

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

if (isset($_GET["action"]) && $_GET["action"] == "add" && isset($_GET["id"])) {
    $id = $_GET["id"];

    if (isset($_SESSION["cart"][$id])) {
        $_SESSION["cart"][$id]++;
    } else {
        $_SESSION["cart"][$id] = 1;
    }

    header("Location: cart.php");
    exit();
}

if (isset($_GET["action"]) && $_GET["action"] == "remove" && isset($_GET["id"])) {
    $id = $_GET["id"];

    unset($_SESSION["cart"][$id]);

    header("Location: cart.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    foreach ($_POST["quantities"] as $id => $quantity) {
        if ($quantity <= 0) {
            unset($_SESSION["cart"][$id]);
        } else {
            $_SESSION["cart"][$id] = $quantity;
        }
    }

    header("Location: cart.php");
    exit();
}

include "includes/header.php";

echo "<h1>Shopping Cart</h1>";

if (empty($_SESSION["cart"])) {
    echo "<p>Your cart is empty.</p>";
} else {
    echo "<form method='POST' action='cart.php'>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr>";
    echo "<th>Name</th>";
    echo "<th>Price</th>";
    echo "<th>Quantity</th>";
    echo "<th>Total</th>";
    echo "<th>Action</th>";
    echo "</tr>";

    $grandTotal = 0;

    foreach ($_SESSION["cart"] as $id => $quantity) {
        $sql = "SELECT * FROM products WHERE id = $id";
        $result = mysqli_query($conn, $sql);
        $product = mysqli_fetch_assoc($result);

        if ($product) {
            $total = $product["price"] * $quantity;
            $grandTotal += $total;

            echo "<tr>";
            echo "<td>" . $product["name"] . "</td>";
            echo "<td>" . $product["price"] . " €</td>";
            echo "<td><input type='number' name='quantities[" . $id . "]' value='" . $quantity . "' min='0'></td>";
            echo "<td>" . $total . " €</td>";
            echo "<td><a href='cart.php?action=remove&id=" . $id . "'>Remove</a></td>";
            echo "</tr>";
        }
    }

    echo "</table>";
    echo "<h3>Total: " . $grandTotal . " €</h3>";
    echo "<button type='submit'>Update Cart</button>";
    echo "</form>";
}

include "includes/footer.php";
