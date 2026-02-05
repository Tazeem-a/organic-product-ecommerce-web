<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "aanaturals";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Connection Failed: " . mysqli_connect_error());
}

$customer_name = $_POST['customer_name'];
$email = $_POST['email'];
$product_name = $_POST['product_name'];
$numOfProducts = $_POST['numOfProducts'];
$message = $_POST['message'];

$sql = "INSERT INTO orders (customer_name, email, product_name, numOfProducts, message)
        VALUES ('$customer_name', '$email', '$product_name', '$numOfProducts', '$message')";

if (mysqli_query($conn, $sql)) {
    echo "<h2 style='color:green; text-align:center;'>Order Placed Successfully!</h2>";
    echo "<p style='text-align:center;'><a href='displayOrders.php'>View All Orders</a></p>";
} else {
    echo "Error: " . mysqli_error($conn);
}

mysqli_close($conn);
?>
