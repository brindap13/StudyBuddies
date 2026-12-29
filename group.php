<?php
session_start();
$db = new PDO('sqlite:database.db');
$groupId = $_GET['id'];
$stmt = $db->prepare('SELECT * FROM groups WHERE id = :groupId LIMIT 1');
$stmt->bindParam(':groupId', $groupId, PDO::PARAM_STR);
$stmt->execute();
$groupArray =  $stmt->fetch(PDO::FETCH_ASSOC);
$stmt2 = $db->prepare('SELECT u.studentName, u.id FROM users u INNER JOIN userGroups ug ON u.id = ug.user_Id INNER JOIN groups g ON g.id = ug.group_Id WHERE ug.group_Id = :groupId');
$stmt2->bindParam(':groupId', $groupId, PDO::PARAM_STR);
$stmt2->execute();
$studentArray = $stmt2->fetchAll(PDO::FETCH_ASSOC);
$studentIds = array_column($studentArray, 'id');
$userId = $_SESSION['user_Id'];
$userRole = "Student";
$inGroup = in_array($userId, $studentIds);

//Messages Database
$db1 = new PDO('sqlite:messages.db');
$db1->exec("CREATE TABLE IF NOT EXISTS messages (
    id INTEGER PRIMARY KEY AUTOINCREMENT, 
    userId INT NOT NULL,
    groupId INT NOT NULL,
    chat TEXT NOT NULL, 
    createdDate DATE, 
)")
if (isset($_POST['Send_Message'])) {
    
}


//Leaving and joining the group
if ($inGroup === false && isset($_POST['join_Group'])) {
    echo($groupId);
    echo($userId);
    $userRole = "Student";
    $stmt3 = $db->prepare("INSERT INTO userGroups(group_Id, user_Id, user_Role) VALUES (:gi, :ui, :ur)");
    $stmt3->bindParam(':gi', $groupId);
    $stmt3->bindParam(':ui', $userId);
    $stmt3->bindParam(':ur', $userRole);
    $stmt3->execute();
    header("Location: group.php?id=" . $groupId);
}else if (isset($_POST['leave_Group'])){
    $stmt4 = $db->prepare("DELETE FROM userGroups WHERE group_Id = :gi AND user_ID = :ui");
    $stmt4->bindParam(':gi', $groupId);
    $stmt4->bindParam(':ui', $userId);
    $stmt4->execute();
    header("Location: group.php?id=" . $groupId);
}
?>

<html>
<!-- Sidebar -->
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
</body>

    <h1> <?= htmlspecialchars($groupArray['groupName']) ?></h1>
    
    <!-- Group Page -->
     <div id = "page" class = "mainPage">
        <div>
            <button class = "brinda-button" onclick = "openTab('Home')">Home</button>
            <button class = "brinda-button" onclick = "openTab('Resources')">Resources</button>
            <button class = "brinda-button" onclick = "openTab('Members')">Members</button>
        </div>

        <div id = "Home" class = "groupTabs">
            <h2>Home</h2>    
            <div>
                <form id = "chatForm", method = "POST">
                    <input type = "text", id = "message", name = "message", placeholder = "Post something to the group:">
                    <input type = "submit", value = "Post", name = "Send_Message">
                </form>
            </div>
        </div>

        <div id = "Resources" class = "groupTabs" style = "display:none">
            <h2>Resources</h2>    
        </div>

        <div id = "Members" class = "groupTabs" style = "display:none">
            <h2>Members</h2>    
            <ul> 
                 <?php foreach($studentArray as $student):?>
                 <li>
                        <?= htmlspecialchars($student['studentName']) ?>
                    </li>
                <?php endforeach; ?>
            </ul>

        <!-- Joining/Leaving Group -->
        </div>
         <?php if ($inGroup === false): ?>
            <form id = "join group", method = "POST">
                <button type = "submit", name = "join_Group"> Join Group </button>
            </form>
        <?php else: ?>
            <form id = "leave group", method = "POST">
                <button type = "submit", name = "leave_Group"> Leave Group </button>
            </form>
        <?php endif; ?>
    </div>
    
    <script> 
        document.getElementById("chatForm").addEventListener("submit", function() {

        });


        function openTab(tabName){
            var i;
            var x = document.getElementsByClassName("groupTabs");
            for (i = 0; i < x.length; i++) {
                x[i].style.display = "none";  
            }
            document.getElementById(tabName).style.display = "block";  
        }
    </script>

    <style>
        .brinda-button{
            border:none;
            display:inline-block;
            padding:8px 16px;
            vertical-align:middle;
            overflow:hidden;
            text-decoration:none;
            color:inherit;
            background-color:inherit;
            text-align:center;
            cursor:pointer;
            white-space:nowrap}
    </style>

   
</html>

