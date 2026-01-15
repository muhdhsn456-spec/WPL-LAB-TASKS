<?php
include "db.php";      // DB connection
include "header.php";  // Header include

if (isset($_POST['submit'])) {

    // Get and sanitize form data
    $productName    = trim($_POST['name']);
    $productType    = trim($_POST['type']);
    $productCompany = trim($_POST['company']);
    $productPrice   = trim($_POST['price']);

    // Basic validation
    if ($productName && $productType && $productCompany && is_numeric($productPrice)) {

        // Prepared statement for security
        $stmt = mysqli_prepare($conn, "INSERT INTO products (Name, Type, Company, Price) VALUES (?, ?, ?, ?)");
        mysqli_stmt_bind_param($stmt, "sssd", $productName, $productType, $productCompany, $productPrice);

        if (mysqli_stmt_execute($stmt)) {
            // Redirect on success
            header("Location: product.php");
            exit;
        } else {
            echo "<p style='color:red;'>Error adding product. Try again.</p>";
        }

        mysqli_stmt_close($stmt);

    } else {
        echo "<p style='color:red;'>Please fill all fields correctly.</p>";
    }
}
?>

<h2>Add New Product</h2>

<form method="post" style="max-width:400px;">
    <div style="margin-bottom:12px;">
        <label for="name">Product Name:</label><br>
        <input type="text" id="name" name="name" placeholder="Enter product name" required>
    </div>

    <div style="margin-bottom:12px;">
        <label for="type">Product Type:</label><br>
        <input type="text" id="type" name="type" placeholder="Enter type" required>
    </div>

    <div style="margin-bottom:12px;">
        <label for="company">Company:</label><br>
        <input type="text" id="company" name="company" placeholder="Company name" required>
    </div>

    <div style="margin-bottom:12px;">
        <label for="price">Price:</label><br>
        <input type="number" id="price" name="price" placeholder="Enter price" step="0.01" required>
    </div>

    <button type="submit" name="submit" style="padding:10px 20px;">Add Product</button>
</form>

<?php include "footer.php"; ?>
