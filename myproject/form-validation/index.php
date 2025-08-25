<?php
// Initialize variables
$nameErr = $emailErr = "";
$name = $email = "";

// When form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Name validation
    if (empty($_POST["name"])) {
        $nameErr = "Name is required";
    } else {
        $name = clean_input($_POST["name"]);
        if (!preg_match("/^[a-zA-Z ]*$/", $name)) {
            $nameErr = "Only letters and spaces allowed";
        }
    }

    // Email validation
    if (empty($_POST["email"])) {
        $emailErr = "Email is required";
    } else {
        $email = clean_input($_POST["email"]);
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $emailErr = "Invalid email format";
        }
    }
}

// Function to sanitize user input
function clean_input($data) {
    $data = trim($data);          // Remove whitespace
    $data = stripslashes($data);  // Remove slashes
    $data = htmlspecialchars($data); // Prevent XSS
    return $data;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Form Validation Example</title>
    <style>
    body {
    font-family: Arial, sans-serif;
    background: #f9f9f9;
    padding: 20px;
}

h2 {
    color: #333;
}


form {
    background: white;
    padding: 15px;
    border-radius: 8px;
    width: 300px;
    box-shadow: 0px 0px 10px rgba(0,0,0,0.1);
}

input[type=text], input[type=email] {
    width: 100%;
    padding: 8px;
    margin: 5px 0;
}

input[type=submit] {
    background: #28a745;
    color: white;
    border: none;
    padding: 8px;
    cursor: pointer;
}

input[type=submit]:hover {
    background: #218838;
}
</style>
</head>
<body>

<h2>PHP Form Validation</h2>
<form method="post" action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    Name: <input type="text" name="name" value="<?php echo $name; ?>">
    <span style="color:red;">* <?php echo $nameErr; ?></span>
    <br><br>

    Email: <input type="text" name="email" value="<?php echo $email; ?>">
    <span style="color:red;">* <?php echo $emailErr; ?></span>
    <br><br>

    <input type="submit" value="Submit">
</form>

<?php
// Display results if no errors
if ($_SERVER["REQUEST_METHOD"] == "POST" && empty($nameErr) && empty($emailErr)) {
    echo "<h3>Form Data Submitted:</h3>";
    echo "Name: " . $name . "<br>";
    echo "Email: " . $email . "<br>";
}
?>

</body>
</html>
