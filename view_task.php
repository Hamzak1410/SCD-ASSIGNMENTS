<?php
include 'config.php';

if (!isset($_GET['id'])) {
    die("Task not found!");
}

$id = (int)$_GET['id'];
$task = $conn->query("SELECT * FROM tasks WHERE id=$id")->fetch_assoc();
if (!$task) {
    die("Task not found!");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Task Details</title>
    <style>
        body { font-family: Arial; background: #f2f2f2; margin: 40px; }
        .box { background: white; padding: 20px; border-radius: 8px; width: 60%; margin: auto; }
        textarea { width: 100%; height: 70px; margin-top: 10px; }
        button { background: blue; color: white; padding: 6px 12px; border: none; border-radius: 5px; margin-top: 10px; }
    </style>
</head>
<body>

<div class="box">
    <h2><?= htmlspecialchars($task['title']) ?></h2>
    <p><b>Description:</b> <?= nl2br(htmlspecialchars($task['description'])) ?></p>
    <p><b>Status:</b> <?= $task['status'] ?></p>
    <p><b>Created at:</b> <?= $task['created_at'] ?></p>

    <hr>
    <h3>Comments</h3>

    <?php
    $comments = $conn->query("SELECT * FROM comments WHERE task_id=$id ORDER BY id DESC");
    if ($comments->num_rows > 0) {
        while($c = $comments->fetch_assoc()) {
            echo "<p>💬 " . htmlspecialchars($c['comment_text']) . " <small>({$c['created_at']})</small></p>";
        }
    } else {
        echo "<p>No comments yet.</p>";
    }
    ?>

    <form action="add_comment.php" method="POST">
        <input type="hidden" name="task_id" value="<?= $id ?>">
        <textarea name="comment_text" placeholder="Write a comment..." required></textarea>
        <button type="submit">Add Comment</button>
    </form>

    <br>
    <a href="index.php"><button>Back to Tasks</button></a>
</div>

</body>
</html>
