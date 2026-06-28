<?php
// ========== DATABASE CONNECTION ==========
$host = "localhost";
$user = "root"; 
$pass = ""; 
$dbname = "gymdb"; // change this

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// ========== FORM SUBMISSION HANDLING ==========
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name    = $_POST['cname'];
    $contact = $_POST['ccontact'];
    $address = $_POST['cadd'];
    $email   = $_POST['cemail'];
    $pwd     = $_POST['cpwd'];

    // Secure password
    $password = password_hash($pwd, PASSWORD_DEFAULT);

    // SQL insert
    $sql = "INSERT INTO users (name, contact, address, email, password) 
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $contact, $address, $email, $password);

    if ($stmt->execute()) {
        $message = "<h2 style='color:green;'>Registration Successful!</h2>";
    } else {
        $message = "<h2 style='color:red;'>Error: " . $stmt->error . "</h2>";
    }

    $stmt->close();
}
$conn->close();
?>

<?php
// Database Connection

$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gymdb";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Register</title>
    <style>
        input { padding: 8px; width: 300px; }
        div { margin: 10px 0; }
    </style>
</head>
<body>

<div class="main">
<div class="about_banner_wrap">
    <h1 style="margin-left:45px; padding-top:25px; font-size:3rem; ">Join</h1>
</div>

<div class="register-grids">
<div class="container">

<?php
// Show registration result message
if (!empty($message)) {
    echo $message;
}
?>

<form method="POST" action="">

    <div class="register-top-grid">
        <h3>PERSONAL INFORMATION</h3>

        <div>
            <span>Name<label>*</label></span>
            <input type="text" name="cname" required>
        </div>

        <div>
            <span>Contact Number<label>*</label></span>
            <input type="text" maxlength="10" name="ccontact" required>
        </div>

        <div>
            <span>Address<label>*</label></span>
            <input type="text" name="cadd" required>
        </div>
    </div>

    <div class="register-bottom-grid">
        <h3>LOGIN INFORMATION</h3>

        <div>
            <span>Email<label>*</label></span>
            <input type="email" name="cemail" required>
        </div>

        <div>
            <span>Password<label>*</label></span>
            <input type="password" name="cpwd" required>
        </div>
    </div>

    <br>
    <input type="submit" value="Submit">

</form>

</div>
</div>
</div>

</body>
</html>
