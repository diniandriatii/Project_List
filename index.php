<?php
// index.php
require_once __DIR__ . '/controllers/TodoController.php';

$controller = new TodoController();
$action = $_GET['action'] ?? null;

switch ($action) {
    case 'add':
        $task = $_POST['task'] ?? '';
        $controller->add($task);
        // Redirect to root of project to avoid double POST
        header('Location: index.php');
        exit;
    case 'complete':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) $controller->markAsCompleted($id);
        header('Location: index.php');
        exit;
    case 'delete':
        $id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
        if ($id > 0) $controller->delete($id);
        header('Location: index.php');
        exit;
    case 'search':
        $keyword = $_GET['keyword'] ?? '';
        $todos = $controller->search($keyword);
        break;
}

// jika $todos belum di-set (bukan search), ambil semua todo
if (!isset($todos)) {
    $todos = $controller->index();
}

// fallback sederhana sesuai snippet Anda (tidak akan ganda karena $todos sudah di-set)
if (empty($todos)) {
    $todos = $controller->index();
}

// Merender tampilan
require __DIR__ . '/views/listTodos.php';
?>