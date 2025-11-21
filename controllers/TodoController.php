<?php
// controllers/TodoController.php
require_once __DIR__ . '/../models/TodoModel.php';

class TodoController {
    private $model;

    public function search($keyword) {
    $keyword = trim($keyword);
    return $this->model->searchTodos($keyword);
    }

    public function __construct() {
        $this->model = new TodoModel();
    }

    public function index() {
        return $this->model->getAllTodos();
    }

    public function add($task) {
        $task = trim($task);
        if ($task === '') return false;
        return $this->model->createTodo($task);
    }

    public function markAsCompleted($id) {
        return $this->model->updateTodoStatus((int)$id, 1);
    }

    public function delete($id) {
        return $this->model->deleteTodo((int)$id);
    }
}
?>