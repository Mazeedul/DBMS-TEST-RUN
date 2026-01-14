<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Registration Form</title>
	<style>
		body { font-family: Arial, sans-serif; background: #f4f4f4; }
		.form-container { max-width: 400px; margin: 60px auto; background: #fff; padding: 30px; border-radius: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
		h2 { text-align: center; margin-bottom: 24px; }
		label { display: block; margin-bottom: 6px; font-weight: bold; }
		input[type="text"], input[type="email"], input[type="password"] {
			width: 100%; padding: 8px; margin-bottom: 16px; border: 1px solid #ccc; border-radius: 4px;
		}
		.btn-group { display: flex; justify-content: space-between; }
		button { padding: 10px 18px; border: none; border-radius: 4px; cursor: pointer; font-size: 16px; }
		.submit-btn { background: #007bff; color: #fff; }
		.back-btn { background: #6c757d; color: #fff; }
		button:hover { opacity: 0.9; }
	</style>
</head>
<body>
	<div class="form-container">
        <?php
        require_once('database.php');

		if(isset($_POST['submit'])) {

			$username = $_POST['username'];
			$email = $_POST['email'];
			$password = $_POST['password'];
			$confirm_password = $_POST['confirm_password'];

			if($password == $confirm_password){
				$query = "Insert into users (username,email,password) values ('$username','$email','$password')";
				$result = $conn->query($query);
				if($result){
					echo "User Registered successfully";
				}else{
					echo "Error: " . $conn->error;
				} 
				 
			}
		}


        
        ?>
		<h2>Register</h2>
		<form action="#" method="post">
			<label for="username">Username</label>
			<input type="text" id="username" name="username" required>

			<label for="email">Email</label>
			<input type="email" id="email" name="email" required>

			<label for="password">Password</label>
			<input type="password" id="password" name="password" required>

			<label for="confirm_password">Confirm Password</label>
			<input type="password" id="confirm_password" name="confirm_password" required>

			<div class="btn-group">
				<button type="submit" name="submit" class="submit-btn">Submit</button>
				<button type="button" class="back-btn" onclick="window.location.href='login.php'">Back to Login</button>
			</div>
		</form>
	</div>
</body>
</html>
