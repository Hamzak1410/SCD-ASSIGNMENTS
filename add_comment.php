<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $task_id = (int)$_POST['task_id'];
    $comment_text = $conn->real_escape_string($_POST['comment_text']);

    $conn->query("INSERT INTO comments (task_id, comment_text) VALUES ('$task_id', '$comment_text')");
    header("Location: view_task.php?id=$task_id");
    exit;
}
?>
