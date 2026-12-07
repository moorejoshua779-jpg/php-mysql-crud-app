<?php
require_once __DIR__ . '/config/db.php';

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare('SELECT id, title, description, status FROM tasks WHERE id = :id');
$stmt->execute([':id' => $id]);
$task = $stmt->fetch();

if (!$task) {
    header('Location: index.php');
    exit;
}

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
        $updateStmt = $pdo->prepare(
            'UPDATE tasks SET title = :title, description = :description, status = :status WHERE id = :id'
        );
        $updateStmt->execute([
            ':title'       => $title,
            ':description' => $description,
            ':status'      => $status,
            ':id'          => $id,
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
    <title>Edit Task</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 600px; margin: 40px auto; padding: 0 20px; }
        label { display: block; margin-top: 12px; font-weight: bold; }
        input, textarea, select { width: 100%; padding: 8px; margin-top: 6px; box-sizing: border-box; }
        button { margin-top: 16px; padding: 10px 16px; background: #198754; color: #fff; border: none; border-radius: 4px; cursor: pointer; }
        .error { color: #dc3545; margin-top: 10px; }
    </style>
</head>
<body>
    <h1>Edit Task #<?= (int)$task['id'] ?></h1>
    <?php if ($error): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST">
        <label for="title">Title *</label>
        <input type="text" id="title" name="title" value="<?= htmlspecialchars($task['title']) ?>" required maxlength="150">

        <label for="description">Description</label>
        <textarea id="description" name="description" rows="4"><?= htmlspecialchars($task['description'] ?? '') ?></textarea>

        <label for="status">Status</label>
        <select id="status" name="status">
            <?php foreach (['Pending', 'In Progress', 'Completed'] as $option): ?>
                <option value="<?= $option ?>" <?= $task['status'] === $option ? 'selected' : '' ?>>
                    <?= $option ?>
                </option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Update Task</button>
        <a href="index.php" style="margin-left: 10px;">Cancel</a>
    </form>
</body>
</html>