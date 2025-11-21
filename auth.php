<?php
session_start();
require_once "db.php";

function go($x) { header("Location: $x"); exit; }

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // REGISTER
    if (isset($_POST["register"])) {
        $name = trim($_POST["name"]);
        $email = trim($_POST["email"]);
        $password = $_POST["password"];

        if (!$name || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
            $_SESSION["error"] = "Invalid name, email or password.";
            go("register.php");
        }

        $check = $pdo->prepare("SELECT id FROM users WHERE email=? LIMIT 1");
        $check->execute([$email]);

        if ($check->fetch()) {
            $_SESSION["error"] = "Email already registered!";
            go("register.php");
        }

        $hash = password_hash($password, PASSWORD_DEFAULT);

        $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
        $stmt->execute([$name, $email, $hash]);

        $_SESSION["success"] = "Registered successfully! You may now login.";
        go("index.php");
    }

    // LOGIN
    if (isset($_POST["login"])) {
        $email = trim($_POST["email"]);
        $password = $_POST["password"];

        $stmt = $pdo->prepare("SELECT * FROM users WHERE email=? LIMIT 1");
        $stmt->execute([$email]);
        $u = $stmt->fetch();

        if (!$u || !password_verify($password, $u["password"])) {
            $_SESSION["error"] = "Incorrect email or password.";
            go("index.php");
        }

        $_SESSION["user_id"] = $u["id"];
        $_SESSION["user_name"] = $u["name"];

        go("dashboard.php");
    }
}

echo "Invalid request.";
