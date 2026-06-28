<?php

// Database Connection
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "gymdb";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection Failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = $_POST['cemail'];
    $password = $_POST['cpwd'];

    $sql = "SELECT * FROM login WHERE email=? AND password=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $email, $password);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows == 1) {

        $_SESSION['myUser'] = $email;

        header("Location: tpanel.php");
        exit();

    } else {

        echo "Invalid Email or Password!";

    }

    $stmt->close();
}

$conn->close();
?>


<div class="main">
<div class="about_banner_img"><img src="images/virat4.jpg" class="img-responsive" alt=""></div>
	  <div class="about_banner_wrap">
      	  <h1 class="m_11">Login</h1>
      </div>
       <div class="border"> </div> 
          <div class="register-grids">
          	<div class="container">
						<form action=".?action=loginCheck" method ="POST">  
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
										<div class="clear"> </div>
								</div>
								<div class="clear"> </div>
								<input type="submit" value="submit">
						</form>

					</div>
				</div>
         </div>
