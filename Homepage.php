<?php
session_start();
$db = new PDO("sqlite:database.db");
$userId = $_SESSION['user_Id'];
echo($userId);
$stmt = $db->prepare('SELECT g.id, g.groupName FROM groups g INNER JOIN userGroups ug ON g.id = ug.group_Id WHERE ug.user_Id = :user_Id');
$stmt->bindParam(':user_Id', $userId);
$stmt->execute();
$groupArray =  $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<html>
    <head>
        <link rel = "stylesheet", href = "Homepage.css">
    </head>
    <body>
        
        <div id = "navigation" class = "sidenav">
            <h1>Study Buddies</h1>
            <a href = "https://localhost/brindaProject/Homepage.html"> Home </a>
            <a href = "https://localhost/brindaProject/GroupCreator.html"> Search </a>
            <a href = "#"> Settings </a>
            <a href = "#"> Profile </a>
        </div>
        <div id = "page" class = "mainPage">
            <p>Welcome to Study Buddies, your go-to platform for finding study partners and forming study </p>
            <p>Hello, <?php echo htmlspecialchars($_SESSION['username']); ?> </p>
            <ul> 
                <?php foreach($groupArray as $group):?>
                    <li>
                        <a href="group.php?id=<?= $group['id'] ?>">
                            <?= htmlspecialchars($group['groupName']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
        </div>
    </body>
</html>

