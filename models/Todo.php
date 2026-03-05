<?php

class Todo {

    private $conn;
    private $table_name = "todos";

    public $id;
    public $title;
    public $description;
    public $status;

    public function __construct($db){
        $this->conn = $db;
    }

    public function read(){

        $query = "SELECT * FROM " . $this->table_name . " ORDER BY created_at DESC";

        $stmt = $this->conn->prepare($query);
        $stmt->execute();

        return $stmt;
    }

    public function create(){

        $query = "INSERT INTO " . $this->table_name . "
                  (title, description, status)
                  VALUES (?, ?, 'pending')";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $this->title,
            $this->description
        ]);
    }

    public function update(){

        $query = "UPDATE " . $this->table_name . "
                  SET title=?, description=?, status=?
                  WHERE id=?";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([
            $this->title,
            $this->description,
            $this->status,
            $this->id
        ]);
    }

    public function delete(){

        $query = "DELETE FROM " . $this->table_name . " WHERE id=?";

        $stmt = $this->conn->prepare($query);

        return $stmt->execute([$this->id]);
    }

}
?>