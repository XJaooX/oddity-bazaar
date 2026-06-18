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

$id = $_GET["id"];

$sql = "SELECT * FROM products WHERE id = $id";
$result = mysqli_query($conn, $sql);
$product = mysqli_fetch_assoc($result);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $category = $_POST["category"];
    $price = $_POST["price"];
    $quantity = $_POST["quantity"];

    $sql = "UPDATE products 
            SET name = '$name', category = '$category', price = '$price', quantity = '$quantity'
            WHERE id = $id";

    mysqli_query($conn, $sql);

    header("Location: admin.php");
    exit();
}

include "includes/header.php";

?>

<h1>Edit Product</h1>

<form method="POST" action="edit_product.php?id=<?php echo $id; ?>">
    <label>Name:</label>
    <input type="text" name="name" value="<?php echo $product["name"]; ?>" required>

    <br><br>

    <label>Category:</label>
    <input type="text" name="category" value="<?php echo $product["category"]; ?>" required>

    <br><br>

    <label>Price:</label>
    <input type="number" step="0.01" name="price" value="<?php echo $product["price"]; ?>" required>

    <br><br>

    <label>Quantity:</label>
    <input type="number" name="quantity" value="<?php echo $product["quantity"]; ?>" required>

    <br><br>

    <button type="submit">Update Product</button>
</form>

<?php

include "includes/footer.php";

?>