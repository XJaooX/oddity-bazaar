<?php

session_start();

if (!isset($_SESSION["username"])) {
    header("Location: login.php");
    exit();
}

if ($_SESSION["role"] != "admin") {
    header("Location: index.php");
    exit();
}

require_once "includes/db.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $category = $_POST["category"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];

    $sql = "INSERT INTO products (name, category, price, quantity)
            VALUES ('$name', '$category', '$price', '$quantity')";

    mysqli_query($conn, $sql);

    header("Location: admin.php");
    exit();
}

include "includes/header.php";

$sql = "SELECT * FROM products";
$result = mysqli_query($conn, $sql);

?>

<h1>Admin Panel</h1>

<h2>Add Product</h2>

<form method="POST" action="admin.php">
    <label>Name:</label>
    <input type="text" name="name" required>

    <br><br>

    <label>Category:</label>
    <input type="text" name="category" required>

    <br><br>

    <label>Price:</label>
    <input type="number" step="0.01" name="price" required>

    <br><br>

    <label>Quantity:</label>
    <input type="number" name="quantity" required>

    <br><br>

    <button type="submit">Add Product</button>
</form>

<h2>Product List</h2>

<table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Category</th>
        <th>Price</th>
        <th>Quantity</th>
        <th>Actions</th>
    </tr>

    <?php while ($product = mysqli_fetch_assoc($result)) { ?>
        <tr>
            <td><?php echo $product["id"]; ?></td>
            <td><?php echo $product["name"]; ?></td>
            <td><?php echo $product["category"]; ?></td>
            <td><?php echo $product["price"]; ?> €</td>
            <td><?php echo $product["quantity"]; ?></td>
            <td>
                <a href="edit_product.php?id=<?php echo $product["id"]; ?>">Edit</a>
                |
                <a href="delete_product.php?id=<?php echo $product["id"]; ?>">Delete</a>
            </td>
        </tr>
    <?php } ?>
</table>

<?php

include "includes/footer.php";

?>