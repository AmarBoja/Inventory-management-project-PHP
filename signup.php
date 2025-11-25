<?php
    require 'db.php';

  if($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['name'], $_POST['email'], $_POST['password'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if(!filter_var($email, FILTER_VALIDATE_EMAIL)) {
      echo "Invalid email!";
      exit;
    }

    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();
    if($check->num_rows > 0) {
      echo "Email is already registered! ";
      exit;
    }

    if(strlen($password) < 6) {
      echo "Password must be 6 characters or longer! \n";
      exit;
    }
        
    $hashed = password_hash($password, PASSWORD_DEFAULT);

    $token = bin2hex(random_bytes(32));

    $stmt = $conn->prepare("INSERT INTO users(name, email, password, verified, token) VALUES (?, ?, ?, 0, ?)");
    $stmt->bind_param("ssss", $name, $email, $hashed, $token);
    if($stmt->execute()) {
      require 'includes/PHPMailer/PHPMailer.php';
      require 'includes/PHPMailer/SMTP.php';
      require 'includes/PHPMailer/Exception.php';
            
      $mail = new PHPMailer\PHPMailer\PHPMailer();
      $mail->isSMTP();
      $mail->Host = 'smtp.gmail.com';
      $mail->SMTPAuth = true;
      $mail->Username = 'amarboja2004@gmail.com';
      $mail->Password = 'cflg zxpx erty osvw';
      $mail->SMTPSecure = 'tls';
      $mail->Port = 587;

      $mail->setFrom('your@email.com', 'Inventory System');
      $mail->addAddress($email, $name);
      $mail->isHTML(true);
      $mail->Subject = 'Verify your email address';
      $verifyLink = "http://" . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . "/verify.php?email=" . urlencode($email) . "&token=" . $token;
      $mail->Body = "<h2>Thank you for registering!</h2><p>Please <a href='$verifyLink'>click here to verify your email</a>.</p>";

      if($mail->send()) {
        header("Location: check-email.html");
        exit;
      } else {
        echo "Registration successful, but failed to send verification email.";
      }
    } else {
      echo "Error: " . $stmt->error;
    }
  } else {
    // echo "Please submit the form";
  }



?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
<meta name="description" content="POS - Bootstrap Admin Template">
<meta name="keywords" content="admin, estimates, bootstrap, business, corporate, creative, invoice, html5, responsive, Projects">
<meta name="author" content="Dreamguys - Bootstrap Admin Template">
<meta name="robots" content="noindex, nofollow">
<title>Login - Pos admin template</title>

<link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.jpg">

<link rel="stylesheet" href="assets/css/bootstrap.min.css">

<link rel="stylesheet" href="assets/plugins/fontawesome/css/fontawesome.min.css">
<link rel="stylesheet" href="assets/plugins/fontawesome/css/all.min.css">

<link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="account-page">

<div class="main-wrapper">
<div class="account-content">
<div class="login-wrapper">
<div class="login-content">
<div class="login-userset">
<div class="login-logo">
<img src="assets/img/logo.png" alt="img">
</div>
<div class="login-userheading">
<h3>Create an Account</h3>
<h4>Continue where you left off</h4>
</div>
<form method="post" class="form-login">
  <!-- Full Name -->
  <label>Full Name</label>
  <div class="form-addons">
    <input type="text" name="name" placeholder="Enter your full name">
    <img src="assets/img/icons/users1.svg" alt="img">
  </div>

  <!-- Email -->
  <label>Email</label>
  <div class="form-addons">
    <input type="text" name="email" placeholder="Enter your email address">
    <img src="assets/img/icons/mail.svg" alt="img">
  </div>

  <!-- Password -->
  <label>Password</label>
  <div class="pass-group">
    <input type="password" class="pass-input" name="password" placeholder="Enter your password">
    <span class="fas toggle-password fa-eye-slash"></span>
  </div>

  <!-- Submit button -->
  <div class="form-login">
    <button type="submit">Submit</button>
  </div>
</form>

<div class="signinform text-center">
<h4>Already a user? <a href="signin.html" class="hover-a">Sign In</a></h4>
</div>
<div class="form-setlogin">
<h4>Or sign up with</h4>
</div>
<div class="form-sociallink">
<ul>
<li>
<a href="javascript:void(0);">
<img src="assets/img/icons/google.png" class="me-2" alt="google">
Sign Up using Google
</a>
</li>
<li>
 <a href="javascript:void(0);">
<img src="assets/img/icons/facebook.png" class="me-2" alt="google">
Sign Up using Facebook
</a>
</li>
</ul>
</div>
</div>
</div>
<div class="login-img">
<img src="assets/img/login.jpg" alt="img">
</div>
</div>
</div>
</div>


<script src="assets/js/jquery-3.6.0.min.js"></script>

<script src="assets/js/feather.min.js"></script>

<script src="assets/js/bootstrap.bundle.min.js"></script>

<script src="assets/js/script.js"></script>
</body>
</html>