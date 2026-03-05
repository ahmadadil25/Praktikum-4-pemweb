<?php

header("Content-Type: application/json");

include_once '../config/Database.php';
include_once '../models/Todo.php';

$database = new Database();
$db = $database->getConnection();

$todo = new Todo($db);

$data = json_decode(file_get_contents("php://input"));

$todo->id = $data->id;
$todo->title = $data->title;
$todo->description = $data->description;
$todo->status = $data->status;

if($todo->update()){

    echo json_encode([
        "message" => "Tugas berhasil diperbarui"
    ]);

}else{

    echo json_encode([
        "message" => "Gagal memperbarui tugas"
    ]);

}

?>