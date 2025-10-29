<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp</title>
    <style>
    body {
        margin: 0;
        font-family: Arial, sans-serif;
        background-color: #121212;
        color: #fff;
        text-align: center; /* centers block elements horizontally */
    }

    .signup-box {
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

    input[type="email"], input[type="password"], input[type="text"] {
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

    .login-text {
        margin-top: 10px;
        font-size: 14px;
        color: #ccc;
        text-align: center;
    }

    .login-text a {
        color: rgba(14, 127, 249, 0.9);
        text-decoration: none;
        font-weight: bold;
        transition: color 0.2s ease;
    }
    
    .login-text a:hover {
        color: #4da3ff;
        text-decoration: underline;
    }

    #password-rules {
        display: none;
        background-color: #1e1e1e;
        color: #ccc;
        font-size: 13px;
        border-radius: 8px;
        padding: 10px;
        text-align: left;
        width: 80%;
        margin-top: 10px;
    }

    .rule {
        margin: 5px 0;
    }

    .valid {
        color: #4caf50;
    }

    .invalid {
        color: #f44336;
    }
    </style>
</head>
<body>
    <div class="signup-box">
        <form method="post">
            <input type="text" name="username" placeholder="username" required>
            <input type="email" name="email" placeholder="email" required>
            <input type="password" id="password" name="password" placeholder="password" required
            onfocus="showRules()" onblur="hideRules()" onkeyup="checkRules()">
            <div id="password-rules">
                <p class="rule" id="length">❌ Minimum 8 characters</p>
                <p class="rule" id="special">❌ At least one special character</p>
                <p class="rule" id="number">❌ At least one number</p>
                <p class="rule" id="uppercase">❌ At least one uppercase letter</p>
                <p class="rule" id="nospace">❌ No spaces allowed</p>
            </div>
            <input type="submit" name="signup" value="Sign up">
        </form>

        <div class="login-text">
            Already have an account?
            <a href="login.php">Log-in</a>
        </div>
    </div>

    <script>
        const passwordInput=document.getElementById("password");
        const rulesBox=document.getElementById("password-rules");

        function showRules(){
            rulesBox.style.display="block";
        }

        function hideRules(){
            rulesBox.style.display="none";
        }

        function checkRules(){
            const val=passwordInput.value;
            document.getElementById("length").className=val.length>=8?"rule valid":"rule invalid";
            document.getElementById("special").className=/[!@#$%^&*(),.?":{}|<>]/.test(val) ? "rule valid":"rule invalid";
            document.getElementById("number").className=/\d/.test(val)?"rule valid":"rule invalid";
            document.getElementById("uppercase").className=/[A-Z]/.test(val)?"rule valid":"rule invalid";
            document.getElementById("nospace").className=/\s/.test(val)?"rule valid":"rule invalid";
        }

        function validatePassword(){
            const val = passwordInput.value;
            const allvalid=
                val.length>=8 && 
                /[!@#$%^&*(),.?":{}|<>]/.test(val) &&
                /\d/.test(val) &&
                /[A-Z]/.test(val) &&
                !/\s/.test(val);
            
            if(!allvalid){
                alert("Please meet all password requirements!");
                return false;
            }
            return true;
        }
    </script>

    <?php
        include 'db.php';
        session_start(); // start the session at the top

        if (isset($_POST['signup'])) {
            $name = $_POST['username'];
            $email = $_POST['email'];
            $password_plain = $_POST['password'];
            $password_hashed = password_hash($password_plain, PASSWORD_DEFAULT);

            // Backend password validation
            if (
                strlen($password_plain) < 8 ||
                !preg_match('/[A-Z]/', $password_plain) ||
                !preg_match('/[0-9]/', $password_plain) ||
                !preg_match('/[!@#$%^&*(),.?":{}|<>]/', $password_plain) ||
                preg_match('/\s/', $password_plain)
            ) {
                echo "<script>alert('Password does not meet all requirements!');</script>";
            } else {
                // insert into DB
                $query = "INSERT INTO users (name, email, password) VALUES ('$name', '$email', '$password_hashed')";
                $result = mysqli_query($conn, $query);

                if ($result) {
                    // get user id
                    $user_id = mysqli_insert_id($conn);

                    // create session
                    $_SESSION['user_id'] = $user_id;
                    $_SESSION['username'] = $name;
                    $_SESSION['email'] = $email;

                    // send email
                    $to = $email;
                    $subject = "Welcome to ToDo App!";
                    $message = "
                    <html>
                    <head><title>Welcome to ToDo App💗</title></head>
                    <body>
                        <h2>Welcome, $name! 🎉</h2>
                        <p>Thanks for signing up to our <b>ToDo App</b>. Get ready to stay productive and organized!</p>
                        <p>Start adding your tasks here 👉🏻
                            <a href='http://localhost/todoapp/todo.php'>Open Todo App</a>
                        </p>
                    </body>
                    </html>
                    ";

                    $headers = "MIME-Version: 1.0\r\n";
                    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
                    $headers .= "From: Todo App <no-reply@localhost>\r\n";

                    mail($to, $subject, $message, $headers);

                    // redirect directly
                    echo "<script>alert('Account created successfully! Redirecting to your Todo app...'); window.location='todo.php';</script>";
                } else {
                    echo "<script>alert('Error creating account.');</script>";
                }
            }
        }
    ?>
</body>
</html>