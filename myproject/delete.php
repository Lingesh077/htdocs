<?php
include 'db.php';

$id = $_GET['id']; // get id from URL

$sql = "DELETE FROM users WHERE id=$id";

if ($conn->query($sql) === TRUE) {
    echo "✅ Record deleted successfully! <a href='read.php'>View Records</a>";
} else {
    echo "❌ Error deleting record: " . $conn->error;
}
?>
