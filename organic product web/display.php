<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "aanaturals";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT uid, name, email FROM users ORDER BY uid DESC";
$result = $conn->query($sql);


if(!$result){
    die("Query failed: " . $conn->error);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Registered Users | A & A Naturals</title>
<style>
    body { font-family: Arial, sans-serif; padding:20px; background: #f9f9f9; }
    h2 { color: #4CAF50; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; background: #fff; }
    th, td { border: 1px solid #ccc; padding: 10px; text-align: left; }
    th { background-color: #4CAF50; color: white; }
    tr:nth-child(even) { background-color: #f2f2f2; }
</style>
</head>
<body>

<h2>Registered Users</h2>

<?php if ($result->num_rows > 0): ?>
<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
    <td><?= $row['uid'] ?></td>
    <td><?= htmlspecialchars($row['name']) ?></td>
    <td><?= htmlspecialchars($row['email']) ?></td>
</tr>
<?php endwhile; ?>
</table>
<?php else: ?>
<p>No users registered yet.</p>
<?php endif; ?>

</body>
</html>

<?php
$conn->close();
?>
