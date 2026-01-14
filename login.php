<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login Page</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; }
        .login-container {
            width: 300px;
            margin: 100px auto;
            padding: 30px;
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .login-container h2 { text-align: center; }
        .login-container input[type="text"],
        .login-container input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 8px 0 16px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .login-container input[type="submit"] {
            width: 100%;
            padding: 10px;
            background: #007bff;
            color: #fff;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }
        .login-container input[type="submit"]:hover {
            background: #0056b3;
        }
    </style>
</head>
<body> 
    <div class="login-container">
        <?php
        require_once('database.php');
        session_start();


		if(isset($_POST['submit'])) {

			$username = $_POST['username'];
			$password = $_POST['password'];
            $query =  "SELECT * FROM users WHERE username='$username' AND password='$password'"; 
            $result = $conn->query($query);
            if($result->num_rows == 0){
                echo "Invalid Credentials";
            } else {
                $rows = $result->fetch_assoc();
                if($rows['password'] == $password){
                    $_SESSION['username'] = $rows['username'];
                    echo "Login Successful. Welcome, " . $rows['username'] . "!";
                    header("Location: dashboard.php");
                    exit();
                } else {
                    echo "Invalid Credentials";
                }
            }
		}
        ?>


        <h2>Login</h2>
        <form action="" method="post">
            <label for="username">Username:</label>
            <input type="text" id="username" name="username" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <input type="submit" name="submit" value="Login">
        </form>
    </div>
</body>
</html>