<?php
$db = new PDO('sqlite:userGroups.db');

$db->exec("CREATE TABLE IF NOT EXISTS userGroups (
    group_Id INTEGER,
    user_Id INTEGER,
    PRIMARY KEY(user_Id, group_Id),
    FOREIGN KEY(user_Id) REFERENCES users(Id), 
    FOREIGN KEY(group_Id) REFERENCES groups(Id)

)")