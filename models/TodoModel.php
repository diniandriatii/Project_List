<?php
// models/TodoModel.php
require_once __DIR__ . '/../config/Database.php';

class TodoModel {
    private $conn;
    private $table_name = "todos";

    public function __construct() {
        $database = new Database();
        $this->conn = $database->getConnection();
    }

    public function getAllTodos() {
        $query = "SELECT * FROM {$this->table_name} ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function createTodo($task) {
        $query = "INSERT INTO {$this->table_name} (task) VALUES (:task)";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':task', $task, PDO::PARAM_STR);
        return $stmt->execute();
    }

    public function updateTodoStatus($id, $is_completed) {
        $query = "UPDATE {$this->table_name} SET is_completed = :is_completed WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':is_completed', $is_completed, PDO::PARAM_INT);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function deleteTodo($id) {
        $query = "DELETE FROM {$this->table_name} WHERE id = :id";
        $stmt = $this->conn->prepare($query);
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        return $stmt->execute();
    }

    public function searchTodos($keyword) {
        $query = "SELECT * FROM {$this->table_name} WHERE task LIKE :keyword ORDER BY created_at DESC";
        $stmt = $this->conn->prepare($query);
        $likeKeyword = '%' . $keyword . '%';
        $stmt->bindParam(':keyword', $likeKeyword, PDO::PARAM_STR);
        $stmt->execute();
        return $stmt->fetchAll();
    }
}
?>