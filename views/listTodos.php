<?php
// ...existing code...
?>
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

    <!-- jQuery (for the API/ajax section) -->
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <!-- Inline script for API-driven todo (isolated IDs to avoid conflict) -->
    <script>
        $(document).ready(function() {
            // Fungsi untuk memuat semua todo dari API
            function loadTodosApi() {
                $.get('api.php?action=list', function(data) {
                    var todoList = $('#todo-list-api');
                    todoList.empty();
                    if (!Array.isArray(data) || data.length === 0) {
                        todoList.append('<li class="list-group-item text-muted">No todos from API.</li>');
                        return;
                    }
                    data.forEach(function(todo) {
                        var li = $('<li>').addClass('list-group-item d-flex justify-content-between align-items-center')
                                          .text(todo.task + (todo.is_completed ? ' (Done)' : ''));
                        var actions = $('<div>');
                        if (!todo.is_completed) {
                            actions.append(
                                $('<a>')
                                    .attr('href', '#')
                                    .addClass('btn btn-sm btn-warning me-2 api-complete')
                                    .data('id', todo.id)
                                    .text('✔ Complete')
                            );
                        }
                        actions.append(
                            $('<a>')
                                .attr('href', '#')
                                .addClass('btn btn-sm btn-danger api-delete')
                                .data('id', todo.id)
                                .text('🗑 Delete')
                        );
                        li.append(actions);
                        todoList.append(li);
                    });
                }, 'json').fail(function() {
                    $('#todo-list-api').empty().append('<li class="list-group-item text-danger">Failed to load API todos.</li>');
                });
            }

            // Add todo via API
            $('#add-form-api').submit(function(e) {
                e.preventDefault();
                var task = $('#task-api').val().trim();
                if (task === '') return;
                $.ajax({
                    url: 'api.php?action=add',
                    type: 'POST',
                    contentType: 'application/json',
                    data: JSON.stringify({task: task}),
                    success: function() {
                        $('#task-api').val('');
                        loadTodosApi();
                    },
                    error: function() {
                        alert('Failed to add todo via API.');
                    }
                });
            });

            // Complete todo via API (delegated)
            $(document).on('click', '.api-complete', function(e) {
                e.preventDefault();
                var id = $(this).data('id');
                $.ajax({
                    url: 'api.php?action=complete',
                    type: 'POST', // use POST if server doesn't accept PUT; change to 'PUT' if supported
                    contentType: 'application/json',
                    data: JSON.stringify({id: id}),
                    success: loadTodosApi,
                    error: function() { alert('Failed to complete todo via API.'); }
                });
            });

            // Delete todo via API (delegated)
            $(document).on('click', '.api-delete', function(e) {
                e.preventDefault();
                if (!confirm('Delete this task?')) return;
                var id = $(this).data('id');
                $.ajax({
                    url: 'api.php?action=delete',
                    type: 'POST', // use POST if server doesn't accept DELETE; change to 'DELETE' if supported
                    contentType: 'application/json',
                    data: JSON.stringify({id: id}),
                    success: loadTodosApi,
                    error: function() { alert('Failed to delete todo via API.'); }
                });
            });

            // Initial load for API section
            loadTodosApi();
        });
    </script>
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

            <!-- API-driven (AJAX) section added below — uses isolated element IDs to avoid conflicts -->
            <div class="card shadow mt-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="m-0">Todo List (API / AJAX)</h5>
                </div>
                <div class="card-body">
                    <form id="add-form-api" class="d-flex mb-3">
                        <div class="input-group w-100">
                            <input type="text" id="task-api" class="form-control" placeholder="New Task via API" required>
                            <button class="btn btn-primary ms-2" type="submit">Add (API)</button>
                        </div>
                    </form>

                    <ul id="todo-list-api" class="list-group">
                        <li class="list-group-item text-muted">Loading...</li>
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