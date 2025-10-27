<?php
include 'config.php';

if (isset($_POST['id']) && isset($_POST['status'])) {
    $id = (int)$_POST['id'];
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE tasks SET status='$status' WHERE id=$id");
}

header("Location: index.php");
exit;
?>

