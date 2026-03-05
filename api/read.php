<?php

header("Content-Type: application/json");

include_once '../config/Database.php';
include_once '../models/Todo.php';

$database = new Database();
$db = $database->getConnection();

$todo = new Todo($db);

$stmt = $todo->read();

$todos = [];

while($row = $stmt->fetch(PDO::FETCH_ASSOC)){

    $todos[] = [
        "id" => $row['id'],
        "title" => $row['title'],
        "description" => $row['description'],
        "status" => $row['status'],
        "created_at" => $row['created_at']
    ];
}

echo json_encode($todos);

?>