<?php
$conn = mysqli_connect("localhost", "root", "", "aanaturals");

$result = mysqli_query($conn, "SELECT * FROM orders");
?>

<h2 style="text-align:center; color:#4CAF50;">All Customer Orders</h2>

<table border="1" cellpadding="10" cellspacing="0" style="margin:20px auto; width:80%; border-collapse:collapse;">
    <tr style="background:#70D470; font-weight:bold;">
        <td>Order ID</td>
        <td>Customer Name</td>
        <td>Email</td>
        <td>Product Name</td>
        <td>Number of Products</td>
        <td>Message</td>
    </tr>

<?php
while ($row = mysqli_fetch_assoc($result)) {
    echo "<tr>";
    echo "<td>".$row['oid']."</td>";
    echo "<td>".$row['customer_name']."</td>";
    echo "<td>".$row['email']."</td>";
    echo "<td>".$row['product_name']."</td>";
    echo "<td>".$row['numOfProducts']."</td>";
    echo "<td>".$row['message']."</td>";
    echo "</tr>";
}
?>

</table>


<p style="text-align:center;"><a href="Ordernow.html" style="color: #4CAF50; text-decoration:none;">Back to Store</a>
</p>

<?php mysqli_close($conn); ?>
