<?php
session_start();
if (!isset($_SESSION["user_id"])) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html>
<head>
<title>Dashboard</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<div class="auth-box">
<h2>Hello, <?= htmlspecialchars($_SESSION["user_name"]) ?> 👋</h2>
<p style="margin-top:12px; font-size:15px; color:#333;">
You are successfully logged in.
</p>
<div style="margin-top:20px;">
<a href="logout.php" class="btn" style="width:auto; padding:10px 18px;">Logout</a>
</div>
</div>

</body>
</html>
