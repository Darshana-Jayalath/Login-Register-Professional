<?php
session_start();
$err = $_SESSION["error"] ?? null;
unset($_SESSION["error"]);
?>
<!DOCTYPE html>
<html>
<head>
<title>Register</title>
<link rel="stylesheet" href="style.css">
<link href='https://unpkg.com/boxicons/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<div class="auth-box">

<h2>Create an Account</h2>

<?php if($err): ?>
<div class="message error"><?= $err ?></div>
<?php endif; ?>

<form action="auth.php" method="POST">

<div class="input-group">
<label>Full Name</label>
<input type="text" name="name" required>
</div>

<div class="input-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="input-group">
<label>Password</label>
<input type="password" name="password" required>
</div>

<button class="btn" name="register">Register</button>

<div class="divider">Or sign up with</div>

<div class="social-icons">
<div class="social-btn"><i class='bx bxl-google'></i></div>
<div class="social-btn"><i class='bx bxl-facebook'></i></div>
<div class="social-btn"><i class='bx bxl-linkedin'></i></div>
<div class="social-btn"><i class='bx bxl-twitter'></i></div>
</div>

<div class="social-labels">
<span>Google</span><span>Facebook</span><span>LinkedIn</span><span>X</span>
</div>

<div class="bottom-text">Already have an account? <a href="index.php">Login</a></div>

</form>
</div>

</body>
</html>
