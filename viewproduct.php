<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["product_name"])) {
    // Sanitize inputs safely
    $product_name = htmlspecialchars(trim($_POST["product_name"]), ENT_QUOTES, 'UTF-8');
    $category = htmlspecialchars(trim($_POST["category"]), ENT_QUOTES, 'UTF-8');
    $price = filter_var($_POST["price"], FILTER_SANITIZE_NUMBER_FLOAT, FILTER_FLAG_ALLOW_FRACTION);
    $stock_quantity = filter_var($_POST["stock_quantity"], FILTER_SANITIZE_NUMBER_INT);
    $expiration_date_raw = $_POST["expiration_date"];
    $expiration_date = htmlspecialchars(trim($expiration_date_raw), ENT_QUOTES, 'UTF-8');
    $status = htmlspecialchars(trim($_POST["status"] ?? ""), ENT_QUOTES, 'UTF-8');

    // Format expiration date safely
    $formatted_expiration_date = date("M-d-Y", strtotime($expiration_date));

    // Output
    echo "<h2>Product Information</h2>";
    echo "<ul>";
    echo "<li>Product Name: $product_name</li>";
    echo "<li>Category: $category</li>";
    echo "<li>Price: &#8369;" . number_format((float)$price, 2) . "</li>";
    echo "<li>Stock Quantity: $stock_quantity</li>";
    echo "<li>Expiration Date: $formatted_expiration_date </li>";
    echo "<li>Status: $status</li>";
    echo "</ul>";
}
?>


<script>alert (' You have  been hacked')</script>
