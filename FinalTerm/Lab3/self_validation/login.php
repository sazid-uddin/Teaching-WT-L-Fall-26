<?php
	$error_msg = '';
	// print which method loaded login.php
	echo $_SERVER['REQUEST_METHOD'] . "<br>";
	if ($_SERVER['REQUEST_METHOD'] === 'POST') { // means form was submitted
		// run validation
		if (empty($_POST['email'])) {
			$error_msg = $error_msg . 'Email is required<br>';
			echo $error_msg;
			echo "<a href='login.php'>Go back to login page.</a>";
			exit();
		}
		if (empty($_POST['pass'])) {
			$error_msg = $error_msg . 'Password is required<br>';
			echo $error_msg;
			echo "<a href='login.php'>Go back to login page.</a>";
			exit();
		}
	} else if ($_SERVER['REQUEST_METHOD'] === 'GET') // means the page was loaded
	{
		// do not run validation
		// because the form is still not submitted
	}
?>
<!DOCTYPE html>
<html lang='en'>
<head>
	<title>Login</title>
</head>
<body>
	<h2>Login</h2>
	<form action="<?php echo $_SERVER['PHP_SELF'];?>" method="post">
		Email: <input type="email" id="email" name="email">
		<br>
		Password: <input type="password" id="password" name="pass">
		<br>
		<br>
		<input type="submit" value="Login">
	</form>	
	<?php if (isset($error_msg)) {
		echo $error_msg;
	} ?>
	<br>
	<a href="./register.php">Create Account</a>
</body>
</html>