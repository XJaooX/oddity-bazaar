<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

require_once "includes/db.php";
include "includes/header.php";

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);

echo "<h1>Welcome, " . $_SESSION["username"] . "!</h1>";

echo "<h2>Products</h2>";

echo "<table border='1' cellpadding='10'>";
echo "<tr>";
echo "<th>Name</th>";
echo "<th>Category</th>";
echo "<th>Price</th>";
echo "<th>Quantity</th>";
echo "<th>Action</th>";
echo "</tr>";

while ($product = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>" . $product["name"] . "</td>";
    echo "<td>" . $product["category"] . "</td>";
    echo "<td>" . $product["price"] . " €</td>";
    echo "<td>" . $product["quantity"] . "</td>";
    echo "<td><a href='cart.php?action=add&id=" . $product["id"] . "'>Add to Cart</a></td>";
    echo "</tr>";
}

echo "</table>";

include "includes/footer.php";
