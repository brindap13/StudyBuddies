<?php
session_start();
$db = new PDO('sqlite:database.db');

$db->exec("CREATE TABLE IF NOT EXISTS users (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    username TEXT NOT NULL,
    passwords TEXT NOT NULL,
    studentName TEXT NOT NULL,
    school TEXT NOT NULL,
    grade TEXT NOT NULL
)");

$username = $_POST['username'];
$password = $_POST['passwords'];
$name = $_POST['studentName'];
$school = $_POST['school'];
$grade = $_POST['grade'];

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$stmt = $db->prepare("INSERT INTO users (username, passwords, studentName, school, grade) VALUES (:un, :ps, :sn, :sc, :gr)");
$stmt->bindParam(':un', $username);
$stmt->bindParam(':ps', $hashed_password);
$stmt->bindParam(':sn', $name);
$stmt->bindParam(':sc', $school);
$stmt->bindParam(':gr', $grade);

if ($stmt->execute()) {
  echo "New user created";
  $_SESSION['username'] = $username;
  $_SESSION['user_Id'] = $db -> lastInsertId();
  header("Location: Homepage.php");
} else {
  echo "Error adding user.";
}
?>
