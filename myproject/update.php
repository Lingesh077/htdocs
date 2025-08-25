<?php
include 'db.php';

$id = $_GET['id']; // get id from URL

// If form submitted, update record
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $website = $_POST["website"];
    $comment = $_POST["comment"];
    $gender = $_POST["gender"];

    $sql = "UPDATE users SET 
            name='$name', 
            email='$email', 
            website='$website', 
            comment='$comment', 
            gender='$gender' 
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        echo "✅ Record updated successfully! <a href='read.php'>View Records</a>";
    } else {
        echo "❌ Error updating record: " . $conn->error;
    }
    exit;
}

// Fetch existing record
$sql = "SELECT * FROM users WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();
?>

<h2>Update Record</h2>
<form method="post">
  Name: <input type="text" name="name" value="<?php echo $row['name']; ?>"><br><br>
  Email: <input type="text" name="email" value="<?php echo $row['email']; ?>"><br><br>
  Website: <input type="text" name="website" value="<?php echo $row['website']; ?>"><br><br>
  Comment: <textarea name="comment"><?php echo $row['comment']; ?></textarea><br><br>
  Gender:
  <input type="radio" name="gender" value="female" <?php if($row['gender']=="female") echo "checked"; ?>>Female
  <input type="radio" name="gender" value="male" <?php if($row['gender']=="male") echo "checked"; ?>>Male
  <input type="radio" name="gender" value="other" <?php if($row['gender']=="other") echo "checked"; ?>>Other
  <br><br>
  <input type="submit" value="Update">
</form>
