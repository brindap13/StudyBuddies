<?php
session_start();
$db = new PDO('sqlite:database.db');

$db->exec("CREATE TABLE IF NOT EXISTS groups (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    groupName TEXT NOT NULL,
    groupSubject TEXT NOT NULL,
    groupDesc TEXT NOT NULL, 
    studentLim INT, 
    isPrivate BOOLEAN,
    groupPage 
)");

$groupName = $_POST['gName'];
$groupSubject = $_POST['subject'];
$groupDesc = $_POST['description'];
$studentLim = $_POST['limit'];
$isPrivate = $_POST['private'];

$stmt = $db->prepare("INSERT INTO groups (groupName, groupSubject, groupDesc, studentLim, isPrivate) VALUES (:gn, :gs, :gd, :sl, :ip)");
$stmt->bindParam(':gn', $groupName);
$stmt->bindParam(':gs', $groupSubject);
$stmt->bindParam(':gd', $groupDesc);
$stmt->bindParam(':sl', $studentLim);
$stmt->bindParam(':ip', $isPrivate);

if ($stmt->execute()) {
  echo "New group added successfully!";
} else {
  echo "Error adding group.";
}

$db->exec("CREATE TABLE IF NOT EXISTS userGroups (
    group_Id INTEGER,
    user_Id INTEGER,
    user_Role TEXT,
    PRIMARY KEY(user_Id, group_Id),
    FOREIGN KEY(user_Id) REFERENCES users(Id), 
    FOREIGN KEY(group_Id) REFERENCES groups(Id)

)");

$stmt2 = $db->prepare('SELECT id FROM groups WHERE groupName = :gn LIMIT 1');
$stmt2->bindParam(':gn', $groupName, PDO::PARAM_STR);
$stmt2->execute();
$groupRow = $stmt2->fetch(PDO::FETCH_ASSOC);
$groupId = (int)$groupRow['id'];
$userId = $_SESSION['user_Id'];
$userRole = "Owner";
$stmt3 = $db->prepare("INSERT INTO userGroups(group_Id, user_Id, user_Role) VALUES (:gi, :ui, :ur)");
$stmt3->bindParam(':gi', $groupId);
$stmt3->bindParam(':ui', $userId);
$stmt3->bindParam(':ur', $userRole);

if ($stmt3->execute()) {
  echo "User added successfully!";
}else {
  echo "Error adding user.";
}

?>
