<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Todo List</title>

    <!-- Bootstrap CSS -->
    <link 
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" 
        rel="stylesheet"
    >

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

    <!-- project CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow fade-in">
                <div class="card-header bg-primary text-white">
                    <h3 class="m-0 text-center">Todo List</h3>
                </div>

                <div class="card-body">
                    <!-- Search form (di atas) -->
                    <form method="GET" action="" class="d-flex mb-3">
                        <input type="hidden" name="action" value="search">

                        <div class="input-group">
                            <span class="input-group-text bg-white"><i class="bi bi-search"></i></span>
                            <input type="text" name="keyword" class="form-control" placeholder="Search task..." 
                                   value="<?php echo isset($_GET['keyword']) ? htmlspecialchars($_GET['keyword'], ENT_QUOTES, 'UTF-8') : ''; ?>">
                            <button class="btn btn-secondary ms-2" type="submit">Search</button>
                            <a href="index.php" class="btn btn-outline-dark ms-2">Reset</a>
                        </div>
                    </form>

                    <!-- Add form (di bawah search) -->
                    <form method="POST" action="?action=add" class="d-flex mb-3">
                        <div class="input-group w-100">
                            <input type="text" name="task" class="form-control" placeholder="New Task" required>
                            <button class="btn btn-primary ms-2" type="submit"><i class="bi bi-plus-lg me-1"></i>Add</button>
                        </div>
                    </form>

                    <!-- Todo List (di bawah add) -->
                    <ul class="list-group">
                        <?php if(!empty($todos)): ?>
                            <?php foreach ($todos as $todo): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center fade-in list-item">
                                    <span>
                                        <?php echo htmlspecialchars($todo['task'], ENT_QUOTES, 'UTF-8'); ?>
                                        <?php if ($todo['is_completed']): ?>
                                            <span class="badge bg-success ms-2">Done</span>
                                        <?php endif; ?>
                                    </span>

                                    <div>
                                        <?php if(!$todo['is_completed']): ?>
                                            <a href="?action=complete&id=<?= urlencode($todo['id']); ?>" class="btn btn-sm btn-warning me-2">
                                                ✔ Complete
                                            </a>
                                        <?php endif; ?>

                                        <a href="?action=delete&id=<?= urlencode($todo['id']); ?>" 
                                           onclick="return confirm('Delete this task?')"
                                           class="btn btn-sm btn-danger">
                                            🗑 Delete
                                        </a>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <li class="list-group-item text-center text-muted fade-in list-item">No todos yet.</li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- project JS -->
<script src="assets/js/script.js"></script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>