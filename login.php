<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #121212;
        color: #fff;
        text-align: center; /* centers block elements horizontally */
    }

    .login-box {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 20px;
        width: 350px;
        height: 350px;
        padding: 30px;
        border: 0.3px;
        border-radius: 1.5px;
        margin: 100px auto 0 auto;

        background: rgba(30, 30, 30, 0.85);
        box-shadow: 0 0 20px rgba(0,0,0,0.6);
        border-radius: 12px;
        background-size: cover; 
        background-position: center;
        background-repeat: no-repeat;
    }

    input[type="email"], input[type="password"] {
        width: 90%;
        padding: 10px;
        margin: 5px;
        background-color: rgba(255, 255, 255, 0.8);
    }

    input[type="submit"] {
        width: 50%;
        padding: 10px;
        border: none;
        border-radius: 5px;
        background-color: #15aafaff;
        color: white;
        cursor: pointer;
        margin: 5px;
        background-color: rgba(14, 127, 249, 0.8);
    }

    a {
        display: block;
        margin-top: 20px;   
        color: #007bff;
        text-decoration: none;
    }

    a:hover {
        text-decoration: underline;
    }

    .signup-text {
        margin-top: 10px;
        font-size: 14px;
        color: #ccc;
        text-align: center;
    }

    .signup-text a {
        color: rgba(14, 127, 249, 0.9);
        text-decoration: none;
        font-weight: bold;
        transition: color 0.2s ease;
    }
    
    .signup-text a:hover {
        color: #4da3ff;
        text-decoration: underline;
    }
    </style>
</head>
<body>

    <div class="login-box">
        <form method="post">
            <input type="email" name="email" placeholder="mail" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="submit" name="login" value="Log in">
        </form>

        <div class="signup-text">
            Don't have an account? Join Todo App by
            <a href="signup.php">signing up</a>
        </div>
    </div>

    <?php
    include 'db.php';
    session_start();

    if(isset($_POST['login'])){
        $email=$_POST['email'];
        $password=$_POST['password'];

        $query=" SELECT * FROM users WHERE email='$email'";
        $result=mysqli_query($conn,$query);

        if($result && mysqli_num_rows($result)>0){
            $user=mysqli_fetch_assoc($result);

            if(password_verify($password,$user['password'])){
                $_SESSION['user_id']=$user['user_id'];
                $_SESSION['email']=$user['email'];
                $_SESSION['name']=$user['name'];
                header("Location: todo.php");
                exit();
            }
            else{
                echo "<p style='color:red;'>Incorrect password!</p>";
            }
        }
        else{
            echo "<p style='color:red;'>No account found with that email!</p>";
        }
    }
    ?>

    <p>Extra content below link</p>
</body>
</html>