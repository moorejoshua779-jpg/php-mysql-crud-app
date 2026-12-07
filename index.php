<?php
require_once __DIR__ . '/config/db.php';

$stmt = $pdo->query('SELECT id, title, description, status, created_at FROM tasks ORDER BY id DESC');
$tasks = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP & MySQL Task Manager</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto; padding: 0 20px; background: #f8f9fa; }
        h1 { color: #222; }
        .btn { display: inline-block; padding: 8px 14px; text-decoration: none; border-radius: 4px; font-size: 14px; cursor: pointer; border: none; }
        .btn-primary { background: #0d6efd; color: #fff; }
        .btn-edit { background: #ffc107; color: #000; }
        .btn-delete { background: #dc3545; color: #fff; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; background: #fff; }
        th, td { padding: 12px; border: 1px solid #dee2e6; text-align: left; }
        th { background: #e9ecef; }
        .actions { display: flex; gap: 6px; }
    </style>
</head>
<body>
    <h1>Task Manager (PHP + MySQL CRUD)</h1>
    <a href="create.php" class="btn btn-primary">+ Add New Task</a>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Title</th>
                <th>Description</th>
                <th>Status</th>
                <th>Created</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($tasks)): ?>
                <tr><td colspan="6">No tasks found. Click "+ Add New Task" to create one.</td></tr>
            <?php else: ?>
                <?php foreach ($tasks as $task): ?>
                    <tr>
                        <td><?= (int)$task['id'] ?></td>
                        <td><?= htmlspecialchars($task['title']) ?></td>
                        <td><?= htmlspecialchars($task['description'] ?? '') ?></td>
                        <td><?= htmlspecialchars($task['status']) ?></td>
                        <td><?= htmlspecialchars($task['created_at']) ?></td>
                        <td class="actions">
                            <a href="edit.php?id=<?= (int)$task['id'] ?>" class="btn btn-edit">Edit</a>
                            <form action="delete.php" method="POST" onsubmit="return confirm('Delete this task?');">
                                <input type="hidden" name="id" value="<?= (int)$task['id'] ?>">
                                <button type="submit" class="btn btn-delete">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>
</html>