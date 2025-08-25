<?php
include 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST["name"];
    $email = $_POST["email"];
    $website = $_POST["website"];
    $comment = $_POST["comment"];
    $gender = $_POST["gender"];

    $sql = "INSERT INTO users (name, email, website, comment, gender)
            VALUES ('$name', '$email', '$website', '$comment', '$gender')";

    if ($conn->query($sql) === TRUE) {
        echo "New record created successfully <a href='read.php'>View Records</a>";
    } else {
        echo "Error: " . $sql . "<br>" . $conn->error;
    }
}
?>
