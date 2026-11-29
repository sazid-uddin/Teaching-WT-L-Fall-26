<?php
	session_start();
?>
<!DOCTYPE html>
<html lang='en'>
<head>
	<title>Login</title>
	<?php
		if (isset($_COOKIE['theme'])) {
			$theme = $_COOKIE['theme'];
		} else { // default theme
			$theme = "light";
		}
	?>
	<link rel="stylesheet" type="text/css" href="./assets/<?php echo $theme?>.css">
	<link rel="stylesheet" type="text/css" href="./assets/common.css">
</head>
<body>
	<h2>Login</h2>
	<form action="../controller/loginController.php" method="post">
		Email: <input type="email" id="email" name="email">
		<br>
		Password: <input type="password" id="password" name="password">
		<br>
		<br>
		<input type="submit" value="Login">
		<br>
		<p><?php if(isset($_COOKIE['loginError'])) echo $_COOKIE['loginError']; ?></p>
	</form>
	<br>
	<a href="register.php">Create account</a>
	<br>
	<a id="theme_button" href="../controller/themeController.php?current_theme=<?php echo $theme?>&current_page=login">Change Theme to <?php echo $theme == 'dark' ? 'light' : 'dark' ?> mode</a>
</body>
</html>