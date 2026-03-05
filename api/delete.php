<?php

header("Content-Type: application/json");

include_once '../config/Database.php';
include_once '../models/Todo.php';

$database = new Database();
$db = $database->getConnection();

$todo = new Todo($db);

$data = json_decode(file_get_contents("php://input"));

$todo->id = $data->id;

if($todo->delete()){

    echo json_encode([
        "message" => "Tugas berhasil dihapus"
    ]);

}else{

    echo json_encode([
        "message" => "Gagal menghapus tugas"
    ]);

}

?>