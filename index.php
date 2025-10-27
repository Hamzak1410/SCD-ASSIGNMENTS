<?php include 'config.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Task Management System</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; margin: 40px; }
        h2 { text-align: center; color: #333; }
        form, table { background: white; padding: 20px; border-radius: 8px; margin-bottom: 20px; }
        input, textarea, select { width: 100%; padding: 8px; margin: 5px 0; }
        button { padding: 6px 12px; border: none; border-radius: 4px; cursor: pointer; }
        .add { background: blue; color: white; }
        .view { background: green; color: white; }
        .delete { background: red; color: white; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; border-bottom: 1px solid #ddd; text-align: center; }
    </style>
</head>
<body>

<h2>📝 Task Management System</h2>

<!-- Add Task Form -->
<form action="create_task.php" method="POST">
    <label>Task Title:</label>
    <input type="text" name="title" required>

    <label>Description:</label>
    <textarea name="description" rows="3" required></textarea>

    <button class="add" type="submit">Add Task</button>
</form>

<!-- View All Tasks -->
<h3>All Tasks</h3>
<table>
    <tr>
        <th>ID</th><th>Title</th><th>Status</th><th>Actions</th>
    </tr>

    <?php
    $result = $conn->query("SELECT * FROM tasks ORDER BY id DESC");
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            echo "<tr>
                <td>{$row['id']}</td>
                <td>".htmlspecialchars($row['title'])."</td>
                <td>
                    <form action='update_status.php' method='POST'>
                        <input type='hidden' name='id' value='{$row['id']}'>
                        <select name='status' onchange='this.form.submit()'>
                            <option ".($row['status']=='Pending'?'selected':'').">Pending</option>
                            <option ".($row['status']=='In Progress'?'selected':'').">In Progress</option>
                            <option ".($row['status']=='Completed'?'selected':'').">Completed</option>
                        </select>
                    </form>
                </td>
                <td>
                    <a href='view_task.php?id={$row['id']}'><button class='view'>Details</button></a>
                    <a href='delete_task.php?id={$row['id']}' onclick='return confirm(\"Delete this task?\");'><button class='delete'>Delete</button></a>
                </td>
            </tr>";
        }
    } else {
        echo "<tr><td colspan='4'>No tasks found</td></tr>";
    }
    ?>
</table>

</body>
</html>
