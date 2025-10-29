<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$task_id = $_POST['task_id'];
$time = $_POST['time'];

if (!empty($task_id) && !empty($time)) {
    $query = "UPDATE tasks SET reminder_time = '$time' WHERE task_id = '$task_id' AND user_id = '$user_id'";
    mysqli_query($conn, $query);
}

header("Location: todo.php");
exit();
?>