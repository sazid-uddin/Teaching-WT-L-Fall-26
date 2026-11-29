<html>
	<title>Register</title>
	<body>
		<h1>Register</h1>
		<form action="../controller/registerController.php" method="post">
				Email: <input type="email" id="email" name="email">
				<br>
				Password: <input type="password" id="password" name="password">
				<br>
				Confirm Password: <input type="password" id="confirm_password" name="confirm_password">
				<br>
				<br>
				<input type="submit" value="Register">
				<br>
				<p><?php if(isset($_COOKIE['registerError'])) echo $_COOKIE['registerError']; ?></p>
			</form>
			<br>
			<a href="login.php">Login</a>
	</body>
</html>