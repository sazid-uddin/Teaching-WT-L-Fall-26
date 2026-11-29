<?php
session_start();
if (isset($_SESSION['logged_in']) && $_SESSION['logged_in'] === true && $_SESSION['role'] === 'student') {
	
} else {
	header("Location: ../login.php");
	setcookie("loginError", "You must be logged in to access the dashboard", time()+60);
	exit();
}

$unix_timestamp = $_SESSION['last_login'];
$last_login = date('Y-m-d H:i:s', $unix_timestamp);
?>
<!DOCTYPE html>
<html lang='en'>
<head>
	<meta charset='utf-8'>
	<meta name='viewport' content='width=device-width, initial-scale=1'>
	<title>Page Title</title>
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
	<h1>Welcome, student. Your email is: <?php echo $_SESSION['user_email'] ?></h1>
	<p>You last logged in at: <?php echo $last_login ?></p>
	<a id="theme_button" href="../controller/themeController.php?current_theme=<?php echo $theme?>&current_page=dashboard">Change Theme to <?php echo $theme == 'dark' ? 'light' : 'dark' ?> mode</a>
	<br>
	<a href="../../controller/logoutController.php">Logout</a>
</body>
</html>