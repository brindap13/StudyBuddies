<?php
session_start();
$db = new PDO('sqlite:database.db');
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

$username = $_POST['username'];
$password = $_POST['passwords'];

$stmt = $db->prepare('SELECT * FROM users WHERE username = :username');
$stmt->bindParam(':username', $username, PDO::PARAM_STR);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user['passwords'])) {
    $_SESSION['username'] = $username;
    $_SESSION['user_Id'] = $user['id'];
    echo "Login Successful!";
    header("Location: Homepage.php");
} else {
    echo "Incorrect Username or Password. Please try again.";
}