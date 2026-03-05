<?php

header("Content-Type: application/json");

include_once '../config/Database.php';
include_once '../models/Todo.php';

$database = new Database();
$db = $database->getConnection();

$todo = new Todo($db);

$data = json_decode(file_get_contents("php://input"));

$todo->title = $data->title;
$todo->description = $data->description;

if($todo->create()){

    echo json_encode([
        "message" => "Tugas berhasil ditambahkan"
    ]);

}else{

    echo json_encode([
        "message" => "Gagal menambahkan tugas"
    ]);

}

?>