<?php
session_start();
$err = $_SESSION["error"] ?? null;
$succ = $_SESSION["success"] ?? null;
unset($_SESSION["error"], $_SESSION["success"]);
?>
<!DOCTYPE html>
<html>
<head>
<title>Login</title>
<link rel="stylesheet" href="style.css">
<link href='https://unpkg.com/boxicons/css/boxicons.min.css' rel='stylesheet'>
</head>
<body>

<div class="auth-box">

<h2>Welcome Back</h2>

<?php if($err): ?>
<div class="message error"><?= $err ?></div>
<?php endif; ?>

<?php if($succ): ?>
<div class="message success"><?= $succ ?></div>
<?php endif; ?>

<form action="auth.php" method="POST">

<div class="input-group">
<label>Email</label>
<input type="email" name="email" required>
</div>

<div class="input-group" style="position:relative">
<label>Password</label>
<input type="password" name="password" id="pwd" required>
<i class='bx bx-show' id="toggle" style="position:absolute; right:12px; top:42px; cursor:pointer;"></i>
</div>

<div class="forgot"><a href="#">Forgot password?</a></div>

<button class="btn" name="login">Log In</button>

<div class="divider">Or continue with</div>

<div class="social-icons">
<div class="social-btn"><i class='bx bxl-google'></i></div>
<div class="social-btn"><i class='bx bxl-facebook'></i></div>
<div class="social-btn"><i class='bx bxl-linkedin'></i></div>
<div class="social-btn"><i class='bx bxl-twitter'></i></div>
</div>

<div class="social-labels">
<span>Google</span><span>Facebook</span><span>LinkedIn</span><span>X</span>
</div>

<div class="bottom-text">Don't have an account? <a href="register.php">Register</a></div>

</form>
</div>

<script>
const t = document.getElementById("toggle");
const p = document.getElementById("pwd");
t.onclick = () => {
    if (p.type === "password") { p.type="text"; t.className="bx bx-hide"; }
    else { p.type="password"; t.className="bx bx-show"; }
}
</script>

</body>
</html>
