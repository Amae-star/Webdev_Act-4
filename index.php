<?php 

$product_name = $category = $price = $stock_quantity = $expiration_date = $status = "";
$product_name_error = $category_error = $price_error = $stock_quantity_error = $expiration_date_error = $status_error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize inputs
    $product_name = trim(htmlspecialchars($_POST["product_name"] ?? ""));
    $category = trim(htmlspecialchars($_POST["category"] ?? ""));
    $price = trim($_POST["price"] ?? "");
    $stock_quantity = trim($_POST["stock_quantity"] ?? "");
    $expiration_date = trim($_POST["expiration_date"] ?? "");
    $status = trim(htmlspecialchars($_POST["status"] ?? ""));

    // Validate each field
    if (empty($product_name)) {
        $product_name_error = "Product name is required.";
    } 

    if (empty($category)) {
        $category_error = "Category is required.";
    }

    if ($price === "") {
        $price_error = "Price is required.";
    } elseif (!is_numeric($price) || $price < 1) {
        $price_error = "Price must be a number greater than 0";
    }

    if ($stock_quantity === "") {
        $stock_quantity_error = "Stock quantity is required.";
    } elseif (!is_numeric($stock_quantity) || $stock_quantity < 0) {
        $stock_quantity_error = "Stock quantity must be a number greater than or equal to 0";
    }

    if (empty($expiration_date)) {
        $expiration_date_error = "Expiration date is required.";
    } elseif (strtotime($expiration_date) < strtotime(date("Y-m-d"))) {
        $expiration_date_error = "Expiration date must be a future date.";
    }

    if (empty($status)) {
        $status_error = "Status is required.";
    }

    // If no errors, redirect
    if (
        empty($product_name_error) && 
        empty($category_error) &&
        empty($stock_quantity_error) &&
        empty($price_error) &&
        empty($expiration_date_error) &&
        empty($status_error)
    ) {
        header("Location: redirect.php");
        exit();

       
}
}     

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Product</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="" method="POST">
        
        <label>Product Name:</label><br>
        <input type="text" name="product_name" value="<?php echo htmlspecialchars($product_name); ?>"><br>
        <span style="color:red;"><?php echo $product_name_error; ?></span><br>

        
        <label>Category:</label><br>
        <select name="category">
            <option value="">--Select Category--</option>
            <option value="Category A" <?php if ($category == "Category A") echo "selected"; ?>>Category A</option>
            <option value="Category B" <?php if ($category == "Category B") echo "selected"; ?>>Category B</option>
            <option value="Category C" <?php if ($category == "Category C") echo "selected"; ?>>Category C</option>
            <option value="Category D" <?php if ($category == "Category D") echo "selected"; ?>>Category D</option>
        </select><br>
        <span style="color:red;"><?php echo $category_error; ?></span><br>

        
        <label>Price (&#8369;):</label><br>
        <input type="number" name="price" step="0.01" value="<?php echo htmlspecialchars($price); ?>"><br>
        <span style="color:red;"><?php echo $price_error; ?></span><br>

        
        <label>Stock Quantity:</label><br>
        <input type="number" name="stock_quantity" min="0" value="<?php echo htmlspecialchars($stock_quantity); ?>"><br>
        <span style="color:red;"><?php echo $stock_quantity_error; ?></span><br>

        
        <label>Expiration Date:</label><br>
        <input type="date" name="expiration_date" value="<?php echo htmlspecialchars($expiration_date); ?>" ><br>
        <span style="color:red;"><?php echo $expiration_date_error; ?></span><br>

        
        <label>Status:</label><br>
        <input type="radio" name="status" value="Active" <?php if ($status == "Active") echo "checked"; ?>> Active<br>
        <input type="radio" name="status" value="Inactive" <?php if ($status == "Inactive") echo "checked"; ?>> Inactive<br>
        <span style="color:red;"><?php echo $status_error; ?></span><br><br>

        <input type="submit" value="Save Product">


 <!-- the link change into this: http://localhost/ferrer_po/index.php?product_name=bread&category=Category+A&price=5.25&stock_quantity=10&expiration_date=2025-09-03&status=Active-->
   

    </form>

</body>
</html>
