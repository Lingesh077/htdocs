<?php
include 'db.php';

$sql = "SELECT * FROM users";
$result = $conn->query($sql);

echo "<h2>User Records</h2>";
echo "<table border='1'>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Website</th><th>Comment</th><th>Gender</th><th>Actions</th></tr>";

if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        echo "<tr>
        <td>".$row["id"]."</td>
        <td>".$row["name"]."</td>
        <td>".$row["email"]."</td>
        <td>".$row["website"]."</td>
        <td>".$row["comment"]."</td>
        <td>".$row["gender"]."</td>
        <td>
          <a href='update.php?id=".$row["id"]."'>Edit</a> | 
          <a href='delete.php?id=".$row["id"]."'>Delete</a>
        </td>
        </tr>";
    }
}
echo "</table>";
?>
