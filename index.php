<?php
require_once "db.php";

$result = $conn->query("SELECT id, title, completed, created_at FROM tasks ORDER BY created_at DESC");

if (!$result) {
    die("Could not load tasks: " . htmlspecialchars($conn->error));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Task Manager</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="container">
        <header>
            <h1>Student Task Manager</h1>
            <p>Simple PHP + MySQL website for Azure hosting practice.</p>
        </header>

        <section class="card">
            <h2>Add a Task</h2>
            <form action="add.php" method="POST" class="add-form">
                <input
                    type="text"
                    name="title"
                    placeholder="Enter a task..."
                    maxlength="255"
                    required
                >
                <button type="submit">Add Task</button>
            </form>
        </section>

        <section class="card">
            <h2>My Tasks</h2>

            <?php if ($result->num_rows === 0): ?>
                <p class="empty">No tasks yet. Add your first task above.</p>
            <?php else: ?>
                <div class="task-list">
                    <?php while ($task = $result->fetch_assoc()): ?>
                        <div class="task <?= $task["completed"] ? "done" : "" ?>">
                            <div class="task-info">
                                <span class="task-title">
                                    <?= htmlspecialchars($task["title"]) ?>
                                </span>
                                <small>
                                    Added: <?= htmlspecialchars($task["created_at"]) ?>
                                </small>
                            </div>

                            <div class="actions">
                                <?php if (!$task["completed"]): ?>
                                    <a class="complete" href="complete.php?id=<?= (int)$task["id"] ?>">
                                        Complete
                                    </a>
                                <?php else: ?>
                                    <span class="completed-label">Completed</span>
                                <?php endif; ?>

                                <a class="delete" href="delete.php?id=<?= (int)$task["id"] ?>"
                                   onclick="return confirm('Delete this task?');">
                                    Delete
                                </a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php endif; ?>
        </section>

        <footer>
            PHP + MySQL &middot; Azure App Service practice
        </footer>
    </main>
</body>
</html>
