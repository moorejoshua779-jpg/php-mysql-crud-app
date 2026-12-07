<?php
require_once __DIR__ . '/config/db.php';

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $status = $_POST['status'] ?? 'Pending';
    $allowedStatuses = ['Pending', 'In Progress', 'Completed'];

    if ($title === '') {
        $error = 'Task title is required.';
    } elseif (!in_array($status, $allowedStatuses, true)) {
        $error = 'Invalid status selected.';
    } else {
        $stmt = $pdo->prepare('INSERT INTO tasks (title, description, status) VALUES (:title, :description, :status)');
        $stmt->execute([
            ':title'       => $title,
            ':description' => $description,
            ':status'      => $status,
        ]);
        header('Location: index.php');
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add New Task</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 0 20px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 6px; box-sizing: border-box; }
        button { margin-top: 16px; padding: 10px 16px; background: #0d6efd; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: #dc3545; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Add New Task</h1>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" required maxlength="150">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"></textarea>

        <label for="status">Status</label>
        <select id="status" name="status">
            <option value="Pending">Pending</option>
            <option value="In Progress">In Progress</option>
            <option value="Completed">Completed</option>
        </select>

        <button type="submit">Save Task</button>
        <a href="index.php" style="margin-left: 10px;">Cancel</a>
    </form>
</body>
</html>