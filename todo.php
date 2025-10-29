<?php
session_start();
include 'db.php';

if (!isset($_SESSION['user_id']) || !isset($_SESSION['name'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// ADD TODO
if (isset($_POST['add_todo'])) {
    $task = trim($_POST['task']);
    if (!empty($task)) {
        $query = "INSERT INTO tasks (user_id, title, status, created_at) 
                  VALUES ('$user_id', '$task', 'pending', NOW())";
        mysqli_query($conn, $query);
    }
    header("Location: todo.php");
    exit();
}

// DELETE TODO
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM tasks WHERE task_id='$id' AND user_id='$user_id'");
    header("Location: todo.php");
    exit();
}

// FETCH ALL TODOS
$todos = mysqli_query($conn, "SELECT * FROM tasks WHERE user_id='$user_id' ORDER BY task_id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Todo App</title>
<style>
    body {
        background-color: #121212;
        color: #fff;
        font-family: "Poppins", sans-serif;
        display: flex;
        flex-direction: column;
        align-items: center;
        margin: 0;
        padding: 40px;
    }

    .todo-container {
        background-color: rgba(25,25,25,0.9);
        padding: 30px;
        border-radius: 12px;
        width: 400px;
        box-shadow: 0 0 15px rgba(0,0,0,0.6);
    }

    h2 {
        text-align: center;
        margin-bottom: 20px;
        color: #00aaff;
    }

    form {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        margin-bottom: 25px;
    }

    input[type="text"] {
        flex: 1;
        padding: 10px;
        border-radius: 8px;
        border: none;
        outline: none;
        background: rgba(255,255,255,0.1);
        color: white;
    }

    button {
        background-color: #0078ff;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 10px 15px;
        cursor: pointer;
    }

    button:hover {
        background-color: #005fcc;
    }

    .todo-item {
        background: rgba(255,255,255,0.05);
        margin: 10px 0;
        padding: 12px;
        border-radius: 8px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        transition: 0.3s;
    }

    .todo-item:hover {
        background: rgba(255,255,255,0.08);
        transform: scale(1.02);
    }

    a {
        color: #ff5555;
        text-decoration: none;
        font-size: 18px;
    }

    a:hover {
        color: #ff7777;
    }

    .logout-btn {
        margin-top: 20px;
        display: inline-block;
        background: #ff4d4d;
        color: white;
        padding: 10px 20px;
        border-radius: 8px;
        text-decoration: none;
    }

    .logout-btn:hover {
        background: #e03e3e;
    }

    .empty {
        text-align: center;
        color: #888;
        margin-top: 20px;
    }
</style>
</head>
<body>

<div class="todo-container">
    <h2>Welcome, <?php echo htmlspecialchars($_SESSION['name']); ?> 👋</h2>

    <form method="POST">
        <input type="text" name="task" placeholder="Add a new task..." required>
        <button type="submit" name="add_todo">+</button>
    </form>

    <div id="todo-list">
        <?php if (mysqli_num_rows($todos) === 0): ?>
            <p class="empty">No tasks yet... add one! ✨</p>
        <?php else: ?>
            <?php while($row = mysqli_fetch_assoc($todos)) { ?>
                <div class="todo-item">
                    <div>
                        <span class="todo-title"><?php echo htmlspecialchars($row['title']); ?></span><br>
                        <?php if (!empty($row['reminder_time'])): ?>
                            <small>
                            ⏰ <?php 
                                $formatted_time = date("h:i A", strtotime($row['reminder_time'])); 
                                echo htmlspecialchars($formatted_time); 
                                ?>
                            </small>

                        <?php endif; ?>
                    </div>

                    <div style="display: flex; gap: 8px; align-items: center;">
                        <form action="set_time.php" method="POST" style="display:flex; align-items:center; gap:5px;">
                            <input type="hidden" name="task_id" value="<?php echo $row['task_id']; ?>">
                            <input type="time" name="time" required style="padding:5px; border-radius:6px;">
                            <button type="submit" style="background:#00aaff; border:none; padding:6px 10px; border-radius:6px; color:white; cursor:pointer;">Set</button>
                        </form>

                        <a href="?delete=<?php echo $row['task_id']; ?>" title="Delete">🗑</a>
                    </div>
                </div>

            <?php } ?>
        <?php endif; ?>
    </div>

    <a href="logout.php" class="logout-btn">Logout</a>
</div>
</body>
</html>