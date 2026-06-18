<?php

session_start();

require_once "includes/db.php";

if (!isset($_SESSION["role"]) || $_SESSION["role"] != "admin") {
    header("Location: index.php");
    exit();
}

if (isset($_GET["id"])) {
    $id = $_GET["id"];

    $sql = "DELETE FROM products WHERE id = $id";
    mysqli_query($conn, $sql);
}

header("Location: admin.php");
exit();
